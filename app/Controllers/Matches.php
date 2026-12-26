<?php

namespace App\Controllers;

use DateTime;

class Matches extends Crud
{
    protected string $table = 'matches';
    protected string $title = 'Matches';

    protected function fields(): array
    {
        $teams = [];
        $query = db_connect()->table('teams t')->select('t.id, t.name, s.name AS sport')
            ->join('sports s', 's.id = t.sport_id')->orderBy('s.name')->orderBy('t.name');
        foreach ($query->get()->getResult() as $t) {
            $teams[$t->id] = "$t->sport: $t->name";
        }
        $statuses = ['scheduled', 'ongoing', 'completed', 'cancelled'];

        return [
            'sport_id'     => ['Sport', 'select', $this->options('sports')],
            'team_a_id'    => ['Team A', 'select', $teams],
            'team_b_id'    => ['Team B', 'select', $teams],
            'venue'        => ['Venue', 'text', []],
            'scheduled_at' => ['Date at oras', 'datetime-local', []],
            'status'       => ['Status', 'select', array_combine($statuses, $statuses)],
        ];
    }

    protected function rows(): array
    {
        return db_connect()->table('matches m')
            ->select('m.id, s.name AS sport_id, a.name AS team_a_id, b.name AS team_b_id, m.venue, m.scheduled_at, m.status, c.name AS committee')
            ->join('sports s', 's.id = m.sport_id')
            ->join('teams a', 'a.id = m.team_a_id')
            ->join('teams b', 'b.id = m.team_b_id')
            ->join('committees c', 'c.sport_id = m.sport_id', 'left')
            ->orderBy('m.scheduled_at')->get()->getResultArray();
    }

    protected function check(array &$data, ?object $old): ?string
    {
        if ($data['team_a_id'] === $data['team_b_id']) {
            return 'Magkaiba dapat ang dalawang team.';
        }
        foreach (['team_a_id', 'team_b_id'] as $team) {
            if (! $this->exists('teams', ['id' => $data[$team], 'sport_id' => $data['sport_id']])) {
                return 'Dapat kasali sa napiling sport ang team.';
            }
        }
        $date = DateTime::createFromFormat('!Y-m-d\TH:i', $data['scheduled_at']);
        if (! $date || $date->format('Y-m-d\TH:i') !== $data['scheduled_at']) {
            return 'Mali ang date o oras.';
        }
        $data['scheduled_at'] = $date->format('Y-m-d H:i:s');
        $data['venue']        = preg_replace('/\s+/', ' ', $data['venue']);

        // Conflict: parehong venue + oras. Hindi binibilang ang cancelled.
        if ($data['status'] !== 'cancelled') {
            $db      = db_connect();
            $builder = $db->table('matches')
                ->where('scheduled_at', $data['scheduled_at'])
                ->where('status !=', 'cancelled')
                ->where('LOWER(venue) = ' . $db->escape(mb_strtolower($data['venue'])), null, false);
            if ($old) {
                $builder->where('id !=', $old->id);
            }
            if ($builder->countAllResults()) {
                return 'Conflict: may match na sa venue at oras na iyan.';
            }
        }

        // Burahin ang winner kapag nabago ang teams o hindi na completed
        if ($old && ($data['status'] !== 'completed' || $old->team_a_id != $data['team_a_id'] || $old->team_b_id != $data['team_b_id'])) {
            $data['winner_team_id'] = null;
            $data['winner_status']  = null;
        }

        return null;
    }
}
