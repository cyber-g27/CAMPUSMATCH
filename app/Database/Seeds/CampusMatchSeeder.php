<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CampusMatchSeeder extends Seeder
{
    public function run()
    {
        // PALITAN ng totoong Gmail ng admin
        $this->db->table('admins')->insert(['email' => 'admin@gmail.com']);

        $this->db->table('departments')->insertBatch([
            ['code' => 'CCS', 'name' => 'College of Computer Studies'],
            ['code' => 'COE', 'name' => 'College of Engineering'],
            ['code' => 'CIT', 'name' => 'College of Industrial Technology'],
        ]);

        $this->db->table('medal_points')->insertBatch([
            ['medal' => 'gold', 'points' => 10],
            ['medal' => 'silver', 'points' => 7],
            ['medal' => 'bronze', 'points' => 5],
            ['medal' => 'dq', 'points' => 0],
        ]);

        $this->db->table('events')->insert(['name' => 'Intrams 2026']);
    }
}
