<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    @include('shelters.navbar')
    <main>
        <div class="container mt-4">
            <h2>My Adoption Requests</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Pet Name</th>
                        <th>Owner ID</th>
                        <th>Shelter Email</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                        <tr>
                            <td>{{ $req->id }}</td>
                            <td>{{ $req->pet_name }}</td>
                            <td>{{ $req->pet_owner_id }}</td>
                            <td>{{ $req->shelter_email }}</td>
                            <td>{{ $req->reason }}</td>
                            <td>
                                <span
                                    class="badge 
                                    {{ $req->status == 'pending' ? 'bg-warning' : ($req->status == 'approved' ? 'bg-success' : 'bg-danger') }}">
                                    {{ ucfirst($req->status) }}
                                </span>
                            </td>
                            <td class="d-flex gap-2">
                                <form action="{{ route('adoptions.destroy', $req->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this adoption request?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No adoption requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </main>

</body>

</html>