<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

//use Illuminate\Support\Facades\Notification;
class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'delivery_location' => 'required|string|max:255',
            'payment_method' => 'required|in:wallet,cash',
            'payment_info' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|integer|distinct|exists:books,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.borrow_days' => 'required|integer|min:1|max:30',
        ]);

        DB::beginTransaction();

        try {
            $user = User::where('id', $request->user()->id)->lockForUpdate()->first();

            if ($validatedData['payment_method'] === 'cash') {
                if (!$user->can_pay_cash) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'Cash payment is disabled for your account. Please use wallet.',
                    ], 403);
                }

                $hasUnpaidCashOrder = Order::where('user_id', $user->id)
                    ->where('payment_method', 'cash')
                    ->where('payment_status', 'unpaid')
                    ->where('status', '!=', 'cancelled')
                    ->exists();

                if ($hasUnpaidCashOrder) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'You have an existing unpaid cash order. Please complete or cancel it before placing a new cash order.',
                    ], 422);
                }

                $totalCopies = collect($validatedData['items'])->sum('quantity');

                if ($totalCopies > 3) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'Cash orders are limited to a maximum of 3 books.',
                    ], 422);
                }
            }

            $totalPrice = 0;
            $orderItems = [];

            foreach ($validatedData['items'] as $item) {
                $book = Book::where('id', $item['book_id'])->lockForUpdate()->first();

                if (!$book || $book->quantity < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => $book
                            ? "Not enough quantity for book: {$book->title}."
                            : 'Requested book is not available.',
                    ], 422);
                }

                $unitPrice = $book->price;
                $totalPrice += $unitPrice * $item['quantity'] * $item['borrow_days'];

                $orderItems[] = new OrderItem([
                    'book_id' => $book->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'borrow_days' => $item['borrow_days'],
                    'return_date' => null,
                ]);

                $book->decrement('quantity', $item['quantity']);
            }

            if ($validatedData['payment_method'] === 'wallet') {
                if ($user->wallet_balance < $totalPrice) {
                    DB::rollBack();
                    return response()->json([
                        'status' => false,
                        'message' => 'Insufficient wallet balance.',
                    ], 422);
                }

                $user->decrement('wallet_balance', $totalPrice);
                $paymentStatus = 'paid';
                $paymentDeadline = null;
            } else {
                $paymentStatus = 'unpaid';
                $paymentDeadline = now()->addHours(24);
            }

            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'payment_method' => $validatedData['payment_method'],
                'payment_status' => $paymentStatus,
                'payment_deadline' => $paymentDeadline,
                'delivery_location' => $validatedData['delivery_location'],
                'payment_info' => $validatedData['payment_info'] ?? null,
                'total_price' => $totalPrice,
            ]);

            foreach ($orderItems as $orderItem) {
                $orderItem->order_id = $order->id;
                $orderItem->save();
            }

            $owners = User::where('role', 'owner')->get();
            foreach ($owners as $owner) {
               Notification::create([
               'user_id' => $owner->id,
               'title' => 'New Order Received',
               'body' => "Order #{$order->id} has been placed by {$user->name}.",
               'type' => 'new_order',
               'is_read' => false,
              ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Order placed successfully.',
                'data' => $order->load('items.book'),
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Order::query()->with('items.book');

        if($user->role !== 'owner') {
            $query->where('user_id', $user->id);
        }else {
            $query->with('user');
        }

        if( $request->filled('status')) {
            $query->where('status', $request->status);
        }

        if( $request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if( $request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $orders = $query->latest()->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Orders retrieved successfully.',
            'data' => $orders,
        ], 200);
    }


    public function show(Request $request , Order $order)
    {
        $user = $request->user();

        //IDOR
        if ($user->role !== 'owner' && $order->user_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'You do not have permission to view this order.',
            ], 403);
        }

        $order->load('items.book', 'user');

        return response()->json([
            'status' => true,
            'message' => 'Order retrieved successfully.',
            'data' => $order,
        ], 200);
    }


    public function updateStatus(Request $request, Order $order)
    {
        $validatedData = $request->validate([
        'status' => 'sometimes|in:preparing,sent,received',
        'payment_status' => 'sometimes|in:unpaid,paid',
        ]);

        if ($order->status === 'cancelled') {
            return response()->json([
            'status' => false,
            'message' => 'Cannot update a cancelled order.',
            ], 422);
        }
 
        if ($order->status === 'received' && $request->filled('status') && $request->status !== 'received') {
            return response()->json([
            'status' => false,
            'message' => 'Cannot revert the status of a received order.',
            ], 422);
        }

        DB::beginTransaction();

      try {
            $wasReceived = ($order->status === 'received');

          $order->update($validatedData);

          if ($order->status === 'received' && !$wasReceived) {
            $order->load('items');

            foreach ($order->items as $item) {
                $item->update([
                    'return_date' => now()->addDays($item->borrow_days),
                ]);
            }
          }

            if ($request->filled('status')) {
              Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Order Status Updated',
                'body' => "Your order #{$order->id} status has been updated to {$order->status}.",
                'type' => 'order_status',
                'is_read' => false,
                ]);
            }  
  
          DB::commit();

          return response()->json([
            'status' => true,
            'message' => 'Order updated successfully.',
            'data' => $order->fresh()->load(['items.book', 'user']),
            ], 200);
           } catch (\Throwable $e) {
          DB::rollBack();
         throw $e;
        }
    }


    public function cancel(Request $request, Order $order)
{
    $user = $request->user();

    if ($user->role !== 'owner' && $order->user_id !== $user->id) {
        return response()->json([
            'status' => false,
            'message' => 'You do not have permission to cancel this order.',
        ], 403);
    }

    if ($order->status === 'cancelled') {
        return response()->json([
            'status' => false,
            'message' => 'Order is already cancelled.',
        ], 422);
    }

    if ($order->status === 'received') {
        return response()->json([
            'status' => false,
            'message' => 'Cannot cancel a received order.',
        ], 422);
    }

    if ($user->role !== 'owner' && $order->status !== 'pending') {
        return response()->json([
            'status' => false,
            'message' => 'You can only cancel pending orders.',
        ], 422);
    }

    DB::beginTransaction();

    try {
        $order = Order::where('id', $order->id)->lockForUpdate()->first();

        if ($order->status === 'cancelled') {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Order is already cancelled.',
            ], 422);
        }

        $order->load('items');

        foreach ($order->items as $item) {
            $book = Book::withTrashed()->where('id', $item->book_id)->lockForUpdate()->first();
            if ($book) {
                $book->increment('quantity', $item->quantity);
            }
        }

        $orderUser = User::where('id', $order->user_id)->lockForUpdate()->first();

        if ($order->payment_method === 'wallet' && $order->payment_status === 'paid') {
            $orderUser->increment('wallet_balance', $order->total_price);
        }

        if ($user->role === 'owner' && $order->payment_method === 'cash' && $order->payment_status === 'unpaid') {
            $orderUser->increment('cash_strikes');

            if ($orderUser->fresh()->cash_strikes >= 2) {
                $orderUser->update(['can_pay_cash' => false]);
            }
        }

        $order->update(['status' => 'cancelled']);

        if ($user->role === 'owner') {
           Notification::create([
           'user_id' => $order->user_id,
           'title' => 'Order Cancelled',
           'body' => "Your order #{$order->id} has been cancelled by the library.",
           'type' => 'order_status',
           'is_read' => false,
          ]);
           } else {
            $owners = User::where('role', 'owner')->get();
              foreach ($owners as $owner) {
               Notification::create([
                'user_id' => $owner->id,
                'title' => 'Order Cancelled',
                'body' => "Order #{$order->id} has been cancelled by {$user->name}.",
                'type' => 'order_status',
                'is_read' => false,
        ]);
    }
}

        DB::commit();

        return response()->json([
            'status' => true,
            'message' => 'Order cancelled successfully.',
            'data' => $order->fresh()->load(['items.book', 'user']),
        ], 200);
    } catch (\Throwable $e) {
        DB::rollBack();
        throw $e;
    }
}
}