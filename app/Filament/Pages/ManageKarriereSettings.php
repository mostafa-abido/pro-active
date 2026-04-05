<?php

namespace App\Filament\Pages;

use App\Actions\Setting\UpdateSettingsAction;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageKarriereSettings extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Karriere Page';

    protected static ?int $navigationSort = 11;

    protected static string $view = 'filament.pages.manage-karriere-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(SettingRepositoryInterface::class)->getGroup('karriere');
        $this->form->fill($settings);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('"Wir suchen dich!" Requirements')->schema([
                    Forms\Components\Repeater::make('karriere_requirements')
                        ->label('Requirement bullet points')
                        ->simple(
                            Forms\Components\TextInput::make('item')->required()
                        )
                        ->addActionLabel('Add Requirement')
                        ->columnSpanFull(),
                ]),

                Forms\Components\Section::make('Benefits Section')->schema([
                    Forms\Components\TextInput::make('karriere_benefits_title')
                        ->label('Section Title')
                        ->default('Deine Benefits')
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('karriere_benefits')
                        ->label('Benefit Cards')
                        ->schema([
                            Forms\Components\TextInput::make('title')
                                ->label('Benefit Title')
                                ->required()
                                ->placeholder('Faire Bezahlung'),

                            Forms\Components\TextInput::make('icon')
                                ->label('Icon (emoji or heroicon name)')
                                ->placeholder('💰'),
                        ])
                        ->columns(2)
                        ->addActionLabel('Add Benefit')
                        ->columnSpanFull(),
                ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $raw  = $this->form->getState();
        $data = [];

        foreach ($raw as $key => $value) {
            $data[$key] = is_array($value) ? json_encode($value) : $value;
        }

        app(UpdateSettingsAction::class)->execute($data, 'karriere');

        Notification::make()->title('Karriere settings saved.')->success()->send();
    }
}
