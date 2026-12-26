<?php

namespace App\Controllers;

class Results extends BaseController
{
    public function index()
    {
        $db = db_connect();

        return view('admin/results', [
            'medals'  => $db->table('medal_entries e')->select('e.*, d.code, s.name AS sport')
                ->join('departments d', 'd.id = e.department_id')->join('sports s', 's.id = e.sport_id')
                ->orderBy('e.status', 'DESC')->orderBy('s.name')->get()->getResult(),
            'winners' => $db->table('matches m')->select('m.*, s.name AS sport, a.name AS a, b.name AS b, w.name AS winner')
                ->join('sports s', 's.id = m.sport_id')
                ->join('teams a', 'a.id = m.team_a_id')->join('teams b', 'b.id = m.team_b_id')
                ->join('teams w', 'w.id = m.winner_team_id')
                ->orderBy('m.winner_status', 'DESC')->orderBy('m.scheduled_at')->get()->getResult(),
        ]);
    }

    // Kasama ang nakitang value, para hindi ma-confirm ang binago habang nakabukas ang page
    public function confirmMedal($id)
    {
        $this->open('medal_entries')
            ->where(['id' => $id, 'status' => 'pending'])
            ->where('department_id', (int) $this->request->getPost('department_id'))
            ->where('medal', (string) $this->request->getPost('medal'))
            ->update(['status' => 'confirmed', 'confirmed_at' => date('Y-m-d H:i:s')]);

        return $this->back();
    }

    public function confirmWinner($id)
    {
        $this->open('matches')
            ->where(['id' => $id, 'winner_status' => 'pending'])
            ->where('winner_team_id', (int) $this->request->getPost('winner_team_id'))
            ->update(['winner_status' => 'confirmed']);

        return $this->back();
    }

    // "Delete" ng confirmed = balik sa pending para ma-resubmit ni committee
    public function revertMedal($id)
    {
        $this->open('medal_entries')->where('id', $id)->update(['status' => 'pending', 'confirmed_at' => null]);

        return $this->back();
    }

    public function revertWinner($id)
    {
        $this->open('matches')->where(['id' => $id, 'winner_status' => 'confirmed'])->update(['winner_status' => 'pending']);

        return $this->back();
    }

    // Bawal nang galawin ang results ng official na event
    private function open(string $table)
    {
        return db_connect()->table($table)->whereIn('sport_id', static fn($q) => $q->select('s.id')->from('sports s')
            ->join('events e', 'e.id = s.event_id')->where('e.finalized_at', null));
    }

    private function back()
    {
        $message = db_connect()->affectedRows() ? 'Updated.' : 'No changes made. Please check the entry.';

        return redirect()->to(site_url('admin/results'))->with('message', $message);
    }
}
