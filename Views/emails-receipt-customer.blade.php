<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Receipt</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f5f5f5;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f5f5f5; padding: 20px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" border="0" style="background-color: #ffffff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px; text-align: center; border-radius: 8px 8px 0 0;">
                            @if($receipt->company_logo)
                                <img src="{{ asset('storage/' . $receipt->company_logo) }}" alt="{{ $receipt->company_name }}" style="max-width: 150px; margin-bottom: 20px;">
                            @endif
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; font-weight: 300;">Receipt Confirmation</h1>
                            <p style="color: #ffffff; margin: 10px 0 0 0; font-size: 14px; opacity: 0.9;">Thank you for your purchase!</p>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px;">
                            
                            <!-- Greeting -->
                            <p style="margin: 0 0 20px 0; font-size: 16px; color: #333333;">
                                Hello <strong>{{ $receipt->customer_name }}</strong>,
                            </p>
                            
                            <p style="margin: 0 0 30px 0; font-size: 14px; line-height: 1.6; color: #666666;">
                                Thank you for your purchase! This email contains your receipt for the recent transaction. 
                                Please find the details below and the attached PDF receipt for your records.
                            </p>
                            
                            <!-- Receipt Details Box -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f8f9fa; border-radius: 6px; margin-bottom: 30px;">
                                <tr>
                                    <td style="padding: 25px;">
                                        <table width="100%" cellpadding="5" cellspacing="0" border="0">
                                            <tr>
                                                <td style="font-size: 13px; color: #666666;">Receipt Number:</td>
                                                <td align="right" style="font-size: 13px; color: #333333; font-weight: 600;">
                                                    {{ $receipt->receipt_number }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #666666;">Transaction Date:</td>
                                                <td align="right" style="font-size: 13px; color: #333333; font-weight: 600;">
                                                    {{ $receipt->transaction_date->format('M d, Y h:i A') }}
                                                </td>
                                            </tr>
                                            @if($receipt->transaction_id)
                                            <tr>
                                                <td style="font-size: 13px; color: #666666;">Transaction ID:</td>
                                                <td align="right" style="font-size: 13px; color: #333333; font-weight: 600;">
                                                    {{ $receipt->transaction_id }}
                                                </td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td style="font-size: 13px; color: #666666;">Payment Method:</td>
                                                <td align="right" style="font-size: 13px; color: #333333; font-weight: 600;">
                                                    {{ ucwords(str_replace('_', ' ', $receipt->payment_method)) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="2" style="padding-top: 15px; border-top: 1px solid #dee2e6;">
                                                    <table width="100%" cellpadding="5" cellspacing="0" border="0">
                                                        <tr>
                                                            <td style="font-size: 16px; color: #333333; font-weight: 600;">Total Amount:</td>
                                                            <td align="right" style="font-size: 20px; color: #667eea; font-weight: 700;">
                                                                {{ $receipt->currency }} {{ number_format($receipt->total_amount, 2) }}
                                                            </td>
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Order Items -->
                            <h3 style="margin: 0 0 15px 0; font-size: 16px; color: #333333; font-weight: 600;">Order Items:</h3>
                            <table width="100%" cellpadding="8" cellspacing="0" border="0" style="margin-bottom: 30px; border: 1px solid #e0e0e0; border-radius: 6px;">
                                <thead>
                                    <tr style="background-color: #f8f9fa;">
                                        <th align="left" style="font-size: 12px; color: #666666; font-weight: 600; padding: 12px 10px; border-bottom: 2px solid #e0e0e0;">Item</th>
                                        <th align="center" style="font-size: 12px; color: #666666; font-weight: 600; padding: 12px 10px; border-bottom: 2px solid #e0e0e0;">Qty</th>
                                        <th align="right" style="font-size: 12px; color: #666666; font-weight: 600; padding: 12px 10px; border-bottom: 2px solid #e0e0e0;">Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($receipt->receipt_items as $item)
                                    <tr>
                                        <td style="font-size: 13px; color: #333333; padding: 10px; border-bottom: 1px solid #f0f0f0;">
                                            <strong>{{ $item['name'] }}</strong>
                                            @if(!empty($item['description']))
                                                <br><span style="font-size: 11px; color: #999999;">{{ $item['description'] }}</span>
                                            @endif
                                        </td>
                                        <td align="center" style="font-size: 13px; color: #666666; padding: 10px; border-bottom: 1px solid #f0f0f0;">
                                            {{ $item['quantity'] }}
                                        </td>
                                        <td align="right" style="font-size: 13px; color: #333333; padding: 10px; border-bottom: 1px solid #f0f0f0;">
                                            {{ $receipt->currency }} {{ number_format($item['total'], 2) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            
                            <!-- Payment Status -->
                            <table width="100%" cellpadding="15" cellspacing="0" border="0" style="background-color: #d1fae5; border-left: 4px solid #10b981; border-radius: 4px; margin-bottom: 30px;">
                                <tr>
                                    <td>
                                        <p style="margin: 0; font-size: 14px; color: #065f46;">
                                            <strong>✓ Payment Status:</strong> {{ ucfirst($receipt->payment_status) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            
                            <!-- Additional Notes -->
                            @if($receipt->notes)
                            <div style="background-color: #fff8e1; padding: 15px; border-left: 4px solid #ffc107; border-radius: 4px; margin-bottom: 30px;">
                                <p style="margin: 0; font-size: 12px; color: #856404;">
                                    <strong>Note:</strong> {{ $receipt->notes }}
                                </p>
                            </div>
                            @endif
                            
                            <!-- Support Info -->
                            <p style="margin: 0 0 10px 0; font-size: 14px; line-height: 1.6; color: #666666;">
                                If you have any questions about this receipt, please don't hesitate to contact us at 
                                <a href="mailto:{{ $receipt->company_email }}" style="color: #667eea; text-decoration: none;">{{ $receipt->company_email }}</a>
                                @if($receipt->company_phone)
                                    or call us at {{ $receipt->company_phone }}
                                @endif.
                            </p>
                            
                            <p style="margin: 20px 0 0 0; font-size: 14px; line-height: 1.6; color: #666666;">
                                Thank you for choosing {{ $receipt->company_name }}!
                            </p>
                            
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 30px; text-align: center; border-radius: 0 0 8px 8px; border-top: 1px solid #e0e0e0;">
                            <p style="margin: 0 0 10px 0; font-size: 14px; color: #333333; font-weight: 600;">
                                {{ $receipt->company_name }}
                            </p>
                            @if($receipt->company_address)
                                <p style="margin: 0 0 5px 0; font-size: 12px; color: #666666;">
                                    {{ $receipt->company_address }}
                                </p>
                            @endif
                            @if($receipt->company_phone)
                                <p style="margin: 0 0 5px 0; font-size: 12px; color: #666666;">
                                    Phone: {{ $receipt->company_phone }}
                                </p>
                            @endif
                            @if($receipt->company_email)
                                <p style="margin: 0 0 15px 0; font-size: 12px; color: #666666;">
                                    Email: {{ $receipt->company_email }}
                                </p>
                            @endif
                            <p style="margin: 0; font-size: 11px; color: #999999;">
                                This is an automated email. Please do not reply directly to this message.
                            </p>
                        </td>
                    </tr>
                    
                </table>
                
                <!-- Legal Notice -->
                <table width="600" cellpadding="20" cellspacing="0" border="0">
                    <tr>
                        <td align="center" style="font-size: 11px; color: #999999; line-height: 1.5;">
                            © {{ date('Y') }} {{ $receipt->company_name }}. All rights reserved.<br>
                            This email and any attachments are confidential and intended solely for the recipient.
                        </td>
                    </tr>
                </table>
                
            </td>
        </tr>
    </table>
</body>
</html>
