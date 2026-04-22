<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Payment Page</h2>
    </x-slot>

    <div class="max-w-xl mx-auto p-6 bg-white border rounded">

        <h3 class="text-lg font-bold mb-2">
            Rice: {{ $payment->order->rice->name }}
        </h3>

        <p class="mb-2">
            Amount: ₱{{ $payment->amount_paid }}
        </p>

        <p class="mb-4">
            Status:
            <span class="{{ $payment->status == 'paid' ? 'text-green-600' : 'text-red-600' }}">
                {{ ucfirst($payment->status) }}
            </span>
        </p>

        @if($payment->status == 'unpaid')
            <form method="POST" action="{{ route('payments.update', $payment) }}">
                @csrf
                @method('PUT')

                <input type="hidden" name="status" value="paid">

                <button class="bg-green-600 text-black px-4 py-2 rounded">
                    Pay Now
                </button>
            </form>
        @else
            <p class="text-green-600 font-bold">
                Already Paid
            </p>
        @endif

    </div>
</x-app-layout>