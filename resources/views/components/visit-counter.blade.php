<a href="{{ route('guest.visit-counter') }}" class="hover:text-blue-500">
    <div id="visit-counter" class="analytics-stats">
        <div class="flex gap-3 text-xs text-slate-300 flex-wrap">
            <div class="flex items-center gap-1">
                <span class="text-slate-300">●</span>
                <span class="font-medium">{{ number_format(\App\Models\Visit::getTotalVisits()) }}</span>
                <span class="opacity-75">{{ __('ui.visit_counter.total_visits') }}</span>
            </div>
        </div>
    </div>
</a>
