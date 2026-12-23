<?php
$out = [];
function rd($f) { global $out; return $out[$f] ?? file_get_contents($f); }
function sub($f, $old, $new) {
    global $out;
    $s = rd($f);
    if (substr_count($s, $old) !== 1) exit("RUK GAYA: $f ($old). Koi file nahi badli.\n");
    $out[$f] = str_replace($old, $new, $s);
}
if (str_contains(rd('app/Support/Home.php'), 'Buy Anything|')) exit("Pehle se laga hua hai.\n");
$i = 'resources/views/classifieds/index.blade.php';
sub($i, '@if($home[\'title\'])<div class="absolute inset-0 flex items-end p-5 sm:p-8" style="background:linear-gradient(transparent 30%,rgba(0,0,0,.6))"><h1 class="max-w-xl text-2xl font-extrabold text-white sm:text-4xl">{{ $home[\'title\'] }}</h1></div>@endif', <<<'X'
@if($home['title'])<div class="absolute inset-0 flex items-center justify-center p-5 text-center" style="background:linear-gradient(135deg,rgba(4,120,87,.88),rgba(15,23,42,.8))"><h1 class="font-extrabold leading-tight text-white" style="font-size:clamp(1.9rem,5.5vw,3.8rem);text-shadow:0 3px 14px rgba(0,0,0,.4)">@foreach(explode('|', $home['title']) as $n => $t)<span class="block {{ $n === 1 ? 'text-amber-300' : '' }}">{{ trim($t) }}</span>@endforeach</h1></div>@endif
X);
sub($i, 'class="relative mb-6 overflow-hidden rounded-2xl bg-emerald-700"', 'class="relative mb-6 overflow-hidden rounded-2xl bg-emerald-700" style="min-height:260px"');
sub('app/Support/Home.php', "'title' => '',", "'title' => 'Buy Anything|Sell Anything|Shop Worldwide',");
sub('app/Filament/Pages/HomeSettings.php', "TextInput::make('title')->label('Heading')->maxLength(150),", "TextInput::make('title')->label('Heading (alag lines ke liye | lagayen)')->maxLength(150),");
$j = 'storage/app/home.json';
if (is_file($j) && is_array($d = json_decode(file_get_contents($j), true)) && trim((string) ($d['title'] ?? '')) === '') {
    $d['title'] = 'Buy Anything|Sell Anything|Shop Worldwide';
    file_put_contents($j, json_encode($d));
}
sub('app/Models/CategoryField.php', 'public function category(): BelongsTo', <<<'X'
protected static function booted(): void
    {
        static::saving(fn (CategoryField $f) => $f->slug = $f->slug ?: (\Illuminate\Support\Str::slug($f->name) ?: 'field'));
    }

    public function category(): BelongsTo
X);
$c = 'app/Http/Controllers/SellerAdController.php';
sub($c, "\$names = CategoryField::where('category_id', \$categoryId)->pluck('name')->all();", "\$names = CategoryField::whereIn('category_id', array_filter([\$categoryId, Category::whereKey(\$categoryId)->value('parent_id')]))->pluck('name')->all();");
$p = 'resources/views/partials/category-fields.blade.php';
sub($p, '<div data-field-category="{{ $f->category_id }}" hidden>', "@php \$apply = \\App\\Models\\Category::where('id', \$f->category_id)->orWhere('parent_id', \$f->category_id)->pluck('id')->implode(','); @endphp\n<div data-cats=\"{{ \$apply }}\" hidden>");
sub($p, '[data-field-category]', '[data-cats]');
sub($p, 'box.dataset.fieldCategory === category.value', "box.dataset.cats.split(',').includes(category.value)");
sub('app/Http/Controllers/ClassifiedsController.php', "return view('classifieds.show', compact('ad', 'related'));", "\$sellerAds = Ad::where('user_id', \$ad->user_id)->where('status', 'active')->count();\n        return view('classifieds.show', compact('ad', 'related', 'sellerAds'));");
foreach ($out as $f => $s) {
    if (!
cat << 'EOF' > p2.php
<?php
$out = [];
function rd($f) { global $out; return $out[$f] ?? file_get_contents($f); }
function sub($f, $old, $new) {
    global $out;
    $s = rd($f);
    if (substr_count($s, $old) !== 1) exit("RUK GAYA: $f ($old). Koi file nahi badli.\n");
    $out[$f] = str_replace($old, $new, $s);
}
if (is_file('app/Filament/Resources/Categories/RelationManagers/FieldsRelationManager.php')) exit("Pehle se laga hua hai.\n");
$out['app/Filament/Resources/Categories/RelationManagers/FieldsRelationManager.php'] = <<<'X'
<?php

namespace App\Filament\Resources\Categories\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FieldsRelationManager extends RelationManager
{
    protected static string $relationship = 'fields';

    protected static ?string $title = 'Details ke boxes (user ad lagate waqt bharta hai)';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Box ka naam (jaise Bedrooms)')->required()->maxLength(60),
            Select::make('type')->label('Kism')->options(['text' => 'Likhne wala box', 'number' => 'Number', 'select' => 'List se chunna'])->default('text')->required()->live(),
            TagsInput::make('options')->label('List ke options (Enter dabayen)')->visible(fn ($get) => $get('type') === 'select'),
            Toggle::make('is_required')->label('Zaroori hai'),
            TextInput::make('sort_order')->label('Tarteeb')->numeric()->default(0),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('name')->label('Naam')->searchable(),
                TextColumn::make('type')->label('Kism'),
                IconColumn::make('is_required')->label('Zaroori')->boolean(),
                TextColumn::make('sort_order')->label('Tarteeb')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
X;
sub('app/Filament/Resources/Categories/CategoryResource.php', '            //', '            \App\Filament\Resources\Categories\RelationManagers\FieldsRelationManager::class,');
foreach ($out as $f => $s) {
    if (! is_dir(dirname($f))) mkdir(dirname($f), 0755, true);
    file_put_contents($f, $s);
}
echo "HO GAYA: " . count($out) . " files\n";
