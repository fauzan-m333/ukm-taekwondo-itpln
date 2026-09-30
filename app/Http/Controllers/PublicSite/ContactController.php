<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('kontak');
    }

    public function store(
        StoreContactMessageRequest $request
    ): RedirectResponse {
        ContactMessage::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'subject' => $request->validated('subject'),
            'message' => $request->validated('message'),
            'is_read' => false,
        ]);

        return redirect()
            ->route('kontak')
            ->with(
                'success',
                'Pesan Anda berhasil dikirim. Terima kasih telah menghubungi UKM Taekwondo ITPLN.'
            );
    }
}