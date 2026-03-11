<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $totalBooks = Book::count();
        $totalOrders = Order::count();

        // Revenue from completed orders
        $revenue = Order::where('status', 'completed')->sum('total_price');

        // Growth calculation (comparing full calendar months)
        $now = Carbon::now();
        $startOfThisMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth   = $startOfThisMonth->copy()->subSecond();
        $startOfTwoMonthsAgo = $startOfLastMonth->copy()->subMonth();
        $endOfTwoMonthsAgo   = $startOfLastMonth->copy()->subSecond();

        $lastMonthOrders = Order::whereBetween('created_at', [
            $startOfLastMonth, $endOfLastMonth
        ])->count();

        $previousMonthOrders = Order::whereBetween('created_at', [
            $startOfTwoMonthsAgo, $endOfTwoMonthsAgo
        ])->count();

        $growth = $previousMonthOrders > 0
            ? round((($lastMonthOrders - $previousMonthOrders) / $previousMonthOrders) * 100)
            : ($lastMonthOrders > 0 ? 100 : 0);

        // Recent orders with book details
        $recentOrders = Order::orderBy('created_at', 'desc')->limit(5)->get();
        $recentOrders->transform(function ($order) {
            $order->items = collect($order->items)->map(function ($item) {
                $item['book'] = Book::find($item['book_id']);
                return $item;
            });
            return $order;
        });

        // Low stock books
        $lowStockBooks = Book::where('stock', '<', 20)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_books'     => $totalBooks,
                'total_orders'    => $totalOrders,
                'revenue'         => $revenue,
                'growth'          => $growth,
                'recent_orders'   => $recentOrders,
                'low_stock_books' => $lowStockBooks,
            ],
        ]);
    }
}