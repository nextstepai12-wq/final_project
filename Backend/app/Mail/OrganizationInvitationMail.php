<?php

namespace App\Mail;

use App\Models\OrganizationInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrganizationInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public OrganizationInvitation $invitation;
    public string $inviteUrl;

    public function __construct(OrganizationInvitation $invitation, string $rawToken)
    {
        $this->invitation = $invitation;
        $this->inviteUrl = route('organization.invitation.show', $rawToken);
    }

    public function build()
    {
        return $this->subject('دعوة للانضمام - NextStep AI')
            ->view('emails.organization-invitation', [
                'invitation' => $this->invitation,
                'inviteUrl' => $this->inviteUrl,
            ]);
    }
}
