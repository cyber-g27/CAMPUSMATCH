<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CampusMatch — Coordinator Dashboard</title>
    <link rel="stylesheet" href="/assets/css/campusmatch.css">
</head>

<body>
    <header class="topbar">
        <strong>Coordinator Dashboard — <?= esc(session()->get('user_name')) ?></strong>
        <nav>
            <a href="/">Public Scoreboard</a>
            <a href="/leaderboard/export">Export CSV</a>
            <a href="/logout">Logout</a>
        </nav>
    </header>

    <main class="container">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="card" style="border-color:#b91c1c;color:#b91c1c;"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('toast')): ?>
            <div class="toast" id="flashToast"><?= esc(session()->getFlashdata('toast')) ?></div>
        <?php endif; ?>

        <section class="card">
            <h2>Create New Match Schedule</h2>

            <section class="card">
                <h2>Auto-Generate Round-Robin Bracket</h2>
                <p style="color:var(--muted);">Creates matchups across selected departments (one round per day starting on the chosen date) and skips conflicting slots.</p>
                <form action="/coordinator/matches/generate-round-robin" method="post" class="grid-2">
                    <?= csrf_field() ?>
                    <select name="event_id" required>
                        <option value="">Select Event / Sport</option>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= $ev['id'] ?>"><?= esc($ev['name']) ?></option>
                        <?php endforeach; ?>
                    </select>

                    <input type="text" name="facilitator_name" placeholder="Designated Facilitator (optional)">

                    <div style="grid-column:1/-1;">
                        <label><strong>Participating Departments (select 2 or more):</strong></label><br>
                        <div style="display:flex;gap:14px;flex-wrap:wrap;margin-top:6px;">
                            <?php foreach ($teams as $tm): ?>
                                <label style="display:inline-flex;align-items:center;gap:6px;">
                                    <input type="checkbox" name="team_ids[]" value="<?= $tm['id'] ?>">
                                    <?= esc($tm['code'] . ' - ' . $tm['name']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <input type="text" name="venue" placeholder="Venue / Court (e.g., Gym Court 1)" required>
                    <input type="date" name="start_date" required>
                    <input type="time" name="start_time" required>
                    <input type="time" name="end_time" required>

                    <div style="grid-column:1/-1;">
                        <button type="submit" class="secondary">Generate Round-Robin Matches</button>
                    </div>
                </form>
            </section>

            <form action="/coordinator/matches/create" method="post" class="grid-2">
                <?= csrf_field() ?>
                <select name="event_id" required>
                    <option value="">Select Event / Sport</option>
                    <?php foreach ($events as $ev): ?>
                        <option value="<?= $ev['id'] ?>"><?= esc($ev['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="facilitator_name" placeholder="Designated Facilitator (optional)">

                <select name="team_a_id" required>
                    <option value="">Select Team A</option>
                    <?php foreach ($teams as $tm): ?>
                        <option value="<?= $tm['id'] ?>"><?= esc($tm['code'] . ' - ' . $tm['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <select name="team_b_id" required>
                    <option value="">Select Team B</option>
                    <?php foreach ($teams as $tm): ?>
                        <option value="<?= $tm['id'] ?>"><?= esc($tm['code'] . ' - ' . $tm['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="venue" placeholder="Venue / Court (e.g., Gym Court 1)" required>
                <input type="date" name="match_date" required>
                <input type="time" name="start_time" required>
                <input type="time" name="end_time" required>

                <div style="grid-column:1/-1;">
                    <button type="submit">Save Match & Generate Code</button>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>Scheduled Matches</h2>
            <table>
                <thead>
                    <tr>
                        <th>Matchup</th>
                        <th>Event</th>
                        <th>Venue</th>
                        <th>Schedule</th>
                        <th>Code</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matches as $m): ?>
                        <tr>
                            <td><strong><?= esc($m['team_a_code']) ?></strong> vs <strong><?= esc($m['team_b_code']) ?></strong></td>
                            <td><?= esc($m['event_name']) ?></td>
                            <td><?= esc($m['venue']) ?></td>
                            <td><?= esc($m['match_date'] . ' ' . substr($m['start_time'], 0, 5)) ?></td>
                            <td><code><?= esc($m['access_code'] ?? 'Revoked') ?></code></td>
                            <td><span class="badge <?= esc($m['status']) ?>"><?= esc($m['status']) ?></span></td>
                            <td style="display:flex;gap:6px;flex-wrap:wrap;">
                                <form action="/coordinator/matches/<?= $m['id'] ?>/status" method="post" style="display:flex;gap:4px;">
                                    <?= csrf_field() ?>
                                    <select name="status">
                                        <?php foreach (['Upcoming', 'Ongoing', 'Completed'] as $st): ?>
                                            <option value="<?= $st ?>" <?= $m['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="secondary">Update</button>
                                </form>
                                <form action="/coordinator/matches/<?= $m['id'] ?>/delete" method="post"
                                    onsubmit="return confirm('Permanently delete this match and revoke its scorekeeper code?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
    <script>
        setTimeout(() => document.getElementById('flashToast')?.remove(), 4000);
    </script>
</body>

</html>