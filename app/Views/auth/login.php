<?= view('partials/head', ['title' => 'Login', 'layout' => 'auth']) ?>
<?php $error = session()->getFlashdata('error') ?? ''; ?>

<style>
    body:has(.cm-login-shell)>header {
        display: none;
    }

    body:has(.cm-login-shell)>.content {
        max-width: none;
        margin: 0;
        padding: 0;
    }

    .cm-login-shell,
    .cm-login-shell * {
        font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif !important;
        box-sizing: border-box;
    }

    .cm-login-shell {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 16px;
        background: transparent;
    }

    .cm-login-card {
        width: 100%;
        max-width: 440px;
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08);
    }

    .cm-form-panel {
        padding: 40px 36px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .cm-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }

    .cm-brand-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .cm-brand-text {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    .cm-brand-text span {
        color: #038b6b;
    }

    .cm-title {
        font-size: 32px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        margin: 0 0 6px;
    }

    .cm-subtitle {
        min-height: 3em;
        line-height: 1.5;
        font-size: 14px;
        color: #64748b;
        margin: 0 0 22px;
    }

    .cm-error {
        margin: 0 0 16px;
        padding: 10px 14px;
        border-radius: 10px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        font-size: 13.5px;
        font-weight: 500;
    }

    /* Sliding pill toggle */
    .cm-login-shell .radio {
        background: #196956;
        border-radius: 50px;
        padding: 5px;
        color: #cfe8df;
        font-weight: 700;
        display: flex;
        align-items: center;
        height: 45px;
        width: 100%;
        font-size: 14px;
        position: relative;
        margin-bottom: 22px;
        box-shadow: inset 0 0 0 2px #cfe3c0;
        transition: background-color 0.5s ease-in-out;
    }

    .cm-login-shell .radio.off {
        background: #eef5ea;
    }

    .cm-login-shell .radio .wrap {
        width: 100%;
        display: grid;
        grid-template-columns: 1fr 1fr;
        align-items: center;
        border-radius: 50px;
        overflow: hidden;
        position: relative;
        height: 40px;
    }

    .cm-login-shell .radio input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .cm-login-shell .radio label {
        margin: 0;
        position: relative;
        z-index: 2;
        cursor: pointer;
        user-select: none;
        text-align: center;
        line-height: 40px;
        transition: color 0.5s ease-in-out;
    }

    .cm-login-shell .radio label[for="cm-role-on"] {
        color: #0f2e25;
    }

    .cm-login-shell .radio label[for="cm-role-off"] {
        color: #d8efe6;
    }

    .cm-login-shell .radio.off label[for="cm-role-on"] {
        color: #556d61;
    }

    .cm-login-shell .radio.off label[for="cm-role-off"] {
        color: #1f2e25;
    }

    /* The pill is wider than one half; .wrap clips the part that hangs outside */
    .cm-login-shell .radio .bar {
        position: absolute;
        top: 0;
        left: -43%;
        height: 40px;
        width: 93%;
        border-radius: 50px;
        background: #ffffff;
        transition:
            left 0.5s ease-in-out,
            background-color 0.5s ease-in-out;
        z-index: 1;
        pointer-events: none;
    }

    .cm-login-shell .radio.off .bar {
        background: #f5c542;
        left: 50%;
    }

    /* Both panes share one grid cell, so card height never changes */
    .cm-panes {
        display: grid;
        overflow: hidden;
        margin: 0 -4px;
    }

    .cm-pane {
        grid-area: 1 / 1;
        min-width: 0;
        padding: 4px;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translate3d(var(--pane-from, -28px), 0, 0);
        will-change: transform, opacity;
        transition:
            opacity 0.28s ease,
            transform 0.46s cubic-bezier(0.22, 1, 0.36, 1),
            visibility 0s linear 0.46s;
    }

    .cm-pane.is-active {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translate3d(0, 0, 0);
        transition:
            opacity 0.3s ease 0.06s,
            transform 0.46s cubic-bezier(0.22, 1, 0.36, 1),
            visibility 0s linear 0s;
    }

    .cm-login-card[data-direction="to-admin"] #cm-pane-admin {
        --pane-from: -28px;
    }

    .cm-login-card[data-direction="to-committee"] #cm-pane-committee {
        --pane-from: 28px;
    }

    .cm-login-card[data-direction="to-admin"] #cm-pane-committee:not(.is-active) {
        --pane-from: 28px;
    }

    .cm-login-card[data-direction="to-committee"] #cm-pane-admin:not(.is-active) {
        --pane-from: -28px;
    }

    .cm-stack {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .cm-btn {
        width: 100%;
        padding: 13px 18px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.18s ease, transform 0.12s ease, box-shadow 0.2s ease;
    }

    .cm-btn:active {
        transform: scale(0.99);
    }

    .cm-btn--primary {
        background: linear-gradient(135deg, #196956, #038b6b);
        color: #ffffff;
        box-shadow: 0 4px 14px rgba(3, 139, 107, 0.25);
    }

    .cm-btn--primary:hover {
        background: linear-gradient(135deg, #145a49, #02755b);
        box-shadow: 0 8px 20px rgba(3, 139, 107, 0.32);
    }

    .cm-btn--yellow {
        background: linear-gradient(135deg, #f7d154, #f5c542);
        color: #1f2e25;
        box-shadow: 0 4px 14px rgba(245, 197, 66, 0.35);
    }

    .cm-btn--yellow:hover {
        background: linear-gradient(135deg, #f3c63b, #e9b62d);
        box-shadow: 0 8px 20px rgba(245, 197, 66, 0.45);
    }

    .cm-field {
        margin-bottom: 16px;
    }

    .cm-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #196956;
        margin-bottom: 6px;
    }

    .cm-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .cm-input-wrap input {
        width: 100%;
        margin: 0;
        padding: 12px 44px 12px 14px;
        background: #f8fcf9;
        border: 1.5px solid #cfe3c0;
        border-radius: 10px;
        font-size: 15px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .cm-input-wrap input:focus {
        background: #ffffff;
        border-color: #038b6b;
        box-shadow: 0 0 0 3px rgba(3, 139, 107, 0.14);
    }

    .cm-eye-btn {
        position: absolute;
        right: 10px;
        background: transparent;
        border: 0;
        color: #196956;
        cursor: pointer;
        padding: 4px;
        display: inline-flex;
        align-items: center;
    }

    .cm-eye-btn:hover {
        color: #b58b10;
    }

    .cm-public-link {
        margin-top: 20px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
        font-weight: 600;
        color: #196956;
        text-decoration: none;
        transition: color 0.18s ease, transform 0.18s ease;
    }

    .cm-public-link:hover {
        color: #b58b10;
        transform: translateX(2px);
    }

    @media (prefers-reduced-motion: reduce) {

        .cm-login-shell .radio,
        .cm-login-shell .radio .bar,
        .cm-login-shell .radio label,
        .cm-pane,
        .cm-btn,
        .cm-public-link {
            transition: none;
            animation: none;
        }
    }

    @media (max-width: 480px) {
        .cm-form-panel {
            padding: 32px 22px;
        }
    }
</style>

<div class="cm-login-shell">
    <div class="cm-login-card" id="cm-login-card" data-direction="to-admin">
        <div class="cm-form-panel">
            <div class="cm-brand">
                <img src="<?= base_url('uploads/CampusMatch_Logo.png') ?>" alt="CampusMatch logo" class="cm-brand-icon">
                <div class="cm-brand-text">Campus<span>Match</span></div>
            </div>

            <h1 class="cm-title">Sign in</h1>
            <p class="cm-subtitle" id="cm-subtitle">Sign in with your authorized <strong>@gmail.com</strong> Google account.</p>

            <?php if ($error !== ''): ?>
                <p class="cm-error error"><?= esc($error) ?></p>
            <?php endif ?>

            <div class="radio" id="cm-role-toggle" aria-label="Sign in role">
                <div class="wrap">
                    <input type="radio" id="cm-role-on" name="cm_role" value="admin" checked />
                    <label for="cm-role-on">Admin</label>

                    <input type="radio" id="cm-role-off" name="cm_role" value="committee" />
                    <label for="cm-role-off">Committee</label>

                    <div class="bar" aria-hidden="true"></div>
                </div>
            </div>

            <div class="cm-panes">
                <section class="cm-pane is-active" id="cm-pane-admin" aria-label="Event Coordinator Sign-In">
                    <div class="cm-stack">
                        <?php if (! empty($google)): ?>
                            <a class="cm-btn cm-btn--primary" href="<?= base_url('auth/google') ?>">Login with Gmail</a>
                        <?php endif ?>
                    </div>
                </section>

                <section class="cm-pane" id="cm-pane-committee" aria-label="Committee Sign-In">
                    <form method="post" action="<?= site_url('committee/login') ?>">
                        <?= csrf_field() ?>
                        <div class="cm-field">
                            <label for="cm-name">Name</label>
                            <div class="cm-input-wrap">
                                <input id="cm-name" type="text" name="name" value="<?= esc(old('name') ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="cm-field">
                            <label for="cm-code">Code</label>
                            <div class="cm-input-wrap">
                                <input id="cm-code" type="password" name="code" required autocomplete="off">
                                <button type="button" class="cm-eye-btn" id="cm-toggle-code" aria-label="Toggle code visibility">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="cm-btn cm-btn--yellow">Login</button>
                    </form>
                </section>
            </div>

            <a class="cm-public-link" href="<?= site_url('/') ?>">
                <span>Go to public view</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</div>

<script>
    (function() {
        const card = document.getElementById('cm-login-card');
        const radioWrap = document.getElementById('cm-role-toggle');
        const radioAdmin = document.getElementById('cm-role-on');
        const radioCommittee = document.getElementById('cm-role-off');
        const paneAdmin = document.getElementById('cm-pane-admin');
        const paneCommittee = document.getElementById('cm-pane-committee');
        const subtitle = document.getElementById('cm-subtitle');
        const codeInput = document.getElementById('cm-code');
        const toggleCode = document.getElementById('cm-toggle-code');

        function setRole(role, animate = true) {
            const isAdmin = role === 'admin';

            if (!animate) {
                radioWrap.style.transition = 'none';
                const bar = radioWrap.querySelector('.bar');
                if (bar) bar.style.transition = 'none';
            }

            radioAdmin.checked = isAdmin;
            radioCommittee.checked = !isAdmin;
            radioWrap.classList.toggle('off', !isAdmin);

            card.setAttribute('data-direction', isAdmin ? 'to-admin' : 'to-committee');
            paneAdmin.classList.toggle('is-active', isAdmin);
            paneCommittee.classList.toggle('is-active', !isAdmin);

            subtitle.innerHTML = isAdmin ?
                'Sign in with your authorized <strong>@gmail.com</strong> Google account.' :
                'Enter your assigned committee name and access code.';

            if (!animate) {
                void radioWrap.offsetWidth; // apply the state before turning transitions back on
                radioWrap.style.transition = '';
                const bar = radioWrap.querySelector('.bar');
                if (bar) bar.style.transition = '';
            }

            try {
                window.localStorage.setItem('cm_login_role', role);
            } catch (e) {}
        }

        radioAdmin.addEventListener('change', () => {
            if (radioAdmin.checked) setRole('admin', true);
        });
        radioCommittee.addEventListener('change', () => {
            if (radioCommittee.checked) setRole('committee', true);
        });

        if (toggleCode && codeInput) {
            toggleCode.addEventListener('click', () => {
                codeInput.type = codeInput.type === 'password' ? 'text' : 'password';
            });
        }

        const hasOldName = <?= json_encode((string) (old('name') ?? '') !== '') ?>;
        let savedRole = null;
        try {
            savedRole = window.localStorage.getItem('cm_login_role');
        } catch (e) {}

        if (hasOldName || savedRole === 'committee') {
            setRole('committee', false);
        } else {
            setRole('admin', false);
        }
    })();
</script>

<?= view('partials/foot') ?>