<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->checkPermission('manage_users');

        $query = User::with(['roles' => function($q) {
            $q->select('roles.id', 'roles.name');
        }]);

        // Advanced search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('roles', function($roleQuery) use ($search) {
                      $roleQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $users = $query->orderBy('created_at', 'desc')
                      ->paginate(10)
                      ->withQueryString();

        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->checkPermission('create_users');

        $roles = Role::select('id', 'name')->get();
        return view('users.form', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->checkPermission('create_users');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array'],
            'roles.*' => ['exists:roles,name']
        ]);

        $user = User::create($request->all());

        $user->assignRole($validated['roles']);

        return $this->successResponse('User created successfully!', null, route('users.index'));
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $this->checkPermission('manage_users');

        $roles = Role::select('id', 'name')->get();
        return view('users.form', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $this->checkPermission('edit_users');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
            'roles' => ['required', 'array'],
            'roles.*' => ['exists:roles,name']
        ]);

        $user->update($request->all());
        
        // remove all roles first
        $user->roles()->detach();
        
        // then assign new roles    
        $user->syncRoles($validated['roles']);

        return $this->successResponse('User updated successfully!', null, route('users.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $this->checkPermission('delete_users');

        if ($user->id === auth()->id()) {
            return $this->errorResponse('You cannot delete your own account!', null, route('users.index'));
        }

        $user->delete();

        return $this->successResponse('User deleted successfully!', null, route('users.index'));
    }

    /**
     * DataTables AJAX endpoint for users list
     */
    public function data(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
        
        $this->checkPermission('manage_users');
        
        $query = User::with('roles');
        
        return DataTables::of($query)
            ->addColumn('role', function($user) {
                return $user->roles->pluck('name')->implode(', ');
            })
            ->addColumn('actions', function($user) {
                return $this->getActionButtons($user);
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    /**
     * Generate action buttons for user
     */
    private function getActionButtons(User $user): string
    {
        $html = '<div class="flex items-center space-x-1">';
        
        if (auth()->user()->can('edit_users')) {
            $html .= '<a href="'.route('users.edit', $user->id).'" class="inline-flex items-center px-2 py-1 text-xs font-medium text-yellow-600 hover:text-yellow-900 hover:bg-yellow-50 rounded transition-colors duration-200" title="Edit"><i class="fas fa-edit"></i></a>';
        }
        
        if (auth()->user()->can('delete_users') && $user->id !== auth()->id()) {
            $html .= '<form method="POST" action="'.route('users.destroy', $user->id).'" class="inline" onsubmit="return confirm(\'Are you sure you want to delete this user?\')">'
                .csrf_field().method_field('DELETE').'<button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 hover:text-red-900 hover:bg-red-50 rounded transition-colors duration-200" title="Delete"><i class="fas fa-trash"></i></button></form>';
        }
        
        $html .= '</div>';
        
        return $html;
    }
}
