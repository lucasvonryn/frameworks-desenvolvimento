<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('items.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline underline-offset-4">
                    Voltar
                </a>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Novo Registro
                </h2>
            </div>

            <x-primary-button form="create-item-form" type="submit">
                Cadastrar
            </x-primary-button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-md shadow">
                <form id="create-item-form" method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="type" value="Tipo*" />
                        <select id="type" name="type" required class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                            <option value="" disabled @selected(old('type') === null)>Selecione…</option>
                            <option value="lost" @selected(old('type') === 'lost')>Perdido</option>
                            <option value="found" @selected(old('type') === 'found')>Encontrado</option>
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="title" value="Título*" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required autofocus />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" value="Descrição*" />
                        <textarea id="description" name="description" required class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm" rows="5">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category" value="Categoria*" />
                        <select id="category" name="category" required class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                            <option value="" disabled @selected(old('category') === null)>Selecione…</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-2" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <x-input-label for="location_text" value="Local aproximado" />
                            <button type="button" id="geo-btn" class="text-sm text-blue-700 hover:text-blue-900 underline underline-offset-4">
                                Usar minha localização
                            </button>
                        </div>
                        <x-text-input id="location_text" name="location_text" type="text" class="mt-1 block w-full" :value="old('location_text')" />
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                        <x-input-error :messages="$errors->get('location_text')" class="mt-2" />
                        <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
                        <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
                        <p class="mt-2 text-xs text-gray-500" id="geo-status" aria-live="polite"></p>
                    </div>

                    <div>
                        <x-input-label for="photo" value="Foto* (JPG/PNG até 5MB)" />
                        <input id="photo" name="photo" type="file" accept="image/png,image/jpeg" required class="mt-1 block w-full text-sm text-gray-700" />
                        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('geo-btn');
            const status = document.getElementById('geo-status');
            const lat = document.getElementById('latitude');
            const lng = document.getElementById('longitude');

            if (!btn) return;

            btn.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    status.textContent = 'Geolocalização não suportada neste navegador.';
                    return;
                }

                status.textContent = 'Obtendo localização…';
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        lat.value = pos.coords.latitude.toFixed(7);
                        lng.value = pos.coords.longitude.toFixed(7);
                        status.textContent = 'Localização adicionada.';
                    },
                    () => {
                        status.textContent = 'Não foi possível obter a localização.';
                    },
                    { enableHighAccuracy: false, timeout: 8000 }
                );
            });
        })();
    </script>
</x-app-layout>

