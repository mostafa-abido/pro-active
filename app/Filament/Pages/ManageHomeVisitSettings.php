<?php

namespace App\Filament\Pages;

use App\Actions\Setting\UpdateSettingsAction;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageHomeVisitSettings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Home Visit Section';

    protected static ?int $navigationSort = 9;

    protected static string $view = 'filament.pages.manage-home-visit-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(SettingRepositoryInterface::class)->getGroup('home_visit');

        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('"Wir sind für Sie da" Section')->schema([
                    Forms\Components\TextInput::make('home_visit_title')
                        ->label('Title')
                        ->placeholder('Wir sind für Sie da – zu Hause oder in unserer Praxis')
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('home_visit_description')
                        ->label('Description')
                        ->rows(4)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('home_visit_button_text')
                        ->label('Button Text')
                        ->placeholder('Jetzt anfragen'),

                    Forms\Components\TextInput::make('home_visit_button_url')
                        ->label('Button URL')
                        ->url()
                        ->placeholder('/contact'),

                    Forms\Components\FileUpload::make('home_visit_image')
                        ->label('Section Image')
                        ->image()
                        ->directory('home-visit')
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

        app(UpdateSettingsAction::class)->execute($data, 'home_visit');

        Notification::make()
            ->title('Home Visit section saved successfully.')
            ->success()
            ->send();
    }
}
