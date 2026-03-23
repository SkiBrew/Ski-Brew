<!DOCTYPE html>
<html lang="en" x-data="{
    cart: [],
    total: 0,
    showModal: false,
    selectedProduct: null,
    temp: 'hot',
    qty: 1,
    search: '',
    openSelection(name) {
        this.selectedProduct = { name: name };
        this.temp = 'hot';
        this.qty = 1;
        this.showModal = true;
    },
    addToOrder(size, price) {
        const itemTotal = price * this.qty;
        this.cart.push({
            name: `${this.selectedProduct.name} (${this.temp.toUpperCase()} - ${size})`,
            price: price,
            qty: this.qty,
            displayTotal: itemTotal
        });
        this.total += itemTotal;
        this.showModal = false;
    },
    removeFromCart(index) {
        this.total -= this.cart[index].displayTotal;
        this.cart.splice(index, 1);
    },
    async submitOrder() {
        if (this.cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }

        try {
            for (let item of this.cart) {
                const response = await fetch('{{ route('orders.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        product_name: item.name,
                        price: item.displayTotal
                    })
                });

                if (!response.ok) throw new Error('Failed to save order');
            }

            alert('Payment Successful! Processing order. Reminder: Exhaust and mixing relays must remain ON until the process is completely over [cite: 2026-02-12].');

            this.cart = [];
            this.total = 0;
            window.location.reload();
        } catch (error) {
            console.error(error);
            alert('Error processing payment. Please check your connection.');
        }
    }
}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ski Brew POS | Professional Terminal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --navy: #000067;
            --camel: #C19A6B;
            --logo-size: 110px;
            --logo-nudge-top: 2rem;
            --logo-nudge-left: 0px;
            --logo-img-zoom: 111%;
        }

        body { font-family: 'Inter', sans-serif; background-color: #f1f3f5; display: flex; height: 100vh; overflow: hidden; margin: 0; }
        [x-cloak] { display: none !important; }

        .sidebar { width: 336px; background: white; border-right: 1px solid #dee2e6; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-header { background-color: var(--navy); color: white; padding-top: var(--logo-nudge-top); padding-bottom: 2rem; text-align: center; }

        .logo-container {
            width: var(--logo-size); height: var(--logo-size);
            background: white; border: 4px solid var(--camel); border-radius: 50%;
            margin: 0 auto 1rem; transform: translateX(var(--logo-nudge-left));
            overflow: hidden; display: flex; align-items: center; justify-content: center;
        }
        .logo-container img { width: var(--logo-img-zoom); height: auto; object-fit: contain; }

        .sidebar-title { font-weight: 800; font-size: 1.5rem; letter-spacing: 2px; margin-bottom: 0; text-transform: uppercase; }
        .sidebar-subtitle { font-weight: 700; color: var(--camel); font-size: 0.75rem; margin-bottom: 1.5rem; }

        .order-section-title { padding: 1.2rem 1.5rem; color: #6c757d; font-size: 0.75rem; font-weight: 800; letter-spacing: 1px; text-transform: uppercase; border-bottom: 1px solid #eee; background: #fafafa; }
        .cart-item { padding: 1rem 1.5rem; border-bottom: 1px solid #f8f9fa; }

        .sidebar-footer { padding: 1.5rem; background: white; border-top: 1px solid #dee2e6; }
        .total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; color: var(--navy); }

        .product-card { background: white; border: 1px solid #e0e0e0; border-radius: 1rem; transition: 0.3s; cursor: pointer; padding: 1rem; }
        .product-card:hover { border-color: var(--camel); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

        .card-img-area {
            width: 100%; height: 180px; overflow: hidden; border-radius: 12px;
            border: 2px solid var(--camel); background-color: white;
            display: flex; align-items: center; justify-content: center; margin-bottom: 10px;
        }
        .card-img-area img { width: 100%; height: 100%; object-fit: cover; transition: 0.3s; }
        .product-card:hover .card-img-area img { transform: scale(1.05); }

        .product-name { color: var(--navy); font-weight: 800; font-size: 1rem; }
        .product-tap-text { color: var(--camel); font-weight: 600; font-size: 0.75rem; }

        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; }
        .custom-modal { background: white; width: 420px; border-radius: 1.25rem; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); }
        .modal-header { padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; }

        .temp-toggle { display: flex; padding: 0 1.5rem 1.5rem; gap: 10px; }
        .tgl-btn { flex: 1; padding: 12px; border-radius: 8px; border: 2px solid var(--navy); font-weight: 800; transition: 0.2s; background: white; color: var(--navy); }
        .tgl-btn.active { background: var(--navy); color: white; }

        .size-btn { background: #ffffff; border: 1px solid #e9ecef; border-radius: 8px; padding: 1.2rem; display: flex; justify-content: space-between; align-items: center; width: 100%; transition: 0.2s; margin-bottom: 8px; }
        .size-btn:hover { background: #f8f9fa; border-color: var(--camel); }
        .size-label { font-weight: 700; color: #212529; font-size: 0.95rem; }
        .size-price { font-weight: 700; color: var(--camel); font-size: 0.95rem; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="{{ asset('images/ski-brew-logo.png') }}" alt="Logo">
            </div>
            <div class="sidebar-title">SKI BREW</div>
            <div class="sidebar-subtitle">MAHTI COFFEE CO.</div>

            <div class="d-flex justify-content-center gap-2 px-3">
                <a href="{{ route('products.analytics') }}" class="btn btn-sm fw-bold border-white text-white flex-grow-1" style="border-radius: 6px; font-size: 0.7rem;">📊 ANALYTICS</a>
                <a href="{{ route('products.create') }}" class="btn btn-sm fw-bold" style="background: var(--camel); color: white; border-radius: 6px; font-size: 0.7rem;">⚙️ SETTINGS</a>
            </div>
        </div>

        <div class="order-section-title">CURRENT ORDER</div>
        <div class="flex-grow-1 overflow-auto">
            <template x-for="(item, index) in cart" :key="index">
                <div class="cart-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold text-navy" style="font-size: 0.95rem;" x-text="item.name"></div>
                            <div class="text-muted small">Qty: <span x-text="item.qty"></span></div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold" x-text="'₱' + item.displayTotal.toFixed(2)"></div>
                            <button @click="removeFromCart(index)" class="btn btn-link btn-sm p-0 text-danger text-decoration-none" style="font-size: 0.7rem;">Remove</button>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <div class="sidebar-footer shadow-lg">
            <div class="total-row">
                <span class="fw-extrabold h4 mb-0">TOTAL</span>
                <span class="fw-extrabold h4 mb-0" x-text="'₱' + total.toFixed(2)"></span>
            </div>
            <button @click="submitOrder()"
                    class="btn w-100 py-3 text-white fw-bold"
                    style="background: var(--navy); border-radius: 10px; font-size: 1.1rem;"
                    :disabled="cart.length === 0">
                COMPLETE PAYMENT
            </button>
        </div>
    </aside>

    <main class="flex-grow-1 d-flex flex-column">
        <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
            <div class="input-group w-50">
                <span class="input-group-text bg-light border-0">🔍</span>
                <input type="text" x-model="search" class="form-control bg-light border-0" placeholder="Search menu items...">
            </div>
            <div class="text-muted small fw-bold text-uppercase">Terminal Active: {{ date('M d, Y') }}</div>
        </header>

        <div class="p-4 overflow-auto">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
                @foreach($products as $product)
                <div class="col" x-show="'{{ strtolower($product->name) }}'.includes(search.toLowerCase())">
                    <div @click="openSelection('{{ $product->name }}')" class="product-card h-100">
                        <div class="card-img-area">
                            @if($product->image_path)
                                <img src="/images/products/{{ $product->image_path }}" onerror="this.onerror=null;this.src='/images/placeholder-coffee.png';">
                            @else
                                <img src="/images/placeholder-coffee.png" style="opacity: 0.5;">
                            @endif
                        </div>
                        <div class="product-name text-uppercase">{{ $product->name }}</div>
                        <div class="product-tap-text">Tap to select size</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </main>

    <div x-show="showModal" x-cloak class="modal-overlay">
        <div class="custom-modal" @click.away="showModal = false">
            <div class="modal-header border-bottom">
                <h4 class="fw-bold mb-0 text-navy" x-text="selectedProduct?.name"></h4>
                <button @click="showModal = false" class="btn-close"></button>
            </div>
            <div class="temp-toggle mt-3">
                <button @click="temp = 'hot'" :class="temp === 'hot' ? 'tgl-btn active' : 'tgl-btn'">HOT</button>
                <button @click="temp = 'iced'" :class="temp === 'iced' ? 'tgl-btn active' : 'tgl-btn'">ICED</button>
            </div>
            <div class="px-4 pb-4">
                <div class="border rounded-3 d-flex align-items-center justify-content-between p-2 mb-3 bg-white">
                    <button @click="if(qty > 1) qty--" class="btn border-0 fw-bold">—</button>
                    <span class="fw-bold h4 mb-0" x-text="qty"></span>
                    <button @click="qty++" class="btn border-0 fw-bold">+</button>
                </div>
                <div class="vstack">
                    <template x-if="temp === 'hot'">
                        <div>
                            <button @click="addToOrder('8oz', 95)" class="size-btn">
                                <span class="size-label">8oz (Standard)</span>
                                <span class="size-price" x-text="'₱' + (95 * qty).toFixed(2)"></span>
                            </button>
                            <button @click="addToOrder('12oz', 100)" class="size-btn">
                                <span class="size-label">12oz (Large)</span>
                                <span class="size-price" x-text="'₱' + (100 * qty).toFixed(2)"></span>
                            </button>
                        </div>
                    </template>
                    <template x-if="temp === 'iced'">
                        <div>
                            <button @click="addToOrder('12oz', 110)" class="size-btn">
                                <span class="size-label">12oz (Regular)</span>
                                <span class="size-price" x-text="'₱' + (110 * qty).toFixed(2)"></span>
                            </button>
                            <button @click="addToOrder('16oz', 115)" class="size-btn">
                                <span class="size-label">16oz (X-Large)</span>
                                <span class="size-price" x-text="'₱' + (115 * qty).toFixed(2)"></span>
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
