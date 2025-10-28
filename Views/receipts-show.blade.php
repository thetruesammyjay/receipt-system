@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <!-- Header with Actions -->
    <div class="flex justify-between items-start mb-6">
        <div>
            <a href="{{ route('receipts.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center mb-2">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Receipts
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Receipt {{ $receipt->receipt_number }}</h1>
            <p class="text-gray-600 mt-1">Created {{ $receipt->created_at->format('F d, Y \a\t h:i A') }}</p>
        </div>
        
        <!-- Action Buttons -->
        <div class="flex space-x-3">
            <a href="{{ route('receipts.download', $receipt) }}" 
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Download PDF
            </a>
            
            <a href="{{ route('receipts.edit', $receipt) }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Edit
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Receipt Preview -->
        <div class="lg:col-span-2">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden border-2 border-gray-200">
                
                <!-- Receipt Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-8 py-6 text-white">
                    <div class="flex justify-between items-start">
                        <div>
                            @if($receipt->company_logo)
                                <img src="{{ asset('storage/' . $receipt->company_logo) }}" 
                                     alt="{{ $receipt->company_name }}" 
                                     class="max-w-[150px] max-h-[80px] mb-4 bg-white p-2 rounded">
                            @endif
                            <h2 class="text-2xl font-bold mb-1">{{ $receipt->company_name }}</h2>
                            @if($receipt->company_address)
                                <p class="text-sm opacity-90">{{ $receipt->company_address }}</p>
                            @endif
                            @if($receipt->company_phone)
                                <p class="text-sm opacity-90">Phone: {{ $receipt->company_phone }}</p>
                            @endif
                            @if($receipt->company_email)
                                <p class="text-sm opacity-90">Email: {{ $receipt->company_email }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <div class="text-3xl font-bold mb-2">RECEIPT</div>
                            <div class="text-sm">
                                <strong>Receipt #:</strong> {{ $receipt->receipt_number }}<br>
                                <strong>Date:</strong> {{ $receipt->transaction_date->format('M d, Y') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Receipt Body -->
                <div class="p-8">
                    
                    <!-- Customer & Transaction Info -->
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <!-- Bill To -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-600 uppercase mb-3">Bill To</h3>
                            <p class="font-semibold text-gray-900">{{ $receipt->customer_name }}</p>
                            @if($receipt->customer_address)
                                <p class="text-sm text-gray-600">{{ $receipt->customer_address }}</p>
                            @endif
                            @if($receipt->customer_phone)
                                <p class="text-sm text-gray-600">{{ $receipt->customer_phone }}</p>
                            @endif
                            <p class="text-sm text-gray-600">{{ $receipt->customer_email }}</p>
                        </div>

                        <!-- Payment Info -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-600 uppercase mb-3">Payment Information</h3>
                            <div class="space-y-1 text-sm">
                                <div><strong>Method:</strong> {{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}</div>
                                <div>
                                    <strong>Status:</strong> 
                                    @if($receipt->payment_status === 'completed')
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">Completed</span>
                                    @elseif($receipt->payment_status === 'pending')
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">Pending</span>
                                    @elseif($receipt->payment_status === 'failed')
                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">Failed</span>
                                    @else
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">Refunded</span>
                                    @endif
                                </div>
                                <div><strong>Currency:</strong> {{ $receipt->currency }}</div>
                                @if($receipt->transaction_id)
                                    <div><strong>Transaction ID:</strong> {{ $receipt->transaction_id }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Items</h3>
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b-2 border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Item</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Qty</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Price</th>
                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($receipt->receipt_items as $item)
                                <tr>
                                    <td class="px-4 py-3">
                                        <div class="font-medium text-gray-900">{{ $item['name'] }}</div>
                                        @if(!empty($item['description']))
                                            <div class="text-sm text-gray-500">{{ $item['description'] }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-700">{{ $item['quantity'] }}</td>
                                    <td class="px-4 py-3 text-right text-gray-700">
                                        {{ $receipt->currency }} {{ number_format($item['price'], 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-medium text-gray-900">
                                        {{ $receipt->currency }} {{ number_format($item['total'], 2) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Totals -->
                    <div class="flex justify-end mb-8">
                        <div class="w-80">
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between py-2 border-b border-gray-200">
                                    <span class="text-gray-600">Subtotal:</span>
                                    <span class="font-medium">{{ $receipt->currency }} {{ number_format($receipt->subtotal, 2) }}</span>
                                </div>
                                
                                @if($receipt->tax_amount > 0)
                                <div class="flex justify-between py-2 border-b border-gray-200">
                                    <span class="text-gray-600">Tax:</span>
                                    <span class="font-medium">{{ $receipt->currency }} {{ number_format($receipt->tax_amount, 2) }}</span>
                                </div>
                                @endif
                                
                                @if($receipt->discount_amount > 0)
                                <div class="flex justify-between py-2 border-b border-gray-200">
                                    <span class="text-gray-600">Discount:</span>
                                    <span class="font-medium text-red-600">-{{ $receipt->currency }} {{ number_format($receipt->discount_amount, 2) }}</span>
                                </div>
                                @endif
                                
                                @if($receipt->shipping_fee > 0)
                                <div class="flex justify-between py-2 border-b border-gray-200">
                                    <span class="text-gray-600">Shipping:</span>
                                    <span class="font-medium">{{ $receipt->currency }} {{ number_format($receipt->shipping_fee, 2) }}</span>
                                </div>
                                @endif
                                
                                <div class="flex justify-between py-3 bg-blue-600 text-white px-4 rounded-lg mt-2">
                                    <span class="font-semibold text-lg">TOTAL:</span>
                                    <span class="font-bold text-xl">{{ $receipt->currency }} {{ number_format($receipt->total_amount, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($receipt->notes)
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                        <h4 class="text-sm font-semibold text-gray-900 mb-2">Notes:</h4>
                        <p class="text-sm text-gray-700">{{ $receipt->notes }}</p>
                    </div>
                    @endif

                </div>

                <!-- Receipt Footer -->
                <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 text-center text-sm text-gray-600">
                    <p class="font-medium">Thank you for your business!</p>
                    <p class="text-xs mt-1">If you have any questions, please contact {{ $receipt->company_email ?? 'us' }}</p>
                </div>

            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="lg:col-span-1">
            <div class="space-y-6">
                
                <!-- Quick Actions -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        
                        <!-- Send to Customer -->
                        <form action="{{ route('receipts.send-customer', $receipt) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                class="w-full px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Send to Customer
                            </button>
                        </form>

                        <!-- Send to Tax Officer -->
                        <form action="{{ route('receipts.send-tax-officer', $receipt) }}" method="POST" id="tax-form">
                            @csrf
                            <input type="email" name="tax_officer_email" id="tax_officer_email" 
                                placeholder="Tax officer email" required
                                class="w-full px-4 py-2 mb-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                            <button type="submit" 
                                class="w-full px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Send to Tax Officer
                            </button>
                        </form>

                        <!-- Preview -->
                        <a href="{{ route('receipts.preview', $receipt) }}" target="_blank"
                           class="w-full px-4 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Preview HTML
                        </a>

                    </div>
                </div>

                <!-- Receipt Status -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Status</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            @if($receipt->sent_to_customer)
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                <span class="text-sm text-green-700 font-medium">Sent to Customer</span>
                            @else
                                <svg class="w-5 h-5 text-gray-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                                </svg>
                                <span class="text-sm text-gray-600">Not sent to customer</span>
                            @endif
                        </div>
                        
                        <div class="flex items-center">
                            @if($receipt->sent_to_tax_officer)
                                <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                                </svg>
                                <span class="text-sm text-green-700 font-medium">Sent to Tax Officer</span>
                            @else
                                <svg class="w-5 h-5 text-gray-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"/>
                                </svg>
                                <span class="text-sm text-gray-600">Not sent to tax officer</span>
                            @endif
                        </div>

                        @if($receipt->pdf_path)
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/>
                            </svg>
                            <span class="text-sm text-green-700 font-medium">PDF Generated</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Delete Receipt -->
                <div class="bg-white shadow-lg rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Danger Zone</h3>
                    <form action="{{ route('receipts.destroy', $receipt) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this receipt? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                            class="w-full px-4 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 flex items-center justify-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete Receipt
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
