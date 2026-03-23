<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ski Brew | Menu</title>

    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <script>
    function sbNotify(message, type) {
        type = type || 'success';
        var icons  = { success:'✅', error:'❌', warning:'⚠️', info:'ℹ️' };
        var colors = {
            success: { bg:'#000067', border:'#C19A6B' },
            error:   { bg:'#b71c1c', border:'#ef9a9a' },
            warning: { bg:'#c65100', border:'#ffcc80' },
            info:    { bg:'#01579b', border:'#81d4fa' },
        };
        var c = colors[type] || colors.success;
        var el = document.createElement('div');
        el.style.cssText = 'position:fixed;top:24px;left:50%;transform:translateX(-50%) translateY(-16px);background:'+c.bg+';color:white;padding:14px 22px;border-radius:16px;box-shadow:0 8px 32px rgba(0,0,0,0.22);z-index:99999;display:flex;align-items:center;gap:12px;max-width:92vw;min-width:280px;border:1.5px solid '+c.border+';font-family:Segoe UI,sans-serif;opacity:0;transition:opacity 0.28s ease,transform 0.28s ease;';
        el.innerHTML = '<span style="font-size:1.25rem;flex-shrink:0">'+(icons[type]||'ℹ️')+'</span><span style="font-size:0.93rem;font-weight:600;line-height:1.4">'+message+'</span>';
        document.body.appendChild(el);
        requestAnimationFrame(function(){ el.style.opacity='1'; el.style.transform='translateX(-50%) translateY(0)'; });
        setTimeout(function(){
            el.style.opacity='0'; el.style.transform='translateX(-50%) translateY(-16px)';
            setTimeout(function(){ el.remove(); }, 320);
        }, 3500);
    }
    function sbConfirm(message, subtext) {
        return new Promise(function(resolve) {
            document.getElementById('sb-confirm-message').textContent = message;
            var sub = document.getElementById('sb-confirm-subtext');
            sub.textContent = subtext || '';
            sub.style.display = subtext ? 'block' : 'none';
            document.getElementById('sb-confirm-overlay').style.display = 'flex';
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
        [x-cloak] { display: none !important; }
        body { background-color: #f1f3f5; font-family: sans-serif; height: 100vh; margin: 0; display: flex; overflow: hidden; }
        .sidebar { width: 350px; background: white; border-right: 1px solid #dee2e6; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-header { background-color: var(--navy); color: white; padding: 2rem 1rem; text-align: center; }
        .logo-container { width: 100px; height: 100px; background: white; border: 4px solid var(--camel); border-radius: 50%; margin: 0 auto 1rem; overflow: hidden; display: flex; align-items: center; justify-content: center; }
        .logo-container img { width: 110%; height: auto; }
        .product-card { background: white; border: 1px solid #e0e0e0; border-radius: 1.2rem; transition: 0.3s; cursor: pointer; padding: 10px; height: 100%; }
        .product-card:hover { border-color: var(--camel); transform: translateY(-3px); }
        .card-img-area { width: 100%; aspect-ratio: 1/1; overflow: hidden; border-radius: 15px; border: 2px solid var(--camel); margin-bottom: 10px; }
        .card-img-area img { width: 100%; height: 100%; object-fit: cover; }
        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; }
        .custom-modal { background: white; width: 90%; max-width: 420px; border-radius: 1.5rem; overflow: hidden; }
        .tgl-btn { flex: 1; padding: 12px; border-radius: 8px; border: 2px solid var(--navy); font-weight: 800; background: white; color: var(--navy); }
        .tgl-btn.active { background: var(--navy); color: white; }
        .size-btn { background: #fff; border: 1px solid #eee; border-radius: 12px; padding: 1rem; display: flex; justify-content: space-between; width: 100%; margin-bottom: 8px; font-weight: 700; }
        .size-btn:hover { border-color: var(--camel); background: #fffaf5; }
        .customer-input { border: 2px solid #eee; border-radius: 10px; padding: 12px; font-weight: bold; outline: none; transition: 0.3s; }
        .customer-input:focus { border-color: var(--navy); background: #f8f9ff; }
        .qty-badge-cart { background: var(--camel); color: white; padding: 2px 8px; border-radius: 6px; font-size: 0.75rem; margin-right: 5px; }
        @media (max-width: 768px) {
            body { display: block; overflow-y: auto; height: auto; }
            .sidebar { display: none; }
            .mobile-top-nav { display: flex !important; background: var(--navy); padding: 15px; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 1000; }
            .main-content { padding-bottom: 100px; }
            .mobile-cart-btn { position: fixed; bottom: 20px; left: 20px; right: 20px; background: var(--navy); color: white; border-radius: 50px; padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; font-weight: bold; box-shadow: 0 10px 20px rgba(0,0,103,0.3); z-index: 2000; border: none; }
            .mobile-cart-drawer { position: fixed; inset: 0; background: white; z-index: 3000; display: flex; flex-direction: column; padding: 20px; }
        }
    </style>
</head>

<body x-data="{
    cart: [],
    total: 0,
    customerName: '',
    showModal: false,
    showCartMobile: false,
    selectedProduct: null,
    temp: 'hot',
    qty: 1,
    search: '',

    getPrice(temp, size) {
        if (!this.selectedProduct) return 0;
        const key = 'price_' + temp + '_' + size;
        return parseFloat(this.selectedProduct[key]) || 0;
    },

    openSelection(productJson) {
        this.selectedProduct = productJson;
        this.temp = 'hot';
        this.qty = 1;
        this.showModal = true;
    },

    addToOrder(size, price) {
        const fullName = this.selectedProduct.name + ' (' + this.temp.toUpperCase() + ' - ' + size + ')';
        const itemTotal = price * this.qty;
        const existingItem = this.cart.find(item => item.name === fullName);
        if (existingItem) {
            existingItem.qty += this.qty;
            existingItem.displayTotal += itemTotal;
        } else {
            this.cart.push({ name: fullName, price: price, qty: this.qty, displayTotal: itemTotal });
        }
        this.total += itemTotal;
        this.showModal = false;
    },

    removeFromCart(index) {
        this.total -= this.cart[index].displayTotal;
        this.cart.splice(index, 1);
    },

    async submitOrder() {
        if (this.cart.length === 0) return;
        if (!this.customerName.trim()) {
            sbNotify('Please enter a customer name before placing the order.', 'warning');
            return;
        }
        try {
            const response = await fetch('{{ route("orders.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    customer_name: this.customerName,
                    items: this.cart.map(item => ({
                        name: item.name,
                        price: item.price,
                        qty: item.qty
                    }))
                })
            });

            if (!response.ok) {
                const errorText = await response.text();
                console.error('Server Error:', errorText);
                throw new Error('Failed to save order');
            }

            const data = await response.json();
            const orderNum = data.order_number ? '#' + data.order_number : '';

            this.cart = [];
            this.total = 0;
            this.customerName = '';
            this.showCartMobile = false;

            sbNotify('Order ' + orderNum + ' placed! Please proceed to the cashier for payment.');

        } catch (error) {
            console.error('Fetch Error:', error);
            sbNotify('Error: ' + error.message, 'error');
        }
    }
}">

    <header class="mobile-top-nav d-none shadow">
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/ski-brew-logo.png') }}" width="40" height="40" class="rounded-circle bg-white p-1">
            <span class="ms-2 text-white fw-bold">SKI BREW</span>
        </div>
        <div class="text-white small fw-bold">MENU</div>
    </header>

    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="{{ asset('images/ski-brew-logo.png') }}" alt="Logo">
            </div>
            <div class="sidebar-title">SKI BREW</div>
            <div class="small fw-bold" style="color: var(--camel)">POS SYSTEM</div>
        </div>

        <div class="flex-grow-1 overflow-auto p-3">
            <h6 class="text-muted small fw-bold mb-3">CURRENT ORDER</h6>
            <template x-for="(item, index) in cart" :key="index">
                <div class="p-2 border-bottom mb-2 bg-light rounded-3">
                    <div class="d-flex justify-content-between">
                        <div>
                            <span class="qty-badge-cart" x-text="'x'+item.qty"></span>
                            <span class="fw-bold" style="font-size: 0.85rem; color: var(--navy);" x-text="item.name"></span>
                        </div>
                        <span class="fw-bold" x-text="'₱' + item.displayTotal.toFixed(2)"></span>
                    </div>
                    <button @click="removeFromCart(index)" class="btn btn-sm text-danger p-0" style="font-size: 0.7rem;">Remove</button>
                </div>
            </template>
        </div>

        <div class="p-3 border-top shadow-lg bg-white">
            <div class="mb-3">
                <label class="small fw-bold text-muted mb-1">CUSTOMER NAME</label>
                <input type="text" x-model="customerName" class="form-control customer-input" placeholder="e.g. John Doe">
            </div>
            <div class="d-flex justify-content-between h4 fw-bold mb-3">
                <span>TOTAL</span>
                <span style="color: var(--navy);" x-text="'₱' + total.toFixed(2)"></span>
            </div>
            <button @click="submitOrder()" class="btn w-100 py-3 text-white fw-bold" style="background: var(--navy); border-radius: 12px;" :disabled="cart.length === 0">
                COMPLETE ORDER
            </button>
        </div>
    </aside>

    <main class="flex-grow-1 d-flex flex-column main-content">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center d-none d-md-flex">
            <input type="text" x-model="search" class="form-control w-50 bg-light border-0" placeholder="Search for your caffeine fix...">
            <span class="text-muted small fw-bold">{{ date('F d, Y') }}</span>
        </header>

        <div class="p-3 d-md-none bg-white shadow-sm">
            <input type="text" x-model="search" class="form-control border-0 bg-light rounded-pill p-3" placeholder="Search menu...">
        </div>

        <div class="p-3 p-md-4 overflow-auto">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3 g-md-4">
                @foreach($products->where('is_active', true) as $product)
                <div class="col" x-show="'{{ strtolower($product->name) }}'.includes(search.toLowerCase())">
                    <div @click="openSelection({{ json_encode([
                        'id'              => $product->id,
                        'name'            => $product->name,
                        'price_hot_8oz'   => $product->price_hot_8oz   ?? 95,
                        'price_hot_12oz'  => $product->price_hot_12oz  ?? 100,
                        'price_iced_12oz' => $product->price_iced_12oz ?? 110,
                        'price_iced_16oz' => $product->price_iced_16oz ?? 115,
                        'sizes_enabled'   => $product->sizes_enabled_parsed,
                        'custom_sizes'    => $product->custom_sizes,
                    ]) }})" class="product-card shadow-sm">
                        <div class="card-img-area">
                            <img src="/images/products/{{ $product->image_path }}" onerror="this.src='/images/placeholder-coffee.png';">
                        </div>
                        <div class="fw-bold text-uppercase small" style="color: var(--navy);">{{ $product->name }}</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Tap to customize</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <button class="mobile-cart-btn d-md-none" x-show="cart.length > 0" x-cloak @click="showCartMobile = true">
        <span>VIEW ORDER (<span x-text="cart.reduce((a, b) => a + b.qty, 0)"></span>)</span>
        <span x-text="'₱' + total.toFixed(2)"></span>
    </button>

    {{-- PRODUCT SELECTION MODAL --}}
    <div x-show="showModal" x-cloak class="modal-overlay" @click.self="showModal = false">
        <div class="custom-modal">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                <h5 class="fw-bold m-0" style="color: var(--navy);" x-text="selectedProduct?.name"></h5>
                <button @click="showModal = false" class="btn-close"></button>
            </div>
            <div class="d-flex gap-2 p-3">
                <button @click="temp = 'hot'" :class="temp === 'hot' ? 'tgl-btn active' : 'tgl-btn'">HOT</button>
                <button @click="temp = 'iced'" :class="temp === 'iced' ? 'tgl-btn active' : 'tgl-btn'">ICED</button>
            </div>
            <div class="px-3 pb-4">
                <div class="d-flex align-items-center justify-content-between border rounded-pill p-2 mb-3 bg-light">
                    <button @click="if(qty > 1) qty--" class="btn fw-bold px-3">—</button>
                    <span class="fw-bold h5 mb-0" x-text="qty"></span>
                    <button @click="qty++" class="btn fw-bold px-3">+</button>
                </div>
                <template x-if="temp === 'hot'">
                    <div>
                        <template x-if="selectedProduct?.sizes_enabled?.hot_8oz !== false">
                            <button @click="addToOrder('8oz', getPrice('hot', '8oz'))" class="size-btn shadow-sm">
                                <span>8oz Standard</span>
                                <span style="color: var(--navy);" x-text="'₱' + (getPrice('hot', '8oz') * qty).toFixed(2)"></span>
                            </button>
                        </template>
                        <template x-if="selectedProduct?.sizes_enabled?.hot_12oz !== false">
                            <button @click="addToOrder('12oz', getPrice('hot', '12oz'))" class="size-btn shadow-sm">
                                <span>12oz Large</span>
                                <span style="color: var(--navy);" x-text="'₱' + (getPrice('hot', '12oz') * qty).toFixed(2)"></span>
                            </button>
                        </template>
                        <template x-for="cs in (selectedProduct?.custom_sizes || []).filter(s => s.temp === 'hot')" :key="cs.id">
                            <button @click="addToOrder(cs.label, parseFloat(cs.price))" class="size-btn shadow-sm">
                                <span x-text="cs.label"></span>
                                <span style="color: var(--navy);" x-text="'₱' + (parseFloat(cs.price) * qty).toFixed(2)"></span>
                            </button>
                        </template>
                    </div>
                </template>
                <template x-if="temp === 'iced'">
                    <div>
                        <template x-if="selectedProduct?.sizes_enabled?.iced_12oz !== false">
                            <button @click="addToOrder('12oz', getPrice('iced', '12oz'))" class="size-btn shadow-sm">
                                <span>12oz Regular</span>
                                <span style="color: var(--navy);" x-text="'₱' + (getPrice('iced', '12oz') * qty).toFixed(2)"></span>
                            </button>
                        </template>
                        <template x-if="selectedProduct?.sizes_enabled?.iced_16oz !== false">
                            <button @click="addToOrder('16oz', getPrice('iced', '16oz'))" class="size-btn shadow-sm">
                                <span>16oz X-Large</span>
                                <span style="color: var(--navy);" x-text="'₱' + (getPrice('iced', '16oz') * qty).toFixed(2)"></span>
                            </button>
                        </template>
                        <template x-for="cs in (selectedProduct?.custom_sizes || []).filter(s => s.temp === 'iced')" :key="cs.id">
                            <button @click="addToOrder(cs.label, parseFloat(cs.price))" class="size-btn shadow-sm">
                                <span x-text="cs.label"></span>
                                <span style="color: var(--navy);" x-text="'₱' + (parseFloat(cs.price) * qty).toFixed(2)"></span>
                            </button>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- MOBILE CART DRAWER --}}
    <div class="mobile-cart-drawer d-md-none" x-show="showCartMobile" x-cloak x-transition>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0" style="color: var(--navy);">Review Order</h4>
            <button @click="showCartMobile = false" class="btn-close"></button>
        </div>
        <div class="flex-grow-1 overflow-auto">
            <template x-for="(item, index) in cart" :key="index">
                <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded-4">
                    <div>
                        <div class="fw-bold" style="color: var(--navy);" x-text="item.name"></div>
                        <div class="text-muted small">Qty: <span x-text="item.qty"></span></div>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold" x-text="'₱' + item.displayTotal.toFixed(2)"></div>
                        <button @click="removeFromCart(index)" class="btn btn-sm text-danger p-0 fw-bold">Remove</button>
                    </div>
                </div>
            </template>
        </div>
        <div class="pt-3">
            <div class="mb-3">
                <label class="small fw-bold text-muted mb-1">CUSTOMER NAME</label>
                <input type="text" x-model="customerName" class="form-control customer-input" placeholder="Enter Name">
            </div>
            <div class="d-flex justify-content-between h3 fw-bold mb-3">
                <span>Total</span>
                <span style="color: var(--navy);" x-text="'₱' + total.toFixed(2)"></span>
            </div>
            <button @click="submitOrder()" class="btn w-100 py-3 text-white fw-bold shadow-lg" style="background: var(--navy); border-radius: 15px;">
                CONFIRM & PAY
            </button>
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

</body>
</html>
