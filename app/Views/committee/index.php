<?= view('committee/head', ['title' => 'Committee - ' . ($me->sport ?? ''), 'layout' => 'committee', 'me' => $me]) ?>

<div class="page-header">
    <div>
        <h1><?= esc($me->sport ?? 'Committee') ?></h1>
        <p>Pass medal entries and match winners for admin to confirm.</p>
    </div>
</div>

<p class="error"><?= esc(session('error') ?? '') ?></p>
<p class="ok"><?= esc(session('message') ?? '') ?></p>

<section class="card" id="medals">
    <h2><?= ! empty($edit) ? 'Edit pending medal' : 'Submit medal' ?></h2>
    <form class="form-grid" method="post" action="<?= site_url('committee/medal' . (! empty($edit) ? '/' . $edit->id : '')) ?>">
        <?= csrf_field() ?>
        <label>
            Department
            <select name="department_id" required>
                <option value="">-- select --</option>
                <?php foreach (($departments ?? []) as $d): ?>
                    <option value="<?= esc($d->id) ?>" <?= (! empty($edit) && (string) $edit->department_id === (string) $d->id) ? 'selected' : '' ?>>
                        <?= esc($d->code) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </label>
        <label>
            Medal
            <select name="medal" required>
                <option value="">-- select --</option>
                <?php foreach (($medals ?? ['gold', 'silver', 'bronze', 'dq']) as $medal): ?>
                    <option value="<?= esc($medal) ?>" <?= (! empty($edit) && (string) $edit->medal === (string) $medal) ? 'selected' : '' ?>>
                        <?= esc(ucfirst($medal)) ?>
                    </option>
                <?php endforeach ?>
            </select>
        </label>
        <div class="form-actions">
            <button type="submit" class="yellow"><?= ! empty($edit) ? 'Update entry' : 'Submit medal' ?></button>
            <?php if (! empty($edit)): ?>
                <a class="button secondary" href="<?= site_url('committee') ?>">Cancel</a>
            <?php endif ?>
        </div>
    </form>
</section>

<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Department</th>
                <th>Medal</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($entries)): ?>
                <tr>
                    <td class="empty" colspan="4">No medal entries submitted.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($entries as $e): ?>
                    <tr>
                        <td><strong><?= esc($e->code) ?></strong></td>
                        <td>
                            <?php if ($e->medal === 'dq'): ?>
                                <span class="badge">DQ</span>
                            <?php else: ?>
                                <span class="medal <?= esc(strtolower($e->medal)) ?>"><?= esc(ucfirst($e->medal)) ?></span>
                            <?php endif ?>
                        </td>
                        <td><span class="badge <?= esc(strtolower($e->status)) ?>"><?= esc($e->status) ?></span></td>
                        <td class="actions">
                            <?php if ($e->status === 'pending'): ?>
                                <a class="button secondary" href="<?= site_url('committee/edit/' . $e->id) ?>">Edit</a>
                                <form method="post" action="<?= site_url('committee/medal/delete/' . $e->id) ?>" onsubmit="return confirm('I-delete ang entry na ito?')">
                                    <?= csrf_field() ?><button type="submit" class="danger">Delete</button>
                                </form>
                            <?php else: ?>
                                <span class="muted">Locked</span>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>
</div>

<section id="winners">
    <h2>Match winners</h2>
    <div class="scroll">
        <table>
            <thead>
                <tr>
                    <th>Match</th>
                    <th>Schedule</th>
                    <th>Status</th>
                    <th>Winner</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($matches)): ?>
                    <tr>
                        <td class="empty" colspan="4"> No matches available for this sport.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($matches as $m): ?>
                        <tr>
                            <td><strong><?= esc($m->a) ?></strong> <span class="muted">vs</span> <strong><?= esc($m->b) ?></strong></td>
                            <td><?= esc($m->scheduled_at ?: '-') ?></td>
                            <td><span class="badge <?= esc(strtolower((string) ($m->winner_status ?: $m->status))) ?>"><?= esc($m->winner_status ?: $m->status) ?></span></td>
                            <td>
                                <?php if ($m->winner_status === 'confirmed'): ?>
                                    <strong><?= esc((int) $m->winner_team_id === (int) $m->team_a_id ? $m->a : $m->b) ?></strong>
                                <?php else: ?>
                                    <form method="post" action="<?= site_url('committee/winner/' . $m->id) ?>">
                                        <?= csrf_field() ?>
                                        <select name="winner_team_id" required style="width:auto; min-width:150px; min-height:38px; margin:0;">
                                            <option value="">-- winner --</option>
                                            <option value="<?= esc($m->team_a_id) ?>" <?= (int) $m->winner_team_id === (int) $m->team_a_id ? 'selected' : '' ?>><?= esc($m->a) ?></option>
                                            <option value="<?= esc($m->team_b_id) ?>" <?= (int) $m->winner_team_id === (int) $m->team_b_id ? 'selected' : '' ?>><?= esc($m->b) ?></option>
                                        </select>
                                        <button type="submit" class="yellow" style="min-height:38px; padding:6px 14px;">Save</button>
                                    </form>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</section>

<?= view('committee/foot') ?>