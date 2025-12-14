<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Adoptable Pets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('admin.navbar')

    <main>
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <form action="{{ route('admin.shelterpets') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by name, breed or description" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-dark me-2">Search</button>

                    @if(request('search'))
                        <a href="{{ route('admin.shelterpets') }}" class="btn btn-secondary">Clear</a>
                    @endif
                </form>

            </div>

            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">Adoptable Pets</h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($pets->count())
                        <table class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Breed</th>
                                    <th>Age</th>
                                    <th>Health</th>
                                    <th>Description</th>
                            </thead>
                            <tbody>
                                @foreach($pets as $index => $pet)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($pet->image)
                                                <img src="{{ asset($pet->image) }}" alt="Pet Image" width="90" height="100"
                                                    style="object-fit:cover; border-radius:8px;">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $pet->name }}</strong></td>
                                        <td>{{ $pet->breed }}</td>
                                        <td>{{ $pet->age }}</td>
                                        <td>{{ $pet->health_status ?? 'N/A' }}</td>
                                        <td>{{ Str::limit($pet->description, 60) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No pets found.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>

</html>