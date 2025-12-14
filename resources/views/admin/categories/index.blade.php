<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('admin.navbar')

    <main>
        <div class="container mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by category name" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-dark me-2">Search</button>

                    @if(request('search'))
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Clear</a>
                    @endif
                </form>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-dark">+ Create Category</a>
            </div>

            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">Categories</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($categories->count())
                        <table class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Category Name</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                    <th width="160">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $index => $category)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $category->category_name }}</td>
                                        <td>{{ $category->created_at ? $category->created_at->format('d M Y, h:i A') : '—' }}</td>
                                        <td>{{ $category->updated_at ? $category->updated_at->format('d M Y, h:i A') : '—' }}</td>
                                        <td>
                                            <a href="{{ route('admin.categories.edit', $category->id) }}" 
                                               class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('admin.categories.destroy', $category->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this category?');">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No categories found.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
