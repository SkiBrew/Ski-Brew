<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barista Station | Ski Brew</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <style>
        :root { --navy: #000067; --camel: #C19A6B; }
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .barista-header { background: var(--navy); color: white; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .order-card { border: none; border-radius: 20px; transition: transform 0.2s; }
        .status-preparing { border-top: 10px solid #ffc107; }
        .status-pending { border-top: 10px solid #6c757d; }
        .status-ready { border-top: 10px solid #28a745; }
        .item-list { background: #f8f9fa; border-radius: 10px; padding: 10px; }
        .order-num-badge { background: var(--camel); color: white; border-radius: 10px; padding: 4px 12px; font-size: 1.1rem; font-weight: 800; letter-spacing: 1px; }
    </style>
</head>
<body x-data="baristaApp()">

    <div class="barista-header d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/ski-brew-logo.png') }}"
                 width="50"
                 class="rounded-circle bg-white p-1 me-3 shadow-sm"
                 alt="Ski Brew Logo">
            <h2 class="fw-bold m-0">BARISTA STATION</h2>
        </div>
    </div>

    <div class="container-fluid px-4">
        <div class="row g-4">
            <template x-for="group in orders" :key="group.transaction_id">
                <div class="col-md-4 col-lg-3">
                    <div class="card order-card shadow-sm h-100" :class="'status-' + group.prep_status">
                        <div class="card-body d-flex flex-column">

                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="order-num-badge" x-text="'#' + group.order_number"></span>
                                        <h5 class="fw-bold m-0" x-text="group.customer_name"></h5>
                                    </div>
                                    <small class="text-muted" x-text="group.time"></small>
                                </div>
                                <span class="badge rounded-pill"
                                      :class="group.prep_status === 'preparing' ? 'bg-warning text-dark' : group.prep_status === 'ready' ? 'bg-success' : 'bg-secondary'"
                                      x-text="group.prep_status.toUpperCase()">
                                </span>
                            </div>

                            <div class="item-list flex-grow-1 mb-3">
                                <template x-for="item in group.items" :key="item.name">
                                    <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                                        <span class="fw-bold small" x-text="item.name"></span>
                                        <span class="badge bg-secondary rounded-pill" x-text="'x' + item.qty"></span>
                                    </div>
                                </template>
                            </div>

                            <div class="d-grid gap-2">
                                <button x-show="group.prep_status === 'pending'"
                                        @click="updateGroupStatus(group, 'preparing')"
                                        class="btn btn-warning fw-bold py-2 rounded-pill">
                                    START PREPARING
                                </button>
                                <button x-show="group.prep_status === 'preparing'"
                                        @click="updateGroupStatus(group, 'ready')"
                                        class="btn btn-success fw-bold py-2 rounded-pill">
                                    READY TO SERVE
                                </button>
                                <button x-show="group.prep_status === 'ready'"
                                        @click="updateGroupStatus(group, 'completed')"
                                        class="btn fw-bold py-2 rounded-pill text-white"
                                        style="background: var(--navy);">
                                    DONE / CLAIMED
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <script>
        function baristaApp() {
            return {
                orders: [],
                knownOrderIds: null,

                playDing() {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const times = [0, 0.18, 0.36];
                    times.forEach(t => {
                        const o = ctx.createOscillator();
                        const g = ctx.createGain();
                        o.connect(g); g.connect(ctx.destination);
                        o.type = 'sine';
                        o.frequency.setValueAtTime(880, ctx.currentTime + t);
                        o.frequency.setValueAtTime(1100, ctx.currentTime + t + 0.08);
                        g.gain.setValueAtTime(0.4, ctx.currentTime + t);
                        g.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + t + 0.15);
                        o.start(ctx.currentTime + t);
                        o.stop(ctx.currentTime + t + 0.15);
                    });
                },

                async fetchOrders() {
                    const res = await fetch('/api/barista/orders');
                    const data = await res.json();

                    const grouped = {};
                    data.forEach(order => {
                        const tid = order.transaction_id || 'solo-' + order.id;
                        if (!grouped[tid]) {
                            grouped[tid] = {
                                transaction_id: tid,
                                order_number: order.order_number || '???',
                                customer_name: order.customer_name,
                                prep_status: order.prep_status,
                                time: new Date(order.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                                items: [],
                                ids: []
                            };
                        }
                        grouped[tid].items.push({ name: order.product_name, qty: order.qty });
                        grouped[tid].ids.push(order.id);

                        const statusRank = { pending: 0, preparing: 1, ready: 2 };
                        if (statusRank[order.prep_status] > statusRank[grouped[tid].prep_status]) {
                            grouped[tid].prep_status = order.prep_status;
                        }
                    });

                    // Play ding only when orders arrive to an empty queue
                    const newIds = Object.keys(grouped);
                    if (this.knownOrderIds !== null && this.knownOrderIds.length === 0 && newIds.length > 0) {
                        this.playDing();
                    }
                    this.knownOrderIds = newIds;
                    this.orders = Object.values(grouped);
                },

                async updateGroupStatus(group, status) {
                    await Promise.all(group.ids.map(id =>
                        fetch(`/api/orders/${id}/status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ prep_status: status })
                        })
                    ));
                    this.fetchOrders();
                },

                init() {
                    this.fetchOrders();
                    setInterval(() => this.fetchOrders(), 4000);
                }
            }
        }
    </script>
</body>
</html>
