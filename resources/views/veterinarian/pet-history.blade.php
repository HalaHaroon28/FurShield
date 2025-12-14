<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pet->name }} - Medical History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    @include('veterinarian.navbar')

    <main>
        <div class="container mt-4">
            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">{{ $pet->name }}'s Medical History</h4>
                </div>

                <div class="card-body">
                    @if($records->isEmpty())
                        <div class="alert alert-info">No medical history found for this pet.</div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle text-center mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Vaccination</th>
                                        <th>Date</th>
                                        <th>Allergies</th>
                                        <th>Illnesses</th>
                                        <th>Treatment History</th>
                                        <th>Milestones</th>
                                        <th>Insurance Policy</th>
                                        <th>Attachments</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($records as $record)
                                        <tr>
                                            <td>{{ $record->vaccination_name ?? 'N/A' }}</td>
                                            <td>{{ $record->vaccination_date ? $record->vaccination_date->format('M d, Y') : 'N/A' }}</td>
                                            <td>{{ $record->allergies ?? 'N/A' }}</td>
                                            <td>{{ $record->illnesses ?? 'N/A' }}</td>
                                            <td>{{ $record->treatment_history ?? 'N/A' }}</td>
                                            <td>{{ $record->milestones ?? 'N/A' }}</td>
                                            <td>
                                                @if ($record->insurance_policy)
                                                    <span class="badge bg-success">Yes</span>
                                                @else
                                                    <span class="badge bg-danger">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($record->images->isNotEmpty())
                                                    @foreach ($record->images as $image)
                                                        <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" class="badge bg-secondary me-1">
                                                            View
                                                        </a>
                                                    @endforeach
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </main>

    @include('veterinarian.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
