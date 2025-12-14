<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Pet Care</title>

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
            padding-top: 0;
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

        .about-hero {
            position: relative;
            background: url("{{ asset('images/banner.jpg') }}") center/cover no-repeat;
            min-height: 60vh;
            color: var(--white);
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 25, 47, 0.65);
            z-index: 1;
        }

        .about-hero .container {
            position: relative;
            z-index: 2;
        }

        .about-hero h1 {
            font-size: 4rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 20px;
        }

        .about-hero p {
            font-size: 1.3rem;
            color: var(--light-gray);
            max-width: 800px;
            margin: 0 auto 40px;
        }

        .about-hero .btn {
            background: var(--accent-blue);
            color: var(--white);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius);
            transition: var(--transition);
        }

        .about-hero .btn:hover {
            background: var(--white);
            color: var(--dark-blue);
            transform: translateY(-3px);
        }

        section {
            padding: 80px 0;
        }

        .our-story-section {
            background-color: var(--white);
        }

        .our-story-section h2 {
            text-align: left;
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }

        .our-story-section h2::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 60px;
            height: 3px;
            background-color: var(--accent-blue);
            border-radius: 2px;
        }

        .our-story-section .story-image {
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }

        .our-story-section .story-image:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .our-story-section .story-image img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            display: block;
        }

        .our-story-section p {
            line-height: 1.8;
            margin-bottom: 1rem;
            color: #555;
        }

       .mission-vision-section {
            background-color: var(--light-gray);
        }

        .mission-vision-section .card {
            background-color: var(--white);
            border: 1px solid #e0e0e0;
            border-radius: var(--radius);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
            height: 100%;
            transition: var(--transition);
        }

        .mission-vision-section .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .mission-vision-section .card h4 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--dark-blue);
            position: relative;
            padding-bottom: 15px;
        }

        .mission-vision-section .card h4::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 40px;
            height: 3px;
            background-color: var(--accent-blue);
            border-radius: 2px;
        }

        .mission-vision-section .card p {
            color: #555;
            line-height: 1.7;
        }

        .why-choose-us-section {
            background-color: var(--dark-blue);
            color: var(--white);
            text-align: center;
        }

        .why-choose-us-section .section-title {
            color: var(--white);
        }

        .why-choose-us-section .feature-card {
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: var(--radius);
            padding: 30px;
            height: 100%;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .why-choose-us-section .feature-card:hover {
            transform: translateY(-8px);
            background-color: rgba(255, 255, 255, 0.1);
        }

        .why-choose-us-section .feature-icon {
            font-size: 3rem;
            color: var(--accent-blue);
            margin-bottom: 20px;
        }

        .why-choose-us-section h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--white);
            margin-bottom: 15px;
        }

        .why-choose-us-section p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.7;
        }

        .our-skills-section {
            background-color: var(--white);
        }

        .skill-bar {
            margin-bottom: 30px;
        }

        .skill-bar h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 10px;
        }

        .progress {
            height: 12px;
            border-radius: var(--radius);
            background-color: #e9ecef;
        }

        .progress-bar {
            background-color: var(--accent-blue);
        }

        .cta {
            background: linear-gradient(rgba(17, 34, 64, 0.95), rgba(10, 25, 47, 0.95)),
                url('https://images.unsplash.com/photo-1601758607153-f47ffdf8f1a4?q=80&w=2940&auto=format&fit=crop') center/cover no-repeat;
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
            .about-hero h1 {
                font-size: 3rem;
            }

            .about-hero p {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            body {
                padding-top: 0px;
            }

        }

        @media (max-width: 767.98px) {
            .about-hero h1 {
                font-size: 2.2rem;
            }

            .about-hero p {
                font-size: 1rem;
            }

            body {
                padding-top: 0px;
            }

        }
    </style>
</head>

<body>
    @include('user.navbar')

    <section class="about-hero">
        <div class="hero-overlay"></div>
        <div class="container text-center">
            <h1>About Our Pet Family</h1>
            <p>Your one-stop destination for all things pets. We're more than just a store; we're a community built for
                pet lovers, by pet lovers.</p>
            <a href="#story" class="btn">Learn More</a>
        </div>
    </section>

    <section id="story" class="our-story-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2>OUR STORY</h2>
                    <p>Furshield was born out of a simple love for our furry companions. Our founders noticed a gap in
                        the market for high-quality, ethically sourced pet products that prioritized animal welfare.
                        What started as a small, online-only venture has grown into a trusted name for pet parents
                        everywhere.</p>
                    <p>We believe every pet deserves the best. That's why we meticulously select every product, from
                        nutritious foods and comfortable beds to engaging toys and essential health supplies. Our
                        mission is to make pet ownership joyful and easy, providing a curated selection that you can
                        trust. We are constantly expanding our range, keeping up with the latest in pet care to ensure
                        your pet lives a happy, healthy, and full life.</p>
                </div>
                <div class="col-lg-6 mt-4 mt-lg-0">
                    <div class="story-image">
                        <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                            alt="Pet Shop Image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mission-vision-section">
        <div class="container text-center">
            <h6 class="section-subtitle">Our Purpose</h6>
            <h2 class="section-title">OUR MISSION & VISION</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <h4>Our Mission</h4>
                        <p>To enhance the lives of pets and their owners by providing exceptional products and reliable
                            advice. We are committed to ethical sourcing, sustainability, and supporting the pet
                            community.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <h4>Our Vision</h4>
                        <p>To be the most trusted and loved pet brand in Pakistan, recognized for our commitment to pet
                            wellness, outstanding customer service, and for creating a world where every pet is happy.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="why-choose-us-section">
        <div class="container">
            <h6 class="section-subtitle">The Furshield Advantage</h6>
            <h2 class="section-title">WHY CHOOSE US</h2>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-paw"></i></div>
                        <h3>Quality Assured Products</h3>
                        <p>Every item in our store is carefully chosen for its quality and safety, ensuring your pet
                            gets the very best.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-truck-fast"></i></div>
                        <h3>Fast & Reliable Delivery</h3>
                        <p>We understand that pet essentials can't wait. Our swift delivery network ensures you get your
                            order on time.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="fas fa-heart"></i></div>
                        <h3>Dedicated Pet Experts</h3>
                        <p>Our team of knowledgeable pet enthusiasts is always here to provide expert advice and
                            friendly support.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="our-skills-section">
        <div class="container">
            <h6 class="section-subtitle">Our Expertise</h6>
            <h2 class="section-title">OUR SKILLS</h2>
            <div class="row">
                <div class="col-lg-6">
                    <div class="skill-bar">
                        <h5>Pet Product Sourcing</h5>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 95%" aria-valuenow="95"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="skill-bar">
                        <h5>Customer Support</h5>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 90%" aria-valuenow="90"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="skill-bar">
                        <h5>Logistics & Delivery</h5>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 85%" aria-valuenow="85"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="skill-bar">
                        <h5>Pet Nutrition Advice</h5>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 98%" aria-valuenow="98"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="skill-bar">
                        <h5>Pet Health & Safety</h5>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 92%" aria-valuenow="92"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <div class="skill-bar">
                        <h5>Community Engagement</h5>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: 88%" aria-valuenow="88"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Join Our Pet Community</h2>
            <p>Become part of our growing family of pet lovers. Subscribe to our newsletter for the latest updates, pet
                care tips, and exclusive offers.</p>
            <button>Subscribe Now</button>
        </div>
    </section>

    @include('user.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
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