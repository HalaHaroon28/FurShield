<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vet Appointments Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    @include('veterinarian.navbar')

    <main>
        <div class="container mt-4">
            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">My Appointments</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @forelse($appointments as $index => $appointment)
                    @empty
                        <p class="text-muted text-center">No appointments found.</p>
                    @endforelse

                    @if(count($appointments) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle text-center mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>User Name</th>
                                    <th>Pet Name</th>
                                    <th>Date & Time</th>
                                    <th>Notes</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $index => $appointment)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $appointment->user->name ?? 'N/A' }}</td>
                                        <td>{{ $appointment->pet->name ?? 'N/A' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date_time)->format('Y-m-d h:i A') }}</td>
                                        <td>{{ Str::limit($appointment->notes, 50) }}</td>
                                        <td>
                                            @if($appointment->pet)
                                                <a href="{{ route('vet.pets.history', $appointment->pet->id) }}" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-notes-medical"></i> View History
                                                </a>
                                            @else
                                                <span class="text-muted">No Pet Linked</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </main>

    @include('veterinarian.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
