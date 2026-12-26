<?php

namespace App\Controllers;

class Sports extends Crud
{
    protected string $table = 'sports';
    protected string $title = 'Sports';

    protected function fields(): array
    {
        return [
            'event_id' => ['Event', 'select', $this->options('events')],
            'name'     => ['Sport', 'text', []],
        ];
    }

    protected function rows(): array
    {
        return db_connect()->table('sports s')
            ->select('s.id, e.name AS event_id, s.name, c.name AS committee')
            ->join('events e', 'e.id = s.event_id')
            ->join('committees c', 'c.sport_id = s.id', 'left')
            ->orderBy('s.name')->get()->getResultArray();
    }

    protected function check(array &$data, ?object $old): ?string
    {
        return $this->exists('sports', $data, $old) ? 'There is already a sport with the same name in this event.' : null;
    }
}
