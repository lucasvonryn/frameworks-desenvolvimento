<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemApiController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();
        $category = $request->string('category')->toString();

        $items = Item::query()
            ->with('user')
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return ItemResource::collection($items);
    }

    public function show(Item $item)
    {
        $item->load([
            'user',
            'comments' => fn ($q) => $q->with('user')->orderBy('created_at'),
        ]);

        return new ItemResource($item);
    }
}
