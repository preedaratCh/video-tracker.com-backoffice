@props([
    'item' => null,
    'editRoute' => null,
    'deleteRoute' => null,
    'editPermission' => null,
    'deletePermission' => null,
    'actions' => [
        // {
        //     'label' => 'Reset Password',
        //     'route' => route('users.reset-password', $user->id),
        //     'icon' => 'fas fa-key',
        //     'buttonClass' => 'text-purple-700 bg-purple-100 hover:bg-purple-200 border border-purple-200',
        //     'permission' => 'manage_users'
        // }
    ],
    'canEdit' => true,
    'canDelete' => true
])

{{-- @dd($editPermission) --}}
{{-- @dd($canEdit) --}}
{{-- @dd($editPermission && $canEdit) --}}

<div class="flex items-center justify-end space-x-2">
    {{-- has edit route --}}
    @if ($editRoute) 
        {{-- has edit permission and can edit --}}
        @if ($editPermission && $canEdit)
            {{-- check if user has edit permission --}}
            @can($editPermission)
                <a href="{{ $editRoute }}"
                    class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-blue-700 bg-blue-100 hover:bg-blue-200 border border-blue-200 rounded-md transition-colors duration-200"
                    title="Edit">
                    <i class="fas fa-edit mr-1"></i>
                    Edit
                </a>
            @endcan
        @endif
    @endif

    {{-- has delete route --}}
    @if ($deleteRoute)
        {{-- has delete permission and can delete --}}
        @if ($deletePermission && $canDelete)
            {{-- check if user has delete permission --}}
            @can($deletePermission)
                <form method="POST" action="{{ $deleteRoute }}" class="inline delete-form" data-confirm="true">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 text-xs font-medium text-red-700 bg-red-100 hover:bg-red-200 border border-red-200 rounded-md transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                        title="Delete this item">
                        <i class="fas fa-trash mr-1"></i>
                        Delete
                    </button>
                </form>
            @endcan
        @endif
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // SweetAlert for delete confirmation
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
