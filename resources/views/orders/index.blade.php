<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Orders
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 border rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- New Order Button --}}
        <a href="{{ route('orders.create') }}"
           class="inline-block mb-4 bg-amber-500 text-white px-4 py-2 rounded hover:bg-amber-600">
            + New Order
        </a>

        {{-- Table --}}
        <div class="bg-white border rounded-lg overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Rice</th>
                        <th class="p-3 text-left">Qty (kg)</th>
                        <th class="p-3 text-left">Total</th>
                        <th class="p-3 text-left">Date</th>
                        <th class="p-3 text-left">Payment</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $order)
                        <tr class="border-t">
                            <td class="p-3">{{ $order->id }}</td>
                            <td class="p-3">{{ $order->rice->name }}</td>
                            <td class="p-3">{{ $order->quantity }} kg</td>
                            <td class="p-3">₱{{ $order->total_amount }}</td>
                            <td class="p-3">{{ $order->created_at->format('M d, Y') }}</td>

                            <td class="p-3">
                                @if(!$order->payment)
                                    <form action="{{ route('payments.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <button class="px-3 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600">
                                            Pay
                                        </button>
                                    </form>
                                @else
                                    <span class="text-green-600 font-medium">Paid</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                No orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>