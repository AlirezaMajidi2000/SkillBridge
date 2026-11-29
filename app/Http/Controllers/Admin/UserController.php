<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Gate;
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


}
