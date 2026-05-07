<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Achados e Perdidos
            </h2>

            @auth
                <a href="{{ route('items.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Novo Registro
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="bg-white p-4 rounded-md shadow text-sm text-gray-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white p-4 rounded-md shadow">
                <form method="GET" action="{{ route('items.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <x-input-label for="category" value="Categoria" />
                        <select id="category" name="category" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                            <option value="">Todas</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected($activeCategory === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                            <option value="">Todos</option>
                            @foreach ($statusLabels as $value => $label)
                                <option value="{{ $value }}" @selected($activeStatus === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <x-primary-button type="submit">Filtrar</x-primary-button>
                        <a href="{{ route('items.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                            Limpar
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-md shadow overflow-hidden">
                <div class="divide-y">
                    @forelse ($items as $item)
                        <a href="{{ route('items.show', $item) }}" class="block hover:bg-gray-50">
                            <div class="p-4 flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <div class="font-semibold text-gray-900 truncate">{{ $item->title }}</div>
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
                        </a>
                    @empty
                        <div class="p-8 text-center text-gray-600">
                            Ainda não há itens cadastrados.
                        </div>
                    @endforelse
                </div>

                @if ($items->hasPages())
                    <div class="p-4 border-t">
                        {{ $items->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

