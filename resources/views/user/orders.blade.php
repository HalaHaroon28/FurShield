<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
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
        
        h1, h2, h3, h4, h5 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        
        .page-header {
            background-color: var(--white);
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }
        
        .page-title {
            font-size: 2rem;
            color: var(--dark-blue);
            margin: 0;
        }
        
        .card {
            border: none;
            border-radius: var(--radius);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .table {
            margin-bottom: 0;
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
        
        .table tbody tr:last-child {
            border-bottom: none;
        }
        
        .badge {
            padding: 6px 10px;
            font-weight: 500;
        }
        
        .btn {
            border-radius: var(--radius);
            padding: 8px 16px;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .btn-outline-primary {
            color: var(--accent-blue);
            border-color: var(--accent-blue);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--accent-blue);
            color: var(--white);
        }
        
        .btn-primary {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
        }
        
        .btn-primary:hover {
            background-color: var(--dark-blue);
            border-color: var(--dark-blue);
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
        
        ul.item-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        ul.item-list li {
            font-size: 0.9rem;
            color: #555;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    @include('user.navbar')
    
    <div class="page-header">
        <div class="container">
            <h1 class="page-title">My Orders</h1>
        </div>
    </div>
    
    <div class="container">
        @if($orders->count() > 0)
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <span class="fw-bold">#{{ $order->id }}</span>
                                    </td>
                                    <td>
                                        {{ $order->created_at->format('M d, Y') }}
                                    </td>
                                    <td>
                                        @if(is_array($order->items) && count($order->items) > 0)
                                            <ul class="item-list">
                                                @foreach($order->items as $item)
                                                    <li>{{ $item['name'] }} (x{{ $item['quantity'] }})</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="small text-muted">No items found</div>
                                        @endif
                                    </td>
                                    <td>Rs. {{ number_format($order->total_price, 2) }}</td>
                                    <td>
                                        @switch($order->status)
                                            @case('pending')
                                                <span class="badge bg-warning text-dark">Pending</span>
                                                @break
                                            @case('processing')
                                                <span class="badge bg-info">Processing</span>
                                                @break
                                            @case('shipped')
                                                <span class="badge bg-primary">Shipped</span>
                                                @break
                                            @case('delivered')
                                                <span class="badge bg-success">Delivered</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Cancelled</span>
                                                @break
                                            @case('rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                                @break
                                            @case('accepted')
                                                <span class="badge bg-success">Accepted</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $order->status }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="card empty-state">
                <div class="card-body">
                    <i class="fas fa-shopping-basket"></i>
                    <h4>You haven't placed any orders yet</h4>
                    <p>Browse our products and place your first order!</p>
                    <a href="{{ url('/products') }}" class="btn btn-primary">
                        <i class="fas fa-shopping-cart me-2"></i> Shop Now
                    </a>
                </div>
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