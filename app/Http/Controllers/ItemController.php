<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Requests\UpdateItemStatusRequest;
use App\Models\Item;
use App\Models\ItemStatusLog;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $status = request()->string('status')->toString();
        $category = request()->string('category')->toString();

        $items = Item::query()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('items.index', [
            'items' => $items,
            'categories' => Item::CATEGORIES,
            'statusLabels' => Item::STATUS_LABELS,
            'activeStatus' => $status,
            'activeCategory' => $category,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('items.create', [
            'categories' => Item::CATEGORIES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request)
    {
        $validated = $request->validated();

        $type = $validated['type'];
        $status = $type === 'found' ? 'em_verificacao' : 'perdido';

        $photoPath = $request->file('photo')->store('items', 'public');

        $item = Item::query()->create([
            'user_id' => $request->user()->id,
            'type' => $type,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'location_text' => $validated['location_text'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'photo_path' => $photoPath,
            'status' => $status,
        ]);

        ItemStatusLog::query()->create([
            'item_id' => $item->id,
            'actor_user_id' => $request->user()->id,
            'from_status' => null,
            'to_status' => $status,
            'note' => 'Status inicial',
        ]);

        return redirect()
            ->route('items.index')
            ->with('status', 'Registro cadastrado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return view('items.show', [
            'item' => $item->load([
                'user',
                'comments' => fn ($q) => $q->with('user')->orderBy('created_at'),
                'claims' => fn ($q) => $q->with('user')->orderBy('created_at'),
                'statusLogs' => fn ($q) => $q->with('actor')->orderBy('created_at'),
            ]),
            'statusLabels' => Item::STATUS_LABELS,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        $this->authorize('update', $item);

        return view('items.edit', [
            'item' => $item,
            'categories' => Item::CATEGORIES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        $this->authorize('update', $item);

        $validated = $request->validated();

        if ($request->hasFile('photo')) {
            Storage::disk('public')->delete($item->photo_path);
            $item->photo_path = $request->file('photo')->store('items', 'public');
        }

        $item->fill([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'location_text' => $validated['location_text'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
        ]);

        $item->save();

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Registro atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        Storage::disk('public')->delete($item->photo_path);
        $item->delete();

        return redirect()
            ->route('items.index')
            ->with('status', 'Registro excluído com sucesso.');
    }

    public function updateStatus(UpdateItemStatusRequest $request, Item $item)
    {
        $newStatus = $request->validated()['status'];
        $fromStatus = $item->status;

        if ($newStatus === $fromStatus) {
            return redirect()
                ->route('items.show', $item)
                ->with('status', 'Status mantido.');
        }

        $item->status = $newStatus;
        $item->save();

        ItemStatusLog::query()->create([
            'item_id' => $item->id,
            'actor_user_id' => $request->user()->id,
            'from_status' => $fromStatus,
            'to_status' => $newStatus,
            'note' => 'Atualização manual (admin)',
        ]);

        return redirect()
            ->route('items.show', $item)
            ->with('status', 'Status atualizado.');
    }
}
