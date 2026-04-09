<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Product Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0a0e1a;
            --bg-card: rgba(255,255,255,0.04);
            --border: rgba(255,255,255,0.08);
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --accent: #6366f1;
            --accent-glow: rgba(99,102,241,0.4);
            --warning: #f59e0b;
            --gradient-1: linear-gradient(135deg, #6366f1, #8b5cf6, #a78bfa);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
        }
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
            background: #f59e0b;
            top: -200px; right: -100px;
        }
        body::after {
            width: 500px; height: 500px;
            background: #8b5cf6;
            bottom: -150px; left: -150px;
            animation-delay: -10s;
        }
        @keyframes float {
            0%,100% { transform: translate(0,0) scale(1); }
            33% { transform: translate(30px,-50px) scale(1.05); }
            66% { transform: translate(-20px,40px) scale(.95); }
        }
        .page-wrapper { position: relative; z-index: 1; }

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
        .brand i { -webkit-text-fill-color: initial; color: #6366f1; font-size: 1.5rem; }
        .btn-back {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            padding: .55rem 1.2rem;
            border-radius: 10px;
            font-weight: 600; font-size: .85rem;
            text-decoration: none;
            display: inline-flex; align-items: center; gap: .4rem;
            transition: all .3s ease;
        }
        .btn-back:hover { background: rgba(255,255,255,0.1); color: var(--text-primary); }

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
            background: rgba(245,158,11,0.06);
            display: flex; justify-content: space-between; align-items: center;
        }
        .card-top h5 { font-weight: 700; font-size: 1.1rem; margin: 0; }
        .product-badge {
            background: rgba(245,158,11,0.15);
            color: #fbbf24;
            padding: .25rem .7rem;
            border-radius: 8px;
            font-size: .78rem; font-weight: 600;
        }
        .card-body-inner { padding: 1.8rem 1.5rem; }

        .form-label {
            font-weight: 500;
            font-size: .85rem;
            color: var(--text-secondary);
            margin-bottom: .4rem;
        }
        .form-label .required { color: #f87171; }
        .form-control, .form-control:focus {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text-primary);
            border-radius: 10px;
            padding: .7rem 1rem;
            font-size: .9rem;
            font-family: 'Inter', sans-serif;
        }
        .form-control::placeholder { color: #64748b; }
        .form-control:focus {
            border-color: var(--warning);
            box-shadow: 0 0 0 3px rgba(245,158,11,0.2);
            background: rgba(255,255,255,0.07);
            outline: none;
        }
        .form-control.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,0.2);
        }
        .invalid-feedback { color: #f87171; font-size: .8rem; margin-top: .35rem; }
        textarea.form-control { resize: vertical; min-height: 90px; }

        .input-group-text {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            border-radius: 10px 0 0 10px;
            font-size: .9rem;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0; }

        .divider {
            border: none;
            border-top: 1px solid var(--border);
            margin: 1.5rem 0;
        }
        .btn-submit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border: none; color: #fff;
            padding: .7rem 1.8rem;
            border-radius: 10px;
            font-weight: 600; font-size: .9rem;
            cursor: pointer;
            transition: all .3s ease;
            box-shadow: 0 4px 20px rgba(245,158,11,0.3);
            display: inline-flex; align-items: center; gap: .4rem;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(245,158,11,0.4);
        }
        .btn-cancel {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: var(--text-secondary);
            padding: .7rem 1.5rem;
            border-radius: 10px;
            font-weight: 500; font-size: .9rem;
            text-decoration: none;
            transition: all .3s ease;
        }
        .btn-cancel:hover { background: rgba(255,255,255,0.1); color: var(--text-primary); }
    </style>
</head>
<body>
<div class="page-wrapper">

    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="brand" href="{{ route('products.index') }}">
                <i class="bi bi-box-seam"></i> ProductVault
            </a>
            <a href="{{ route('products.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="glass-card">
                    <div class="card-top">
                        <h5><i class="bi bi-pencil-square me-2" style="color:#f59e0b;"></i>Edit Product</h5>
                        <span class="product-badge">#{{ $product->id }}</span>
                    </div>
                    <div class="card-body-inner">
                        <form action="{{ route('products.update', $product->id) }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">Product Name <span class="required">*</span></label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $product->name) }}" placeholder="e.g. Wireless Keyboard" autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description <span style="color:#64748b;font-size:.75rem;">(optional)</span></label>
                                <textarea name="description" id="description"
                                          class="form-control @error('description') is-invalid @enderror"
                                          rows="3" placeholder="Brief product description...">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Price (₹) <span class="required">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">₹</span>
                                        <input type="number" name="price" id="price"
                                               class="form-control @error('price') is-invalid @enderror"
                                               value="{{ old('price', $product->price) }}" placeholder="0.00" step="0.01" min="0">
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity <span class="required">*</span></label>
                                    <input type="number" name="quantity" id="quantity"
                                           class="form-control @error('quantity') is-invalid @enderror"
                                           value="{{ old('quantity', $product->quantity) }}" placeholder="0" min="0">
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr class="divider">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn-submit">
                                    <i class="bi bi-arrow-repeat"></i> Update Product
                                </button>
                                <a href="{{ route('products.index') }}" class="btn-cancel">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
