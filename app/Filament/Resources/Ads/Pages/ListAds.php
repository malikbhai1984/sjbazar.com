<?php

namespace App\Filament\Resources\Ads\Pages;

use App\Filament\Resources\Ads\AdResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAds extends ListRecords
{
    protected static string $resource = AdResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('adcheck')->label('Ad post check')->color('success')->action(function () {
                $error = \App\Support\AdPostCheck::run();
                $n = \Filament\Notifications\Notification::make()->persistent();
                $error === '' ? $n->title('OK: ad post theek chal rahi hai')->success()->send() : $n->title('KHARAB: ad post nahi ho rahi')->body(\Illuminate\Support\Str::limit($error, 200))->danger()->send();
            }),
            CreateAction::make(),
        ];
    }
}
