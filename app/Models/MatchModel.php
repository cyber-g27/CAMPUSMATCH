<?php

namespace App\Models;

use CodeIgniter\Model;

class MatchModel extends Model
{
    protected $table = 'matches';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'event_id',
        'team_a_id',
        'team_b_id',
        'venue',
        'match_date',
        'start_time',
        'end_time',
        'facilitator_name',
        'team_a_score',
        'team_b_score',
        'winner_team_id',
        'status'
    ];

    public function hasVenueConflict(string $venue, string $date, string $startTime, string $endTime, ?int $ignoreId = null): bool
    {
        $builder = $this->where('venue', $venue)
            ->where('match_date', $date)
            ->where('status !=', 'Cancelled')
            // Overlap condition: existing.start < new.end AND existing.end > new.start
            ->where('start_time <', $endTime)
            ->where('end_time >', $startTime);

        if ($ignoreId !== null) {
            $builder->where('id !=', $ignoreId);
        }

        return $builder->countAllResults() > 0;
    }

    public function getDetailedMatches(?int $eventId = null, ?string $date = null, ?int $teamId = null): array
    {
        $builder = $this->db->table('matches m')
            ->select('m.*, e.name AS event_name, ta.code AS team_a_code, ta.name AS team_a_name,
                      tb.code AS team_b_code, tb.name AS team_b_name, sc.access_code')
            ->join('events e', 'e.id = m.event_id')
            ->join('teams ta', 'ta.id = m.team_a_id')
            ->join('teams tb', 'tb.id = m.team_b_id')
            ->join('scorekeeper_codes sc', 'sc.match_id = m.id AND sc.is_active = 1', 'left')
            ->orderBy('m.match_date', 'ASC')
            ->orderBy('m.start_time', 'ASC');

        if ($eventId) {
            $builder->where('m.event_id', $eventId);
        }
        if ($date) {
            $builder->where('m.match_date', $date);
        }
        if ($teamId) {
            $builder->groupStart()
                ->where('m.team_a_id', $teamId)
                ->orWhere('m.team_b_id', $teamId)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    public function applyMatchResultToTally(int $matchId): void
    {
        $match = $this->find($matchId);
        if (!$match || $match['status'] !== 'Completed') {
            return;
        }

        $scoreA = (float) $match['team_a_score'];
        $scoreB = (float) $match['team_b_score'];

        if ($scoreA === $scoreB) {
            return;
        }

        $winnerId = $scoreA > $scoreB ? (int) $match['team_a_id'] : (int) $match['team_b_id'];
        $loserId  = $scoreA > $scoreB ? (int) $match['team_b_id'] : (int) $match['team_a_id'];

        $this->update($matchId, ['winner_team_id' => $winnerId]);

        // Example point allocation: +3 pts for win, +1 pt for participation/loss
        $this->db->table('tallies')
            ->set('points', 'points + 3', false)
            ->where('team_id', $winnerId)
            ->update();

        $this->db->table('tallies')
            ->set('points', 'points + 1', false)
            ->where('team_id', $loserId)
            ->update();
    }

    public function generateRoundRobinPairings(array $teamIds): array
    {
        $teams = array_values(array_unique(array_map('intval', $teamIds)));
        if (count($teams) < 2) {
            return [];
        }

        if (count($teams) % 2 !== 0) {
            $teams[] = null; // BYE slot
        }

        $numTeams = count($teams);
        $roundsCount = $numTeams - 1;
        $half = $numTeams / 2;
        $rounds = [];

        for ($round = 0; $round < $roundsCount; $round++) {
            $pairings = [];
            for ($i = 0; $i < $half; $i++) {
                $home = $teams[$i];
                $away = $teams[$numTeams - 1 - $i];

                if ($home !== null && $away !== null) {
                    // Alternate home/away for fairness
                    $pairings[] = ($round % 2 === 0) ? [$home, $away] : [$away, $home];
                }
            }
            $rounds[] = $pairings;

            // Rotate all teams except index 0 clockwise
            $fixed = array_shift($teams);
            $last = array_pop($teams);
            array_unshift($teams, $last);
            array_unshift($teams, $fixed);
        }

        return $rounds;
    }
}
