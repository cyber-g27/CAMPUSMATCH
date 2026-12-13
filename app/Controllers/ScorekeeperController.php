<?php

namespace App\Controllers;

use App\Models\MatchModel;
use CodeIgniter\Controller;

class ScorekeeperController extends Controller
{
    public function console()
    {
        $matchId = (int) session()->get('assigned_match_id');
        $db = \Config\Database::connect();

        $match = $db->table('matches m')
            ->select('m.*, e.name AS event_name, ta.code AS team_a_code, ta.name AS team_a_name, tb.code AS team_b_code, tb.name AS team_b_name')
            ->join('events e', 'e.id = m.event_id')
            ->join('teams ta', 'ta.id = m.team_a_id')
            ->join('teams tb', 'tb.id = m.team_b_id')
            ->where('m.id', $matchId)
            ->get()
            ->getRowArray();

        return view('scorekeeper/console', ['match' => $match]);
    }

    public function updateScore()
    {
        $matchId = (int) session()->get('assigned_match_id');
        $scoreA  = (float) $this->request->getPost('team_a_score');
        $scoreB  = (float) $this->request->getPost('team_b_score');
        $status  = (string) $this->request->getPost('status');

        $matchModel = new MatchModel();
        $updateData = [
            'team_a_score' => $scoreA,
            'team_b_score' => $scoreB,
        ];

        if (in_array($status, ['Upcoming', 'Ongoing', 'Completed'], true)) {
            $updateData['status'] = $status;
        }

        $matchModel->update($matchId, $updateData);

        if (($updateData['status'] ?? '') === 'Completed') {
            $matchModel->applyMatchResultToTally($matchId);
        }

        return $this->response->setJSON([
            'ok'      => true,
            'message' => 'Live scores saved to scoreboard.',
        ]);
    }
}
