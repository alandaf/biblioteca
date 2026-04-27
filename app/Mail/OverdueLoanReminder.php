<?php

namespace App\Mail;

use App\Models\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OverdueLoanReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $loan;

    public function __construct(Loan $loan)
    {
        $this->loan = $loan;
    }

    public function build()
    {
        $subject = \App\Models\SiteSetting::where('key', 'email_overdue_subject')->value('value') 
                   ?? '🔔 RECORDATORIO: Devolución de Libro Pendiente';

        return $this->subject($subject)
                    ->markdown('emails.loans.overdue');
    }
}
