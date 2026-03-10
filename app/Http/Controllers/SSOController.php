<?php

namespace App\Http\Controllers;

use App\Models\User;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SSOController extends Controller
{
    function HandleSSO(Request $request)
    {
        $token = $request->input('token');
        if (!$token) {
            return redirect('/login')->with('error', 'Token is missing.');
        }

        try {
            $pubKey = file_get_contents(config('services.jwt.public_key'));
            $decoded = JWT::decode($token, new Key($pubKey, config('services.jwt.algo')));

            if (($decoded->iss ?? null) !== config('services.jwt.issuer')) {
                return redirect('/login')->with('error', 'Issuer tidak valid.');
            }

            if (!in_array(config('services.jwt.audience'), $decoded->aud ?? [])) {
                return redirect('/login')->with('error', 'Audience tidak valid.');
            }

            $email = $decoded->email;
            $avatar = $decoded->avatar;

            $user = User::where('email', $email)->first();
            if (!$user) {
                return redirect('/login')->with('error', 'User tidak terdaftar, silahkan hubungi admin Portal.');
            }

            $user->update(['profile_picture' => $avatar]);

            // Log the user in
            Auth::login($user);
            $request->session()->regenerate();

            $redirects = [
                1 => '/dashboard/admin',
                2 => '/dashboard/mahasiswa',
                3 => '/dashboard/ketua-jurusan',
                4 => '/dashboard/dosen-wali',
                5 => '/dashboard/bagian-keuangan',
            ];

            return redirect()->intended($redirects[$user->role_id] ?? '/dashboard/bagian-perpustakaan');

        } catch (ExpiredException) {
            return redirect(config('services.sso.redirect'))->with('error', 'Token has expired.');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', $e->getMessage());
        }
    }
}
