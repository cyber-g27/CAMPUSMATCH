<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CampusMatch — Live Scoring Console</title>
    <link rel="stylesheet" href="/assets/css/campusmatch.css">
</head>

<body>
    <header class="topbar">
        <strong>Scorekeeper Console (Code: <?= esc(session()->get('access_code')) ?>)</strong>
        <nav><a href="/">Public Scoreboard</a><a href="/logout">Exit</a></nav>
    </header>

    <main class="container">
        <section class="card">
            <h2><?= esc($match['event_name']) ?> — <?= esc($match['team_a_code']) ?> vs <?= esc($match['team_b_code']) ?></h2>
            <p style="color:var(--muted);">Venue: <?= esc($match['venue']) ?> | <?= esc($match['match_date'] . ' ' . substr($match['start_time'], 0, 5)) ?></p>

            <form id="scoreForm" class="grid-2">
                <?= csrf_field() ?>
                <div>
                    <label><strong><?= esc($match['team_a_code']) ?> Score</strong></label><br>
                    <input type="number" step="0.01" name="team_a_score" value="<?= esc($match['team_a_score']) ?>" required>
                </div>
                <div>
                    <label><strong><?= esc($match['team_b_code']) ?> Score</strong></label><br>
                    <input type="number" step="0.01" name="team_b_score" value="<?= esc($match['team_b_score']) ?>" required>
                </div>
                <div>
                    <label><strong>Match Status</strong></label><br>
                    <select name="status">
                        <?php foreach (['Upcoming', 'Ongoing', 'Completed'] as $st): ?>
                            <option value="<?= $st ?>" <?= $match['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="align-self:end;">
                    <button type="submit">Submit Live Score</button>
                </div>
            </form>
        </section>
    </main>

    <script>
        document.getElementById('scoreForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const res = await fetch('/scorekeeper/scores/update', {
                method: 'POST',
                body: new FormData(e.target),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.textContent = data.message || 'Saved';
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        });
    </script>
</body>

</html>