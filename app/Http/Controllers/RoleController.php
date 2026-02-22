<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->checkPermission('manage_roles');

        $query = Role::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        $roles = $query->withCount('users')
                      ->orderBy('created_at', 'desc')
                      ->paginate(10)
                      ->withQueryString();

        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->can('create_roles')) {
            abort(403, 'Unauthorized action.');
        }

        $permissions = Permission::all();
        // group by subfix _* (e.g. _user, _partner, _personnel)    
        $permissionGroups = $permissions->groupBy(function ($permission) {
            return substr($permission->name, strpos($permission->name, '_') + 1);
        });
        $roles = Role::all();
        // dd($permissionGroups);
        return view('roles.form', compact('permissions', 'permissionGroups', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create_roles')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles'],
            'permissions' => ['required', 'array'],
            'permissions.*' => ['exists:permissions,name']
        ]);

        $role = Role::create($request->all());
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        if (!auth()->user()->can('edit_roles')) {
            abort(403, 'Unauthorized action.');
        }

        $permissions = Permission::all();
        // group by subfix _* (e.g. _user, _partner, _personnel)    
        $permissionGroups = $permissions->groupBy(function ($permission) {
            return substr($permission->name, strpos($permission->name, '_') + 1);
        });
        $roles = Role::all();
        return view('roles.form', compact('role', 'permissions', 'permissionGroups', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        if (!auth()->user()->can('edit_roles')) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'permissions' => ['required', 'array'],
            'permissions.*' => ['exists:permissions,name']
        ]);

        $role->update($request->all());
        $role->syncPermissions($request->permissions);

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        if (!auth()->user()->can('delete_roles')) {
            abort(403, 'Unauthorized action.');
        }

        if ($role->users()->count() > 0) {
            return redirect()->route('roles.index')
                ->with('error', 'Cannot delete role that has users assigned.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * DataTables AJAX endpoint for roles list
     */
    public function data(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }
        
        if (!auth()->user()->can('manage_roles')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $query = Role::with(['permissions', 'users']);
        
        return DataTables::of($query)
            ->addColumn('permissions', function($role) {
                return $role->permissions->pluck('name')->implode(', ');
            })
            ->addColumn('users_count', function($role) {
                return $role->users->count();
            })
            ->addColumn('actions', function($role) {
                $html = '<div class="flex items-center space-x-1">';
                
                if (auth()->user()->can('edit_roles')) {
                    $html .= '<a href="'.route('roles.edit', $role->id).'" class="inline-flex items-center px-2 py-1 text-xs font-medium text-yellow-600 hover:text-yellow-900 hover:bg-yellow-50 rounded transition-colors duration-200" title="Edit"><i class="fas fa-edit"></i></a>';
                }
                
                if (auth()->user()->can('delete_roles') && $role->users->count() === 0) {
                    $html .= '<form method="POST" action="'.route('roles.destroy', $role->id).'" class="inline" onsubmit="return confirm(\'Are you sure you want to delete this role?\')">'
                        .csrf_field().method_field('DELETE').'<button type="submit" class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 hover:text-red-900 hover:bg-red-50 rounded transition-colors duration-200" title="Delete"><i class="fas fa-trash"></i></button></form>';
                }
                
                $html .= '</div>';
                return $html;
            })
            ->editColumn('created_at', function($role) {
                return $role->created_at->format('d/m/Y H:i');
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function getPermissions(Role $role)
    {
        if (!auth()->user()->can('manage_roles')) {
            abort(403, 'Unauthorized action.');
        }
        
        $roleHasPermissions = $role->permissions->pluck('name')->toArray();
        
        return response()->json($roleHasPermissions);
    }
}
