<x-filament-panels::page>
    <div class="space-y-6">
        {{-- Welcome Section with Role-based Content --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                        @if(auth()->user()->hasRole('super_admin'))
                            Welcome to Stockly Super Admin Dashboard
                        @elseif(auth()->user()->hasRole('admin'))
                            Welcome to Stockly Admin Dashboard
                        @else
                            Welcome to Stockly Dashboard
                        @endif
                    </h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        @if(auth()->user()->hasRole('super_admin'))
                            Monitor and manage your multi-tenant stock management system
                        @elseif(auth()->user()->hasRole('admin'))
                            Manage your company's inventory, sales, and operations
                        @else
                            Manage your branch operations and daily activities
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Last updated</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                        {{ now()->format('M j, Y g:i A') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Widgets Section --}}
        <div class="space-y-6">
            {{ $this->getWidgets() }}
        </div>
    </div>
</x-filament-panels::page>