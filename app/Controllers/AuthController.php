<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('auth/login', [
            'sandboxEnabled' => env('APP_ENV') !== 'production',
        ]);
    }

    public function googleRedirect()
    {
        // Local sandbox fallback when testing without live Google OAuth keys
        if ($this->request->getGet('sandbox') === '1' && env('APP_ENV') !== 'production') {
            return $this->completeCoordinatorLogin(
                'sandbox-1001',
                'coordinator.demo@gmail.com',
                'Campus Coordinator (Sandbox)'
            );
        }

        $clientId = env('GOOGLE_CLIENT_ID');
        $redirectUri = urlencode(site_url('auth/google/callback'));
        $scope = urlencode('openid email profile');
        $state = bin2hex(random_bytes(16));
        session()->set('oauth_state', $state);

        $url = "https://accounts.google.com/o/oauth2/v2/auth?client_id={$clientId}"
            . "&redirect_uri={$redirectUri}&response_type=code&scope={$scope}&state={$state}&prompt=select_account";

        return redirect()->to($url);
    }

    public function googleCallback()
    {
        $code = $this->request->getGet('code');
        $state = $this->request->getGet('state');

        if (!$code || !$state || $state !== session()->get('oauth_state')) {
            return redirect()->to('/login')->with('error', 'Invalid OAuth state or authorization code.');
        }

        $client = \Config\Services::curlrequest();

        try {
            $tokenRes = $client->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'code'          => $code,
                    'client_id'     => env('GOOGLE_CLIENT_ID'),
                    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
                    'redirect_uri'  => site_url('auth/google/callback'),
                    'grant_type'    => 'authorization_code',
                ],
            ]);
            $tokenData = json_decode($tokenRes->getBody(), true);
            $accessToken = $tokenData['access_token'] ?? null;

            if (!$accessToken) {
                throw new \RuntimeException('Token exchange failed.');
            }

            $userRes = $client->get('https://www.googleapis.com/oauth2/v2/userinfo', [
                'headers' => ['Authorization' => 'Bearer ' . $accessToken],
            ]);
            $profile = json_decode($userRes->getBody(), true);

            $email = strtolower(trim((string) ($profile['email'] ?? '')));
            $emailVerified = (bool) ($profile['email_verified'] ?? $profile['verified_email'] ?? true);
            $allowedDomain = '@' . strtolower((string) env('ALLOWED_SCHOOL_DOMAIN', 'gmail.com'));

            if (!$emailVerified || !str_ends_with($email, $allowedDomain)) {
                return redirect()->to('/login')->with(
                    'error',
                    'Access denied: Please sign in with an authorized @gmail.com account or enter a valid Scorekeeper Access Code.'
                );
            }

            return $this->completeCoordinatorLogin(
                (string) ($profile['id'] ?? ''),
                $email,
                (string) ($profile['name'] ?? 'Coordinator')
            );
        } catch (\Throwable $e) {
            return redirect()->to('/login')->with(
                'error',
                'Access denied: Please sign in with an authorized institutional email or enter a valid Scorekeeper Access Code.'
            );
        }
    }

    private function completeCoordinatorLogin(string $googleId, string $email, string $name)
    {
        $normalizedEmail = strtolower(trim($email));
        $db = \Config\Database::connect();
        $user = $db->table('users')->where('email', $normalizedEmail)->get()->getRowArray();

        // Only allow pre-approved coordinator emails
        if (!$user || (int) ($user['is_approved'] ?? 0) !== 1) {
            return redirect()->to('/login')->with(
                'error',
                'Access denied: Your @gmail.com address is not on the approved coordinator list.'
            );
        }

        // Backfill Google ID and latest profile name on first/subsequent verified login
        $db->table('users')
            ->where('id', $user['id'])
            ->update([
                'google_id' => $googleId ?: $user['google_id'],
                'full_name' => $name ?: $user['full_name'],
                'role'      => 'coordinator',
            ]);

        session()->set([
            'user_id'    => (int) $user['id'],
            'user_email' => $normalizedEmail,
            'user_name'  => $name ?: $user['full_name'],
            'role'       => 'coordinator',
        ]);

        return redirect()->to('/coordinator/dashboard')->with('toast', 'Institutional account verified');
    }

    public function scorekeeperLogin()
    {
        $codeInput = strtoupper(trim((string) $this->request->getPost('access_code')));
        $db = \Config\Database::connect();

        $row = $db->table('scorekeeper_codes sc')
            ->select('sc.*, m.venue, m.match_date, m.start_time, ta.code AS team_a_code, tb.code AS team_b_code, e.name AS event_name')
            ->join('matches m', 'm.id = sc.match_id')
            ->join('teams ta', 'ta.id = m.team_a_id')
            ->join('teams tb', 'tb.id = m.team_b_id')
            ->join('events e', 'e.id = m.event_id')
            ->where('sc.access_code', $codeInput)
            ->where('sc.is_active', 1)
            ->get()
            ->getRowArray();

        if (!$row) {
            return redirect()->to('/login')->with('error', 'Invalid or inactive Scorekeeper Access Code.');
        }

        session()->set([
            'role'              => 'scorekeeper',
            'access_code'       => $row['access_code'],
            'assigned_match_id' => (int) $row['match_id'],
        ]);

        return redirect()->to('/scorekeeper/console')->with('toast', 'Scorekeeper session unlocked for ' . $row['access_code']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
