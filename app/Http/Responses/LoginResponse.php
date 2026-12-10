<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->hasRole('Admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('CompanyAdmin')) {
            if ($user->companyProfile?->is_completed) {
                return redirect()->route('company.dashboard');
            }

            return redirect()->route('company.profile.step1');
        }

        if ($user->hasRole('Specialist')) {
            if ($user->specialistProfile?->is_completed) {
                return redirect()->route('specialist.dashboard');
            }

            return redirect()->route('specialist.profile.step1');
        }

        abort(403, 'شما نقش معتبری برای ورود ندارید.');
    }
}
