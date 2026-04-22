<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">
                Rice Menu
            </h2>

            <a href="{{ route('rice.create') }}"
               class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600">
                + Add Rice
            </a>
        </div>
    </x-slot>

    <div class="max-w-6xl mx-auto p-6">

        {{-- Success --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 border rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        {{-- Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

            <div class="bg-white border rounded-lg p-4">
                <p class="text-sm text-gray-500">Total Items</p>
                <p class="text-2xl font-bold text-gray-800">{{ $rices->count() }}</p>
            </div>

            <div class="bg-white border rounded-lg p-4">
                <p class="text-sm text-gray-500">Total Stock</p>
                <p class="text-2xl font-bold text-gray-800">
                    {{ number_format($rices->sum('stock'), 2) }} kg
                </p>
            </div>

            <div class="bg-white border rounded-lg p-4">
                <p class="text-sm text-gray-500">Low Stock</p>
                <p class="text-2xl font-bold text-red-500">
                    {{ $rices->where('stock', '<', 10)->count() }}
                </p>
            </div>

        </div>

        {{-- Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            @forelse($rices as $rice)
                <div class="bg-white border rounded-lg p-4 hover:shadow transition">

                    {{-- Header --}}
                    <div class="flex justify-between items-start">
                        <h3 class="font-semibold text-gray-800 text-lg">
                            {{ $rice->name }}
                        </h3>

                        <span class="text-amber-500 font-bold">
                            ₱{{ number_format($rice->price, 2) }}
                        </span>
                    </div>

                    {{-- Description --}}
                    @if($rice->description)
                        <p class="text-sm text-gray-500 mt-2">
                            {{ $rice->description }}
                        </p>
                    @endif

                    {{-- Stock --}}
                    <p class="text-sm mt-3 text-gray-600">
                        Stock:
                        <span class="{{ $rice->stock < 10 ? 'text-red-500 font-semibold' : '' }}">
                            {{ number_format($rice->stock, 2) }} kg
                        </span>
                    </p>

                    {{-- Actions --}}
                    <div class="flex gap-2 mt-4">

                        <a href="{{ route('rice.edit', $rice) }}"
                           class="px-3 py-1 text-sm bg-gray-100 rounded hover:bg-gray-200">
                            Edit
                        </a>

                        <form action="{{ route('rice.destroy', $rice) }}" method="POST">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Delete {{ $rice->name }}?')"
                                    class="px-3 py-1 text-sm bg-red-500 text-black rounded hover:bg-red-600">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

            @empty
                <div class="col-span-full text-center p-10 bg-white border rounded-lg">
                    <p class="text-gray-500 mb-3">No rice items yet</p>
                    <a href="{{ route('rice.create') }}"
                       class="px-4 py-2 bg-amber-500 text-white rounded hover:bg-amber-600">
                        Add Rice
                    </a>
                </div>
            @endforelse

        </div>

    </div>
</x-app-layout>