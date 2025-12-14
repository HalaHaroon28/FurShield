<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Image Upload Crud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    @include('admin.navbar');
    <main>
        <div class="container">
            <div class="row">
                <div class="d-flex justify-content-end p-0">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-dark">View</a>
                </div>
                <div class="card p-0 mt-3">
                    <div class="card-header bg-dark text-white">
                        <h4 class="h4">Create Product</h4>
                    </div>

                    <div class="card-body shadow-lg">
                        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                            </div>

                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <input type="text" class="form-control" name="category" id="category" placeholder="category">
                            </div>

                            <div class="mb-3">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" class="form-control" name="price" id="price" placeholder="Price">
                            </div>

                            <div class="mb-3">
                                <label for="stockqty" class="form-label">Description</label>
                                <input type="text" class="form-control" name="description" id="description"
                                    placeholder="Description">
                            </div>


                            <div class="mb-3">
                                <label for="description" class="form-label">Stock Quantity</label>
                                <input type="number" class="form-control" name="stockqty" id="stockqty"
                                    placeholder="Stock Quantity">
                            </div>

                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control" name="image" id="image">
                            </div>

                            <button class="btn btn-dark">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>