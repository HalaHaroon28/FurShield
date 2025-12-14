<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function checkout()
    {
        return view('user.checkout');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'zip_code' => 'required|string|max:10',
            'payment_method' => 'required|string|in:COD',
            'items' => 'required|json',
            'total_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $userId = Auth::id();

            $itemsData = json_decode($request->input('items'), true);

            $order = Order::create([
                'user_id' => $userId,
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'address' => $validatedData['address'],
                'city' => $validatedData['city'],
                'zip_code' => $validatedData['zip_code'],
                'payment_method' => $validatedData['payment_method'],
                'total_price' => $validatedData['total_price'],
                'status' => 'pending',
                'items' => $itemsData,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully!',
                'order_id' => $order->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to place order. ' . $e->getMessage(),
            ], 500);
        }
    }

    public function userOrders()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to view your orders');
        }

        $user = Auth::user();

        Log::info('Fetching orders for user ID: ' . $user->id);

        $orders = $user->orders()->latest()->get();

        Log::info('Found ' . $orders->count() . ' orders for user ID: ' . $user->id);

        if ($orders->isEmpty()) {
            Log::info('No orders found for user ID: ' . $user->id);
        } else {
            Log::info('First order details:', $orders->first()->toArray());
        }

        return view('user.orders', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Auth::user()->orders()->findOrFail($id);

        return view('user.order-detail', compact('order'));
    }

    public function index()
    {
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders', compact('orders'));
    }


    public function accept(Order $order)
    {
        $order->status = 'Accepted';
        $order->save();

        // Send email to customer
        $customerEmail = $order->email;
        $customerName = $order->name;
        $subject = "Your Order #{$order->id} Has Been Accepted!";
        $messageBody = "Hello {$customerName},\n\n";
        $messageBody .= "Good news! Your order (Order ID: {$order->id}) has been accepted by our team.\n";
        $messageBody .= "Order Details:\n";
        $messageBody .= "Total Price: {$order->total_price}\n";
        $messageBody .= "Payment Method: {$order->payment_method}\n\n";
        $messageBody .= "Thank you for shopping with us!\nBest regards,\nPet Care Team";

        Mail::raw($messageBody, function ($message) use ($customerEmail, $subject) {
            $message->to($customerEmail)
                ->subject($subject);
        });

        return redirect()->route('admin.orders.index')->with('success', 'Order accepted and email sent successfully!');
    }

    public function reject(Order $order)
    {
        $order->status = 'Rejected';
        $order->save();

        // Send email to customer
        $customerEmail = $order->email;
        $customerName = $order->name;
        $subject = "Your Order #{$order->id} Has Been Rejected";
        $messageBody = "Hello {$customerName},\n\n";
        $messageBody .= "We are sorry to inform you that your order (Order ID: {$order->id}) has been rejected.\n";
        $messageBody .= "You may contact us for further assistance or try placing a new order.\n\n";
        $messageBody .= "Order Details:\n";
        $messageBody .= "Total Price: {$order->total_price}\n";
        $messageBody .= "Payment Method: {$order->payment_method}\n\n";
        $messageBody .= "Thank you for understanding.\nBest regards,\nPet Care Team";

        Mail::raw($messageBody, function ($message) use ($customerEmail, $subject) {
            $message->to($customerEmail)
                ->subject($subject);
        });

        return redirect()->route('admin.orders.index')->with('success', 'Order rejected and email sent successfully!');
    }
}
