<x-filament-widgets::widget>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach ($this->getActions() as $action)
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-lg flex items-center justify-center
                            @if($action['color'] === 'success') bg-green-100 text-green-600 dark:bg-green-900 dark:text-green-400
                            @elseif($action['color'] === 'primary') bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-400
                            @elseif($action['color'] === 'warning') bg-yellow-100 text-yellow-600 dark:bg-yellow-900 dark:text-yellow-400
                            @elseif($action['color'] === 'info') bg-cyan-100 text-cyan-600 dark:bg-cyan-900 dark:text-cyan-400
                            @elseif($action['color'] === 'danger') bg-red-100 text-red-600 dark:bg-red-900 dark:text-red-400
                            @else bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400
                            @endif">
                            <x-heroicon-m-{{ $action['icon'] }} class="w-5 h-5" />
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <a href="{{ $action['url'] }}" 
                           class="block hover:bg-gray-50 dark:hover:bg-gray-700 rounded-md p-2 -m-2 transition-colors duration-200">
                            <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-1">
                                {{ $action['label'] }}
                            </h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $action['description'] }}
                            </p>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-filament-widgets::widget>

