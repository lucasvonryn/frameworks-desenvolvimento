<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClaimRequest;
use App\Models\Claim;
use App\Models\Item;
use App\Models\ItemStatusLog;
use Illuminate\Support\Facades\Storage;

class ClaimController extends Controller
{
    public function store(StoreClaimRequest $request, Item $item)
    {
        if ($item->type !== 'found' || $item->status !== 'em_verificacao') {
            abort(400);
        }

        $proofImagePath = null;
        if ($request->hasFile('proof_image')) {
            $proofImagePath = $request->file('proof_image')->store('claims', 'public');
        }

        Claim::query()->create([
            'item_id' => $item->id,
            'user_id' => $request->user()->id,
            'proof_text' => $request->validated()['proof_text'],
            'proof_image_path' => $proofImagePath,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Reivindicação enviada para avaliação.');
    }

    public function approve(Item $item, Claim $claim)
    {
        if ($claim->item_id !== $item->id) {
            abort(404);
        }

        $fromStatus = $item->status;

        $claim->status = 'Aprovada';
        $claim->save();

        $item->status = 'Devolvido';
        $item->save();

        ItemStatusLog::query()->create([
            'item_id' => $item->id,
            'actor_user_id' => request()->user()->id,
            'from_status' => $fromStatus,
            'to_status' => 'Devolvido',
            'note' => 'Reivindicação aprovada',
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Reivindicação aprovada e item marcado como devolvido.');
    }

    public function reject(Item $item, Claim $claim)
    {
        if ($claim->item_id !== $item->id) {
            abort(404);
        }

        $claim->status = 'rejected';
        $claim->save();

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Reivindicação recusada.');
    }
}
