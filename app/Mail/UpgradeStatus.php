<?php

namespace App\Mail;

use App\Models\UpgradeRequest;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UpgradeStatus extends Mailable
{
    use Queueable, SerializesModels;

    public $upgradeRequest;
    public $user;
    public $type;
    public $subject;

    /**
     * @param string $type submitted|approved|rejected|admin_new
     */
    public function __construct(UpgradeRequest $upgradeRequest, User $user, string $type)
    {
        $this->upgradeRequest = $upgradeRequest;
        $this->user = $user;
        $this->type = $type;

        $subjects = [
            'submitted' => 'Your upgrade request was received',
            'approved'  => 'Your account upgrade was approved',
            'rejected'  => 'Your account upgrade request was rejected',
            'admin_new' => 'New account upgrade request',
        ];

        $this->subject = $subjects[$type] ?? 'Account upgrade update';
    }

    public function build()
    {
        return $this->view('emails.upgrade-status')->subject($this->subject);
    }
}
