<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use Illuminate\Http\Request;

class AthleteController extends Controller
{
    /**
     * Menampilkan semua atlet.
     */
    public function index()
    {
        $athletes = Athlete::latest()->get();

        return view('atlet', compact('athletes'));
    }

    /**
     * Menampilkan form tambah atlet.
     */
    public function create()
    {
        return view('athletes.create');
    }

    /**
     * Menyimpan atlet baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'weight_class' => 'nullable|string|max:50',
            'achievement' => 'nullable|string',
        ]);

        Athlete::create($validated);

        return redirect()
            ->route('atlet')
            ->with('success', 'Data atlet berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit atlet.
     */
    public function edit(Athlete $athlete)
    {
        return view('athletes.edit', compact('athlete'));
    }

    /**
     * Mengupdate data atlet.
     */
    public function update(Request $request, Athlete $athlete)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'weight_class' => 'nullable|string|max:50',
            'achievement' => 'nullable|string',
        ]);

        $athlete->update($validated);

        return redirect()
            ->route('atlet')
            ->with('success', 'Data atlet berhasil diperbarui.');
    }

    /**
     * Menghapus atlet.
     */
    public function destroy(Athlete $athlete)
    {
        $athlete->delete();

        return redirect()
            ->route('atlet')
            ->with('success', 'Data atlet berhasil dihapus.');
    }
}