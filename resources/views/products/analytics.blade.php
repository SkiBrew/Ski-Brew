<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics | Ski Brew</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --navy: #000067; --camel: #C19A6B; }
        body { background-color: #f1f3f5; font-family: 'Inter', sans-serif; }
        .navbar-custom { background-color: var(--navy); border-bottom: 4px solid var(--camel); padding: 1rem; }
        .stat-card { border: none; border-radius: 15px; background: white; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); height: 100%; }
        .stat-value { font-size: 2rem; font-weight: 800; color: var(--navy); }
        .btn-navy { background: var(--navy); color: white; border-radius: 8px; transition: 0.3s; }
        .btn-navy:hover { background: #00004c; color: white; }
    </style>
</head>
<body>

<nav class="navbar-custom mb-4 shadow">
    <div class="container d-flex justify-content-between align-items-center">
        <h2 class="text-white fw-bold m-0">SALES ANALYTICS</h2>
        <a href="{{ route('pos.index') }}" class="btn btn-outline-light rounded-pill px-4">BACK TO POS</a>
    </div>
</nav>

<div class="container pb-5">

    <div class="row mb-4">
        <div class="col-md-4">
            <form action="{{ route('products.analytics') }}" method="GET" class="stat-card">
                <label class="form-label fw-bold text-uppercase small text-muted">Select Date to Filter</label>
                <div class="d-flex gap-2">
                    <input type="date" name="date" class="form-control" value="{{ $selectedDate }}">
                    <button type="submit" class="btn btn-navy px-4">FILTER</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card text-center">
                <div class="small text-muted text-uppercase fw-bold mb-1">Daily Revenue</div>
                <div class="stat-value text-navy">₱{{ number_format($dailyRevenue, 2) }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card text-center" style="border-top: 4px solid var(--camel);">
                <div class="small text-muted text-uppercase fw-bold mb-1">Monthly Revenue ({{ date('F') }})</div>
                <div class="stat-value" style="color: var(--camel);">₱{{ number_format($monthlyRevenue, 2) }}</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card text-center">
                <div class="small text-muted text-uppercase fw-bold mb-1">Drinks Served</div>
                <div class="stat-value text-navy">{{ $drinksServed }}</div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold" style="color: var(--navy)">Completed Orders Log</h5>
            <span class="badge bg-light text-dark border">{{ date('M d, Y', strtotime($selectedDate)) }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4 py-3">Time</th>
                            <th class="py-3">Product Description</th>
                            <th class="text-end pe-4 py-3">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 text-muted">{{ date('h:i A', strtotime($order->completed_at)) }}</td>
                            <td class="fw-bold text-navy">{{ $order->product_name }}</td>
                            <td class="text-end pe-4 fw-bold text-success">₱{{ number_format($order->price, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted italic">
                                No transactions recorded for this date.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
