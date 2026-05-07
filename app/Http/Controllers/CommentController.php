<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Item;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Item $item)
    {
        Comment::query()->create([
            'item_id' => $item->id,
            'user_id' => $request->user()->id,
            'body' => $request->validated()['body'],
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Comentário adicionado.');
    }
}
