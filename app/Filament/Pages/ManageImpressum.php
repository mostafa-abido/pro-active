<?php

namespace App\Filament\Pages;

use App\Actions\Setting\UpdateSettingsAction;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageImpressum extends Page implements Forms\Contracts\HasForms
{
    use Forms\Concerns\InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Impressum (Legal)';

    protected static ?int $navigationSort = 13;

    protected static string $view = 'filament.pages.manage-impressum';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = app(SettingRepositoryInterface::class)->getGroup('pages');
        $this->form->fill(['impressum_content' => $settings['impressum_content'] ?? '']);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Impressum (Legal Notice) Content')->schema([
                    Forms\Components\RichEditor::make('impressum_content')
                        ->label('Content')
                        ->columnSpanFull()
                        ->toolbarButtons([
                            'bold', 'italic', 'underline',
                            'h2', 'h3',
                            'bulletList', 'orderedList',
                            'link',
                        ]),
                ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        app(UpdateSettingsAction::class)->execute($data, 'pages');

        Notification::make()->title('Impressum content saved.')->success()->send();
    }
}
