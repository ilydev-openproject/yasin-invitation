<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Form;
use Filament\Pages\Page;
use App\Models\Invitation;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Filament\Forms\Components\Group;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class FormMedia extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?int $navigationSort = 2;
    protected static ?string $title = 'Upload Foto';

    protected static string $view = 'filament.pages.form-media';

    protected function getHeaderActions(): array
    {
        $slug = Auth::user()?->invitation?->slug;

        return [
            Action::make('preview')
                ->label('Lihat Undangan')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->visible(fn (): bool => filled($slug))
                ->url(fn (): string => route('invitation.show', ['slug' => $slug]), shouldOpenInNewTab: true),
        ];
    }


    public ?array $data = [];
    public function mount(): void
    {
        if (!auth()->check()) {
            abort(403, 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();
        $invitation = $user->invitation;

        if (!$invitation) {
            Notification::make()
                ->title('Lengkapi Detail Invitation dulu')
                ->body('Silakan isi dan simpan Detail Invitation sebelum mengupload foto.')
                ->warning()
                ->send();
            $this->form->fill();
            return;
        }

        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Detail Undangan')
                    ->description('Masukkan informasi dasar untuk undangan Anda.')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('cover_image')
                            ->label('Cover Undangan')
                            ->collection('cover_image')
                            ->disk('foto')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('100')
                            ->downloadable()
                            ->lazy()
                            ->afterStateUpdated(function ($state) {
                                Log::info('Foto field state updated', ['state' => $state]);
                            })
                            ->columnSpanFull(),
                        SpatieMediaLibraryFileUpload::make('foto_bride')
                            ->label('Foto Wanita')
                            ->collection('bride_image')
                            ->disk('foto')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('100')
                            ->downloadable()
                            ->lazy()
                            ->afterStateUpdated(function ($state) {
                                Log::info('Foto field state updated', ['state' => $state]);
                            }),
                        SpatieMediaLibraryFileUpload::make('foto_groom')
                            ->label('Foto Pria')
                            ->collection('groom_image')
                            ->disk('foto')
                            ->image()
                            ->imageEditor()
                            ->imagePreviewHeight('100')
                            ->downloadable()
                            ->lazy()
                            ->afterStateUpdated(function ($state) {
                                Log::info('Foto field state updated', ['state' => $state]);
                            }),
                        Group::make([
                            SpatieMediaLibraryFileUpload::make('foto')
                                ->label('Foto Hero')
                                ->collection('hero')
                                ->disk('foto')
                                ->multiple()
                                ->maxFiles(4)
                                ->image()
                                ->imageEditor()
                                ->imagePreviewHeight('100')
                                ->downloadable()
                                ->lazy()
                                ->reorderable()
                                ->afterStateUpdated(function ($state) {
                                    Log::info('Foto field state updated', ['state' => $state]);
                                })
                                ->validationMessages([
                                    'maxFiles' => 'Maksimal 4 foto'
                                ]),

                            SpatieMediaLibraryFileUpload::make('foto_gallery')
                                ->label('Foto Galery')
                                ->collection('foto_gallery')
                                ->disk('foto')
                                ->multiple()
                                ->maxFiles(4)
                                ->image()
                                ->imageEditor()
                                ->imagePreviewHeight('100')
                                ->downloadable()
                                ->lazy()
                                ->reorderable()
                                ->afterStateUpdated(function ($state) {
                                    Log::info('Foto field state updated', ['state' => $state]);
                                })
                                ->validationMessages([
                                    'maxFiles' => 'Maksimal 4 foto'
                                ]),
                        ])
                            ->columns(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ])
            ->statePath('data')
            ->model(auth()->user()->invitation ?? Invitation::class);
    }

    public function submit(): void
    {
        $user = Auth::user();
        $invitation = $user->invitation;

        if (!$invitation) {
            Notification::make()
                ->title('Gagal menyimpan foto')
                ->body('Silakan isi dan simpan Detail Invitation terlebih dahulu.')
                ->danger()
                ->send();
            return;
        }

        $this->form->getState();

        // Simpan media
        $this->form->model($invitation)->saveRelationships();

        Notification::make()
            ->title('Berhasil!')
            ->body('Foto berhasil disimpan.')
            ->success()
            ->send();

        $this->form->fill();
    }
}
