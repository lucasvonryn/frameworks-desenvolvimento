<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('items.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline underline-offset-4">
                    Voltar
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detalhes do Item
                </h2>
            </div>

            <div class="flex items-center gap-2">
                @can('update', $item)
                    <a href="{{ route('items.edit', $item) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                        Editar
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="bg-white p-4 rounded-md shadow text-sm text-gray-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white rounded-md shadow overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                    <div class="bg-gray-50">
                        <img src="{{ Storage::url($item->photo_path) }}" alt="Foto do item {{ $item->title }}" class="w-full h-full object-cover max-h-[520px]" />
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <div class="text-2xl font-semibold text-gray-900">{{ $item->title }}</div>
                                <div class="text-sm text-gray-600">
                                    {{ $item->category }}
                                    <span class="text-gray-400">•</span>
                                    <x-datetime :value="$item->created_at" />
                                </div>
                            </div>
                            <div class="text-xs font-medium text-gray-700 bg-gray-100 rounded-full px-3 py-1 whitespace-nowrap">
                                {{ $item->status_label }}
                            </div>
                        </div>

                        <div class="prose max-w-none">
                            <p class="text-gray-800 whitespace-pre-line">{{ $item->description }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <div class="text-gray-600">Tipo</div>
                                <div class="font-medium text-gray-900">{{ $item->type_label }}</div>
                            </div>
                            <div>
                                <div class="text-gray-600">Autor</div>
                                <div class="font-medium text-gray-900">{{ $item->user?->name }}</div>
                            </div>
                            <div>
                                <div class="text-gray-600">Local</div>
                                <div class="font-medium text-gray-900">{{ $item->location_text ?: '—' }}</div>
                            </div>
                            <div>
                                <div class="text-gray-600">Coordenadas</div>
                                <div class="font-medium text-gray-900">
                                    @if ($item->latitude && $item->longitude)
                                        {{ $item->latitude }}, {{ $item->longitude }}
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>
                        </div>

                        @auth
                            @if ($item->type === 'found' && $item->status === 'em_verificacao')
                                <div class="pt-2">
                                    <x-primary-button type="button" x-data x-on:click.prevent="$dispatch('open-modal', 'claim-item')">
                                        Reivindicar
                                    </x-primary-button>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            @auth
                @if (auth()->user()->role === 'admin')
                    <div class="bg-white p-6 rounded-md shadow space-y-6">
                        <div>
                            <h3 class="font-semibold text-gray-900">Administração</h3>
                            <p class="text-sm text-gray-600">Atualize o status do item e modere reivindicações.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.items.status.update', $item) }}" class="flex flex-col md:flex-row gap-3 md:items-end">
                            @csrf
                            @method('PUT')

                            <div class="flex-1">
                                <x-input-label for="admin-status" value="Status do item" />
                                <select id="admin-status" name="status" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                                    @foreach ($statusLabels as $value => $label)
                                        <option value="{{ $value }}" @selected($item->status === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <x-primary-button type="submit">
                                Atualizar status
                            </x-primary-button>
                        </form>

                        <div class="space-y-3">
                            <h4 class="font-semibold text-gray-900">Reivindicações</h4>

                            @forelse ($item->claims as $claim)
                                <div class="border border-gray-200 rounded-md p-4">
                                    <div class="flex items-center justify-between gap-4">
                                        <div class="text-sm text-gray-600">
                                            <span class="font-medium text-gray-900">{{ $claim->user?->name }}</span>
                                            <span class="text-gray-400">•</span>
                                            <x-datetime :value="$claim->created_at" />
                                        </div>
                                        <div class="text-xs font-medium text-gray-700 bg-gray-100 rounded-full px-3 py-1 whitespace-nowrap">
                                            {{ $claim->status_label }}
                                        </div>
                                    </div>

                                    <div class="mt-2 text-sm text-gray-800 whitespace-pre-line">
                                        {{ $claim->proof_text }}
                                    </div>

                                    @if ($claim->proof_image_path)
                                        <div class="mt-3">
                                            <a class="text-sm text-blue-700 hover:text-blue-900 underline underline-offset-4" href="{{ Storage::url($claim->proof_image_path) }}" target="_blank" rel="noreferrer">
                                                Ver imagem enviada
                                            </a>
                                        </div>
                                    @endif

                                    @if ($claim->status === 'pending')
                                        <div class="mt-4 flex gap-2">
                                            <form method="POST" action="{{ route('admin.claims.approve', [$item, $claim]) }}">
                                                @csrf
                                                <x-primary-button type="submit">Aprovar</x-primary-button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.claims.reject', [$item, $claim]) }}">
                                                @csrf
                                                <x-secondary-button type="submit">Recusar</x-secondary-button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="text-sm text-gray-600">
                                    Ainda não há reivindicações.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endif
            @endauth

            <div class="bg-white p-6 rounded-md shadow">
                <h3 class="font-semibold text-gray-900 mb-4">Histórico de status</h3>

                <div class="space-y-3">
                    @forelse ($item->statusLogs as $log)
                        <div class="border border-gray-200 rounded-md p-4 text-sm">
                            <div class="text-gray-600">
                                <x-datetime :value="$log->created_at" />
                                <span class="text-gray-400">•</span>
                                {{ $log->actor?->name ?? 'Sistema' }}
                            </div>
                            <div class="mt-1 text-gray-900">
                                {{ $log->from_status ? ($statusLabels[$log->from_status] ?? $log->from_status) : '—' }}
                                <span class="text-gray-400">→</span>
                                {{ $statusLabels[$log->to_status] ?? $log->to_status }}
                            </div>
                            @if ($log->note)
                                <div class="mt-1 text-gray-700">{{ $log->note }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="text-sm text-gray-600">
                            Ainda não há histórico.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white p-6 rounded-md shadow">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <h3 class="font-semibold text-gray-900">
                        Comentários
                    </h3>
                </div>

                <div class="space-y-4">
                    @forelse ($item->comments as $comment)
                        <div class="border border-gray-200 rounded-md p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium text-gray-900">{{ $comment->user?->name }}</span>
                                    <span class="text-gray-400">•</span>
                                    <x-datetime :value="$comment->created_at" />
                                </div>
                            </div>
                            <div class="mt-2 text-gray-800 whitespace-pre-line text-sm">
                                {{ $comment->body }}
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-600">
                            Ainda não há comentários.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @auth
        <button
            type="button"
            class="fixed bottom-6 right-6 inline-flex items-center px-4 py-3 bg-gray-800 text-white rounded-full shadow-lg hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            x-data
            x-on:click.prevent="$dispatch('open-modal', 'add-comment')"
        >
            Adicionar Comentário
        </button>

        <x-modal name="add-comment" focusable>
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    Adicionar Comentário
                </h2>

                <form method="POST" action="{{ route('items.comments.store', $item) }}" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="comment-body" value="Texto" />
                        <textarea
                            id="comment-body"
                            name="body"
                            required
                            class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                            rows="4"
                        >{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2" />
                    </div>

                    <div class="flex justify-end gap-2">
                        <x-secondary-button type="button" x-data x-on:click="$dispatch('close-modal', 'add-comment')">
                            Cancelar
                        </x-secondary-button>
                        <x-primary-button type="submit">
                            Salvar
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </x-modal>

        @if ($item->type === 'found' && $item->status === 'em_verificacao')
            <x-modal name="claim-item" focusable>
                <div class="p-6">
                    <h2 class="text-lg font-medium text-gray-900">
                        Reivindicar item
                    </h2>

                    <form method="POST" action="{{ route('items.claims.store', $item) }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <x-input-label for="proof_text" value="Prova (texto curto)" />
                            <textarea
                                id="proof_text"
                                name="proof_text"
                                required
                                class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                rows="4"
                            >{{ old('proof_text') }}</textarea>
                            <x-input-error :messages="$errors->get('proof_text')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="proof_image" value="Imagem adicional (opcional)" />
                            <input id="proof_image" name="proof_image" type="file" accept="image/png,image/jpeg" class="mt-1 block w-full text-sm text-gray-700" />
                            <x-input-error :messages="$errors->get('proof_image')" class="mt-2" />
                        </div>

                        <div class="flex justify-end gap-2">
                            <x-secondary-button type="button" x-data x-on:click="$dispatch('close-modal', 'claim-item')">
                                Cancelar
                            </x-secondary-button>
                            <x-primary-button type="submit">
                                Enviar
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </x-modal>
        @endif
    @endauth
</x-app-layout>

