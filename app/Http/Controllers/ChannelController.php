<?php

namespace App\Http\Controllers;

use App\Http\Resources\ChannelResource;
use App\Models\Channel;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChannelController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $channels = Channel::query()
            ->where('is_enabled', true)
            ->orderBy('name')
            ->get();

        return ChannelResource::collection($channels);
    }
}
