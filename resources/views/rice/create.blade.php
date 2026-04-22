<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Add Rice
        </h2>
    </x-slot>

    <div class="max-w-lg mx-auto p-6">
        <div class="bg-white rounded-lg border p-6">

            <div class="mb-5">
                <h3 class="text-lg font-medium text-gray-800">Add Rice</h3>
                <p class="text-sm text-gray-500">Enter rice details below.</p>
            </div>

            <form action="{{ route('rice.store') }}" method="POST" class="space-y-4">
                @csrf

                {{-- Name --}}
                <div>
                    <label class="text-sm text-gray-600">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                           placeholder="e.g. Jasmine rice" required>
                    @error('name') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                {{-- Price & Stock --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-sm text-gray-600">Price (₱)</label>
                        <input type="number" name="price" step="0.01" value="{{ old('price') }}"
                               class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                               placeholder="0.00" required>
                        @error('price') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Stock (kg)</label>
                        <input type="number" name="stock" step="0.01" value="{{ old('stock') }}"
                               class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                               placeholder="0" required>
                        @error('stock') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="text-sm text-gray-600">Description (optional)</label>
                    <textarea name="description" rows="3"
                              class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                              placeholder="Short description...">{{ old('description') }}</textarea>
                </div>

                {{-- Buttons --}}
                <div class="flex gap-2 pt-4">
                    <a href="{{ route('rice.index') }}"
                       class="px-4 py-2 text-sm border rounded hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="flex-1 py-2 bg-amber-500 text-black rounded hover:bg-amber-600">
                        Save Rice
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>