<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function updateStatus(Request $request, User $user)
    {
        Gate::authorize('view-admin-dashboard');

        $validated = $request->validate([
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user->is_active = $validated['is_active'];
        $user->save();

        return response()->json([
            'message' => 'وضعیت کاربر با موفقیت تغییر کرد.',
            'is_active' => $user->is_active,
        ]);
    }

    public function showSpecialistProfile(User $user)
    {
        Gate::authorize('view-admin-dashboard');

        abort_unless($user->hasRole('Specialist'), 404);

        $user->load([
            'specialistProfile.province',
            'specialistProfile.city',
        ]);

        $profile = $user->specialistProfile;

        abort_unless($profile, 404);

        return view('specialist.view_profile', compact('user', 'profile'));
    }

    public function showCompanyProfile(User $user)
    {
        Gate::authorize('view-admin-dashboard');

        abort_unless($user->hasRole('CompanyAdmin'), 404);

        $user->load([
            'companyProfile.province',
            'companyProfile.city',
        ]);

        $profile = $user->companyProfile;

        abort_unless($profile, 404);

        $profileData = [
            'company_name' => $profile->company_name,
            'national_id' => $profile->national_id,
            'registration_number' => $profile->registration_number,
            'establishment_year' => $profile->establishment_year,
            'province' => $profile->province?->name,
            'city' => $profile->city?->name,
            'ceo_name' => $profile->ceo_name,
            'contact_mobile' => $profile->contact_mobile,
            'company_email' => $profile->company_email,
            'website_url' => $profile->website_url,
            'logo_url' => $profile->logo_file_id
                ? Storage::disk('public')->url($profile->logo_file_id)
                : null,
            'innovation_status' => $profile->innovation_status,
            'innovation_proof' => $profile->innovation_proof,
            'main_domain' => $profile->main_domain,
            'secondary_domains' => $profile->secondary_domains ?? [],
            'company_summary' => $profile->company_summary,
            'development_stage' => $profile->development_stage,
            'offerings' => $profile->offerings ?? [],
            'technical_team_size' => $profile->technical_team_size,
            'key_capabilities' => $profile->key_capabilities,
            'key_achievements' => $profile->key_achievements,
            'collaborations' => $profile->collaborations,
            'certificate_files' => $profile->certificate_files ?? [],
            'specialist_needs' => $profile->specialist_needs ?? [],
            'no_current_need' => $profile->no_current_need,
            'need_description' => $profile->need_description,
            'brochure_url' => $profile->brochure_file_id
                ? Storage::disk('public')->url($profile->brochure_file_id)
                : null,
            'image_urls' => collect($profile->image_file_ids ?? [])
                ->map(fn ($path) => Storage::disk('public')->url($path))
                ->values()
                ->all(),
        ];

        return view('company.view_profile', compact(
            'user',
            'profile',
            'profileData'
        ));
    }
    public function updateProfile(Request $request)
    {
        Gate::authorize('view-admin-dashboard');

        $admin = auth()->user();

        $hasUsername = \Illuminate\Support\Facades\Schema::hasColumn('users', 'username');

        $rules = [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->ignore($admin->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($hasUsername) {
            $rules['username'] = [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($admin->id),
            ];
        }

        $validated = $request->validate($rules);

        $admin->first_name = $validated['first_name'];
        $admin->last_name = $validated['last_name'];
        $admin->email = $validated['email'];
        $admin->phone = $validated['phone'] ?? null;

        if ($hasUsername) {
            $admin->username = $validated['username'];
        }

        if (!empty($validated['password'])) {
            $admin->password = Hash::make($validated['password']);
        }

        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'اطلاعات پروفایل با موفقیت ذخیره شد.',
            'admin' => [
                'first_name' => $admin->first_name,
                'last_name' => $admin->last_name,
                'email' => $admin->email,
                'phone' => $admin->phone,
                'username' => $hasUsername ? $admin->username : null,
                'updated_at' => $admin->updated_at?->format('Y/m/d H:i'),
            ],
        ]);
    }
}
