@props([
    'columns' => [],
    'data' => [],
    'emptyMessage' => 'No data found',
    'emptyIcon' => 'fas fa-database',
    'tableId' => 'dataTable'
])

<div id="{{ $tableId }}" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    @foreach($columns as $column)
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider" style="width: {{ $column['width'] ?? 'auto' }};">
                            {{ $column['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>

@if($data->count() === 0)
<div class="text-center py-12">
    <i class="{{ $emptyIcon }} text-gray-400 text-4xl mb-4"></i>
    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $emptyMessage }}</h3>
    <p class="text-gray-500 mb-6">Try adjusting your search criteria or create a new item.</p>
</div>
@endif 