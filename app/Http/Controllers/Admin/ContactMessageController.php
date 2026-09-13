<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        $messages = ContactMessage::query()
            ->orderBy('is_read')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view(
            'admin.contact-messages.index',
            compact('messages')
        );
    }

    public function show(
        ContactMessage $contactMessage
    ): View {
        return view(
            'admin.contact-messages.show',
            compact('contactMessage')
        );
    }

    public function markRead(
        ContactMessage $contactMessage
    ): RedirectResponse {
        if (! $contactMessage->is_read) {
            $contactMessage->update([
                'is_read' => true,
            ]);
        }

        return redirect()
            ->route(
                'admin.contact-messages.show',
                $contactMessage
            )
            ->with(
                'success',
                'Pesan telah ditandai sebagai dibaca.'
            );
    }

    public function markUnread(
        ContactMessage $contactMessage
    ): RedirectResponse {
        if ($contactMessage->is_read) {
            $contactMessage->update([
                'is_read' => false,
            ]);
        }

        return redirect()
            ->route(
                'admin.contact-messages.show',
                $contactMessage
            )
            ->with(
                'success',
                'Pesan telah ditandai sebagai belum dibaca.'
            );
    }

    public function destroy(
        ContactMessage $contactMessage
    ): RedirectResponse {
        $contactMessage->delete();

        return redirect()
            ->route('admin.contact-messages.index')
            ->with(
                'success',
                'Pesan berhasil dihapus.'
            );
    }
}