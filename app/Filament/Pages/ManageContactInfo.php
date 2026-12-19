<?php

namespace App\Filament\Pages;

use App\Actions\Contact\UpdateContactInfoAction;
use App\Repositories\Contracts\ContactRepositoryInterface;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageContactInfo extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Contact Info';

    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.manage-contact-info';

    public ?array $data = [];

    public function mount(): void
    {
        $contact = app(ContactRepositoryInterface::class)->get();

        $this->form->fill($contact ? $contact->toArray() : []);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Contact Details')->schema([
                    Forms\Components\TextInput::make('address')
                        ->label('Address')
                        ->maxLength(500)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('phone')
                        ->tel()
                        ->maxLength(50),

                    Forms\Components\TextInput::make('whatsapp')
                        ->label('WhatsApp')
                        ->tel()
                        ->maxLength(50),

                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->maxLength(255),
                ])->columns(3),

                Forms\Components\Section::make('Opening Hours')->schema([
                    Forms\Components\Repeater::make('opening_hours')
                        ->schema([
                            Forms\Components\TextInput::make('day')
                                ->label('Day / Period')
                                ->placeholder('Monday – Friday')
                                ->required(),

                            Forms\Components\TextInput::make('hours')
                                ->label('Hours')
                                ->placeholder('08:00 – 18:00')
                                ->required(),
                        ])
                        ->columns(2)
                        ->addActionLabel('Add Row')
                        ->columnSpanFull(),
                ]),

                Forms\Components\Section::make('Social Links')->schema([
                    Forms\Components\TextInput::make('social_links.facebook')
                        ->label('Facebook URL')
                        ->url()
                        ->prefix('https://'),

                    Forms\Components\TextInput::make('social_links.instagram')
                        ->label('Instagram URL')
                        ->url()
                        ->prefix('https://'),

                    Forms\Components\TextInput::make('social_links.youtube')
                        ->label('YouTube URL')
                        ->url()
                        ->prefix('https://'),
                ])->columns(3),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        app(UpdateContactInfoAction::class)->execute($data);

        Notification::make()
            ->title('Contact info saved successfully.')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [];
    }
}
