<!-- resources/views/filament/locale-switcher.blade.php -->
<div class="flex items-center mx-3">
    @if(app()->getLocale() === 'ar')
        <a href="{{ route('switch.locale', 'en') }}"
           class="flex items-center gap-1 px-3 py-1.5 text-sm font-medium rounded-lg
                  bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600
                  text-gray-700 dark:text-gray-200 transition">
            🇺🇸 English
        </a>
    @else
        <a href="{{ route('switch.locale', 'ar') }}"
           class="flex items-center gap-1 px-3 py-1.5 text-sm font-medium rounded-lg
                  bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600
                  text-gray-700 dark:text-gray-200 transition">
            🇪🇬 العربية
        </a>
    @endif
</div>