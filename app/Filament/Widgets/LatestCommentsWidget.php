<?php

namespace App\Filament\Widgets;

use App\Models\Comment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class LatestCommentsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Ucapan & Konfirmasi Kehadiran Terbaru';

    public function table(Table $table): Table
    {
        $invitationId = Auth::user()?->invitation?->id;

        return $table
            ->query(
                Comment::query()
                    ->when(
                        $invitationId,
                        fn ($query) => $query->where('invitation_id', $invitationId),
                        fn ($query) => $query->whereRaw('1 = 0')
                    )
                    ->latest()
            )
            ->defaultPaginationPageOption(5)
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->weight('medium')
                    ->searchable(),
                Tables\Columns\TextColumn::make('ucapan')
                    ->label('Ucapan')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->ucapan),
                Tables\Columns\TextColumn::make('kehadiran')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Hadir' : 'Tidak Hadir')
                    ->color(fn ($state) => $state ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->since(),
            ])
            ->emptyStateHeading('Belum ada ucapan masuk')
            ->emptyStateDescription('Ucapan dan konfirmasi kehadiran dari tamu undangan akan muncul di sini.');
    }
}
