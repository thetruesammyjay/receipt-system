<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Company Information
    |--------------------------------------------------------------------------
    |
    | These values will be used as defaults when creating receipts
    | if not specified otherwise
    |
    */

    'company_name' => env('RECEIPT_COMPANY_NAME', config('app.name')),
    
    'company_address' => env('RECEIPT_COMPANY_ADDRESS', ''),
    
    'company_phone' => env('RECEIPT_COMPANY_PHONE', ''),
    
    'company_email' => env('RECEIPT_COMPANY_EMAIL', env('MAIL_FROM_ADDRESS')),
    
    'company_tax_id' => env('RECEIPT_COMPANY_TAX_ID', ''),
    
    'company_logo' => env('RECEIPT_COMPANY_LOGO', null),

    /*
    |--------------------------------------------------------------------------
    | Receipt Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for receipt generation and management
    |
    */

    'receipt_prefix' => env('RECEIPT_PREFIX', 'RCP'),
    
    'default_currency' => env('RECEIPT_CURRENCY', 'USD'),
    
    'tax_rate' => env('RECEIPT_TAX_RATE', 0), // Default tax rate in percentage
    
    /*
    |--------------------------------------------------------------------------
    | Email Settings
    |--------------------------------------------------------------------------
    |
    | Settings for sending receipt emails
    |
    */

    'send_customer_copy' => env('RECEIPT_SEND_CUSTOMER_COPY', true),
    
    'auto_send_on_create' => env('RECEIPT_AUTO_SEND', false),
    
    'bcc_copy_to' => env('RECEIPT_BCC_COPY', null), // Email to BCC on all receipts
    
    /*
    |--------------------------------------------------------------------------
    | PDF Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for PDF generation
    |
    */

    'pdf_paper_size' => env('RECEIPT_PDF_PAPER', 'a4'),
    
    'pdf_orientation' => env('RECEIPT_PDF_ORIENTATION', 'portrait'),
    
    /*
    |--------------------------------------------------------------------------
    | Storage Settings
    |--------------------------------------------------------------------------
    |
    | Where to store receipt files
    |
    */

    'storage_disk' => env('RECEIPT_STORAGE_DISK', 'public'),
    
    'pdf_path' => 'receipts/pdf',
    
    'logo_path' => 'receipts/logos',
    
    /*
    |--------------------------------------------------------------------------
    | Payment Methods
    |--------------------------------------------------------------------------
    |
    | Available payment methods for receipts
    |
    */

    'payment_methods' => [
        'cash' => 'Cash',
        'credit_card' => 'Credit Card',
        'debit_card' => 'Debit Card',
        'bank_transfer' => 'Bank Transfer',
        'paypal' => 'PayPal',
        'stripe' => 'Stripe',
        'check' => 'Check',
        'crypto' => 'Cryptocurrency',
        'other' => 'Other',
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Currencies
    |--------------------------------------------------------------------------
    |
    | List of currencies available for receipts
    |
    */

    'currencies' => [
        'USD' => ['symbol' => '$', 'name' => 'US Dollar'],
        'EUR' => ['symbol' => '€', 'name' => 'Euro'],
        'GBP' => ['symbol' => '£', 'name' => 'British Pound'],
        'NGN' => ['symbol' => '₦', 'name' => 'Nigerian Naira'],
        'CAD' => ['symbol' => 'C$', 'name' => 'Canadian Dollar'],
        'AUD' => ['symbol' => 'A$', 'name' => 'Australian Dollar'],
        'JPY' => ['symbol' => '¥', 'name' => 'Japanese Yen'],
        'CNY' => ['symbol' => '¥', 'name' => 'Chinese Yuan'],
        'INR' => ['symbol' => '₹', 'name' => 'Indian Rupee'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    |
    | Configure receipt notifications
    |
    */

    'notifications' => [
        'customer' => [
            'subject' => 'Your Receipt - :receipt_number',
            'from_name' => env('RECEIPT_FROM_NAME', config('app.name')),
        ],
        'tax_officer' => [
            'subject' => 'Tax Receipt - :receipt_number',
            'from_name' => env('RECEIPT_FROM_NAME', config('app.name')),
        ],
    ],

];
