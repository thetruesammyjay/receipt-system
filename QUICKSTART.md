# Quick Start Guide - Receipt Generation System

## 5-Minute Setup

### 1. Install DomPDF
```bash
composer require barryvdh/laravel-dompdf
```

### 2. Run Database Migration
```bash
php artisan migrate
```

### 3. Create Storage Directories
```bash
mkdir -p storage/app/public/receipts/{pdf,logos}
php artisan storage:link
```

### 4. Configure Environment
Add to your `.env`:
```env
RECEIPT_COMPANY_NAME="My Company"
RECEIPT_COMPANY_EMAIL="info@company.com"
```

### 5. Test the System

Visit: `http://your-app.local/receipts/create`

Fill in:
- Customer name and email
- Add at least one item
- Click "Create Receipt"

Done! 🎉

## Common Use Cases

### Use Case 1: Send Receipt After Order Completion

```php
// In your OrderController after payment success
use App\Services\ReceiptService;

$receiptService = new ReceiptService();
$receipt = $receiptService->generateFromOrder($order->id);

// Send to customer
Mail::to($order->customer_email)
    ->send(new ReceiptMail($receipt, 'customer'));
```

### Use Case 2: Manual Receipt Creation

1. Go to `/receipts/create`
2. Fill in company and customer details
3. Add items with quantities and prices
4. Set payment method and status
5. Add tax rate if applicable
6. Click "Create Receipt"
7. Use "Send to Customer" button on receipt page

### Use Case 3: Monthly Tax Reporting

```php
// Generate receipts for tax reporting
$receipts = Receipt::dateRange(
    now()->startOfMonth(),
    now()->endOfMonth()
)->where('payment_status', 'completed')->get();

// Send to tax officer
foreach($receipts as $receipt) {
    Mail::to('tax@government.com')
        ->send(new ReceiptMail($receipt, 'tax_officer'));
}
```

## Customization Quick Tips

### Change Receipt Number Format
Edit `app/Models/Receipt.php`:
```php
public static function generateReceiptNumber()
{
    return 'INV-' . date('Y') . '-' . str_pad(random_int(1, 9999), 4, '0', STR_PAD_LEFT);
}
```

### Change PDF Colors
Edit `resources/views/receipts/pdf.blade.php`:
```css
/* Find and change these colors */
.header {
    border-bottom: 3px solid #YOUR_COLOR;
}
```

### Add Company Logo by Default
Set in `config/receipt.php`:
```php
'company_logo' => 'receipts/logos/default-logo.png',
```

## Testing Checklist

- [ ] Create a test receipt
- [ ] Generate PDF and verify it looks correct
- [ ] Send test email to yourself
- [ ] Upload custom logo
- [ ] Test with multiple currencies
- [ ] Test with tax calculations
- [ ] Test with discounts
- [ ] Filter receipts by date range
- [ ] Download PDF receipt
- [ ] Edit existing receipt

## Troubleshooting Quick Fixes

**Problem**: "Class 'Barryvdh\DomPDF\PDF' not found"
```bash
composer require barryvdh/laravel-dompdf
php artisan config:clear
```

**Problem**: "Storage not found"
```bash
php artisan storage:link
mkdir -p storage/app/public/receipts/{pdf,logos}
```

**Problem**: Email not sending
```bash
# Test email configuration
php artisan tinker
>>> Mail::raw('Test', fn($m) => $m->to('your@email.com'));
```

**Problem**: PDF not displaying logo
- Check logo path in storage/app/public/receipts/logos
- Ensure public_path() returns correct path
- Use absolute path in PDF template

## Next Steps

1. **Customize Branding**: Upload your logo and set company colors
2. **Configure Email**: Set up proper SMTP settings
3. **Set Up Automation**: Auto-generate receipts after orders
4. **Add Authorization**: Implement policies for access control
5. **Configure Backups**: Ensure receipt data is backed up regularly

## Support Resources

- Full Documentation: See README.md
- Laravel Docs: https://laravel.com/docs
- DomPDF Docs: https://github.com/barryvdh/laravel-dompdf

---

Need help? Check the full README.md for detailed documentation!
