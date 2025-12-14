<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet Details - Pet Care</title>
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
        .form-section {
            padding: 50px 0;
        }
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--light-gray);
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .form-container .btn-custom {
            background-color: var(--accent-blue);
            border: none;
            color: var(--white);
            font-weight: 600;
            border-radius: var(--radius);
            padding: 12px 20px;
            transition: var(--transition);
        }
        .form-container .btn-custom:hover {
            background-color: var(--dark-blue);
            color: var(--white);
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    @include('user.navbar')
    <div class="form-section">
        <div class="container">
            <div class="form-container">
                <h3 class="text-center mb-4">Edit Pet Details</h3>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('pets.update', $pet) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Pet's Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ $pet->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="age" class="form-label">Age</label>
                        <input type="number" class="form-control" id="age" name="age" value="{{ $pet->age }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="species" class="form-label">Species</label>
                        <input type="text" class="form-control" id="species" name="species" value="{{ $pet->species }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="breed" class="form-label">Breed</label>
                        <input type="text" class="form-control" id="breed" name="breed" value="{{ $pet->breed }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="health_status" class="form-label">Health Status</label>
                        <select class="form-control" id="health_status" name="health_status" required>
                            <option value="Healthy" {{ $pet->health_status == 'Healthy' ? 'selected' : '' }}>Healthy</option>
                            <option value="Vaccinated" {{ $pet->health_status == 'Vaccinated' ? 'selected' : '' }}>Vaccinated</option>
                            <option value="Special Care" {{ $pet->health_status == 'Special Care' ? 'selected' : '' }}>Special Care</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="adoption_status" class="form-label">Adoption Status</label>
                        <select class="form-control" id="adoption_status" name="adoption_status" required>
                            <option value="available" {{ $pet->adoption_status == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="pending" {{ $pet->adoption_status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="adopted" {{ $pet->adoption_status == 'adopted' ? 'selected' : '' }}>Adopted</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4">{{ $pet->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Upload New Image (Optional)</label>
                        <input type="file" class="form-control" id="image" name="image">
                        @if($pet->image)
                            <small class="text-muted">Current image:</small>
                            <img src="{{ asset('uploads/' . $pet->image) }}" alt="Current Pet Image" class="img-thumbnail mt-2" style="max-width: 150px;">
                        @endif
                    </div>
                    <button type="submit" class="btn btn-custom w-100">Update Pet</button>
                </form>
            </div>
        </div>
    </div>
    @include('user.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
