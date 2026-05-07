<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('items.show', $item) }}" class="text-sm text-gray-600 hover:text-gray-900 underline underline-offset-4">
                    Voltar
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Editar Registro
                </h2>
            </div>

            <x-primary-button form="edit-item-form" type="submit">
                Salvar
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-md shadow space-y-6">
                <form id="edit-item-form" method="POST" action="{{ route('items.update', $item) }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm text-gray-600">Tipo</div>
                            <div class="font-medium text-gray-900">
                                {{ $item->type === 'found' ? 'Encontrado' : 'Perdido' }}
                            </div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-600">Status</div>
                            <div class="font-medium text-gray-900">{{ $item->status }}</div>
                        </div>
                    </div>

                    <div>
                        <x-input-label for="title" value="Título*" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $item->title)" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descrição*" />
                        <textarea id="description" name="description" required class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" rows="5">{{ old('description', $item->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category" value="Categoria*" />
                        <select id="category" name="category" required class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category', $item->category) === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="location_text" value="Local aproximado" />
                        <x-text-input id="location_text" name="location_text" type="text" class="mt-1 block w-full" :value="old('location_text', $item->location_text)" />
                        <x-input-error :messages="$errors->get('location_text')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="latitude" value="Latitude (opcional)" />
                            <x-text-input id="latitude" name="latitude" type="text" class="mt-1 block w-full" :value="old('latitude', $item->latitude)" />
                            <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="longitude" value="Longitude (opcional)" />
                            <x-text-input id="longitude" name="longitude" type="text" class="mt-1 block w-full" :value="old('longitude', $item->longitude)" />
                            <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="photo" value="Foto (opcional — JPG/PNG até 5MB)" />
                        <input id="photo" name="photo" type="file" accept="image/png,image/jpeg" class="mt-1 block w-full text-sm text-gray-700" />
                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>
                </form>

                <form method="POST" action="{{ route('items.destroy', $item) }}" onsubmit="return confirm('Excluir este registro? Esta ação não pode ser desfeita.');">
                    @csrf
                    @method('DELETE')
                    <x-danger-button type="submit">Excluir</x-danger-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

