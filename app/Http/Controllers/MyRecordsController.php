<?php

namespace App\Http\Controllers;

class MyRecordsController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $student = $user->student;

        $notifications = $user->unreadNotifications; // load first, then mark as read
        $shown = $notifications->map(fn ($n) => $n->data['message']);
        $notifications->markAsRead();

        if ($student) {
            $student->load('course', 'enrollments.subject');
        }

        return view('my_records', [
            'student' => $student,
            'gpa' => $student?->gpa(),
            'messages' => $shown,
        ]);
    }
}
