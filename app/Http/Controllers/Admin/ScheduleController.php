<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ScheduleRequest;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = Schedule::query()
            ->orderBy('day_of_week')
            ->orderBy('time_start')
            ->paginate(20);

        return view(
            'admin.schedules.index',
            compact('schedules')
        );
    }

    public function create(): View
    {
        return view(
            'admin.schedules.create',
            [
                'days' => $this->days(),
            ]
        );
    }

    public function store(
        ScheduleRequest $request
    ): RedirectResponse {
        Schedule::create(
            $request->validated()
        );

        return redirect()
            ->route('admin.schedules.index')
            ->with(
                'success',
                'Jadwal latihan berhasil ditambahkan.'
            );
    }

    public function edit(
        Schedule $schedule
    ): View {
        return view(
            'admin.schedules.edit',
            [
                'schedule' => $schedule,
                'days' => $this->days(),
            ]
        );
    }

    public function update(
        ScheduleRequest $request,
        Schedule $schedule
    ): RedirectResponse {
        $schedule->update(
            $request->validated()
        );

        return redirect()
            ->route(
                'admin.schedules.edit',
                $schedule
            )
            ->with(
                'success',
                'Jadwal latihan berhasil diperbarui.'
            );
    }

    public function destroy(
        Schedule $schedule
    ): RedirectResponse {
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with(
                'success',
                'Jadwal latihan berhasil dihapus.'
            );
    }

    private function days(): array
    {
        return [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];
    }
}