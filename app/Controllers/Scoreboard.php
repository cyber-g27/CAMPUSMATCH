<?php

namespace App\Controllers;

use App\Models\StandingsModel;

// Public, view only. Confirmed results lang ang lumalabas.
class Scoreboard extends BaseController
{
    public function index()
    {
        $db     = db_connect();
        $events = $db->table('events')->orderBy('id', 'DESC')->get()->getResult();
        $wanted = (int) $this->request->getGet('event');
        $event  = current(array_filter($events, static fn ($e) => (int) $e->id === $wanted)) ?: ($events[0] ?? null);

        $sports = $event ? $db->table('sports')->where('event_id', $event->id)->orderBy('name')->get()->getResult() : [];
        $model  = new StandingsModel();
        $tables = [];
        if ($event) {
            $tables[$event->name . ' Overall'] = $model->standings((int) $event->id);
            foreach ($sports as $s) {
                $tables[$s->name] = $model->standings((int) $event->id, (int) $s->id);
            }
        }

        return view('public/index', [
            'events'  => $events,
            'event'   => $event,
            'tables'  => $tables,
            'matches' => $event ? $db->table('matches m')
                ->select('m.scheduled_at, m.venue, m.status, m.winner_status, s.name AS sport, a.name AS a, b.name AS b, w.name AS winner')
                ->join('sports s', 's.id = m.sport_id')
                ->join('teams a', 'a.id = m.team_a_id')->join('teams b', 'b.id = m.team_b_id')
                ->join('teams w', 'w.id = m.winner_team_id', 'left')
                ->where('s.event_id', $event->id)->orderBy('m.scheduled_at')->get()->getResult() : [],
        ]);
    }
}
