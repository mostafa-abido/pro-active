<?php

namespace App\Filament\Pages;

use App\Actions\Setting\UpdateSettingsAction;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageHeroSettings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Hero Section';

    protected static ?int $navigationSort = 8;

    protected static string $view = 'filament.pages.manage-hero-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(SettingRepositoryInterface::class)->getGroup('hero');

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Hero Banner')->schema([
                    Forms\Components\TextInput::make('hero_title')
                        ->label('Title')
                        ->placeholder('Physiotherapie mit Herz und Kompetenz')
                        ->required()
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('hero_subtitle')
                        ->label('Subtitle / Description')
                        ->rows(3)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('hero_button_text')
                        ->label('Button Text')
                        ->placeholder('Termin vereinbaren'),

                    Forms\Components\TextInput::make('hero_button_url')
                        ->label('Button URL')
                        ->url()
                        ->placeholder('/contact'),

                    Forms\Components\FileUpload::make('hero_background_image')
                        ->label('Background Image')
                        ->image()
                        ->directory('hero')
                        ->disk('public')
                        ->imagePreviewHeight('160')
                        ->columnSpanFull(),
                ])->columns(2),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        app(UpdateSettingsAction::class)->execute($data, 'hero');

        Notification::make()
            ->title('Hero settings saved successfully.')
            ->success()
            ->send();
    }
}
