<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Support\Home;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

abstract class HomeSettings extends Page
{
    protected string $view = 'filament.pages.home-settings';

    public ?array $data = [];

    protected static string | \UnitEnum | null $navigationGroup = 'Home Page';

    protected array $boxes = [];

    public function getSubheading(): ?string
    {
        $help = [
            'HomeCategories' => 'Naam ya image badlen. Tarteeb ke liye category ko pakar kar upar neeche karen.',
            'HomeBanner' => 'Home page ke upar wali tasveer aur us ki heading.',
            'HomeOrder' => 'Home page par pehle kya aaye: pakar kar upar neeche karen.',
            'HomeCards' => 'Ads ka size, ad ki limit aur manzoori.',
            'HomeMenu' => 'Website ke sab se upar wale links.',
            'HomeFooter' => 'Har dabba footer ka ek column hai. Kholne ke liye us par click karen.',
            'HomeBrand' => 'Website ka naam aur main rang.',
            'HomeDesign' => 'Rang, likhai ka size aur home ki bari heading.',
        ][class_basename(static::class)] ?? '';

        return $help.' Aakhir mein Save dabayen.';
    }

    public function mount(): void
    {
        $d = Home::get();
        if (in_array('categories', $this->boxes)) $d['cat_list'] = Category::whereNull('parent_id')->orderBy('sort_order')->get()->map(fn ($c) => [
            'id' => $c->id, 'name' => $c->name, 'keep' => $c->icon, 'is_active' => (bool) $c->is_active,
            'icon' => $c->icon && ! str_starts_with($c->icon, 'http') ? $c->icon : null,
        ])->all();
        if (in_array('header', $this->boxes) && empty($d['bar'])) {
            $i = fn ($type, $label, $side, $icon = '', $look = 'plain') => compact('type', 'label', 'side', 'icon', 'look') + ['show' => true];
            $d['bar'] = [$i('logo', $d['site_name'], 'left'), $i('categories', 'Categories', 'left', '☰'), $i('near', 'Near me', 'right', '📍'), $i('myads', 'Meri ads', 'right'), $i('post', 'Ad lagayen', 'right', '', 'button'), $i('logout', 'Logout', 'right'), $i('login', 'Login', 'right'), $i('register', 'Register', 'right')];
            foreach ($d['menu'] as $m) $d['bar'][] = $i('link', $m['label'] ?? '', 'left') + ['url' => $m['url'] ?? '/'];
        }
        if (in_array('strip', $this->boxes)) {
            $d['strip_on'] ??= true;
            if (empty($d['strip'])) {
                $names = ['Mobiles', 'Vehicles', 'Property for Sale', 'Property for Rent', 'Electronics & Home Appliances', 'Bikes', 'Business, Industrial & Agriculture', 'Services', 'Jobs', 'Animals', 'Furniture & Home Decor', 'Fashion & Beauty', 'Books, Sports & Hobbies', 'Kids'];
                $all = Category::whereNull('parent_id')->whereIn('name', $names)->get()->keyBy('name');
                $d['strip'] = collect($names)->filter(fn ($n) => isset($all[$n]))->map(fn ($n) => ['cat' => $all[$n]->id, 'label' => null, 'image' => null, 'show' => true])->values()->all();
            }
        }
        $this->form->fill($d);
    }

    public function form(Schema $schema): Schema
    {
        $names = ['banner' => 'Banner / Heading', 'categories' => 'Categories', 'search' => 'Search', 'ads' => 'Ads'];
        $presets = [
            'radius' => [0 => 'Seedhe kone', 8 => 'Thore gol', 14 => 'Gol', 24 => 'Bohat gol'],
            'font' => [14 => 'Chota', 16 => 'Darmiyana', 18 => 'Bara'],
            'wide' => [1000 => 'Tang', 1200 => 'Darmiyana', 1400 => 'Chaura', 1600 => 'Bohat chaura'],
            'banner_h' => [150 => 'Chota', 250 => 'Darmiyana', 350 => 'Bara', 450 => 'Bohat bara'],
            'side_w' => [200 => 'Patla', 250 => 'Darmiyana', 300 => 'Chaura'],
            'icon' => [40 => 'Chota', 64 => 'Darmiyana', 80 => 'Bara', 100 => 'Bohat bara'],
            'ad_h' => [130 => 'Chhoti', 176 => 'Darmiyani', 220 => 'Bari', 300 => 'Bohat bari'],
            'ads' => [1 => '1 ad', 2 => '2 ads', 3 => '3 ads', 4 => '4 ads', 5 => '5 ads', 6 => '6 ads'],
            'mobile' => [1 => '1 ad', 2 => '2 ads'],
            'per_page' => [6 => '6 ads', 12 => '12 ads', 24 => '24 ads', 48 => '48 ads'],
            'ad_limit' => [0 => 'Koi limit nahi', 1 => '1 ad', 3 => '3 ads', 5 => '5 ads', 10 => '10 ads', 20 => '20 ads', 50 => '50 ads'],
            'limit_days' => [1 => '1 din', 7 => '7 din', 15 => '15 din', 30 => '30 din', 90 => '90 din'],
            'expire_days' => [0 => 'Kabhi nahi', 15 => '15 din', 30 => '30 din', 60 => '60 din', 90 => '90 din'],
            'near_km' => [2 => '2 km', 5 => '5 km', 10 => '10 km', 20 => '20 km'],
            'width' => [50 => 'Aadhi', 75 => 'Teen chauthai', 100 => 'Poori'],
            'space' => [0 => 'Nahi', 16 => 'Thori', 32 => 'Darmiyani', 64 => 'Zyada'],
        ];
        $num = fn (string $n, string $label, int $min, int $max, string $unit = '') => TextInput::make($n)->label($label)->numeric()->integer()->minValue($min)->maxValue($max)->suffix($unit ?: null)->helperText("$min se $max tak");
        $box = fn (string $title, array $fields) => \Filament\Schemas\Components\Section::make($title)->schema($fields)->columns(2)->collapsible();

        $pages = ['/' => 'Home page', '/about' => 'About Us', '/contact' => 'Contact Us', '/terms' => 'Terms of Use', '/privacy' => 'Privacy Policy', '/post-ad' => 'Ad lagayen', '/login' => 'Login', '/register' => 'Register', '/my-ads' => 'Meri ads', '/saved-ads' => 'Saved ads'];
        foreach (Category::where('is_active', true)->orderBy('sort_order')->get() as $c) $pages['/c/'.$c->slug] = 'Category: '.$c->name;
        $link = fn () => \Filament\Forms\Components\Select::make('url')->required()->searchable()
            ->options(fn ($state) => $state && ! isset($pages[$state]) ? $pages + [$state => $state] : $pages)
            ->createOptionForm([TextInput::make('url')->label('Apna link (https://...)')->required()->startsWith(['https://', 'http://', '/'])])
            ->createOptionUsing(fn (array $data) => $data['url']);

        $all = [
            'design' => $box('Design', [
                \Filament\Forms\Components\Select::make('fit')->label('Image box mein kaise aaye')->options(['contain' => 'Poori image nazar aaye', 'cover' => 'Box poora bhar jaye (kinare kat sakte hain)']),
                $num('radius', 'Card ke kone', 0, 30, 'px'),
                $num('font', 'Likhai ka size', 13, 20, 'px'),
                $num('wide', 'Page ki chaurai', 900, 1600, 'px'),
                ColorPicker::make('page_bg')->label('Page ka background'),
                ColorPicker::make('card_bg')->label('Card ka rang'),
                ColorPicker::make('price_color')->label('Qeemat ka rang'),
                ColorPicker::make('accent')->label('Button ka rang'),
                \Filament\Forms\Components\Textarea::make('hero_main')->label('Home ki bari heading (har line alag)')->rows(3),
                TextInput::make('hero')->label('Search ke upar ki heading')->maxLength(80),
            ]),
            'categories' => $box('Categories (image lagayen, naam badlen, upar neeche karen, nayi banayen, hatayen)', [
                Repeater::make('cat_list')->hiddenLabel()->columnSpanFull()->columns(3)
                    ->schema([
                        Hidden::make('id'), Hidden::make('keep'),
                        TextInput::make('name')->label('Naam')->required()->maxLength(60),
                        FileUpload::make('icon')->label('Image')->disk('public')->directory('categories')->image()->maxSize(1024),
                        Toggle::make('is_active')->label('Dikhayen')->default(true),
                    ])
                    ->itemLabel(fn (array $state): string => $state['name'] ?? 'Nayi category')
                    ->addActionLabel('+ Nayi category')->reorderable()->collapsible()->collapsed(),
            ]),
            'menu' => $box('Upar ka menu', [
                Toggle::make('menu_cats')->label('Upar "Categories" button dikhayen')->columnSpanFull(),
                Repeater::make('menu')->label('Menu ke links')->columnSpanFull()
                    ->table([TableColumn::make('Naam'), TableColumn::make('Kahan le jaye'), TableColumn::make('Dikhayen')])
                    ->schema([
                        TextInput::make('label')->required()->maxLength(30),
                        $link(),
                        Toggle::make('show')->default(true),
                    ])->addActionLabel('+ Naya link'),
            ]),
            'footer' => $box('Footer ke columns', [
                Repeater::make('footer_cols')->hiddenLabel()->columnSpanFull()->maxItems(3)
                    ->schema([
                        TextInput::make('title')->label('Column ki heading')->required()->maxLength(40),
                        Repeater::make('links')->label('Is column ke links')
                            ->table([TableColumn::make('Naam'), TableColumn::make('Kahan le jaye')])
                            ->schema([TextInput::make('label')->required()->maxLength(40), $link()])
                            ->addActionLabel('+ Naya link'),
                    ])
                    ->itemLabel(fn (array $state): string => ($state['title'] ?? 'Naya column').' ('.count($state['links'] ?? []).' links)')
                    ->addActionLabel('+ Naya column')->collapsible()->collapsed(),
                \Filament\Forms\Components\Select::make('footer_cats')->label('Categories wale column mein kitni categories')->options([0 => 'Column band', 4 => '4', 5 => '5', 6 => '6', 8 => '8', 10 => '10', 12 => '12']),
                TextInput::make('footer_text')->label('Sab se neeche ki line')->placeholder('© 2026 janaydey.com')->maxLength(150),
            ]),
            'header' => $box('Header ki har cheez', [
                ColorPicker::make('bar_bg')->label('Header (patti) ka rang'),
                $num('bar_h', 'Header ki unchai (height)', 30, 400, 'px'),
                $num('bar_w', 'Header ki chaurai (width / length)', 300, 3000, 'px'),
                Repeater::make('bar')->hiddenLabel()->columnSpanFull()->columns(3)->reorderable()->collapsible()->collapsed()->addActionLabel('+ Nayi cheez')
                    ->itemLabel(fn (array $state): string => ($state['label'] ?? '') ?: ($state['type'] ?? 'Nayi cheez'))
                    ->schema([
                        \Filament\Forms\Components\Select::make('type')->label('Kya hai')->required()->live()->options(['logo' => 'Website ka naam', 'categories' => 'Categories button', 'near' => 'Near me', 'link' => 'Apna link', 'login' => 'Login', 'register' => 'Register', 'post' => 'Ad lagayen (sirf login user)', 'myads' => 'Meri ads', 'saved' => 'Saved ads', 'logout' => 'Logout']),
                        TextInput::make('label')->label('Likha hua naam')->maxLength(40),
                        TextInput::make('icon')->label('Icon (khali = nahi)')->maxLength(4),
                        $link()->label('Kahan le jaye')->visible(fn ($get) => $get('type') === 'link'),
                        \Filament\Forms\Components\Select::make('side')->label('Kis taraf')->options(['left' => 'Baayen (left)', 'right' => 'Daayen (right)']),
                        \Filament\Forms\Components\Select::make('look')->label('Style')->options(['plain' => 'Sada', 'button' => 'Gol button', 'outline' => 'Border wala']),
                        $num('size', 'Likhai ka size', 8, 80, 'px'),
                        ColorPicker::make('color')->label('Likhai ka rang'),
                        ColorPicker::make('bg')->label('Button ka rang'),
                        ColorPicker::make('hover')->label('Mouse laane par rang'),
                        Toggle::make('show')->label('Dikhayen')->default(true),
                    ]),
            ]),
            'style' => $box('Kisi bhi page ka style', [
                Repeater::make('styles')->hiddenLabel()->columnSpanFull()->columns(3)->reorderable()->collapsible()->addActionLabel('+ Naya style')
                    ->schema([
                        \Filament\Forms\Components\Select::make('page')->label('Kaun sa page')->required()->options(['all' => 'Saare pages', 'home' => 'Home', 'category' => 'Category', 'ads.show' => 'Ad ka page', 'login' => 'Login', 'register' => 'Register', 'seller.create' => 'Ad lagayen', 'seller.edit' => 'Ad edit', 'seller.ads' => 'Meri ads', 'near' => 'Near me']),
                        \Filament\Forms\Components\Select::make('el')->label('Kya badalna hai')->required()->options(['page' => 'Poora background', 'header' => 'Header', 'footer' => 'Footer', 'headings' => 'Headings', 'text' => 'Aam likhai', 'links' => 'Links', 'buttons' => 'Buttons', 'cards' => 'Cards aur dabbe', 'inputs' => 'Form ke boxes']),
                        $num('size', 'Likhai ka size', 8, 80, 'px'),
                        ColorPicker::make('color')->label('Likhai ka rang'),
                        ColorPicker::make('bg')->label('Peeche ka rang'),
                        ColorPicker::make('hover')->label('Mouse laane par rang'),
                        Toggle::make('hide')->label('Chhupa dein'),
                    ]),
            ]),
            'strip' => $box('Category patti (tasveeron wali)', [
                Toggle::make('strip_on')->label('Home page par dikhayen')->default(true)->columnSpanFull(),
                $num('strip_size', 'Tasveer ka size', 30, 200, 'px')->placeholder('64'),
                ColorPicker::make('strip_bg')->label('Patti ka rang'),
                Repeater::make('strip')->hiddenLabel()->columnSpanFull()->columns(2)->reorderable()->collapsible()->collapsed()->addActionLabel('+ Nayi category')
                    ->itemLabel(fn (array $state): string => ($state['label'] ?? '') ?: (Category::find($state['cat'] ?? 0)?->name ?? 'Nayi category'))
                    ->schema([
                        \Filament\Forms\Components\Select::make('cat')->label('Kis category par jaye')->required()->searchable()
                            ->options(fn () => Category::with('parent')->orderBy('name')->get()->mapWithKeys(fn ($c) => [$c->id => ($c->parent ? $c->parent->name.' › ' : '').$c->name])->all()),
                        TextInput::make('label')->label('Naam (khali = category ka naam)')->maxLength(40),
                        FileUpload::make('image')->label('Tasveer (khali = category wali)')->disk('public')->directory('categories')->image()->maxSize(2048),
                        Toggle::make('show')->label('Dikhayen')->default(true),
                    ]),
            ]),
            'brand' => $box('Website ka naam aur rang', [
                TextInput::make('site_name')->label('Website ka naam')->maxLength(40),
                ColorPicker::make('brand')->label('Main rang'),
            ]),
            'order' => $box('Page ki tarteeb (pakar kar upar neeche karen)', [
                Repeater::make('sections')->hiddenLabel()->columnSpanFull()->columns(3)
                    ->schema([
                        Hidden::make('key'),
                        Toggle::make('show')->label('Dikhayen')->columnSpanFull(),
                        $num('width', 'Chaurai (computer)', 40, 100, '%')->placeholder('100'),
                        $num('space', 'Neeche khali jagah', 0, 100, 'px')->placeholder('0'),
                    ])
                    ->itemLabel(fn (array $state): string => $names[$state['key'] ?? ''] ?? 'Section')
                    ->addable(false)->deletable(false)->reorderable()->collapsible()->collapsed(),
            ]),
            'banner' => $box('Banner aur heading', [
                TextInput::make('title')->label('Heading (alag lines ke liye | lagayen)')->maxLength(150),
                $num('banner_h', 'Banner ki unchai', 80, 600, 'px')->required(),
                FileUpload::make('banner')->label('Banner image')->disk('public')->directory('home')->image()->maxSize(2048)->columnSpanFull(),
            ]),
            'catsize' => $box('Categories', [
                $num('side_w', 'Home side bar ki chaurai', 180, 360, 'px')->placeholder('250'),
                $num('icon', 'Image ka size', 32, 120, 'px')->required(),
            ]),
            'approve' => $box('Nayi ads ki manzoori', [
                $num('ad_limit', 'Ek user kitni ads laga sake (0 = koi limit nahi)', 0, 1000)->placeholder('5'),
                $num('limit_days', 'Kitne din mein', 1, 365)->placeholder('30'),
                $num('expire_days', 'Ad kitne din baad expire ho (0 = kabhi nahi)', 0, 3650)->placeholder('0'),
                $num('near_km', 'Near me: shuru ka faasla', 1, 100, 'km')->placeholder('5'),
                $num('report_limit', '3+ din purane accounts ki kitni reports par ad chhupe (0 = kabhi nahi)', 0, 100)->placeholder('5'),
                Toggle::make('auto_approve')->label('Nayi ad khud live ho jaye (admin ki manzoori ke baghair)')->columnSpanFull(),
            ]),
            'cards' => $box('Ad cards', [
                $num('ads', 'Ek line mein (computer)', 1, 6)->required(),
                $num('mobile', 'Ek line mein (mobile)', 1, 2)->required(),
                $num('ad_h', 'Photo ki unchai', 100, 400, 'px')->required(),
                $num('per_page', 'Ek page par kitni ads', 1, 60)->required(),
            ]),
        ];

        return $schema->statePath('data')->components(array_values(array_intersect_key($all, array_flip($this->boxes))));
    }

    private function saveCategories(array $rows): int
    {
        if (! $rows) return 0;
        $ids = [];
        foreach (array_values($rows) as $i => $row) {
            $cat = ! empty($row['id']) ? Category::find($row['id']) : null;
            $cat ??= new Category(['parent_id' => null]);
            $icon = $row['icon'] ?? null;
            $icon = (is_array($icon) ? (reset($icon) ?: null) : $icon) ?: (str_starts_with((string) ($row['keep'] ?? ''), 'http') ? $row['keep'] : null);
            if ($cat->exists && $cat->icon && ! str_starts_with($cat->icon, 'http') && $cat->icon !== $icon) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($cat->icon);
            }
            if (! $cat->exists) {
                $base = \Illuminate\Support\Str::slug($row['name']) ?: 'category';
                $slug = $base;
                for ($n = 2; Category::where('slug', $slug)->exists(); $n++) $slug = $base.'-'.$n;
                $cat->slug = $slug;
            }
            $cat->fill(['name' => $row['name'], 'icon' => $icon, 'is_active' => (bool) ($row['is_active'] ?? true), 'sort_order' => $i + 1])->save();
            $ids[] = $cat->id;
        }
        $skipped = 0;
        Category::whereNull('parent_id')->whereNotIn('id', $ids)->get()->each(function ($c) use (&$skipped) {
            if ($c->ads()->withTrashed()->exists() || $c->children()->exists()) { $skipped++; return; }
            $c->delete();
        });
        return $skipped;
    }

    public function save(): void
    {
        $data = $this->form->getState();
$skipped = $this->saveCategories($data['cat_list'] ?? []);
        unset($data['cat_list']);
        if (isset($data['sections'])) $data['sections'] = array_values($data['sections']);
        $data = array_merge(Home::get(), $data);
        file_put_contents(storage_path('app/home.json'), json_encode($data));
        Notification::make()->title('Save ho gaya')->success()->send();
        if ($skipped) {
            Notification::make()->title("$skipped category hati nahi: un mein ads ya sub categories hain")->warning()->send();
        }
        $this->mount();
        $this->dispatch('home-saved');
    }
}