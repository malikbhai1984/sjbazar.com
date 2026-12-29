<?php

namespace App\Filament\Resources\Ads\Pages;

use App\Filament\Resources\Ads\AdResource;
use App\Support\{AdPostCheck, AdPostFix};
use Filament\Actions\{Action, CreateAction};
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListAds extends ListRecords
{
    protected static string $resource = AdResource::class;

    public function getSubheading(): ?string
    {
        $n = fn ($from) => \App\Models\Ad::where('created_at', '>=', $from->utc())->count();
        return 'Aaj: '.$n(now('Asia/Karachi')->startOfDay()).' ads | Is mahine: '.$n(now('Asia/Karachi')->startOfMonth()).' ads';
    }

    private function say(string $title, string $type, string $body = ''): void
    {
        Notification::make()->title($title)->body($body)->status($type)->persistent()->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('adcheck')->label('Ad post check')->color('success')->action(function () {
                $error = AdPostCheck::run();
                if ($error !== '') return $this->say('KHARAB: ad post nahi ho rahi', 'danger', mb_substr($error, 0, 200));
                AdPostFix::save();
                $this->say('OK: ad post theek chal rahi hai', 'success');
            }),
            Action::make('adfix')->label('Ad post theek karo')->color('danger')->requiresConfirmation()->action(function () {
                if (AdPostCheck::run() === '') return $this->say('Ad post pehle se theek hai, kuch nahi badla', 'success');
                if (! AdPostFix::restore()) return $this->say('Sahi copy mojood nahi', 'danger');
                $this->say('Purani sahi files wapas lag gayin. Ab "Ad post check" dabayein.', 'warning');
            }),
            Action::make('recovery')->label('Delete hui ads')->color('gray')->url(AdResource::getUrl().'?filters[trashed][value]=0&filters[mahina][value]='),
            CreateAction::make(),
        ];
    }
}
