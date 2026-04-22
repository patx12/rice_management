<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Payment History
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">

        {{-- Success Message --}}
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-50 text-green-700 border rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="bg-white border rounded-lg overflow-hidden">
            <table class="w-full text-sm">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Rice</th>
                        <th class="p-3 text-left">Amount</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-left">Date</th>
                        <th class="p-3 text-left">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)
                        <tr class="border-t">

                            <td class="p-3">{{ $payment->id }}</td>
                            <td class="p-3">{{ $payment->order->rice->name }}</td>
                            <td class="p-3">₱{{ $payment->amount_paid }}</td>

                            <td class="p-3">
                                @if($payment->status == 'paid')
                                    <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded">
                                        Paid
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded">
                                        Unpaid
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">
                                {{ $payment->created_at->format('M d, Y') }}
                            </td>

                            <td class="p-3">
                                <form action="{{ route('payments.update', $payment) }}" method="POST">
                                    @csrf @method('PUT')

                                    <select name="status"
                                            class="border rounded px-2 py-1 text-sm focus:ring-1 focus:ring-amber-500"
                                            onchange="this.form.submit()">

                                        <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>
                                            Paid
                                        </option>

                                        <option value="unpaid" {{ $payment->status == 'unpaid' ? 'selected' : '' }}>
                                            Unpaid
                                        </option>

                                    </select>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                No payments yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</x-app-layout>