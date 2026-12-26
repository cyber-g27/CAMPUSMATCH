<?php

namespace App\Controllers;

class Teams extends Crud
{
    protected string $table = 'teams';
    protected string $title = 'Teams';

    protected function fields(): array
    {
        return [
            'sport_id'      => ['Sport', 'select', $this->options('sports')],
            'department_id' => ['Department', 'select', $this->options('departments')],
            'name'          => ['Team name', 'text', []],
        ];
    }

    protected function rows(): array
    {
        return db_connect()->table('teams t')
            ->select('t.id, s.name AS sport_id, d.code AS department_id, t.name')
            ->join('sports s', 's.id = t.sport_id')
            ->join('departments d', 'd.id = t.department_id')
            ->orderBy('s.name')->orderBy('t.name')->get()->getResultArray();
    }

    protected function check(array &$data, ?object $old): ?string
    {
        if ($this->exists('teams', ['sport_id' => $data['sport_id'], 'name' => $data['name']], $old)) {
            return 'There is already a team with the same name in this sport.';
        }
        if (
            $old && $old->sport_id != $data['sport_id']
            && db_connect()->table('matches')->where('team_a_id', $old->id)->orWhere('team_b_id', $old->id)->countAllResults()
        ) {
            return 'Cannot change the sport: the team has existing matches.';
        }

        return null;
    }
}
