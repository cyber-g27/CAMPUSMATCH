<?php

namespace App\Controllers;

use App\Filters\CommitteeFilter;
use CodeIgniter\Exceptions\PageNotFoundException;

class Committee extends BaseController
{
    private const MEDALS = ['gold', 'silver', 'bronze', 'dq'];

    public function login()
    {
        session()->keepFlashdata('error');

        return redirect()->to('login');
    }

    public function attempt()
    {
        if (! service('throttler')->check(md5('committee' . $this->request->getIPAddress()), 5, MINUTE)) {
            return redirect()->back()->with('error', 'Masyadong maraming subok. Maghintay ng isang minuto.');
        }
        $hash = hash('sha256', strtoupper(trim((string) $this->request->getPost('code'))));
        $me   = CommitteeFilter::current($hash);
        if (! $me || mb_strtolower($me->name) !== mb_strtolower(trim((string) $this->request->getPost('name')))) {
            return redirect()->back()->with('error', 'Mali ang pangalan o code.');
        }
        session()->regenerate();
        session()->set('committee_hash', $hash);

        return redirect()->to(site_url('committee'));
    }

    public function logout()
    {
        session()->remove('committee_hash');

        return redirect()->to(site_url('committee/login'));
    }

    public function index($editId = null)
    {
        $me = CommitteeFilter::current();
        $db = db_connect();

        return view('committee/index', [
            'me'          => $me,
            'medals'      => self::MEDALS,
            'edit'        => $editId ? $this->pending($editId) : null,
            'departments' => $db->table('departments')->orderBy('code')->get()->getResult(),
            'entries'     => $db->table('medal_entries e')->select('e.*, d.code')
                ->join('departments d', 'd.id = e.department_id')
                ->where('e.sport_id', $me->sport_id)->orderBy('e.id')->get()->getResult(),
            'matches'     => $db->table('matches m')->select('m.*, a.name AS a, b.name AS b')
                ->join('teams a', 'a.id = m.team_a_id')->join('teams b', 'b.id = m.team_b_id')
                ->where('m.sport_id', $me->sport_id)->where('m.status !=', 'cancelled')
                ->orderBy('m.scheduled_at')->get()->getResult(),
        ]);
    }

    public function medal($id = null)
    {
        $db    = db_connect();
        $dept  = (string) $this->request->getPost('department_id');
        $medal = (string) $this->request->getPost('medal');
        if (! in_array($medal, self::MEDALS, true) || ! $db->table('departments')->where('id', $dept)->countAllResults()) {
            return redirect()->back()->with('error', 'Pumili ng department at medal.');
        }
        $data = ['department_id' => $dept, 'medal' => $medal];
        if ($id) {
            $this->pending($id);
            $db->table('medal_entries')->where('id', $id)->where('status', 'pending')->update($data);
        } else {
            $db->table('medal_entries')->insert($data + ['sport_id' => CommitteeFilter::current()->sport_id]);
        }

        return redirect()->to(site_url('committee'))->with('message', 'Submitted. Awaiting admin confirmation.');
    }

    public function deleteMedal($id)
    {
        $this->pending($id);
        db_connect()->table('medal_entries')->where('id', $id)->where('status', 'pending')->delete();

        return redirect()->to(site_url('committee'))->with('message', 'Deleted.');
    }

    public function winner($matchId)
    {
        $db    = db_connect();
        $match = $db->table('matches')->where('id', $matchId)
            ->where('sport_id', CommitteeFilter::current()->sport_id)
            ->where('status !=', 'cancelled')->get()->getRow();
        if (! $match) {
            throw PageNotFoundException::forPageNotFound();
        }
        $winner = (string) $this->request->getPost('winner_team_id');
        if ($match->winner_status === 'confirmed' || ! in_array($winner, [(string) $match->team_a_id, (string) $match->team_b_id], true)) {
            return redirect()->back()->with('error', 'Hindi puwedeng baguhin o mali ang napili.');
        }
        $db->table('matches')->where('id', $matchId)
            ->update(['winner_team_id' => $winner, 'winner_status' => 'pending', 'status' => 'completed']);

        return redirect()->to(site_url('committee'))->with('message', 'Winner Submitted.');
    }

    // Sariling sport at pending lang ang puwedeng galawin
    private function pending($id): object
    {
        return db_connect()->table('medal_entries')->where('id', $id)
            ->where('sport_id', CommitteeFilter::current()->sport_id)
            ->where('status', 'pending')->get()->getRow()
            ?? throw PageNotFoundException::forPageNotFound();
    }
}
