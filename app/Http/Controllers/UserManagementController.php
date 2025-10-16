<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage users');
    }

    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = User::with('roles')->select('users.*');

            return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('action', function ($user) {
                    return view('user-management.users.actions', compact('user'));
                })
                ->addColumn('roles', function ($user) {
                    return $user->roles->pluck('name')->implode(', ');
                })
                ->editColumn('user_type', function ($user) {
                    $userTypes = User::getUserTypes();
                    return $userTypes[$user->user_type] ?? $user->user_type;
                })
                ->editColumn('created_at', function ($user) {
                    return $user->created_at->format('Y-m-d H:i');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('user-management.users.index');
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::all();
        $userTypes = User::getUserTypes();
        return view('user-management.users.create', compact('roles', 'userTypes'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::min(8)],
            'mobile_1' => 'required|string|max:20',
            'mobile_2' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:20|unique:users',
            'user_type' => 'required|in:' . implode(',', array_keys(User::getUserTypes())),
            'role' => 'required|exists:roles,id',
            'referral_commission_percent' => 'nullable|numeric|min:0|max:100',
            'session_percent' => 'nullable|numeric|min:0|max:100',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'mobile_1' => $request->mobile_1,
            'mobile_2' => $request->mobile_2,
            'national_id' => $request->national_id,
            'user_type' => $request->user_type,
            'referral_commission_percent' => $request->referral_commission_percent,
            'session_percent' => $request->session_percent,
            'salary' => $request->salary,
        ]);

        $user->assignRole($request->role);

        return redirect()->route('user-management.users.index')
            ->with('success', 'تم إنشاء المستخدم بنجاح');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        $user->load('roles.permissions');
        return view('user-management.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $userTypes = User::getUserTypes();
        return view('user-management.users.edit', compact('user', 'roles', 'userTypes'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'mobile_1' => 'required|string|max:20',
            'mobile_2' => 'nullable|string|max:20',
            'national_id' => 'nullable|string|max:20|unique:users,national_id,' . $user->id,
            'user_type' => 'required|in:' . implode(',', array_keys(User::getUserTypes())),
            'role' => 'required|exists:roles,id',
            'referral_commission_percent' => 'nullable|numeric|min:0|max:100',
            'session_percent' => 'nullable|numeric|min:0|max:100',
            'salary' => 'nullable|numeric|min:0',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'mobile_1' => $request->mobile_1,
            'mobile_2' => $request->mobile_2,
            'national_id' => $request->national_id,
            'user_type' => $request->user_type,
            'referral_commission_percent' => $request->referral_commission_percent,
            'session_percent' => $request->session_percent,
            'salary' => $request->salary,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);
        $user->syncRoles([$request->role]);

        return redirect()->route('user-management.users.index')
            ->with('success', 'تم تحديث بيانات المستخدم بنجاح');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف حسابك الشخصي'
            ]);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المستخدم بنجاح'
        ]);
    }

    /**
     * Display a listing of roles.
     */
    public function roles(Request $request)
    {
        if ($request->ajax()) {
            $roles = Role::withCount('users')->select('roles.*');

            return DataTables::of($roles)
                ->addColumn('action', function ($role) {
                    return view('user-management.roles.actions', compact('role'));
                })
                ->addColumn('permissions_count', function ($role) {
                    return $role->permissions()->count();
                })
                ->editColumn('created_at', function ($role) {
                    return $role->created_at->format('Y-m-d H:i');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $roles = Role::withCount(['users', 'permissions'])->get();
        return view('user-management.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function createRole()
    {
        $permissions = Permission::all()->groupBy(function($permission) {
            return explode(' ', $permission->name)[1] ?? 'other';
        });
        return view('user-management.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles',
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('user-management.roles.index')
            ->with('success', 'تم إنشاء الدور بنجاح');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function editRole(Role $role)
    {
        $permissions = Permission::all()->groupBy(function($permission) {
            return explode(' ', $permission->name)[1] ?? 'other';
        });
        return view('user-management.roles.edit', compact('role', 'permissions'));
    }

    /**
     * Display the specified role.
     */
    public function showRole(Role $role)
    {
        $role->load('permissions', 'users');
        return view('user-management.roles.show', compact('role'));
    }

    /**
     * Update the specified role in storage.
     */
    public function updateRole(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return redirect()->route('user-management.roles.index')
            ->with('success', 'تم تحديث الدور بنجاح');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroyRole(Role $role)
    {
        if ($role->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف الدور لوجود مستخدمين مرتبطين به'
            ]);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الدور بنجاح'
        ]);
    }

    /**
     * Display a listing of permissions.
     */
    public function permissions()
    {
        $permissions = Permission::all()->groupBy(function($permission) {
            return explode(' ', $permission->name)[1] ?? 'other';
        });
        return view('user-management.permissions.index', compact('permissions'));
    }
}