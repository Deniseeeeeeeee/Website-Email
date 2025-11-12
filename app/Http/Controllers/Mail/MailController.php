<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;

class MailController extends Controller
{
    public function index()
    {
        return view('emails.form');
    }

    public function sendMail(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $data = [
            'name' => $request->name,
            'subject' => $request->subject,
            'body' => $request->body,
        ];

        Mail::to($request->email)->send(new WelcomeMail($data));

        return back()->with('success', 'Email berhasil dikirim ke ' . $request->email);
    }
}
