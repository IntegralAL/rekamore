<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendAllMessages extends Mailable
{
    use Queueable, SerializesModels;

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('jeffrey@example.com', 'Рассылка сообщений'),
            subject: 'Send add messages',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.send_workers',
        );
    }

    public function build()
    {

        // Вернуть все данные
        return $this->view('emails.send_workers', ['data' => $this->data]);
    }


    public function attachments(): array
    {
        return [];
    }
}
