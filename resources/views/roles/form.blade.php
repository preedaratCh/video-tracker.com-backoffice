@extends('layouts.app')

@section('title')
    {{ isset($role) ? 'Edit Role' : 'Create Role' }}
@endsection

@section('content')
    <div class="w-full">
        <x-common.page-header :title="isset($role) ? 'Edit Role' : 'Create New Role'" :description="isset($role) ? 'Edit role information and permissions' : 'Add a new role with specific permissions'" :breadcrumbs="[
            ['label' => 'Roles', 'route' => route('roles.index')],
            ['label' => isset($role) ? 'Edit Role' : 'Create Role', 'route' => null],
        ]" />
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <x-form.layout.form :action="isset($role) ? route('roles.update', $role) : route('roles.store')" :method="isset($role) ? 'PUT' : 'POST'" :model="$role ?? null" class="space-y-6">
                <x-form.layout.group title="Role Information" description="Enter the role's basic information">
                    <x-form.input.input name="name" label="Role Name" placeholder="Enter role name" :value="old('name', $role->name ?? '')"
                        required helpText="Enter a unique name for this role (e.g., Admin, Manager, User)" />
                </x-form.layout.group>

                <x-form.layout.group title="Role Permissions" description="Select permissions for this role">
                    <div class="space-y-6">
                        @foreach ($permissionGroups as $group => $groupPermissions)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-gray-900 mb-3 flex items-center">
                                    @php
                                        // Dynamic icon/color by group (customize as needed)
                                        $icon = 'fas fa-key text-gray-500';
                                        $color = 'gray';
                                        $helpText = '';
                                        if (str_contains($group, 'dashboard')) {
                                            $icon = 'fas fa-tachometer-alt text-blue-600';
                                            $color = 'blue';
                                            $helpText = 'Allow access to the main dashboard';
                                        } elseif (str_contains($group, 'user')) {
                                            $icon = 'fas fa-users text-green-600';
                                            $color = 'green';
                                            $helpText = 'Manage user accounts and permissions';
                                        } elseif (str_contains($group, 'role') || str_contains($group, 'permission')) {
                                            $icon = 'fas fa-user-shield text-purple-600';
                                            $color = 'purple';
                                            $helpText = 'Create and manage roles and permissions';
                                        }
                                        // Group label
                                        $label = ucwords(str_replace(['_', '-'], ' ', $group));
                                    @endphp
                                    <i class="{{ $icon }} mr-2"></i>
                                    {{ $label }}
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    @foreach ($groupPermissions as $permission)
                                        <x-form.input.checkbox name="permissions[]" :value="$permission->name" :label="ucwords(str_replace('_', ' ', $permission->name))"
                                            :checked="in_array(
                                                $permission->name,
                                                old(
                                                    'permissions',
                                                    isset($role) ? $role->permissions->pluck('name')->toArray() : [],
                                                ),
                                            )" :color="$color" :helpText="$helpText" />
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </x-form.layout.group>

                <!-- Quick Role Templates -->
                <x-form.layout.group title="Quick Templates" description="Use predefined role templates">
                    <div class="grid grid-cols-1 md:grid-cols-{{ count($roles) }} gap-3">
                        @foreach ($roles as $templateRole)
                            <button type="button" onclick="selectTemplate('{{ $templateRole->name }}')"
                                class="text-left p-3 bg-white border border-gray-200 rounded-lg hover:border-purple-300 hover:bg-purple-50 transition-colors duration-200">
                                <div class="font-medium text-gray-900">{{ $templateRole->name }}</div>
                                <div class="text-xs text-gray-500">Full access to all features</div>
                            </button>
                        @endforeach
                    </div>
                </x-form.layout.group>

                <x-form.layout.actions :backRoute="route('roles.index')" :submitText="isset($role) ? 'Save Role' : 'Create Role'" :isEdit="isset($role)" />
            </x-form.layout.form>
        </div>
    </div>

    <script>
        function selectTemplate(template) {
            const checkboxes = document.querySelectorAll('input[name="permissions[]"]');

            // Clear all checkboxes first
            checkboxes.forEach(checkbox => checkbox.checked = false);

            // Select permissions based on template
            switch (template) {
                @foreach ($roles as $templateRole)
                    case '{{ $templateRole->name }}':
                    // call api to get permissions
                    fetch(`{{ route('roles.get-permissions', $templateRole) }}`)
                        .then(response => response.json())
                        .then(data => {
                            data.forEach(permission => {
                                checkboxes.forEach(checkbox => {
                                    if (checkbox.value === permission) {
                                        checkbox.checked = true;
                                    }
                                });
                            });
                        });
                    break;
                @endforeach
                checkboxes.forEach(checkbox => checkbox.checked = true);
                break;
            }
        }
        // Improved permission checkbox logic for better clarity and efficiency
        document.querySelectorAll('input[name="permissions[]"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const [action, suffix] = this.value.split('_', 2);
                if (!suffix) return; // skip malformed values

                // Helper selectors
                const manageSelector = `input[name="permissions[]"][value="manage_${suffix}"]`;
                const viewSelector = `input[name="permissions[]"][value="view_${suffix}"]`;
                const allSuffixSelector = `input[name="permissions[]"][value$="_${suffix}"]`;

                const manageCheckbox = document.querySelector(manageSelector);
                const viewCheckbox = document.querySelector(viewSelector);
                const allSuffixCheckboxes = Array.from(document.querySelectorAll(allSuffixSelector));

                if (action === 'manage') {
                    if (this.checked) {
                        // Check view permissions for this suffix
                        viewCheckbox.checked = true;
                    } else {
                        // Uncheck all permissions for this suffix
                        allSuffixCheckboxes.forEach(cb => cb.checked = false);
                    }
                } else {
                    if (this.checked) {
                        // If any permission is checked, ensure manage is checked
                        if (manageCheckbox) manageCheckbox.checked = true;
                    } else {
                        // If no other permission for this suffix is checked, uncheck manage
                        const othersChecked = allSuffixCheckboxes.some(cb => cb !== manageCheckbox && cb.checked);
                        if (!othersChecked && manageCheckbox) manageCheckbox.checked = false;
                    }
                }
            });
        });
    </script>
@endsection
