<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Organization\ActivateOrganizationPeriod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrganizationPeriodRequest;
use App\Models\OrganizationPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrganizationPeriodController extends Controller
{
    public function index(): View
    {
        $periods = OrganizationPeriod::query()
            ->orderByDesc('start_date')
            ->paginate(20);

        return view(
            'admin.organization-periods.index',
            compact('periods')
        );
    }

    public function create(): View
    {
        return view('admin.organization-periods.create');
    }

    public function store(
        OrganizationPeriodRequest $request
    ): RedirectResponse {
        $period = OrganizationPeriod::create([
            ...$request->validated(),
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.organization-periods.edit', $period)
            ->with('success', 'Periode kepengurusan berhasil dibuat.');
    }

    public function edit(
        OrganizationPeriod $organizationPeriod
    ): View {
        return view(
            'admin.organization-periods.edit',
            compact('organizationPeriod')
        );
    }

    public function update(
        OrganizationPeriodRequest $request,
        OrganizationPeriod $organizationPeriod
    ): RedirectResponse {
        $organizationPeriod->update(
            $request->validated()
        );

        return redirect()
            ->route('admin.organization-periods.edit', $organizationPeriod)
            ->with('success', 'Periode kepengurusan berhasil diperbarui.');
    }

    public function activate(
        OrganizationPeriod $organizationPeriod,
        ActivateOrganizationPeriod $activateOrganizationPeriod
    ): RedirectResponse {
        $activateOrganizationPeriod->execute(
            $organizationPeriod
        );

        return redirect()
            ->route('admin.organization-periods.index')
            ->with('success', 'Periode kepengurusan berhasil diaktifkan.');
    }
}