<?php require_once(modulePath('admin') . 'partials/header.php'); ?>
</div><!-- Close header.php container for full-screen login -->

<?php
$logo      = config_item('site_logo');
$site_name = config_item('site_name') ?: 'School Admin';
$logo_src  = !empty($logo) ? config_item('media_url') . 'site_settings/' . $logo : '';
?>

<div class="login-page-wrapper lk-split">
    <style>
    /* ---------- Split-screen login layout ---------- */
    .lk-split .login-page-bg { display: none; }
    .lk-split .login-card-container {
        display: block;
        min-height: 100vh;
        padding: 0;
        width: 100%;
    }
    .lk-split .login-card {
        max-width: none;
        width: 100%;
        min-height: 100vh;
        border-radius: 0;
        display: grid;
        grid-template-columns: 1.15fr 1fr;
        background: #fff;
        box-shadow: none;
        overflow: hidden;
    }

    /* ---------- LEFT: branding panel ---------- */
    .lk-brand {
        position: relative;
        background: linear-gradient(135deg, #05264E 0%, #0a3a6b 45%, #0d4a8a 100%);
        color: #fff;
        padding: 48px 56px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
    }
    .lk-brand::before {
        content: '';
        position: absolute;
        top: -30%; right: -20%;
        width: 520px; height: 520px;
        background: radial-gradient(circle, rgba(228,192,31,.16) 0%, transparent 68%);
        pointer-events: none;
    }
    .lk-brand::after {
        content: '';
        position: absolute;
        bottom: -20%; left: -10%;
        width: 420px; height: 420px;
        background: radial-gradient(circle, rgba(228,192,31,.10) 0%, transparent 70%);
        pointer-events: none;
    }
    .lk-brand > * { position: relative; z-index: 2; }

    .lk-brand-top { display: flex; align-items: center; gap: 14px; }
    .lk-brand-logo {
        width: 54px; height: 54px;
        background: #fff;
        border-radius: 14px;
        display: inline-flex; align-items: center; justify-content: center;
        padding: 8px;
        box-shadow: 0 6px 18px rgba(0,0,0,.25);
    }
    .lk-brand-logo img { max-width: 100%; max-height: 100%; object-fit: contain; }
    .lk-brand-logo-fallback {
        font-size: 26px; color: #05264E;
    }
    .lk-brand-name { font-size: 1.05rem; font-weight: 700; line-height: 1.2; color: #fff; }
    .lk-brand-tag {
        font-size: 10.5px; letter-spacing: 2px; text-transform: uppercase;
        color: rgba(228,192,31,.85); margin-top: 3px;
    }

    .lk-brand-hero { margin: auto 0; padding: 20px 0; }
    .lk-hero-badge {
        display: inline-flex; align-items: center; gap: 7px;
        background: rgba(228,192,31,.14);
        border: 1px solid rgba(228,192,31,.35);
        color: #E4C01F;
        padding: 5px 14px;
        border-radius: 999px;
        font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase;
        margin-bottom: 22px;
    }
    .lk-hero-title {
        font-size: 2.35rem;
        font-weight: 800;
        line-height: 1.15;
        margin: 0 0 14px 0;
        color: #fff;
    }
    .lk-hero-title span { color: #E4C01F; }
    .lk-hero-sub {
        font-size: 0.95rem;
        line-height: 1.65;
        color: rgba(255,255,255,.72);
        max-width: 460px;
        margin: 0;
    }

    .lk-features {
        list-style: none;
        padding: 0; margin: 32px 0 0 0;
        display: grid; gap: 14px;
    }
    .lk-features li {
        display: flex; align-items: center; gap: 14px;
        font-size: 0.88rem;
        color: rgba(255,255,255,.85);
    }
    .lk-feat-ico {
        width: 38px; height: 38px; flex-shrink: 0;
        display: inline-flex; align-items: center; justify-content: center;
        background: rgba(228,192,31,.14);
        border: 1px solid rgba(228,192,31,.30);
        color: #E4C01F;
        border-radius: 10px;
        font-size: 15px;
    }
    .lk-feat-txt strong { color: #fff; font-weight: 600; display: block; margin-bottom: 1px; }
    .lk-feat-txt small { color: rgba(255,255,255,.55); font-size: 11.5px; }

    .lk-brand-bottom {
        display: flex; align-items: center; justify-content: space-between;
        padding-top: 22px;
        border-top: 1px solid rgba(255,255,255,.10);
        font-size: 11.5px;
        color: rgba(255,255,255,.5);
    }
    .lk-quote { font-style: italic; letter-spacing: .3px; }
    .lk-quote i { color: #E4C01F; margin-right: 5px; font-style: normal; }

    /* ---------- RIGHT: form panel ---------- */
    .lk-form-panel {
        background: #fff;
        padding: 48px 60px;
        display: flex; flex-direction: column; justify-content: center;
        position: relative;
    }
    .lk-form-head { margin-bottom: 30px; }
    .lk-form-head h2 {
        font-size: 1.7rem; font-weight: 800; color: #05264E;
        margin: 0 0 6px 0;
    }
    .lk-form-head p {
        color: #6b7280; font-size: 0.9rem; margin: 0;
    }
    .lk-form-panel .login-input-group { margin-bottom: 18px; }
    .lk-form-panel .login-input-group input {
        padding: 13px 14px 13px 44px;
        background: #f8fafc;
        border-radius: 10px;
        font-size: 0.9rem;
    }
    .lk-form-panel .login-input-group input:focus { background: #fff; }
    .lk-form-panel .login-btn {
        border-radius: 10px;
        padding: 13px;
        font-size: 0.95rem;
        font-weight: 600;
        margin-top: 6px;
    }
    .lk-form-foot {
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #eef1f5;
        text-align: center;
        font-size: 11.5px;
        color: #94a3b8;
    }
    .lk-form-foot .bi { color: #E4C01F; margin-right: 4px; }

    /* Remove old card logo/footer sections since we redesigned */
    .lk-split .login-logo-section,
    .lk-split .login-card-footer { display: none; }

    /* ---------- Responsive ---------- */
    @media (max-width: 991px) {
        .lk-split .login-card { grid-template-columns: 1fr; min-height: 100vh; }
        .lk-brand { padding: 32px 28px; }
        .lk-brand-hero { padding: 24px 0; }
        .lk-hero-title { font-size: 1.7rem; }
        .lk-features { display: none; }
        .lk-brand-bottom { display: none; }
        .lk-form-panel { padding: 32px 28px; }
    }
    @media (max-width: 575px) {
        .lk-brand { padding: 24px 20px; }
        .lk-form-panel { padding: 24px 20px; }
        .lk-hero-title { font-size: 1.4rem; }
        .lk-hero-sub { font-size: 0.85rem; }
    }
    </style>

    <div class="login-card-container">
        <div class="login-card">

            <!-- ============ LEFT: Branding panel ============ -->
            <aside class="lk-brand">
                <div class="lk-brand-top">
                    <span class="lk-brand-logo">
                        <?php if (!empty($logo_src)) { ?>
                            <img src="<?php echo $logo_src; ?>" alt="<?php echo $site_name; ?>" onerror="this.style.display='none'">
                        <?php } else { ?>
                            <i class="bi bi-mortarboard-fill lk-brand-logo-fallback"></i>
                        <?php } ?>
                    </span>
                    <div>
                        <div class="lk-brand-name"><?php echo htmlspecialchars($site_name); ?></div>
                        <div class="lk-brand-tag">Admin Console</div>
                    </div>
                </div>

                <div class="lk-brand-hero">
                    <span class="lk-hero-badge"><i class="bi bi-shield-lock"></i> Secure Admin Access</span>
                    <h1 class="lk-hero-title">Empowering <span>Education</span>,<br>one login at a time.</h1>
                    <p class="lk-hero-sub">
                        Manage your school's website, content, gallery, events and everything else from one unified dashboard — built for administrators, teachers and coordinators.
                    </p>

                    <ul class="lk-features">
                        <li>
                            <span class="lk-feat-ico"><i class="bi bi-journal-text"></i></span>
                            <span class="lk-feat-txt">
                                <strong>Content Management</strong>
                                <small>Pages, posts, announcements &amp; events</small>
                            </span>
                        </li>
                        <li>
                            <span class="lk-feat-ico"><i class="bi bi-images"></i></span>
                            <span class="lk-feat-txt">
                                <strong>Gallery &amp; Media</strong>
                                <small>Albums, photos &amp; campus stories</small>
                            </span>
                        </li>
                        <li>
                            <span class="lk-feat-ico"><i class="bi bi-people"></i></span>
                            <span class="lk-feat-txt">
                                <strong>Role-based Access</strong>
                                <small>Super Admin, Admin &amp; Staff permissions</small>
                            </span>
                        </li>
                    </ul>
                </div>

                <div class="lk-brand-bottom">
                    <span class="lk-quote"><i class="bi bi-quote"></i>Education is the kindling of a flame.</span>
                    <span>&copy; <?php echo date('Y'); ?></span>
                </div>
            </aside>

            <!-- ============ RIGHT: Login form ============ -->
            <section class="lk-form-panel">
                <div class="lk-form-head">
                    <h2>Welcome back 👋</h2>
                    <p>Sign in with your credentials to continue.</p>
                </div>

                <?php showMessage(); ?>

                <?php
                $aAttributes = array("id" => "form1", "role" => "form");
                echo form_open('', $aAttributes);
                ?>
                <fieldset>
                    <div class="login-input-group">
                        <?php $email = isset($_POST['email']) ? $_POST['email'] : ''; ?>
                        <input placeholder="Email Address" name="email" id="email" type="email" autofocus validate="Required" onkeypress="return submitOnEnter('save', event)" value="<?php echo $email; ?>" />
                        <i class="bi bi-envelope login-input-icon"></i>
                        <div id="error_email" class="error"><?php echo form_error('email') ?></div>
                    </div>

                    <div class="login-input-group">
                        <input placeholder="Password" name="password" id="password" type="password" value="" validate="Required" onkeypress="return submitOnEnter('save', event)">
                        <i class="bi bi-lock login-input-icon"></i>
                        <div id="error_password" class="error"><?php echo form_error('password') ?></div>
                    </div>

                    <input type="hidden" name="submitform" id="submitform" value="submit">
                    <button type="button" onclick="formValidate('form1')" class="login-btn" id="save">
                        <i class="bi bi-box-arrow-in-right"></i>&nbsp; <?php echo lang('Login') ?>
                    </button>
                </fieldset>
                <?php echo form_close(); ?>

                <div class="lk-form-foot">
                    <i class="bi bi-mortarboard"></i> <?php echo htmlspecialchars($site_name); ?> &middot; All Rights Reserved
                </div>
            </section>

        </div>
    </div>
</div>

<div class="container"><!-- Reopen for footer.php to close -->
<?php require_once(modulePath('admin') . 'partials/footer.php'); ?>
