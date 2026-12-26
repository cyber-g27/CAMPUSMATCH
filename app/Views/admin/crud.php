<?= view('partials/head', ['title' => $title, 'layout' => 'admin']) ?>
<div class="page-header">
    <div>
        <h1><?= esc($title) ?></h1>
        <p>Add, edit, and delete records.</p>
    </div>
</div>
<p class="error"><?= esc(session('error') ?? '') ?></p>
<p class="ok"><?= esc(session('message') ?? '') ?></p>

<section class="card">
    <form class="form-grid" method="post" action="<?= site_url($path . '/save' . ($id ? "/$id" : '')) ?>">
        <?= csrf_field() ?>
        <?php foreach ($fields as $name => [$label, $type, $options]): ?>
            <?php $value = old($name, $row[$name] ?? '', false); ?>
            <label><?= esc($label) ?>
                <?php if ($type === 'select'): ?>
                    <select name="<?= $name ?>" required>
                        <option value="">-- select --</option>
                        <?php foreach ($options as $key => $text): ?>
                            <option value="<?= esc($key) ?>" <?= (string) $value === (string) $key ? 'selected' : '' ?>><?= esc($text) ?></option>
                        <?php endforeach ?>
                    </select>
                <?php else: ?>
                    <?php if ($type === 'datetime-local') {
                        $value = str_replace(' ', 'T', substr($value, 0, 16));
                    } ?>
                    <input type="<?= $type ?>" name="<?= $name ?>" value="<?= esc($value) ?>" maxlength="100" required>
                <?php endif ?>
            </label>
        <?php endforeach ?>
        <div class="form-actions">
            <button type="submit"><?= $id ? 'Update' : 'Add' ?></button>
            <?php if ($id): ?><a class="button secondary" href="<?= site_url($path) ?>">Cancel</a><?php endif ?>
        </div>
    </form>
</section>

<div class="scroll">
    <table>
        <?php if ($rows): ?>
            <thead>
                <tr>
                    <?php foreach (array_keys($rows[0]) as $key): if ($key !== 'id'): ?>
                            <th><?= esc($fields[$key][0] ?? ucfirst($key)) ?></th>
                    <?php endif;
                    endforeach ?>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <?php foreach ($r as $key => $cell): if ($key !== 'id'): ?>
                                <td>
                                    <?php if ($key === 'status' && $cell !== null): ?>
                                        <span class="badge <?= esc(strtolower($cell)) ?>"><?= esc($cell) ?></span>
                                    <?php else: ?>
                                        <?= esc($cell ?? '-') ?>
                                    <?php endif ?>
                                </td>
                        <?php endif;
                        endforeach ?>
                        <td class="actions">
                            <a class="button secondary" href="<?= site_url("$path/edit/{$r['id']}") ?>">Edit</a>
                            <form method="post" action="<?= site_url("$path/delete/{$r['id']}") ?>" onsubmit="return confirm('I-delete? Mabubura rin ang mga naka-link dito (teams, matches, medals).')">
                                <?= csrf_field() ?><button type="submit" class="danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        <?php else: ?>
            <tbody>
                <tr>
                    <td class="empty">Empty.</td>
                </tr>
            </tbody>
        <?php endif ?>
    </table>
</div>
<?= view('partials/foot') ?>