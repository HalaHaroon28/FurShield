<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs - Pet Care</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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

        .hero {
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
        .hero .container {
            position: relative;
            z-index: 2;
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--white);
        }
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            color: var(--light-gray);
        }
        .hero .btn {
            background: var(--accent-blue);
            color: var(--white);
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius);
            transition: var(--transition);
        }
        .hero .btn:hover {
            background: var(--white);
            color: var(--dark-blue);
            transform: translateY(-3px);
        }

        .faqs-section {
            padding: 80px 0;
            background: var(--white);
        }
        .faq-category {
            font-size: 1.8rem;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1.5rem;
            color: var(--dark-blue);
            position: relative;
            padding-bottom: 10px;
        }
        .faq-category::after {
            content: '';
            position: absolute;
            left: 0; bottom: 0;
            width: 60px; height: 3px;
            background-color: var(--accent-blue);
            border-radius: 2px;
        }
        .accordion-item {
            border: 1px solid #e0e0e0;
            border-radius: var(--radius);
            margin-bottom: 1rem;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            transition: var(--transition);
            overflow: hidden;
        }
        .accordion-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .accordion-button {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-blue);
            background-color: var(--white);
            border: none;
            padding: 1.2rem 1.5rem;
            position: relative;
        }
        .accordion-button:not(.collapsed) {
            color: var(--white);
            background-color: var(--accent-blue);
            box-shadow: none;
        }
        .accordion-button::after {
            font-family: "Font Awesome 6 Free";
            content: "\f078";
            font-weight: 900;
            position: absolute;
            right: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            transition: transform 0.3s ease-in-out;
        }
        .accordion-button:not(.collapsed)::after {
            transform: translateY(-50%) rotate(180deg);
        }
        .accordion-body {
            background-color: var(--white);
            padding: 1rem 1.5rem 1.5rem;
            color: #555;
            line-height: 1.7;
            border-top: 1px solid #e0e0e0;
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
            .hero h1 { font-size: 3rem; }
            .hero p { font-size: 1.1rem; }
            .section-title { font-size: 2rem; }
            body { padding-top: 70px; }
            .hero { margin-top: -70px; }
        }
        @media (max-width: 767.98px) {
            .hero h1 { font-size: 2.2rem; }
            .hero p { font-size: 1rem; }
            body { padding-top: 60px; }
            .hero { margin-top: -60px; }
        }
    </style>
</head>
<body>
    @include("user.navbar")

    <section class="hero d-flex align-items-center">
        <div class="hero-overlay"></div>
        <div class="container text-center">
            <h1>Frequently Asked Questions</h1>
            <p>We're here to help you with common questions about pet care and our services.</p>
            <a href="#faqs" class="btn">Find Answers</a>
        </div>
    </section>

    <section id="faqs" class="faqs-section">
        <div class="container">
            <h6 class="section-subtitle text-center">Get Answers</h6>
            <h2 class="section-title">Common Questions</h2>

            <h3 class="faq-category">General Questions</h3>
            <div class="accordion" id="faqGeneral">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="genOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGenOne">
                            What services do you provide?
                        </button>
                    </h2>
                    <div id="collapseGenOne" class="accordion-collapse collapse show" data-bs-parent="#faqGeneral">
                        <div class="accordion-body">
                            We offer grooming, veterinary care, adoption services, and pet training programs.
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="faq-category">Services</h3>
            <div class="accordion" id="faqServices">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="servOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseServOne">
                            How do I book a grooming appointment?
                        </button>
                    </h2>
                    <div id="collapseServOne" class="accordion-collapse collapse" data-bs-parent="#faqServices">
                        <div class="accordion-body">
                            You can easily book through our website or by calling our support center.
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="faq-category">Pet Health</h3>
            <div class="accordion" id="faqHealth">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="healthOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHealthOne">
                            Do you provide emergency vet services?
                        </button>
                    </h2>
                    <div id="collapseHealthOne" class="accordion-collapse collapse" data-bs-parent="#faqHealth">
                        <div class="accordion-body">
                            Yes, we have 24/7 emergency veterinary support for all pets.
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="faq-category">Adoption</h3>
            <div class="accordion" id="faqAdoption">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="adoptOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdoptOne">
                            What is the adoption process?
                        </button>
                    </h2>
                    <div id="collapseAdoptOne" class="accordion-collapse collapse" data-bs-parent="#faqAdoption">
                        <div class="accordion-body">
                            Our adoption process includes an application, interview, and matching you with the best pet.
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="faq-category">Training</h3>
            <div class="accordion" id="faqTraining">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="trainOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTrainOne">
                            Do you offer obedience training?
                        </button>
                    </h2>
                    <div id="collapseTrainOne" class="accordion-collapse collapse" data-bs-parent="#faqTraining">
                        <div class="accordion-body">
                            Yes, we offer obedience, behavior correction, and puppy socialization training.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <h2>Still Have Questions?</h2>
            <p>Our dedicated support team is here to help. Contact us for personalized assistance with all your pet care needs.</p>
            <button>Contact Our Support Team</button>
        </div>
    </section>

    @include('user.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>