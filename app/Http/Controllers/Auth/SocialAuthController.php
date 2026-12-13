<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        $cfg = config("services.{$provider}");
        if (! $cfg || ! $cfg['client_id']) {
            return redirect()->route('login')->withErrors(['email' => "Не заданы ключи для {$provider} в файле .env"]);
        }

        $url = match ($provider) {
            'yandex' => 'https://yandex.ru?' . http_build_query([
                'response_type' => 'code',
                'client_id' => $cfg['client_id'],
                'redirect_uri' => $cfg['redirect'],
            ]),
            'vk' => 'https://vk.com?' . http_build_query([
                'client_id' => $cfg['client_id'],
                'redirect_uri' => $cfg['redirect'],
                'display' => 'page',
                'scope' => 'email',
                'response_type' => 'code',
                'v' => '5.131',
            ]),
            'mailru' => 'https://mail.ru?' . http_build_query([
                'client_id' => $cfg['client_id'],
                'response_type' => 'code',
                'scope' => 'userinfo',
                'redirect_uri' => $cfg['redirect'],
                'state' => csrf_token(),
            ]),
            default => abort(404),
        };

        return redirect()->away($url);
    }

    public function callback(Request $request, string $provider)
    {
        $code = $request->query('code');
        $cfg = config("services.{$provider}");

        if (! $code || ! $cfg) {
            return redirect()->route('login')->withErrors(['email' => 'Авторизация отменена или произошла ошибка.']);
        }

        if ($provider === 'yandex') {
            $tokenRes = Http::asForm()->post('https://yandex.ru', [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'client_id' => $cfg['client_id'],
                'client_secret' => $cfg['client_secret'],
            ])->json();

            $info = Http::withToken($tokenRes['access_token'] ?? '')->get('https://yandex.ru')->json();
            $email = $info['default_email'] ?? null;
            $name = $info['real_name'] ?? $info['display_name'] ?? 'Пациент Яндекс';
        } elseif ($provider === 'vk') {
            $tokenRes = Http::get('https://vk.com', [
                'client_id' => $cfg['client_id'],
                'client_secret' => $cfg['client_secret'],
                'redirect_uri' => $cfg['redirect'],
                'code' => $code,
            ])->json();

            $userInfo = Http::get('https://vk.com', [
                'user_ids' => $tokenRes['user_id'] ?? '',
                'access_token' => $tokenRes['access_token'] ?? '',
                'v' => '5.131',
            ])->json()['response'][0] ?? [];

            $email = $tokenRes['email'] ?? (($tokenRes['user_id'] ?? Str::random(6)) . '@vk.local');
            $name = trim(($userInfo['first_name'] ?? '') . ' ' . ($userInfo['last_name'] ?? '')) ?: 'Пациент VK';
        } elseif ($provider === 'mailru') {
            $tokenRes = Http::asForm()->post('https://mail.ru', [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'client_id' => $cfg['client_id'],
                'client_secret' => $cfg['client_secret'],
                'redirect_uri' => $cfg['redirect'],
            ])->json();

            $info = Http::get('https://mail.ru', [
                'access_token' => $tokenRes['access_token'] ?? '',
            ])->json();

            $email = $info['email'] ?? null;
            $name = $info['name'] ?? 'Пациент Mail.ru';
        } else {
            abort(404);
        }

        if (! $email) {
            return redirect()->route('login')->withErrors(['email' => 'Не удалось получить email от провайдера.']);
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make(Str::random(24)),
                'role' => 'patient',
            ]
        );

        Auth::login($user, true);

        return redirect()->intended(route('dashboard'));
    }
}
