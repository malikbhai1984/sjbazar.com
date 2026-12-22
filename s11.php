<?php
$out = [];
function rd($f) { global $out; return $out[$f] ?? file_get_contents($f); }
function sub($f, $old, $new) {
    global $out;
    $s = rd($f);
    if (substr_count($s, $old) !== 1) exit("RUK GAYA: $f ($old). Koi file nahi badli.\n");
    $out[$f] = str_replace($old, $new, $s);
}
$p = 'app/Filament/Pages/HomeSettings.php';
if (str_contains(rd($p), 'footer_cols')) exit("Pehle se laga hua hai.\n");
sub('app/Support/Home.php', 'public static function get(): array', <<<'X'
public static function url(?string $u): string
    {
        return preg_match('~^(/|https?://)~i', (string) $u) ? $u : '#';
    }

    public static function get(): array
X);
sub('app/Support/Home.php', "'title' => '',", "'menu_cats' => true, 'menu' => [], 'footer_cats' => 6, 'footer_text' => '', 'footer_cols' => [['title' => 'sjbazar', 'links' => [['label' => 'About Us', 'url' => '/about'], ['label' => 'Contact Us', 'url' => '/contact'], ['label' => 'Terms of Use', 'url' => '/terms'], ['label' => 'Privacy Policy', 'url' => '/privacy']]]], 'title' => '',");
sub($p, "\$box('6. Website ka naam aur rang'", <<<'X'
$box('7. Upar ka menu (header)', [
                Toggle::make('menu_cats')->label('"Categories" dropdown dikhayen (saari categories aur sub categories)')->columnSpanFull(),
                Repeater::make('menu')->label('Extra menu links (logo ke saath dikhte hain, upar neeche karen)')->columnSpanFull()->columns(3)
                    ->schema([
                        TextInput::make('label')->label('Naam')->required()->maxLength(30),
                        TextInput::make('url')->label('Link (/about ya https://...)')->required(),
                        Toggle::make('show')->label('Dikhayen')->default(true),
                    ])
                    ->itemLabel(fn (array $state): string => $state['label'] ?? 'Naya link')->addActionLabel('Naya link')->reorderable()->collapsible(),
            ]),
            $box('8. Neeche ka footer', [
                TextInput::make('footer_cats')->label('Footer mein kitni categories (0 = nahi)')->numeric()->integer()->minValue(0)->maxValue(12),
                TextInput::make('footer_text')->label('Neeche ki line (khali = © saal naam)')->maxLength(150),
                Repeater::make('footer_cols')->label('Footer ke columns (upar neeche karen)')->columnSpanFull()
                    ->schema([
                        TextInput::make('title')->label('Column ka heading')->required()->maxLength(40),
                        Repeater::make('links')->label('Links')->columns(2)->schema([
                            TextInput::make('label')->label('Naam')->required()->maxLength(40),
                            TextInput::make('url')->label('Link')->required(),
                        ])->addActionLabel('Naya link')->reorderable(),
                    ])
                    ->itemLabel(fn (array $state): string => $state['title'] ?? 'Naya column')->addActionLabel('Naya column')->reorderable()->collapsible(),
            ]),
            $box('6. Website ka naam aur rang'
X);
sub($p, '        $this->mount();', "        \$this->mount();\n        \$this->dispatch('home-saved');");
$out['resources/views/filament/pages/home-settings.blade.php'] = <<<'X'
<x-filament-panels::page>
    <form wire:submit="save">
        {{ $this->form }}
        <div style="margin-top:1.5rem">
            <x-filament::button type="submit">Save</x-filament::button>
        </div>
    </form>
    <div x-data="{ w: '100%', k: 0 }" x-on:home-saved.window="k++" style="margin-top:2rem">
        <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:8px">
            <b>Live preview (Save karte hi badal jata hai):</b>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="w='375px'">Phone</x-filament::button>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="w='768px'">Tablet</x-filament::button>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="w='100%'">Computer</x-filament::button>
            <x-filament::button type="button" size="sm" color="gray" x-on:click="k++">Refresh</x-filament::button>
        </div>
        <div style="overflow:auto;border:1px solid #cbd5e1;border-radius:8px;background:#fff">
            <iframe :key="k" src="{{ url('/') }}" :style="{ width: w, height: '720px', border: 0, display: 'block', margin: '0 auto' }"></iframe>
        </div>
    </div>
</x-filament-panels::page>
X;
