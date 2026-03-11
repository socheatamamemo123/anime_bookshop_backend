<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class BookController extends Controller
{
    /**
     * GET /api/books
     * All books
     */
    public function index(): JsonResponse
    {
        try {
            $books = Book::orderBy('created_at', 'desc')->get();
            return response()->json(['success' => true, 'data' => $books]);
        } catch (\Exception $e) {
            Log::error('Book index error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch books'], 500);
        }
    }

    /**
     * GET /api/books/core-anime
     * Anime list from Core System for admin dropdown
     */
    public function getCoreAnime(): JsonResponse
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.core_system.key'),
            ])->timeout(10)->get(config('services.core_system.url') . '/api/anime');

            if (!$response->successful()) {
                return response()->json(['success' => false, 'message' => 'Cannot fetch anime from Core System'], 502);
            }

            return response()->json(['success' => true, 'data' => $response->json()]);
        } catch (\Exception $e) {
            Log::error('Core anime fetch error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Core System connection failed'], 503);
        }
    }

    /**
     * GET /api/books/core-anime/{id}
     * Single anime details from Core System
     */
    public function getCoreAnimeDetails($id): JsonResponse
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.core_system.key'),
            ])->timeout(10)->get(config('services.core_system.url') . '/api/anime/' . $id);

            if (!$response->successful()) {
                return response()->json(['success' => false, 'message' => 'Anime not found in Core System'], 404);
            }

            return response()->json(['success' => true, 'data' => $response->json()]);
        } catch (\Exception $e) {
            Log::error('Core anime details error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch anime details'], 500);
        }
    }

    /**
     * POST /api/books
     * Create a book — hybrid: from Core anime OR manual entry
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $isManual = $request->boolean('is_manual');

            $rules = [
                'is_manual'        => 'nullable|boolean',
                'price'            => 'required|numeric|min:0',
                'stock'            => 'required|integer|min:0|max:10000',
                'volume'           => 'nullable|integer|min:1',
                'category'         => 'nullable|string',
                'author_name'      => 'nullable|string',
                'is_winner'        => 'nullable|boolean',
                'is_bestseller'    => 'nullable|boolean',
                'in_newyear_promo' => 'nullable|boolean',
            ];

            if ($isManual) {
                $rules['title']       = 'required|string|max:255';
                $rules['cover_image'] = 'nullable|string';
                $rules['description'] = 'nullable|string';
            } else {
                $rules['anime_id'] = 'required|integer|min:1';
            }

            $data = $request->validate($rules);

            // Boolean defaults
            $data['is_winner']        = $data['is_winner']        ?? false;
            $data['is_bestseller']    = $data['is_bestseller']    ?? false;
            $data['in_newyear_promo'] = $data['in_newyear_promo'] ?? false;

            if ($isManual) {
                // Manual entry — no Core API call
                $data['anime_id']    = null;
                $data['author_name'] = $data['author_name'] ?? 'Unknown Author';
                $data['category']    = $data['category']    ?? 'General';
                $data['cover_image'] = $data['cover_image'] ?? null;
                $data['description'] = $data['description'] ?? 'No description available';
            } else {
                // Core anime — check duplicate
                $existing = Book::where('anime_id', $data['anime_id'])
                    ->when(!empty($data['volume']), fn($q) => $q->where('volume', $data['volume']))
                    ->first();

                if ($existing) {
                    return response()->json([
                        'success' => false,
                        'message' => 'A book for this anime' . (!empty($data['volume']) ? ' and volume' : '') . ' already exists.',
                        'data'    => $existing,
                    ], 409);
                }

                // Fetch from Core
                $coreResponse = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.core_system.key'),
                ])->timeout(10)->get(config('services.core_system.url') . '/api/anime/' . $data['anime_id']);

                if (!$coreResponse->successful() || empty($coreResponse->json()['title'])) {
                    return response()->json(['success' => false, 'message' => 'Could not fetch anime details from Core System.'], 422);
                }

                $anime = $coreResponse->json();

                $data['title']       = $anime['title'];
                $data['cover_image'] = $data['cover_image'] ?? $anime['image_url']    ?? null;
                $data['description'] = $data['description'] ?? $anime['description']  ?? 'No description available';
                $data['author_name'] = $data['author_name'] ?? $anime['author']       ?? 'Unknown Author';
                $data['category']    = $data['category']    ?? $anime['genres']       ?? 'General';
            }

            $book = Book::create($data);

            return response()->json(['success' => true, 'message' => 'Book created successfully', 'data' => $book], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Book store error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to create book: ' . $e->getMessage()], 500);
        }
    }

    /**
     * GET /api/books/{id}
     */
    public function show(string $id): JsonResponse
    {
        try {
            $book = Book::find($id);
            if (!$book) {
                return response()->json(['success' => false, 'message' => 'Book not found'], 404);
            }
            return response()->json(['success' => true, 'data' => $book]);
        } catch (\Exception $e) {
            Log::error('Book show error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch book'], 500);
        }
    }

    /**
     * PUT /api/books/{id}
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $book = Book::find($id);
            if (!$book) {
                return response()->json(['success' => false, 'message' => 'Book not found'], 404);
            }

            $data = $request->validate([
                'price'            => 'sometimes|required|numeric|min:0',
                'stock'            => 'sometimes|required|integer|min:0|max:10000',
                'volume'           => 'nullable|integer|min:1',
                'category'         => 'nullable|string',
                'author_name'      => 'nullable|string',
                'cover_image'      => 'nullable|string',
                'description'      => 'nullable|string',
                'is_winner'        => 'nullable|boolean',
                'is_bestseller'    => 'nullable|boolean',
                'in_newyear_promo' => 'nullable|boolean',
            ]);

            $book->update($data);

            return response()->json(['success' => true, 'message' => 'Book updated successfully', 'data' => $book->fresh()]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            Log::error('Book update error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update book'], 500);
        }
    }

    /**
     * DELETE /api/books/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $book = Book::find($id);
            if (!$book) {
                return response()->json(['success' => false, 'message' => 'Book not found'], 404);
            }
            $book->delete();
            return response()->json(['success' => true, 'message' => 'Book deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Book delete error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete book'], 500);
        }
    }

    // ═══════════════════════════════════════════════════════════
    // FEATURED ENDPOINTS
    // ═══════════════════════════════════════════════════════════

    /**
     * GET /api/books/featured/bestsellers
     */
    public function bestsellers(): JsonResponse
    {
        try {
            $books = Book::where('is_bestseller', true)->where('stock', '>', 0)->take(10)->get();
            if ($books->isEmpty()) {
                $books = Book::where('stock', '>', 0)->orderBy('created_at', 'desc')->take(10)->get();
            }
            return response()->json(['success' => true, 'data' => $books]);
        } catch (\Exception $e) {
            Log::error('Bestsellers error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch bestsellers'], 500);
        }
    }

    /**
     * GET /api/books/featured/winners
     */
    public function winners(): JsonResponse
    {
        try {
            $books = Book::where('is_winner', true)->where('stock', '>', 0)->get();
            return response()->json(['success' => true, 'data' => $books]);
        } catch (\Exception $e) {
            Log::error('Winners error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch winners'], 500);
        }
    }

    /**
     * GET /api/books/featured/new-arrivals
     */
    public function newArrivals(): JsonResponse
    {
        try {
            $books = Book::where('created_at', '>=', now()->subDays(30))
                ->where('stock', '>', 0)
                ->orderBy('created_at', 'desc')
                ->take(15)
                ->get();

            if ($books->isEmpty()) {
                $books = Book::where('stock', '>', 0)->orderBy('created_at', 'desc')->take(15)->get();
            }

            return response()->json(['success' => true, 'data' => $books]);
        } catch (\Exception $e) {
            Log::error('New arrivals error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch new arrivals'], 500);
        }
    }

    /**
     * GET /api/books/featured
     * All featured groups in one call
     */
    public function featured(): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'bestsellers'  => Book::where('is_bestseller', true)->where('stock', '>', 0)->take(10)->get(),
                    'winners'      => Book::where('is_winner', true)->where('stock', '>', 0)->take(4)->get(),
                    'new_arrivals' => Book::where('created_at', '>=', now()->subDays(30))->where('stock', '>', 0)->orderBy('created_at', 'desc')->take(15)->get(),
                ],
            ]);
        } catch (\Exception $e) {
            Log::error('Featured books error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch featured books'], 500);
        }
    }

    public function uploadCover(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'cover' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048'
            ]);

            $path = $request->file('cover')->store('covers', 'public');

            return response()->json([
                'success' => true,
                'url'     => asset('storage/' . $path),
            ]);
        } catch (\Exception $e) {
            Log::error('Cover upload error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}