<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Adoption Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f3f8;
            font-family: 'Poppins', sans-serif;
            padding-top: 20px;
        }

        h2 {
            color: #4c1d95;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .pet-image-card {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #ddd;
        }

        .form-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
        }

        .btn-success {
            background-color: #7b5cf6;
            border-color: #7b5cf6;
        }

        .btn-success:hover {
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
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h2 class="text-center">Edit Adoption Request</h2>

                    <div class="form-card">
                        <div class="mb-4 text-center">
                            @if($adoption->pet_image)
                                <img src="{{ asset('uploads/' . $adoption->pet_image) }}" alt="{{ $adoption->pet_name }}" class="pet-image-card mb-2">
                            @else
                                <img src="{{ asset('images/default-pet.jpg') }}" alt="Default Pet" class="pet-image-card mb-2">
                            @endif
                            <p class="mt-2"><strong>{{ $adoption->pet_name }}</strong></p>
                        </div>

                        <form action="{{ route('adoptions.update', $adoption->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label">Shelter Email</label>
                                <input type="text" class="form-control" value="{{ $adoption->shelter_email }}" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Reason</label>
                                <textarea class="form-control" rows="3" disabled>{{ $adoption->reason }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending" {{ $adoption->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $adoption->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ $adoption->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">Update</button>
                                <a href="{{ route('adoptions.index') }}" class="btn btn-secondary">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>

</html>
