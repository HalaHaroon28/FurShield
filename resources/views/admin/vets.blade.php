<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veterinarian Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('admin.navbar')
    <main>
        <div class="container">
            <div class="row">

                <div class="d-flex justify-content-between align-items-center p-0 mt-3">
                    <form action="{{ route('admin.vets') }}" method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2"
                            placeholder="Search by name or specialization" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-dark me-2">Search</button>

                        @if(request('search'))
                            <a href="{{ route('admin.vets') }}" class="btn btn-secondary">Clear</a>
                        @endif
                    </form>
                </div>


                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4 class="h4">Veterinarians</h4>
                    </div>

                    <div class="card-body shadow-lg">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact No</th>
                                        <th>Specialization</th>
                                        <th>Experience</th>
                                        <th>Time Slots</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($vets as $vet)
                                        <tr>
                                            <td>{{ $vet->id }}</td>
                                            <td>{{ $vet->name }}</td>
                                            <td>{{ $vet->email }}</td>
                                            <td>{{ $vet->contact_no }}</td>
                                            <td>{{ $vet->specialization }}</td>
                                            <td>{{ $vet->experience }} Years</td>
                                            <td>{{ $vet->time_slots }}</td>
                                            <td>{{ $vet->status }}</td>
                                            <td>
                                                <form action="{{ route('vets.destroy', $vet->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Delete this vet?')">Delete</button>
                                                </form>
                                                <br> <br>
                                                <button class="btn btn-sm btn-dark" data-bs-toggle="modal"
                                                    data-bs-target="#statusModal{{ $vet->id }}">
                                                    Change Status
                                                </button>

                                                <div class="modal fade" id="statusModal{{ $vet->id }}" tabindex="-1"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <form action="{{ route('admin.vets.updateStatus', $vet->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PUT')
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Change Status for
                                                                        {{ $vet->name }}</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <select name="status" class="form-select" required>
                                                                        <option value="pending" {{ $vet->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                        <option value="accepted" {{ $vet->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                                        <option value="rejected" {{ $vet->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                                    </select>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit"
                                                                        class="btn btn-success">Save</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                            </td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center">No veterinarian profiles found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>