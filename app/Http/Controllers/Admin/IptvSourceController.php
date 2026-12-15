<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\IptvSourceResource;
use App\Models\IptvSource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IptvSourceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return IptvSourceResource::collection(IptvSource::query()->latest()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'format' => ['required', 'in:M3U / M3U8,HLS,RTSP'],
            'url' => ['required', 'url', 'max:4000'],
        ]);

        $source = IptvSource::create($attributes);

        return response()->json(new IptvSourceResource($source), 201);
    }

    public function destroy(IptvSource $iptvSource): JsonResponse
    {
        $iptvSource->delete();

        return response()->json(['status' => 'ok']);
    }
}
