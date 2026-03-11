<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        try {
            $query = Order::with('items.book');

            if ($status = $request->get('status')) {
                $query->where('status', $status);
            }

            if ($search = $request->get('search')) {
                $query->where('id', 'like', "%{$search}%");
            }

            $orders = $query->orderBy('created_at', 'desc')->paginate(15);

            return response()->json([
                'success' => true,
                'data' => $orders,
                'total_orders' => Order::count()
            ]);
        } catch (\Exception $e) {
            Log::error('Order index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch orders'
            ], 500);
        }
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'items' => 'required|array|min:1',
                'items.*.book_id' => 'required|exists:books,id',
                'items.*.quantity' => 'required|integer|min:1|max:100',
            ]);

            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized - User not found'
                ], 401);
            }

            return DB::transaction(function () use ($validated, $user) {
                $totalQuantity = 0;
                $totalPrice = 0;

                foreach ($validated['items'] as $item) {
                    $book = Book::find($item['book_id']);

                    if (!$book) {
                        throw new \Exception("Book not found: {$item['book_id']}");
                    }

                    if ($book->stock < $item['quantity']) {
                        throw new \Exception("Insufficient stock for: {$book->title}. Available: {$book->stock}");
                    }

                    $totalQuantity += $item['quantity'];
                    $totalPrice += $book->price * $item['quantity'];
                }

                $order = Order::create([
                    'user_id' => $user->_id ?? $user->id,
                    'total_quantity' => $totalQuantity,
                    'total_price' => $totalPrice,
                    'status' => Order::STATUS_PENDING,
                ]);

                foreach ($validated['items'] as $item) {
                    $book = Book::find($item['book_id']);

                    $order->items()->create([
                        'book_id' => $item['book_id'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $book->price,             
                        'subtotal'   => $book->price * $item['quantity'],
                    ]);

                    $book->decrement('stock', $item['quantity']);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Order created successfully',
                    'data' => $order->load('items.book')
                ], 201);
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Order store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show(Order $order): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $order->load('items.book')
            ]);
        } catch (\Exception $e) {
            Log::error('Order show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch order'
            ], 500);
        }
    }

    // NEW: Full update method for editing
    public function update(Request $request, Order $order): JsonResponse
    {
        try {
            $validated = $request->validate([
                'user_id' => 'sometimes|string',
                'status' => 'sometimes|in:pending,processing,completed,shipped,cancelled',
                'total_price' => 'sometimes|numeric|min:0'
            ]);

            $order->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully',
                'data' => $order->fresh()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Order update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order'
            ], 500);
        }
    }

    public function updateStatus(Request $request, Order $order): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status' => 'required|in:pending,processing,completed,shipped'
            ]);

            $order->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'message' => 'Order status updated',
                'data' => $order
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Order update status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order status'
            ], 500);
        }
    }

    // Delete method
    public function destroy(Order $order): JsonResponse
    {
        try {
            // Restore stock before deleting (optional - depends on your business logic)
            // foreach ($order->items as $item) {
            //     Book::find($item->book_id)?->increment('stock', $item->quantity);
            // }

            $order->items()->delete(); // Delete order items first
            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Order deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Order delete error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete order'
            ], 500);
        }
    }
}
