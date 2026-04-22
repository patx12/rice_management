<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            New Order
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto p-6">
        <form action="{{ route('orders.store') }}" method="POST"
              class="space-y-4 bg-white border rounded-lg p-6">
            @csrf

            {{-- Rice --}}
            <div>
                <label class="text-sm text-gray-600">Rice</label>
                <select name="rice_id" id="rice_select"
                        class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                        required>
                    <option value="">-- Select Rice --</option>
                    @foreach($rices as $rice)
                        <option value="{{ $rice->id }}" data-price="{{ $rice->price }}">
                            {{ $rice->name }} — ₱{{ $rice->price }}/kg
                        </option>
                    @endforeach
                </select>
                @error('rice_id') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>

            {{-- Quantity --}}
            <div>
                <label class="text-sm text-gray-600">Quantity (kg)</label>
                <input type="number" name="quantity" id="qty" step="0.01" min="0.1"
                       class="w-full mt-1 px-3 py-2 border rounded focus:ring-1 focus:ring-amber-500 focus:outline-none"
                       required>
                @error('quantity') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
            </div>

            {{-- Total --}}
            <div>
                <label class="text-sm text-gray-600">Total</label>
                <input type="text" id="total"
                       class="w-full mt-1 px-3 py-2 border rounded bg-gray-100 text-gray-700"
                       readonly value="₱0.00">
            </div>

            {{-- Buttons --}}
            <div class="flex gap-2 pt-2">
                <button class="bg-amber-500 text-black px-4 py-2 rounded hover:bg-amber-600">
                    Place Order
                </button>

                <a href="{{ route('orders.index') }}"
                   class="px-4 py-2 border rounded hover:bg-gray-100 text-gray-700">
                    Cancel
                </a>
            </div>

        </form>
    </div>

    <script>
        function compute() {
            const price = document.querySelector('#rice_select option:checked')?.dataset.price || 0;
            const qty   = document.getElementById('qty').value || 0;
            document.getElementById('total').value = '₱' + (price * qty).toFixed(2);
        }

        document.getElementById('rice_select').addEventListener('change', compute);
        document.getElementById('qty').addEventListener('input', compute);
    </script>
</x-app-layout>