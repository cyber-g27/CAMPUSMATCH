<?= view('partials/head', ['title' => 'Events', 'layout' => 'admin']) ?>
<div class="page-header">
    <div>
        <h1>Events</h1>
        <p>Create an event and finalize the standings.</p>
    </div>
</div>
<p class="error"><?= esc(session('error') ?? '') ?></p>
<p class="ok"><?= esc(session('message') ?? '') ?></p>

<section class="card">
    <form class="form-grid" method="post" action="<?= site_url('admin/events/save') ?>">
        <?= csrf_field() ?>
        <label style="grid-column: 1 / -1;">New event
            <input name="name" maxlength="100" placeholder="e.g., Intramurals 2026" required>
        </label>
        <div class="form-actions">
            <button type="submit">Add event</button>
        </div>
    </form>
</section>

<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Standings</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! $events): ?>
                <tr>
                    <td class="empty" colspan="2">Wala pang laman.</td>
                </tr>
            <?php endif ?>
            <?php foreach ($events as $e): ?>
                <tr>
                    <td><strong><?= esc($e->name) ?></strong></td>
                    <td class="actions">
                        <?php if ($e->finalized_at): ?>
                            <span class="badge official">Official &middot; <?= esc($e->finalized_at) ?></span>
                        <?php else: ?>
                            <form method="post" action="<?= site_url("admin/events/finalize/$e->id") ?>" onsubmit="return confirm('Gawing OFFICIAL? Hindi na ito mababawi at mag-e-expire ang committee codes.')">
                                <?= csrf_field() ?><button type="submit" class="yellow">Finalize</button>
                            </form>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
<?= view('partials/foot') ?>