<!DOCTYPE html>
<html lang="en" x-data="adminApp()" x-init="init()">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Ski Brew | Admin Panel</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/chart.min.js') }}"></script>
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <style>
        :root { --navy: #000067; --camel: #C19A6B; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; }

        /* ── SIDEBAR ── */
        .sidebar {
            background: var(--navy);
            color: white;
            padding: 20px;
        }
        @media (min-width: 768px) {
            .sidebar {
                position: sticky;
                top: 0;
                height: 100vh;
                overflow-y: auto;
            }
        }

        /* ── MOBILE TOP NAV ── */
        .mobile-nav {
            background: var(--navy);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .mobile-nav-title { color: white; font-weight: 800; font-size: 1rem; margin: 0; }
        .mobile-menu-btn { background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer; padding: 0; }
        .mobile-nav-drawer {
            background: var(--navy);
            padding: 10px 16px 20px;
            border-bottom: 2px solid rgba(255,255,255,0.1);
        }

        /* ── MAIN LAYOUT ── */
        .main-content { padding: 1.5rem; }
        @media (max-width: 767px) { .main-content { padding: 1rem; } }

        /* ── STAT CARDS ── */
        .stat-card {
            border: none;
            border-radius: 15px;
            background: white;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            height: 100%;
        }
        .stat-card h2 { font-size: clamp(1.4rem, 3vw, 2rem); }

        /* ── TABLE WRAPPER ── */
        .table-scroll-wrap {
            overflow-x: auto;
            overflow-y: auto;
            border-radius: 0 0 1rem 1rem;
            /* Fill remaining viewport height minus the sticky header above */
            max-height: calc(100dvh - var(--above-table, 160px));
        }
        #tab-dashboard .table-scroll-wrap { --above-table: 520px; }
        #tab-menu      .table-scroll-wrap { --above-table: 145px; }
        #tab-staff     .table-scroll-wrap { --above-table: 145px; }
        #tab-rawmats   .table-scroll-wrap { --above-table: 145px; }
        #tab-history   .table-scroll-wrap { --above-table: 345px; }

        /* On smaller screens give a little more breathing room */
        @media (max-width: 991px) {
            #tab-dashboard .table-scroll-wrap { --above-table: 560px; }
            #tab-history   .table-scroll-wrap { --above-table: 420px; }
        }
        @media (max-width: 767px) {
            .table-scroll-wrap { max-height: 60vh; }
        }

        .table-scroll-wrap::-webkit-scrollbar { width: 6px; height: 6px; }
        .table-scroll-wrap::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 3px; }
        .table-scroll-wrap::-webkit-scrollbar-thumb { background: var(--camel); border-radius: 3px; }
        .table-scroll-wrap::-webkit-scrollbar-thumb:hover { background: var(--navy); }

        /* ── STICKY TABLE HEADERS ── */
        .sticky-header thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #f8f9fa;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            white-space: nowrap;
        }

        /* ── MISC ── */
        .nav-link-custom { color: rgba(255,255,255,0.7); text-decoration: none; display: block; padding: 10px; border-radius: 8px; transition: 0.3s; }
        .nav-link-custom:hover, .nav-link-custom.active { background: rgba(255,255,255,0.1); color: white; }
        .text-navy { color: var(--navy) !important; }
        .bg-navy { background-color: var(--navy) !important; }
        .section-title { font-size: 1.1rem; font-weight: 800; color: var(--navy); border-left: 4px solid var(--camel); padding-left: 10px; margin-bottom: 20px; }
        .product-row:hover { background: #f8f9ff; }
        .badge-rank { width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; flex-shrink: 0; }
        .photo-upload-area { border: 2px dashed var(--camel); border-radius: 12px; padding: 20px; text-align: center; cursor: pointer; transition: 0.3s; background: #fffaf5; }
        .photo-upload-area:hover { background: #fff3e0; }
        .photo-preview { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; border: 2px solid var(--camel); }
        .toggle-pw { cursor: pointer; background: white; border: 1px solid #dee2e6; border-left: none; border-radius: 0 8px 8px 0; padding: 0 14px; font-size: 1.1rem; color: #888; transition: 0.2s; }
        .toggle-pw:hover { color: var(--navy); }
        [x-cloak] { display: none !important; }

        /* ── ACTION BUTTONS ── */
        .btn-recipe {
            background: #f0f4ff; color: var(--navy);
            border: 1.5px solid var(--navy); border-radius: 20px;
            font-weight: 700; font-size: 0.78rem; padding: 5px 12px;
            transition: all 0.2s; white-space: nowrap; cursor: pointer; line-height: 1.4;
        }
        .btn-recipe:hover { background: var(--navy); color: white; transform: translateY(-1px); }
        .btn-save-menu {
            background: linear-gradient(135deg, #000067, #0000aa); color: white;
            border: none; border-radius: 20px; font-weight: 700; font-size: 0.78rem;
            padding: 5px 14px; box-shadow: 0 2px 8px rgba(0,0,103,0.3);
            transition: all 0.2s; white-space: nowrap; cursor: pointer; line-height: 1.4;
        }
        .btn-save-menu:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(0,0,103,0.45); color: white; }
        .btn-delete-menu {
            background: linear-gradient(135deg, #e53935, #b71c1c); color: white;
            border: none; border-radius: 20px; font-weight: 700; font-size: 0.78rem;
            padding: 5px 14px; box-shadow: 0 2px 8px rgba(183,28,28,0.25);
            transition: all 0.2s; white-space: nowrap; cursor: pointer; line-height: 1.4;
        }
        .btn-delete-menu:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(183,28,28,0.4); color: white; }

        /* ── CHART CONTAINER ── */
        .chart-container {
            position: relative;
            width: 100%;
            height: clamp(180px, 25vh, 320px);
        }
    </style>
</head>
<body>

{{-- MOBILE TOP NAV (hidden on md+) --}}
<div class="d-md-none mobile-nav" x-data="{ open: false }">
    <p class="mobile-nav-title">☕ Ski Brew Admin</p>
    <button class="mobile-menu-btn" @click="open = !open">☰</button>
    <div class="mobile-nav-drawer position-absolute w-100 start-0" style="top:100%;" x-show="open" x-cloak @click.outside="open = false">
        <a href="#" @click.prevent="activeTab = 'dashboard'; open=false" class="nav-link-custom mb-1" :class="activeTab==='dashboard'?'active':''">📊 Dashboard</a>
        <a href="#" @click.prevent="activeTab = 'menu'; open=false" class="nav-link-custom mb-1" :class="activeTab==='menu'?'active':''">🍵 Menu Management</a>
        <a href="#" @click.prevent="activeTab = 'pricing'; open=false" class="nav-link-custom mb-1" :class="activeTab==='pricing'?'active':''">💰 Pricing</a>
        <a href="#" @click.prevent="activeTab = 'staff'; fetchStaff(); open=false" class="nav-link-custom mb-1" :class="activeTab==='staff'?'active':''">👥 Staff Accounts</a>
        <a href="#" @click.prevent="activeTab = 'rawmats'; fetchRawMaterials(); open=false" class="nav-link-custom mb-1" :class="activeTab==='rawmats'?'active':''">🧪 Raw Materials</a>
        <a href="#" @click.prevent="activeTab = 'history'; fetchHistory(); open=false" class="nav-link-custom mb-1" :class="activeTab==='history'?'active':''">📜 Sales History</a>
        <a href="#" @click.prevent="activeTab = 'admins'; fetchAdmins(); open=false" class="nav-link-custom mb-1" :class="activeTab==='admins'?'active':''">🔐 Admin Users</a>
        <a href="#" @click.prevent="activeTab = 'logs'; fetchLogs(); open=false" class="nav-link-custom mb-1" :class="activeTab==='logs'?'active':''">📋 Activity Log</a>
        <hr style="border-color:rgba(255,255,255,0.2)">
        <a href="{{ route('admin.logout') }}" class="nav-link-custom text-danger">🚪 Logout</a>
    </div>
</div>

<div class="container-fluid">
    <div class="row">

        {{-- SIDEBAR (desktop only) --}}
        <nav class="col-md-2 sidebar d-none d-md-flex flex-column shadow" style="min-height:100vh;">
            <div class="text-center mb-4 mt-2">
                <img src="{{ asset('images/ski-brew-logo.png') }}" width="60" class="rounded-circle border border-3 mb-2" style="border-color: var(--camel) !important;">
                <h5 class="fw-bold mb-0">ADMIN PANEL</h5>
                <small style="color: var(--camel)">Ski Brew POS</small>
            </div>
            <div class="nav flex-column flex-grow-1">
                <a href="#" @click.prevent="activeTab = 'dashboard'" class="nav-link-custom mb-2" :class="activeTab === 'dashboard' ? 'active' : ''">📊 Dashboard</a>
                <a href="#" @click.prevent="activeTab = 'menu'" class="nav-link-custom mb-2" :class="activeTab === 'menu' ? 'active' : ''">🍵 Menu Management</a>
                <a href="#" @click.prevent="activeTab = 'pricing'" class="nav-link-custom mb-2" :class="activeTab === 'pricing' ? 'active' : ''">💰 Pricing</a>
                <a href="#" @click.prevent="activeTab = 'staff'; fetchStaff()" class="nav-link-custom mb-2" :class="activeTab === 'staff' ? 'active' : ''">👥 Staff Accounts</a>
                <a href="#" @click.prevent="activeTab = 'rawmats'; fetchRawMaterials()" class="nav-link-custom mb-2" :class="activeTab === 'rawmats' ? 'active' : ''">🧪 Raw Materials</a>
                <a href="#" @click.prevent="activeTab = 'history'; fetchHistory()" class="nav-link-custom mb-2" :class="activeTab === 'history' ? 'active' : ''">📜 Sales History</a>
                <a href="#" @click.prevent="activeTab = 'admins'; fetchAdmins()" class="nav-link-custom mb-2" :class="activeTab === 'admins' ? 'active' : ''">🔐 Admin Users</a>
                <a href="#" @click.prevent="activeTab = 'logs'; fetchLogs()" class="nav-link-custom mb-2" :class="activeTab === 'logs' ? 'active' : ''">📋 Activity Log</a>
                <hr style="border-color: rgba(255,255,255,0.2)" class="mt-auto">
                <a href="{{ route('admin.logout') }}" class="nav-link-custom text-danger">🚪 Logout</a>
            </div>
        </nav>

        {{-- MAIN CONTENT --}}
        <main class="col-12 col-md-10 main-content">

            {{-- DASHBOARD TAB --}}
            <div id="tab-dashboard" x-show="activeTab === 'dashboard'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Performance Overview</h2>
                    <span class="badge bg-success px-3 py-2 rounded-pill">● Admin Session Active</span>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-12 col-sm-6">
                        <div class="stat-card border-start border-5" style="border-color: var(--navy) !important;">
                            <small class="text-muted fw-bold text-uppercase">Lifetime Gross Revenue</small>
                            <h2 class="text-navy fw-bold m-0">₱<span x-text="salesSummary.total.toLocaleString(undefined, {minimumFractionDigits: 2})"></span></h2>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="stat-card border-start border-success border-5">
                            <small class="text-muted fw-bold text-uppercase">Total Units Sold</small>
                            <h2 class="text-navy fw-bold m-0" x-text="salesSummary.itemsSold.toLocaleString()"></h2>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="section-title">Revenue Over Time</div>
                        <div class="chart-container">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="section-title">Best Selling Products</div>
                        <div class="table-scroll-wrap">
                            <table class="table align-middle sticky-header">
                                <thead>
                                    <tr><th>Rank</th><th>Product</th><th>Units Sold</th><th>Revenue</th><th>% of Sales</th></tr>
                                </thead>
                                <tbody>
                                    <template x-for="(product, index) in bestSellers" :key="product.name">
                                        <tr class="product-row">
                                            <td>
                                                <div class="badge-rank"
                                                     :style="index === 0 ? 'background:#FFD700;color:#333' : index === 1 ? 'background:#C0C0C0;color:#333' : index === 2 ? 'background:#CD7F32;color:white' : 'background:#eee;color:#333'"
                                                     x-text="index + 1"></div>
                                            </td>
                                            <td class="fw-bold text-navy" x-text="product.name"></td>
                                            <td x-text="product.total_qty"></td>
                                            <td class="fw-bold">₱<span x-text="parseFloat(product.revenue).toLocaleString(undefined, {minimumFractionDigits: 2})"></span></td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="progress flex-grow-1" style="height: 8px;">
                                                        <div class="progress-bar" style="background: var(--camel);"
                                                             :style="'width:' + ((product.revenue / salesSummary.total) * 100).toFixed(1) + '%'"></div>
                                                    </div>
                                                    <small x-text="((product.revenue / salesSummary.total) * 100).toFixed(1) + '%'"></small>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MENU MANAGEMENT TAB --}}
            <div id="tab-menu" x-show="activeTab === 'menu'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Menu Management</h2>
                    <button @click="showAddModal = true" class="btn text-white fw-bold px-4 rounded-pill" style="background: var(--navy);">+ Add New Item</button>
                </div>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="table-scroll-wrap">
                        <table class="table align-middle m-0 sticky-header">
                            <thead class="text-secondary">
                                <tr>
                                    <th class="ps-4">Product Name</th>
                                    <th>Material Cost</th>
                                    <th>Total Cost</th>
                                    <th>Selling Price</th>
                                    <th>Profit Margin</th>
                                    <th>SRP</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="product in menuProducts" :key="product.id">
                                    <tr class="product-row">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div style="position:relative; width:45px; height:45px; flex-shrink:0;">
                                                    <img :src="product._previewUrl || (product.image_path ? '/images/products/' + product.image_path : '/images/placeholder-coffee.png')"
                                                         width="45" height="45"
                                                         style="border-radius:10px; object-fit:cover; border:2px solid var(--camel); cursor:pointer;"
                                                         @click="triggerPhotoChange(product.id)">
                                                    <div style="position:absolute;bottom:-2px;right:-2px;background:var(--camel);border-radius:50%;width:18px;height:18px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:10px;"
                                                         @click="triggerPhotoChange(product.id)">📷</div>
                                                    <input type="file" :id="'photo-' + product.id" accept="image/*" style="display:none" @change="uploadPhoto($event, product)">
                                                </div>
                                                <span class="fw-bold text-navy" x-text="product.name"></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-dark">₱<span x-text="parseFloat(product.material_cost || 0).toFixed(2)"></span></span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-dark">₱<span x-text="(parseFloat(product.material_cost) + 8).toFixed(2)"></span></span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success">₱<span x-text="((parseFloat(product.material_cost) + 8) * 2).toFixed(2)"></span></span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-primary">₱<span x-text="((parseFloat(product.material_cost) + 8) * 2 - (parseFloat(product.material_cost) + 8)).toFixed(2)"></span></span>
                                            <small class="text-muted ms-1" x-text="'(' + (((parseFloat(product.material_cost) + 8) * 2 - (parseFloat(product.material_cost) + 8)) / ((parseFloat(product.material_cost) + 8) * 2) * 100).toFixed(1) + '%)'"></small>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-navy">₱<span x-text="((parseFloat(product.material_cost) + 8) * 2.35).toFixed(2)"></span></span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex gap-2 justify-content-end align-items-center">
                                                <button @click="openRecipeModal(product)" class="btn-recipe">📋 Recipe</button>
                                                <button @click="deleteProduct(product.id)" class="btn-delete-menu">🗑️ Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- PRICING TAB --}}
            <div x-show="activeTab === 'pricing'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Per-Item Pricing & Sizes</h2>
                    <input type="text" x-model="pricingSearch" class="form-control w-auto"
                           placeholder="🔍 Search product..."
                           style="min-width:200px; border:2px solid var(--navy); border-radius:20px; padding:8px 16px;">
                </div>
                <div class="row g-4">
                    <template x-for="product in menuProducts.filter(p => p.name.toLowerCase().includes(pricingSearch.toLowerCase()))" :key="product.id">
                        <div class="col-12 col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 p-4" :style="!product.is_active ? 'opacity:0.6;' : ''">

                                {{-- Product header + active toggle --}}
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <img :src="product._previewUrl || (product.image_path ? '/images/products/' + product.image_path : '/images/placeholder-coffee.png')"
                                             width="50" height="50" style="border-radius:10px;object-fit:cover;border:2px solid var(--camel);">
                                        <div class="fw-bold text-navy" x-text="product.name"></div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <small class="fw-bold" :class="product.is_active ? 'text-success' : 'text-danger'"
                                               x-text="product.is_active ? 'Active' : 'Disabled'"></small>
                                        <div class="form-check form-switch mb-0">
                                            <input class="form-check-input" type="checkbox" role="switch"
                                                   :checked="product.is_active"
                                                   @change="toggleProduct(product)"
                                                   style="width:2.5em;height:1.3em;cursor:pointer;">
                                        </div>
                                    </div>
                                </div>

                                {{-- HOT sizes --}}
                                <div class="mb-2 d-flex align-items-center gap-2">
                                    <small class="fw-bold text-muted">☕ HOT</small>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <input type="checkbox" class="form-check-input"
                                                   :checked="getSizeEnabled(product, 'hot_8oz')"
                                                   @change="toggleSize(product, 'hot_8oz')"
                                                   style="cursor:pointer;">
                                            <label class="small text-muted mb-0">8oz Standard</label>
                                        </div>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" class="form-control" x-model="product.price_hot_8oz"
                                                   :disabled="!getSizeEnabled(product, 'hot_8oz')"
                                                   min="0" step="0.50">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <input type="checkbox" class="form-check-input"
                                                   :checked="getSizeEnabled(product, 'hot_12oz')"
                                                   @change="toggleSize(product, 'hot_12oz')"
                                                   style="cursor:pointer;">
                                            <label class="small text-muted mb-0">12oz Large</label>
                                        </div>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" class="form-control" x-model="product.price_hot_12oz"
                                                   :disabled="!getSizeEnabled(product, 'hot_12oz')"
                                                   min="0" step="0.50">
                                        </div>
                                    </div>
                                </div>
                                {{-- Hot custom sizes --}}
                                <template x-for="cs in (product.custom_sizes || []).filter(s => s.temp === 'hot')" :key="cs.id">
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center gap-1 mb-1">
                                                <input type="checkbox" class="form-check-input"
                                                       :checked="cs.is_enabled"
                                                       @change="toggleCustomSize(cs)"
                                                       style="cursor:pointer;">
                                                <label class="small text-muted mb-0" x-text="cs.label + ' (custom)'"></label>
                                                <button @click="deleteCustomSize(product, cs)" class="btn btn-sm p-0 text-danger ms-1" style="line-height:1;font-size:0.75rem;">✕</button>
                                            </div>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" class="form-control" x-model="cs.price"
                                                       :disabled="!cs.is_enabled"
                                                       @change="saveCustomSize(cs)"
                                                       min="0" step="0.50">
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                {{-- ICED sizes --}}
                                <div class="mb-2 mt-2 d-flex align-items-center gap-2">
                                    <small class="fw-bold text-muted">🧊 ICED</small>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6">
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <input type="checkbox" class="form-check-input"
                                                   :checked="getSizeEnabled(product, 'iced_12oz')"
                                                   @change="toggleSize(product, 'iced_12oz')"
                                                   style="cursor:pointer;">
                                            <label class="small text-muted mb-0">12oz Regular</label>
                                        </div>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" class="form-control" x-model="product.price_iced_12oz"
                                                   :disabled="!getSizeEnabled(product, 'iced_12oz')"
                                                   min="0" step="0.50">
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="d-flex align-items-center gap-1 mb-1">
                                            <input type="checkbox" class="form-check-input"
                                                   :checked="getSizeEnabled(product, 'iced_16oz')"
                                                   @change="toggleSize(product, 'iced_16oz')"
                                                   style="cursor:pointer;">
                                            <label class="small text-muted mb-0">16oz X-Large</label>
                                        </div>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" class="form-control" x-model="product.price_iced_16oz"
                                                   :disabled="!getSizeEnabled(product, 'iced_16oz')"
                                                   min="0" step="0.50">
                                        </div>
                                    </div>
                                </div>
                                {{-- Iced custom sizes --}}
                                <template x-for="cs in (product.custom_sizes || []).filter(s => s.temp === 'iced')" :key="cs.id">
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <div class="d-flex align-items-center gap-1 mb-1">
                                                <input type="checkbox" class="form-check-input"
                                                       :checked="cs.is_enabled"
                                                       @change="toggleCustomSize(cs)"
                                                       style="cursor:pointer;">
                                                <label class="small text-muted mb-0" x-text="cs.label + ' (custom)'"></label>
                                                <button @click="deleteCustomSize(product, cs)" class="btn btn-sm p-0 text-danger ms-1" style="line-height:1;font-size:0.75rem;">✕</button>
                                            </div>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" class="form-control" x-model="cs.price"
                                                       :disabled="!cs.is_enabled"
                                                       @change="saveCustomSize(cs)"
                                                       min="0" step="0.50">
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                {{-- Add custom size --}}
                                <div class="border rounded-3 p-2 mt-2 mb-3" style="background:#fffaf5;">
                                    <div class="small fw-bold text-muted mb-2">+ Add Custom Size</div>
                                    <div class="d-flex gap-2">
                                        <select x-model="product._newSize.temp" class="form-select form-select-sm" style="flex:1;">
                                            <option value="hot">☕ Hot</option>
                                            <option value="iced">🧊 Iced</option>
                                        </select>
                                        <input type="text" x-model="product._newSize.label" class="form-control form-control-sm"
                                               placeholder="e.g. 20oz" style="flex:1;">
                                        <div class="input-group input-group-sm" style="flex:1.5;">
                                            <span class="input-group-text">₱</span>
                                            <input type="number" x-model="product._newSize.price" class="form-control" min="0" step="0.50" placeholder="0">
                                        </div>
                                        <button @click="addCustomSize(product)"
                                                class="btn btn-sm fw-bold text-white px-3 rounded-pill"
                                                style="background:var(--camel);white-space:nowrap;">Add</button>
                                    </div>
                                </div>

                                <button @click="savePricing(product)" class="btn w-100 fw-bold rounded-pill text-white" style="background:var(--navy);">Save Prices</button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- STAFF ACCOUNTS TAB --}}
            <div id="tab-staff" x-show="activeTab === 'staff'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Staff Accounts</h2>
                    <button @click="showAddStaffModal = true" class="btn text-white fw-bold px-4 rounded-pill" style="background: var(--navy);">+ Add Staff Account</button>
                </div>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="table-scroll-wrap">
                        <table class="table align-middle m-0 sticky-header">
                            <thead class="text-secondary">
                                <tr>
                                    <th class="ps-4">Name</th><th>Username</th><th>Created</th><th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="staffList.length === 0">
                                    <tr><td colspan="4" class="text-center text-muted py-5">No staff accounts yet. Add one above!</td></tr>
                                </template>
                                <template x-for="staff in staffList" :key="staff.id">
                                    <tr class="product-row">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                                     style="width:40px;height:40px;background:var(--navy);font-size:1rem;"
                                                     x-text="staff.name.charAt(0).toUpperCase()"></div>
                                                <span class="fw-bold text-navy" x-text="staff.name"></span>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border fw-bold" x-text="staff.username"></span></td>
                                        <td class="text-muted small" x-text="new Date(staff.created_at).toLocaleDateString()"></td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <button @click="openResetPassword(staff)" class="btn btn-sm fw-bold px-3 rounded-pill btn-outline-secondary">🔑 Reset Password</button>
                                                <button @click="deleteStaff(staff.id)" class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-pill">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- RAW MATERIALS TAB --}}
            <div id="tab-rawmats" x-show="activeTab === 'rawmats'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Raw Materials & SKU</h2>
                    <div class="d-flex gap-2">
                        <button @click="showAddRawMatModal = true" class="btn fw-bold px-4 rounded-pill text-white" style="background: var(--navy);">+ Add Material</button>
                    </div>
                </div>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="table-scroll-wrap">
                        <table class="table align-middle m-0 sticky-header">
                            <thead class="text-secondary">
                                <tr>
                                    <th class="ps-4">SKU</th><th>Raw Material</th><th>Unit</th><th>Unit Price (₱)</th><th>Supplier</th><th>Last Updated</th><th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="mat in rawMaterials" :key="mat.sku">
                                    <tr class="product-row">
                                        <td class="ps-4">
                                            <span class="badge fw-bold px-3 py-2" style="background: var(--navy); color: white; border-radius: 8px; font-family: monospace; font-size: 0.85rem;" x-text="mat.sku"></span>
                                        </td>
                                        <td class="fw-bold text-navy" x-text="mat.name"></td>
                                        <td><span class="badge bg-light text-dark border" x-text="mat.unit"></span></td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <span class="input-group-text bg-white">₱</span>
                                                <input type="number" class="form-control fw-bold" x-model="mat.unit_price" min="0" step="0.0001">
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control form-control-sm" x-model="mat.supplier" placeholder="Supplier name">
                                        </td>
                                        <td class="text-muted small" x-text="new Date(mat.updated_at).toLocaleDateString()"></td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <button @click="updateRawMaterial(mat)" class="btn btn-sm fw-bold px-3 rounded-pill text-white" style="background: var(--navy);">Save & Recalculate</button>
                                                <button @click="deleteRawMaterial(mat)" class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-pill">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- SALES HISTORY TAB --}}
            <div id="tab-history" x-show="activeTab === 'history'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Sales Analytics</h2>
                    <div class="d-flex align-items-center gap-2 bg-white p-1 rounded-pill shadow-sm border" style="border-color: var(--camel) !important;">
                        <span class="ps-3 text-dark small fw-bold">DATE:</span>
                        <input type="date" x-model="historyDate" @change="fetchHistory()" class="form-control border-0 bg-transparent fw-bold" style="max-width:200px;">
                    </div>
                </div>
                <div class="row g-4 mb-4">
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="stat-card border-start border-success border-5">
                            <small class="text-muted fw-bold text-uppercase">Successful Sales</small>
                            <h2 class="text-success fw-bold m-0">₱<span x-text="historyStats.success.toFixed(2)"></span></h2>
                            <small class="text-muted" x-text="historyStats.count + ' Transactions'"></small>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="stat-card border-start border-danger border-5">
                            <small class="text-muted fw-bold text-uppercase">Total Voids</small>
                            <h2 class="text-danger fw-bold m-0">₱<span x-text="historyStats.voided.toFixed(2)"></span></h2>
                            <small class="text-muted">Filtered by date</small>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="stat-card" style="background: var(--navy); color: white;">
                            <small class="fw-bold" style="opacity:0.75;">AVG. ORDER VALUE</small>
                            <h2 class="m-0 fw-bold">₱<span x-text="historyStats.avg.toFixed(2)"></span></h2>
                            <small style="opacity:0.75;">Daily average</small>
                        </div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <template x-if="Object.keys(historyData).length === 0">
                        <div class="p-5 text-center"><h4 class="text-muted">No records found for this date.</h4></div>
                    </template>
                    <template x-if="Object.keys(historyData).length > 0">
                        <div class="table-scroll-wrap">
                            <table class="table align-middle m-0 sticky-header">
                                <thead>
                                    <tr><th class="ps-4">Time</th><th>Customer</th><th>Cashier</th><th>Order Details</th><th>Total</th><th class="pe-4">Status</th></tr>
                                </thead>
                                <tbody>
                                    <template x-for="(group, id) in historyData" :key="id">
                                        <tr :style="group.status === 'completed' ? 'border-left: 6px solid #28a745;' : 'border-left: 6px solid #dc3545; background:#fff5f5; opacity:0.8;'">
                                            <td class="ps-4 small text-muted" x-text="group.date"></td>
                                            <td class="fw-bold text-navy" x-text="group.customer"></td>
                                            <td><span class="badge rounded-pill bg-light text-dark border fw-bold small" x-text="group.cashier"></span></td>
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
                                                <span class="badge rounded-pill" :class="group.status === 'completed' ? 'bg-success' : 'bg-danger'" x-text="group.status.toUpperCase()"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </template>
                </div>
            </div>

            {{-- ADMIN USERS TAB --}}
            <div id="tab-admins" x-show="activeTab === 'admins'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Admin Users</h2>
                    <button @click="showAddAdminModal = true" class="btn text-white fw-bold px-4 rounded-pill" style="background: var(--navy);">+ Add Admin</button>
                </div>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="table-scroll-wrap">
                        <table class="table align-middle m-0 sticky-header">
                            <thead class="text-secondary">
                                <tr>
                                    <th class="ps-4">Name</th><th>Username</th><th>Role</th><th>Created</th><th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="adminList.length === 0">
                                    <tr><td colspan="5" class="text-center text-muted py-5">No admin accounts yet.</td></tr>
                                </template>
                                <template x-for="adm in adminList" :key="adm.id">
                                    <tr class="product-row">
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                                     style="width:40px;height:40px;font-size:1rem;"
                                                     :style="adm.is_super == 1 ? 'background:#C19A6B' : 'background:var(--navy)'"
                                                     x-text="adm.name.charAt(0).toUpperCase()"></div>
                                                <span class="fw-bold text-navy" x-text="adm.name"></span>
                                            </div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border fw-bold" x-text="adm.username"></span></td>
                                        <td>
                                            <span class="badge rounded-pill fw-bold"
                                                  :class="adm.is_super == 1 ? 'bg-warning text-dark' : 'bg-secondary'"
                                                  x-text="adm.is_super == 1 ? '⭐ Super Admin' : 'Admin'"></span>
                                        </td>
                                        <td class="text-muted small" x-text="new Date(adm.created_at).toLocaleDateString()"></td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex gap-2 justify-content-end">
                                                <button @click="openResetAdminPassword(adm)" class="btn btn-sm fw-bold px-3 rounded-pill btn-outline-secondary">🔑 Reset Password</button>
                                                <template x-if="adm.is_super != 1 && {{ session('admin_is_super') ? 'true' : 'false' }}">
                                                    <button @click="deleteAdmin(adm)" class="btn btn-sm btn-outline-danger fw-bold px-3 rounded-pill">Delete</button>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- ACTIVITY LOG TAB --}}
            <div id="tab-logs" x-show="activeTab === 'logs'">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                    <h2 class="fw-bold text-navy m-0">Activity Log</h2>
                    <div class="d-flex gap-2 align-items-center">
                        <select x-model="logFilterAdminId" @change="fetchLogs()" class="form-select form-select-sm rounded-pill" style="min-width:160px;border:2px solid var(--navy);">
                            <option value="">All Admins</option>
                            <template x-for="adm in adminList" :key="adm.id">
                                <option :value="adm.id" x-text="adm.name"></option>
                            </template>
                        </select>
                    </div>
                </div>
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="table-scroll-wrap" style="--above-table:145px;">
                        <table class="table align-middle m-0 sticky-header">
                            <thead class="text-secondary">
                                <tr>
                                    <th class="ps-4">Timestamp</th><th>Admin</th><th>Action</th><th class="pe-4">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="activityLogs.length === 0">
                                    <tr><td colspan="4" class="text-center text-muted py-5">No activity recorded yet.</td></tr>
                                </template>
                                <template x-for="log in activityLogs" :key="log.id">
                                    <tr class="product-row">
                                        <td class="ps-4 small text-muted" x-text="new Date(log.created_at).toLocaleString()"></td>
                                        <td>
                                            <span class="badge rounded-pill fw-bold" style="background:var(--navy);color:white;" x-text="log.admin_name"></span>
                                        </td>
                                        <td class="fw-bold text-navy" x-text="log.action"></td>
                                        <td class="pe-4 small text-muted" x-text="log.details || '—'"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

{{-- ADD PRODUCT MODAL --}}
<div x-show="showAddModal" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;">
    <div class="bg-white rounded-4 shadow-lg d-flex flex-column" style="width:100%;max-width:460px;max-height:90vh;">
        {{-- Fixed header --}}
        <div class="d-flex justify-content-between align-items-center p-4 pb-3 border-bottom">
            <h5 class="fw-bold text-navy m-0">Add New Menu Item</h5>
            <button @click="showAddModal = false; resetNewProduct()" class="btn-close"></button>
        </div>
        {{-- Scrollable body --}}
        <div class="overflow-y-auto p-4 pt-3 flex-grow-1" style="overflow-y:auto;">
            <div class="mb-3">
                <label class="small fw-bold text-muted mb-2 d-block">Product Photo</label>
                <div class="photo-upload-area" @click="document.getElementById('new-product-photo').click()">
                    <template x-if="!newProduct.previewUrl">
                        <div>
                            <div style="font-size:2rem;">📷</div>
                            <div class="small text-muted mt-1">Click to upload photo</div>
                            <div class="small text-muted">JPG, PNG (max 10MB)</div>
                        </div>
                    </template>
                    <template x-if="newProduct.previewUrl">
                        <div>
                            <img :src="newProduct.previewUrl" class="photo-preview mb-2">
                            <div class="small text-muted">Click to change</div>
                        </div>
                    </template>
                </div>
                <input type="file" id="new-product-photo" accept="image/jpeg,image/png,image/jpg" style="display:none" @change="previewNewPhoto($event)">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-muted">Product Name</label>
                <input type="text" x-model="newProduct.name" class="form-control" placeholder="e.g. Caramel Macchiato">
            </div>
            <div class="mb-3">
                <label class="small fw-bold text-muted d-block mb-2">🧪 Recipe / Ingredients</label>
                <div class="border rounded-3 bg-light d-flex flex-column" style="max-height:300px;">
                    {{-- Scrollable ingredient list --}}
                    <div class="p-3 pb-0 overflow-auto flex-grow-1">
                        <template x-for="line in (newProduct.recipe || [])" :key="line.sku">
                            <div class="d-flex justify-content-between align-items-center mb-2 bg-white rounded-2 px-3 py-2 shadow-sm">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="badge" style="background:var(--navy);color:white;font-family:monospace;" x-text="line.sku"></span>
                                    <span class="fw-bold small" x-text="line.name"></span>
                                    <span class="text-muted small" x-text="'× ' + line.qty + ' ' + line.unit"></span>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="small text-success fw-bold" x-text="'₱' + (line.unit_price * line.qty).toFixed(2)"></span>
                                    <button @click="removeNewProductRecipeLine(line.sku)" class="btn btn-sm btn-outline-danger rounded-circle" style="width:24px;height:24px;padding:0;line-height:1;">×</button>
                                </div>
                            </div>
                        </template>
                    </div>
                    {{-- Pinned add row --}}
                    <div class="p-3 border-top bg-light rounded-bottom-3">
                        <div class="d-flex gap-2">
                            <select x-model="newProduct._newLine.sku" class="form-select form-select-sm" style="flex:2;">
                                <option value="">Select ingredient...</option>
                                <template x-for="mat in rawMaterials" :key="mat.sku">
                                    <option :value="mat.sku" x-text="mat.sku + ' — ' + mat.name + ' (' + mat.unit + ')'"></option>
                                </template>
                            </select>
                            <input type="number" x-model="newProduct._newLine.qty" class="form-control form-control-sm" placeholder="Qty" style="flex:1;" min="0">
                            <button @click="addNewProductRecipeLine()" class="btn btn-sm text-white fw-bold rounded-pill px-3" style="background:var(--camel);">+ Add</button>
                        </div>
                        <div class="text-end mt-2">
                            <small class="text-muted">Material Cost: </small>
                            <span class="fw-bold text-navy" x-text="'₱' + newProductRecipeTotal().toFixed(2)"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Fixed footer --}}
        <div class="d-flex gap-2 p-4 pt-3 border-top">
            <button @click="showAddModal = false; resetNewProduct()" class="btn btn-outline-secondary flex-grow-1 rounded-pill">Cancel</button>
            <button @click="addProduct()" class="btn text-white fw-bold flex-grow-1 rounded-pill" style="background:var(--navy);">Add Item</button>
        </div>
    </div>
</div>

{{-- RECIPE MODAL --}}
<div x-show="showRecipeModal" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:9999;display:flex;align-items:center;justify-content:center;overflow-y:auto;padding:20px;">
    <div class="bg-white rounded-4 shadow-lg p-4" style="width:100%;max-width:580px;max-height:90vh;overflow-y:auto;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold text-navy m-0" x-text="'📋 Recipe: ' + (recipeProduct?.name || '')"></h5>
                <small class="text-muted">Edit ingredients and quantities</small>
            </div>
            <button @click="showRecipeModal = false" class="btn-close"></button>
        </div>
        <div class="mb-3">
            <template x-if="recipeLines.length === 0">
                <div class="text-center text-muted py-3 bg-light rounded-3">
                    <div style="font-size:1.5rem;">🧪</div>
                    <div class="small">No ingredients yet. Add some below!</div>
                </div>
            </template>
            <template x-for="line in recipeLines" :key="line.sku">
                <div class="d-flex justify-content-between align-items-center mb-2 border rounded-3 px-3 py-2 bg-light">
                    <div>
                        <span class="badge me-2 fw-bold" style="background:var(--navy);color:white;font-family:monospace;font-size:0.75rem;" x-text="line.sku"></span>
                        <span class="fw-bold" x-text="line.name"></span>
                        <span class="text-muted small ms-2" x-text="'(' + line.unit + ' @ ₱' + parseFloat(line.unit_price).toFixed(4) + '/unit)'"></span>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="input-group input-group-sm" style="width:120px;">
                            <input type="number" x-model="line.qty" class="form-control fw-bold text-center" min="0" step="0.1">
                            <span class="input-group-text bg-white small" x-text="line.unit"></span>
                        </div>
                        <span class="small fw-bold text-success" style="min-width:60px;text-align:right;" x-text="'₱' + (line.unit_price * line.qty).toFixed(2)"></span>
                        <button @click="removeRecipeLine(line.sku)" class="btn btn-sm btn-outline-danger rounded-circle" style="width:28px;height:28px;padding:0;line-height:1;font-size:1rem;">×</button>
                    </div>
                </div>
            </template>
        </div>
        <div class="border rounded-3 p-3 mb-3" style="background:#fffaf5;">
            <div class="small fw-bold text-muted mb-2">Add Ingredient</div>
            <div class="d-flex gap-2">
                <select x-model="newRecipeLine.sku" class="form-select form-select-sm" style="flex:2;">
                    <option value="">Select raw material...</option>
                    <template x-for="mat in rawMaterials" :key="mat.sku">
                        <option :value="mat.sku" x-text="mat.sku + ' — ' + mat.name + ' (' + mat.unit + ')'"></option>
                    </template>
                </select>
                <input type="number" x-model="newRecipeLine.qty" class="form-control form-control-sm" placeholder="Qty" style="flex:1;" min="0" step="0.1">
                <button @click="addRecipeLine()" class="btn btn-sm fw-bold text-white rounded-pill px-3" style="background:var(--camel);">+ Add</button>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded-3" style="background:#f0f4ff;">
            <div>
                <div class="small text-muted fw-bold">TOTAL MATERIAL COST</div>
                <div class="small text-muted">Labor ₱3 + Overhead ₱5 added automatically</div>
            </div>
            <div class="text-end">
                <h4 class="fw-bold text-navy m-0" x-text="'₱' + recipeTotal().toFixed(2)"></h4>
                <small class="text-success fw-bold" x-text="'Total Cost: ₱' + (recipeTotal() + 8).toFixed(2)"></small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button @click="showRecipeModal = false" class="btn btn-outline-secondary flex-grow-1 rounded-pill">Cancel</button>
            <button @click="saveRecipe()" class="btn fw-bold text-white flex-grow-1 rounded-pill" style="background:var(--navy);">💾 Save Recipe & Recalculate</button>
        </div>
    </div>
</div>

{{-- ADD STAFF MODAL --}}
<div x-show="showAddStaffModal" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;">
    <div class="bg-white rounded-4 shadow-lg p-4" style="width:100%;max-width:420px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-navy m-0">Add Staff Account</h5>
            <button @click="showAddStaffModal = false; resetNewStaff()" class="btn-close"></button>
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">Full Name</label>
            <input type="text" x-model="newStaff.name" class="form-control" placeholder="e.g. Juan dela Cruz">
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">Username</label>
            <input type="text" x-model="newStaff.username" class="form-control" placeholder="e.g. juan123">
        </div>
        <div class="mb-4">
            <label class="small fw-bold text-muted">Password</label>
            <div class="input-group">
                <input :type="showAddStaffPw ? 'text' : 'password'" x-model="newStaff.password" class="form-control" placeholder="Set a password">
                <button type="button" class="toggle-pw" @click="showAddStaffPw = !showAddStaffPw">
                    <span x-text="showAddStaffPw ? '🙈' : '👁️'"></span>
                </button>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button @click="showAddStaffModal = false; resetNewStaff()" class="btn btn-outline-secondary flex-grow-1 rounded-pill">Cancel</button>
            <button @click="addStaff()" class="btn text-white fw-bold flex-grow-1 rounded-pill" style="background:var(--navy);">Create Account</button>
        </div>
    </div>
</div>

{{-- RESET PASSWORD MODAL --}}
<div x-show="showResetModal" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;">
    <div class="bg-white rounded-4 shadow-lg p-4" style="width:100%;max-width:420px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-navy m-0">Reset Password</h5>
            <button @click="showResetModal = false" class="btn-close"></button>
        </div>
        <p class="text-muted small mb-3">Resetting password for: <strong x-text="resetTarget.name"></strong></p>
        <div class="mb-4">
            <label class="small fw-bold text-muted">New Password</label>
            <div class="input-group">
                <input :type="showResetPw ? 'text' : 'password'" x-model="resetTarget.newPassword" class="form-control" placeholder="Enter new password">
                <button type="button" class="toggle-pw" @click="showResetPw = !showResetPw">
                    <span x-text="showResetPw ? '🙈' : '👁️'"></span>
                </button>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button @click="showResetModal = false" class="btn btn-outline-secondary flex-grow-1 rounded-pill">Cancel</button>
            <button @click="resetPassword()" class="btn text-white fw-bold flex-grow-1 rounded-pill" style="background:var(--navy);">Save Password</button>
        </div>
    </div>
</div>

{{-- ADD RAW MATERIAL MODAL --}}
<div x-show="showAddRawMatModal" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;">
    <div class="bg-white rounded-4 shadow-lg p-4" style="width:100%;max-width:440px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-navy m-0">Add Raw Material</h5>
            <button @click="showAddRawMatModal = false; newRawMat = { sku:'', name:'', unit:'', unit_price:0, supplier:'' }" class="btn-close"></button>
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">SKU</label>
            <input type="text" x-model="newRawMat.sku" @input="newRawMat.sku = newRawMat.sku.toUpperCase()" class="form-control" placeholder="e.g. RM-013" style="font-family: monospace;">
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">Name</label>
            <input type="text" x-model="newRawMat.name" class="form-control" placeholder="e.g. Vanilla Syrup">
        </div>
        <div class="row mb-3">
            <div class="col-6">
                <label class="small fw-bold text-muted">Unit</label>
                <input type="text" x-model="newRawMat.unit" class="form-control" placeholder="g / ml / pc">
            </div>
            <div class="col-6">
                <label class="small fw-bold text-muted">Unit Price (₱)</label>
                <div class="input-group">
                    <span class="input-group-text">₱</span>
                    <input type="number" x-model="newRawMat.unit_price" class="form-control" min="0" step="0.0001" placeholder="0.0000">
                </div>
            </div>
        </div>
        <div class="mb-4">
            <label class="small fw-bold text-muted">Supplier <span class="fw-normal text-muted">(optional)</span></label>
            <input type="text" x-model="newRawMat.supplier" class="form-control" placeholder="e.g. Marketplace">
        </div>
        <div class="d-flex gap-2">
            <button @click="showAddRawMatModal = false; newRawMat = { sku:'', name:'', unit:'', unit_price:0, supplier:'' }" class="btn btn-outline-secondary flex-grow-1 rounded-pill">Cancel</button>
            <button @click="addRawMaterial()" class="btn text-white fw-bold flex-grow-1 rounded-pill" style="background: var(--navy);">Add Material</button>
        </div>
    </div>
</div>

{{-- ADD ADMIN MODAL --}}
<div x-show="showAddAdminModal" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;">
    <div class="bg-white rounded-4 shadow-lg p-4" style="width:100%;max-width:420px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-navy m-0">Add Admin Account</h5>
            <button @click="showAddAdminModal = false; resetNewAdmin()" class="btn-close"></button>
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">Full Name</label>
            <input type="text" x-model="newAdmin.name" class="form-control" placeholder="e.g. Maria Santos">
        </div>
        <div class="mb-3">
            <label class="small fw-bold text-muted">Username</label>
            <input type="text" x-model="newAdmin.username" class="form-control" placeholder="e.g. maria123">
        </div>
        <div class="mb-4">
            <label class="small fw-bold text-muted">Password</label>
            <div class="input-group">
                <input :type="showAddAdminPw ? 'text' : 'password'" x-model="newAdmin.password" class="form-control" placeholder="Set a password">
                <button type="button" class="toggle-pw" @click="showAddAdminPw = !showAddAdminPw">
                    <span x-text="showAddAdminPw ? '🙈' : '👁️'"></span>
                </button>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button @click="showAddAdminModal = false; resetNewAdmin()" class="btn btn-outline-secondary flex-grow-1 rounded-pill">Cancel</button>
            <button @click="addAdmin()" class="btn text-white fw-bold flex-grow-1 rounded-pill" style="background:var(--navy);">Create Admin</button>
        </div>
    </div>
</div>

{{-- RESET ADMIN PASSWORD MODAL --}}
<div x-show="showResetAdminModal" x-cloak style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;display:flex;align-items:center;justify-content:center;">
    <div class="bg-white rounded-4 shadow-lg p-4" style="width:100%;max-width:420px;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-navy m-0">Reset Admin Password</h5>
            <button @click="showResetAdminModal = false" class="btn-close"></button>
        </div>
        <p class="text-muted small mb-3">Resetting password for: <strong x-text="resetAdminTarget.name"></strong></p>
        <div class="mb-4">
            <label class="small fw-bold text-muted">New Password</label>
            <div class="input-group">
                <input :type="showResetAdminPw ? 'text' : 'password'" x-model="resetAdminTarget.newPassword" class="form-control" placeholder="Enter new password">
                <button type="button" class="toggle-pw" @click="showResetAdminPw = !showResetAdminPw">
                    <span x-text="showResetAdminPw ? '🙈' : '👁️'"></span>
                </button>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button @click="showResetAdminModal = false" class="btn btn-outline-secondary flex-grow-1 rounded-pill">Cancel</button>
            <button @click="resetAdminPassword()" class="btn text-white fw-bold flex-grow-1 rounded-pill" style="background:var(--navy);">Save Password</button>
        </div>
    </div>
</div>

{{-- ── NOTIFY & CONFIRM SYSTEM ── --}}
<div id="sb-confirm-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.55);z-index:99998;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:20px;padding:36px 28px;max-width:420px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.25);text-align:center;font-family:'Segoe UI',sans-serif;animation:sbSlideIn 0.25s ease;">
        <div style="font-size:2.8rem;margin-bottom:12px;">🤔</div>
        <div id="sb-confirm-message" style="font-size:1.05rem;font-weight:700;color:#000067;margin-bottom:6px;"></div>
        <div id="sb-confirm-subtext" style="font-size:0.85rem;color:#999;margin-bottom:24px;display:none;"></div>
        <div style="display:flex;gap:12px;justify-content:center;">
            <button onclick="sbConfirmAnswer(false)" style="flex:1;max-width:140px;padding:11px 20px;border-radius:30px;border:2px solid #dee2e6;background:white;font-weight:700;font-size:0.9rem;cursor:pointer;transition:0.2s;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='white'">Cancel</button>
            <button onclick="sbConfirmAnswer(true)"  style="flex:1;max-width:140px;padding:11px 20px;border-radius:30px;border:none;background:linear-gradient(135deg,#000067,#0000aa);color:white;font-weight:700;font-size:0.9rem;cursor:pointer;box-shadow:0 4px 14px rgba(0,0,103,0.3);">Confirm</button>
        </div>
    </div>
</div>
<style>
@keyframes sbSlideIn { from { opacity:0; transform:translateY(20px) scale(0.96); } to { opacity:1; transform:translateY(0) scale(1); } }
@keyframes sbToastIn { from { opacity:0; transform:translateX(-50%) translateY(-16px); } to { opacity:1; transform:translateX(-50%) translateY(0); } }
</style>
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
        animation:sbToastIn 0.28s ease forwards;`;
    el.innerHTML = `<span style="font-size:1.25rem;flex-shrink:0">${icons[type]||'ℹ️'}</span>
                    <span style="font-size:0.93rem;font-weight:600;line-height:1.4">${message}</span>`;
    document.body.appendChild(el);
    setTimeout(() => {
        el.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
        el.style.opacity = '0'; el.style.transform = 'translateX(-50%) translateY(-16px)';
        setTimeout(() => el.remove(), 320);
    }, 3300);
}
function sbConfirm(message, subtext = '') {
    return new Promise(resolve => {
        const overlay = document.getElementById('sb-confirm-overlay');
        document.getElementById('sb-confirm-message').textContent = message;
        const sub = document.getElementById('sb-confirm-subtext');
        sub.textContent = subtext;
        sub.style.display = subtext ? 'block' : 'none';
        overlay.style.display = 'flex';
        window._sbConfirmResolve = resolve;
    });
}
function sbConfirmAnswer(val) {
    document.getElementById('sb-confirm-overlay').style.display = 'none';
    if (window._sbConfirmResolve) { window._sbConfirmResolve(val); window._sbConfirmResolve = null; }
}
</script>


<script>
function adminApp() {
    return {
        activeTab: 'dashboard',
        salesSummary: { total: 0, itemsSold: 0 },
        bestSellers: [],
        totalOrders: 0,
        menuProducts: [],
        pricingSearch: '',
        showAddModal: false,
        newProduct: { name: '', material_cost: 0, selling_price: 0, file: null, previewUrl: null, recipe: [], _newLine: { sku: '', qty: 0 } },
        showRecipeModal: false,
        recipeProduct: null,
        recipeLines: [],
        newRecipeLine: { sku: '', qty: 0 },
        chartInstance: null,
        _chartData: [],
        rawMaterials: [],
        historyData: {},
        historyDate: new Date().toISOString().split('T')[0],
        historyStats: { success: 0, voided: 0, count: 0, avg: 0 },
        staffList: [],
        showAddStaffModal: false,
        showAddStaffPw: false,
        newStaff: { name: '', username: '', password: '' },
        showResetModal: false,
        showResetPw: false,
        resetTarget: { id: null, name: '', newPassword: '' },
        showAddRawMatModal: false,
        newRawMat: { sku: '', name: '', unit: '', unit_price: 0, supplier: '' },

        // Admin users
        adminList: [],
        showAddAdminModal: false,
        showAddAdminPw: false,
        newAdmin: { name: '', username: '', password: '' },
        showResetAdminModal: false,
        showResetAdminPw: false,
        resetAdminTarget: { id: null, name: '', newPassword: '' },

        // Activity log
        activityLogs: [],
        logFilterAdminId: '',

        async init() {
            await this.fetchDashboardData();
            await this.fetchMenuProducts();
            await this.fetchRawMaterials();
            await this.fetchChartData();
            await this.fetchAdmins();
        },

        async fetchDashboardData() {
            const res = await fetch('/api/admin/inventory-summary');
            const data = await res.json();
            this.bestSellers = data.products;
            this.salesSummary = data.summary;
            this.totalOrders = data.summary.totalOrders;
        },

        async fetchMenuProducts() {
            const res = await fetch('/api/admin/products');
            const products = await res.json();
            this.menuProducts = products.map(p => ({
                ...p,
                _previewUrl: null,
                _newSize: { temp: 'hot', label: '', price: 0 }
            }));
        },

        async fetchChartData() {
            const res = await fetch('/api/admin/sales-chart');
            const data = await res.json();
            this._chartData = data;
            setTimeout(() => this.renderChart(), 500);
        },

        renderChart() {
            if (typeof Chart === 'undefined') { setTimeout(() => this.renderChart(), 300); return; }
            const data = this._chartData || [];
            if (data.length === 0) return;
            if (this.chartInstance) return; // already rendered, don't touch it
            const ctx = document.getElementById('salesChart');
            if (!ctx) { setTimeout(() => this.renderChart(), 200); return; }

            let labels = data.map(d => d.date);
            let revenues = data.map(d => parseFloat(d.revenue));

            // If only 1 data point, show it rising from 0 so the line is visible
            if (labels.length === 1) {
                labels = [labels[0], labels[0]];
                revenues = [0, revenues[0]];
            }
            if (labels.length === 0) {
                labels = ['No data'];
                revenues = [0];
            }

            this.chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Daily Revenue (₱)',
                        data: revenues,
                        borderColor: '#000067',
                        backgroundColor: (context) => {
                            const chart = context.chart;
                            const { ctx: c, chartArea } = chart;
                            if (!chartArea) return 'rgba(0,0,103,0.08)';
                            const gradient = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                            gradient.addColorStop(0, 'rgba(0,0,103,0.18)');
                            gradient.addColorStop(1, 'rgba(0,0,103,0.01)');
                            return gradient;
                        },
                        borderWidth: 3,
                        pointBackgroundColor: '#C19A6B',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#000067',
                            titleColor: '#C19A6B',
                            bodyColor: 'white',
                            padding: 12,
                            callbacks: {
                                label: ctx => ' ₱' + ctx.parsed.y.toLocaleString(undefined, { minimumFractionDigits: 2 })
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(0,0,0,0.04)' },
                            ticks: { color: '#888', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.06)' },
                            ticks: {
                                color: '#888',
                                font: { size: 11 },
                                callback: val => '₱' + val.toLocaleString()
                            }
                        }
                    }
                }
            });
        },

        async updateProduct(product) {
            const res = await fetch(`/api/admin/products/${product.id}/update`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ selling_price: product.selling_price })
            });
            if (res.ok) sbNotify(`"${product.name}" updated successfully!`);
            else sbNotify('Error updating product.', 'error');
        },

        async savePricing(product) {
            const res = await fetch(`/api/admin/products/${product.id}/update`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({
                    price_hot_8oz:   product.price_hot_8oz,
                    price_hot_12oz:  product.price_hot_12oz,
                    price_iced_12oz: product.price_iced_12oz,
                    price_iced_16oz: product.price_iced_16oz,
                    sizes_enabled:   product.sizes_enabled || { hot_8oz: true, hot_12oz: true, iced_12oz: true, iced_16oz: true },
                })
            });
            if (res.ok) sbNotify(`Prices saved for "${product.name}"!`);
            else sbNotify('Error saving prices.', 'error');
        },

        getSizeEnabled(product, sizeKey) {
            if (!product.sizes_enabled) return true;
            const se = typeof product.sizes_enabled === 'string'
                ? JSON.parse(product.sizes_enabled)
                : product.sizes_enabled;
            return se[sizeKey] !== false;
        },

        toggleSize(product, sizeKey) {
            if (!product.sizes_enabled) {
                product.sizes_enabled = { hot_8oz: true, hot_12oz: true, iced_12oz: true, iced_16oz: true };
            }
            if (typeof product.sizes_enabled === 'string') {
                product.sizes_enabled = JSON.parse(product.sizes_enabled);
            }
            product.sizes_enabled[sizeKey] = !product.sizes_enabled[sizeKey];
        },

        async toggleProduct(product) {
            product.is_active = !product.is_active;
            const res = await fetch(`/api/admin/products/${product.id}/update`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ is_active: product.is_active })
            });
            if (res.ok) sbNotify(`"${product.name}" ${product.is_active ? 'enabled' : 'disabled'}.`, product.is_active ? 'success' : 'warning');
            else sbNotify('Error updating product.', 'error');
        },

        async addCustomSize(product) {
            if (!product._newSize) product._newSize = { temp: 'hot', label: '', price: 0 };
            if (!product._newSize.label.trim()) { sbNotify('Please enter a size label (e.g. 20oz).', 'warning'); return; }
            const res = await fetch(`/api/admin/products/${product.id}/custom-sizes`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify(product._newSize)
            });
            if (res.ok) {
                sbNotify(`Custom size added!`);
                product._newSize = { temp: 'hot', label: '', price: 0 };
                await this.fetchMenuProducts();
            } else sbNotify('Error adding size.', 'error');
        },

        async saveCustomSize(cs) {
            await fetch(`/api/admin/custom-sizes/${cs.id}/update`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ price: cs.price, is_enabled: cs.is_enabled })
            });
        },

        async toggleCustomSize(cs) {
            cs.is_enabled = !cs.is_enabled;
            await this.saveCustomSize(cs);
        },

        async deleteCustomSize(product, cs) {
            if (!await sbConfirm(`Delete "${cs.label}" size?`, 'This cannot be undone.')) return;
            const res = await fetch(`/api/admin/custom-sizes/${cs.id}`, {
                method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            if (res.ok) {
                product.custom_sizes = product.custom_sizes.filter(s => s.id !== cs.id);
                sbNotify('Size deleted.');
            } else sbNotify('Error deleting size.', 'error');
        },

        async deleteProduct(id) {
            if (!await sbConfirm('Delete this product?', 'This action cannot be undone.')) return;
            const res = await fetch(`/api/admin/products/${id}`, {
                method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            if (res.ok) this.menuProducts = this.menuProducts.filter(p => p.id !== id);
            else sbNotify('Error deleting product.', 'error');
        },

        previewNewPhoto(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.newProduct.file = file;
            this.newProduct.previewUrl = URL.createObjectURL(file);
        },

        async addProduct() {
            if (!this.newProduct.name.trim()) { sbNotify('Please enter a product name.', 'warning'); return; }
            const formData = new FormData();
            formData.append('name', this.newProduct.name);
            formData.append('selling_price', this.newProduct.selling_price);
            const recipeCost = this.newProductRecipeTotal();
            formData.append('material_cost', recipeCost.toFixed(2));
            formData.append('recipe', JSON.stringify(this.newProduct.recipe || []));
            if (this.newProduct.file) formData.append('image', this.newProduct.file);
            const res = await fetch('/api/admin/products', {
                method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: formData
            });
            if (res.ok) {
                const data = await res.json();
                if (this.newProduct.recipe && this.newProduct.recipe.length > 0) {
                    await fetch(`/api/admin/products/${data.product.id}/recipe`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ lines: this.newProduct.recipe })
                    });
                    data.product.material_cost = this.newProductRecipeTotal().toFixed(2);
                }
                this.menuProducts.push({ ...data.product, _previewUrl: null });
                this.showAddModal = false;
                this.resetNewProduct();
                sbNotify(`"${data.product.name}" added to the menu!`);
            } else sbNotify('Error adding product.', 'error');
        },

        async openRecipeModal(product) {
            this.recipeProduct = product;
            this.recipeLines = [];
            this.newRecipeLine = { sku: '', qty: 0 };
            const res = await fetch(`/api/admin/products/${product.id}/recipe`);
            const data = await res.json();
            this.recipeLines = data.map(r => ({
                sku: r.sku, name: r.name, unit: r.unit,
                unit_price: parseFloat(r.unit_price), qty: parseFloat(r.qty)
            }));
            this.showRecipeModal = true;
        },

        addRecipeLine() {
            const mat = this.rawMaterials.find(m => m.sku === this.newRecipeLine.sku);
            if (!mat) { sbNotify('Please select a raw material.', 'warning'); return; }
            if (!this.newRecipeLine.qty || this.newRecipeLine.qty <= 0) { sbNotify('Please enter a valid quantity.', 'warning'); return; }
            this.recipeLines = this.recipeLines.filter(l => l.sku !== mat.sku);
            this.recipeLines.push({
                sku: mat.sku, name: mat.name, unit: mat.unit,
                unit_price: parseFloat(mat.unit_price), qty: parseFloat(this.newRecipeLine.qty)
            });
            this.newRecipeLine = { sku: '', qty: 0 };
        },

        removeRecipeLine(sku) { this.recipeLines = this.recipeLines.filter(l => l.sku !== sku); },

        recipeTotal() { return this.recipeLines.reduce((sum, l) => sum + (l.unit_price * l.qty), 0); },

        async saveRecipe() {
            if (!this.recipeProduct) return;
            const res = await fetch(`/api/admin/products/${this.recipeProduct.id}/recipe`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ lines: this.recipeLines })
            });
            if (res.ok) {
                const data = await res.json();
                const idx = this.menuProducts.findIndex(p => p.id === this.recipeProduct.id);
                if (idx !== -1) this.menuProducts[idx].material_cost = data.material_cost;
                this.showRecipeModal = false;
                sbNotify(`Recipe saved! Material cost updated to ₱${data.material_cost}`);
            } else { sbNotify('Error saving recipe.', 'error'); }
        },

        newProductRecipeTotal() {
            if (!this.newProduct.recipe) return 0;
            return this.newProduct.recipe.reduce((sum, l) => sum + (l.unit_price * l.qty), 0);
        },

        addNewProductRecipeLine() {
            const mat = this.rawMaterials.find(m => m.sku === this.newProduct._newLine?.sku);
            if (!mat) { sbNotify('Please select a raw material.', 'warning'); return; }
            if (!this.newProduct._newLine?.qty || this.newProduct._newLine.qty <= 0) { sbNotify('Please enter a valid quantity.', 'warning'); return; }
            if (!this.newProduct.recipe) this.newProduct.recipe = [];
            this.newProduct.recipe = this.newProduct.recipe.filter(l => l.sku !== mat.sku);
            this.newProduct.recipe.push({
                sku: mat.sku, name: mat.name, unit: mat.unit,
                unit_price: parseFloat(mat.unit_price), qty: parseFloat(this.newProduct._newLine.qty)
            });
            this.newProduct._newLine = { sku: '', qty: 0 };
        },

        removeNewProductRecipeLine(sku) {
            this.newProduct.recipe = (this.newProduct.recipe || []).filter(l => l.sku !== sku);
        },

        resetNewProduct() {
            this.newProduct = { name: '', material_cost: 0, selling_price: 0, file: null, previewUrl: null, recipe: [], _newLine: { sku: '', qty: 0 } };
            const input = document.getElementById('new-product-photo');
            if (input) input.value = '';
        },

        triggerPhotoChange(productId) { document.getElementById('photo-' + productId).click(); },

        async uploadPhoto(event, product) {
            const file = event.target.files[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('image', file);
            const res = await fetch(`/api/admin/products/${product.id}/photo`, {
                method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: formData
            });
            if (res.ok) {
                const data = await res.json();
                product.image_path = data.image_path;
                product._previewUrl = URL.createObjectURL(file);
                sbNotify(`Photo updated for "${product.name}"!`);
            } else sbNotify('Error uploading photo.', 'error');
        },

        async fetchStaff() {
            const res = await fetch('/api/admin/staff');
            this.staffList = await res.json();
        },

        async addStaff() {
            if (!this.newStaff.name.trim() || !this.newStaff.username.trim() || !this.newStaff.password.trim()) {
                sbNotify('Please fill in all fields.', 'warning'); return;
            }
            const res = await fetch('/api/admin/staff', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify(this.newStaff)
            });
            if (res.ok) {
                const data = await res.json();
                this.staffList.push(data.staff);
                this.showAddStaffModal = false;
                this.resetNewStaff();
                sbNotify(`Account created for "${data.staff.name}"!`);
            } else {
                const err = await res.json();
                sbNotify(err.message || 'Error creating account.', 'error');
            }
        },

        resetNewStaff() { this.newStaff = { name: '', username: '', password: '' }; this.showAddStaffPw = false; },

        async fetchRawMaterials() {
            const res = await fetch('/api/admin/raw-materials');
            this.rawMaterials = await res.json();
        },

        async addRawMaterial() {
            if (!this.newRawMat.sku.trim() || !this.newRawMat.name.trim() || !this.newRawMat.unit.trim()) {
                sbNotify('SKU, name, and unit are required.', 'warning'); return;
            }
            const res = await fetch('/api/admin/raw-materials', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify(this.newRawMat)
            });
            if (res.ok) {
                const data = await res.json();
                this.rawMaterials.push(data.raw_material);
                this.showAddRawMatModal = false;
                this.newRawMat = { sku: '', name: '', unit: '', unit_price: 0, supplier: '' };
                sbNotify(`"${data.raw_material.name}" added to raw materials!`);
            } else {
                const err = await res.json();
                sbNotify(err.message || 'Error adding raw material.', 'error');
            }
        },

        async updateRawMaterial(mat) {
            const res = await fetch(`/api/admin/raw-materials/${mat.sku}/update`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ unit_price: mat.unit_price, supplier: mat.supplier })
            });
            if (res.ok) {
                const data = await res.json();
                await this.fetchMenuProducts();
                sbNotify(`${mat.name} updated! ${data.affected_products} product(s) recalculated.`);
            } else { sbNotify('Error updating raw material.', 'error'); }
        },

        async deleteRawMaterial(mat) {
            if (!await sbConfirm(`Delete "${mat.name}"?`, 'This will also remove it from all product recipes.')) return;
            const res = await fetch(`/api/admin/raw-materials/${mat.sku}`, {
                method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            if (res.ok) {
                this.rawMaterials = this.rawMaterials.filter(m => m.sku !== mat.sku);
                await this.fetchMenuProducts();
                sbNotify(`"${mat.name}" deleted and costs recalculated.`);
            } else { sbNotify('Error deleting raw material.', 'error'); }
        },

        async recalculateAllCosts() {
            if (!await sbConfirm('Recalculate all costs?', 'This will update material cost for every product based on current raw material prices.')) return;
            const res = await fetch('/api/admin/recalculate-all-costs', {
                method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            if (res.ok) {
                const data = await res.json();
                await this.fetchMenuProducts();
                sbNotify(data.message);
            } else { sbNotify('Error recalculating costs.', 'error'); }
        },

        async fetchHistory() {
            const res = await fetch(`/api/orders/history?date=${this.historyDate}`);
            const data = await res.json();
            this.historyStats = { success: 0, voided: 0, count: 0, avg: 0 };
            this.historyData = data.reduce((groups, order) => {
                const id = order.transaction_id;
                if (!groups[id]) {
                    groups[id] = {
                        customer: order.customer_name,
                        cashier: order.cashier_name || '—',
                        status: order.status,
                        total: 0, items: [],
                        date: new Date(order.updated_at).toLocaleString()
                    };
                }
                groups[id].items.push(order);
                groups[id].total += (parseFloat(order.price) * parseInt(order.qty));
                return groups;
            }, {});
            Object.values(this.historyData).forEach(group => {
                if (group.status === 'completed') { this.historyStats.success += group.total; this.historyStats.count++; }
                else if (group.status === 'cancelled') { this.historyStats.voided += group.total; }
            });
            this.historyStats.avg = this.historyStats.count > 0 ? (this.historyStats.success / this.historyStats.count) : 0;
        },

        async deleteStaff(id) {
            if (!await sbConfirm('Delete this staff account?', 'This action cannot be undone.')) return;
            const res = await fetch(`/api/admin/staff/${id}`, {
                method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            if (res.ok) this.staffList = this.staffList.filter(s => s.id !== id);
            else sbNotify('Error deleting account.', 'error');
        },

        openResetPassword(staff) {
            this.resetTarget = { id: staff.id, name: staff.name, newPassword: '' };
            this.showResetPw = false;
            this.showResetModal = true;
        },

        async resetPassword() {
            if (!this.resetTarget.newPassword.trim()) { sbNotify('Please enter a new password.', 'warning'); return; }
            const res = await fetch(`/api/admin/staff/${this.resetTarget.id}/reset-password`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ password: this.resetTarget.newPassword })
            });
            if (res.ok) { this.showResetModal = false; sbNotify(`Password updated for "${this.resetTarget.name}"!`); }
            else sbNotify('Error resetting password.', 'error');
        },

        // ── ADMIN USERS ──────────────────────────────────────
        async fetchAdmins() {
            const res = await fetch('/api/admin/admins');
            this.adminList = await res.json();
        },

        async addAdmin() {
            if (!this.newAdmin.name.trim() || !this.newAdmin.username.trim() || !this.newAdmin.password.trim()) {
                sbNotify('Please fill in all fields.', 'warning'); return;
            }
            const res = await fetch('/api/admin/admins', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify(this.newAdmin)
            });
            if (res.ok) {
                const data = await res.json();
                this.adminList.push(data.admin);
                this.showAddAdminModal = false;
                this.resetNewAdmin();
                sbNotify(`Admin account created for "${data.admin.name}"!`);
            } else {
                const err = await res.json();
                sbNotify(err.message || 'Error creating admin.', 'error');
            }
        },

        resetNewAdmin() {
            this.newAdmin = { name: '', username: '', password: '' };
            this.showAddAdminPw = false;
        },

        openResetAdminPassword(adm) {
            this.resetAdminTarget = { id: adm.id, name: adm.name, newPassword: '' };
            this.showResetAdminPw = false;
            this.showResetAdminModal = true;
        },

        async resetAdminPassword() {
            if (!this.resetAdminTarget.newPassword.trim()) { sbNotify('Please enter a new password.', 'warning'); return; }
            const res = await fetch(`/api/admin/admins/${this.resetAdminTarget.id}/reset-password`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ password: this.resetAdminTarget.newPassword })
            });
            if (res.ok) { this.showResetAdminModal = false; sbNotify(`Password updated for "${this.resetAdminTarget.name}"!`); }
            else sbNotify('Error resetting password.', 'error');
        },

        async deleteAdmin(adm) {
            if (adm.is_super == 1) { sbNotify('The super admin cannot be deleted.', 'warning'); return; }
            if (!await sbConfirm(`Delete admin "${adm.name}"?`, 'This action cannot be undone.')) return;
            const res = await fetch(`/api/admin/admins/${adm.id}`, {
                method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            if (res.ok) {
                this.adminList = this.adminList.filter(a => a.id !== adm.id);
                sbNotify(`Admin "${adm.name}" deleted.`);
            } else sbNotify('Error deleting admin.', 'error');
        },

        // ── ACTIVITY LOG ─────────────────────────────────────
        async fetchLogs() {
            const url = this.logFilterAdminId
                ? `/api/admin/logs?admin_id=${this.logFilterAdminId}`
                : '/api/admin/logs';
            const res = await fetch(url);
            this.activityLogs = await res.json();
        },

        async clearLogs() {
            if (!await sbConfirm('Clear all activity logs?', 'This cannot be undone.')) return;
            const res = await fetch('/api/admin/logs', {
                method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            if (res.ok) { this.activityLogs = []; sbNotify('Activity log cleared.'); }
            else sbNotify('Error clearing logs.', 'error');
        },
    }
}
</script>

</body>
</html>
