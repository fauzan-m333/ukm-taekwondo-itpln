<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * Menampilkan semua kegiatan.
     */
    public function index()
    {
        $activities = Activity::orderBy('activity_date', 'asc')->get();

        return view('kegiatan', compact('activities'));
    }

    /**
     * Menampilkan form tambah kegiatan.
     */
    public function create()
    {
        return view('activities.create');
    }

    /**
     * Menyimpan kegiatan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'activity_date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        Activity::create($validated);

        return redirect()
            ->route('kegiatan')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit kegiatan.
     */
    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    /**
     * Mengupdate kegiatan.
     */
    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'activity_date' => 'required|date',
            'location' => 'required|string|max:255',
        ]);

        $activity->update($validated);

        return redirect()
            ->route('kegiatan')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    /**
     * Menghapus kegiatan.
     */
    public function destroy(Activity $activity)
    {
        $activity->delete();

        return redirect()
            ->route('kegiatan')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }
}