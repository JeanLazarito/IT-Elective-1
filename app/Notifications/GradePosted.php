<?php

namespace App\Notifications;

use App\Models\Enrollment;
use Illuminate\Notifications\Notification;

class GradePosted extends Notification
{
    public function __construct(public Enrollment $enrollment)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => 'Your grade in '.$this->enrollment->subject->title.' was posted: '.number_format($this->enrollment->grade, 2),
        ];
    }
}
