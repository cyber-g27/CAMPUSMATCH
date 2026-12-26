<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Committees extends BaseController
{
    public function index()
    {
        $rows = db_connect()->table('sports s')
            ->select('s.id, s.name AS sport, c.name, c.expires_at')
            ->join('committees c', 'c.sport_id = s.id', 'left')
            ->orderBy('s.name')->get()->getResult();

        return view('admin/committees', ['rows' => $rows]);
    }

    public function save($sportId)
    {
        $db = db_connect();
        if (! $db->table('sports')->where('id', $sportId)->countAllResults()) {
            throw PageNotFoundException::forPageNotFound();
        }
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '' || mb_strlen($name) > 100) {
            return redirect()->back()->with('error', 'Ilagay ang pangalan ng committee.');
        }

        $code = '';
        for ($i = 0; $i < 8; $i++) {
            $code .= 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[random_int(0, 31)];
        }
        $data  = ['name' => $name, 'code_hash' => hash('sha256', $code), 'expires_at' => null];
        $table = $db->table('committees');
        if ($db->table('committees')->where('sport_id', $sportId)->countAllResults()) {
            $table->where('sport_id', $sportId)->update($data);
        } else {
            $table->insert($data + ['sport_id' => $sportId]);
        }

        return redirect()->to(site_url('admin/committees'))
            ->with('message', "Code ni $name: $code (kopyahin na, isang beses lang ito ipapakita)");
    }
}
