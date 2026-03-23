<!DOCTYPE html>
<html lang="en" x-data="{
    history: {},
    selectedDate: new Date().toISOString().split('T')[0],
    stats: { success: 0, voided: 0, count: 0, avg: 0 },
    returnUrl: '/',
    returnLabel: 'Return to Dashboard',

    init() {
        // Detect where the user came from via ?from= query param
        const params = new URLSearchParams(window.location.search);
        const from = params.get('from');
        if (from === 'admin') {
            this.returnUrl = '/admin/dashboard';
            this.returnLabel = 'Return to Admin Dashboard';
        } else {
            this.returnUrl = '/cashier';
            this.returnLabel = 'Return to Cashier';
        }
        this.fetchHistory();
    },

    async fetchHistory() {
        const res = await fetch(`/api/orders/history?date=${this.selectedDate}`);
        const data = await res.json();

        this.stats = { success: 0, voided: 0, count: 0, avg: 0 };

        this.history = data.reduce((groups, order) => {
            const id = order.transaction_id;
            if (!groups[id]) {
                groups[id] = {
                    customer: order.customer_name,
                    cashier: order.cashier_name || '—',
                    status: order.status,
                    total: 0,
                    items: [],
                    date: new Date(order.updated_at).toLocaleString()
                };
            }
            groups[id].items.push(order);
            const lineTotal = (parseFloat(order.price) * parseInt(order.qty));
            groups[id].total += lineTotal;
            return groups;
        }, {});

        Object.values(this.history).forEach(group => {
            if (group.status === 'completed') {
                this.stats.success += group.total;
                this.stats.count++;
            } else if (group.status === 'cancelled') {
                this.stats.voided += group.total;
            }
        });

        this.stats.avg = this.stats.count > 0 ? (this.stats.success / this.stats.count) : 0;
    }
}" x-init="init()">
<head>
    <meta charset="UTF-8">
    <title>Ski Brew | Sales History</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <style>
        :root { --navy: #000067; --camel: #C19A6B; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .bg-navy { background: var(--navy); color: white; }
        .card-summary { border: none; border-radius: 15px; }
        .text-navy { color: var(--navy); }
        .status-completed { border-left: 8px solid #28a745; }
        .status-cancelled { border-left: 8px solid #dc3545; opacity: 0.7; background: #fff5f5; }
        .badge-completed { background: #28a745; }
        .badge-cancelled { background: #dc3545; }
        .date-picker-custom { max-width: 250px; border-radius: 50px; font-weight: bold; border: 2px solid var(--camel); }
        .table-scroll-wrap {
            overflow-x: auto;
            overflow-y: auto;
            max-height: calc(100vh - 280px);
            border-radius: 0 0 1rem 1rem;
        }
        .table-scroll-wrap::-webkit-scrollbar { width: 6px; height: 6px; }
        .table-scroll-wrap::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 3px; }
        .table-scroll-wrap::-webkit-scrollbar-thumb { background: var(--camel); border-radius: 3px; }
        .sticky-header thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #f8f9fa;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            white-space: nowrap;
        }
    </style>
</head>
<body>

<nav class="navbar bg-navy p-3 shadow-sm mb-4">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <h1 class="h4 m-0 fw-bold">SALES ANALYTICS</h1>

        <div class="d-flex align-items-center gap-2 bg-white p-1 rounded-pill shadow-sm">
            <span class="ps-3 text-dark small fw-bold">SELECT DATE:</span>
            <input type="date"
                   x-model="selectedDate"
                   @change="fetchHistory()"
                   class="form-control date-picker-custom border-0 bg-transparent">
        </div>

        <a :href="returnUrl" class="btn btn-outline-light rounded-pill px-4 fw-bold" x-text="returnLabel"></a>
    </div>
</nav>

<div class="container pb-5">
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card card-summary shadow-sm p-4 bg-white border-start border-success border-5">
                <small class="text-muted fw-bold">SUCCESSFUL SALES</small>
                <h2 class="text-success fw-bold m-0">₱<span x-text="stats.success.toFixed(2)"></span></h2>
                <small class="text-muted" x-text="stats.count + ' Transactions'"></small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-summary shadow-sm p-4 bg-white border-start border-danger border-5">
                <small class="text-muted fw-bold">TOTAL VOIDS</small>
                <h2 class="text-danger fw-bold m-0">₱<span x-text="stats.voided.toFixed(2)"></span></h2>
                <small class="text-muted">Filtered by date</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-summary shadow-sm p-4 bg-navy text-white">
                <small class="opacity-75 fw-bold">AVG. ORDER VALUE</small>
                <h2 class="m-0 fw-bold">₱<span x-text="stats.avg.toFixed(2)"></span></h2>
                <small class="opacity-75">Daily average</small>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <template x-if="Object.keys(history).length === 0">
            <div class="p-5 text-center">
                <h4 class="text-muted">No records found for this date.</h4>
            </div>
        </template>
        <template x-if="Object.keys(history).length > 0">
            <div class="table-scroll-wrap">
                <table class="table align-middle m-0 sticky-header">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Time</th>
                            <th>Customer</th>
                            <th>Cashier</th>
                            <th>Order Details</th>
                            <th>Total</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(group, id) in history" :key="id">
                            <tr :class="'status-' + group.status">
                                <td class="ps-4 small text-muted" x-text="group.date"></td>
                                <td class="fw-bold text-navy" x-text="group.customer"></td>
                                <td>
                                    <span class="badge rounded-pill bg-light text-dark border fw-bold small" x-text="group.cashier"></span>
                                </td>
                                <td>
                                    <template x-for="item in group.items">
                                        <div class="py-1">
                                            <span class="badge bg-secondary me-1" x-text="'x' + item.qty"></span>
                                            <span class="small fw-medium" x-text="item.product_name"></span>
                                        </div>
                                    </template>
                                </td>
                                <td class="fw-bold text-navy">₱<span x-text="group.total.toFixed(2)"></span></td>
                                <td class="pe-4">
                                    <span :class="'badge rounded-pill badge-' + group.status"
                                          x-text="group.status.toUpperCase()"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </template>
    </div>
</div>

</body>
</html>
