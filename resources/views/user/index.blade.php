<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Care - Professional Homepage</title>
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
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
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
            background: url("{{ asset('images/hero1.jpg') }}") center/cover no-repeat;
            min-height: 100vh;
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

        .hero-image {
            max-width: 100%;
            height: auto;
            border-radius: var(--radius);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-top: 30px;
        }

        .features,
        .services,
        .featured-products {
            padding: 80px 0;
            background: var(--white);
        }
        
        .featured-products {
            background: var(--light-gray); /* Match the testimonials section */
        }

        .features .card,
        .services .card,
        .featured-products .card {
            background: var(--white);
            border: 1px solid #e0e0e0;
            border-radius: var(--radius);
            padding: 40px 25px;
            text-align: center;
            height: 100%;
            transition: var(--transition);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .features .card:hover,
        .services .card:hover,
        .featured-products .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .features i,
        .services i {
            font-size: 3rem;
            color: var(--accent-blue);
            margin-bottom: 20px;
        }

        .featured-products .card-body h5 {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .featured-products .card-body p {
            color: #555;
            font-size: 0.95rem;
        }

        .features h5,
        .services h5 {
            color: var(--dark-blue);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .features p,
        .services p {
            color: #555;
            font-size: 0.95rem;
        }

        .testimonials {
            padding: 80px 0;
            background: var(--light-gray);
        }

        .testimonials .card {
            background: var(--white);
            border: none;
            border-radius: var(--radius);
            padding: 30px;
            min-height: 200px;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .testimonials .card:hover {
            transform: translateY(-5px);
        }

        .testimonials p {
            font-style: italic;
            margin-bottom: 15px;
            color: #333;
        }

        .testimonials b {
            color: var(--accent-blue);
        }

        .featured-products .badge {
            font-weight: 600;
            padding: 0.5em 0.75em;
            border-radius: 0.5rem;
        }

        .section-subtitle {
            font-weight: 500;
            color: #6c757d;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0A192F;
            margin-bottom: 2rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -10px;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: #1E3A8A;
            border-radius: 2px;
        }
        
        /* Custom Button Style for Featured Products */
        .btn-blue {
            background-color: var(--accent-blue);
            color: var(--white);
            border: none;
            transition: var(--transition);
        }
        
        .btn-blue:hover {
            background-color: var(--dark-blue);
            color: var(--white);
            transform: translateY(-2px);
        }

        .appointments {
            background: var(--white);
            color: var(--black);
            padding: 80px 0;
        }

        .appointments .form-control,
        .appointments .form-select {
            border-radius: var(--radius);
            border: 1px solid #d1d5db;
            padding: 12px 15px;
        }

        .appointments .btn-primary {
            background: var(--accent-blue);
            border: none;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: var(--radius);
        }

        .appointments .btn-primary:hover {
            background: var(--dark-blue);
            color: var(--white);
        }

        .appointments table {
            background: var(--light-gray);
            border-radius: var(--radius);
            overflow: hidden;
        }

        .appointments th {
            background: var(--dark-blue);
            color: var(--white);
            font-weight: 600;
        }

        .appointments td {
            vertical-align: middle;
        }

        .badge.bg-warning {
            background: #fbbf24 !important;
            color: #111 !important;
        }

        .badge.bg-success {
            background: #16a34a !important;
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
            .hero h1 {
                font-size: 3rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 767.98px) {
            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }

        .alert {
            border-radius: var(--radius);
            padding: 15px 20px;
            margin-bottom: 20px;
            border: none;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
    </style>
</head>

<body>
    @include('user.navbar')
    <section class="hero d-flex align-items-center">
        <div class="hero-overlay"></div>
        <div class="container text-center">
            <h1>Caring for Your Furry Family</h1>
            <p>From playful puppies to wise old cats, we provide the best care, products, and services to keep your pets
                healthy and happy.</p>
            <a href="#appointments" class="btn">Book An Appointment Today</a>
        </div>
    </section>

    <section class="features text-center">
        <div class="container">
            <h6 class="section-subtitle">What Makes Us Special</h6>
            <h2 class="section-title">Features You'll Love</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-bone"></i>
                        <h5>Premium Products</h5>
                        <p>Discover a curated selection of high-quality food, treats, toys, and accessories for all your
                            pet's needs.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-stethoscope"></i>
                        <h5>Expert Health Advice</h5>
                        <p>Access valuable resources and get advice from certified veterinarians for your pet's
                            well-being.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-heart"></i>
                        <h5>Community & Adoption</h5>
                        <p>Join a loving community and find your new best friend through our ethical pet adoption
                            program.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="services text-center">
        <div class="container">
            <h6 class="section-subtitle">Comprehensive Care</h6>
            <h2 class="section-title">Our Dedicated Services</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-bath"></i>
                        <h5>Professional Grooming</h5>
                        <p>Pamper your pets with our full-service grooming, including baths, haircuts, and nail trims.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-user-doctor"></i>
                        <h5>Veterinary Consultations</h5>
                        <p>Schedule consultations with our experienced vets for routine check-ups, vaccinations, and
                            health concerns.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <i class="fa-solid fa-house-chimney"></i>
                        <h5>Safe Pet Boarding</h5>
                        <p>Enjoy peace of mind with our secure and caring boarding facilities when you need to travel.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="featured-products text-center py-5">
        <div class="container">
            <h6 class="section-subtitle">Our Best Picks</h6>
            <h2 class="section-title">Featured Products</h2>
            <div class="row g-4 justify-content-center">

                @php
                    // Fetch 3 featured products from the products table (static)
                    $featuredProducts = \App\Models\Product::take(3)->get();
                @endphp

                @foreach($featuredProducts as $product)
                    <div class="col-md-4">
                        <div class="card h-100">
                            <span class="badge bg-success position-absolute top-0 start-0 m-2"
                                style="z-index: 2;">Featured</span>
                            <img src="{{ asset('uploads/' . $product->image) }}" class="card-img-top"
                                alt="{{ $product->name }}" style="height:250px; object-fit:cover;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ Str::limit($product->description, 70) }}</p>
                                <p class="fw-bold">Rs.{{ $product->price }}</p>
                                <a href="{{ route('user.product.show', $product->id) }}" class="btn btn-blue btn-lg">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <section id="appointments" class="appointments py-5">
        <div class="container text-center">
            <h6 class="section-subtitle">Ready to Book?</h6>
            <h2 class="section-title">Schedule An Appointment</h2>
            <p class="mb-5 text-muted">Easily book a slot with our veterinary team or for grooming services. We look
                forward to seeing your pet!</p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <form action="{{ route('appointments.store') }}" method="POST"
                        class="bg-light p-4 rounded-3 shadow-sm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="userName" class="form-label text-start d-block">Your Name</label>
                                <input type="text" id="userName" name="userName"
                                    class="form-control bg-secondary-subtle"
                                    value="{{ Auth::check() ? Auth::user()->name : 'Guest' }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="petId" class="form-label text-start d-block">Select Pet</label>
                                <select id="petId" name="pet_id"
                                    class="form-select @error('pet_id') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choose a Pet</option>
                                    @if(Auth::check() && Auth::user()->pets)
                                        @foreach($pets as $pet)
                                            <option value="{{ $pet->id }}" {{ old('pet_id') == $pet->id ? 'selected' : '' }}>
                                                {{ $pet->name ?? 'Unknown Pet' }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>No pets available</option>
                                    @endif
                                </select>
                                @error('pet_id')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="vetId" class="form-label text-start d-block">Select Vet</label>
                                <select id="vetId" name="vet_id"
                                    class="form-select @error('vet_id') is-invalid @enderror">
                                    <option value="" selected>No Preference</option>
                                    @if($vets && $vets->count() > 0)
                                        @foreach($vets as $vet)
                                            <option value="{{ $vet->id }}" {{ old('vet_id') == $vet->id ? 'selected' : '' }}>
                                                {{ $vet->name ?? 'Unknown Vet' }}
                                            </option>
                                        @endforeach
                                    @else
                                        <option value="" disabled>No vets available</option>
                                    @endif
                                </select>
                                @error('vet_id')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="appointmentDateTime" class="form-label text-start d-block">Appointment Date
                                    & Time</label>
                                <input type="datetime-local" id="appointmentDateTime" name="appointment_date_time"
                                    class="form-control @error('appointment_date_time') is-invalid @enderror"
                                    min="{{ date('Y-m-d\TH:i') }}" value="{{ old('appointment_date_time') }}" required>
                                @error('appointment_date_time')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="notes" class="form-label text-start d-block">Notes</label>
                                <textarea id="notes" name="notes" rows="4"
                                    class="form-control @error('notes') is-invalid @enderror"
                                    placeholder="Any specific concerns or requests?">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="error-message">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn btn-primary mt-3">Book Appointment</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <h3 class="mb-4 text-start">Upcoming Appointments</h3>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pet Name</th>
                            <th>Vet</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                            <th>Actions</th> </tr>
                    </thead>
                    <tbody>
                        @forelse ($appointments as $appointment)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $appointment->pet->name ?? 'Unknown Pet' }}</td>
                                <td>{{ $appointment->vet->name ?? 'No Preference' }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_date_time)->format('Y-m-d h:i A') }}
                                </td>
                                <td>
                                    @if($appointment->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($appointment->status === 'accepted')
                                        <span class="badge bg-success">Accepted</span>
                                    @elseif($appointment->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('appointments.edit', $appointment->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('appointments.destroy', $appointment->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this appointment?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No upcoming appointments</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


        </div>
    </section>
    <section class="cta">
        <div class="container">
            <h2>Give Your Pets the Care They Deserve</h2>
            <p>Whether it's a routine check-up, pampering spa day, or simply finding the right products, we are here to
                ensure your pets live their happiest, healthiest lives.</p>
            <button>Get Started Today</button>
        </div>
    </section>
    @include('user.footer');
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>