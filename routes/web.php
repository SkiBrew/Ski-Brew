<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Http\Controllers\POSController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;

// -------------------------------------------------------
// POS / PRODUCT ROUTES
// -------------------------------------------------------

Route::get('/', function () {
    return redirect('/menu');
})->name('pos.index');
Route::get('/products/create', [POSController::class, 'create'])->name('products.create');
Route::post('/products', [POSController::class, 'store'])->name('products.store');
Route::delete('/products/{id}', [POSController::class, 'destroy'])->name('products.destroy');
Route::get('/analytics', [POSController::class, 'analytics'])->name('products.analytics');

// -------------------------------------------------------
// MENU
// -------------------------------------------------------

Route::get('/menu', function () {
    $products = Product::where('is_active', true)->orderBy('name', 'asc')->get()->map(function ($p) {
        $p->custom_sizes = DB::table('product_custom_sizes')
            ->where('product_id', $p->id)
            ->where('is_enabled', true)
            ->orderBy('temp')->orderBy('label')
            ->get();
        $p->sizes_enabled_parsed = $p->sizes_enabled
            ? json_decode($p->sizes_enabled, true)
            : ['hot_8oz' => true, 'hot_12oz' => true, 'iced_12oz' => true, 'iced_16oz' => true];
        return $p;
    });
    return view('menu', compact('products'));
});

// -------------------------------------------------------
// ORDER ROUTES
// -------------------------------------------------------

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/api/orders/pending', [OrderController::class, 'getPending']);
Route::post('/orders/{id}/complete', [OrderController::class, 'complete']);
Route::delete('/orders/transaction/{transactionId}', [OrderController::class, 'destroyTransaction'])->name('orders.destroyTransaction');
Route::get('/api/orders/history', [OrderController::class, 'getHistory']);

// -------------------------------------------------------
// CASHIER — protected by staff session
// -------------------------------------------------------

Route::get('/cashier', function () {
    if (!session('staff_logged_in')) {
        return redirect('/staff/login');
    }
    return app(OrderController::class)->index();
})->name('cashier.index');

// -------------------------------------------------------
// HISTORY
// -------------------------------------------------------

Route::get('/history', function () {
    return view('history');
})->name('history.index');

// -------------------------------------------------------
// ADMIN AUTH
// -------------------------------------------------------

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['web'])->group(function () {
    Route::get('/admin/dashboard', function () {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// -------------------------------------------------------
// ADMIN USERS MANAGEMENT API
// -------------------------------------------------------

Route::get('/api/admin/admins', function () {
    return response()->json(
        DB::table('admin_users')->orderBy('name')->get(['id', 'name', 'username', 'is_super', 'created_at'])
    );
});

Route::post('/api/admin/admins', function (Request $request) {
    $exists = DB::table('admin_users')->where('username', $request->username)->exists();
    if ($exists) {
        return response()->json(['message' => 'Username already taken.'], 422);
    }
    $id = DB::table('admin_users')->insertGetId([
        'name'       => $request->name,
        'username'   => $request->username,
        'password'   => password_hash($request->password, PASSWORD_BCRYPT),
        'is_super'   => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $admin = DB::table('admin_users')->find($id);
    App\Http\Controllers\AuthController::log('Added admin account', "Created admin: {$request->name} ({$request->username})");
    return response()->json(['message' => 'Admin created.', 'admin' => $admin], 201);
});

Route::delete('/api/admin/admins/{id}', function ($id) {
    if (!session('admin_is_super')) {
        return response()->json(['message' => 'Only the super admin can delete admin accounts.'], 403);
    }
    $admin = DB::table('admin_users')->find($id);
    if (!$admin) return response()->json(['message' => 'Not found.'], 404);
    if ($admin->is_super) return response()->json(['message' => 'Cannot delete the super admin.'], 403);
    DB::table('admin_users')->where('id', $id)->delete();
    App\Http\Controllers\AuthController::log('Deleted admin account', "Removed admin: {$admin->name} ({$admin->username})");
    return response()->json(['message' => 'Admin deleted.']);
});

Route::post('/api/admin/admins/{id}/reset-password', function (Request $request, $id) {
    $admin = DB::table('admin_users')->find($id);
    if (!$admin) return response()->json(['message' => 'Not found.'], 404);
    DB::table('admin_users')->where('id', $id)->update([
        'password'   => password_hash($request->password, PASSWORD_BCRYPT),
        'updated_at' => now(),
    ]);
    App\Http\Controllers\AuthController::log('Reset admin password', "Reset password for: {$admin->name} ({$admin->username})");
    return response()->json(['message' => 'Password updated.']);
});

// -------------------------------------------------------
// ACTIVITY LOG API
// -------------------------------------------------------

Route::get('/api/admin/logs', function (Request $request) {
    $query = DB::table('admin_logs')->orderBy('created_at', 'desc');
    if ($request->filled('admin_id')) {
        $query->where('admin_user_id', $request->admin_id);
    }
    return response()->json($query->limit(200)->get());
});

Route::delete('/api/admin/logs', function () {
    DB::table('admin_logs')->truncate();
    App\Http\Controllers\AuthController::log('Cleared activity log', 'All logs wiped');
    return response()->json(['message' => 'Logs cleared.']);
});

// -------------------------------------------------------
// STAFF AUTH
// -------------------------------------------------------

Route::get('/staff/login', [App\Http\Controllers\StaffController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [App\Http\Controllers\StaffController::class, 'login'])->name('staff.login.submit');
Route::get('/staff/logout', [App\Http\Controllers\StaffController::class, 'logout'])->name('staff.logout');

// -------------------------------------------------------
// ADMIN API ROUTES
// -------------------------------------------------------

// Sales summary + best sellers
Route::get('/api/admin/inventory-summary', function () {
    $products = Order::where('status', 'completed')
        ->select(
            'product_name as name',
            DB::raw('SUM(qty) as total_qty'),
            DB::raw('SUM(qty * price) as revenue')
        )
        ->groupBy('product_name')
        ->orderBy('revenue', 'desc')
        ->get();

    $summary = [
        'total'     => $products->sum('revenue'),
        'itemsSold' => $products->sum('total_qty'),
    ];

    return response()->json(['products' => $products, 'summary' => $summary]);
});

// All-time daily revenue for chart
Route::get('/api/admin/sales-chart', function () {
    $data = Order::where('status', 'completed')
        ->select(
            DB::raw('DATE(updated_at) as date'),
            DB::raw('SUM(qty * price) as revenue'),
            DB::raw('COUNT(DISTINCT transaction_id) as orders')
        )
        ->groupBy(DB::raw('DATE(updated_at)'))
        ->orderBy('date', 'asc')
        ->get();

    return response()->json($data);
});

// Get all products for menu management & pricing (includes custom sizes)
Route::get('/api/admin/products', function () {
    $products = Product::orderBy('name')->get()->map(function ($p) {
        $p->custom_sizes = DB::table('product_custom_sizes')
            ->where('product_id', $p->id)
            ->orderBy('temp')->orderBy('label')
            ->get();
        return $p;
    });
    return response()->json($products);
});

// Update product (cost, selling price, per-size prices, active status, sizes_enabled)
Route::post('/api/admin/products/{id}/update', function (Request $request, $id) {
    $product = Product::findOrFail($id);
    $product->selling_price   = $request->selling_price   ?? $product->selling_price;
    $product->material_cost   = $request->material_cost   ?? $product->material_cost;
    $product->price_hot_8oz   = $request->price_hot_8oz   ?? $product->price_hot_8oz;
    $product->price_hot_12oz  = $request->price_hot_12oz  ?? $product->price_hot_12oz;
    $product->price_iced_12oz = $request->price_iced_12oz ?? $product->price_iced_12oz;
    $product->price_iced_16oz = $request->price_iced_16oz ?? $product->price_iced_16oz;
    if ($request->has('is_active')) {
        $product->is_active = $request->is_active;
    }
    if ($request->has('sizes_enabled')) {
        $product->sizes_enabled = json_encode($request->sizes_enabled);
    }
    $product->save();
    App\Http\Controllers\AuthController::log('Updated product', "Updated: {$product->name}");
    return response()->json(['message' => 'Product updated successfully.']);
});

// Update photo for existing product
Route::post('/api/admin/products/{id}/photo', function (Request $request, $id) {
    $product = Product::findOrFail($id);

    if (!$request->hasFile('image')) {
        return response()->json(['message' => 'No image provided.'], 422);
    }

    if ($product->image_path && file_exists(public_path('images/products/' . $product->image_path))) {
        @unlink(public_path('images/products/' . $product->image_path));
    }

    $file     = $request->file('image');
    $filename = time() . '_' . $id . '.' . $file->getClientOriginalExtension();
    $dest     = public_path('images/products');
    if (!file_exists($dest)) mkdir($dest, 0777, true);
    $file->move($dest, $filename);

    $product->image_path = $filename;
    $product->save();

    App\Http\Controllers\AuthController::log('Updated product photo', "Changed photo for: {$product->name}");
    return response()->json(['message' => 'Photo updated.', 'image_path' => $filename]);
});

// Add new product (with optional image + recipe)
Route::post('/api/admin/products', function (Request $request) {
    $imagePath = null;

    if ($request->hasFile('image')) {
        $file      = $request->file('image');
        $filename  = time() . '.' . $file->getClientOriginalExtension();
        $dest      = public_path('images/products');
        if (!file_exists($dest)) mkdir($dest, 0777, true);
        $file->move($dest, $filename);
        $imagePath = $filename;
    }

    $product = Product::create([
        'name'            => $request->name,
        'selling_price'   => $request->selling_price  ?? 0,
        'material_cost'   => $request->material_cost  ?? 0,
        'category'        => 'Coffee',
        'image_path'      => $imagePath,
        'price_hot_8oz'   => $request->price_hot_8oz   ?? 95,
        'price_hot_12oz'  => $request->price_hot_12oz  ?? 100,
        'price_iced_12oz' => $request->price_iced_12oz ?? 110,
        'price_iced_16oz' => $request->price_iced_16oz ?? 115,
        'is_active'       => true,
    ]);

    App\Http\Controllers\AuthController::log('Added product', "Added product: {$product->name}");
    return response()->json(['message' => 'Product added.', 'product' => $product], 201);
});

// Delete product
Route::delete('/api/admin/products/{id}', function ($id) {
    $product = Product::findOrFail($id);
    if ($product->image_path && file_exists(public_path('images/products/' . $product->image_path))) {
        @unlink(public_path('images/products/' . $product->image_path));
    }
    DB::table('product_recipes')->where('product_id', $id)->delete();
    DB::table('product_custom_sizes')->where('product_id', $id)->delete();
    App\Http\Controllers\AuthController::log('Deleted product', "Deleted product: {$product->name}");
    $product->delete();
    return response()->json(['message' => 'Product deleted.']);
});

// -------------------------------------------------------
// CUSTOM SIZES API
// -------------------------------------------------------

Route::post('/api/admin/products/{id}/custom-sizes', function (Request $request, $id) {
    $product = Product::findOrFail($id);
    if (!$request->label || !$request->temp) {
        return response()->json(['message' => 'Label and temp are required.'], 422);
    }
    $sizeId = DB::table('product_custom_sizes')->insertGetId([
        'product_id' => $id,
        'label'      => $request->label,
        'temp'       => $request->temp,
        'price'      => $request->price ?? 0,
        'is_enabled' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    App\Http\Controllers\AuthController::log('Added custom size', "{$product->name}: {$request->temp} {$request->label}");
    $size = DB::table('product_custom_sizes')->find($sizeId);
    return response()->json(['message' => 'Custom size added.', 'size' => $size], 201);
});

Route::post('/api/admin/custom-sizes/{sizeId}/update', function (Request $request, $sizeId) {
    DB::table('product_custom_sizes')->where('id', $sizeId)->update([
        'price'      => $request->price ?? 0,
        'is_enabled' => $request->is_enabled ?? true,
        'updated_at' => now(),
    ]);
    return response()->json(['message' => 'Size updated.']);
});

Route::delete('/api/admin/custom-sizes/{sizeId}', function ($sizeId) {
    DB::table('product_custom_sizes')->where('id', $sizeId)->delete();
    return response()->json(['message' => 'Size deleted.']);
});

// -------------------------------------------------------
// ADMIN STAFF MANAGEMENT API
// -------------------------------------------------------

Route::get('/api/admin/staff', function () {
    return response()->json(
        DB::table('staff')->orderBy('name')->get(['id', 'name', 'username', 'created_at'])
    );
});

Route::post('/api/admin/staff', function (Request $request) {
    $exists = DB::table('staff')->where('username', $request->username)->exists();
    if ($exists) {
        return response()->json(['message' => 'Username already taken.'], 422);
    }
    $id = DB::table('staff')->insertGetId([
        'name'       => $request->name,
        'username'   => $request->username,
        'password'   => password_hash($request->password, PASSWORD_BCRYPT),
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $staff = DB::table('staff')->find($id);
    App\Http\Controllers\AuthController::log('Added staff account', "Created staff: {$request->name} ({$request->username})");
    return response()->json(['message' => 'Staff created.', 'staff' => $staff], 201);
});

Route::delete('/api/admin/staff/{id}', function ($id) {
    $staffMember = DB::table('staff')->find($id);
    DB::table('staff')->where('id', $id)->delete();
    App\Http\Controllers\AuthController::log('Deleted staff account', "Removed: " . ($staffMember ? "{$staffMember->name} ({$staffMember->username})" : "ID $id"));
    return response()->json(['message' => 'Staff deleted.']);
});

Route::post('/api/admin/staff/{id}/reset-password', function (Request $request, $id) {
    $staffMember = DB::table('staff')->find($id);
    DB::table('staff')->where('id', $id)->update([
        'password'   => password_hash($request->password, PASSWORD_BCRYPT),
        'updated_at' => now(),
    ]);
    App\Http\Controllers\AuthController::log('Reset staff password', "Reset password for: " . ($staffMember ? $staffMember->name : "ID $id"));
    return response()->json(['message' => 'Password updated.']);
});

// -------------------------------------------------------
// BARISTA & DISPLAY PAGES
// -------------------------------------------------------

Route::get('/barista', function () {
    return view('barista');
})->name('barista.index');

Route::get('/display', function () {
    return view('display');
})->name('display.index');

// -------------------------------------------------------
// BARISTA / DISPLAY API ROUTES
// -------------------------------------------------------

Route::get('/api/barista/orders', function () {
    return Order::whereIn('prep_status', ['pending', 'preparing', 'ready'])
                ->orderBy('created_at', 'asc')
                ->get();
});

Route::get('/api/display/orders', function () {
    return Order::whereIn('prep_status', ['pending', 'preparing', 'ready'])
                ->orderBy('updated_at', 'desc')
                ->get();
});

Route::post('/api/orders/{id}/status', function (Request $request, $id) {
    $order = Order::findOrFail($id);
    $order->update(['prep_status' => $request->prep_status]);
    return response()->json(['message' => 'Status Updated']);
});

// -------------------------------------------------------
// FORGOT PASSWORD (OTP FLOW)
// -------------------------------------------------------

Route::get('/admin/forgot-password', [AuthController::class, 'showForgotPassword'])->name('admin.forgot-password');
Route::post('/admin/forgot-password', [AuthController::class, 'sendOtp'])->name('admin.send-otp');
Route::get('/admin/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('admin.verify-otp');
Route::post('/admin/verify-otp', [AuthController::class, 'verifyOtp'])->name('admin.verify-otp.submit');
Route::get('/admin/reset-password', [AuthController::class, 'showResetPassword'])->name('admin.reset-password');
Route::post('/admin/reset-password', [AuthController::class, 'resetPassword'])->name('admin.reset-password.submit');

// -------------------------------------------------------
// RAW MATERIALS API
// -------------------------------------------------------

Route::get('/api/admin/raw-materials', function () {
    return response()->json(
        DB::table('raw_materials')->orderBy('sku')->get()
    );
});

Route::post('/api/admin/raw-materials', function (Request $request) {
    $sku = strtoupper(trim($request->sku));
    if (!$sku || !$request->name || !$request->unit) {
        return response()->json(['message' => 'SKU, name, and unit are required.'], 422);
    }
    if (DB::table('raw_materials')->where('sku', $sku)->exists()) {
        return response()->json(['message' => 'SKU already exists.'], 422);
    }
    $id = DB::table('raw_materials')->insertGetId([
        'sku'        => $sku,
        'name'       => $request->name,
        'unit'       => $request->unit,
        'unit_price' => $request->unit_price ?? 0,
        'supplier'   => $request->supplier ?? null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    $material = DB::table('raw_materials')->find($id);
    App\Http\Controllers\AuthController::log('Added raw material', "Added: {$material->name} ({$sku})");
    return response()->json(['message' => 'Raw material added.', 'raw_material' => $material], 201);
});

Route::post('/api/admin/raw-materials/{sku}/update', function (Request $request, $sku) {
    DB::table('raw_materials')
        ->where('sku', $sku)
        ->update([
            'unit_price' => $request->unit_price,
            'supplier'   => $request->supplier ?? DB::table('raw_materials')->where('sku', $sku)->value('supplier'),
            'updated_at' => now(),
        ]);

    $affectedProducts = DB::table('product_recipes')
        ->where('raw_material_sku', $sku)
        ->distinct('product_id')
        ->pluck('product_id');

    foreach ($affectedProducts as $productId) {
        $totalCost = DB::table('product_recipes as pr')
            ->join('raw_materials as rm', 'pr.raw_material_sku', '=', 'rm.sku')
            ->where('pr.product_id', $productId)
            ->sum(DB::raw('pr.qty * rm.unit_price'));
        DB::table('products')
            ->where('id', $productId)
            ->update(['material_cost' => round($totalCost, 2), 'updated_at' => now()]);
    }

    App\Http\Controllers\AuthController::log('Updated raw material', "SKU $sku price updated, {$affectedProducts->count()} products recalculated");
    return response()->json([
        'message'           => 'Price updated and material costs recalculated.',
        'affected_products' => count($affectedProducts),
    ]);
});

Route::delete('/api/admin/raw-materials/{sku}', function ($sku) {
    $mat = DB::table('raw_materials')->where('sku', $sku)->first();
    if (!$mat) return response()->json(['message' => 'Not found.'], 404);

    $affectedProducts = DB::table('product_recipes')
        ->where('raw_material_sku', $sku)
        ->distinct('product_id')
        ->pluck('product_id');

    DB::table('product_recipes')->where('raw_material_sku', $sku)->delete();
    DB::table('raw_materials')->where('sku', $sku)->delete();

    foreach ($affectedProducts as $productId) {
        $totalCost = DB::table('product_recipes as pr')
            ->join('raw_materials as rm', 'pr.raw_material_sku', '=', 'rm.sku')
            ->where('pr.product_id', $productId)
            ->sum(DB::raw('pr.qty * rm.unit_price'));
        DB::table('products')
            ->where('id', $productId)
            ->update(['material_cost' => round($totalCost, 2), 'updated_at' => now()]);
    }

    App\Http\Controllers\AuthController::log('Deleted raw material', "Removed: {$mat->name} ({$sku})");
    return response()->json(['message' => 'Raw material deleted and costs recalculated.']);
});

// -------------------------------------------------------
// PRODUCT RECIPE API
// -------------------------------------------------------

Route::get('/api/admin/products/{id}/recipe', function ($id) {
    $recipe = DB::table('product_recipes as pr')
        ->join('raw_materials as rm', 'pr.raw_material_sku', '=', 'rm.sku')
        ->where('pr.product_id', $id)
        ->select(
            'rm.sku', 'rm.name', 'rm.unit', 'rm.unit_price', 'pr.qty',
            DB::raw('pr.qty * rm.unit_price as line_total')
        )
        ->get();
    return response()->json($recipe);
});

Route::post('/api/admin/products/{id}/recipe', function (Request $request, $id) {
    $lines = $request->input('lines', []);
    DB::table('product_recipes')->where('product_id', $id)->delete();
    foreach ($lines as $line) {
        DB::table('product_recipes')->insert([
            'product_id'       => $id,
            'raw_material_sku' => $line['sku'],
            'qty'              => $line['qty'],
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }
    $totalCost = DB::table('product_recipes as pr')
        ->join('raw_materials as rm', 'pr.raw_material_sku', '=', 'rm.sku')
        ->where('pr.product_id', $id)
        ->sum(DB::raw('pr.qty * rm.unit_price'));
    $materialCost = round($totalCost, 2);
    DB::table('products')->where('id', $id)->update([
        'material_cost' => $materialCost,
        'updated_at'    => now(),
    ]);
    App\Http\Controllers\AuthController::log('Saved product recipe', "Product ID $id — material cost: ₱$materialCost");
    return response()->json([
        'message'       => 'Recipe saved and material cost recalculated.',
        'material_cost' => $materialCost,
    ]);
});

Route::post('/api/admin/recalculate-all-costs', function () {
    $products = DB::table('products')->pluck('id');
    $updated  = 0;
    foreach ($products as $productId) {
        $totalCost = DB::table('product_recipes as pr')
            ->join('raw_materials as rm', 'pr.raw_material_sku', '=', 'rm.sku')
            ->where('pr.product_id', $productId)
            ->sum(DB::raw('pr.qty * rm.unit_price'));
        if ($totalCost > 0) {
            DB::table('products')
                ->where('id', $productId)
                ->update(['material_cost' => round($totalCost, 2), 'updated_at' => now()]);
            $updated++;
        }
    }
    return response()->json(['message' => "Recalculated costs for $updated products."]);
});
