@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Create Invoice</h1>
    <form action="{{ route('admin.invoices.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="customer_name" class="block text-sm font-medium">Customer Name</label>
            <input type="text" id="customer_name" name="customer_name" class="w-full border-gray-300 rounded-lg" required>
        </div>
        <div>
            <label for="amount" class="block text-sm font-medium">Amount</label>
            <input type="number" id="amount" name="amount" class="w-full border-gray-300 rounded-lg" required>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Create Invoice</button>
    </form>
</div>
@endsection
