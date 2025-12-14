<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    @include('admin.navbar')

    <main>
        <div class="container mt-4">
            <div class="card mt-3 shadow-lg">
                <div class="card-header bg-dark text-white">
                    <h4 class="h4 mb-0">Orders</h4>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($orders->count())
                        <table class="table table-bordered table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Id</th>
                                    <th>Customer Name</th>
                                    <th>Address</th>
                                    <th>Payment Method</th>
                                    <th>Total Price</th>
                                    <th>Status</th>
                                    <th width="160">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $index => $order)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $order->name }}</td>
                                        <td>{{ $order->address }}, {{ $order->city }} {{ $order->zip_code }}</td>
                                        <td>{{ $order->payment_method }}</td>
                                        <td>Rs. {{ number_format($order->total_price, 2) }}</td>
                                        <td>
                                            @if($order->status == 'pending')
                                                <span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span>
                                            @elseif($order->status == 'Accepted')
                                                <span class="badge bg-success">{{ ucfirst($order->status) }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ ucfirst($order->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($order->status == 'pending')
                                                <button type="button" class="btn btn-success btn-sm me-2" data-bs-toggle="modal"
                                                    data-bs-target="#orderModal" data-order-id="{{ $order->id }}" data-action="accept">
                                                    Accept
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#orderModal" data-order-id="{{ $order->id }}" data-action="reject">
                                                    Reject
                                                </button>
                                            @else
                                                <span class="badge bg-secondary">Action Taken</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No orders found.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <div class="modal fade" id="orderModal" tabindex="-1" aria-labelledby="orderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="orderModalLabel">Confirm Order Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to <span id="modalActionText"></span> this order?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="orderForm" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary" id="modalConfirmBtn"></button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var orderModal = document.getElementById('orderModal');
            orderModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var orderId = button.getAttribute('data-order-id');
                var action = button.getAttribute('data-action');
                
                var modalTitle = orderModal.querySelector('.modal-title');
                var modalBodyText = orderModal.querySelector('#modalActionText');
                var modalConfirmBtn = orderModal.querySelector('#modalConfirmBtn');
                var orderForm = document.getElementById('orderForm');

                if (action === 'accept') {
                    modalTitle.textContent = 'Accept Order';
                    modalBodyText.textContent = 'accept';
                    modalConfirmBtn.textContent = 'Accept Order';
                    modalConfirmBtn.className = 'btn btn-success';
                    orderForm.action = `/admin/orders/${orderId}/accept`;
                } else if (action === 'reject') {
                    modalTitle.textContent = 'Reject Order';
                    modalBodyText.textContent = 'reject';
                    modalConfirmBtn.textContent = 'Reject Order';
                    modalConfirmBtn.className = 'btn btn-danger';
                    orderForm.action = `/admin/orders/${orderId}/reject`;
                }
            });
        });
    </script>
</body>
</html>