<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Langkah Persiapan Undangan
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::badge :color="$completedCount === $totalCount ? 'success' : 'warning'">
                {{ $completedCount }}/{{ $totalCount }} Selesai ({{ $progressPercent }}%)
            </x-filament::badge>
        </x-slot>

        <div class="mb-4 h-2 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
            <div
                class="h-full rounded-full bg-primary-500 transition-all duration-300"
                style="width: {{ $progressPercent }}%"
            ></div>
        </div>

        <div class="divide-y divide-gray-200 dark:divide-white/10">
            @foreach ($steps as $step)
                <a
                    href="{{ $step['url'] }}"
                    class="flex items-center justify-between gap-3 py-3 transition hover:bg-gray-50 dark:hover:bg-white/5 px-2 -mx-2 rounded-lg"
                >
                    <div class="flex items-start gap-3">
                        @if ($step['done'])
                            <x-filament::icon
                                icon="heroicon-s-check-circle"
                                class="mt-0.5 h-5 w-5 shrink-0 text-success-500"
                            />
                        @else
                            <x-filament::icon
                                icon="heroicon-o-clock"
                                class="mt-0.5 h-5 w-5 shrink-0 text-gray-400"
                            />
                        @endif

                        <div>
                            <p class="text-sm font-medium {{ $step['done'] ? 'text-gray-950 dark:text-white' : 'text-gray-700 dark:text-gray-200' }}">
                                {{ $step['label'] }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                {{ $step['description'] }}
                            </p>
                        </div>
                    </div>

                    <x-filament::icon
                        icon="heroicon-m-chevron-right"
                        class="h-4 w-4 shrink-0 text-gray-400"
                    />
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
