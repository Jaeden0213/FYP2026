<x-app-layout>
    <div class="max-w-2xl mx-auto py-10">
        <div class="bg-white shadow rounded-lg p-6">
            @if($success)
                <h2 class="text-2xl font-bold text-green-600 mb-4">Valid Voucher</h2>
                <p class="text-gray-700 mb-2">{{ $message }}</p>

                @isset($redemption)
                    <p><strong>Reward:</strong> {{ $redemption->storeItem->name ?? 'N/A' }}</p>
                    <p><strong>User:</strong> {{ $redemption->user->name ?? 'N/A' }}</p>
                    <p><strong>Status:</strong> {{ $redemption->status }}</p>
                @endisset
            @else
                <h2 class="text-2xl font-bold text-red-600 mb-4">Invalid Voucher</h2>
                <p class="text-gray-700">{{ $message }}</p>
            @endif
        </div>
    </div>
</x-app-layout>