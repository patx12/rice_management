<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('rice.index') }}" class="text-gray-400 hover:text-gray-600">
                ←
            </a>
            <h2 class="text-xl font-semibold text-gray-800">
                Edit {{ $rice->name }}
            </h2>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto p-6">
        <form action="{{ route('rice.update', $rice) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')

            <div class="bg-white border rounded-lg p-6 space-y-4">

                {{-- Name --}}
                <div>
                    <label class="text-sm text-gray-600">Rice Name</label>
                    <input type="text" name="name" value="{{ old('name', $rice->name) }}"
                           class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                           required>
                    @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                {{-- Price & Stock --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm text-gray-600">Price (₱)</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price', $rice->price) }}"
                               class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                               required>
                        @error('price') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Stock (kg)</label>
                        <input type="number" name="stock" step="0.01" value="{{ old('stock', $rice->stock) }}"
                               class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                               required>
                        @error('stock') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="text-sm text-gray-600">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                              placeholder="Optional...">{{ old('description', $rice->description) }}</textarea>
                </div>

                {{-- Buttons --}}
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('rice.index') }}"
                       class="px-4 py-2 text-sm border rounded hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="px-5 py-2 bg-amber-500 text-white rounded hover:bg-amber-600">
                        Save Changes
                    </button>
                </div>

            </div>
        </form>
    </div>
</x-app-layout>