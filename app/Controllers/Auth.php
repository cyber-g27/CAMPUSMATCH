<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends Controller
{
    public function login()
    {
        $google = ! empty(env('GOOGLE_CLIENT_ID')) && ! empty(env('GOOGLE_CLIENT_SECRET'));
        $dev    = ENVIRONMENT === 'development';

        return view('auth/login', [
            'google' => $google,
            'dev'    => $dev,
        ]);
    }

    public function google()
    {
        // Redirect to Google OAuth
        $clientId    = env('GOOGLE_CLIENT_ID');
        $redirectUri = site_url('auth/callback');

        $params = [
            'client_id'     => $clientId,
            'redirect_uri'  => $redirectUri,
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
            return redirect()->to('admin/login')->with('error', 'No authorization code returned.');
        }

        // Exchange code for token
        $client = \Config\Services::curlrequest();
        $resp   = $client->post('https://oauth2.googleapis.com/token', [
            'form_params' => [
                'code'          => $code,
                'client_id'     => env('GOOGLE_CLIENT_ID'),
                'client_secret' => env('GOOGLE_CLIENT_SECRET'),
                'redirect_uri'  => site_url('auth/callback'),
                'grant_type'    => 'authorization_code',
            ],
        ]);

        $token = json_decode($resp->getBody(), true);
        if (empty($token['access_token'])) {
            return redirect()->to('admin/login')->with('error', 'Token exchange failed.');
        }

        // Get user info
        $info = $client->get('https://www.googleapis.com/oauth2/v2/userinfo', [
            'headers' => ['Authorization' => 'Bearer ' . $token['access_token']],
        ]);
        $user = json_decode($info->getBody(), true);

        // Domain check
        $email  = $user['email'] ?? '';
        $domain = substr(strrchr($email, '@'), 1);
        if (env('ALLOWED_SCHOOL_DOMAIN') && $domain !== env('ALLOWED_SCHOOL_DOMAIN')) {
            return redirect()->to('admin/login')->with('error', 'Email domain not allowed.');
        }

        // Whitelist check (admins table)
        $admin = $this->db->table('admins')->where('email', $email)->get()->getRow();
        if (! $admin) {
            return redirect()->to('admin/login')->with('error', 'Email not in admin whitelist.');
        }

        session()->set([
            'admin_email' => $email,
            'is_admin'    => true,
        ]);

        return redirect()->to('admin/matches');
    }

    public function devLogin()
    {
        if (ENVIRONMENT !== 'development') {
            return redirect()->to('admin/login');
        }

        $email = $this->request->getGet('email') ?? 'admin@gmail.com';
        $admin = $this->db->table('admins')->where('email', $email)->get()->getRow();
        if (! $admin) {
            return redirect()->to('admin/login')->with('error', 'Dev email not in admin whitelist.');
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
        return redirect()->to('admin/login');
    }
}
