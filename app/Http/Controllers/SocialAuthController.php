<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
class SocialAuthController extends Controller {
public function redirect(string $provider) { return Socialite::driver($provider)->redirect(); }
public function callback(string $provider) {
$s = Socialite::driver($provider)->stateless()->user();
$u = User::where("provider", $provider)->where("provider_id", $s->getId())->when($s->getEmail(), fn($q) => $q->orWhere("email", $s->getEmail()))->first();
if (!$u) { $u = User::create(["name" => $s->getName() ?: ($s->getNickname() ?: "User"), "email" => $s->getEmail(), "provider" => $provider, "provider_id" => $s->getId(), "avatar" => $s->getAvatar(), "password" => bcrypt(Str::random(24))]); } else { $u->update(["provider" => $u->provider ?? $provider, "provider_id" => $u->provider_id ?? $s->getId(), "avatar" => $s->getAvatar() ?: $u->avatar]); }
Auth::login($u, true); return redirect("/post-ad"); } }
