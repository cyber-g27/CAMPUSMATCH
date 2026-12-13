<?php

namespace App\Controllers;

use App\Models\MatchModel;
use CodeIgniter\Controller;

class CoordinatorController extends Controller
{
    public function dashboard()
    {
        $db = \Config\Database::connect();
        $matchModel = new MatchModel();

        return view('coordinator/dashboard', [
            'events'  => $db->table('events')->orderBy('name')->get()->getResultArray(),
            'teams'   => $db->table('teams')->orderBy('code')->get()->getResultArray(),
            'matches' => $matchModel->getDetailedMatches(),
        ]);
    }

    public function createMatch()
    {
        $teamA = (int) $this->request->getPost('team_a_id');
        $teamB = (int) $this->request->getPost('team_b_id');

        if ($teamA === $teamB) {
            return redirect()->back()->withInput()->with('error', 'Team A and Team B must be different.');
        }

        $venue     = trim((string) $this->request->getPost('venue'));
        $matchDate = (string) $this->request->getPost('match_date');
        $startTime = (string) $this->request->getPost('start_time');
        $endTime   = (string) $this->request->getPost('end_time');

        $matchModel = new MatchModel();
        if ($matchModel->hasVenueConflict($venue, $matchDate, $startTime, $endTime)) {
            return redirect()->back()->withInput()->with(
                'error',
                "Schedule conflict: {$venue} is already booked on {$matchDate} during {$startTime} - {$endTime}."
            );
        }

        $matchId = $matchModel->insert([
            'event_id'         => (int) $this->request->getPost('event_id'),
            'team_a_id'        => $teamA,
            'team_b_id'        => $teamB,
            'venue'            => $venue,
            'match_date'       => $matchDate,
            'start_time'       => $startTime,
            'end_time'         => $endTime,
            'facilitator_name' => trim((string) $this->request->getPost('facilitator_name')),
            'status'           => 'Upcoming',
        ], true);

        // Generate unique 6-char code like SK-8X4M
        $code = 'SK-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
        $db = \Config\Database::connect();
        $db->table('scorekeeper_codes')->insert([
            'match_id'    => $matchId,
            'access_code' => $code,
            'is_active'   => 1,
        ]);

        return redirect()->to('/coordinator/dashboard')->with('toast', "Match created. Scorekeeper Code: {$code}");
    }

    public function updateStatus(int $matchId)
    {
        $status = (string) $this->request->getPost('status');
        if (!in_array($status, ['Upcoming', 'Ongoing', 'Completed'], true)) {
            return redirect()->back()->with('error', 'Invalid status.');
        }

        $matchModel = new MatchModel();
        $matchModel->update($matchId, ['status' => $status]);

        if ($status === 'Completed') {
            $matchModel->applyMatchResultToTally($matchId);
        }

        return redirect()->to('/coordinator/dashboard')->with('toast', "Match #{$matchId} marked as {$status}.");
    }

    public function deleteMatch(int $matchId)
    {
        $db = \Config\Database::connect();
        $db->table('scorekeeper_codes')->where('match_id', $matchId)->update(['is_active' => 0]);
        (new MatchModel())->delete($matchId);

        return redirect()->to('/coordinator/dashboard')->with('toast', 'Match deleted and scorekeeper code revoked.');
    }

    public function generateRoundRobin()
    {
        $eventId         = (int) $this->request->getPost('event_id');
        $teamIds         = (array) $this->request->getPost('team_ids');
        $venue           = trim((string) $this->request->getPost('venue'));
        $startDate       = (string) $this->request->getPost('start_date');
        $slotStart       = (string) $this->request->getPost('start_time');
        $slotEnd         = (string) $this->request->getPost('end_time');
        $facilitatorName = trim((string) $this->request->getPost('facilitator_name'));

        $matchModel = new MatchModel();
        $rounds = $matchModel->generateRoundRobinPairings($teamIds);

        if (empty($rounds)) {
            return redirect()->back()->with('error', 'Select at least 2 departments to generate a round-robin schedule.');
        }

        $db = \Config\Database::connect();
        $createdCount = 0;
        $skippedConflicts = 0;
        $currentDate = new \DateTimeImmutable($startDate);

        foreach ($rounds as $roundIndex => $pairings) {
            // Space rounds by 1 day (adjust if scheduling multiple rounds per day)
            $matchDate = $currentDate->modify("+{$roundIndex} days")->format('Y-m-d');

            foreach ($pairings as [$teamA, $teamB]) {
                if ($matchModel->hasVenueConflict($venue, $matchDate, $slotStart, $slotEnd)) {
                    $skippedConflicts++;
                    continue;
                }

                $matchId = $matchModel->insert([
                    'event_id'         => $eventId,
                    'team_a_id'        => $teamA,
                    'team_b_id'        => $teamB,
                    'venue'            => $venue,
                    'match_date'       => $matchDate,
                    'start_time'       => $slotStart,
                    'end_time'         => $slotEnd,
                    'facilitator_name' => $facilitatorName,
                    'status'           => 'Upcoming',
                ], true);

                $code = 'SK-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
                $db->table('scorekeeper_codes')->insert([
                    'match_id'    => $matchId,
                    'access_code' => $code,
                    'is_active'   => 1,
                ]);

                $createdCount++;
            }
        }

        $msg = "Generated {$createdCount} round-robin match(es).";
        if ($skippedConflicts > 0) {
            $msg .= " Skipped {$skippedConflicts} due to venue/time conflicts.";
        }

        return redirect()->to('/coordinator/dashboard')->with('toast', $msg);
    }
}
