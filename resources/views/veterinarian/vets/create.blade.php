<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>


    @include('veterinarian.navbar')

    <main>

        <div class="container mt-3">
            <div class="row">

                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4 class="h4" style="text-align: center">Register As A Veterinarian</h4>
                    </div>
                    
                     <div class="card-body shadow-lg">
                    <form action="{{ route('vets.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name', $vet->name ?? '') }}"
                                class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $vet->email ?? '') }}"
                                class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contact No</label>
                            <input type="text" name="contact_no" value="{{ old('contact_no', $vet->contact_no ?? '') }}"
                                class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" value="{{ old('age', $vet->age ?? '') }}"
                                class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control">
                                <option value="">Select</option>
                                <option value="Male" {{ old('gender', $vet->gender ?? '') == 'Male' ? 'selected' : '' }}>
                                    Male</option>
                                <option value="Female" {{ old('gender', $vet->gender ?? '') == 'Female' ? 'selected' : '' }}>Female
                                </option>
                                <option value="Other" {{ old('gender', $vet->gender ?? '') == 'Other' ? 'selected' : '' }}>Other
                                </option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Specialization</label>
                            <input type="text" name="specialization"
                                value="{{ old('specialization', $vet->specialization ?? '') }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Experience (years)</label>
                            <input type="number" name="experience"
                                value="{{ old('experience', $vet->experience ?? '') }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Time Slots</label>
                            <input type="text" name="time_slots" value="{{ old('time_slots', $vet->time_slots ?? '') }}"
                                class="form-control">
                        </div>

                        <button type="submit" class="btn btn-success">Save</button>
                    </form>
                     </div>
                </div>
            </div>
        </div>
    </main>

</body>

</html>