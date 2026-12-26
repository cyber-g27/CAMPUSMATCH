<?= view('partials/head', ['title' => 'Committees', 'layout' => 'admin']) ?>
<?php
$message = (string) (session('message') ?? '');
$generatedCode = '';
$generatedFor = '';
if ($message !== '' && preg_match('/(?:ni|for)\s+(.+?):\s*([A-Z0-9]{8})\b/i', $message, $m)) {
    $generatedFor = trim($m[1]);
    $generatedCode = $m[2];
}
?>

<style>
    .cm-row-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .cm-row-code {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 4px 4px 4px 12px;
        border-radius: 10px;
        background: #e8f6ef;
        border: 1.5px solid #b4dfc2;
    }

    .cm-row-code[hidden] {
        display: none;
    }

    .cm-code-pill {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 15px;
        font-weight: 800;
        letter-spacing: 0.1em;
        color: #145a49;
        user-select: all;
    }

    .cm-copy-btn {
        min-height: 32px;
        padding: 5px 12px;
        font-size: 12.5px;
        border-radius: 8px;
    }

    @media (max-width: 820px) {
        .cm-row-controls {
            flex-direction: column;
            align-items: stretch;
        }

        .cm-row-code {
            justify-content: space-between;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1>Committees</h1>
        <p>Committee login: <strong>http://localhost/campusmatch/public/login</strong></p>
    </div>
</div>

<p class="error"><?= esc(session('error') ?? '') ?></p>
<?php if ($message !== '' && $generatedCode === ''): ?>
    <p class="ok"><?= esc($message) ?></p>
<?php endif ?>

<div class="scroll">
    <table>
        <thead>
            <tr>
                <th>Sport</th>
                <th>Committee and new code</th>
            </tr>
        </thead>
        <tbody>
            <?php if (! $rows): ?>
                <tr>
                    <td class="empty" colspan="2">Empty.</td>
                </tr>
            <?php endif ?>
            <?php foreach ($rows as $r): ?>
                <?php $isThisRow = ($generatedCode !== '' && $generatedFor !== '' && mb_strtolower((string) ($r->name ?? '')) === mb_strtolower($generatedFor)); ?>
                <tr data-sport-id="<?= esc($r->id) ?>" data-new-code="<?= $isThisRow ? esc($generatedCode) : '' ?>">
                    <td><strong><?= esc($r->sport) ?></strong></td>
                    <td>
                        <div class="cm-row-controls">
                            <form method="post" action="<?= site_url("admin/committees/save/$r->id") ?>">
                                <?= csrf_field() ?>
                                <input name="name" value="<?= esc($r->name ?? '') ?>" placeholder="Name" maxlength="100" required>
                                <button type="submit" class="yellow">Generate code</button>
                            </form>

                            <div class="cm-row-code" role="status" hidden>
                                <span class="cm-code-pill"></span>
                                <button type="button" class="cm-copy-btn">Copy</button>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

<script>
    (function() {
        const STORAGE_KEY = 'cm_committee_codes';
        let saved = {};
        try {
            saved = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}') || {};
        } catch (e) {
            saved = {};
        }

        function fallbackCopy(text, onDone) {
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            onDone();
        }

        function copyText(text, btn) {
            const markCopied = () => {
                const orig = btn.textContent;
                btn.textContent = 'Copied!';
                setTimeout(() => {
                    btn.textContent = orig;
                }, 1600);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(markCopied).catch(() => fallbackCopy(text, markCopied));
            } else {
                fallbackCopy(text, markCopied);
            }
        }

        let changed = false;
        document.querySelectorAll('tr[data-sport-id]').forEach((row) => {
            const id = row.dataset.sportId;
            const newCode = (row.dataset.newCode || '').trim();
            if (newCode) {
                saved[id] = newCode;
                changed = true;
            }

            const code = saved[id] || '';
            const box = row.querySelector('.cm-row-code');
            const pill = row.querySelector('.cm-code-pill');
            const btn = row.querySelector('.cm-copy-btn');

            if (code && box && pill && btn) {
                pill.textContent = code;
                box.hidden = false;
                btn.addEventListener('click', () => copyText(code, btn));
            }
        });

        if (changed) {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(saved));
            } catch (e) {}
        }
    })();
</script>

<?= view('partials/foot') ?>