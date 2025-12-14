<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Pet Care</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Poppins:wght@400;500;600&display=swap"
        rel="stylesheet">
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

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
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

        .product-page-section {
            padding: 80px 0;
            background: var(--white);
        }

        .product-image-container {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .product-image-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .product-image-container img {
            width: 100%;
            height: auto;
            display: block;
        }

        .product-info-section {
            padding-left: 50px;
        }

        .product-info-section .product-category {
            font-weight: 500;
            color: var(--accent-blue);
            margin-bottom: 10px;
        }

        .product-info-section .product-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 20px;
        }

        .product-info-section .product-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--accent-blue);
            margin-bottom: 20px;
        }

        .product-info-section p {
            color: #555;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            border: 1px solid #d1d5db;
            border-radius: var(--radius);
            width: 150px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .quantity-selector button {
            background: var(--light-gray);
            border: none;
            padding: 10px 15px;
            color: var(--dark-blue);
            font-weight: 600;
            transition: var(--transition);
        }

        .quantity-selector button:hover {
            background: var(--accent-blue);
            color: var(--white);
        }

        .quantity-selector input {
            border: none;
            text-align: center;
            width: 50px;
            font-weight: 600;
        }

        .action-buttons .btn {
            padding: 12px 25px;
            border-radius: var(--radius);
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-add-to-cart {
            background-color: var(--accent-blue);
            color: var(--white);
            border: none;
        }

        .btn-add-to-cart:hover {
            background-color: var(--dark-blue);
            transform: translateY(-3px);
        }

        .btn-add-to-wishlist {
            background-color: transparent;
            color: var(--accent-blue);
            border: 2px solid var(--accent-blue);
        }

        .btn-add-to-wishlist:hover {
            background-color: var(--accent-blue);
            color: var(--white);
            transform: translateY(-3px);
        }

        .tabs-section {
            padding: 80px 0;
            background: var(--white);
        }

        .tabs-section .nav-tabs {
            border-bottom: 2px solid #e0e0e0;
        }

        .tabs-section .nav-link {
            color: var(--dark-blue);
            font-weight: 600;
            border: none;
            border-bottom: 3px solid transparent;
            border-radius: 0;
            padding: 10px 20px;
            transition: var(--transition);
        }

        .tabs-section .nav-link.active {
            color: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        .tabs-section .nav-link:hover {
            color: var(--accent-blue);
        }

        .tabs-section .tab-content {
            padding: 30px 0;
            color: #555;
            line-height: 1.7;
        }

        .related-products {
            padding: 80px 0;
            background: var(--light-gray);
        }

        .related-products .product-card {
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

        .related-products .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .related-products .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .related-products .card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .related-products .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 10px;
        }

        .related-products .card-text {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--accent-blue);
            margin-bottom: 15px;
        }

        .related-products .btn-view-more {
            background-color: var(--accent-blue);
            color: var(--white);
            border: none;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: var(--radius);
            transition: var(--transition);
            align-self: flex-start;
        }

        .related-products .btn-view-more:hover {
            background-color: var(--dark-blue);
            transform: translateY(-3px);
        }

        #side-cart {
            position: fixed;
            top: 0;
            right: 0;
            width: 350px;
            height: 100%;
            background-color: var(--white);
            box-shadow: -2px 0 15px rgba(0, 0, 0, 0.2);
            transform: translateX(100%);
            transition: transform 0.4s ease-in-out;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            padding: 20px;
            border-left: 1px solid #e0e0e0;
        }

        #side-cart.show {
            transform: translateX(0);
        }

        #side-cart .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        #side-cart .cart-header h4 {
            margin-bottom: 0;
            color: var(--dark-blue);
            font-weight: 700;
        }

        #side-cart .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--dark-blue);
            opacity: 0.7;
            transition: var(--transition);
        }

        #side-cart .close-btn:hover {
            opacity: 1;
            color: var(--accent-blue);
        }

        #side-cart .cart-items {
            flex-grow: 1;
            overflow-y: auto;
        }

        #side-cart .cart-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 15px;
        }

        #side-cart .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: var(--radius);
            margin-right: 15px;
        }

        #side-cart .item-details {
            flex-grow: 1;
        }

        #side-cart .item-details h6 {
            font-size: 1rem;
            margin-bottom: 5px;
            color: var(--dark-blue);
            font-weight: 600;
        }

        #side-cart .item-details .item-price {
            font-weight: 600;
            color: var(--accent-blue);
        }

        #side-cart .item-actions {
            display: flex;
            align-items: center;
        }

        #side-cart .item-actions .quantity-controls {
            display: flex;
            align-items: center;
        }

        #side-cart .item-actions .quantity-controls button {
            background: var(--light-gray);
            border: none;
            width: 25px;
            height: 25px;
            font-size: 1rem;
            padding: 0;
            color: var(--dark-blue);
            border-radius: 4px;
            transition: var(--transition);
        }

        #side-cart .item-actions .quantity-controls button:hover {
            background: var(--accent-blue);
            color: var(--white);
        }

        #side-cart .item-actions .quantity-controls input {
            width: 30px;
            text-align: center;
            border: 1px solid #d1d5db;
            height: 25px;
            border-radius: 4px;
            margin: 0 5px;
        }

        #side-cart .item-actions .delete-btn {
            background: none;
            border: none;
            margin-left: 10px;
            color: #ff4d4d;
            font-size: 1.2rem;
            transition: var(--transition);
        }

        #side-cart .item-actions .delete-btn:hover {
            transform: scale(1.2);
        }

        #side-cart .cart-footer {
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
        }

        #side-cart .cart-footer .total-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 15px;
        }

        #side-cart .cart-footer .btn {
            border-radius: var(--radius);
            font-weight: 600;
            padding: 10px 20px;
            transition: var(--transition);
        }

        #side-cart .cart-footer .btn-primary {
            background-color: var(--accent-blue);
            border: none;
        }

        #side-cart .cart-footer .btn-primary:hover {
            background-color: var(--dark-blue);
            transform: translateY(-3px);
        }

        #side-cart .cart-footer .btn-secondary {
            background-color: var(--light-gray);
            color: var(--dark-blue);
            border: none;
        }

        #side-cart .cart-footer .btn-secondary:hover {
            background-color: #e0e0e0;
            transform: translateY(-3px);
        }

        .empty-cart-message {
            text-align: center;
            color: #888;
            padding: 20px 0;
        }

        @media (max-width: 991.98px) {
            .product-info-section {
                padding-left: 0;
                margin-top: 30px;
            }

            .section-title {
                font-size: 2rem;
            }

            body {
                padding-top: 70px;
            }
        }

        @media (max-width: 767.98px) {
            .section-title {
                font-size: 1.8rem;
            }

            body {
                padding-top: 60px;
            }
        }
    </style>
</head>

<body>
    @include('user.navbar')

    <section class="product-page-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="product-image-container">
                        <img src="{{ asset('uploads/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                </div>
                <div class="col-lg-6 product-info-section">
                    <p class="product-category">{{ $product->category }}</p>
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <p class="product-price">Rs.{{ number_format($product->price, 2) }}</p>
                    <p>{{ $product->description }}</p>
                    <div class="d-flex align-items-center mb-4">
                        <p class="mb-0 me-3">Quantity:</p>
                        <div class="quantity-selector">
                            <button class="btn btn-sm" id="decrement-btn">-</button>
                            <input type="text" value="1" id="quantity-input" class="form-control form-control-sm"
                                readonly>
                            <button class="btn btn-sm" id="increment-btn">+</button>
                        </div>
                    </div>
                    <div class="action-buttons d-flex gap-3">
                        <button class="btn btn-add-to-cart" id="add-to-cart-btn" data-product-id="{{ $product->id }}">
                            <span class="d-none spinner-border spinner-border-sm me-2" role="status"
                                aria-hidden="true"></span>
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tabs-section">
        <div class="container">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                        data-bs-target="#description" type="button" role="tab" aria-controls="description"
                        aria-selected="true">Description</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specs" type="button"
                        role="tab" aria-controls="specs" aria-selected="false">Specifications</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="care-tab" data-bs-toggle="tab" data-bs-target="#care" type="button"
                        role="tab" aria-controls="care" aria-selected="false">Care Instructions</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="description" role="tabpanel"
                    aria-labelledby="description-tab">
                    <p>{{ $product->description }}</p>
                </div>
                <div class="tab-pane fade" id="specs" role="tabpanel" aria-labelledby="specs-tab">
                    <ul>
                        <li><strong>Material:</strong> High-quality engineered wood, Premium fabric</li>
                        <li><strong>Dimensions:</strong> 180cm (H) x 90cm (W) x 50cm (D)</li>
                        <li><strong>Weight:</strong> 50kg</li>
                        <li><strong>Assembly:</strong> Required, with included tools and instructions</li>
                    </ul>
                </div>
                <div class="tab-pane fade" id="care" role="tabpanel" aria-labelledby="care-tab">
                    <p>For best care, wipe with a soft, dry cloth. Avoid using harsh chemicals or abrasive cleaners.
                        Keep away from direct sunlight to prevent fading.</p>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProducts->count() > 0)
        <section class="related-products">
            <div class="container">
                <h6 class="section-subtitle text-center">You May Also Like</h6>
                <h2 class="section-title text-center">Related Products</h2>
                <div class="row g-4">
                    @foreach($relatedProducts as $relatedProduct)
                        <div class="col-md-6 col-lg-3">
                            <div class="product-card">
                                <img src="{{ asset('uploads/' . $relatedProduct->image) }}" class="card-img-top"
                                    alt="{{ $relatedProduct->name }}">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $relatedProduct->name }}</h5>
                                    <p class="card-text">Rs.{{ number_format($relatedProduct->price, 2) }}</p>
                                    <a href="{{ route('user.product.show', $relatedProduct->id) }}"
                                        class="btn btn-view-more">View Details</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('user.footer')

    <div id="side-cart">
        <div class="cart-header">
            <h4>Your Cart</h4>
            <button id="close-cart-btn" class="close-btn">&times;</button>
        </div>
        <div class="cart-items" id="cart-items-container">
        </div>
        <div class="cart-footer">
            <div class="total-price">
                Total: <span id="cart-total-price">Rs.0.00</span>
            </div>
            <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mb-2">Checkout</a>
            <button id="continue-shopping-btn" class="btn btn-secondary w-100">Continue Shopping</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        const sideCart = $('#side-cart');
        const closeCartBtn = $('#close-cart-btn');
        const addToCartBtn = $('#add-to-cart-btn');
        const quantityInput = $('#quantity-input');
        const incrementBtn = $('#increment-btn');
        const decrementBtn = $('#decrement-btn');
        const cartItemsContainer = $('#cart-items-container');
        const cartTotalPrice = $('#cart-total-price');
        const continueShoppingBtn = $('#continue-shopping-btn');

        let cart = {};

        function saveCart() {
            sessionStorage.setItem('petcare_cart', JSON.stringify(cart));
        }

        function loadCart() {
            const storedCart = sessionStorage.getItem('petcare_cart');
            if (storedCart) {
                cart = JSON.parse(storedCart);
            }
            renderCart();
        }

        function renderCart() {
            let itemsHtml = '';
            let total = 0;
            if (Object.keys(cart).length === 0) {
                itemsHtml = `<p class="empty-cart-message">Your cart is empty.</p>`;
            } else {
                for (const id in cart) {
                    const item = cart[id];
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    itemsHtml += `
                        <div class="cart-item" data-id="${item.id}">
                            <img src="${item.image}" alt="${item.name}">
                            <div class="item-details">
                                <h6>${item.name}</h6>
                                <span class="item-price">Rs.${(itemTotal).toLocaleString('en-IN')}</span>
                            </div>
                            <div class="item-actions">
                                <div class="quantity-controls">
                                    <button class="btn btn-sm decrease-qty-btn" data-id="${item.id}">-</button>
                                    <input type="text" value="${item.quantity}" readonly>
                                    <button class="btn btn-sm increase-qty-btn" data-id="${item.id}">+</button>
                                </div>
                                <button class="btn delete-item-btn" data-id="${item.id}">&times;</button>
                            </div>
                        </div>
                    `;
                }
            }
            cartItemsContainer.html(itemsHtml);
            cartTotalPrice.text(`Rs.${(total).toLocaleString('en-IN')}`);
        }

        addToCartBtn.on('click', function () {
            const productId = $(this).data('product-id');
            const quantity = parseInt(quantityInput.val());

            const productName = $('.product-title').text();
            const productPrice = parseFloat($('.product-price').text().replace('Rs.', '').replace(',', ''));
            const productImage = $('.product-image-container img').attr('src');

            if (cart[productId]) {
                cart[productId].quantity += quantity;
            } else {
                cart[productId] = {
                    id: productId,
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    quantity: quantity
                };
            }

            saveCart();
            renderCart();
            sideCart.addClass('show');

            quantityInput.val(1);
        });

        closeCartBtn.on('click', function () {
            sideCart.removeClass('show');
        });

        continueShoppingBtn.on('click', function () {
            sideCart.removeClass('show');
        });

        incrementBtn.on('click', function () {
            let currentVal = parseInt(quantityInput.val());
            quantityInput.val(currentVal + 1);
        });

        decrementBtn.on('click', function () {
            let currentVal = parseInt(quantityInput.val());
            if (currentVal > 1) {
                quantityInput.val(currentVal - 1);
            }
        });

        $(document).on('click', '.increase-qty-btn, .decrease-qty-btn', function () {
            const productId = $(this).data('id');
            let item = cart[productId];

            if ($(this).hasClass('increase-qty-btn')) {
                item.quantity++;
            } else {
                if (item.quantity > 1) {
                    item.quantity--;
                }
            }

            saveCart();
            renderCart();
        });

        $(document).on('click', '.delete-item-btn', function () {
            const productId = $(this).data('id');
            delete cart[productId];
            saveCart();
            renderCart();
        });

        $(document).ready(function () {
            loadCart();
        });

        document.addEventListener('DOMContentLoaded', () => {
            const authButtons = document.getElementById('auth-buttons');
            const userInfo = document.getElementById('user-info');
            const userNameSpan = document.getElementById('user-name');
            const logoutLink = document.getElementById('logout-link');

            function updateUI() {
                const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
                const userName = localStorage.getItem('userName') || 'User';
                if (isLoggedIn) {
                    authButtons.classList.add('d-none');
                    userInfo.classList.remove('d-none');
                    userNameSpan.textContent = userName;
                } else {
                    authButtons.classList.remove('d-none');
                    userInfo.classList.add('d-none');
                }
            }

            if (logoutLink) {
                logoutLink.addEventListener('click', (e) => {
                    e.preventDefault();
                    localStorage.removeItem('isLoggedIn');
                    localStorage.removeItem('userName');
                    updateUI();
                });
            }

            updateUI();
        });
    </script>
</body>

</html>