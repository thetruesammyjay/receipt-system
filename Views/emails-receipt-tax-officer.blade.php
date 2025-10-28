<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tax Receipt</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f5f5f5;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f5f5f5; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="650" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); padding: 40px; text-align: center; border-radius: 8px 8px 0 0;">
                            @if($receipt->company_logo)
                                <img src="{{ asset('storage/' . $receipt->company_logo) }}" alt="{{ $receipt->company_name }}" style="max-width: 150px; margin-bottom: 20px;">
                            @endif
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 300;">Tax Receipt Documentation</h1>
                            <p style="color: #ffffff; margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;">Official Transaction Record</p>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px;">
                            
                            <!-- Official Notice -->
                            <table width="100%" cellpadding="15" cellspacing="0" border="0" style="background-color: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 4px; margin-bottom: 30px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0; font-size: 13px; color: #1e40af; line-height: 1.6;">
                                            <strong>OFFICIAL TAX DOCUMENTATION</strong><br>
                                            This document contains official transaction records for tax compliance purposes. 
                                            All information provided is accurate and complete as of the transaction date.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Company Information -->
                            <h3 style="margin: 0 0 15px 0; font-size: 16px; color: #1f2937; font-weight: 600; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">
                                Merchant Information
                            </h3>
                            
                            <table width="100%" cellpadding="8" cellspacing="0" border="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td width="40%" style="font-size: 13px; color: #6b7280; vertical-align: top;">Business Name:</td>
                                    <td style="font-size: 13px; color: #1f2937; font-weight: 600;">{{ $receipt->company_name }}</td>
                                </tr>
                                @if($receipt->company_tax_id)
                                <tr>
                                    <td style="font-size: 13px; color: #6b7280; vertical-align: top;">Tax ID / VAT Number:</td>
                                    <td style="font-size: 13px; color: #1f2937; font-weight: 600;">{{ $receipt->company_tax_id }}</td>
                                </tr>
                                @endif
                                @if($receipt->company_address)
                                <tr>
                                    <td style="font-size: 13px; color: #6b7280; vertical-align: top;">Business Address:</td>
                                    <td style="font-size: 13px; color: #1f2937;">{{ $receipt->company_address }}</td>
                                </tr>
                                @endif
                                @if($receipt->company_phone)
                                <tr>
                                    <td style="font-size: 13px; color: #6b7280; vertical-align: top;">Contact Phone:</td>
                                    <td style="font-size: 13px; color: #1f2937;">{{ $receipt->company_phone }}</td>
                                </tr>
                                @endif
                                @if($receipt->company_email)
                                <tr>
                                    <td style="font-size: 13px; color: #6b7280; vertical-align: top;">Contact Email:</td>
                                    <td style="font-size: 13px; color: #1f2937;">{{ $receipt->company_email }}</td>
                                </tr>
                                @endif
                            </table>
                            
                            <!-- Transaction Details -->
                            <h3 style="margin: 0 0 15px 0; font-size: 16px; color: #1f2937; font-weight: 600; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">
                                Transaction Details
                            </h3>
                            
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f9fafb; border-radius: 6px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table width="100%" cellpadding="6" cellspacing="0" border="0">
                                            <tr>
                                                <td width="40%" style="font-size: 13px; color: #6b7280;">Receipt Number:</td>
                                                <td style="font-size: 13px; color: #1f2937; font-weight: 600;">{{ $receipt->receipt_number }}</td>
                                            </tr>
                                            @if($receipt->transaction_id)
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Transaction ID:</td>
                                                <td style="font-size: 13px; color: #1f2937; font-weight: 600;">{{ $receipt->transaction_id }}</td>
                                            </tr>
                                            @endif
                                            @if($receipt->order_id)
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Order ID:</td>
                                                <td style="font-size: 13px; color: #1f2937; font-weight: 600;">{{ $receipt->order_id }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Transaction Date:</td>
                                                <td style="font-size: 13px; color: #1f2937; font-weight: 600;">
                                                    {{ $receipt->transaction_date->format('F d, Y \a\t h:i A') }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Payment Method:</td>
                                                <td style="font-size: 13px; color: #1f2937; font-weight: 600;">
                                                    {{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Payment Status:</td>
                                                <td style="font-size: 13px; color: #1f2937; font-weight: 600;">
                                                    {{ ucfirst($receipt->payment_status) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Currency:</td>
                                                <td style="font-size: 13px; color: #1f2937; font-weight: 600;">{{ $receipt->currency }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Customer Information -->
                            <h3 style="margin: 0 0 15px 0; font-size: 16px; color: #1f2937; font-weight: 600; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">
                                Customer Information
                            </h3>
                            
                            <table width="100%" cellpadding="8" cellspacing="0" border="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td width="40%" style="font-size: 13px; color: #6b7280; vertical-align: top;">Customer Name:</td>
                                    <td style="font-size: 13px; color: #1f2937; font-weight: 600;">{{ $receipt->customer_name }}</td>
                                </tr>
                                <tr>
                                    <td style="font-size: 13px; color: #6b7280; vertical-align: top;">Customer Email:</td>
                                    <td style="font-size: 13px; color: #1f2937;">{{ $receipt->customer_email }}</td>
                                </tr>
                                @if($receipt->customer_phone)
                                <tr>
                                    <td style="font-size: 13px; color: #6b7280; vertical-align: top;">Customer Phone:</td>
                                    <td style="font-size: 13px; color: #1f2937;">{{ $receipt->customer_phone }}</td>
                                </tr>
                                @endif
                                @if($receipt->customer_address)
                                <tr>
                                    <td style="font-size: 13px; color: #6b7280; vertical-align: top;">Customer Address:</td>
                                    <td style="font-size: 13px; color: #1f2937;">{{ $receipt->customer_address }}</td>
                                </tr>
                                @endif
                            </table>
                            
                            <!-- Financial Breakdown -->
                            <h3 style="margin: 0 0 15px 0; font-size: 16px; color: #1f2937; font-weight: 600; border-bottom: 2px solid #e5e7eb; padding-bottom: 10px;">
                                Financial Breakdown
                            </h3>
                            
                            <table width="100%" cellpadding="12" cellspacing="0" border="0" style="margin-bottom: 20px; border: 1px solid #e5e7eb; border-radius: 6px;">
                                <thead>
                                    <tr style="background-color: #f3f4f6;">
                                        <th align="left" style="font-size: 12px; color: #374151; font-weight: 600; padding: 12px; border-bottom: 2px solid #e5e7eb;">Description</th>
                                        <th align="center" style="font-size: 12px; color: #374151; font-weight: 600; padding: 12px; border-bottom: 2px solid #e5e7eb;">Qty</th>
                                        <th align="right" style="font-size: 12px; color: #374151; font-weight: 600; padding: 12px; border-bottom: 2px solid #e5e7eb;">Unit Price</th>
                                        <th align="right" style="font-size: 12px; color: #374151; font-weight: 600; padding: 12px; border-bottom: 2px solid #e5e7eb;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($receipt->receipt_items as $item)
                                    <tr>
                                        <td style="font-size: 13px; color: #1f2937; padding: 10px; border-bottom: 1px solid #f3f4f6;">
                                            {{ $item['name'] }}
                                            @if(!empty($item['description']))
                                                <br><span style="font-size: 11px; color: #6b7280;">{{ $item['description'] }}</span>
                                            @endif
                                        </td>
                                        <td align="center" style="font-size: 13px; color: #4b5563; padding: 10px; border-bottom: 1px solid #f3f4f6;">
                                            {{ $item['quantity'] }}
                                        </td>
                                        <td align="right" style="font-size: 13px; color: #4b5563; padding: 10px; border-bottom: 1px solid #f3f4f6;">
                                            {{ $receipt->currency }} {{ number_format($item['price'], 2) }}
                                        </td>
                                        <td align="right" style="font-size: 13px; color: #1f2937; font-weight: 600; padding: 10px; border-bottom: 1px solid #f3f4f6;">
                                            {{ $receipt->currency }} {{ number_format($item['total'], 2) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <!-- Totals Summary -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom: 30px;">
                                <tr>
                                    <td width="60%">&nbsp;</td>
                                    <td width="40%">
                                        <table width="100%" cellpadding="8" cellspacing="0" border="0" style="background-color: #f9fafb; border-radius: 6px;">
                                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                                <td style="font-size: 13px; color: #6b7280;">Subtotal:</td>
                                                <td align="right" style="font-size: 13px; color: #1f2937; font-weight: 600;">
                                                    {{ $receipt->currency }} {{ number_format($receipt->subtotal, 2) }}
                                                </td>
                                            </tr>
                                            @if($receipt->tax_amount > 0)
                                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                                <td style="font-size: 13px; color: #6b7280;">Tax:</td>
                                                <td align="right" style="font-size: 13px; color: #1f2937; font-weight: 600;">
                                                    {{ $receipt->currency }} {{ number_format($receipt->tax_amount, 2) }}
                                                </td>
                                            </tr>
                                            @endif
                                            @if($receipt->discount_amount > 0)
                                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                                <td style="font-size: 13px; color: #6b7280;">Discount:</td>
                                                <td align="right" style="font-size: 13px; color: #dc2626; font-weight: 600;">
                                                    -{{ $receipt->currency }} {{ number_format($receipt->discount_amount, 2) }}
                                                </td>
                                            </tr>
                                            @endif
                                            @if($receipt->shipping_fee > 0)
                                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                                <td style="font-size: 13px; color: #6b7280;">Shipping:</td>
                                                <td align="right" style="font-size: 13px; color: #1f2937; font-weight: 600;">
                                                    {{ $receipt->currency }} {{ number_format($receipt->shipping_fee, 2) }}
                                                </td>
                                            </tr>
                                            @endif
                                            <tr style="background-color: #1e3a8a;">
                                                <td style="font-size: 14px; color: #ffffff; font-weight: 600; padding: 12px 8px; border-radius: 0 0 0 6px;">
                                                    TOTAL:
                                                </td>
                                                <td align="right" style="font-size: 16px; color: #ffffff; font-weight: 700; padding: 12px 8px; border-radius: 0 0 6px 0;">
                                                    {{ $receipt->currency }} {{ number_format($receipt->total_amount, 2) }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Additional Notes -->
                            @if($receipt->notes)
                            <h3 style="margin: 0 0 10px 0; font-size: 14px; color: #1f2937; font-weight: 600;">Additional Notes:</h3>
                            <div style="background-color: #fffbeb; padding: 15px; border-left: 4px solid #f59e0b; border-radius: 4px; margin-bottom: 30px;">
                                <p style="margin: 0; font-size: 12px; color: #92400e; line-height: 1.6;">
                                    {{ $receipt->notes }}
                                </p>
                            </div>
                            @endif
                            
                            <!-- Verification -->
                            <table width="100%" cellpadding="15" cellspacing="0" border="0" style="background-color: #ecfdf5; border: 1px solid #10b981; border-radius: 4px; margin-bottom: 20px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0 0 8px 0; font-size: 13px; color: #065f46; font-weight: 600;">
                                            ✓ Document Verification
                                        </p>
                                        <p style="margin: 0; font-size: 12px; color: #047857; line-height: 1.5;">
                                            This document is an official record of the transaction. All amounts and details have been verified and are accurate as of {{ now()->format('F d, Y \a\t h:i A') }}.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Contact -->
                            <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #6b7280;">
                                For verification or inquiries regarding this transaction, please contact:<br>
                                <strong>{{ $receipt->company_email }}</strong>
                                @if($receipt->company_phone)
                                    | Phone: {{ $receipt->company_phone }}
                                @endif
                            </p>
                            
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #1f2937; padding: 30px; text-align: center; border-radius: 0 0 8px 8px; color: #ffffff;">
                            <p style="margin: 0 0 5px 0; font-size: 13px; font-weight: 600;">
                                {{ $receipt->company_name }}
                            </p>
                            <p style="margin: 0 0 15px 0; font-size: 11px; color: #d1d5db;">
                                Official Tax Documentation | Receipt #{{ $receipt->receipt_number }}
                            </p>
                            <p style="margin: 0; font-size: 10px; color: #9ca3af;">
                                This is an automated system-generated document for tax compliance purposes.
                            </p>
                        </td>
                    </tr>
                    
                </table>
                
                <!-- Legal Disclaimer -->
                <table width="650" cellpadding="20" cellspacing="0" border="0">
                    <tr>
                        <td align="center" style="font-size: 10px; color: #9ca3af; line-height: 1.5;">
                            CONFIDENTIAL TAX DOCUMENT - This email and its attachments contain confidential information<br>
                            intended solely for tax compliance and official record-keeping purposes.<br>
                            © {{ date('Y') }} {{ $receipt->company_name }}. All rights reserved.
                        </td>
                    </tr>
                </table>
                
            </td>
        </tr>
    </table>
</body>
</html>
