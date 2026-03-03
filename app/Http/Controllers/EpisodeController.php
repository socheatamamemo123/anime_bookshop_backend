<?php
namespace App\Http\Controllers;

use App\Services\CoreSystemService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class EpisodeController extends Controller 
{
    public function __construct(
        private CoreSystemService $coreService
    ) {}

    public function index($animeId): JsonResponse
    {
        $episodes = $this->coreService->getEpisodes((int)$animeId);
        return response()->json($episodes);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'anime_id' => 'required|integer',
            'title' => 'required|string',
            'number' => 'required|integer',
            'video_url' => 'required|url'
        ]);

        try {
            $episode = $this->coreService->createEpisode($validated);
            return response()->json($episode, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}