<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    public function getSubheading(): ?string
    {
        $n = fn ($from) => \App\Models\User::where('created_at', '>=', $from->utc())->count();
        return 'Aaj: '.$n(now('Asia/Karachi')->startOfDay()).' naye users | Is mahine: '.$n(now('Asia/Karachi')->startOfMonth()).' users';
    }

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
