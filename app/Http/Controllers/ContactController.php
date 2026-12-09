<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Store a new contact message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:100'],
            'email'   => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'name.required'    => 'Nama harus diisi.',
            'name.min'         => 'Nama minimal 2 karakter.',
            'email.required'   => 'Email harus diisi.',
            'email.email'      => 'Format email tidak valid.',
            'subject.required' => 'Subjek harus diisi.',
            'subject.min'      => 'Subjek minimal 3 karakter.',
            'message.required' => 'Pesan harus diisi.',
            'message.min'      => 'Pesan minimal 10 karakter.',
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('home', ['#contact'])
            ->with('success', 'Pesan berhasil dikirim! Terima kasih, saya akan segera merespons.');
    }
}
