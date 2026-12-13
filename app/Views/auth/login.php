<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CampusMatch — Login Portal</title>
    <link rel="stylesheet" href="/assets/css/campusmatch.css">
</head>

<body>
    <header class="topbar">
        <strong>CampusMatch Portal</strong>
        <nav><a href="/">Public Scoreboard</a></nav>
    </header>

    <main class="container">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="card" style="border-color:#b91c1c;color:#b91c1c;">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <div class="grid-2">
            <section class="card">
                <h2>Event Coordinator Sign-In</h2>
                <p style="color:var(--muted);">Sign in with your authorized <strong>@gmail.com</strong> Google account.</p>
                <a href="/auth/google"><button type="button">Login with Gmail</button></a>
                <?php if (!empty($sandboxEnabled)): ?>
                    <a href="/auth/google?sandbox=1" style="margin-left:8px;">
                        <button type="button" class="secondary">Local Sandbox Login</button>
                    </a>
                <?php endif; ?>
            </section>

            <section class="card">
                <h2>Scorekeeper Access</h2>
                <p style="color:var(--muted);">Enter your 6-character match access code (e.g., <code>SK-8X4M</code>).</p>
                <form action="/auth/scorekeeper" method="post" style="display:flex;gap:8px;">
                    <?= csrf_field() ?>
                    <input type="text" name="access_code" placeholder="SK-XXXX" required style="text-transform:uppercase;">
                    <button type="submit">Enter Console</button>
                </form>
            </section>
        </div>
    </main>
</body>

</html>