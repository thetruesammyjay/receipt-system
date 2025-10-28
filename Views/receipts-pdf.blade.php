<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - {{ $receipt->receipt_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
            padding: 20px;
        }
        
        .receipt-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #2563eb;
            padding: 30px;
        }
        
        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 20px;
        }
        
        .header-left {
            display: table-cell;
            width: 60%;
            vertical-align: top;
        }
        
        .header-right {
            display: table-cell;
            width: 40%;
            vertical-align: top;
            text-align: right;
        }
        
        .logo {
            max-width: 150px;
            max-height: 80px;
            margin-bottom: 10px;
        }
        
        .company-info {
            color: #555;
            font-size: 11px;
            line-height: 1.4;
        }
        
        .receipt-title {
            font-size: 28px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 5px;
        }
        
        .receipt-number {
            font-size: 14px;
            color: #666;
            margin-bottom: 3px;
        }
        
        .receipt-date {
            font-size: 11px;
            color: #666;
        }
        
        .info-section {
            display: table;
            width: 100%;
            margin-bottom: 25px;
        }
        
        .info-left, .info-right {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        
        .info-box {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 5px;
            margin-right: 10px;
        }
        
        .info-right .info-box {
            margin-right: 0;
            margin-left: 10px;
        }
        
        .info-title {
            font-size: 13px;
            font-weight: bold;
            color: #2563eb;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .info-content {
            font-size: 11px;
            line-height: 1.6;
        }
        
        .info-content strong {
            color: #1f2937;
        }
        
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        
        .items-table thead {
            background: #2563eb;
            color: white;
        }
        
        .items-table th {
            padding: 12px 8px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 600;
        }
        
        .items-table th:last-child,
        .items-table td:last-child {
            text-align: right;
        }
        
        .items-table tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }
        
        .items-table tbody tr:last-child {
            border-bottom: 2px solid #2563eb;
        }
        
        .items-table td {
            padding: 10px 8px;
            font-size: 11px;
        }
        
        .items-table .item-description {
            color: #6b7280;
            font-size: 10px;
        }
        
        .totals-section {
            width: 100%;
            margin-bottom: 25px;
        }
        
        .totals-table {
            width: 350px;
            float: right;
            border-collapse: collapse;
        }
        
        .totals-table td {
            padding: 8px 12px;
            font-size: 11px;
        }
        
        .totals-table td:first-child {
            text-align: right;
            color: #6b7280;
        }
        
        .totals-table td:last-child {
            text-align: right;
            font-weight: 500;
        }
        
        .totals-table .subtotal-row {
            border-bottom: 1px solid #e5e7eb;
        }
        
        .totals-table .total-row {
            background: #2563eb;
            color: white;
            font-weight: bold;
            font-size: 13px;
        }
        
        .totals-table .total-row td {
            padding: 12px;
        }
        
        .payment-info {
            clear: both;
            background: #fef3c7;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #f59e0b;
            margin-bottom: 20px;
        }
        
        .payment-info-title {
            font-size: 12px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 8px;
        }
        
        .payment-info-content {
            font-size: 11px;
            color: #78350f;
        }
        
        .payment-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-completed {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .status-refunded {
            background: #e0e7ff;
            color: #3730a3;
        }
        
        .notes-section {
            background: #f9fafb;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .notes-title {
            font-size: 12px;
            font-weight: bold;
            color: #374151;
            margin-bottom: 8px;
        }
        
        .notes-content {
            font-size: 11px;
            color: #6b7280;
            line-height: 1.6;
        }
        
        .footer {
            text-align: center;
            border-top: 2px solid #e5e7eb;
            padding-top: 20px;
            margin-top: 30px;
            font-size: 10px;
            color: #9ca3af;
        }
        
        .footer strong {
            color: #6b7280;
        }
        
        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 100px;
            color: rgba(37, 99, 235, 0.05);
            font-weight: bold;
            z-index: -1;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <!-- Watermark -->
        <div class="watermark">RECEIPT</div>
        
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                @if($receipt->company_logo)
                    <img src="{{ public_path('storage/' . $receipt->company_logo) }}" alt="Company Logo" class="logo">
                @endif
                <div class="company-info">
                    <strong style="font-size: 14px; color: #1f2937;">{{ $receipt->company_name }}</strong><br>
                    @if($receipt->company_address)
                        {{ $receipt->company_address }}<br>
                    @endif
                    @if($receipt->company_phone)
                        Phone: {{ $receipt->company_phone }}<br>
                    @endif
                    @if($receipt->company_email)
                        Email: {{ $receipt->company_email }}<br>
                    @endif
                    @if($receipt->company_tax_id)
                        Tax ID: {{ $receipt->company_tax_id }}
                    @endif
                </div>
            </div>
            <div class="header-right">
                <div class="receipt-title">RECEIPT</div>
                <div class="receipt-number"><strong>Receipt #:</strong> {{ $receipt->receipt_number }}</div>
                <div class="receipt-date"><strong>Date:</strong> {{ $receipt->transaction_date->format('M d, Y h:i A') }}</div>
                @if($receipt->transaction_id)
                    <div class="receipt-date"><strong>Transaction ID:</strong> {{ $receipt->transaction_id }}</div>
                @endif
            </div>
        </div>
        
        <!-- Bill To & Transaction Info -->
        <div class="info-section">
            <div class="info-left">
                <div class="info-box">
                    <div class="info-title">Bill To</div>
                    <div class="info-content">
                        <strong>{{ $receipt->customer_name }}</strong><br>
                        @if($receipt->customer_address)
                            {{ $receipt->customer_address }}<br>
                        @endif
                        @if($receipt->customer_phone)
                            Phone: {{ $receipt->customer_phone }}<br>
                        @endif
                        Email: {{ $receipt->customer_email }}
                    </div>
                </div>
            </div>
            <div class="info-right">
                <div class="info-box">
                    <div class="info-title">Payment Information</div>
                    <div class="info-content">
                        <strong>Method:</strong> {{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}<br>
                        <strong>Status:</strong> 
                        <span class="payment-status status-{{ $receipt->payment_status }}">
                            {{ ucfirst($receipt->payment_status) }}
                        </span><br>
                        <strong>Currency:</strong> {{ $receipt->currency }}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 40%;">Item Description</th>
                    <th style="width: 15%; text-align: center;">Quantity</th>
                    <th style="width: 20%; text-align: right;">Unit Price</th>
                    <th style="width: 25%; text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($receipt->receipt_items as $item)
                <tr>
                    <td>
                        <strong>{{ $item['name'] }}</strong>
                        @if(!empty($item['description']))
                            <br><span class="item-description">{{ $item['description'] }}</span>
                        @endif
                    </td>
                    <td style="text-align: center;">{{ $item['quantity'] }}</td>
                    <td style="text-align: right;">{{ $receipt->currency }} {{ number_format($item['price'], 2) }}</td>
                    <td style="text-align: right;">{{ $receipt->currency }} {{ number_format($item['total'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Totals -->
        <div class="totals-section">
            <table class="totals-table">
                <tr class="subtotal-row">
                    <td>Subtotal:</td>
                    <td>{{ $receipt->currency }} {{ number_format($receipt->subtotal, 2) }}</td>
                </tr>
                
                @if($receipt->tax_amount > 0)
                <tr class="subtotal-row">
                    <td>Tax:</td>
                    <td>{{ $receipt->currency }} {{ number_format($receipt->tax_amount, 2) }}</td>
                </tr>
                @endif
                
                @if($receipt->discount_amount > 0)
                <tr class="subtotal-row">
                    <td>Discount:</td>
                    <td>-{{ $receipt->currency }} {{ number_format($receipt->discount_amount, 2) }}</td>
                </tr>
                @endif
                
                @if($receipt->shipping_fee > 0)
                <tr class="subtotal-row">
                    <td>Shipping:</td>
                    <td>{{ $receipt->currency }} {{ number_format($receipt->shipping_fee, 2) }}</td>
                </tr>
                @endif
                
                <tr class="total-row">
                    <td>TOTAL:</td>
                    <td>{{ $receipt->currency }} {{ number_format($receipt->total_amount, 2) }}</td>
                </tr>
            </table>
        </div>
        
        <!-- Payment Info -->
        <div class="payment-info">
            <div class="payment-info-title">Payment Received</div>
            <div class="payment-info-content">
                This receipt confirms that payment of <strong>{{ $receipt->currency }} {{ number_format($receipt->total_amount, 2) }}</strong> 
                was {{ $receipt->payment_status === 'completed' ? 'successfully received' : strtolower($receipt->payment_status) }} 
                via {{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }} 
                on {{ $receipt->transaction_date->format('F d, Y \a\t h:i A') }}.
            </div>
        </div>
        
        <!-- Notes -->
        @if($receipt->notes)
        <div class="notes-section">
            <div class="notes-title">Additional Notes</div>
            <div class="notes-content">{{ $receipt->notes }}</div>
        </div>
        @endif
        
        <!-- Footer -->
        <div class="footer">
            <strong>Thank you for your business!</strong><br>
            This is a computer-generated receipt and does not require a signature.<br>
            For questions regarding this receipt, please contact {{ $receipt->company_email ?? 'our support team' }}.<br>
            <br>
            <em>Generated on {{ now()->format('F d, Y \a\t h:i A') }}</em>
        </div>
    </div>
</body>
</html>
