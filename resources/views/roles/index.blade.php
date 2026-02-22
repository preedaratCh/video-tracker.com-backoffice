@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Role And Permission Management</h1>
            <p class="text-gray-600 mt-1">Manage roles and their permissions</p>
        </div>
        <div>
            @can('create_roles')
        <a href="{{ route('roles.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i>
            Add Role
        </a>
        @endcan

        </div>
    </div>

    <!-- Roles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roles as $role)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-shield text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $role->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $role->permissions->count() }} permissions</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        @can('edit_roles')
                        <a href="{{ route('roles.edit', $role) }}" 
                           class="text-blue-600 hover:text-blue-900 p-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        @endcan
                        
                        @can('delete_roles')
                        @if($role->users()->count() === 0)
                        <form method="POST" action="{{ route('roles.destroy', $role) }}" 
                              class="inline" onsubmit="return confirm('Are you sure you want to delete this role?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 p-1">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                        @endcan
                    </div>
                </div>

                <!-- Permissions -->
                <div class="space-y-2">
                    <h4 class="text-sm font-medium text-gray-700">Permissions:</h4>
                    <div class="flex flex-wrap gap-1">
                        @foreach($role->permissions->take(5) as $permission)
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $permission->name }}
                        </span>
                        @endforeach
                        @if($role->permissions->count() > 5)
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                            +{{ $role->permissions->count() - 5 }} more
                        </span>
                        @endif
                    </div>
                </div>

                <!-- Users with this role -->
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Users with this role:</h4>
                    <div class="flex items-center space-x-2">
                        @if($role->users->count() > 0)
                            @foreach($role->users->take(3) as $user)
                            <div class="w-6 h-6 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                <span class="text-white text-xs font-medium">{{ substr($user->name, 0, 1) }}</span>
                            </div>
                            @endforeach
                            @if($role->users->count() > 3)
                            <span class="text-xs text-gray-500">+{{ $role->users->count() - 3 }} more</span>
                            @endif
                        @else
                            <span class="text-xs text-gray-500">No users assigned</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($roles->count() === 0)
    <div class="text-center py-12">
        <i class="fas fa-user-shield text-gray-400 text-4xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No roles found</h3>
        <p class="text-gray-500 mb-6">Get started by creating your first role.</p>
        @can('create_roles')
        <a href="{{ route('roles.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i>
            Add Role
        </a>
        @endcan
    </div>
    @endif

    <!-- Pagination -->
    @if($roles->hasPages())
    <div class="flex justify-center">
        {{ $roles->links() }}
    </div>
    @endif
</div>
@endsection
