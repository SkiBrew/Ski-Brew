<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Status | Ski Brew</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <style>
        :root { --navy: #000067; --camel: #C19A6B; }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: radial-gradient(ellipse at center, #000080 0%, #000040 100%);
            overflow: hidden; color: white;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh; display: flex; flex-direction: column;
        }

        /* HEADER */
        .display-header {
            text-align: center;
            padding: 18px 20px 10px;
        }
        .display-header img {
            width: 55px; height: 55px; border-radius: 50%;
            border: 3px solid var(--camel); margin-bottom: 6px;
        }
        .display-header h1 {
            font-size: 2.2rem; font-weight: 900;
            color: var(--camel); letter-spacing: 4px; margin: 0;
        }
        .display-clock {
            font-size: 1.1rem;
            font-weight: 800;
            color: rgba(255,255,255,0.8);
            margin-top: 6px;
            letter-spacing: 2px;
        }

        /* COLUMNS WRAPPER */
        .columns {
            display: flex;
            flex: 1;
            padding: 20px 30px 30px;
            gap: 30px;
            overflow: hidden;
        }

        /* BOTH COLUMNS */
        .col-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: rgba(10, 10, 80, 0.6);
            border: 2px solid var(--camel);
            border-radius: 20px;
            overflow: hidden;
        }

        .col-panel .col-title {
            font-size: 1.8rem;
            font-weight: 900;
            letter-spacing: 2px;
            color: var(--navy);
            background: var(--camel);
            padding: 18px;
            text-align: center;
        }

        .col-panel .col-body {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            display: flex;
            flex-wrap: wrap;
            align-content: flex-start;
            justify-content: center;
            gap: 12px;
        }

        /* ORDER CARDS */
        .order-card {
            background: white;
            color: var(--navy);
            border-radius: 14px;
            padding: 16px 28px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
        }
        .order-card .order-num {
            font-size: 2rem;
            font-weight: 900;
            color: var(--camel);
            line-height: 1;
        }
        .order-card .order-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #666;
            margin-top: 4px;
        }

        /* Pulsing ready cards */
        .ready-card {
            border: 3px solid var(--camel);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%   { transform: scale(1); box-shadow: 0 6px 18px rgba(0,0,0,0.3); }
            50%  { transform: scale(1.05); box-shadow: 0 10px 28px rgba(193,154,107,0.4); }
            100% { transform: scale(1); box-shadow: 0 6px 18px rgba(0,0,0,0.3); }
        }

        /* Empty state */
        .empty-state {
            color: rgba(255,255,255,0.3);
            font-size: 1rem;
            font-style: italic;
            text-align: center;
            width: 100%;
            margin-top: 40px;
        }
    </style>
</head>
<body x-data="displayApp()">

    {{-- HEADER --}}
    <div class="display-header">
        <img src="{{ asset('images/ski-brew-logo.png') }}" alt="Ski Brew Logo">
        <h1>SKI BREW</h1>
        <div class="display-clock" x-text="clock"></div>
    </div>

    {{-- COLUMNS --}}
    <div class="columns">

        {{-- LEFT: PREPARING --}}
        <div class="col-panel">
            <div class="col-title">PREPARING</div>
            <div class="col-body">
                <template x-if="preparing.length === 0">
                    <div class="empty-state">No orders being prepared</div>
                </template>
                <template x-for="group in preparing" :key="group.transaction_id">
                    <div class="order-card">
                        <div class="order-num" x-text="'#' + group.order_number"></div>
                        <div class="order-name" x-text="group.customer_name"></div>
                    </div>
                </template>
            </div>
        </div>

        {{-- RIGHT: READY TO CLAIM --}}
        <div class="col-panel">
            <div class="col-title">READY TO CLAIM</div>
            <div class="col-body">
                <template x-if="ready.length === 0">
                    <div class="empty-state">No orders ready yet</div>
                </template>
                <template x-for="group in ready" :key="group.transaction_id">
                    <div class="order-card ready-card">
                        <div class="order-num" x-text="'#' + group.order_number"></div>
                        <div class="order-name" x-text="group.customer_name"></div>
                    </div>
                </template>
            </div>
        </div>

    </div>

    <script>
        function displayApp() {
            return {
                preparing: [],
                ready: [],
                clock: '',

                updateClock() {
                    const now = new Date();
                    this.clock = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                },

                async fetchStatus() {
                    const res = await fetch('/api/display/orders');
                    const data = await res.json();

                    const grouped = {};
                    data.forEach(order => {
                        const tid = order.transaction_id || 'solo-' + order.id;
                        if (!grouped[tid]) {
                            grouped[tid] = {
                                transaction_id: tid,
                                order_number: order.order_number || '???',
                                customer_name: order.customer_name,
                                prep_status: order.prep_status
                            };
                        }
                    });

                    const groups = Object.values(grouped);
                    this.preparing = groups.filter(g => g.prep_status === 'preparing');
                    this.ready = groups.filter(g => g.prep_status === 'ready');
                },

                init() {
                    this.fetchStatus();
                    this.updateClock();
                    setInterval(() => this.fetchStatus(), 3000);
                    setInterval(() => this.updateClock(), 1000);
                }
            }
        }
    </script>
</body>
</html>
