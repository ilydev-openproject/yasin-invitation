<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\FormMedia;
use App\Filament\Resources\GuestResource;
use App\Models\Comment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class InvitationStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $invitation = Auth::user()?->invitation;

        $guestCount = $invitation ? $invitation->guest()->count() : 0;
        $commentQuery = $invitation
            ? Comment::where('invitation_id', $invitation->id)
            : Comment::whereRaw('1 = 0');
        $commentCount = (clone $commentQuery)->count();
        $attendingCount = (clone $commentQuery)->where('kehadiran', true)->count();
        $mediaCount = $invitation ? $invitation->media()->count() : 0;

        return [
            Stat::make('Tamu Undangan', $guestCount)
                ->description('Kelola & kirim undangan WA')
                ->descriptionIcon('heroicon-o-users')
                ->color('primary')
                ->url(GuestResource::getUrl('index')),

            Stat::make('Ucapan & Doa', $commentCount)
                ->description('Pesan dari tamu undangan')
                ->descriptionIcon('heroicon-o-chat-bubble-left-right')
                ->color('info'),

            Stat::make('Konfirmasi Hadir', $attendingCount)
                ->description($commentCount > 0 ? "dari {$commentCount} ucapan" : 'Belum ada konfirmasi')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Foto Terupload', $mediaCount)
                ->description('Cover, mempelai, hero & galeri')
                ->descriptionIcon('heroicon-o-photo')
                ->color('warning')
                ->url(FormMedia::getUrl()),
        ];
    }
}
