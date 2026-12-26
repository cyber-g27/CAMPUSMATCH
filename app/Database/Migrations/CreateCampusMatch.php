<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCampusMatch extends Migration
{
    public function up()
    {
        // Admin whitelist para sa Google sign-in
        $this->make('admins', [
            'email' => $this->str(191),
        ], [], ['email']);

        $this->make('departments', [
            'code' => $this->str(10),
            'name' => $this->str(100),
        ], [], ['code']);

        // Hal. "Intrams 2026"; finalized_at = official na
        $this->make('events', [
            'name'         => $this->str(100),
            'finalized_at' => $this->date(),
        ]);

        $this->make('sports', [
            'event_id' => $this->int(),
            'name'     => $this->str(100),
        ], ['event_id' => 'events'], [['event_id', 'name']]);

        // Isang committee kada sport. Hash lang ng code ang naka-save.
        $this->make('committees', [
            'sport_id'   => $this->int(),
            'name'       => $this->str(100),
            'code_hash'  => $this->str(64),
            'expires_at' => $this->date(),
        ], ['sport_id' => 'sports'], ['sport_id', 'code_hash']);

        $this->make('teams', [
            'sport_id'      => $this->int(),
            'department_id' => $this->int(),
            'name'          => $this->str(100),
        ], ['sport_id' => 'sports', 'department_id' => 'departments'], [['sport_id', 'name']]);

        $this->make('matches', [
            'sport_id'       => $this->int(),
            'team_a_id'      => $this->int(),
            'team_b_id'      => $this->int(),
            'venue'          => $this->str(150),
            'scheduled_at'   => ['type' => 'DATETIME'],
            'status'         => $this->str(20) + ['default' => 'scheduled'],
            'winner_team_id' => $this->int() + ['null' => true],
            'winner_status'  => $this->str(10) + ['null' => true], // pending | confirmed
        ], ['sport_id' => 'sports', 'team_a_id' => 'teams', 'team_b_id' => 'teams', 'winner_team_id' => 'teams']);

        $this->make('medal_points', [
            'medal'  => $this->str(10),
            'points' => $this->int(),
        ], [], ['medal']);

        $this->make('medal_entries', [
            'sport_id'      => $this->int(),
            'department_id' => $this->int(),
            'medal'         => $this->str(10), // gold | silver | bronze | dq
            'status'        => $this->str(10) + ['default' => 'pending'],
            'confirmed_at'  => $this->date(),
        ], ['sport_id' => 'sports', 'department_id' => 'departments']);
    }

    public function down()
    {
        foreach (['medal_entries', 'medal_points', 'matches', 'teams', 'committees', 'sports', 'events', 'departments', 'admins'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }

    private function make(string $table, array $fields, array $foreign = [], array $unique = []): void
    {
        // // Skip if the table already exists so re-running migrations won't fail
        // if ($this->db->tableExists($table)) {
        //     return;
        // }

        $this->forge->addField(['id' => $this->int() + ['auto_increment' => true]] + $fields);
        $this->forge->addPrimaryKey('id');
        foreach ($unique as $key) {
            $this->forge->addUniqueKey($key);
        }
        foreach ($foreign as $column => $parent) {
            $this->forge->addForeignKey($column, $parent, 'id', 'CASCADE', 'CASCADE');
        }
        $this->forge->createTable($table);
    }

    private function int(): array
    {
        return ['type' => 'INT', 'unsigned' => true];
    }

    private function str(int $length): array
    {
        return ['type' => 'VARCHAR', 'constraint' => $length];
    }

    private function date(): array
    {
        return ['type' => 'DATETIME', 'null' => true];
    }
}
