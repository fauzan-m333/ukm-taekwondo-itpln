<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Menampilkan semua jadwal.
     */
    public function index()
    {
        $schedules = Schedule::orderBy('id', 'asc')->get();

        return view('jadwal', compact('schedules'));
    }

    /**
     * Menampilkan form tambah jadwal.
     */
    public function create()
    {
        return view('schedules.create');
    }

    /**
     * Menyimpan jadwal baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'day' => 'required|string|max:50',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'activity' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Schedule::create($validated);

        return redirect()
            ->route('jadwal')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit jadwal.
     */
    public function edit(Schedule $jadwal)
    {
        return view('schedules.edit', compact('jadwal'));
    }

    /**
     * Mengupdate jadwal.
     */
    public function update(Request $request, Schedule $jadwal)
    {
        $validated = $request->validate([
            'day' => 'required|string|max:50',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'activity' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $jadwal->update($validated);

        return redirect()
            ->route('jadwal')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Menghapus jadwal.
     */
    public function destroy(Schedule $jadwal)
    {
        $jadwal->delete();

        return redirect()
            ->route('jadwal')
            ->with('success', 'Jadwal berhasil dihapus.');
    }
}