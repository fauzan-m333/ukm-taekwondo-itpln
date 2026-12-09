<?php

namespace App\Http\Controllers;

use App\Actions\Membership\RegisterMembership;
use App\Http\Requests\StoreMembershipRegistrationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MembershipRegistrationController extends Controller
{
    public function create(): View
    {
        return view('membership.create');
    }

    public function store(
        StoreMembershipRegistrationRequest $request,
        RegisterMembership $registerMembership
    ): RedirectResponse {
        $registerMembership->execute(
            $request->validated()
        );

        return redirect()
            ->route('membership.create')
            ->with(
                'success',
                'Pendaftaran berhasil dikirim dan sedang menunggu verifikasi.'
            );
    }
}