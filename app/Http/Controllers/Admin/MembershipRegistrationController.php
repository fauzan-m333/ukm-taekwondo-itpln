<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Membership\ReviewMembershipRegistration;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewMembershipRegistrationRequest;
use App\Models\Member;
use App\Models\MembershipRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MembershipRegistrationController extends Controller
{
    public function index(): View
    {
        $registrations = MembershipRegistration::query()
            ->latest('id')
            ->paginate(20);

        return view(
            'admin.membership-registrations.index',
            compact('registrations')
        );
    }

    public function show(
        MembershipRegistration $membershipRegistration
    ): View {
        $membershipRegistration->load('reviewer');

        $member = Member::query()
            ->where(
                'membership_registration_id',
                $membershipRegistration->id
            )
            ->first();

        return view(
            'admin.membership-registrations.show',
            compact(
                'membershipRegistration',
                'member'
            )
        );
    }

    public function review(
        ReviewMembershipRegistrationRequest $request,
        MembershipRegistration $membershipRegistration,
        ReviewMembershipRegistration $reviewMembershipRegistration
    ): RedirectResponse {
        $reviewMembershipRegistration->execute(
            $membershipRegistration,
            $request->user(),
            $request->validated('decision'),
            $request->validated('admin_note')
        );

        return redirect()
            ->route(
                'admin.membership-registrations.show',
                $membershipRegistration
            )
            ->with(
                'success',
                'Pendaftaran berhasil diproses.'
            );
    }
}