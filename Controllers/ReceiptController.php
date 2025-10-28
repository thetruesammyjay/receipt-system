<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use App\Services\ReceiptService;
use App\Mail\ReceiptMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ReceiptController extends Controller
{
    protected $receiptService;

    public function __construct(ReceiptService $receiptService)
    {
        $this->receiptService = $receiptService;
    }

    /**
     * Display a listing of receipts
     */
    public function index(Request $request)
    {
        $query = Receipt::query();

        // Apply filters
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        if ($request->has('payment_status')) {
            $query->paymentStatus($request->payment_status);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->dateRange($request->start_date, $request->end_date);
        }

        $receipts = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('receipts.index', compact('receipts'));
    }

    /**
     * Show the form for creating a new receipt
     */
    public function create()
    {
        return view('receipts.create');
    }

    /**
     * Store a newly created receipt
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string',
            'payment_method' => 'required|string',
            'payment_status' => 'required|in:pending,completed,failed,refunded',
            'currency' => 'required|string|max:3',
            'transaction_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
            'shipping_fee' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'company_logo' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Handle logo upload
            $logoPath = null;
            if ($request->hasFile('company_logo')) {
                $logoPath = $request->file('company_logo')->store('receipts/logos', 'public');
            }

            // Calculate totals
            $items = $request->items;
            $subtotal = 0;
            
            foreach ($items as &$item) {
                $item['total'] = $item['quantity'] * $item['price'];
                $subtotal += $item['total'];
            }

            $taxRate = $request->input('tax_rate', 0);
            $taxAmount = ($subtotal * $taxRate) / 100;
            $discountAmount = $request->input('discount_amount', 0);
            $shippingFee = $request->input('shipping_fee', 0);
            $totalAmount = $subtotal + $taxAmount + $shippingFee - $discountAmount;

            // Create receipt
            $receipt = Receipt::create([
                'receipt_number' => Receipt::generateReceiptNumber(),
                'transaction_id' => $request->input('transaction_id', uniqid('txn_')),
                'order_id' => $request->input('order_id'),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'shipping_fee' => $shippingFee,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status,
                'currency' => $request->currency,
                'transaction_date' => $request->transaction_date,
                'notes' => $request->notes,
                'company_name' => $request->input('company_name', config('app.name')),
                'company_address' => $request->input('company_address'),
                'company_phone' => $request->input('company_phone'),
                'company_email' => $request->input('company_email'),
                'company_tax_id' => $request->input('company_tax_id'),
                'company_logo' => $logoPath,
                'receipt_items' => $items,
                'status' => 'draft',
            ]);

            // Generate PDF
            $pdfPath = $this->receiptService->generatePDF($receipt);
            $receipt->update(['pdf_path' => $pdfPath]);

            return redirect()
                ->route('receipts.show', $receipt)
                ->with('success', 'Receipt created successfully!');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Error creating receipt: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified receipt
     */
    public function show(Receipt $receipt)
    {
        return view('receipts.show', compact('receipt'));
    }

    /**
     * Show the form for editing the specified receipt
     */
    public function edit(Receipt $receipt)
    {
        return view('receipts.edit', compact('receipt'));
    }

    /**
     * Update the specified receipt
     */
    public function update(Request $request, Receipt $receipt)
    {
        $validator = Validator::make($request->all(), [
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'payment_status' => 'required|in:pending,completed,failed,refunded',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $receipt->update($request->only([
                'customer_name',
                'customer_email',
                'customer_phone',
                'customer_address',
                'payment_status',
                'notes'
            ]));

            // Regenerate PDF if needed
            if ($request->has('regenerate_pdf')) {
                $pdfPath = $this->receiptService->generatePDF($receipt);
                $receipt->update(['pdf_path' => $pdfPath]);
            }

            return redirect()
                ->route('receipts.show', $receipt)
                ->with('success', 'Receipt updated successfully!');

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Error updating receipt: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Send receipt via email to customer
     */
    public function sendToCustomer(Receipt $receipt)
    {
        try {
            Mail::to($receipt->customer_email)
                ->send(new ReceiptMail($receipt, 'customer'));

            $receipt->update([
                'sent_to_customer' => true,
                'status' => 'sent'
            ]);

            return back()->with('success', 'Receipt sent to customer successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error sending receipt: ' . $e->getMessage());
        }
    }

    /**
     * Send receipt via email to tax officer
     */
    public function sendToTaxOfficer(Request $request, Receipt $receipt)
    {
        $request->validate([
            'tax_officer_email' => 'required|email'
        ]);

        try {
            Mail::to($request->tax_officer_email)
                ->send(new ReceiptMail($receipt, 'tax_officer'));

            $receipt->update(['sent_to_tax_officer' => true]);

            return back()->with('success', 'Receipt sent to tax officer successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error sending receipt: ' . $e->getMessage());
        }
    }

    /**
     * Download receipt PDF
     */
    public function downloadPDF(Receipt $receipt)
    {
        if (!$receipt->pdf_path || !Storage::disk('public')->exists($receipt->pdf_path)) {
            $pdfPath = $this->receiptService->generatePDF($receipt);
            $receipt->update(['pdf_path' => $pdfPath]);
        }

        return Storage::disk('public')->download(
            $receipt->pdf_path,
            "receipt_{$receipt->receipt_number}.pdf"
        );
    }

    /**
     * Preview receipt
     */
    public function preview(Receipt $receipt)
    {
        return view('receipts.preview', compact('receipt'));
    }

    /**
     * Delete receipt
     */
    public function destroy(Receipt $receipt)
    {
        try {
            // Delete PDF file
            if ($receipt->pdf_path && Storage::disk('public')->exists($receipt->pdf_path)) {
                Storage::disk('public')->delete($receipt->pdf_path);
            }

            // Delete logo file
            if ($receipt->company_logo && Storage::disk('public')->exists($receipt->company_logo)) {
                Storage::disk('public')->delete($receipt->company_logo);
            }

            $receipt->delete();

            return redirect()
                ->route('receipts.index')
                ->with('success', 'Receipt deleted successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting receipt: ' . $e->getMessage());
        }
    }

    /**
     * Bulk generate receipts from orders
     */
    public function bulkGenerate(Request $request)
    {
        $request->validate([
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id'
        ]);

        try {
            $receipts = [];
            foreach ($request->order_ids as $orderId) {
                $receipt = $this->receiptService->generateFromOrder($orderId);
                $receipts[] = $receipt;
            }

            return back()->with('success', count($receipts) . ' receipts generated successfully!');

        } catch (\Exception $e) {
            return back()->with('error', 'Error generating receipts: ' . $e->getMessage());
        }
    }
}
