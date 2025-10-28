# Laravel E-Commerce Receipt Generation System

A complete, professional receipt generation system for Laravel e-commerce applications with support for PDF generation, email delivery to customers and tax officers, and customizable company branding.

## Features

✨ **Core Features:**
- Create, edit, and manage transaction receipts
- Generate professional PDF receipts with company branding
- Custom logo upload support
- Automatic receipt number generation
- Multiple payment method support
- Tax calculations with configurable rates
- Discount and shipping fee handling
- Multi-currency support

📧 **Email Capabilities:**
- Send receipts to customers with beautiful HTML email templates
- Send receipts to tax officers for compliance
- Separate email templates for customers vs. tax officers
- PDF attachment automatically included
- Customizable email subjects and content

💼 **Business Features:**
- Track payment status (completed, pending, failed, refunded)
- Multiple items per receipt
- Item descriptions and quantities
- Comprehensive financial breakdown
- Notes and additional information
- Receipt filtering and search
- Date range filtering
- Bulk receipt generation from orders

🎨 **Customization:**
- Upload custom company logo
- Configure company information (name, address, phone, email, tax ID)
- Customizable currency settings
- Configurable tax rates
- Professional PDF templates
- Responsive email templates

## Requirements

- PHP >= 8.1
- Laravel >= 10.0
- MySQL/PostgreSQL/SQLite
- Composer
- DomPDF package (for PDF generation)

## Installation

### Step 1: Install Dependencies

```bash
# Install Laravel DomPDF
composer require barryvdh/laravel-dompdf
```

### Step 2: Publish DomPDF Configuration (Optional)

```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### Step 3: Copy Files to Your Laravel Project

Copy the files from this receipt system to your Laravel application:

```bash
# Copy Model
cp Models/Receipt.php app/Models/

# Copy Controller
cp Controllers/ReceiptController.php app/Http/Controllers/

# Copy Service
cp Services/ReceiptService.php app/Services/

# Copy Mail Class
cp Mail/ReceiptMail.php app/Mail/

# Copy Migration
cp Migrations/2024_01_01_000001_create_receipts_table.php database/migrations/

# Copy Configuration
cp Config/receipt.php config/

# Copy Views
mkdir -p resources/views/receipts
mkdir -p resources/views/emails
cp Views/receipts-*.blade.php resources/views/receipts/
cp Views/emails-*.blade.php resources/views/emails/

# Rename views to proper format
mv resources/views/receipts/receipts-create.blade.php resources/views/receipts/create.blade.php
mv resources/views/receipts/receipts-index.blade.php resources/views/receipts/index.blade.php
mv resources/views/receipts/receipts-pdf.blade.php resources/views/receipts/pdf.blade.php
mv resources/views/emails/emails-receipt-customer.blade.php resources/views/emails/receipt-customer.blade.php
mv resources/views/emails/emails-receipt-tax-officer.blade.php resources/views/emails/receipt-tax-officer.blade.php
```

### Step 4: Add Routes

Add to your `routes/web.php`:

```php
use App\Http\Controllers\ReceiptController;

Route::prefix('receipts')->name('receipts.')->middleware(['auth'])->group(function () {
    Route::get('/', [ReceiptController::class, 'index'])->name('index');
    Route::get('/create', [ReceiptController::class, 'create'])->name('create');
    Route::post('/', [ReceiptController::class, 'store'])->name('store');
    Route::get('/{receipt}', [ReceiptController::class, 'show'])->name('show');
    Route::get('/{receipt}/edit', [ReceiptController::class, 'edit'])->name('edit');
    Route::put('/{receipt}', [ReceiptController::class, 'update'])->name('update');
    Route::delete('/{receipt}', [ReceiptController::class, 'destroy'])->name('destroy');
    Route::get('/{receipt}/preview', [ReceiptController::class, 'preview'])->name('preview');
    Route::get('/{receipt}/download', [ReceiptController::class, 'downloadPDF'])->name('download');
    Route::post('/{receipt}/send-customer', [ReceiptController::class, 'sendToCustomer'])->name('send-customer');
    Route::post('/{receipt}/send-tax-officer', [ReceiptController::class, 'sendToTaxOfficer'])->name('send-tax-officer');
    Route::post('/bulk-generate', [ReceiptController::class, 'bulkGenerate'])->name('bulk-generate');
});
```

### Step 5: Run Migrations

```bash
php artisan migrate
```

### Step 6: Create Storage Directories

```bash
php artisan storage:link
mkdir -p storage/app/public/receipts/{pdf,logos,exports}
```

### Step 7: Configure Environment Variables

Add to your `.env` file:

```env
# Receipt Configuration
RECEIPT_COMPANY_NAME="Your Company Name"
RECEIPT_COMPANY_ADDRESS="123 Business St, City, State 12345"
RECEIPT_COMPANY_PHONE="+1-234-567-8900"
RECEIPT_COMPANY_EMAIL="info@yourcompany.com"
RECEIPT_COMPANY_TAX_ID="TAX-123456789"
RECEIPT_PREFIX="RCP"
RECEIPT_CURRENCY="USD"
RECEIPT_TAX_RATE=0
RECEIPT_SEND_CUSTOMER_COPY=true
RECEIPT_AUTO_SEND=false
```

### Step 8: Configure Mail Settings

Ensure your mail settings are configured in `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourcompany.com"
MAIL_FROM_NAME="${APP_NAME}"
```

## Usage

### Creating a Receipt

1. Navigate to `/receipts/create`
2. Fill in company information (or use defaults from config)
3. Enter customer details
4. Add transaction information
5. Add line items
6. Configure tax, discount, and shipping
7. Click "Create Receipt"

### Programmatically Creating a Receipt

```php
use App\Models\Receipt;
use App\Services\ReceiptService;

$receiptService = new ReceiptService();

// Prepare receipt data
$data = [
    'customer_name' => 'John Doe',
    'customer_email' => 'john@example.com',
    'customer_phone' => '+1-234-567-8900',
    'customer_address' => '456 Customer Ave',
    'payment_method' => 'credit_card',
    'payment_status' => 'completed',
    'currency' => 'USD',
    'transaction_date' => now(),
    'items' => [
        [
            'name' => 'Product 1',
            'description' => 'Product description',
            'quantity' => 2,
            'price' => 29.99,
            'total' => 59.98
        ],
        [
            'name' => 'Product 2',
            'quantity' => 1,
            'price' => 49.99,
            'total' => 49.99
        ]
    ],
    'subtotal' => 109.97,
    'tax_amount' => 10.99,
    'discount_amount' => 0,
    'shipping_fee' => 5.00,
    'total_amount' => 125.96,
    'company_name' => 'Your Company',
    'company_address' => '123 Business St',
    'company_email' => 'info@company.com',
    'receipt_items' => [] // Will be filled from items
];

// Create receipt
$receipt = Receipt::create([
    'receipt_number' => Receipt::generateReceiptNumber(),
    'transaction_id' => 'TXN-' . time(),
    ...$data
]);

// Generate PDF
$pdfPath = $receiptService->generatePDF($receipt);
$receipt->update(['pdf_path' => $pdfPath]);
```

### Sending Receipt to Customer

```php
use App\Mail\ReceiptMail;
use Illuminate\Support\Facades\Mail;

$receipt = Receipt::find(1);

Mail::to($receipt->customer_email)
    ->send(new ReceiptMail($receipt, 'customer'));

$receipt->update(['sent_to_customer' => true]);
```

### Sending Receipt to Tax Officer

```php
$taxOfficerEmail = 'tax.office@government.com';

Mail::to($taxOfficerEmail)
    ->send(new ReceiptMail($receipt, 'tax_officer'));

$receipt->update(['sent_to_tax_officer' => true]);
```

### Generating Receipts from Orders

If you have an Order model, you can automatically generate receipts:

```php
use App\Services\ReceiptService;

$receiptService = new ReceiptService();

// Generate receipt from order
$orderId = 123;
$receipt = $receiptService->generateFromOrder($orderId);
```

### Downloading Receipt PDF

```php
use Illuminate\Support\Facades\Storage;

$receipt = Receipt::find(1);

return Storage::disk('public')->download(
    $receipt->pdf_path,
    "receipt_{$receipt->receipt_number}.pdf"
);
```

## API Reference

### Receipt Model Methods

```php
// Generate unique receipt number
$receiptNumber = Receipt::generateReceiptNumber();

// Query scopes
$receipts = Receipt::dateRange($startDate, $endDate)->get();
$receipts = Receipt::paymentStatus('completed')->get();

// Formatted attributes
$receipt->formatted_total; // "USD 125.96"
$receipt->formatted_subtotal;
$receipt->formatted_tax;
```

### ReceiptService Methods

```php
$service = new ReceiptService();

// Generate PDF
$pdfPath = $service->generatePDF($receipt);

// Generate from order
$receipt = $service->generateFromOrder($orderId);

// Calculate totals
$totals = $service->calculateTotals($items, $taxRate, $discount, $shipping);

// Get statistics
$stats = $service->getStatistics($startDate, $endDate);

// Export to CSV
$csvPath = $service->exportToCSV($receipts);
```

## Customization

### Customizing PDF Template

Edit `resources/views/receipts/pdf.blade.php` to customize the PDF layout, colors, and structure.

### Customizing Email Templates

Edit:
- `resources/views/emails/receipt-customer.blade.php` for customer emails
- `resources/views/emails/receipt-tax-officer.blade.php` for tax officer emails

### Adding Custom Fields

1. Add fields to migration:
```php
$table->string('custom_field')->nullable();
```

2. Add to model fillable array:
```php
protected $fillable = [
    // ... existing fields
    'custom_field',
];
```

3. Update views to include the new field

### Changing Receipt Number Format

Edit the `generateReceiptNumber()` method in `app/Models/Receipt.php`:

```php
public static function generateReceiptNumber()
{
    $prefix = config('receipt.receipt_prefix', 'RCP');
    $date = now()->format('Ymd');
    // Your custom logic here
    return $prefix . $date . '-' . rand(1000, 9999);
}
```

## Configuration

All configuration options are in `config/receipt.php`:

```php
return [
    'company_name' => env('RECEIPT_COMPANY_NAME'),
    'company_address' => env('RECEIPT_COMPANY_ADDRESS'),
    'company_phone' => env('RECEIPT_COMPANY_PHONE'),
    'company_email' => env('RECEIPT_COMPANY_EMAIL'),
    'company_tax_id' => env('RECEIPT_COMPANY_TAX_ID'),
    'default_currency' => env('RECEIPT_CURRENCY', 'USD'),
    'tax_rate' => env('RECEIPT_TAX_RATE', 0),
    'payment_methods' => [ /* ... */ ],
    'currencies' => [ /* ... */ ],
];
```

## Security Considerations

1. **Authentication**: Always protect receipt routes with authentication middleware
2. **Authorization**: Implement authorization policies to control who can view/edit receipts
3. **Input Validation**: All inputs are validated in the controller
4. **File Upload**: Logo uploads are validated for type and size
5. **SQL Injection**: Uses Laravel's query builder and Eloquent ORM
6. **XSS Prevention**: Blade templates automatically escape output

## Troubleshooting

### PDF Generation Issues

**Problem**: PDFs not generating
**Solution**: 
```bash
composer require barryvdh/laravel-dompdf
php artisan config:clear
```

### Email Not Sending

**Problem**: Emails not being delivered
**Solution**: Check your mail configuration in `.env` and test with:
```bash
php artisan tinker
Mail::raw('Test', function($msg) { $msg->to('test@example.com'); });
```

### Storage Permission Issues

**Problem**: Cannot save PDFs/logos
**Solution**:
```bash
chmod -R 775 storage/app/public/receipts
php artisan storage:link
```

### Missing Views

**Problem**: View not found errors
**Solution**: Ensure all blade files are in correct directories:
- `resources/views/receipts/`
- `resources/views/emails/`

## Database Schema

The `receipts` table includes:

- **Identification**: `id`, `receipt_number`, `transaction_id`, `order_id`
- **Customer Info**: `customer_name`, `customer_email`, `customer_phone`, `customer_address`
- **Financial**: `subtotal`, `tax_amount`, `discount_amount`, `shipping_fee`, `total_amount`
- **Payment**: `payment_method`, `payment_status`, `currency`, `transaction_date`
- **Company**: `company_name`, `company_address`, `company_phone`, `company_email`, `company_tax_id`, `company_logo`
- **Items**: `receipt_items` (JSON)
- **Tracking**: `status`, `sent_to_customer`, `sent_to_tax_officer`, `pdf_path`
- **Timestamps**: `created_at`, `updated_at`, `deleted_at`

## Support

For issues, questions, or contributions, please refer to your internal development team or submit issues through your project management system.

## License

This receipt system is proprietary software for internal use within your organization.

## Credits

Built with Laravel, DomPDF, and modern web technologies.

---

**Version**: 1.0.0  
**Last Updated**: October 2024  
**Compatibility**: Laravel 10.x, 11.x
