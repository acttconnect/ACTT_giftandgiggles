<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewVendorNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
**/

    public $vendor;
    public $status;

    public function __construct($vendor, $status)
    {
        $this->vendor = $vendor;
        $this->status = $status;
    }

    public function build()
    {
        return $this->subject('Vendor Account Status Update')
                    ->view('emails.new_vendor');
    }
    
    // public function envelope(): Envelope
    // {
    //     return new Envelope(
    //         subject: 'New Vendor Notification',
    //     );
    // }

    /**
     * Get the message content definition.
     */
    // public function content(): Content
    // {
    //     return new Content(
    //         view: 'view.name',
    //     );
    // }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
