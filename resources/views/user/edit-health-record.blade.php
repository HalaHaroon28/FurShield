<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Health Record - {{ $pet->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            padding-top: 70px;
        }
        .container {
            max-width: 800px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border: none;
            background: #fff;
        }
        .card-header {
            background: #0d6efd;
            color: white;
            font-weight: 600;
            font-size: 1.25rem;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .form-label {
            font-weight: 500;
            color: #495057;
        }
        .form-control, .form-select {
            border-radius: 8px;
            box-shadow: none !important;
            border: 1px solid #ced4da;
        }
        .btn-custom {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
        }
        .btn-success {
            background: #198754;
            border: none;
        }
        .btn-success:hover {
            background: #157347;
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
        }
        .btn-secondary:hover {
            background: #5c636a;
        }
    </style>
</head>
<body>
    @include('user.navbar')

    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit"></i> Edit Health Record for {{ $pet->name }}
            </div>
            <div class="card-body p-4">
                <form action="{{ route('health_records.update', [$pet->id, $record->id]) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="vaccination_name" class="form-label">Vaccination</label>
                        <input type="text" class="form-control" id="vaccination_name" name="vaccination_name" value="{{ old('vaccination_name', $record->vaccination_name) }}">
                    </div>

                    <div class="mb-3">
                        <label for="vaccination_date" class="form-label">Vaccination Date</label>
                        <input type="date" class="form-control" id="vaccination_date" name="vaccination_date" value="{{ old('vaccination_date', $record->vaccination_date ? $record->vaccination_date->format('Y-m-d') : '') }}">
                    </div>

                    <div class="mb-3">
                        <label for="allergies" class="form-label">Allergies</label>
                        <textarea class="form-control" id="allergies" name="allergies" rows="2">{{ old('allergies', $record->allergies) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="illnesses" class="form-label">Illnesses</label>
                        <textarea class="form-control" id="illnesses" name="illnesses" rows="2">{{ old('illnesses', $record->illnesses) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="treatment_history" class="form-label">Treatment History</label>
                        <textarea class="form-control" id="treatment_history" name="treatment_history" rows="3">{{ old('treatment_history', $record->treatment_history) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="milestones" class="form-label">Milestones</label>
                        <textarea class="form-control" id="milestones" name="milestones" rows="2">{{ old('milestones', $record->milestones) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="insurance_policy" class="form-label">Insurance Policy</label>
                        <select class="form-select" id="insurance_policy" name="insurance_policy">
                            <option value="0" {{ !$record->insurance_policy ? 'selected' : '' }}>No</option>
                            <option value="1" {{ $record->insurance_policy ? 'selected' : '' }}>Yes</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('user.pets.show', $pet->id) }}" class="btn btn-secondary btn-custom">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-success btn-custom">
                            <i class="fas fa-check"></i> Update Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('user.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
