<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyRecordsController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = $request->user();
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
