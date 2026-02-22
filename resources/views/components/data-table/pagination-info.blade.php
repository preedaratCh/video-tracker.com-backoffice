@props([
    'data' => null
])

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-700">
            Showing {{ $data->firstItem() ?? 0 }} to {{ $data->lastItem() ?? 0 }} of {{ $data->total() }} items
        </div>
        @if($data->hasPages())
            {{ $data->appends(request()->query())->links() }}
        @endif
    </div>
</div> 