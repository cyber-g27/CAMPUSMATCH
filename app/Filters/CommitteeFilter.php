<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CommitteeFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Chine-check kada request: bagong code, expired o official na = labas
        if (! self::current()) {
            session()->remove('committee_hash');

            return redirect()->to(site_url('committee/login'))->with('error', 'Mag-login muli.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    public static function current(?string $hash = null): ?object
    {
        $hash ??= session('committee_hash');
        if (! $hash) {
            return null;
        }

        return db_connect()->table('committees c')
            ->select('c.*, s.name AS sport')
            ->join('sports s', 's.id = c.sport_id')
            ->join('events e', 'e.id = s.event_id')
            ->where('c.code_hash', $hash)
            ->where('e.finalized_at', null)
            ->groupStart()->where('c.expires_at', null)->orWhere('c.expires_at >', date('Y-m-d H:i:s'))->groupEnd()
            ->get()->getRow();
    }
}
