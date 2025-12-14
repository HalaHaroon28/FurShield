<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Appointment - Furshield</title>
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
    background: var(--light-gray);
    color: var(--black);
    margin: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

h1, h2, h3, h4, h5 {
    font-family: 'Montserrat', sans-serif;
    font-weight: 600;
}

main {
    flex-grow: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 80px 15px;
}

.card {
    background: var(--white);
    border-radius: var(--radius);
    padding: 30px;
    width: 100%;
    max-width: 600px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    text-align: left;
}

.card-header {
    background: var(--dark-blue);
    color: var(--white);
    font-size: 1.5rem;
    font-weight: 600;
    padding: 15px;
    border-radius: var(--radius) var(--radius) 0 0;
    text-align: center;
}

.form-label {
    font-weight: 500;
}

.form-control, .form-select, textarea {
    border-radius: var(--radius);
    border: 1px solid #d1d5db;
    padding: 12px 15px;
    font-size: 1rem;
    transition: var(--transition);
    margin-bottom: 20px;
}

.form-control:focus, .form-select:focus, textarea:focus {
    border-color: var(--accent-blue);
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.2);
    outline: none;
}

.btn-primary {
    background: var(--accent-blue);
    color: var(--white);
    border: none;
    padding: 12px 25px;
    font-weight: 600;
    border-radius: var(--radius);
    transition: var(--transition);
}

.btn-primary:hover {
    background: var(--dark-blue);
}

.btn-secondary {
    background: #6c757d;
    color: var(--white);
    border: none;
    border-radius: var(--radius);
    padding: 12px 25px;
}

.btn-secondary:hover {
    background: #5a6268;
}

.alert-success {
    border-radius: var(--radius);
    font-weight: 500;
    text-align: center;
}
</style>
</head>
<body>

@include('user.navbar')

<main>
    <div class="card mt-5">
        <div class="card-header">Edit Appointment</div>

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        <form action="{{ route('appointments.update', $appointment->id) }}" method="POST" class="mt-4">
            @csrf
            @method('PUT')

            {{-- Pet --}}
            <div class="mb-3">
                <label for="pet_id" class="form-label">Select Pet</label>
                <select name="pet_id" id="pet_id" class="form-select" required>
                    @foreach($pets as $pet)
                        <option value="{{ $pet->id }}" {{ $appointment->pet_id == $pet->id ? 'selected' : '' }}>
                            {{ $pet->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Vet --}}
            <div class="mb-3">
                <label for="vet_id" class="form-label">Select Veterinarian</label>
                <select name="vet_id" id="vet_id" class="form-select">
                    <option value="">No Preference</option>
                    @foreach($vets as $vet)
                        <option value="{{ $vet->id }}" {{ $appointment->vet_id == $vet->id ? 'selected' : '' }}>
                            {{ $vet->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Date & Time --}}
            <div class="mb-3">
                <label for="appointment_date_time" class="form-label">Date & Time</label>
                <input type="datetime-local" name="appointment_date_time" id="appointment_date_time" class="form-control"
                    value="{{ \Carbon\Carbon::parse($appointment->appointment_date_time)->format('Y-m-d\TH:i') }}" required>
            </div>

            {{-- Notes --}}
            <div class="mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea name="notes" id="notes" rows="3" class="form-control">{{ $appointment->notes }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Appointment</button>
            </div>
        </form>
    </div>
</main>

@include('user.footer')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
