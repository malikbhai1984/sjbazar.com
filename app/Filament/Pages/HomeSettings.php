<?php

namespace App\Filament\Pages;

use App\Support\Home;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class HomeSettings extends Page
{
    protected string $view = 'filament.pages.home-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Home::get());
    }

    public function form(Schema $schema): Schema
    {
        $names = ['banner' => 'Banner / Heading', 'categories' => 'Categories', 'search' => 'Search', 'ads' => 'Ads'];
        $number = fn (string $name, string $label, int $max) => TextInput::make($name)->label($label)->numeric()->integer()->minValue(1)->maxValue($max)->required();

        return $schema->statePath('data')->components([
            Repeater::make('sections')
                ->label('Sections (pakar kar upar neeche karen)')
                ->schema([Hidden::make('key'), Toggle::make('show')->label('Dikhayen')])
                ->itemLabel(fn (array $state): string => $names[$state['key'] ?? ''] ?? 'Section')
                ->addable(false)->deletable(false)->reorderable(),
            TextInput::make('title')->label('Heading')->maxLength(150),
            FileUpload::make('banner')->label('Banner image')->disk('public')->directory('home')->image()->maxSize(2048),
            $number('cats', 'Categories ek line mein (computer)', 10),
            $number('ads', 'Ad cards ek line mein (computer)', 6),
            $number('mobile', 'Ad cards ek line mein (mobile)', 2),
            $number('per_page', 'Ek page par kitni ads', 60),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $data['sections'] = array_values($data['sections']);
        file_put_contents(storage_path('app/home.json'), json_encode($data));
        Notification::make()->title('Save ho gaya')->success()->send();
    }
}