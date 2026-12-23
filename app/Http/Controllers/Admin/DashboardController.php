<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Services\SpecialistMatchingService;

class DashboardController extends Controller
{
    public function index()
    {
        Gate::authorize('view-admin-dashboard');

        $users = User::with(['roles', 'permissions'])->get();
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        $users_count = User::whereHas('roles', function ($q) {
            $q->where('name', 'Specialist');
        })->count();

        $company_count = User::role('CompanyAdmin')->count();

        return view('admin.dashboard', compact(
            'users',
            'roles',
            'permissions',
            'users_count',
            'company_count'
        ));
    }

    public function usersIndex()
    {
        Gate::authorize('view-admin-dashboard');

        $users = User::with([
            'roles',
            'specialistProfile',
            'companyProfile',
        ])
            ->latest()
            ->get();

        $roles = Role::where('guard_name', 'web')
            ->select('name', 'display_name')
            ->orderBy('name')
            ->get();

        return view('admin.users', compact('users', 'roles'));
    }

    public function rolesIndex()
    {
        Gate::authorize('view-admin-dashboard');

        return view('admin.roles');
    }

    public function getRoles()
    {
        Gate::authorize('view-admin-dashboard');

        $roles = Role::with('permissions')
            ->where('guard_name', 'web')
            ->get();

        return response()->json($roles);
    }

    public function opportunitiesIndex()
    {
        return view('admin.opportunities');
    }


    public function applicationsIndex(SpecialistMatchingService $matchingService)
    {
        if (auth()->user()->hasRole('CompanyAdmin')) {

            $company = auth()->user()->companyProfile;

            $specialists = $company
                ? $matchingService->matchForCompany($company)
                : collect();

            // دریافت درخواست‌های مصاحبه ثبت‌شده توسط همین شرکت
            $specialists->load([
                'specialistInterviewRequests' => function ($query) {
                    $query->where('company_user_id', auth()->id())
                        ->orderByDesc('scheduled_at');
                }
            ]);

            return view('company.applications', compact(
                'company',
                'specialists'
            ));
        }
        if (auth()->user()->hasRole('Specialist')) {

            $requests = auth()->user()
                ->specialistInterviewRequests()
                ->whereNotNull('scheduled_at')
                ->with('company.companyProfile')
                ->orderByDesc('scheduled_at')
                ->get();

            return view('specialist.applications', compact('requests'));
        }

        return view('admin.applications');
    }

    public function skillsIndex()
    {
        return view('admin.skills');
    }

    public function supportIndex()
    {
        return view('admin.support');
    }

    public function notificationsIndex()
    {
        return view('admin.notifications');
    }

    public function reportsIndex()
    {
        Gate::authorize('view-admin-dashboard');

        return view('admin.reports');
    }

    public function settingsIndex()
    {
        Gate::authorize('view-admin-dashboard');

        return view('admin.settings');
    }

    public function profileIndex()
    {
        Gate::authorize('view-admin-dashboard');

        return view('admin.profile');
    }

    public function assignRole($userId, $role)
    {
        Gate::authorize('view-admin-dashboard');

        $user = User::findOrFail($userId);
        $user->assignRole($role);

        return 'Role assigned successfully';
    }

    public function updateRole(Request $request, $userId)
    {
        Gate::authorize('view-admin-dashboard');

        $user = User::findOrFail($userId);

        $request->validate([
            'role' => ['required', 'exists:roles,id'],
        ]);

        $role = Role::findOrFail($request->role);

        $user->syncRoles($role);

        return back()->with('success', 'نقش کاربر با موفقیت تغییر کرد.');
    }

    public function fetchRole($role)
    {
        Gate::authorize('view-admin-dashboard');

        $user_roles = User::role($role)->get();

        return $user_roles;
    }

    public function createRole(Request $request)
    {
        Gate::authorize('view-admin-dashboard');

        $validated = $request->validate([
            'role' => ['required', 'string', 'max:255'],

            'englishName' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z][a-zA-Z0-9_-]*$/',
                Rule::unique('roles', 'name')->where('guard_name', 'web'),
            ],

            'permissions' => ['required', 'array', 'min:1'],

            'permissions.*' => [
                'required',
                'string',
                'in:users.create,users.delete,users.view,users.edit,roles.create,roles.delete,roles.view'
            ],
        ]);

        $role = DB::transaction(function () use ($validated) {

            $role = Role::create([
                'name' => $validated['englishName'],
                'display_name' => $validated['role'],
                'guard_name' => 'web',
            ]);

            $permissions = [];

            foreach ($validated['permissions'] as $permissionName) {

                $permissions[] = Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]);
            }

            $role->syncPermissions($permissions);

            return $role;
        });

        return response()->json([
            'message' => 'نقش با موفقیت ثبت شد.',
            'role' => $role->load('permissions'),
        ], 201);
    }

    public function addPermission(Request $request)
    {
        Gate::authorize('view-admin-dashboard');

        $permission = Permission::create([
            'name' => $request->create_role,
            'guard_name' => 'web'
        ]);

        return 'permission' . $permission->name . 'added';
    }

    public function update(Request $request, User $user)
    {
        Gate::authorize('view-admin-dashboard');

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],

            'phone' => [
                'required',
                'string',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::exists('roles', 'name')->where('guard_name', 'web'),
            ],
        ]);

        $user->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
        ]);

        $user->syncRoles([$validated['role']]);

        $user->load('roles');

        $role = $user->roles->first();

        return response()->json([
            'message' => 'اطلاعات کاربر با موفقیت ویرایش شد.',
            'user' => [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'phone' => $user->phone,
                'email' => $user->email,
                'role' => $role?->name,
                'role_display_name' => $role?->display_name,
                'date' => $user->created_at->format('Y/m/d'),
                'dateValue' => $user->created_at->timestamp,
                'is_active' => $user->is_active,
            ],
        ]);
    }

    public function destroy(User $user)
    {
        Gate::authorize('view-admin-dashboard');

        if ($user->id === auth()->id()) {
            return response()->json([
                'message' => 'نمی‌توانید حساب کاربری خودتان را حذف کنید.'
            ], 403);
        }

        $user->delete();

        return response()->json([
            'message' => 'کاربر با موفقیت حذف شد.'
        ]);
    }

    public function deleteRole(Role $role)
    {
        Gate::authorize('view-admin-dashboard');

        if ($role->name === 'Admin') {
            return response()->json([
                'message' => 'امکان حذف نقش مدیر اصلی وجود ندارد.'
            ], 403);
        }

        $role->delete();

        return response()->json([
            'message' => 'نقش با موفقیت حذف شد.'
        ]);
    }

    public function store(Request $request)
    {
        Gate::authorize('view-admin-dashboard');

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'unique:users,phone'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],

            'role' => [
                'required',
                Rule::exists('roles', 'name')->where('guard_name', 'web'),
            ],
        ]);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'username' => $validated['phone'],
            'password' => $validated['password'],
        ]);

        $user->assignRole($validated['role']);

        $user->load('roles');

        $role = $user->roles->first();

        return response()->json([
            'message' => 'کاربر با موفقیت ایجاد شد.',
            'user' => [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'phone' => $user->phone,
                'email' => $user->email,
                'role' => $role?->name,
                'role_display_name' => $role?->display_name,
                'date' => $user->created_at->format('Y/m/d'),
                'dateValue' => $user->created_at->timestamp,
                'status' => 'success',
                'is_active' => $user->is_active,
            ],
        ], 201);
    }
}
