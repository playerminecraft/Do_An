<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $bankAccount; // thêm dòng này

    public function __construct($order, $bankAccount)
    {
        $this->order = $order;
        $this->bankAccount = $bankAccount;
    }

    public function build()
    {
    return $this->subject('Thông tin đơn hàng #' . $this->order->id)
                ->view('emails.order')
                ->attach(public_path($this->bankAccount->qr_code));
    }
}
