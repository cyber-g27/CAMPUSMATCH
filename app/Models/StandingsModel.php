<?php

namespace App\Models;

use CodeIgniter\Model;

class StandingsModel extends Model
{
    protected $table = 'departments';

    // Confirmed lang ang binibilang. Walang $sportId = overall.
    public function standings(int $eventId, ?int $sportId = null): array
    {
        $filter = $sportId === null ? '' : 'AND s.id = ' . (int) $sportId;
        $d = $this->db->prefixTable('departments');
        $e = $this->db->prefixTable('medal_entries');
        $s = $this->db->prefixTable('sports');
        $p = $this->db->prefixTable('medal_points');

        return $this->db->query("
            SELECT d.code,
                SUM(CASE WHEN x.medal = 'gold' THEN 1 ELSE 0 END) AS gold,
                SUM(CASE WHEN x.medal = 'silver' THEN 1 ELSE 0 END) AS silver,
                SUM(CASE WHEN x.medal = 'bronze' THEN 1 ELSE 0 END) AS bronze,
                COALESCE(SUM(x.points), 0) AS points
            FROM $d d
            LEFT JOIN (
                SELECT e.department_id, e.medal, p.points
                FROM $e e
                JOIN $s s ON s.id = e.sport_id
                JOIN $p p ON p.medal = e.medal
                WHERE e.status = 'confirmed' AND s.event_id = ? $filter
            ) x ON x.department_id = d.id
            GROUP BY d.id, d.code
            ORDER BY points DESC, d.code
        ", [$eventId])->getResultArray();
    }
}
