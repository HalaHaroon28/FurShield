<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Pet Care</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        .contact-hero {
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
        .contact-hero .container {
            position: relative;
            z-index: 2;
        }
        .contact-hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .contact-hero p {
            font-size: 1.3rem;
            color: var(--light-gray);
            max-width: 800px;
            margin: 0 auto 40px;
        }
        .contact-hero .btn {
            background: var(--accent-blue);
            color: var(--white);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius);
            transition: var(--transition);
        }
        .contact-hero .btn:hover {
            background: var(--white);
            color: var(--dark-blue);
            transform: translateY(-3px);
        }
        .contact-section {
            padding: 80px 0;
            background: var(--white);
        }
        .contact-card,
        .contact-info-card {
            background: var(--white);
            border: 1px solid #e0e0e0;
            border-radius: var(--radius);
            padding: 40px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: var(--transition);
            height: 100%;
        }
        .contact-card:hover,
        .contact-info-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .contact-card h2,
        .contact-info-card h4 {
            color: var(--dark-blue);
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .contact-card h2::after,
        .contact-info-card h4::after {
            content: '';
            position: absolute;
            left: 0; bottom: 0;
            width: 60px; height: 3px;
            background-color: var(--accent-blue);
            border-radius: 2px;
        }
        .form-control {
            background-color: var(--white);
            border: 1px solid #d1d5db;
            border-radius: var(--radius);
            padding: 12px 15px;
            transition: var(--transition);
        }
        .form-control:focus {
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 0.25rem rgba(30, 58, 138, 0.25);
        }
        .btn-send {
            background: var(--accent-blue);
            color: var(--white);
            font-weight: 600;
            padding: 12px 30px;
            border-radius: var(--radius);
            border: none;
            transition: var(--transition);
        }
        .btn-send:hover {
            background: var(--dark-blue);
            transform: translateY(-3px);
        }
        .contact-info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        .contact-info-item i {
            font-size: 1.5rem;
            color: var(--accent-blue);
            margin-right: 15px;
            width: 30px;
            margin-top: 5px;
        }
        .map-container {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: var(--transition);
            margin-top: 30px;
        }
        .map-container iframe {
            width: 100%;
            height: 350px;
            min-height: 300px;
            border: none;
            display: block;
        }
        .cta {
            background: linear-gradient(rgba(17,34,64,0.95), rgba(10,25,47,0.95)),
            url('https://images.unsplash.com/photo-1601758607153-f47ffdf8f1a4?q=80&w=2940&auto=format&fit=crop') center/cover no-repeat;
            text-align: center;
            padding: 100px 20px;
            color: var(--white);
        }
        .cta h2 { font-size: 2.5rem; margin-bottom: 20px; }
        .cta p { font-size: 1.1rem; margin-bottom: 30px; max-width: 700px; margin-inline: auto; }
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
            .contact-hero h1 { font-size: 3rem; }
            .contact-hero p { font-size: 1.1rem; }
            .section-title { font-size: 2rem; }
            body { padding-top: 70px; }
            .contact-hero { margin-top: -70px; }
        }
        @media (max-width: 767.98px) {
            .contact-hero h1 { font-size: 2.2rem; }
            .contact-hero p { font-size: 1rem; }
            body { padding-top: 60px; }
            .contact-hero { margin-top: -60px; }
        }
    </style>
</head>
<body>
    @include('user.navbar')
    <section class="contact-hero">
        <div class="hero-overlay"></div>
        <div class="container text-center">
            <h1>Contact Us</h1>
            <p>We're here to answer your questions and assist you</p>
            <a href="#contact" class="btn">Get In Touch</a>
        </div>
    </section>
    <section id="contact" class="contact-section">
        <div class="container">
            <h6 class="section-subtitle text-center">Reach Out</h6>
            <h2 class="section-title text-center">Contact Information</h2>
            <div id="contact-message-container"></div>
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="contact-card">
                        <h2>Send A Message</h2>
                        <form id="contact-form" action="{{ route('user.contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <input type="text" name="first_name" class="form-control" placeholder="First Name" value="{{ Auth::user()->first_name ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="last_name" class="form-control" placeholder="Last Name" value="{{ Auth::user()->last_name ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="email" class="form-control" placeholder="Your Email Address" value="{{ Auth::user()->email ?? '' }}" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="phone" class="form-control" placeholder="Your Contact No">
                                </div>
                                <div class="col-12">
                                    <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-send">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5 d-flex flex-column">
                    <div class="contact-info-card flex-grow-1">
                        <h4>Contact Information</h4>
                        <div class="contact-info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Address</strong>
                                <p class="mb-0">CC-27 2nd Floor Commercial Area, Near Iqra University Karachi, Pakistan</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email</strong>
                                <p class="mb-0">info@furshield.pk</p>
                            </div>
                        </div>
                        <div class="contact-info-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Phone</strong>
                                <p class="mb-0">+92 316 8745534</p>
                            </div>
                        </div>
                        <div class="d-flex social-icons mt-4">
                            <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="me-3"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                    <div class="map-container flex-grow-1">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3618.5721087413695!2d67.04259837599052!3d24.91277324395988!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33f925927a7c7%3A0x633d9c74577b21e0!2sIqra%20University%20Main%20Campus!5e0!3m2!1sen!2s!4v1719597390977!5m2!1sen!2s" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="cta">
        <div class="container">
            <h2>Need Immediate Assistance?</h2>
            <p>Our dedicated support team is ready to help you with any questions or concerns about your pet's needs.</p>
            <button>Call Us Now</button>
        </div>
    </section>
    @include('user.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contact-form');
            if (contactForm) {
                const userName = "{{ Auth::user()->name ?? '' }}";
                const userEmail = "{{ Auth::user()->email ?? '' }}";
                const firstNameInput = contactForm.querySelector('input[name="first_name"]');
                const lastNameInput = contactForm.querySelector('input[name="last_name"]');
                const emailInput = contactForm.querySelector('input[name="email"]');
                if (userName) {
                    const nameParts = userName.split(' ');
                    firstNameInput.value = nameParts.shift() || '';
                    lastNameInput.value = nameParts.join(' ') || '';
                }
                if (userEmail) {
                    emailInput.value = userEmail;
                }
            }
        });
        document.getElementById('contact-form').addEventListener('submit', function(event) {
            event.preventDefault();
            let form = this;
            let formData = new FormData(form);
            let messageContainer = document.getElementById('contact-message-container');
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.indexOf('application/json') !== -1) {
                    return response.json();
                } else {
                    return { success: 'Message sent successfully!' };
                }
            })
            .then(data => {
                if (data.success) {
                    messageContainer.innerHTML = '<div class="alert alert-success mt-3">' + data.success + '</div>';
                    form.reset();
                    setTimeout(function() {
                        messageContainer.innerHTML = '';
                    }, 5000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                messageContainer.innerHTML = '<div class="alert alert-danger mt-3">An error occurred. Please try again.</div>';
            });
        });
    </script>
</body>
</html>