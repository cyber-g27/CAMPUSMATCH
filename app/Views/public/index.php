<?= view('partials/head', ['title' => $event ? $event->name : 'Scoreboard', 'layout' => 'public']) ?>

<section class="cm-hero">
    <div>
        <h1><?= esc($event ? $event->name : 'Campus Scoreboard') ?></h1>
        <p>
            <?php if ($event && $event->finalized_at): ?>
                Official standings finalized on <?= esc($event->finalized_at) ?>.
            <?php elseif ($event): ?>
                Confirmed results and upcoming match schedule for students.
            <?php else: ?>
                No active events posted yet.
            <?php endif ?>
        </p>
    </div>
    <div class="cm-hero-stats">
        <div class="cm-stat">
            <strong><?= isset($tables) ? max(count($tables) - 1, 0) : 0 ?></strong>
            <span>Sports</span>
        </div>
        <div class="cm-stat">
            <strong><?= isset($matches) ? count($matches) : 0 ?></strong>
            <span>Matches</span>
        </div>
    </div>
</section>

<?php if (! empty($events) && count($events) > 1): ?>
    <section class="card" style="padding: 16px 20px;">
        <form method="get" action="<?= site_url('/') ?>" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap; margin:0;">
            <label style="flex:1 1 240px; margin:0;">
                Switch Event
                <select name="event" onchange="this.form.submit()">
                    <?php foreach ($events as $e): ?>
                        <option value="<?= esc($e->id) ?>" <?= ($event && (int) $event->id === (int) $e->id) ? 'selected' : '' ?>>
                            <?= esc($e->name) ?><?= $e->finalized_at ? ' (Official)' : '' ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </label>
            <button type="submit" class="secondary">View</button>
        </form>
    </section>
<?php endif ?>

<div class="section-title" id="standings">
    <h2>Medal Standings</h2>
    <?php if ($event && $event->finalized_at): ?>
        <span class="badge official">Official</span>
    <?php else: ?>
        <span class="badge live">Confirmed results</span>
    <?php endif ?>
</div>

<?php if (! empty($tables)): ?>
    <?php foreach ($tables as $heading => $rows): ?>
        <h2 style="font-size:16px; margin:18px 0 8px; color:var(--cm-forest);"><?= esc($heading) ?></h2>
        <div class="scroll">
            <table class="standings">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Department</th>
                        <th><span class="medal gold">Gold</span></th>
                        <th><span class="medal silver">Silver</span></th>
                        <th><span class="medal bronze">Bronze</span></th>
                        <th>Points</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (! $rows): ?>
                        <tr>
                            <td class="empty" colspan="6">Wala pang confirmed medals.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $idx => $r): ?>
                            <?php $rank = $idx + 1; ?>
                            <tr>
                                <td><span class="rank-pill <?= $rank === 1 ? 'rank-pill--1' : '' ?>"><?= $rank ?></span></td>
                                <td><strong><?= esc($r['code']) ?></strong></td>
                                <td><?= esc($r['gold']) ?></td>
                                <td><?= esc($r['silver']) ?></td>
                                <td><?= esc($r['bronze']) ?></td>
                                <td><strong><?= esc($r['points']) ?></strong></td>
                            </tr>
                        <?php endforeach ?>
                    <?php endif ?>
                </tbody>
            </table>
        </div>
    <?php endforeach ?>
<?php else: ?>
    <div class="card">
        <p class="empty" style="margin:0;">Wala pang event o standings na naka-post.</p>
    </div>
<?php endif ?>

<div class="section-title" id="matches">
    <h2>Matches &amp; Schedule</h2>
</div>

<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Sport</th>
                <th>Matchup</th>
                <th>Venue</th>
                <th>Schedule</th>
                <th>Winner</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($matches)): ?>
                <tr>
                    <td class="empty" colspan="6">Wala pang naka-schedule na match.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($matches as $m): ?>
                    <tr>
                        <td><strong><?= esc($m->sport) ?></strong></td>
                        <td><?= esc($m->a) ?> <span class="muted">vs</span> <?= esc($m->b) ?></td>
                        <td><?= esc($m->venue ?: '-') ?></td>
                        <td><?= esc($m->scheduled_at ?: '-') ?></td>
                        <td>
                            <?php if ($m->winner && $m->winner_status === 'confirmed'): ?>
                                <strong><?= esc($m->winner) ?></strong>
                            <?php else: ?>
                                <span class="muted">-</span>
                            <?php endif ?>
                        </td>
                        <td><span class="badge <?= esc(strtolower((string) $m->status)) ?>"><?= esc($m->status) ?></span></td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<?= view('partials/foot') ?>