<?= view('partials/head', ['title' => 'Results', 'layout' => 'admin']) ?>
<div class="page-header">
    <div>
        <h1>Results</h1>
        <p>Confirm the submissions made by the committee.</p>
    </div>
</div>
<p class="ok"><?= esc(session('message') ?? '') ?></p>

<h2>Medals</h2>
<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Sport</th>
                <th>Department</th>
                <th>Medal</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! $medals): ?>
                <tr>
                    <td class="empty" colspan="5">Wala pang laman.</td>
                </tr>
            <?php endif ?>
            <?php foreach ($medals as $m): ?>
                <tr>
                    <td><strong><?= esc($m->sport) ?></strong></td>
                    <td><?= esc($m->code) ?></td>
                    <td><span class="medal <?= esc(strtolower($m->medal)) ?>"><?= esc($m->medal) ?></span></td>
                    <td><span class="badge <?= esc(strtolower($m->status)) ?>"><?= esc($m->status) ?></span></td>
                    <td class="actions">
                        <form method="post" action="<?= site_url('admin/results/medal/' . ($m->status === 'pending' ? 'confirm' : 'revert') . "/$m->id") ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="department_id" value="<?= esc($m->department_id) ?>">
                            <input type="hidden" name="medal" value="<?= esc($m->medal) ?>">
                            <button type="submit" <?= $m->status === 'pending' ? '' : 'class="danger"' ?>><?= $m->status === 'pending' ? 'Confirm' : 'Revert' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<h2>Match winners</h2>
<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Sport</th>
                <th>Match</th>
                <th>Winner</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! $winners): ?>
                <tr>
                    <td class="empty" colspan="5">Empty.</td>
                </tr>
            <?php endif ?>
            <?php foreach ($winners as $w): ?>
                <tr>
                    <td><strong><?= esc($w->sport) ?></strong></td>
                    <td><?= esc("$w->a vs $w->b") ?></td>
                    <td><?= esc($w->winner) ?></td>
                    <td><span class="badge <?= esc(strtolower($w->winner_status)) ?>"><?= esc($w->winner_status) ?></span></td>
                    <td class="actions">
                        <form method="post" action="<?= site_url('admin/results/winner/' . ($w->winner_status === 'pending' ? 'confirm' : 'revert') . "/$w->id") ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="winner_team_id" value="<?= esc($w->winner_team_id) ?>">
                            <button type="submit" <?= $w->winner_status === 'pending' ? '' : 'class="danger"' ?>><?= $w->winner_status === 'pending' ? 'Confirm' : 'Revert' ?></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= view('partials/foot') ?>