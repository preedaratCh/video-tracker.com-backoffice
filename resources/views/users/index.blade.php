@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <x-data-table.page-header 
        title="User Management"
        description="Manage all users and their roles"
        actionText="Add User"
        actionUrl="{{ route('users.create') }}"
        actionPermission="create_users"
    />

    <!-- Search -->
    <x-data-table.search-input 
        name="search"
        placeholder="Search users by name or email..."
        route="{{ route('users.index') }}"
    />

    <!-- Users Table -->
    <x-data-table.data-table 
        :data="$users"
        :columns="[
            [
                'label' => 'Info',
                'key' => 'info',
                'width' => '60%'
            ],
            [
                'label' => 'Roles',
                'key' => 'roles',
                'width' => '10%'
            ],
            [
                'label' => 'Created At',
                'key' => 'created_at',
                'width' => '10%'
            ],
            [
                'label' => 'Updated At',
                'key' => 'updated_at',
                'width' => '10%'
            ],
            [
                'label' => '',
                'key' => 'actions',
                'width' => '10%'
            ]
        ]"
        emptyMessage="No users found"
        emptyIcon="fas fa-users"
        tableId="usersTable"
    >
        @foreach($users as $user)
        <x-data-table.table-row :item="$user">
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-medium">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex flex-wrap gap-1">
                    @foreach($user->roles as $role)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ $role->name }}
                    </span>
                    @endforeach
                    @if($user->roles->count() === 0)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                        No Role
                    </span>
                    @endif
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-50">
                {{ $user->created_at->format('M d, Y') }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                {{ $user->updated_at->format('M d, Y') }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                <x-data-table.action-buttons 
                    :item="$user"
                    :editRoute="route('users.edit', $user->id)"
                    :deleteRoute="route('users.destroy', $user->id)"
                    editPermission="edit_users"
                    deletePermission="delete_users"
                    :canEdit="!$user->hasRole('Developer')"
                    :canDelete="auth()->user()->hasRole('Developer') || ($user->id !== auth()->id() && !$user->hasRole('Developer'))"
                />
            </td>
        </x-data-table.table-row>
        @endforeach
    </x-data-table.data-table>

    <!-- Pagination -->
    <x-data-table.pagination-info :data="$users" />
</div>
@endsection
