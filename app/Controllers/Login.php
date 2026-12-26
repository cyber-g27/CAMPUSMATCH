<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Login extends Controller
{
    /**
     * Single source of truth for the Google OAuth redirect URI.
     * Must match Google Cloud Console exactly.
     */
    private function redirectUri(): string
    {
        return 'http://localhost/campusmatch/public/auth/google/callback';
    }

    public function index()
    {
        $clientId = env('GOOGLE_CLIENT_ID');
        $secret   = env('GOOGLE_CLIENT_SECRET');

        $google = ! empty($clientId) && ! empty($secret);
        $dev    = ENVIRONMENT === 'development';

        return view('auth/login', [
            'google' => $google,
            'dev'    => $dev,
        ]);
    }

    public function google()
    {
        $params = [
            'client_id'     => env('GOOGLE_CLIENT_ID'),
            'redirect_uri'  => $this->redirectUri(),
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'access_type'   => 'online',
            'prompt'        => 'select_account',
        ];

        return redirect()->to('https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params));
    }

    public function callback()
    {
        $code = $this->request->getGet('code');
        if (! $code) {
            return redirect()->to('login')->with('error', 'No authorization code returned.');
        }

        $client = \Config\Services::curlrequest();

        try {
            $resp = $client->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'code'          => $code,
                    'client_id'     => env('GOOGLE_CLIENT_ID'),
                    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
                    'redirect_uri'  => $this->redirectUri(),
                    'grant_type'    => 'authorization_code',
                ],
                'http_errors' => false, // don't throw on 400, let us read the body
            ]);
        } catch (\Throwable $e) {
            return redirect()->to('login')->with('error', 'Token request failed: ' . $e->getMessage());
        }

        $token = json_decode($resp->getBody(), true);
        if (empty($token['access_token'])) {
            $msg = $token['error_description'] ?? $token['error'] ?? 'Token exchange failed.';
            return redirect()->to('login')->with('error', 'Google: ' . $msg);
        }

        $info = $client->get('https://www.googleapis.com/oauth2/v2/userinfo', [
            'headers' => ['Authorization' => 'Bearer ' . $token['access_token']],
        ]);
        $user = json_decode($info->getBody(), true);

        $email = $user['email'] ?? '';
        if ($email === '') {
            return redirect()->to('login')->with('error', 'Could not read email from Google.');
        }

        $domain = substr(strrchr($email, '@'), 1);
        if (env('ALLOWED_SCHOOL_DOMAIN') && $domain !== env('ALLOWED_SCHOOL_DOMAIN')) {
            return redirect()->to('login')->with('error', 'Email domain not allowed.');
        }

        $db    = db_connect();
        $admin = $db->table('admins')->where('email', $email)->get()->getRow();
        if (! $admin) {
            return redirect()->to('login')->with('error', 'Email not in admin whitelist.');
        }

        session()->set([
            'admin_email' => $email,
            'is_admin'    => true,
        ]);

        return redirect()->to('admin/matches');
    }

    public function dev()
    {
        if (ENVIRONMENT !== 'development') {
            return redirect()->to('login');
        }

        $email = $this->request->getGet('email') ?? 'cygocotano@gmail.com';
        $db    = db_connect();
        $admin = $db->table('admins')->where('email', $email)->get()->getRow();
        if (! $admin) {
            return redirect()->to('login')->with('error', 'Dev email not in admin whitelist.');
        }

        session()->set([
            'admin_email' => $email,
            'is_admin'    => true,
        ]);

        return redirect()->to('admin/matches');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
