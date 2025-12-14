<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Adoption Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            background-color: var(--light-gray);
            color: var(--black);
            padding-top: 80px;
        }
        h1 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        .page-header {
            background-color: var(--white);
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .page-title {
            font-size: 2rem;
            color: var(--dark-blue);
            margin: 0;
        }
        .card {
            border: none;
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        .table thead th {
            background-color: var(--light-gray);
            color: var(--dark-blue);
            font-weight: 600;
            border: none;
            padding: 15px;
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
        }
        .table tbody tr {
            border-bottom: 1px solid #eee;
        }
        .badge {
            padding: 6px 10px;
            font-weight: 500;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        .empty-state i {
            color: #ddd;
            font-size: 4rem;
            margin-bottom: 20px;
        }
        .empty-state h4 {
            color: #777;
            margin-bottom: 15px;
        }
        .empty-state p {
            color: #999;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    @include('user.navbar')

    <div class="container mt-5">
        <h1 class="mb-4">My Adoption Requests</h1>

        @if($requests->count() > 0)
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Request ID</th>
                                <th>Pet</th>
                                <th>Reason</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                                <tr>
                                    <td>#{{ $req->id }}</td>
                                    <td>{{ $req->pet_name }}</td>
                                    <td>{{ $req->reason ?? 'N/A' }}</td>
                                    <td>{{ $req->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @switch($req->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                                @break
                                            @case('approved')
                                                <span class="badge bg-success">Approved</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $req->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#updateStatusModal{{ $req->id }}">
                                            Update
                                        </button>

                                        <!-- Modal -->
                                        <div class="modal fade" id="updateStatusModal{{ $req->id }}" tabindex="-1" aria-labelledby="updateStatusLabel{{ $req->id }}" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('adoptions.updateStatus', $req->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="updateStatusLabel{{ $req->id }}">Update Request Status</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p><strong>Pet:</strong> {{ $req->pet_name }}</p>
                                                            <p><strong>Reason:</strong> {{ $req->reason ?? 'N/A' }}</p>

                                                            <div class="mb-3">
                                                                <label for="status" class="form-label">Select Status</label>
                                                                <select name="status" class="form-select" required>
                                                                    <option value="approved" {{ $req->status=='approved' ? 'selected' : '' }}>Approve</option>
                                                                    <option value="rejected" {{ $req->status=='rejected' ? 'selected' : '' }}>Reject</option>
                                                                    <option value="pending" {{ $req->status=='pending' ? 'selected' : '' }}>Pending</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="card text-center p-5">
                <i class="fas fa-paw fa-3x mb-3 text-muted"></i>
                <h4>No adoption requests yet</h4>
                <p>Browse pets and submit an adoption request!</p>
                <a href="{{ url('/pets') }}" class="btn btn-primary"><i class="fas fa-dog me-2"></i> View Pets</a>
            </div>
        @endif
    </div>

    @include('user.footer')
    <div class="copyright">
        <div class="container">
            &copy; {{ date('Y') }} Pet Care. All Rights Reserved.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
