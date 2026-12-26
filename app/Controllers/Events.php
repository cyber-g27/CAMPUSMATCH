<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Events extends BaseController
{
    public function index()
    {
        return view('admin/events', ['events' => db_connect()->table('events')->orderBy('id', 'DESC')->get()->getResult()]);
    }

    public function save()
    {
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '' || mb_strlen($name) > 100) {
            return redirect()->back()->with('error', 'Please enter the name of the event.');
        }
        db_connect()->table('events')->insert(['name' => $name]);

        return redirect()->to(site_url('admin/events'))->with('message', 'Saved.');
    }

    public function finalize($id)
    {
        $db = db_connect();
        if (! $db->table('events')->where(['id' => $id, 'finalized_at' => null])->countAllResults()) {
            throw PageNotFoundException::forPageNotFound();
        }
        $medals  = fn() => $db->table('medal_entries e')->join('sports s', 's.id = e.sport_id')->where('s.event_id', $id);
        $matches = fn() => $db->table('matches m')->join('sports s', 's.id = m.sport_id')->where('s.event_id', $id);

        $error = null;
        if (! $medals()->where('e.status', 'confirmed')->countAllResults()) {
            $error = 'There are no confirmed medals yet.';
        } elseif (
            $medals()->where('e.status', 'pending')->countAllResults()
            || $matches()->where('m.winner_status', 'pending')->countAllResults()
        ) {
            $error = 'There are still pending results.';
        } elseif ($matches()->whereIn('m.status', ['scheduled', 'ongoing'])->countAllResults()) {
            $error = 'There are still matches that are not completed (or cancelled if they cannot proceed).';
        }
        if ($error) {
            return redirect()->to(site_url('admin/events'))->with('error', $error);
        }

        $now = date('Y-m-d H:i:s');
        $db->transStart();
        $db->table('events')->where('id', $id)->update(['finalized_at' => $now]);
        $db->table('committees')
            ->whereIn('sport_id', static fn($q) => $q->select('id')->from('sports')->where('event_id', $id))
            ->update(['expires_at' => $now]);
        $db->transComplete();

        return redirect()->to(site_url('admin/events'))->with('message', 'Standings is now Official.');
    }
}
