@extends('layouts.app')

@section('title')
    {{ isset($user) ? 'Edit User' : 'Create User' }}
@endsection

@section('content')
    <div class="w-full">
        <x-common.page-header 
            :title="isset($user) ? 'Edit User' : 'Create New User'"
            :description="isset($user) ? 'Edit user information' : 'Add a new user to the system'"
            :breadcrumbs="[
                ['label' => 'Users', 'route' => route('users.index')],
                ['label' => isset($user) ? 'Edit User' : 'Create User', 'route' => null],
            ]"
        />
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <x-form.layout.form :action="isset($user) ? route('users.update', $user) : route('users.store')" :method="isset($user) ? 'PUT' : 'POST'" :model="$user ?? null" class="space-y-6">
                <x-form.layout.group title="User Information" description="Enter the user's basic information">
                    <x-form.input.input 
                        name="name"
                        label="Full Name"
                        placeholder="Enter full name"
                        :value="old('name', $user->name ?? '')"
                        required
                        helpText="Enter the user's full name as it should appear in the system"
                    />
                    <x-form.input.input 
                        name="email"
                        type="email"
                        label="Email Address"
                        placeholder="Enter email address"
                        :value="old('email', $user->email ?? '')"
                        required
                        helpText="Enter a valid email address that will be used for login"
                    />
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-form.input.input 
                            name="password"
                            type="password"
                            label="Password"
                            placeholder="Enter password"
                            :required="!isset($user)"
                            helpText="Password must be at least 8 characters long"
                        />
                        <x-form.input.input 
                            name="password_confirmation"
                            type="password"
                            label="Confirm Password"
                            placeholder="Confirm password"
                            :required="!isset($user)"
                            helpText="Re-enter the password to confirm"
                        />
                    </div>
                </x-form.layout.group>

                <x-form.layout.group title="User Roles" description="Assign roles to the user">
                    <div class="space-y-3">
                        @foreach ($roles as $role)
                            @if(!auth()->user()->hasRole('Developer') && $role->name == 'Developer')
                                @continue
                            @endif
                            <x-form.input.radio 
                                name="roles[]"
                                :value="$role->name"
                                :label="$role->name"
                                :checked="in_array($role->name, old('roles', isset($user) ? $user->roles->pluck('name')->toArray() : []))"
                                color="blue"
                                helpText="This role has {{ $role->permissions->count() }} permissions"
                            >
                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if ($role->name == 'Developer') bg-red-100 text-red-800
                                    @elseif($role->name == 'Admin') bg-blue-100 text-blue-800
                                    @else bg-green-100 text-green-800 @endif">
                                    {{ $role->permissions->count() }} permissions
                                </span>
                            </x-form.input.radio>
                        @endforeach
                    </div>
                </x-form.layout.group>

                <x-form.layout.actions :backRoute="route('users.index')" :submitText="isset($user) ? 'Save User' : 'Create User'" :isEdit="isset($user)" />
            </x-form.layout.form>
        </div>
    </div>
@endsection
