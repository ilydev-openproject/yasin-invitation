<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\FormBasic;
use App\Filament\Pages\FormMedia;
use App\Filament\Resources\GuestResource;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class InvitationOverviewWidget extends Widget
{
    protected static string $view = 'filament.widgets.invitation-overview-widget';

    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    public function getViewData(): array
    {
        $user = Auth::user();
        $invitation = $user?->invitation;

        $invitationUrl = $invitation?->slug
            ? route('invitation.show', ['slug' => $invitation->slug])
            : null;

        $daysRemaining = null;
        $formattedDate = null;

        if ($invitation?->event_date) {
            $eventDate = Carbon::parse($invitation->event_date)->startOfDay();
            $today = Carbon::today();
            $daysRemaining = (int) $today->diffInDays($eventDate, false);
            $formattedDate = $eventDate->translatedFormat('d F Y');
        }

        return [
            'user' => $user,
            'invitation' => $invitation,
            'invitationUrl' => $invitationUrl,
            'daysRemaining' => $daysRemaining,
            'formattedDate' => $formattedDate,
            'formBasicUrl' => FormBasic::getUrl(),
            'formMediaUrl' => FormMedia::getUrl(),
            'guestUrl' => GuestResource::getUrl('index'),
        ];
    }
}
