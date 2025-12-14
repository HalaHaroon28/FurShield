<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pet->name }}'s Health Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f8f9fa; padding-top: 70px; }
        .container { margin-top: 50px; }
        .pet-info-card { background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); padding: 30px; height: 100%; }
        .pet-image-container img { border-radius: 8px; object-fzit: cover; width: 100%; height: 500px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        .record-section { margin-top: 50px; }
        .record-table { background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); overflow: hidden; }

        
        .timeline {
            position: relative;
            padding: 20px 0;
            list-style: none;
        }
        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 20px;
            width: 4px;
            background: #dee2e6;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-left: 60px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
        }
        .timeline-item.vaccination::before { background: #0d6efd; } 
        .timeline-item.treatment::before { background: #dc3545; }   
        .timeline-item.milestone::before { background: #198754; }  
        .timeline-date {
            font-weight: bold;
            margin-bottom: 5px;
            color: #6c757d;
        }
        .timeline-content {
            background: #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    @include('user.navbar')

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="pet-image-container">
                    @if($pet->image)
                        <img src="{{ asset('uploads/' . $pet->image) }}" alt="{{ $pet->name }}" class="img-fluid">
                    @else
                        <img src="{{ asset('images/default-pet.jpg') }}" alt="Default Pet" class="img-fluid">
                    @endif
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="pet-info-card">
                    <h2 class="mt-3">{{ $pet->name }}'s Profile</h2>
                    <ul class="list-unstyled mt-4">
                        <li><strong>Species:</strong> {{ $pet->species }}</li>
                        <li><strong>Breed:</strong> {{ $pet->breed }}</li>
                        <li><strong>Age:</strong> {{ $pet->age }} years</li>
                        <li><strong>Gender:</strong> {{ ucfirst($pet->gender) }}</li>
                        <li><strong>Description:</strong> {{ $pet->description }}</li>
                        <li><strong>Health Status:</strong> <span class="badge bg-info text-dark">{{ $pet->health_status }}</span></li>
                    </ul>
                    <div class="d-flex justify-content-center mt-4">
                        <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#addHealthRecordModal">
                            <i class="fas fa-plus"></i> Add New Record
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 record-section">
                <h3>Health Records</h3>
                @if ($pet->healthRecords->isEmpty())
                    <div class="alert alert-info text-center" role="alert">
                        No health records found for this pet.
                    </div>
                @else
                    <div class="record-table p-4">
                        @include('user.table', ['records' => $pet->healthRecords])
                    </div>
                @endif
                
            </div>
        </div>

        @if (!$pet->healthRecords->isEmpty())
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-3">Health Timeline</h3>
                <ul class="timeline">
                    @php
                        $events = collect();
                        foreach ($pet->healthRecords as $record) {
                            if ($record->vaccination_name) {
                                $events->push([
                                    'type' => 'vaccination',
                                    'date' => $record->vaccination_date ?? $record->created_at,
                                    'title' => 'Vaccination',
                                    'icon' => 'syringe text-primary',
                                    'content' => $record->vaccination_name,
                                ]);
                            }
                            if ($record->treatment_history) {
                                $events->push([
                                    'type' => 'treatment',
                                    'date' => $record->vaccination_date ?? $record->created_at,
                                    'title' => 'Treatment',
                                    'icon' => 'notes-medical text-danger',
                                    'content' => $record->treatment_history,
                                ]);
                            }
                            if ($record->milestones) {
                                $events->push([
                                    'type' => 'milestone',
                                    'date' => $record->vaccination_date ?? $record->created_at,
                                    'title' => 'Milestone',
                                    'icon' => 'star text-success',
                                    'content' => $record->milestones,
                                ]);
                            }
                        }
                        $events = $events->sortBy('date');
                    @endphp

                    @foreach ($events as $event)
                        <li class="timeline-item {{ $event['type'] }}">
                            <div class="timeline-date">{{ \Carbon\Carbon::parse($event['date'])->format('M d, Y') }}</div>
                            <div class="timeline-content">
                                <h5><i class="fas fa-{{ $event['icon'] }}"></i> {{ $event['title'] }}</h5>
                                <p>{{ $event['content'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @endif
        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary mt-4"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    @include('user.form-modal', ['pet' => $pet])

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
