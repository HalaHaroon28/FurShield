<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopt {{ $pet->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f3f8;
            font-family: 'Poppins', sans-serif;
            padding-top: 20px;
        }

        h2 {
            color: #4c1d95;
            font-weight: 600;
            margin-bottom: 25px;
            text-align: center;
        }

        .pet-card-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .form-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .btn-primary {
            background-color: #7b5cf6;
            border-color: #7b5cf6;
        }

        .btn-primary:hover {
            background-color: #5a3bcf;
            border-color: #5a3bcf;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }
    </style>
</head>

<body>
    @include('shelters.navbar')

    <main>
        <div class="container mt-4">
            <h2>Adopt {{ $pet->name }}</h2>

            <div class="card form-card mb-4">
                <div class="row g-0 align-items-center">
                    <div class="col-md-4 text-center p-3">
                        @if($pet->image)
                            <img src="{{ asset('uploads/' . $pet->image) }}" class="pet-card-image" alt="{{ $pet->name }}">
                        @else
                            <img src="{{ asset('images/default-pet.jpg') }}" class="pet-card-image" alt="Default Pet">
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><strong>Name:</strong> {{ $pet->name }}</h5>
                            <p class="card-text"><strong>Species:</strong> {{ $pet->species }}</p>
                            <p class="card-text"><strong>Breed:</strong> {{ $pet->breed }}</p>
                            <p class="card-text"><strong>Description:</strong> {{ $pet->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card form-card">
                <form action="{{ route('adoptions.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="pet_id" value="{{ $pet->id }}">

                    <div class="mb-3">
                        <label for="reason" class="form-label">Why do you want to adopt {{ $pet->name }}?</label>
                        <textarea name="reason" id="reason" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary">Submit Adoption Request</button>
                        <a href="{{ route('adoptions.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>
