<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrganizationMemberRequest;
use App\Models\OrganizationMember;
use App\Models\OrganizationPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OrganizationMemberController extends Controller
{
    public function index(): View
    {
        $members = OrganizationMember::query()
            ->with('period')
            ->orderBy('period_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view(
            'admin.organization-members.index',
            compact('members')
        );
    }

    public function create(): View
    {
        $periods = OrganizationPeriod::query()
            ->orderByDesc('start_date')
            ->get();

        return view(
            'admin.organization-members.create',
            compact('periods')
        );
    }

    public function store(
        OrganizationMemberRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['photo'],
            $data['remove_photo']
        );

        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request
                ->file('photo')
                ->store(
                    'organization-members',
                    'public'
                );
        }

        OrganizationMember::create($data);

        return redirect()
            ->route('admin.organization-members.index')
            ->with(
                'success',
                'Pengurus berhasil ditambahkan.'
            );
    }

    public function edit(
        OrganizationMember $organizationMember
    ): View {
        $periods = OrganizationPeriod::query()
            ->orderByDesc('start_date')
            ->get();

        return view(
            'admin.organization-members.edit',
            compact(
                'organizationMember',
                'periods'
            )
        );
    }

    public function update(
        OrganizationMemberRequest $request,
        OrganizationMember $organizationMember
    ): RedirectResponse {
        $data = $request->validated();

        unset(
            $data['photo'],
            $data['remove_photo']
        );

        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            if ($organizationMember->photo) {
                Storage::disk('public')->delete(
                    $organizationMember->photo
                );
            }

            $data['photo'] = $request
                ->file('photo')
                ->store(
                    'organization-members',
                    'public'
                );
        } elseif (
            $request->boolean('remove_photo')
            && $organizationMember->photo
        ) {
            Storage::disk('public')->delete(
                $organizationMember->photo
            );

            $data['photo'] = null;
        }

        $organizationMember->update($data);

        return redirect()
            ->route(
                'admin.organization-members.edit',
                $organizationMember
            )
            ->with(
                'success',
                'Data pengurus berhasil diperbarui.'
            );
    }

    public function destroy(
        OrganizationMember $organizationMember
    ): RedirectResponse {
        if ($organizationMember->photo) {
            Storage::disk('public')->delete(
                $organizationMember->photo
            );
        }

        $organizationMember->delete();

        return redirect()
            ->route('admin.organization-members.index')
            ->with(
                'success',
                'Pengurus berhasil dihapus.'
            );
    }
}