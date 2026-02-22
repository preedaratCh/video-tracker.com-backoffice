@props([
    'name' => 'search',
    'placeholder' => 'Search...',
    'value' => null,
    'route' => null,
    'debounce' => 500
])

<div class="mb-6">
    <input type="text" 
           id="{{ $name }}" 
           name="{{ $name }}" 
           value="{{ $value ?? request($name) }}"
           placeholder="{{ $placeholder }}"
           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
           autocomplete="off"
           data-route="{{ $route }}"
           data-debounce="{{ $debounce }}">
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('{{ $name }}');
    if (!searchInput) return;
    
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            const route = searchInput.dataset.route;
            if (!route) return;
            
            // Create form and submit
            const form = document.createElement('form');
            form.method = 'GET';
            form.action = route;
            
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = searchInput.name;
            input.value = searchInput.value;
            
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }, parseInt(searchInput.dataset.debounce));
    });
});
</script> 