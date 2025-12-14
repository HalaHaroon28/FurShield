<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Products Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('admin.navbar')

    <main>
        <div class="container mt-4">
      
            <div class="d-flex justify-content-between align-items-center">
                <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by name or category" value="{{ request('search') }}">
                    <button type="submit" class="btn btn-dark me-2">Search</button>

                    @if(request('search'))
                        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Clear</a>
                    @endif
                </form>
                <a href="{{ route('admin.products.create') }}" class="btn btn-dark">+ Create Product</a>
            </div>

            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">Products</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($products->count())
                        <table class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th>Description</th>
                                    <th>Stock</th>
                                    <th width="160">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($products as $index => $product)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @if($product->image)
                                                <img src="{{ asset('uploads/' . $product->image) }}" 
                                                     alt="{{ $product->name }}" width="80" height="80"
                                                     style="object-fit:cover; border-radius:8px;">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->category }}</td>
                                        <td>Rs. {{ number_format($product->price) }}</td>
                                        <td>{{ Str::limit($product->description, 60) }}</td>
                                        <td>{{ $product->stockqty }}</td>
                                        <td>
                                            <a href="{{ route('admin.products.edit', $product->id) }}" 
                                               class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No products found.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
