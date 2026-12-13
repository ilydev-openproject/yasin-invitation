<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\FormBasic;
use App\Filament\Pages\FormMedia;
use App\Filament\Resources\GuestResource;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class SetupChecklistWidget extends Widget
{
    protected static string $view = 'filament.widgets.setup-checklist-widget';

    protected static ?int $sort = 3;

    public function getViewData(): array
    {
        $invitation = Auth::user()?->invitation;

        $steps = [
            [
                'label' => 'Detail Mempelai & Tanggal',
                'description' => 'Nama panggilan, nama lengkap, dan tanggal acara',
                'done' => (bool) ($invitation && filled($invitation->slug) && filled($invitation->groom_name) && filled($invitation->bride_name)),
                'url' => FormBasic::getUrl(),
            ],
            [
                'label' => 'Data Keluarga & Acara',
                'description' => 'Nama orang tua dan jadwal akad/resepsi',
                'done' => (bool) ($invitation && $invitation->family()->exists() && $invitation->event()->exists()),
                'url' => FormBasic::getUrl(),
            ],
            [
                'label' => 'Upload Foto Undangan',
                'description' => 'Foto cover, mempelai, hero, dan galeri',
                'done' => (bool) ($invitation && $invitation->media()->exists()),
                'url' => FormMedia::getUrl(),
            ],
            [
                'label' => 'Rekening Hadiah Digital',
                'description' => 'Nomor rekening atau e-wallet untuk kado digital',
                'done' => (bool) ($invitation && $invitation->rekening()->exists()),
                'url' => FormBasic::getUrl(),
            ],
            [
                'label' => 'Tambah Tamu Undangan',
                'description' => 'Buat daftar tamu dan kirim undangan via WhatsApp',
                'done' => (bool) ($invitation && $invitation->guest()->exists()),
                'url' => GuestResource::getUrl('index'),
            ],
        ];

        $completedCount = collect($steps)->where('done', true)->count();
        $totalCount = count($steps);

        return [
            'steps' => $steps,
            'completedCount' => $completedCount,
            'totalCount' => $totalCount,
            'progressPercent' => $totalCount > 0 ? (int) round(($completedCount / $totalCount) * 100) : 0,
        ];
    }
}
