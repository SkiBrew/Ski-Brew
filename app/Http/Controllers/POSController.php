<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order; // Make sure to create this Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class POSController extends Controller
{
    /**
     * Display the main Ski Brew POS interface with Recent Orders.
     */
    public function index()
    {
        $products = Product::all();

        // Fetch the 10 most recent orders for the history panel
        $recentOrders = DB::table('orders')->latest()->take(10)->get();

        return view('welcome', compact('products', 'recentOrders'));
    }

    /**
     * Logic to log a completed order into the history.
     */
    public function storeOrder(Request $request)
    {
        // 1. Validate the order data
        $request->validate([
            'product_name' => 'required|string',
            'price' => 'required|numeric',
        ]);

        // 2. Create the record
        // This should trigger after your relay/heater process confirms success
        DB::table('orders')->insert([
            'product_name' => $request->product_name,
            'price' => $request->price,
            'completed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['success' => 'Order logged to history']);
    }

    public function create()
    {
        $products = Product::all();
        return view('products.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'image'      => 'required|image|mimes:jpeg,png,jpg|max:10240',
            'name'       => $request->filled('product_id') ? 'nullable' : 'required|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('images/products');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }

            if ($request->filled('product_id')) {
                $product = Product::findOrFail($request->product_id);
                if ($product->image_path && file_exists($destinationPath . '/' . $product->image_path)) {
                    @unlink($destinationPath . '/' . $product->image_path);
                }
                $file->move($destinationPath, $filename);
                $product->image_path = $filename;
                $product->save();
                return back()->with('success', 'Beverage photo updated!');
            }

            $file->move($destinationPath, $filename);
            $newProduct = new Product();
            $newProduct->name = $request->name;
            $newProduct->image_path = $filename;
            $newProduct->selling_price = 0;
            $newProduct->material_cost = 0;
            $newProduct->category = 'Coffee';
            $newProduct->save();

            return redirect()->route('pos.index')->with('success', 'New beverage added with photo!');
        }
        return back()->with('error', 'Image upload failed.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image_path && file_exists(public_path('images/products/' . $product->image_path))) {
            @unlink(public_path('images/products/' . $product->image_path));
        }
        $product->delete();
        return back()->with('success', 'Beverage removed from menu!');
    }
    public function analytics(Request $request)
{
    // Get the selected date from the request, or default to today
    $selectedDate = $request->input('date', date('Y-m-d'));

    // 1. Daily Stats (Revenue and Count)
    $dailyRevenue = Order::whereDate('completed_at', $selectedDate)->sum('price');
    $drinksServed = Order::whereDate('completed_at', $selectedDate)->count();

    // 2. NEW: Monthly Revenue Stats (Current Month)
    $monthlyRevenue = Order::whereMonth('completed_at', date('m'))
                            ->whereYear('completed_at', date('Y'))
                            ->sum('price');

    // 3. Fetch orders for the specific day to show in the table
    $orders = Order::whereDate('completed_at', $selectedDate)
                    ->latest('completed_at')
                    ->get();

    return view('products.analytics', compact(
        'dailyRevenue',
        'drinksServed',
        'monthlyRevenue',
        'orders',
        'selectedDate'
    ));
}

}
