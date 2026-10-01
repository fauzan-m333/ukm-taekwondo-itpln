<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MemberRequest;
use App\Models\Member;
use App\Models\MembershipRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = Member::query()
            ->orderBy('full_name')
            ->paginate(20);

        return view(
            'admin.members.index',
            compact('members')
        );
    }

    public function create(): View
    {
        $registration = null;

        return view(
            'admin.members.create',
            compact('registration')
        );
    }

    public function createFromRegistration(
        MembershipRegistration $membershipRegistration
    ): View|RedirectResponse {
        if ($membershipRegistration->status !== 'approved') {
            return redirect()
                ->route(
                    'admin.membership-registrations.show',
                    $membershipRegistration
                )
                ->withErrors(
                    'Hanya pendaftaran yang sudah disetujui yang dapat dijadikan anggota.'
                );
        }

        $existingMember = Member::query()
            ->where(
                'membership_registration_id',
                $membershipRegistration->id
            )
            ->first();

        if ($existingMember) {
            return redirect()
                ->route(
                    'admin.members.edit',
                    $existingMember
                )
                ->with(
                    'success',
                    'Pendaftaran tersebut sudah menjadi anggota.'
                );
        }

        $registration = $membershipRegistration;

        return view(
            'admin.members.create',
            compact('registration')
        );
    }

    public function store(
        MemberRequest $request
    ): RedirectResponse {
        $data = $request->validated();

        $fromRegistration = ! empty(
            $data['membership_registration_id']
        );

        if ($fromRegistration) {
            $registration = MembershipRegistration::query()
                ->findOrFail(
                    $data['membership_registration_id']
                );

            if ($registration->status !== 'approved') {
                return back()
                    ->withInput()
                    ->withErrors(
                        'Pendaftaran belum disetujui dan tidak dapat dijadikan anggota.'
                    );
            }

            $alreadyMember = Member::query()
                ->where(
                    'membership_registration_id',
                    $registration->id
                )
                ->exists();

            if ($alreadyMember) {
                return redirect()
                    ->route('admin.members.index')
                    ->withErrors(
                        'Pendaftaran tersebut sudah dijadikan anggota.'
                    );
            }

            /*
             * Data identitas diambil kembali dari database
             * agar tidak dapat dimanipulasi dari form.
             */
            $data['full_name'] =
                $registration->full_name;

            $data['nim'] =
                $registration->nim;

            $data['email'] =
                $registration->email;

            $data['phone'] =
                $registration->phone;

            $data['faculty_program'] =
                $registration->faculty_program;
        }

        Member::create($data);

        if ($fromRegistration) {
            return redirect()
                ->route('admin.members.index')
                ->with(
                    'success',
                    'Pendaftaran berhasil dijadikan anggota resmi.'
                );
        }

        return redirect()
            ->route('admin.members.create')
            ->with(
                'success',
                'Anggota berhasil ditambahkan. Silakan tambahkan anggota berikutnya.'
            );
    }

    public function edit(
        Member $member
    ): View {
        return view(
            'admin.members.edit',
            compact('member')
        );
    }

    public function update(
        MemberRequest $request,
        Member $member
    ): RedirectResponse {
        $data = $request->validated();

        /*
         * Hubungan dengan data pendaftaran tidak boleh
         * diubah melalui halaman edit biasa.
         */
        unset(
            $data['membership_registration_id']
        );

        $member->update($data);

        return redirect()
            ->route('admin.members.index')
            ->with(
                'success',
                'Data anggota berhasil diperbarui.'
            );
    }

    public function destroy(
        Member $member
    ): RedirectResponse {
        $member->forceDelete();

        return redirect()
            ->route('admin.members.index')
            ->with(
                'success',
                'Data anggota berhasil dihapus permanen.'
            );
    }
}