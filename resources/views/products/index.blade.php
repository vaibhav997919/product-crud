<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | Product Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0a0e1a;
            --bg-card: rgba(255,255,255,0.04);
            --bg-card-hover: rgba(255,255,255,0.07);
            --border: rgba(255,255,255,0.08);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --accent: #6366f1;
            --accent-glow: rgba(99,102,241,0.4);
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gradient-1: linear-gradient(135deg, #6366f1, #8b5cf6, #a78bfa);
            --gradient-2: linear-gradient(135deg, #0ea5e9, #6366f1);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }
        /* Animated background orbs */
        body::before, body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            opacity: .15;
            z-index: 0;
            animation: float 20s ease-in-out infinite;
        }
        body::before {
            width: 600px; height: 600px;
            background: #6366f1;
            top: -200px; right: -200px;
        }
        body::after {
            width: 500px; height: 500px;
            background: #ec4899;
            bottom: -150px; left: -150px;
            animation-delay: -10s;
        }
        @keyframes float {
            0%,100% { transform: translate(0,0) scale(1); }
            33% { transform: translate(30px,-50px) scale(1.05); }
            66% { transform: translate(-20px,40px) scale(.95); }
        }

        .page-wrapper { position: relative; z-index: 1; }

        /* ─── Navbar ─── */
        .top-bar {
            background: rgba(10,14,26,0.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
            position: sticky; top: 0; z-index: 100;
        }
        .brand {
            font-size: 1.3rem; font-weight: 800;
            background: var(--gradient-1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            display: flex; align-items: center; gap: .6rem;
        }
        .brand i {
            -webkit-text-fill-color: initial;
            color: #6366f1;
            font-size: 1.5rem;
        }
        .btn-glow {
            background: var(--gradient-1);
            border: none; color: #fff;
            padding: .55rem 1.4rem;
            border-radius: 10px;
            font-weight: 600; font-size: .85rem;
            transition: all .3s ease;
            box-shadow: 0 4px 20px var(--accent-glow);
            text-decoration: none;
            display: inline-flex; align-items: center; gap: .4rem;
        }
        .btn-glow:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px var(--accent-glow);
            color: #fff;
        }

        /* ─── Alert ─── */
        .alert-glass {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.3);
            color: #6ee7b7;
            border-radius: 12px;
            padding: .85rem 1.2rem;
            backdrop-filter: blur(10px);
            animation: slideDown .4s ease;
        }
        @keyframes slideDown {
            from { opacity:0; transform:translateY(-12px); }
            to { opacity:1; transform:translateY(0); }
        }

        /* ─── Glass Card ─── */
        .glass-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            backdrop-filter: blur(12px);
            overflow: hidden;
            animation: fadeUp .5s ease;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(20px); }
            to { opacity:1; transform:translateY(0); }
        }
        .card-top {
            padding: 1.3rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
        }
        .card-top h5 { font-weight: 700; font-size: 1.1rem; margin: 0; }
        .card-top .count {
            background: rgba(99,102,241,0.15);
            color: #a78bfa;
            padding: .3rem .8rem;
            border-radius: 20px;
            font-size: .78rem; font-weight: 600;
        }

        /* ─── Search ─── */
        .search-wrap {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }
        .search-box {
            display: flex; gap: .5rem;
        }
        .search-box input {
            flex: 1;
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: .65rem 1rem .65rem 2.5rem;
            color: var(--text-primary);
            font-size: .9rem;
            transition: all .3s ease;
        }
        .search-box input::placeholder { color: var(--text-secondary); }
        .search-box input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
            background: rgba(255,255,255,0.07);
        }
        .search-icon {
            position: absolute;
            left: 1rem; top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: .9rem;
        }
        .search-input-wrap { position: relative; flex: 1; }
        .btn-search {
            background: rgba(99,102,241,0.15);
            border: 1px solid rgba(99,102,241,0.3);
            color: #a78bfa;
            border-radius: 10px;
            padding: .65rem 1.2rem;
            font-weight: 600; font-size: .85rem;
            cursor: pointer;
            transition: all .3s ease;
        }
        .btn-search:hover {
            background: rgba(99,102,241,0.25);
        }
        .btn-clear {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            border-radius: 10px;
            padding: .65rem 1rem;
            font-size: .85rem;
            cursor: pointer;
            transition: all .3s ease;
            text-decoration: none;
        }
        .btn-clear:hover { background: rgba(255,255,255,0.1); color: var(--text-primary); }

        /* ─── Table ─── */
        .table-wrap { padding: 0; }
        .product-table {
            width: 100%;
            border-collapse: collapse;
        }
        .product-table thead th {
            padding: .85rem 1.5rem;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-secondary);
            font-weight: 600;
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,0.02);
        }
        .product-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: all .3s ease;
        }
        .product-table tbody tr:last-child { border-bottom: none; }
        .product-table tbody tr:hover {
            background: var(--bg-card-hover);
        }
        .product-table td {
            padding: 1rem 1.5rem;
            font-size: .9rem;
            vertical-align: middle;
        }
        .product-id {
            color: var(--text-secondary);
            font-size: .8rem;
            font-weight: 500;
        }
        .product-name {
            font-weight: 600;
            color: var(--text-primary);
        }
        .product-desc {
            color: var(--text-secondary);
            font-size: .82rem;
            max-width: 220px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .badge-price {
            background: rgba(16,185,129,0.12);
            color: #6ee7b7;
            padding: .35rem .75rem;
            border-radius: 8px;
            font-size: .82rem;
            font-weight: 600;
            display: inline-block;
        }
        .badge-qty {
            background: rgba(14,165,233,0.12);
            color: #7dd3fc;
            padding: .35rem .75rem;
            border-radius: 8px;
            font-size: .82rem;
            font-weight: 600;
            display: inline-block;
        }

        /* ─── Action Buttons ─── */
        .actions { display: flex; gap: .4rem; justify-content: center; }
        .btn-action {
            padding: .4rem .7rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: transparent;
            color: var(--text-secondary);
            font-size: .82rem;
            cursor: pointer;
            transition: all .25s ease;
            display: inline-flex; align-items: center; gap: .3rem;
            text-decoration: none;
        }
        .btn-action.edit:hover {
            background: rgba(245,158,11,0.12);
            border-color: rgba(245,158,11,0.4);
            color: #fbbf24;
        }
        .btn-action.delete:hover {
            background: rgba(239,68,68,0.12);
            border-color: rgba(239,68,68,0.4);
            color: #f87171;
        }

        /* ─── Empty State ─── */
        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            color: var(--text-secondary);
        }
        .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: .3; }
        .empty-state a { color: #a78bfa; }

        /* ─── Pagination ─── */
        .pagination-wrap {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border);
            display: flex; justify-content: flex-end;
        }
        .pagination { margin: 0; gap: .25rem; }
        .page-link {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid var(--border) !important;
            color: var(--text-secondary) !important;
            border-radius: 8px !important;
            padding: .4rem .75rem !important;
            font-size: .82rem;
            transition: all .25s ease;
        }
        .page-link:hover {
            background: rgba(99,102,241,0.15) !important;
            color: #a78bfa !important;
        }
        .page-item.active .page-link {
            background: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #fff !important;
        }
        .page-item.disabled .page-link { opacity: .4; }

        /* ─── Responsive ─── */
        @media(max-width:768px) {
            .product-table thead { display: none; }
            .product-table, .product-table tbody, .product-table tr, .product-table td {
                display: block; width: 100%;
            }
            .product-table tr {
                padding: 1rem 1.5rem;
                position: relative;
            }
            .product-table td {
                padding: .3rem 1.5rem;
                text-align: left;
            }
            .product-table td:first-child { padding-top: .8rem; }
            .product-table td:last-child { padding-bottom: .8rem; }
            .actions { justify-content: flex-start; }
            .card-top { flex-direction: column; gap: .5rem; align-items: flex-start; }
        }
    </style>
</head>
<body>
<div class="page-wrapper">

    <!-- Navbar -->
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="brand" href="{{ route('products.index') }}">
                <i class="bi bi-box-seam"></i> ProductVault
            </a>
            <a href="{{ route('products.create') }}" class="btn-glow">
                <i class="bi bi-plus-lg"></i> New Product
            </a>
        </div>
    </div>

    <div class="container py-4">

        {{-- Success Alert --}}
        @if(session('success'))
            <div class="alert-glass d-flex align-items-center mb-4">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <span>{{ session('success') }}</span>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" style="font-size:.6rem;"></button>
            </div>
        @endif

        <div class="glass-card">
            <!-- Header -->
            <div class="card-top">
                <h5><i class="bi bi-grid-3x3-gap me-2" style="color:#6366f1;"></i>All Products</h5>
                <span class="count">{{ $products->total() }} item{{ $products->total() !== 1 ? 's' : '' }}</span>
            </div>

            <!-- Search -->
            <div class="search-wrap">
                <form action="{{ route('products.index') }}" method="GET" class="search-box">
                    <div class="search-input-wrap">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" name="search" placeholder="Search products by name..." value="{{ $search ?? '' }}">
                    </div>
                    <button type="submit" class="btn-search">Search</button>
                    @if($search)
                        <a href="{{ route('products.index') }}" class="btn-clear">Clear</a>
                    @endif
                </form>
            </div>

            @if($products->count() > 0)
            <!-- Table -->
            <div class="table-wrap">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td><span class="product-id">{{ $product->id }}</span></td>
                            <td><span class="product-name">{{ $product->name }}</span></td>
                            <td><span class="product-desc">{{ $product->description ?? '—' }}</span></td>
                            <td><span class="badge-price">₹{{ number_format($product->price, 2) }}</span></td>
                            <td><span class="badge-qty">{{ $product->quantity }} units</span></td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn-action edit">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                          onsubmit="return confirm('Delete \'{{ addslashes($product->name) }}\'? This cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete">
                                            <i class="bi bi-trash3"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($products->hasPages())
            <div class="pagination-wrap">
                {{ $products->appends(['search' => $search])->links('pagination::bootstrap-5') }}
            </div>
            @endif

            @else
            <div class="empty-state">
                <i class="bi bi-inbox d-block"></i>
                @if($search)
                    <p>No results for <strong>"{{ $search }}"</strong></p>
                @else
                    <p>No products yet. <a href="{{ route('products.create') }}">Add your first one!</a></p>
                @endif
            </div>
            @endif

        </div><!-- /.glass-card -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
