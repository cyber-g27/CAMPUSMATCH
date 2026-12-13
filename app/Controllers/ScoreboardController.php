<?php

namespace App\Controllers;

use App\Models\MatchModel;
use CodeIgniter\Controller;

class ScoreboardController extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        return view('scoreboard/index', [
            'events' => $db->table('events')->orderBy('name')->get()->getResultArray(),
            'teams'  => $db->table('teams')->orderBy('code')->get()->getResultArray(),
        ]);
    }

    public function data()
    {
        $eventId = $this->request->getGet('event_id') ? (int) $this->request->getGet('event_id') : null;
        $date    = $this->request->getGet('date') ?: null;
        $teamId  = $this->request->getGet('team_id') ? (int) $this->request->getGet('team_id') : null;

        $matchModel = new MatchModel();
        $matches = $matchModel->getDetailedMatches($eventId, $date, $teamId);

        $db = \Config\Database::connect();
        $standings = $db->table('tallies t')
            ->select('t.*, tm.code, tm.name')
            ->join('teams tm', 'tm.id = t.team_id')
            ->orderBy('t.points', 'DESC')
            ->orderBy('t.gold_medals', 'DESC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'matches'   => $matches,
            'standings' => $standings,
        ]);
    }

    public function exportCsv()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('tallies t')
            ->select('tm.code, tm.name, t.points, t.gold_medals, t.silver_medals, t.bronze_medals')
            ->join('teams tm', 'tm.id = t.team_id')
            ->orderBy('t.points', 'DESC')
            ->get()
            ->getResultArray();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="campusmatch_tally_' . date('Y-m-d') . '.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Dept Code', 'Department', 'Points', 'Gold', 'Silver', 'Bronze']);
        foreach ($rows as $r) {
            fputcsv($out, $r);
        }
        fclose($out);
        exit;
    }
}
