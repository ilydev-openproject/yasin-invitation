<x-filament-widgets::widget>
    <x-filament::section>
        @if ($invitation)
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            Halo, {{ $user->name }} 👋
                        </span>
                        @if ($daysRemaining !== null)
                            @if ($daysRemaining > 0)
                                <x-filament::badge color="warning">
                                    H-{{ $daysRemaining }} menuju hari H
                                </x-filament::badge>
                            @elseif ($daysRemaining === 0)
                                <x-filament::badge color="success">
                                    Hari Ini Acara! 🎉
                                </x-filament::badge>
                            @else
                                <x-filament::badge color="gray">
                                    Acara Selesai
                                </x-filament::badge>
                            @endif
                        @endif
                    </div>

                    <h2 class="text-2xl font-bold tracking-tight text-gray-950 dark:text-white">
                        Undangan {{ $invitation->bride_nickname }} &amp; {{ $invitation->groom_nickname }}
                    </h2>

                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-600 dark:text-gray-300">
                        @if ($formattedDate)
                            <span class="inline-flex items-center gap-1.5">
                                <x-filament::icon icon="heroicon-o-calendar-days" class="h-4 w-4 text-primary-500" />
                                {{ $formattedDate }}
                            </span>
                        @endif
                        @if ($invitationUrl)
                            <span class="inline-flex items-center gap-1.5">
                                <x-filament::icon icon="heroicon-o-link" class="h-4 w-4 text-primary-500" />
                                <a href="{{ $invitationUrl }}" target="_blank" class="font-medium text-primary-600 hover:underline dark:text-primary-400">
                                    {{ $invitationUrl }}
                                </a>
                            </span>
                        @endif
                    </div>
                </div>

                <div
                    x-data="{ copied: false }"
                    class="flex flex-wrap items-center gap-2"
                >
                    @if ($invitationUrl)
                        <x-filament::button
                            color="gray"
                            icon="heroicon-o-clipboard-document"
                            x-on:click="
                                navigator.clipboard.writeText(@js($invitationUrl));
                                copied = true;
                                setTimeout(() => copied = false, 2000);
                            "
                        >
                            <span x-show="!copied">Salin Link</span>
                            <span x-show="copied" x-cloak>Tersalin!</span>
                        </x-filament::button>

                        <x-filament::button
                            tag="a"
                            href="{{ $invitationUrl }}"
                            target="_blank"
                            color="primary"
                            icon="heroicon-o-arrow-top-right-on-square"
                        >
                            Lihat Undangan
                        </x-filament::button>
                    @endif

                    <x-filament::button
                        tag="a"
                        href="{{ $formBasicUrl }}"
                        color="gray"
                        icon="heroicon-o-pencil-square"
                    >
                        Edit Detail
                    </x-filament::button>
                </div>
            </div>
        @else
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div class="space-y-1">
                    <h2 class="text-xl font-bold text-gray-950 dark:text-white">
                        Selamat datang, {{ $user?->name }}!
                    </h2>
                    <p class="text-sm text-gray-600 dark:text-gray-300">
                        Anda belum membuat undangan. Mulai dengan mengisi <strong>Detail Invitation</strong> untuk mendapatkan link undangan Anda.
                    </p>
                </div>

                <div>
                    <x-filament::button
                        tag="a"
                        href="{{ $formBasicUrl }}"
                        color="primary"
                        icon="heroicon-o-plus-circle"
                    >
                        Buat Undangan Sekarang
                    </x-filament::button>
                </div>
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
