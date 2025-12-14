<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout - Pet Care</title>
    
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
            background: var(--light-gray);
            color: var(--black);
            margin: 0;
            padding-top: 80px;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .checkout-container {
            padding: 50px 0;
        }
        
        .checkout-card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 30px;
        }
        
        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 4px;
            background-color: var(--accent-blue);
            border-radius: 2px;
        }
        
        .form-control, .btn, .list-group-item {
            border-radius: var(--radius);
        }

        .form-control {
            border-color: #e0e0e0;
            padding: 12px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(30, 58, 138, 0.25);
            border-color: var(--accent-blue);
        }

        .btn-primary {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
            font-weight: 600;
            padding: 12px 25px;
            transition: var(--transition);
        }

        .btn-primary:hover {
            background-color: var(--dark-blue);
            border-color: var(--dark-blue);
        }
        
        .cart-summary {
            border-left: 1px solid #e0e0e0;
            padding-left: 30px;
        }

        .cart-summary .list-group-item {
            display: flex;
            align-items: center;
            border: none;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .cart-summary .list-group-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: var(--radius);
            margin-right: 15px;
        }

        .cart-summary .item-details {
            flex-grow: 1;
        }

        .cart-summary .item-actions {
            display: flex;
            align-items: center;
        }

        .cart-summary .item-actions button {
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

        .cart-summary .item-actions button:hover {
            background: var(--accent-blue);
            color: var(--white);
        }
        
        .cart-summary .item-actions input {
            width: 30px;
            text-align: center;
            border: 1px solid #d1d5db;
            height: 25px;
            border-radius: 4px;
        }

        .cart-summary .item-actions .delete-btn {
            background: none;
            border: none;
            margin-left: 10px;
            color: #ff4d4d;
            font-size: 1.2rem;
        }
        
        .cart-summary .total-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-top: 20px;
        }
        
        @media (max-width: 991.98px) {
            .cart-summary {
                border-left: none;
                padding-left: 0;
                margin-top: 30px;
            }
        }

        .custom-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 1050;
            text-align: center;
            display: none;
        }
        .custom-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1040;
            display: none;
        }
    </style>
</head>
<body>
    @include('user.navbar')

    <section class="checkout-container">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="checkout-card">
                        <h2 class="section-title">Shipping Information</h2>
                        <form id="checkout-form">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ Auth::user()->name ?? '' }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ Auth::user()->email ?? '' }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <input type="text" class="form-control" id="address" name="address" required>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" class="form-control" id="city" name="city" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="zip" class="form-label">Zip Code</label>
                                    <input type="text" class="form-control" id="zip" name="zip_code" required>
                                </div>
                            </div>
                            
                            <h2 class="section-title mt-5">Payment Method</h2>
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="payment_method" id="cod" value="COD" checked>
                                    <label class="form-check-label" for="cod">
                                        Cash on Delivery
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <span class="d-none spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Place Order
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="checkout-card cart-summary">
                        <h2 class="section-title">Your Order</h2>
                        <div class="list-group list-group-flush" id="checkout-cart-items-container">
                            </div>
                        <div class="d-flex justify-content-between align-items-center total-price">
                            <span>Total:</span>
                            <span id="checkout-cart-total-price">Rs.0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('user.footer')

    <div class="custom-modal-backdrop" id="custom-modal-backdrop"></div>
    <div class="custom-modal" id="custom-modal">
        <h5 id="modal-title" class="fw-bold"></h5>
        <p id="modal-message" class="text-muted"></p>
        <button id="modal-ok-btn" class="btn btn-primary mt-3">OK</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        const checkoutCartItemsContainer = $('#checkout-cart-items-container');
        const checkoutCartTotalPrice = $('#checkout-cart-total-price');
        const checkoutForm = $('#checkout-form');
        const submitBtn = checkoutForm.find('button[type="submit"]');
        const loadingSpinner = submitBtn.find('.spinner-border');

        const customModal = $('#custom-modal');
        const customModalBackdrop = $('#custom-modal-backdrop');
        const modalTitle = $('#modal-title');
        const modalMessage = $('#modal-message');
        const modalOkBtn = $('#modal-ok-btn');

        function showCustomModal(title, message, callback) {
            modalTitle.text(title);
            modalMessage.text(message);
            customModal.css('display', 'block');
            customModalBackdrop.css('display', 'block');
            modalOkBtn.off('click').on('click', function() {
                customModal.css('display', 'none');
                customModalBackdrop.css('display', 'none');
                if (callback) {
                    callback();
                }
            });
        }

        function loadCart() {
            const storedCart = sessionStorage.getItem('petcare_cart');
            return storedCart ? JSON.parse(storedCart) : {};
        }

        function renderCheckoutCart() {
            const cart = loadCart();
            let itemsHtml = '';
            let total = 0;

            if (Object.keys(cart).length === 0) {
                itemsHtml = `<p class="text-center text-muted py-3">Your cart is empty.</p>`;
                submitBtn.prop('disabled', true);
            } else {
                submitBtn.prop('disabled', false);
                for (const id in cart) {
                    const item = cart[id];
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    itemsHtml += `
                        <div class="list-group-item d-flex align-items-center" data-id="${item.id}">
                            <img src="${item.image}" alt="${item.name}" class="rounded me-3">
                            <div class="item-details flex-grow-1">
                                <h6 class="mb-0">${item.name}</h6>
                                <span class="text-muted">Qty: ${item.quantity}</span>
                                <p class="mb-0 fw-bold">Rs.${(itemTotal).toLocaleString('en-IN')}</p>
                            </div>
                        </div>
                    `;
                }
            }

            checkoutCartItemsContainer.html(itemsHtml);
            checkoutCartTotalPrice.text(`Rs.${(total).toLocaleString('en-IN')}`);
        }

        checkoutForm.on('submit', function(e) {
            e.preventDefault();
            
            const cart = loadCart();
            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            if (Object.keys(cart).length === 0) {
                 showCustomModal("Error", "Your cart is empty. Please add items before placing an order.");
                 return;
            }

            const itemsArray = Object.values(cart);
            const orderData = {
                name: data.name,
                email: data.email,
                phone: data.phone,
                address: data.address,
                city: data.city,
                zip_code: data.zip_code,
                payment_method: data.payment_method,
                items: JSON.stringify(itemsArray),
                total_price: parseFloat(checkoutCartTotalPrice.text().replace('Rs.', '').replace(/,/g, '')),
            };

            submitBtn.prop('disabled', true).addClass('pe-none');
            loadingSpinner.removeClass('d-none');
            submitBtn.contents().filter(function() {
                return this.nodeType === 3;
            }).first().replaceWith("Processing...");

            fetch('{{ route('order.store') }}', { 
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(orderData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    sessionStorage.removeItem('petcare_cart');
                    showCustomModal("Success", "Order placed successfully!", function() {
                        window.location.href = '{{ url('/orders') }}'; 
                    });
                } else {
                    showCustomModal("Error", "Order failed: " + data.message);
                }
            })
            .catch(error => {
                showCustomModal("Error", "Error submitting order: " + error.message);
            })
            .finally(() => {
                submitBtn.prop('disabled', false).removeClass('pe-none');
                loadingSpinner.addClass('d-none');
                submitBtn.contents().filter(function() {
                    return this.nodeType === 3;
                }).first().replaceWith("Place Order");
            });
        });

        $(document).ready(function() {
            renderCheckoutCart();
        });
    </script>
</body>
</html>