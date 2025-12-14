<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Pet Care</title>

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

        .section-subtitle {
            font-size: 1.1rem;
            font-weight: 500;
            color: var(--accent-blue);
            margin-bottom: 0.5rem;
        }

        .container-custom {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }

        .user-info-card {
            border-radius: var(--radius);
            border: 1px solid #e0e0e0;

            background-color: var(--light-gray);
            padding: 2rem;
            transition: var(--transition);
        }

        .profile-pic {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            transition: var(--transition);
        }

        .user-info h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 1rem;
        }

        .user-info p {
            color: #555;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
        }

        .user-info i {
            color: var(--accent-blue);
            margin-right: 10px;
            font-size: 1.2rem;
            width: 20px;
        }

        .pet-section h3 {
            font-weight: 700;
            color: var(--dark-blue);
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 10px;
        }

        .btn-custom {
            background-color: var(--accent-blue);
            border: none;
            color: var(--white);
            font-weight: 600;
            border-radius: var(--radius);
            padding: 10px 20px;
            transition: var(--transition);
        }

        .btn-custom:hover {
            background-color: var(--dark-blue);
            color: var(--white);
            transform: translateY(-3px);
        }

        .alert-info {
            background-color: rgba(30, 58, 138, 0.1);
            border: 1px solid var(--accent-blue);
            color: var(--dark-blue);
            border-radius: var(--radius);
            font-weight: 500;
        }

        .pet-cards .col {
            display: flex;
            justify-content: center;
        }

        .pet-card {
            border-radius: var(--radius);
            border: 1px solid #e0e0e0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            background-color: var(--white);
            transition: var(--transition);
            max-width: 350px;
            width: 100%;
        }

        .pet-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .pet-card-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-top-left-radius: var(--radius);
            border-top-right-radius: var(--radius);
        }

        .pet-card .card-body {
            padding: 1.5rem;
        }

        .pet-card .card-footer {
            background-color: var(--light-gray);
            border-top: 1px solid #e9ecef;
            padding: 0.75rem 1.5rem;
        }

        .pet-details-list {
            margin: 0;
            padding: 0;
            font-size: 0.95rem;
            color: #444;
        }

        .pet-details-list li {
            padding: 5px 0;
            border-bottom: 1px dashed #e0e0e0;
        }

        .pet-details-list li:last-child {
            border-bottom: none;
        }

        .pet-details-list i {
            color: var(--accent-blue);
            width: 20px;
        }

        @media (max-width: 991.98px) {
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

    <div class="container-fluid container-custom">
        <div class="row">
            <div class="col-12 mb-4">
                <div class="card user-info-card">
                    <div class="row align-items-center">
                        <div class="col-md-3 text-center text-md-start mb-3 mb-md-0">
                            @if($user->profile_picture)
                                <img src="{{ asset($user->profile_picture) }}" alt="Profile Picture" class="profile-pic">
                            @else
                                <img src="{{ asset('profile_pics/default.jpg') }}" alt="Profile Picture"
                                    class="profile-pic">
                            @endif
                        </div>
                        <div class="col-md-9">
                            <div class="user-info">
                                <h2>{{ $user->name }}</h2>
                                <p><i class="fas fa-envelope"></i> <span class="text-muted">Email:</span>
                                    {{ $user->email }}</p>
                                <p><i class="fas fa-home"></i> <span class="text-muted">Address:</span>
                                    {{ $user->address ?? 'Not provided' }}</p>
                                <p><i class="fas fa-paw"></i> <span class="text-muted">No. of pets:</span>
                                    {{ $pets->count() ?? 0 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 mt-4 pet-section">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="text-center w-100">
                        <h3 class="section-title">Your Pets</h3>
                    </div>
                    <a href="{{ route('pets.create') }}" class="btn btn-custom text-nowrap">
                        <i class="fas fa-plus me-2"></i>Upload Pet
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success text-center mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if($pets->isEmpty())
                    <div class="alert alert-info text-center" role="alert">
                        You don't have any pets registered yet.
                    </div>
                @else
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 pet-cards">
                        @foreach ($pets as $pet)
                        <div class="col">
                            <div class="card h-100 pet-card">
                                @if($pet->image)
                                <img src="{{ asset('uploads/' . $pet->image) }}" class="card-img-top pet-card-image" alt="{{ $pet->name }}">
                                @else
                                <img src="{{ asset('images/default-pet.jpg') }}" class="card-img-top pet-card-image" alt="Default Pet">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title text-center">{{ $pet->name }}</h5>
                                    <ul class="list-unstyled pet-details-list">
                                        <li><i class="fas fa-calendar-alt"></i> <strong>Age:</strong> {{ $pet->age }} years</li>
                                        <li><i class="fas fa-paw"></i> <strong>Species:</strong> {{ $pet->species }} ({{ $pet->breed }})</li>
                                        <li>
                                            <strong>Health:</strong>
                                            <span class="badge rounded-pill bg-info text-dark">{{ $pet->health_status }}</span>
                                        </li>
                                        <li>
                                            <strong>Adoption Status:</strong>
                                            @php
                                            $statusClass = '';
                                            switch($pet->adoption_status) {
                                            case 'available':
                                            $statusClass = 'bg-success';
                                            break;
                                            case 'pending':
                                            $statusClass = 'bg-warning text-dark';
                                            break;
                                            case 'adopted':
                                            $statusClass = 'bg-danger';
                                            break;
                                            default:
                                            $statusClass = 'bg-secondary';
                                            }
                                            @endphp
                                            <span class="badge rounded-pill {{ $statusClass }}">{{ ucfirst($pet->adoption_status) }}</span>
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <a href="{{ route('user.pets.show', $pet) }}" class="btn btn-info btn-sm flex-grow-1 me-2 text-white">
                                        <i class="fas fa-info-circle"></i> View More
                                    </a>
                                    <a href="{{ route('pets.edit', $pet) }}" class="btn btn-warning btn-sm flex-grow-1 me-2">
                                        <i class="fas fa-edit"></i> Update
                                    </a>
                                    <form action="{{ route('pets.destroy', $pet) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this pet?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('user.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
