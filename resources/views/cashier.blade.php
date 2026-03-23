<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ski Brew | Cashier Dashboard</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script>
    function sbNotify(message, type = 'success') {
        const icons  = { success:'✅', error:'❌', warning:'⚠️', info:'ℹ️' };
        const colors = {
            success: { bg:'#000067', border:'#C19A6B' },
            error:   { bg:'#b71c1c', border:'#ef9a9a' },
            warning: { bg:'#c65100', border:'#ffcc80' },
            info:    { bg:'#01579b', border:'#81d4fa' },
        };
        const c = colors[type] || colors.success;
        const el = document.createElement('div');
        el.style.cssText = `position:fixed;top:24px;left:50%;transform:translateX(-50%) translateY(-16px);
            background:${c.bg};color:white;padding:14px 22px;border-radius:16px;
            box-shadow:0 8px 32px rgba(0,0,0,0.22);z-index:99999;
            display:flex;align-items:center;gap:12px;max-width:92vw;min-width:280px;
            border:1.5px solid ${c.border};font-family:'Segoe UI',sans-serif;
            opacity:0;transition:opacity 0.28s ease,transform 0.28s ease;`;
        el.innerHTML = `<span style="font-size:1.25rem;flex-shrink:0">${icons[type]||'ℹ️'}</span>
                        <span style="font-size:0.93rem;font-weight:600;line-height:1.4">${message}</span>`;
        document.body.appendChild(el);
        requestAnimationFrame(() => { el.style.opacity='1'; el.style.transform='translateX(-50%) translateY(0)'; });
        setTimeout(() => {
            el.style.opacity='0'; el.style.transform='translateX(-50%) translateY(-16px)';
            setTimeout(() => el.remove(), 320);
        }, 3500);
    }
    function sbConfirm(message, subtext = '') {
        return new Promise(resolve => {
            const overlay = document.getElementById('sb-confirm-overlay');
            document.getElementById('sb-confirm-message').textContent = message;
            const sub = document.getElementById('sb-confirm-subtext');
            sub.textContent = subtext; sub.style.display = subtext ? 'block' : 'none';
            overlay.style.display = 'flex';
            window._sbConfirmResolve = resolve;
        });
    }
    function sbConfirmAnswer(val) {
        document.getElementById('sb-confirm-overlay').style.display = 'none';
        if (window._sbConfirmResolve) { window._sbConfirmResolve(val); window._sbConfirmResolve = null; }
    }
    </script>
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <style>
        :root { --navy: #000067; --camel: #C19A6B; }
        body { background-color: #f1f3f5; font-family: 'Segoe UI', sans-serif; padding-bottom: 80px; }
        .navy-bg { background-color: var(--navy); color: white; }
        .order-card { border-radius: 20px; border: none; border-top: 8px solid var(--camel); transition: transform 0.2s; }
        .qty-badge { background: var(--camel); color: white; border-radius: 6px; padding: 2px 8px; font-size: 0.85rem; font-weight: bold; margin-right: 10px; }
        .item-row { border-bottom: 1px solid #eee; padding: 12px 0; }
        .item-row:last-child { border-bottom: none; }
        .change-box { background: #e8f5e9; border-radius: 12px; padding: 15px; border: 2px dashed #2e7d32; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body x-data="{
    orders: {},
    knownOrderIds: null,
    showReceipt: false,
    receiptData: null,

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
        try {
            const res = await fetch('/api/orders/pending');
            if (!res.ok) {
                console.error('Failed to fetch orders, status:', res.status);
                return;
            }
            const data = await res.json();

            const grouped = data.reduce((groups, order) => {
                const id = (order.transaction_id && order.transaction_id !== null)
                    ? String(order.transaction_id)
                    : 'solo-' + order.id;

                if (!groups[id]) {
                    groups[id] = {
                        customer_name: order.customer_name || 'Guest',
                        transaction_id: id,
                        order_number: order.order_number || order.id || '???',
                        items: {},
                        total: 0,
                        time: new Date(order.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }),
                        amountPaid: 0
                    };
                }
                const itemName = order.product_name;
                const parsedQty = parseInt(order.qty || 1);
                const unitPrice = parseFloat(order.price);

                if (!groups[id].items[itemName]) {
                    groups[id].items[itemName] = { name: itemName, qty: parsedQty, price: unitPrice, ids: [order.id] };
                } else {
                    groups[id].items[itemName].qty += parsedQty;
                    groups[id].items[itemName].ids.push(order.id);
                }
                groups[id].total += (unitPrice * parsedQty);
                return groups;
            }, {});

            Object.keys(grouped).forEach(id => {
                if (this.orders[id]) grouped[id].amountPaid = this.orders[id].amountPaid;
            });

            const newIds = Object.keys(grouped);

            if (this.knownOrderIds !== null) {
                const hasNew = newIds.some(id => !this.knownOrderIds.includes(id));
                if (hasNew) this.playDing();
            }

            this.knownOrderIds = newIds;
            this.orders = grouped;
        } catch (e) {
            console.error('Error fetching orders:', e);
        }
    },

    async completeTransaction(transactionId) {
        const orderData = this.orders[transactionId];
        const allIds = Object.values(orderData.items).flatMap(item => item.ids);

        this.receiptData = {
            customer_name: orderData.customer_name,
            order_number:  orderData.order_number,
            items:         Object.values(orderData.items),
            total:         orderData.total,
            amountPaid:    orderData.amountPaid,
            change:        orderData.amountPaid - orderData.total,
        };
        this.showReceipt = true;

        const currentOrders = { ...this.orders };
        delete currentOrders[transactionId];
        this.orders = currentOrders;
        try {
            await Promise.all(allIds.map(id =>
                fetch('/orders/' + id + '/complete', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
                })
            ));
            sbNotify('Order completed!', 'success');
        } catch (err) {
            console.error('Error completing order:', err);
            sbNotify('Failed to complete order. Refreshing...', 'error');
            this.fetchOrders();
        }
    },

    async confirmLogout() {
        if (!await sbConfirm('Log out?', 'You will be returned to the staff login page.')) return;
        window.location.href = '{{ route("staff.logout") }}';
    },

    async cancelTransaction(transactionId) {
        if (!await sbConfirm('Cancel this entire order?', 'This action cannot be undone.')) return;
        try {
            const res = await fetch('/orders/transaction/' + transactionId, {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
            });
            if (res.ok) {
                const currentOrders = { ...this.orders };
                delete currentOrders[transactionId];
                this.orders = currentOrders;
                sbNotify('Order cancelled.', 'warning');
            } else {
                sbNotify('Failed to cancel the order. Please try again.', 'error');
            }
        } catch (err) {
            console.error('Error cancelling order:', err);
            sbNotify('A system error occurred.', 'error');
        }
    }
}" x-init="fetchOrders(); setInterval(() => fetchOrders(), 3000)">

{{-- CSRF meta tag --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<nav class="navbar navy-bg p-3 shadow-sm">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.login') }}" class="text-decoration-none">
                <img src="{{ asset('images/ski-brew-logo.png') }}"
                     width="45"
                     class="rounded-circle bg-white p-1 me-3 shadow-sm"
                     style="cursor: pointer;"
                     title="Admin Access">
            </a>
            <h1 class="h4 m-0 fw-bold">CASHIER DASHBOARD</h1>
        </div>

        <div class="d-flex gap-2 align-items-center">
            <span class="text-white opacity-75 small fw-bold me-1">
                👤 {{ session('staff_name') }}
            </span>
            <a href="{{ route('history.index') }}?from=cashier"
               class="btn btn-outline-light rounded-pill px-4 fw-bold shadow-sm">
                Sales History
            </a>
            <button @click="confirmLogout()" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                🚪 Logout
            </button>
        </div>
    </div>
</nav>

<div class="container py-5">
    <template x-if="Object.keys(orders).length === 0">
        <div class="text-center py-5">
            <h3 class="text-muted">No pending orders. Time for a coffee break! ☕</h3>
        </div>
    </template>

    <div class="row g-4">
        <template x-for="(group, transId) in orders" :key="transId">
            <div class="col-md-6 col-lg-4">
                <div class="card order-card shadow-lg p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h4 class="fw-bold text-navy m-0" x-text="group.customer_name"></h4>
                            <span class="text-muted small" x-text="group.time"></span>
                        </div>
                        <span class="badge fs-6 px-3 py-2"
                              style="background: var(--camel); color: white; border-radius: 10px;"
                              x-text="'#' + group.order_number"></span>
                    </div>

                    <div class="order-items mb-4 flex-grow-1" style="min-height: 100px;">
                        <template x-for="item in Object.values(group.items)" :key="item.name">
                            <div class="item-row d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="qty-badge" x-text="'x' + item.qty"></span>
                                    <span class="text-dark fw-medium" x-text="item.name"></span>
                                </div>
                                <span class="text-muted small fw-bold">₱<span x-text="(item.price * item.qty).toFixed(2)"></span></span>
                            </div>
                        </template>
                    </div>

                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold text-muted">TOTAL DUE</span>
                            <h3 class="m-0 fw-bold text-navy">₱<span x-text="group.total.toFixed(2)"></span></h3>
                        </div>

                        <div class="payment-section">
                            <label class="small fw-bold text-muted mb-1">CASH RECEIVED</label>
                            <div class="input-group mb-3">
                                <span class="input-group-text">₱</span>
                                <input type="number" x-model.number="group.amountPaid" class="form-control form-control-lg fw-bold" placeholder="0.00" min="0">
                            </div>

                            <div class="change-box text-center mb-3">
                                <small class="text-success fw-bold d-block" style="font-size: 0.7rem;">Change to Give</small>
                                <h2 class="m-0 text-success fw-bold">
                                    ₱<span x-text="group.amountPaid >= group.total
                                        ? (group.amountPaid - group.total).toFixed(2)
                                        : '0.00'"></span>
                                </h2>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button @click="cancelTransaction(transId)"
                                    class="btn btn-outline-danger flex-grow-1 py-3 fw-bold rounded-pill shadow-sm">
                                CANCEL
                            </button>
                            <button @click="completeTransaction(transId)"
                                    class="btn navy-bg flex-grow-1 py-3 fw-bold rounded-pill shadow"
                                    :disabled="group.amountPaid < group.total">
                                COMPLETE
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</div>

{{-- RECEIPT MODAL --}}
<div x-show="showReceipt" x-cloak
     style="position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;">
    <div style="background:white;border-radius:16px;padding:24px;max-width:380px;width:100%;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,0.3);">

        <div id="receipt-printable" style="font-family:'Courier New',Courier,monospace;font-size:12px;color:#000;background:#fff;width:100%;">

            <div style="text-align:center;margin-bottom:8px;">
                <img src="{{ asset('images/logonew.png') }}"
                     style="width:70px;height:70px;object-fit:contain;filter:grayscale(100%) contrast(200%);"
                     onerror="this.style.display='none'">
            </div>

            <div style="text-align:center;padding-bottom:8px;border-bottom:1px dashed #000;margin-bottom:8px;">
                <div style="font-size:17px;font-weight:900;letter-spacing:3px;">SKI BREW CAFE</div>
                <div style="font-size:10px;margin-top:2px;">Multi Axis Handlers and Tech Inc., Sooner Farm, Timbao 4024</div>
                <div style="font-size:10px;">Biñan, Laguna</div>
                <div style="font-size:10px;">Tel: 049 554 4516</div>
            </div>

            <div style="font-size:11px;margin-bottom:8px;line-height:1.8;">
                <div style="display:flex;justify-content:space-between;">
                    <span>Order #:</span>
                    <span x-text="receiptData ? '#' + receiptData.order_number : ''" style="font-weight:700;"></span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Customer:</span>
                    <span x-text="receiptData ? receiptData.customer_name : ''" style="font-weight:700;"></span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Cashier:</span>
                    <span>{{ session('staff_name') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Date:</span>
                    <span x-text="new Date().toLocaleString('en-PH')"></span>
                </div>
            </div>

            <div style="border-top:1px dashed #000;border-bottom:1px dashed #000;padding:8px 0;margin-bottom:8px;">
                <div style="display:flex;justify-content:space-between;font-weight:700;font-size:10px;margin-bottom:4px;">
                    <span style="flex:1;">ITEM</span>
                    <span style="width:30px;text-align:center;">QTY</span>
                    <span style="width:65px;text-align:right;">AMOUNT</span>
                </div>
                <template x-if="receiptData">
                    <template x-for="item in receiptData.items" :key="item.name">
                        <div style="margin-bottom:4px;">
                            <div style="font-size:11px;font-weight:600;" x-text="item.name"></div>
                            <div style="display:flex;justify-content:space-between;font-size:10px;padding-left:6px;">
                                <span x-text="'₱' + parseFloat(item.price).toFixed(2) + ' ea'"></span>
                                <span x-text="'x' + item.qty" style="width:30px;text-align:center;"></span>
                                <span x-text="'₱' + (item.price * item.qty).toFixed(2)" style="width:65px;text-align:right;font-weight:700;"></span>
                            </div>
                        </div>
                    </template>
                </template>
            </div>

            <div style="font-size:12px;margin-bottom:8px;line-height:2;">
                <div style="display:flex;justify-content:space-between;font-size:15px;font-weight:900;border-bottom:1px dashed #000;padding-bottom:4px;margin-bottom:4px;">
                    <span>TOTAL</span>
                    <span x-text="receiptData ? '₱' + receiptData.total.toFixed(2) : ''"></span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span>Cash</span>
                    <span x-text="receiptData ? '₱' + parseFloat(receiptData.amountPaid).toFixed(2) : ''"></span>
                </div>
                <div style="display:flex;justify-content:space-between;font-weight:700;">
                    <span>Change</span>
                    <span x-text="receiptData ? '₱' + parseFloat(receiptData.change).toFixed(2) : ''"></span>
                </div>
            </div>

            <div style="text-align:center;border-top:1px dashed #000;padding-top:8px;font-size:10px;line-height:1.8;">
                <div>Thank you for visiting Ski Brew Cafe!</div>
                <div>Please come again ☕</div>
                <div style="margin-top:4px;font-size:9px;">— This serves as your official receipt —</div>
            </div>
        </div>

        <div style="display:flex;gap:10px;margin-top:16px;">
            <button onclick="doPrint()"
                    style="flex:1;padding:12px;background:#000067;color:white;border:none;border-radius:30px;font-weight:700;font-size:0.9rem;cursor:pointer;">
                🖨️ Print Receipt
            </button>
            <button @click="showReceipt = false"
                    style="flex:1;padding:12px;background:white;color:#333;border:2px solid #dee2e6;border-radius:30px;font-weight:700;font-size:0.9rem;cursor:pointer;">
                Close
            </button>
        </div>
    </div>
</div>

{{-- Confirm dialog overlay --}}
<div id="sb-confirm-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:99998;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:20px;padding:36px 28px;max-width:420px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.25);text-align:center;font-family:'Segoe UI',sans-serif;">
        <div style="font-size:2.8rem;margin-bottom:12px;">🤔</div>
        <div id="sb-confirm-message" style="font-size:1.05rem;font-weight:700;color:#000067;margin-bottom:6px;"></div>
        <div id="sb-confirm-subtext" style="font-size:0.85rem;color:#999;margin-bottom:24px;display:none;"></div>
        <div style="display:flex;gap:12px;justify-content:center;">
            <button onclick="sbConfirmAnswer(false)" style="flex:1;max-width:140px;padding:11px 20px;border-radius:30px;border:2px solid #dee2e6;background:white;font-weight:700;font-size:0.9rem;cursor:pointer;">Cancel</button>
            <button onclick="sbConfirmAnswer(true)"  style="flex:1;max-width:140px;padding:11px 20px;border-radius:30px;border:none;background:linear-gradient(135deg,#000067,#0000aa);color:white;font-weight:700;font-size:0.9rem;cursor:pointer;">Confirm</button>
        </div>
    </div>
</div>

<style>
@media print {
    body > *         { display: none !important; }
    #receipt-wrapper { display: block !important; }
}
#receipt-wrapper {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 80mm;
    font-family: 'Courier New', Courier, monospace;
    font-size: 12px;
    color: #000;
    background: #fff;
    padding: 6px;
}
</style>

<div id="receipt-wrapper"></div>

<script>
function doPrint() {
    const src  = document.getElementById('receipt-printable');
    const dest = document.getElementById('receipt-wrapper');
    dest.innerHTML = src.innerHTML;
    const s = document.createElement('style');
    s.textContent = '@page { size: 80mm auto; margin: 4mm; }';
    dest.appendChild(s);
    window.print();
}
</script>

</body>
</html>
