@extends('layouts.dashboard')
@section('title','Payments')

@section('content')
<div class="bg-white rounded-2xl shadow border">
    
    <div class="flex justify-between items-center px-6 py-4 border-b">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Payments</h2>
            <p class="text-sm text-gray-500">Manage vendor transactions</p>
        </div>
        <button onclick="openAddPayment()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm">
            + Send Payment
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                <tr>
                    <th class="px-6 py-3 text-left">Vendor</th>
                    <th class="px-6 py-3 text-left">Order ID</th>
                    <th class="px-6 py-3 text-center">Amount</th>
                    <th class="px-6 py-3 text-center">Date</th>
                    <th class="px-6 py-3 text-center">Status</th>
                    <th class="px-6 py-3 text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($payments as $payment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium">{{ $payment->vendor->name }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $payment->order_id ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-center font-bold">₹{{ number_format($payment->amount) }}</td>
                    <td class="px-6 py-4 text-center text-gray-500">{{ $payment->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            {{ $payment->status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($payment->status !== 'paid')
                        <a href="{{ route('payments.updateStatus', [$payment, 'paid']) }}" 
                           class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded hover:bg-green-200">
                           Mark Paid
                        </a>
                        @else
                           <span class="text-gray-400 text-xs italic">Completed</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div id="addPaymentModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow flex flex-col">
        <div class="px-6 py-4 border-b bg-gray-50 flex justify-between">
            <h3 class="font-semibold text-lg">Record New Payment</h3>
            <button onclick="closeModals()" class="text-2xl">&times;</button>
        </div>
        <form method="POST" action="{{ route('payments.store') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Select Vendor</label>
                <select name="vendor_id" class="w-full border rounded-lg p-2 mt-1" required>
                    @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Amount (₹)</label>
                <input type="number" name="amount" class="w-full border rounded-lg p-2 mt-1" placeholder="0.00" required>
            </div>
            <div>
                <label class="text-xs font-bold text-gray-500 uppercase">Payment Method</label>
                <select name="payment_method" class="w-full border rounded-lg p-2 mt-1">
                    <option value="Bank Transfer">Bank Transfer</option>
                    <option value="UPI">UPI</option>
                    <option value="Cheque">Cheque</option>
                </select>
            </div>
            <div class="flex justify-end gap-2 pt-4">
                <button type="button" onclick="closeModals()" class="px-4 py-2 border rounded-lg text-sm">Cancel</button>
                <button class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm">Save Transaction</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddPayment() { document.getElementById('addPaymentModal').classList.remove('hidden'); }
    function closeModals() { document.getElementById('addPaymentModal').classList.add('hidden'); }
</script>
@endsection