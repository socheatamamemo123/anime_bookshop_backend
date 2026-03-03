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
     * Display a listing of books
     */
    public function index(): JsonResponse
    {
        try {
            $books = Book::orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $books
            ]);
        } catch (\Exception $e) {
            Log::error('Book index error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch books'
            ], 500);
        }
    }

    /**
     * Get anime list from Core for admin dropdown
     */
    public function getCoreAnime(): JsonResponse
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.core_system.key'),
            ])->timeout(10)->get(config('services.core_system.url') . '/api/anime');

            if (!$response->successful()) {
                Log::error('Core System fetch failed: ' . $response->status());
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot fetch anime from Core System'
                ], 502);
            }

            return response()->json([
                'success' => true,
                'data' => $response->json()
            ]);
        } catch (\Exception $e) {
            Log::error('Core anime fetch error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Core System connection failed'
            ], 503);
        }
    }

    /**
     * Get single anime details from Core
     */
    public function getCoreAnimeDetails($id): JsonResponse
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.core_system.key'),
            ])->timeout(10)->get(config('services.core_system.url') . '/api/anime/' . $id);

            if (!$response->successful()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anime not found in Core System'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $response->json()
            ]);
        } catch (\Exception $e) {
            Log::error('Core anime details error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch anime details'
            ], 500);
        }
    }

    /**
     * Store a newly created book linked to Core anime
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Validation - only need anime_id from Core, plus local business data
            $data = $request->validate([
                'anime_id' => 'required|integer|min:1',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0|max:10000',
                'volume' => 'nullable|integer|min:1',
                'category' => 'nullable|string',
                'is_winner' => 'nullable|boolean',
                'is_bestseller' => 'nullable|boolean',
                'in_newyear_promo' => 'nullable|boolean',
                'is_gift_pick' => 'nullable|boolean',
            ]);

            // Check for duplicate anime_id
            $existingBook = Book::where('anime_id', $data['anime_id'])->first();
            if ($existingBook) {
                return response()->json([
                    'success' => false,
                    'message' => 'A book for this anime already exists',
                    'data' => $existingBook
                ], 409);
            }

            // Set defaults for boolean fields
            $data['is_winner'] = $data['is_winner'] ?? false;
            $data['is_bestseller'] = $data['is_bestseller'] ?? false;
            $data['in_newyear_promo'] = $data['in_newyear_promo'] ?? false;
            $data['is_gift_pick'] = $data['is_gift_pick'] ?? false;

            // Fetch anime details from Core System
            $coreResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.core_system.key'),
            ])->timeout(10)->get(config('services.core_system.url') . '/api/anime/' . $data['anime_id']);

            if (!$coreResponse->successful()) {
                Log::error('Core System fetch failed for anime_id: ' . $data['anime_id']);
                return response()->json([
                    'success' => false,
                    'message' => 'Could not fetch anime details from Core System'
                ], 422);
            }

            $anime = $coreResponse->json();

            // Validate Core System response
            if (empty($anime['title'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid anime data received from Core System'
                ], 422);
            }

            // Map Core System data to Book fields
            $data['title'] = $anime['title'];
            $data['cover_image'] = $anime['image_url'] ?? $anime['cover_image'] ?? null;
            $data['description'] = $anime['description'] ?? 'No description available';
            
            // Use author from Core, fallback to studios, then genres, then Unknown
            $data['author_name'] = $anime['author'] ?? $anime['studios'] ?? $anime['genres'] ?? 'Unknown Author';

            $book = Book::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Book created successfully',
                'data' => $book
            ], 201);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Book store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create book: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified book
     */
    public function show(string $id): JsonResponse
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $book
            ]);
        } catch (\Exception $e) {
            Log::error('Book show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch book'
            ], 500);
        }
    }

    /**
     * Update the specified book
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book not found'
                ], 404);
            }

            $data = $request->validate([
                'price' => 'sometimes|required|numeric|min:0',
                'stock' => 'sometimes|required|integer|min:0|max:10000',
                'volume' => 'nullable|integer|min:1',
                'category' => 'nullable|string',
                'is_winner' => 'nullable|boolean',
                'is_bestseller' => 'nullable|boolean',
                'in_newyear_promo' => 'nullable|boolean',
                'is_gift_pick' => 'nullable|boolean',
            ]);

            $book->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Book updated successfully',
                'data' => $book->fresh()
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Book update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update book'
            ], 500);
        }
    }

    /**
     * Remove the specified book
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $book = Book::find($id);

            if (!$book) {
                return response()->json([
                    'success' => false,
                    'message' => 'Book not found'
                ], 404);
            }

            $book->delete();

            return response()->json([
                'success' => true,
                'message' => 'Book deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Book delete error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete book'
            ], 500);
        }
    }

    // ═══════════════════════════════════════════════════════════
    // PROMOTION ENDPOINTS
    // ═══════════════════════════════════════════════════════════

    public function newYearPromo(): JsonResponse
    {
        try {
            $books = Book::where('in_newyear_promo', true)->where('stock', '>', 0)->get();
            return response()->json(['success' => true, 'data' => $books]);
        } catch (\Exception $e) {
            Log::error('New year promo error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch promotions'], 500);
        }
    }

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

    public function newArrivals(): JsonResponse
    {
        try {
            $books = Book::where('created_at', '>=', now()->subDays(30))->where('stock', '>', 0)->orderBy('created_at', 'desc')->take(15)->get();
            if ($books->isEmpty()) {
                $books = Book::where('stock', '>', 0)->orderBy('created_at', 'desc')->take(15)->get();
            }
            return response()->json(['success' => true, 'data' => $books]);
        } catch (\Exception $e) {
            Log::error('New arrivals error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch new arrivals'], 500);
        }
    }

    public function giftPicks(): JsonResponse
    {
        try {
            $books = Book::where('is_gift_pick', true)->where('stock', '>', 0)->get();
            return response()->json(['success' => true, 'data' => $books]);
        } catch (\Exception $e) {
            Log::error('Gift picks error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch gift picks'], 500);
        }
    }

    public function featured(): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => [
                    'bestsellers' => Book::where('is_bestseller', true)->where('stock', '>', 0)->take(10)->get(),
                    'winners' => Book::where('is_winner', true)->where('stock', '>', 0)->take(4)->get(),
                    'new_arrivals' => Book::where('created_at', '>=', now()->subDays(30))->where('stock', '>', 0)->orderBy('created_at', 'desc')->take(15)->get(),
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Featured books error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch featured books'], 500);
        }
    }
}