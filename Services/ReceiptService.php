<?php

namespace App\Services;

use App\Models\Receipt;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ReceiptService
{
    /**
     * Generate PDF for a receipt
     */
    public function generatePDF(Receipt $receipt)
    {
        // Load the receipt view
        $pdf = Pdf::loadView('receipts.pdf', ['receipt' => $receipt]);
        
        // Set paper size and orientation
        $pdf->setPaper('a4', 'portrait');
        
        // Generate filename
        $filename = 'receipts/pdf/' . $receipt->receipt_number . '_' . time() . '.pdf';
        
        // Save PDF to storage
        Storage::disk('public')->put($filename, $pdf->output());
        
        return $filename;
    }

    /**
     * Generate receipt from an order
     */
    public function generateFromOrder($orderId)
    {
        $order = Order::with('items')->findOrFail($orderId);
        
        // Prepare items array
        $items = [];
        foreach ($order->items as $item) {
            $items[] = [
                'name' => $item->product_name,
                'description' => $item->description ?? '',
                'quantity' => $item->quantity,
                'price' => $item->price,
                'total' => $item->quantity * $item->price
            ];
        }
        
        // Create receipt
        $receipt = Receipt::create([
            'receipt_number' => Receipt::generateReceiptNumber(),
            'transaction_id' => $order->transaction_id,
            'order_id' => $order->id,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
            'customer_address' => $order->billing_address,
            'subtotal' => $order->subtotal,
            'tax_amount' => $order->tax_amount,
            'discount_amount' => $order->discount_amount,
            'shipping_fee' => $order->shipping_fee,
            'total_amount' => $order->total_amount,
            'payment_method' => $order->payment_method,
            'payment_status' => $order->payment_status,
            'currency' => $order->currency ?? 'USD',
            'transaction_date' => $order->completed_at ?? now(),
            'notes' => $order->notes,
            'company_name' => config('receipt.company_name'),
            'company_address' => config('receipt.company_address'),
            'company_phone' => config('receipt.company_phone'),
            'company_email' => config('receipt.company_email'),
            'company_tax_id' => config('receipt.company_tax_id'),
            'company_logo' => config('receipt.company_logo'),
            'receipt_items' => $items,
            'status' => 'draft',
        ]);
        
        // Generate PDF
        $pdfPath = $this->generatePDF($receipt);
        $receipt->update(['pdf_path' => $pdfPath]);
        
        return $receipt;
    }

    /**
     * Calculate receipt totals
     */
    public function calculateTotals(array $items, $taxRate = 0, $discountAmount = 0, $shippingFee = 0)
    {
        $subtotal = 0;
        
        foreach ($items as $item) {
            $subtotal += $item['quantity'] * $item['price'];
        }
        
        $taxAmount = ($subtotal * $taxRate) / 100;
        $total = $subtotal + $taxAmount + $shippingFee - $discountAmount;
        
        return [
            'subtotal' => round($subtotal, 2),
            'tax_amount' => round($taxAmount, 2),
            'discount_amount' => round($discountAmount, 2),
            'shipping_fee' => round($shippingFee, 2),
            'total_amount' => round($total, 2)
        ];
    }

    /**
     * Generate receipt preview HTML
     */
    public function generatePreviewHTML(Receipt $receipt)
    {
        return view('receipts.preview', ['receipt' => $receipt])->render();
    }

    /**
     * Validate receipt data
     */
    public function validateReceiptData(array $data)
    {
        $required = ['customer_name', 'customer_email', 'items', 'payment_method'];
        
        foreach ($required as $field) {
            if (empty($data[$field])) {
                throw new \Exception("Field {$field} is required");
            }
        }
        
        if (empty($data['items']) || !is_array($data['items'])) {
            throw new \Exception("Receipt must have at least one item");
        }
        
        foreach ($data['items'] as $item) {
            if (empty($item['name']) || empty($item['quantity']) || empty($item['price'])) {
                throw new \Exception("Each item must have name, quantity, and price");
            }
        }
        
        return true;
    }

    /**
     * Get receipt statistics
     */
    public function getStatistics($startDate = null, $endDate = null)
    {
        $query = Receipt::query();
        
        if ($startDate && $endDate) {
            $query->dateRange($startDate, $endDate);
        }
        
        return [
            'total_receipts' => $query->count(),
            'total_amount' => $query->sum('total_amount'),
            'paid_receipts' => $query->where('payment_status', 'completed')->count(),
            'pending_receipts' => $query->where('payment_status', 'pending')->count(),
            'failed_receipts' => $query->where('payment_status', 'failed')->count(),
            'sent_to_customers' => $query->where('sent_to_customer', true)->count(),
            'sent_to_tax_officers' => $query->where('sent_to_tax_officer', true)->count(),
        ];
    }

    /**
     * Export receipts to CSV
     */
    public function exportToCSV($receipts)
    {
        $filename = 'receipts_export_' . date('Y-m-d_H-i-s') . '.csv';
        $filepath = 'receipts/exports/' . $filename;
        
        $handle = fopen(storage_path('app/public/' . $filepath), 'w');
        
        // Add CSV headers
        fputcsv($handle, [
            'Receipt Number',
            'Customer Name',
            'Customer Email',
            'Transaction Date',
            'Payment Method',
            'Payment Status',
            'Subtotal',
            'Tax Amount',
            'Total Amount',
            'Currency',
            'Status'
        ]);
        
        // Add data rows
        foreach ($receipts as $receipt) {
            fputcsv($handle, [
                $receipt->receipt_number,
                $receipt->customer_name,
                $receipt->customer_email,
                $receipt->transaction_date->format('Y-m-d H:i:s'),
                $receipt->payment_method,
                $receipt->payment_status,
                $receipt->subtotal,
                $receipt->tax_amount,
                $receipt->total_amount,
                $receipt->currency,
                $receipt->status
            ]);
        }
        
        fclose($handle);
        
        return $filepath;
    }
}
