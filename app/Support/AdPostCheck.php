<?php

namespace App\Support;

use Illuminate\Support\Facades\{Auth, DB};

class AdPostCheck
{
    // Asal code se test ad bana kar wapas mita deta hai. Khali string = OK.
    public static function run(): string
    {
        $oldRequest = request();
        $oldRedirect = app('redirect');
        $admin = Auth::user();
        $temp = new \Illuminate\Session\Store('adcheck', new \Illuminate\Session\ArraySessionHandler(5));
        DB::beginTransaction();
        try {
            $u = \App\Models\User::forceCreate(['name' => 'Test', 'email' => 'adtest'.uniqid().'@example.com', 'password' => uniqid(), 'created_at' => now()->subDays(9)]);
            $r = \Illuminate\Http\Request::create('/post-ad', 'POST', ['title' => 'Test ad', 'category_id' => \App\Models\Category::whereNotNull('parent_id')->value('id'), 'city_id' => \App\Models\City::value('id'), 'price' => 100, 'condition' => 'used', 'description' => 'Yeh sirf test ad hai, khud mit jayegi.', 'contact_phone' => '03001234567', 'area_name' => 'Test Area']);
            $r->setLaravelSession($temp);
            app()->instance('request', $r);
            // Sada redirector: warna admin page test ke redirect par chala jata hai
            $plain = new \Illuminate\Routing\Redirector(app('url'));
            $plain->setSession($temp);
            app()->instance('redirect', $plain);
            Auth::setUser($u);
            view()->share('errors', new \Illuminate\Support\ViewErrorBag);
            $c = app(\App\Http\Controllers\SellerAdController::class);
            app()->call([$c, 'create'])->render();
            app()->call([$c, 'store'], ['request' => $r]);

            return \App\Models\Ad::where('user_id', $u->id)->exists() ? '' : 'Ad save nahi hui: '.implode(' ', $temp->get('errors')?->all() ?? []);
        } catch (\Throwable $e) {
            return $e->getMessage();
        } finally {
            DB::rollBack();
            app()->instance('request', $oldRequest);
            app()->instance('redirect', $oldRedirect);
            if ($admin) {
                Auth::setUser($admin);
            }
        }
    }
}
