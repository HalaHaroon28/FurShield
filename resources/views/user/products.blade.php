<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products - Pet Care</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        :root {
            --dark-blue: #0A192F;
            --mid-blue: #112240;
            --accent-blue: #1E3A8A;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --black: #000000;
            --transition: all 0.3s ease-in-out;
            --radius: 10px;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--white);
            color: var(--black);
            margin: 0;
            padding-top: 80px;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 2.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--accent-blue);
            border-radius: 2px;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--accent-blue);
            margin-bottom: 0.5rem;
        }
        
        .products-hero {
            position: relative;
            background: url("{{ asset('images/banner.jpg') }}") center/cover no-repeat;
            min-height: 60vh;
            color: var(--white);
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: -80px;
        }
        .hero-overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(10, 25, 47, 0.65);
            z-index: 1;
        }
        .products-hero .container {
            position: relative;
            z-index: 2;
        }
        .products-hero h1 {
            font-size: 4rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 20px;
        }
        .products-hero p {
            font-size: 1.3rem;
            color: var(--light-gray);
            max-width: 800px;
            margin: 0 auto 40px;
        }
        .products-hero .btn {
            background: var(--accent-blue);
            color: var(--white);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius);
            transition: var(--transition);
        }
        .products-hero .btn:hover {
            background: var(--white);
            color: var(--dark-blue);
            transform: translateY(-3px);
        }
        
        .products-page {
            padding: 80px 0;
            background: var(--white);
        }
        
        .product-card {
            border: 1px solid #e0e0e0;
            background-color: white;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            border-radius: var(--radius);
            transition: var(--transition);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }
        .product-card .card-img-top {
            height: 220px;
            object-fit: cover;
            transition: var(--transition);
        }
        .product-card:hover .card-img-top {
            transform: scale(1.05);
        }
        .product-card .card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .product-card .card-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 1.3rem;
            color: var(--dark-blue);
            margin-bottom: 10px;
        }
        .product-card .card-text {
            color: var(--accent-blue);
            font-weight: 600;
            font-size: 1.5rem;
            margin-top: auto;
            margin-bottom: 15px;
        }
        .btn-view-more {
            background-color: var(--accent-blue);
            color: var(--white);
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            border-radius: var(--radius);
            transition: var(--transition);
            align-self: flex-start;
        }
        .btn-view-more:hover {
            background-color: var(--dark-blue);
            transform: translateY(-3px);
        }
        
        .search-filter-section {
            background-color: var(--light-gray);
            padding: 30px;
            border-radius: var(--radius);
            margin-bottom: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }
        .form-control {
            border-radius: var(--radius);
            border: 1px solid #d1d5db;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.25rem rgba(30, 58, 138, 0.25);
        }
        .btn-primary {
            background-color: var(--accent-blue);
            border: none;
            border-radius: var(--radius);
            padding: 12px 20px;
        }
        .btn-primary:hover {
            background-color: var(--dark-blue);
        }
        .filter-list .btn {
            background-color: var(--white);
            color: var(--dark-blue);
            border: 1px solid #d1d5db;
            border-radius: var(--radius);
            margin-right: 10px;
            margin-bottom: 10px;
            transition: var(--transition);
        }
        .filter-list .btn:hover,
        .filter-list .btn.active {
            background-color: var(--accent-blue);
            color: var(--white);
            border-color: var(--accent-blue);
        }
        
        .cta {
            background: linear-gradient(rgba(17,34,64,0.95), rgba(10,25,47,0.95)),
                url("{{ asset('images/hero.jpg') }}") center/cover no-repeat;
            text-align: center;
            padding: 100px 20px;
            color: var(--white);
        }
        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        .cta p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            max-width: 700px;
            margin-inline: auto;
        }
        .cta button {
            background: var(--accent-blue);
            border: none;
            padding: 15px 40px;
            color: var(--white);
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius);
            transition: var(--transition);
        }
        .cta button:hover {
            background: var(--white);
            color: var(--dark-blue);
            transform: translateY(-3px);
        }
        
        @media (max-width: 991.98px) {
            .products-hero h1 { font-size: 3rem; }
            .products-hero p { font-size: 1.1rem; }
            .section-title { font-size: 2rem; }
            body { padding-top: 70px; }
            .products-hero { margin-top: -70px; }
        }
        @media (max-width: 767.98px) {
            .products-hero h1 { font-size: 2.2rem; }
            .products-hero p { font-size: 1rem; }
            body { padding-top: 60px; }
            .products-hero { margin-top: -60px; }
        }
    </style>
</head>
<body>
    @include('user.navbar')
    
    <section class="products-hero">
        <div class="hero-overlay"></div>
        <div class="container text-center">
            <h1>Our Products</h1>
            <p>Discover the finest products for your furry friends. Quality, safety, and happiness guaranteed!</p>
            <a href="#products" class="btn">Shop Now</a>
        </div>
    </section>
    
    <section id="products" class="products-page">
        <div class="container">
            <h6 class="section-subtitle text-center">Premium Selection</h6>
            <h2 class="section-title">Shop For Your Pet</h2>
            
            <div class="search-filter-section">
                <div class="row g-3 justify-content-center">
                    <div class="col-lg-8">
                        <form action="{{ route('user.products') }}" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control me-2"
                                placeholder="Search for products..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <h5 class="mb-3">Filter by Category:</h5>
                    <div class="filter-list">
                        <a href="{{ route('user.products', ['search' => request('search')]) }}"
                            class="btn {{ request('category') ? '' : 'active' }}">All</a>
                        @foreach($categories as $category)
                            <a href="{{ route('user.products', ['category' => $category->category_name, 'search' => request('search')]) }}"
                                class="btn {{ request('category') == $category->category_name ? 'active' : '' }}">
                                {{ $category->category_name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                @if($products->isEmpty())
                    <div class="col-12 text-center">
                        <p class="lead text-muted">No products found. Please try a different search or filter.</p>
                    </div>
                @else
                    @foreach($products as $product)
                        <div class="col-md-6 col-lg-4 col-xl-3">
                            <div class="product-card">
                                <img src="{{ asset('uploads/' . $product->image) }}" class="card-img-top"
                                    alt="{{ $product->name }}">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $product->name }}</h5>
                                    <p class="card-text">Rs.{{ number_format($product->price, 2) }}</p>
                                    <a href="{{ route('user.product.show', $product->id) }}"
                                        class="btn btn-view-more">View More</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
    
    <section class="cta">
        <div class="container">
            <h2>Can't Find What You're Looking For?</h2>
            <p>Our team is here to help you find the perfect products for your beloved pets. Contact us for personalized recommendations.</p>
            <button>Contact Our Experts</button>
        </div>
    </section>
    
    @include('user.footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>