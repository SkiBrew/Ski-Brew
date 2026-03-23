<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management | Ski Brew</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --navy: #000067; --camel: #C19A6B; --light: #f8f9fa; }
        body { font-family: 'Inter', sans-serif; background-color: #f1f3f5; color: #333; }
        .navbar-custom { background-color: var(--navy); padding: 1.5rem; border-bottom: 4px solid var(--camel); }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .card-header { border-radius: 15px 15px 0 0 !important; font-weight: 800; text-transform: uppercase; padding: 1.25rem; }
        .btn-navy { background-color: var(--navy); color: white; font-weight: 700; border-radius: 8px; padding: 12px; }
        .btn-camel { background-color: var(--camel); color: white; font-weight: 700; border-radius: 8px; padding: 12px; }
        .form-label { font-weight: 700; color: var(--navy); font-size: 0.85rem; text-transform: uppercase; }
        .form-control, .form-select { border: 2px solid #eee; border-radius: 10px; padding: 12px; }
        .relay-badge { background-color: #fff4e6; border-left: 4px solid var(--camel); padding: 15px; border-radius: 8px; }
    </style>
</head>
<body>

<nav class="navbar-custom mb-5 shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="text-white fw-bold m-0">MENU MANAGEMENT</h2>
        <a href="{{ route('pos.index') }}" class="btn btn-outline-light fw-bold px-4 rounded-pill">← BACK TO POS</a>
    </div>
</nav>

<div class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white text-navy border-bottom"><span class="fs-5">✨ Add New Beverage</span></div>
                <div class="card-body p-4">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Beverage Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                        </div>
                        <div class="relay-badge mb-4">
                            <div class="small fw-bold text-muted">SAFETY PROTOCOL:</div>
                            <div class="small text-warning-emphasis">⚠️ Sync: Exhaust/Mixing ON with Heater [cite: 2026-02-12].</div>
                        </div>
                        <button type="submit" class="btn btn-camel w-100">ADD TO MENU</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header text-white" style="background-color: var(--camel);"><span class="fs-5">📸 Update Photo</span></div>
                <div class="card-body p-4">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label">Select Beverage</label>
                            <select name="product_id" class="form-select">
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">New Photo</label>
                            <input type="file" name="image" class="form-control" accept="image/*" required>
                        </div>
                        <button type="submit" class="btn btn-navy w-100">UPDATE PHOTO</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white text-danger border-bottom"><span class="fs-5">🗑️ Manage Existing Menu</span></div>
                <div class="card-body p-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th class="ps-4 py-3">Product Name</th><th class="text-end pe-4 py-3">Action</th></tr>
                        </thead>
                        <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $product->name }}</td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete {{ $product->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">REMOVE</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
