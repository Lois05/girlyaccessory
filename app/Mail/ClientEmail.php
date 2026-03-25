<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ClientEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $client;
    public $subject;
    public $messageContent;

    public function __construct(User $client, $subject, $messageContent)
    {
        $this->client = $client;
        $this->subject = $subject;
        $this->messageContent = $messageContent;
    }

    public function build()
    {
        return $this->subject($this->subject)
                    ->view('emails.client')
                    ->with([
                        'clientName' => $this->client->prenom . ' ' . $this->client->nom,
                        'messageContent' => $this->messageContent
                    ]);
    }
}
