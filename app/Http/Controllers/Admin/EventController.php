<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->orderByDesc('date_start')
            ->paginate(20);

        return view(
            'admin.events.index',
            compact('events')
        );
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(
        EventRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['banner_image'],
            $data['remove_banner']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['title']
        );

        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request
                ->file('banner_image')
                ->store(
                    'events/banners',
                    'public'
                );
        }

        $event = Event::create($data);

        return redirect()
            ->route(
                'admin.events.edit',
                $event
            )
            ->with(
                'success',
                'Kegiatan berhasil dibuat.'
            );
    }

    public function edit(
        Event $event
    ): View {
        return view(
            'admin.events.edit',
            compact('event')
        );
    }

    public function update(
        EventRequest $request,
        Event $event
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['banner_image'],
            $data['remove_banner']
        );

        $data['slug'] = $this->makeUniqueSlug(
            $data['title'],
            $event->id
        );

        if ($request->hasFile('banner_image')) {
            if ($event->banner_image) {
                Storage::disk('public')->delete(
                    $event->banner_image
                );
            }

            $data['banner_image'] = $request
                ->file('banner_image')
                ->store(
                    'events/banners',
                    'public'
                );
        } elseif (
            $request->boolean('remove_banner')
            && $event->banner_image
        ) {
            Storage::disk('public')->delete(
                $event->banner_image
            );

            $data['banner_image'] = null;
        }

        $event->update($data);

        return redirect()
            ->route(
                'admin.events.edit',
                $event
            )
            ->with(
                'success',
                'Kegiatan berhasil diperbarui.'
            );
    }

    public function cancel(
        Event $event
    ): RedirectResponse {
        if ($event->cancelled_at === null) {
            $event->update([
                'cancelled_at' => now(),
            ]);
        }

        return redirect()
            ->route(
                'admin.events.edit',
                $event
            )
            ->with(
                'success',
                'Kegiatan berhasil dibatalkan.'
            );
    }

    public function restore(
        Event $event
    ): RedirectResponse {
        if ($event->cancelled_at !== null) {
            $event->update([
                'cancelled_at' => null,
            ]);
        }

        return redirect()
            ->route(
                'admin.events.edit',
                $event
            )
            ->with(
                'success',
                'Pembatalan kegiatan berhasil dibatalkan.'
            );
    }

    public function destroy(
        Event $event
    ): RedirectResponse {
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with(
                'success',
                'Kegiatan berhasil dihapus.'
            );
    }

    private function makeUniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'event';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Event::withTrashed()
                ->where('slug', $slug)
                ->when(
                    $ignoreId !== null,
                    fn ($query) => $query->whereKeyNot($ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;

            $counter++;
        }

        return $slug;
    }
}