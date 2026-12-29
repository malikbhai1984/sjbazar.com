<?php

namespace App\Filament\Resources\Ads\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AdsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Ad ID')->searchable()->sortable(),
                TextColumn::make('user_id')->label('User ID')->searchable(),
                TextColumn::make('reports')->badge()->color('danger')->state(function ($record) { $n = \App\Models\Report::where('ad_id', $record->id)->count(); return $n ? ($n >= 10 ? $n.' URGENT' : (string) $n) : null; }),
TextColumn::make('tareekh')->label('Date')->state(fn ($record) => $record->created_at)->dateTime('d M Y, h:i A', 'Asia/Karachi'),
                TextColumn::make('title')->searchable()->sortable()->limit(40),
                TextColumn::make('category.name')->searchable()->sortable(),
                TextColumn::make('city.name')->searchable()->sortable(),
                TextColumn::make('area.name')->toggleable(),
                TextColumn::make('price')->money('PKR', locale: 'en_PK')->sortable(),
                TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) { 'active' => 'success', 'pending' => 'warning', 'sold' => 'info', 'rejected' => 'danger', default => 'gray' })->sortable(),
                IconColumn::make('is_featured')->boolean()->sortable(),
                TextColumn::make('user.name')->label('Seller'),
                TextColumn::make('contact_phone'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                \Filament\Tables\Filters\Filter::make('reported')->label('Sirf report hui ads')->query(fn ($query) => $query->whereIn('id', \App\Models\Report::select('ad_id'))),
                \Filament\Tables\Filters\TrashedFilter::make()->label('Delete hui ads'),
SelectFilter::make('mahina')->label('Mahina')->options(fn () => collect(range(0, 23))->map(fn ($i) => now()->startOfMonth()->subMonths($i))->mapWithKeys(fn ($d) => [$d->format('Y-m') => $d->format('F Y')])->all())->default(now()->format('Y-m'))->query(fn ($query, array $data) => ($data['value'] ?? null) ? $query->whereYear('created_at', substr($data['value'], 0, 4))->whereMonth('created_at', substr($data['value'], 5, 2)) : $query),
                SelectFilter::make('status')->options(['pending' => 'Pending', 'active' => 'Active', 'sold' => 'Sold', 'expired' => 'Expired', 'rejected' => 'Rejected']),
                SelectFilter::make('city_id')->relationship('city', 'name')->label('City'),
                TernaryFilter::make('is_featured')->label('Featured'),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('feature')->label(fn ($record) => $record->is_featured ? 'Featured hatayen' : 'Featured karen')->color('warning')
                    ->action(fn ($record) => $record->update(['is_featured' => ! $record->is_featured])),
                \Filament\Actions\Action::make('why')->label('Reports')->color('danger')
                    ->visible(fn ($record) => \App\Models\Report::where('ad_id', $record->id)->exists())
                    ->modalContent(fn ($record) => new \Illuminate\Support\HtmlString(\App\Models\Report::where('ad_id', $record->id)->latest()->get()->map(function ($r) {
                        $u = \App\Models\User::find($r->user_id);
                        $age = $u ? (int) $u->created_at->diffInDays(now()) : null;
                        $same = $r->ip ? \App\Models\Report::where('ad_id', $r->ad_id)->where('ip', $r->ip)->count() : 0;
                        return '<p>'.($same > 1 ? '<b style="color:#dc2626">Ek hi IP se '.$same.' reports</b> — ' : '').'User #'.$r->user_id.' ('.($u ? e($u->email).', account '.$age.' din purana'.($age < 3 ? ' <b style="color:#dc2626">NAYA</b>' : '') : 'account delete ho chuka').'): <b>'.e($r->reason).'</b> '.e($r->note).'</p>';
                    })->implode('')))
                    ->modalSubmitActionLabel('Ad theek hai, reports saaf karen')
                    ->action(function ($record) { \App\Models\Report::where('ad_id', $record->id)->delete(); if ($record->status === 'pending' && ! \App\Models\User::find($record->user_id)?->blocked_at) $record->update(['status' => 'active']); }),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record): bool => $record->status !== 'active')
                    ->action(fn ($record) => $record->update(['status' => 'active'])),
                EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
                \Filament\Actions\RestoreAction::make(),
                \Filament\Actions\ForceDeleteAction::make()->label('Hamesha ke liye delete'),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make(), \Filament\Actions\RestoreBulkAction::make()])]);
    }
}
