<?php

namespace App\Mail;

use App\Models\Meeting;
use App\Models\CouncilMember;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MeetingInvitation extends Mailable
{
    use Queueable, SerializesModels;

    public $meeting;
    public $member;
    public $creator;
    public $isConfirmation;
    public $formattedDate;
    public $formattedTime;

    /**
     * Create a new message instance.
     */
    public function __construct(Meeting $meeting, $member = null, User $creator, $isConfirmation = false)
    {
        $this->meeting = $meeting;
        $this->member = $member;
        $this->creator = $creator;
        $this->isConfirmation = $isConfirmation;
        $this->formattedDate = $meeting->date->format('F j, Y');
        $this->formattedTime = date('g:i A', strtotime($meeting->time));
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->isConfirmation 
            ? "Meeting Scheduled: {$this->meeting->title}"
            : "Meeting Invitation: {$this->meeting->title}";
        
        return $this->subject($subject)
                    ->view('emails.meeting-invitation')
                    ->with([
                        'meeting' => $this->meeting,
                        'member' => $this->member,
                        'creator' => $this->creator,
                        'isConfirmation' => $this->isConfirmation,
                        'formattedDate' => $this->formattedDate,
                        'formattedTime' => $this->formattedTime,
                    ]);
    }
}