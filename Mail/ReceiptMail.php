<?php

namespace App\Mail;

use App\Models\Receipt;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public $receipt;
    public $recipientType;

    /**
     * Create a new message instance.
     */
    public function __construct(Receipt $receipt, $recipientType = 'customer')
    {
        $this->receipt = $receipt;
        $this->recipientType = $recipientType;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->recipientType === 'customer' 
            ? "Your Receipt - {$this->receipt->receipt_number}"
            : "Tax Receipt - {$this->receipt->receipt_number}";

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $view = $this->recipientType === 'customer' 
            ? 'emails.receipt-customer'
            : 'emails.receipt-tax-officer';

        return new Content(
            view: $view,
            with: [
                'receipt' => $this->receipt,
                'recipientType' => $this->recipientType,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        $attachments = [];

        if ($this->receipt->pdf_path && Storage::disk('public')->exists($this->receipt->pdf_path)) {
            $attachments[] = Attachment::fromStorageDisk('public', $this->receipt->pdf_path)
                ->as("receipt_{$this->receipt->receipt_number}.pdf")
                ->withMime('application/pdf');
        }

        return $attachments;
    }
}
