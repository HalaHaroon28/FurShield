<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pets Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
@include('shelters.navbar')
<main>

    <body class="p-4">
        <div class="container">
            <h1 class="mb-4">Pets Table</h1>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Species</th>
                        <th>Breed</th>
                        <th>Age</th>
                        <th>Owner ID</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pets as $pet)
                        <tr>
                            <td>{{ $pet->id }}</td>
                            <td>{{ $pet->name }}</td>
                            <td>{{ $pet->species }}</td>
                            <td>{{ $pet->breed }}</td>
                            <td>{{ $pet->age }}</td>
                            <td>{{ $pet->user_id }}</td>
                            <td>
                                @if($pet->image)
                                    <img src="{{ asset('uploads/' . $pet->image) }}" alt="{{ $pet->name }}" width="80"
                                        height="80" style="object-fit: cover; border-radius:5px;">
                                @else
                                    <img src="{{ asset('images/default-pet.jpg') }}" alt="Default Pet" width="80" height="80"
                                        style="object-fit: cover; border-radius:5px;">
                                @endif
                            </td>


                            <td>
                                <a href="{{ route('adoptions.create', $pet->id) }}" class="btn btn-secondary btn-sm">
                                    Adopt Now
                                </a>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No pets found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </body>
</main>

</html>