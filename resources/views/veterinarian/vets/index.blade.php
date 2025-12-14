<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinarian Profiles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .card {
            border-radius: 12px;
            background-color: #ffffff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background-color: #343a40;
            color: #fff;
            text-align: center;
            font-size: 1.1rem;
            font-weight: 600;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        .card-body p {
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .badge {
            font-size: 0.85rem;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .alert-success, .alert-info {
            border-radius: 10px;
            font-weight: 500;
        }
    </style>
</head>

<body>

    @include('veterinarian.navbar')

    <main>
        <div class="container my-5">
            <div class="row g-4">

                @if(session('success'))
                    <div class="alert alert-success text-center">
                        {{ session('success') }}
                    </div>
                @endif

                @forelse($vets as $vet)
                    <div class="col-md-4">
                        <div class="card h-100">

                            <div class="card-header">
                                {{ $vet->name }}
                            </div>

                            <div class="card-body">
                                <p><strong>Email:</strong> {{ $vet->email }}</p>
                                <p><strong>Contact No:</strong> {{ $vet->contact_no }}</p>
                                <p><strong>Age:</strong> {{ $vet->age }}</p>
                                <p><strong>Gender:</strong> {{ $vet->gender }}</p>
                                <p><strong>Specialization:</strong> {{ $vet->specialization }}</p>
                                <p><strong>Experience:</strong> {{ $vet->experience }} years</p>
                                <p><strong>Time Slots:</strong> {{ $vet->time_slots }}</p>
                                <p>
                                    <strong>Status:</strong>
                                    @if($vet->status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($vet->status === 'accepted')
                                        <span class="badge bg-success">Accepted</span>
                                    @elseif($vet->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($vet->status) }}</span>
                                    @endif
                                </p>
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ route('vets.edit', $vet->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('vets.destroy', $vet->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this vet?')">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">No veterinarian profiles found.</div>
                    </div>
                @endforelse

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
