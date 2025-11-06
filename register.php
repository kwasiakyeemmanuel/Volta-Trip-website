<?php
// register.php - attractive registration page with server-side POST handling
$errors = [];
$success = false;
$successMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "pilgrimage_db";
    $con = mysqli_connect($servername, $username, $password, $dbname);
    if (!$con) {
        $errors[] = 'Database connection failed.';
    } else {
        // Collect and sanitize
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $country_code = isset($_POST['countryCode']) ? trim($_POST['countryCode']) : '';
    $local_phone = isset($_POST['localPhone']) ? trim($_POST['localPhone']) : '';
    // Normalize phone: remove non-digit characters and strip leading zeros so local numbers
    // are stored without a leading '0' (country code is stored separately).
    $local_phone = preg_replace('/\D+/', '', $local_phone);
    $local_phone = ltrim($local_phone, '0');
        $age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
        $trip = isset($_POST['trip']) ? trim($_POST['trip']) : '';
        $catholic = isset($_POST['catholic']) ? trim($_POST['catholic']) : '';
        $payment_method = isset($_POST['paymentMethod']) ? trim($_POST['paymentMethod']) : '';

        // Basic validation
        if ($name === '') $errors[] = 'Name is required.';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($local_phone === '' || !preg_match('/^\d{7,15}$/', $local_phone)) $errors[] = 'Valid phone number is required.';
        if ($age < 1) $errors[] = 'Valid age is required.';
        if ($trip === '') $errors[] = 'Meal selection is required.';
        if ($catholic !== 'yes' && $catholic !== 'no') $errors[] = 'Catholic field invalid.';
        if ($payment_method === '') $errors[] = 'Payment method required.';

        if (empty($errors)) {
            $stmt = mysqli_prepare($con, "INSERT INTO users (name, email, country_code, local_phone, age, trip, catholic, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, 'ssssisss', $name, $email, $country_code, $local_phone, $age, $trip, $catholic, $payment_method);
                if (mysqli_stmt_execute($stmt)) {
                    $success = true;
                    $successMessage = '🎉 Congratulations — your registration has been received.';
                } else {
                    $errors[] = 'Database error: ' . mysqli_stmt_error($stmt);
                }
                mysqli_stmt_close($stmt);
            } else {
                $errors[] = 'Database error: ' . mysqli_error($con);
            }
        }
        mysqli_close($con);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Register - St. Gregory Day Trip</title>
    <style>
        :root{
            --accent:#0b5f50;       /* headings */
            --accent-2:#34d399;     /* highlights */
            --card:#ffffff;         /* card base (still used by dark theme) */
            --muted:#475569;        /* muted text */
            /* polished, soft green gradient for page background */
            --bg: linear-gradient(180deg,#f6fffb 0%, #eef9f3 100%);
            --radius:12px;
            --btn-bg: linear-gradient(90deg,#10b981,#059669);
            --btn-color: #fff;
        }

    /* Glass style variables and panels for register page */
    :root{
        --glass-bg: rgba(255,255,255,0.66);
        --glass-bg-dark: rgba(12,12,12,0.5);
        --glass-border: rgba(255,255,255,0.32);
        --glass-border-dark: rgba(255,255,255,0.06);
        --glass-blur: 6px;
    }

    .card, .card-side, .heading-container, .site-footer, .theme-toggle-btn, .back-home-btn {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(var(--glass-blur));
        -webkit-backdrop-filter: blur(var(--glass-blur));
    }
    .dark-theme .card, .dark-theme .card-side, .dark-theme .heading-container, .dark-theme .site-footer { background: var(--glass-bg-dark) !important; border:1px solid var(--glass-border-dark) !important; }

    @media (prefers-reduced-motion: reduce) {
        .card, .card-side, .heading-container { backdrop-filter:none; -webkit-backdrop-filter:none; }
    }
    html,body{height:100%;margin:0;font-family:Inter, system-ui, Arial, sans-serif;background:var(--bg);color:#063627;
        /* Performance optimizations */
        -webkit-overflow-scrolling:touch;
        scroll-behavior:smooth;
        backface-visibility:hidden;
        perspective:1000px;
        /* ensure footer hugs the bottom and no space appears beneath it */
        display:flex;
        flex-direction:column;
        min-height:100vh;
    }

/* Performance optimizations for all elements: avoid forcing every element into a GPU layer */
*,*::before,*::after{
    box-sizing:border-box;
    -webkit-backface-visibility:hidden;
    backface-visibility:hidden;
}

/* Optimize scrolling containers: avoid will-change unless animating */
.wrap,.card,.form-inner{
    /* intentionally left without will-change to reduce GPU layer pressure */
}

/* make the main content grow so footer stays at bottom */
.wrap { flex: 1 1 auto; }

    /* static subtle floating color blobs background (animations removed) */
    body::before{
        content:"";
        position:fixed;
        inset:-10% -10% -10% -10%;
        pointer-events:none;
        z-index:-3;
        background-image:
            radial-gradient(600px 420px at 8% 20%, rgba(16,185,129,0.06), transparent 18%),
            radial-gradient(520px 380px at 85% 80%, rgba(6,182,172,0.05), transparent 14%),
            radial-gradient(420px 320px at 50% 10%, rgba(16,185,129,0.03), transparent 12%);
        /* small blur and moderate opacity but no animation */
        filter: blur(10px);
        opacity: 0.60;
        transform-origin:center;
        will-change: auto;
    }

/* subtle shimmer overlay to give depth (very low opacity) */
body::after{
    content:"";
    position:fixed;inset:0;pointer-events:none;z-index:-2;
    background: linear-gradient(120deg, rgba(255,255,255,0.01), rgba(255,255,255,0));
    /* avoid expensive blending where possible */
    mix-blend-mode: normal;
    will-change: transform;
    transform:translateZ(0);
}

    /* Background video removed — pages use static backgrounds now */
    .wrap{flex:1 1 auto;display:flex;align-items:center;justify-content:center;padding:1rem}
    /* Layout: make the hero span the full width of the card (on top) and the form occupy the columns below */
    .card{width:100%;max-width:920px;background:linear-gradient(180deg,#ffffff,#f1fbf7);border-radius:var(--radius);box-shadow:0 6px 20px rgba(2,6,23,0.06);display:grid;grid-template-columns:1fr 420px;grid-template-rows:auto 1fr;overflow:hidden;position:relative}
    .hero{padding:1.7rem;grid-column:1/-1}
    .logo-heading{display:flex;align-items:center;gap:1rem}
    /* hero text sits in a neat centered container beside the logo */
    .logo-heading > div {
        text-align: center;
        display: inline-block;
        /* colorful pastel gradient for the hero container */
        background: linear-gradient(135deg, #e8f5e9 0%, #fff8e1 50%, #ffe8f0 100%);
        padding: 0.5rem 0.7rem;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.04);
        box-shadow: 0 12px 35px rgba(2,6,23,0.08);
        max-width: min(720px, 100%);
        color: #07320f; /* slightly stronger text color to keep contrast */
    }
    .site-logo{width:84px;height:auto;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.12)}
        .hero h1{margin:0 0 0.5rem 0;color:var(--accent);font-size:1.9rem;line-height:1.08}
        .hero p{margin:0 0 1rem 0;color:var(--muted);font-size:0.98rem}
        .features{display:flex;gap:0.75rem;margin-top:1rem}
        .feature{background:linear-gradient(90deg,#f1f8f9,#f9fff6);padding:0.6rem 0.8rem;border-radius:10px;font-size:0.9rem;color:#234;box-shadow:0 4px 14px rgba(44,95,45,0.04)}
        form{padding:1rem;background:linear-gradient(180deg,#ffffff,#f8fff8);}
        .form-inner{display:flex;flex-direction:column;gap:0.7rem}
        label{font-weight:600;font-size:0.9rem;color:#134}
        input[type=text],input[type=email],input[type=tel],input[type=number],select{width:100%;padding:0.6rem;border-radius:8px;border:1px solid #e6eef0;background:transparent}
    .row{display:flex;gap:1rem;align-items:flex-start}
    .row .col{flex:1}
    /* specific row for meal+age: larger gap between the two fields */
    .meal-row{gap:2.4rem}
    /* larger gap variant used specifically for Age + Meal row */
    .meal-row-large{gap:3.2rem}
    /* make age column narrower and meal preference larger */
    .col-age{flex:0 0 120px;max-width:140px}
    .col-trip{flex:1}
    /* payment column: keep the payment select shorter on wide screens */
    .col-payment{flex:0 0 260px;max-width:280px}
    /* right-side image card inside the .card (column 2) */
    .card-side{grid-column:2/3;grid-row:2/3;padding:1rem;background:linear-gradient(180deg,#ffffff,#f6fff6);border-radius:12px;border:1px solid rgba(0,0,0,0.04);box-shadow:0 10px 30px rgba(2,6,23,0.06);display:flex;flex-direction:column;gap:0.8rem;align-items:stretch}
    /* show full image details: don't crop; allow reasonable max height and preserve aspect ratio */
    .card-side .side-image{width:100%;height:auto;max-height:360px;object-fit:contain;border-radius:10px;background:#f3f6f3;display:block}
    .card-side .side-image-link{display:block;overflow:hidden;border-radius:18px;background:var(--card);padding:6px;box-shadow:0 6px 20px rgba(2,6,23,0.06)}
    .card-side .side-image-link:hover{box-shadow:0 10px 28px rgba(2,6,23,0.08)}
    .card-side .side-image{border-radius:14px}
    .card-side .side-copy{padding:0 0.25rem}
    .card-side h4{margin:0;color:var(--accent);font-size:1.05rem}
    .card-side p{margin:0;color:var(--muted);font-size:0.95rem}

    @media (max-width:980px){
        /* stack the side card under the form on small screens */
        .card-side{grid-column:1/-1;grid-row:auto;order:3}
    }

    /* Responsive typography and images */
    html{font-size:16px}
    body{font-size:clamp(14px,1.2vw,16px)}
    h1{font-size:clamp(1.4rem,3.4vw,2rem)}
    .card, .card-side{max-width:100%}
    img{max-width:100%;height:auto;display:block}

    @media (max-width:520px){
        .card{padding:0.6rem}
        .card-side .side-image{max-height:220px}
    }

    /* Dark-mode tweaks for animated background and dialogs */
    body.dark-theme::before{
        /* reduce blur/opacity in dark mode too to cut paint cost */
        filter: blur(10px) brightness(0.5) saturate(0.6);
        opacity:0.45;
    }
    body.dark-theme::after{
        background: linear-gradient(120deg, rgba(0,0,0,0.18), rgba(0,0,0,0.06));
        mix-blend-mode:normal;
    }
    .dark-theme [role="dialog"]{
        background: #121212 !important;
        color: #dfeee0 !important;
        box-shadow: 0 8px 36px rgba(0,0,0,0.6) !important;
        border-color: rgba(255,255,255,0.03) !important;
    }
    .dark-theme .site-footer,
    .dark-theme .card,
    .dark-theme .card-side {
        background: linear-gradient(180deg,#0f1216,#07100b) !important;
        color: #dfeee0 !important;
    }

    /* Reduced-motion preference handled; no animations present */
    @media (prefers-reduced-motion: reduce) {
        /* no-op: animations removed globally */
    }

    body.dark-theme .card-side{background:linear-gradient(180deg,#0b1110,#07100b);border-color:rgba(255,255,255,0.03)}
    body.dark-theme .card-side .side-image-link{background:var(--card);box-shadow:0 10px 30px rgba(0,0,0,0.6)}
        .actions{display:flex;gap:0.5rem;align-items:center}
    .btn-primary{background:var(--btn-bg);color:var(--btn-color);padding:0.8rem 1rem;border-radius:10px;border:none;cursor:pointer;font-weight:700}
        .btn-ghost{background:transparent;border:1px solid #dfeee2;padding:0.7rem;border-radius:10px;cursor:pointer}
    /* inline TnC link style (used beside checkbox) */
    .tnc-link{color:var(--accent);text-decoration:underline;font-weight:700;background:transparent;border:none;padding:0;cursor:pointer}
    body.dark-theme .tnc-link{color:#cdeec6}
        .footnote{font-size:0.85rem;color:var(--muted)}
        .field-warning{color:#b91c1c;font-size:0.85rem;margin-top:0.25rem}
        .success-modal-backdrop{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:4000;align-items:center;justify-content:center}
        .success-modal{background:var(--card);padding:1.5rem;border-radius:12px;max-width:460px;text-align:center}
        .celebrate-icon{width:72px;height:72px;margin:0 auto 0.6rem auto;color:var(--accent-2);display:flex;align-items:center;justify-content:center}
        .celebrate-icon svg{width:72px;height:72px}
        /* Celebrate animation removed: use static icon */
        .celebrate-icon{ /* no animation */ }
        .theme-toggle-btn{position:fixed;top:1rem;right:1rem;width:44px;height:44px;border-radius:50%;border:none;background:var(--card);box-shadow:0 6px 18px rgba(0,0,0,0.08);display:flex;align-items:center;justify-content:center;cursor:pointer}
    
        /* Back-to-home fixed button (top-left) */
        .back-home-btn{
            position:fixed;
            top:1rem;
            left:1rem;
            z-index:4600;
            display:inline-flex;
            align-items:center;
            gap:0.5rem;
            padding:0.45rem 0.8rem;
            border-radius:8px;
            background: rgba(255,255,255,0.9);
            color: var(--accent);
            border:1px solid rgba(0,0,0,0.06);
            text-decoration:none;
            box-shadow:0 6px 18px rgba(0,0,0,0.08);
            font-weight:600;
        }
        .back-home-btn:focus{outline:3px solid rgba(134,196,138,0.18);}

            /* Payment details styling */
            .payment-details { display:flex;flex-direction:column;gap:0.45rem;font-size:0.95rem }
            .payment-details .acct-row{display:flex;gap:0.6rem;align-items:center}
            .payment-details .acct-label{font-weight:700;color:var(--accent)}
            .payment-details .acct-number{font-family:monospace;background:rgba(0,0,0,0.03);padding:0.25rem 0.45rem;border-radius:6px}
            .copy-btn{background:transparent;border:1px solid rgba(0,0,0,0.06);padding:0.3rem 0.5rem;border-radius:8px;cursor:pointer;font-weight:600}
        /* reduced-motion rule removed (no transitions/animations remain) */

        /* Compact site footer */
        .site-footer{
            width:100%;
            background:linear-gradient(90deg, rgba(6,95,80,0.06), rgba(12,107,92,0.03));
            border-top:2px solid rgba(11,95,80,0.10);
            padding:0.28rem 0.6rem;
            color:var(--muted);
            margin-top:0.5rem;
        }
        .site-footer .footer-inner{max-width:1100px;margin:0 auto;display:flex;gap:0.6rem;align-items:flex-start;justify-content:space-between}
        .site-footer .brand{display:flex;gap:0.5rem;align-items:center}
        .site-footer .brand img{width:40px;height:auto;border-radius:6px}
        .site-footer .links{display:flex;flex-direction:column;gap:0.25rem}
        .site-footer a{color:var(--accent);text-decoration:none;font-weight:700}
        .site-footer .contacts{font-size:0.82rem;color:var(--muted)}
        .site-footer .small{font-size:0.72rem;color:var(--muted);opacity:0.9;margin-top:0.2rem}
        @media (max-width:720px){ .site-footer .footer-inner{flex-direction:column;align-items:center;text-align:center} .site-footer{padding:0.5rem 0.6rem} }

    /* Social icons for footer (compact) */
    .site-footer .socials{display:flex;gap:0.4rem;align-items:center}
    .site-footer .social-link{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:6px;background:transparent;border:1px solid rgba(6,95,80,0.06);color:var(--accent);text-decoration:none}
    .site-footer .social-link svg{width:14px;height:14px;display:block}
    .site-footer .social-link:focus{outline:3px solid rgba(52,211,153,0.14)}
    .site-footer .social-link:hover{background:rgba(6,95,80,0.03)}
    .dark-theme .site-footer .social-link{border-color:rgba(255,255,255,0.04);color:#cfeadf}
    /* footer-bottom block centers the social icons at the base of the footer */
    .site-footer .footer-bottom{margin-top:0.12rem;text-align:center}
    .site-footer .footer-bottom .socials{justify-content:center}
    .site-footer .social-img{width:16px;height:16px;object-fit:contain;border-radius:4px;display:block}

        @media (max-width:480px){
            .back-home-btn{top:0.6rem;left:0.6rem;padding:0.4rem 0.6rem;font-size:0.95rem}
        }
        .server-errors{background:#fff4f4;border:1px solid #f5c2c7;color:#7f1d1d;padding:0.8rem;border-radius:8px;margin-bottom:1rem}
        @media (max-width:980px){
            /* On narrow screens keep hero on top and form below */
            .card{grid-template-columns:1fr;grid-template-rows:auto 1fr;}
            .hero{order:1}
            form{order:2}
        }
        @media (max-width:520px){
            .logo-heading{flex-direction:column;gap:0.6rem}
            .logo-heading > div{padding:0.7rem 0.9rem;border-radius:12px}
            .hero h1{font-size:1.4rem}
            .site-logo{width:72px}
        }
        /* card-info removed: features and contact moved/removed per request */
    /* Dark theme adjustments (apply to whole page) - copied from index.php for parity */
    .dark-theme {
        background-color: #181818;
        color: #e0e0e0;
    }

    .dark-theme h1,
    .dark-theme h2,
    .dark-theme h3,
    .dark-theme h4 {
        color: #4caf50;
    }

    .dark-theme p,
    .dark-theme label,
    .dark-theme li,
    .dark-theme .sites-title,
    .dark-theme .footer-inner,
    .dark-theme .footer-links a {
        color: #e0e0e0;
    }

    .dark-theme .container,
    .dark-theme .form-section,
    .dark-theme .left-col {
        background-color: #222;
    }

    .dark-theme input,
    .dark-theme select {
        background-color: #222;
        color: #e0e0e0;
        border: 1px solid #555;
    }

    .dark-theme .card {
        background-color: #232323;
        border-color: #444;
        color: #e0e0e0;
    }

    /* Ensure the form container and wrapping areas are dark in dark mode
       (overrides the form's light gradient) */
    .dark-theme .wrap,
    .dark-theme .card,
    .dark-theme form,
    .dark-theme .form-inner {
        background: linear-gradient(180deg,#121212,#0b0b0b) !important;
        color: #e0e0e0 !important;
    }

    /* Also ensure action areas and any direct card children are dark so buttons and small containers match */
    .dark-theme .actions,
    .dark-theme .card > * {
        background: transparent !important;
        color: #e0e0e0 !important;
    }
    /* If any small inline boxes exist inside the card, make them dark too */
    .dark-theme .card .side-copy,
    .dark-theme .card .side-image-link,
    .dark-theme .card .server-errors {
        background: transparent !important;
        color: #e0e0e0 !important;
    }

    .dark-theme .btn {
        background-color: #4caf50;
        color: #fff;
    }

    .dark-theme .btn-secondary {
        background-color: #333;
        color: #e0e0e0;
    }

    .dark-theme .btn-toggle {
        background-color: #232323;
        border-color: #4caf50;
        color: #4caf50;
    }

    .dark-theme .btn:hover,
    .dark-theme .btn-secondary:hover,
    .dark-theme .btn-toggle:hover,
    .dark-theme .link-button:hover,
    .dark-theme .close-success-btn:hover {
    background-color: #388e3c;
    color: #fff;
}

    .dark-theme .link-button {
        background-color: #232323;
        color: #4caf50;
    }

    .dark-theme footer {
        background-color: #222;
        color: #e0e0e0;
    }

    .dark-theme .footer-links a {
        color: #4caf50;
    }

    /* Global dark-mode overrides to ensure the entire page (including pseudo-elements and inline-styled dialogs) goes dark */
    html.dark-theme,
    body.dark-theme {
        background: linear-gradient(180deg,#070707 0%, #0f0f0f 100%) !important;
        color: #e6f4ea !important;
    }
    body.dark-theme::before{
        /* darken and reduce saturation of the floating blobs globally (reduced for perf) */
        filter: blur(10px) brightness(0.35) saturate(0.4) !important;
        opacity:0.38 !important;
    }
    body.dark-theme::after{
        background: linear-gradient(120deg, rgba(0,0,0,0.45), rgba(0,0,0,0.3)) !important;
        mix-blend-mode: normal !important;
    }
    .dark-theme [role="dialog"], .dark-theme .tnc-modal, .dark-theme .success-modal, .dark-theme .card, .dark-theme .card-side, .dark-theme .site-footer, .dark-theme .heading-container {
        background: #121212 !important;
        color: #e0e0e0 !important;
        border-color: rgba(255,255,255,0.03) !important;
        box-shadow: 0 8px 36px rgba(0,0,0,0.6) !important;
    }
    .dark-theme a { color: #80e6b3 !important; }
    .dark-theme .social-img { filter: saturate(0.6) brightness(0.9) !important; }
    /* Ensure the hero's inner container (logo-heading > div) goes dark too */
    .dark-theme .logo-heading > div {
        background: linear-gradient(135deg, rgba(8,14,10,0.55) 0%, rgba(18,28,20,0.55) 100%) !important;
        box-shadow: 0 6px 26px rgba(0,0,0,0.7) !important;
        color: #dff3dd !important;
        border: 1px solid rgba(255,255,255,0.03) !important;
    }
    /* Make the clear/ghost button visible in dark mode */
    .dark-theme .btn-ghost {
        background: transparent !important;
        border-color: #4caf50 !important;
        color: #4caf50 !important;
    }
    .dark-theme .btn-ghost:hover {
        background: rgba(76,175,80,0.12) !important;
        color: #ffffff !important;
    }

    /* Make the theme toggle (moon) visually orange in dark mode */
    .dark-theme .theme-toggle-btn {
        background: #2a2a2a !important;
        color: #ff9800 !important;
    }
    .dark-theme .theme-toggle-btn svg,
    .dark-theme .theme-toggle-btn svg path,
    .dark-theme .theme-toggle-btn svg circle {
        fill: #ff9800 !important;
        color: #ff9800 !important;
    }
    /* Make the back-to-home fixed button dark in dark mode */
    .dark-theme .back-home-btn {
        background: linear-gradient(180deg, rgba(8,12,10,0.65), rgba(12,18,12,0.6)) !important;
        color: #e6f4ea !important;
        border: 1px solid rgba(255,255,255,0.04) !important;
        box-shadow: 0 8px 28px rgba(0,0,0,0.6) !important;
    }
    .dark-theme .back-home-btn:hover{
        background: rgba(76,175,80,0.10) !important;
        color: #ffffff !important;
    }
    .dark-theme .back-home-btn:focus{outline:3px solid rgba(76,175,80,0.18) !important}
    </style>
</head>
<body>
    <!-- Background video removed per request -->
    <a href="index.php" class="back-home-btn" aria-label="Back to home">&larr; Home</a>
    <button id="theme-toggle" class="theme-toggle-btn" aria-pressed="false" aria-label="Switch theme" title="Toggle theme">
        <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    <div class="wrap">
        <div class="card">
            <div class="hero">
                <div class="logo-heading" style="justify-content:center;">
                    <img src="Church's Logo.jpg" alt="St. Gregory Church logo" class="site-logo" loading="lazy" />
                    <div>
                        <h1>Join Our Trip To Volta — Register for a Day of Adventure</h1>
                        <p>Reserve your spot for a one-day outing hosted by St. Gregory The Great Catholic Chaplaincy. This trip is recreational. Expect scenic views, friendly company and plenty of chances to explore and take photos.</p>
                    </div>
                </div>
            </div>

            <!-- Back to home button is rendered as a fixed top-left control (see CSS) -->

            <form id="registration-form" class="form" method="post" novalidate>
                <div class="form-inner">

                    <?php if (!empty($errors)): ?>
                        <div class="server-errors" role="alert">
                            <strong>We couldn't process your registration:</strong>
                            <ul>
                                <?php foreach ($errors as $err): ?>
                                    <li><?php echo htmlspecialchars($err); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="row meal-row">
                        <div class="col">
                            <label for="name"><strong>Full name:</strong></label>
                            <input id="name" name="name" type="text" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" />
                            <div id="name-warning" class="field-warning" aria-live="polite"></div>
                        </div>
                        <div class="col">
                            <label for="email"><strong>Email:</strong></label>
                            <input id="email" name="email" type="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" />
                            <div id="email-caps-warning" class="field-warning" aria-live="polite"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <label for="country-code"><strong>Country Code:</strong></label>
                            <select id="country-code" name="countryCode" required>
                                <option value="+233" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+233')? 'selected':''; ?>>Ghana (+233)</option>
                                <option value="+1" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+1')? 'selected':''; ?>>United States/Canada (+1)</option>
                                <option value="+44" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+44')? 'selected':''; ?>>United Kingdom (+44)</option>
                                <option value="+234" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+234')? 'selected':''; ?>>Nigeria (+234)</option>
                                <option value="+91" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+91')? 'selected':''; ?>>India (+91)</option>
                                <option value="+255" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+255')? 'selected':''; ?>>Tanzania (+255)</option>
                                <option value="+254" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+254')? 'selected':''; ?>>Kenya (+254)</option>
                                <option value="+256" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+256')? 'selected':''; ?>>Uganda (+256)</option>
                                <option value="+60" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+60')? 'selected':''; ?>>Malaysia (+60)</option>
                                <option value="+61" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+61')? 'selected':''; ?>>Australia (+61)</option>
                                <option value="+81" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+81')? 'selected':''; ?>>Japan (+81)</option>
                                <option value="+86" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+86')? 'selected':''; ?>>China (+86)</option>
                                <option value="+82" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+82')? 'selected':''; ?>>South Korea (+82)</option>
                                <option value="+65" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+65')? 'selected':''; ?>>Singapore (+65)</option>
                                <option value="+66" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+66')? 'selected':''; ?>>Thailand (+66)</option>
                                <option value="+27" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+27')? 'selected':''; ?>>South Africa (+27)</option>
                                <option value="+254" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+254')? 'selected':''; ?>>Kenya (+254)</option>
                                <option value="+256" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+256')? 'selected':''; ?>>Uganda (+256)</option>
                                <option value="+60" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+60')? 'selected':''; ?>>Malaysia (+60)</option>
                                <option value="+261" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+261')? 'selected':''; ?>>Madagascar (+261)</option>
                                <option value="+262" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+262')? 'selected':''; ?>>Réunion (+262)</option>
                                <option value="+263" <?php echo (isset($_POST['countryCode']) && $_POST['countryCode']=='+263')? 'selected':''; ?>>Zimbabwe (+263)</option>
                            </select>
                        </div>
                        <div class="col">
                            <label for="local-phone"><strong>Phone Number:</strong></label>
                            <input id="local-phone" name="localPhone" type="tel" inputmode="tel" maxlength="09" placeholder="1234567890" required value="<?php echo isset($_POST['localPhone']) ? htmlspecialchars($_POST['localPhone']) : ''; ?>" />
                            <div id="phone-warning" class="field-warning" aria-live="polite"></div>
                        </div>
                    </div>

                    <div class="row meal-row-large">
                        <div class="col col-age">
                            <label for="age"><strong>Age:</strong></label>
                            <input id="age" name="age" type="number" min="1" max="120" required value="<?php echo isset($_POST['age']) ? htmlspecialchars($_POST['age']) : ''; ?>" />
                            <div id="age-warning" class="field-warning" aria-live="polite"></div>
                        </div>
                        <div class="col col-trip">
                            <label for="trip"><strong>Meal preference:</strong></label>
                            <select id="trip" name="trip" required>
                                <option value="">Select a meal</option>
                                <option value="Banku And Okro soup" <?php echo (isset($_POST['trip']) && $_POST['trip']=='Banku And Okro soup')? 'selected':''; ?>>Banku And Okro soup</option>
                                <option value="Akpele And Ayoyo Soup" <?php echo (isset($_POST['trip']) && $_POST['trip']=='Akpele And Ayoyo Soup')? 'selected':''; ?>>Akpele And Ayoyo Soup</option>
                                <option value="Jollof Rice And Chicken" <?php echo (isset($_POST['trip']) && $_POST['trip']=='Jollof Rice And Chicken')? 'selected':''; ?>>Jollof Rice And Chicken</option>
                                <option value="Fried Rice And Chicken" <?php echo (isset($_POST['trip']) && $_POST['trip']=='Fried Rice And Chicken')? 'selected':''; ?>>Fried Rice And Chicken</option>
                                <option value="Ampesi And Kontomire Stew" <?php echo (isset($_POST['trip']) && $_POST['trip']=='Ampesi And Kontomire Stew')? 'selected':''; ?>>Ampesi And Kontomire Stew</option>
                                <option value="Fufu And Light Soup With Goat Meat" <?php echo (isset($_POST['trip']) && $_POST['trip']=='Fufu And Light Soup With Goat Meat')? 'selected':''; ?>>Fufu And Light Soup With Goat Meat</option>
                                <option value="Kokonte And Groundnut Soup With Cow Meat" <?php echo (isset($_POST['trip']) && $_POST['trip']=='Kokonte And Groundnut Soup With Cow Meat')? 'selected':''; ?>>Kokonte And Groundnut Soup With Cow Meat</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label><strong>Are you a Catholic student of St. Gregory The Great Catholic Church?</strong></label>
                        <div style="display:flex;gap:1rem;margin-top:0.5rem;">
                            <label><input type="radio" name="catholic" value="yes" required <?php echo (isset($_POST['catholic']) && $_POST['catholic']=='yes')? 'checked':''; ?> /> Yes</label>
                            <label><input type="radio" name="catholic" value="no" <?php echo (isset($_POST['catholic']) && $_POST['catholic']=='no')? 'checked':''; ?> /> No</label>
                        </div>
                    </div>

                    <div class="col-payment">
                        <label for="payment-method"><strong>Payment method:</strong></label>
                        <select id="payment-method" name="paymentMethod" required>
                            <option value="" <?php echo (!isset($_POST['paymentMethod']) || $_POST['paymentMethod']=='')? 'selected':''; ?> data-account-name="" data-account-number="" data-instructions="">Select payment method</option>
                            <option value="momo" <?php echo (isset($_POST['paymentMethod']) && $_POST['paymentMethod']=='momo')? 'selected':''; ?> data-account-name="St. Gregory Church" data-account-number="0244402101" data-instructions="Send Mobile Money to the number above. In the reference include your full name and meal choice.">Mobile Money (MoMo)</option>
                            <option value="telecel" <?php echo (isset($_POST['paymentMethod']) && $_POST['paymentMethod']=='telecel')? 'selected':''; ?> data-account-name="St. Gregory Church" data-account-number="0549446642" data-instructions="Send Telecel Cash to the number above. Use your full name as reference.">Telecel Cash</option>
                            <option value="card" <?php echo (isset($_POST['paymentMethod']) && $_POST['paymentMethod']=='card')? 'selected':''; ?> data-account-name="St. Gregory Church" data-account-number="0123456789 (GCB)" data-instructions="Card payments are accepted at the Chaplaincy Office during office hours. For bank transfer use the account number above.">Debit/Credit Card</option>
                            <option value="cash" <?php echo (isset($_POST['paymentMethod']) && $_POST['paymentMethod']=='cash')? 'selected':''; ?> data-account-name="Pay in person" data-account-number="" data-instructions="Bring cash and pay at the Chaplaincy Office when you arrive or at the organisers' desk on the trip day.">Cash (at Chaplaincy Office)</option>
                        </select>
                        <div id="payment-details" class="footnote" aria-live="polite" style="display:none;margin-top:0.6rem;padding:0.6rem;border-radius:8px;background:rgba(15,118,110,0.04);color:var(--muted)"></div>
                        <div id="payment-warning" class="field-warning" aria-live="polite"></div>

                        <div style="display:flex;gap:0.5rem;align-items:center;margin-top:0.75rem;">
                            <input type="checkbox" id="tnc" name="tnc" required <?php echo isset($_POST['tnc']) ? 'checked' : ''; ?> />
                            <label for="tnc" style="margin:0">I accept the <a href="#" id="tnc-toggle" class="tnc-link" aria-haspopup="dialog" aria-controls="tnc-modal-backdrop">Terms &amp; Conditions</a></label>
                        </div>
                        <div id="tnc-warning" class="field-warning" aria-live="polite"></div>
                    </div>

                    <div class="actions" style="margin-top:0.75rem">
                        <button type="submit" class="btn-primary">Click To Register Now</button>
                        <button type="button" id="clear-btn" class="btn-ghost">Clear</button>
                    </div>

                    <p class="footnote">This trip is hosted by St. Gregory The Great Catholic Chaplaincy and is strictly recreational. By registering you agree to the trip's policies. <a href="#" id="contact-link" style="color:var(--accent);text-decoration:underline;font-weight:700">Contact us</a> if you need assistance.</p>
                </div>
            </form>
            <div class="card-side" aria-hidden="false">
                <a href="WhatsApp Image 2025-10-08 at 10.09.07 PM.jpeg" target="_blank" rel="noopener noreferrer" class="side-image-link" aria-label="Open full-size image in new tab">
                    <img src="WhatsApp Image 2025-10-08 at 10.09.07 PM.jpeg" alt="Volta pilgrimage preview" class="side-image" loading="lazy" />
                </a>
                <div class="side-copy">
                    <h4>A day of scenery, fun and great company</h4>
                    <p>Expect waterfalls, scenic viewpoints, friendly company and plenty of photo opportunities. Bring comfortable shoes, your camera, and a sense of adventure — we can't wait to spend the day with you!</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Terms modal (simple summary) -->
    <div id="tnc-modal-backdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:4500;align-items:center;justify-content:center">
        <div style="background:var(--card);padding:1.2rem;border-radius:10px;max-width:500px;text-align:left">
            <h4 style="margin-top:0;color:var(--accent)">Terms & Conditions</h4>
            <ul>
                <li>Follow organisers' guidance for safety.</li>
                <li>Provide accurate medical and emergency info.</li>
                <li>Organisers may change itinerary for safety.</li>
            </ul>
            <div style="text-align:right;margin-top:0.75rem"><button id="close-tnc-modal" class="btn-ghost">Close</button></div>
        </div>
    </div>
    
        <!-- Site footer (stands out) -->
        <footer class="site-footer" role="contentinfo" aria-label="Site footer">
            <!-- Brand logo and text at top center -->
            <div style="display:flex;align-items:center;justify-content:center;gap:0.5rem;margin-bottom:0.6rem;">
                <img src="Church's Logo.jpg" alt="St. Gregory logo" style="width:56px;height:auto;border-radius:5px;box-shadow:0 2px 8px rgba(0,0,0,0.08);" loading="lazy" />
                <div style="text-align:center;">
                    <div style="font-weight:800;color:var(--accent);font-size:0.95rem;">A Trip To Volta — St. Gregory</div>
                    <div class="small" style="font-size:0.75rem;">A relaxed recreational outing — scenic views, good company, and safe travel.</div>
                </div>
            </div>
            
            <div class="footer-inner">
                <!-- footer links removed per request -->

                <div class="contacts">
                    <div><strong style="color:var(--accent)">Chaplain</strong></div>
                    <div><a href="tel:+233244402101">+233 24 440 2101</a></div>
                    <div><a href="mailto:chaplain@stgregory.org">chaplain@stgregory.org</a></div>
                </div>
            </div>
            <div class="footer-bottom" aria-hidden="false" style="margin-top:0.4rem;text-align:center">
                <div class="socials" aria-label="Follow us">
                    <a class="social-link" href="https://www.tiktok.com/@upsapaxromana?_t=ZM-90v7uNhHPjc&_r=1" target="_blank" rel="noopener noreferrer" aria-label="TikTok — UPSA Pax Romana">
                        <img src="tiktok icon.jpg" alt="TikTok — UPSA Pax Romana" class="social-img" loading="lazy" />
                    </a>
                    <a class="social-link" href="https://www.instagram.com/upsa_paxromana?igsh=Z3lwemRyZWR6bTQ5" target="_blank" rel="noopener noreferrer" aria-label="Instagram — UPSA Pax Romana">
                        <img src="Instagram icon.jpg" alt="Instagram — UPSA Pax Romana" class="social-img" loading="lazy" />
                    </a>
                    <a class="social-link" href="https://whatsapp.com/channel/0029VabAwz8EKyZCJBFfCz0l" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp Channel — Gregorian Wall UPSA">
                        <img src="whatsapp icon.jpg" alt="WhatsApp Channel — Gregorian Wall UPSA" class="social-img" loading="lazy" />
                    </a>
                    <a class="social-link" href="https://www.facebook.com/profile.php?id=61560479502633&mibextid=ZbWKwL" target="_blank" rel="noopener noreferrer" aria-label="Facebook — St. Gregory UPSA">
                        <img src="facebook icon.jpg" alt="Facebook — St. Gregory UPSA" class="social-img" loading="lazy" />
                    </a>
                </div>
                <div class="small" style="margin-top:0.8rem">&copy; <?php echo date('Y'); ?> St. Gregory The Great Catholic Church — All rights reserved.</div>
            </div>
        </footer>

    <script>
    // Theme toggle (with cross-tab sync)
    const themeToggle = document.getElementById('theme-toggle');
    function updateTheme() {
        const isDark = document.body.classList.contains('dark-theme');
        if (themeToggle) themeToggle.setAttribute('aria-pressed', String(isDark));
        if (themeToggle) themeToggle.title = isDark ? 'Switch to light mode' : 'Switch to dark mode';
        if (themeToggle) themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    }
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const now = document.body.classList.toggle('dark-theme');
            document.documentElement.classList.toggle('dark-theme', now);
            localStorage.setItem('theme', now ? 'dark' : 'light');
            updateTheme();
        });
    }
    window.addEventListener('storage', (e) => {
        if (!e.key) return;
        if (e.key === 'theme') {
            if (e.newValue === 'dark') {
                document.body.classList.add('dark-theme');
                document.documentElement.classList.add('dark-theme');
            } else {
                document.body.classList.remove('dark-theme');
                document.documentElement.classList.remove('dark-theme');
            }
            updateTheme();
        }
    });
    document.addEventListener('DOMContentLoaded', () => {
        // If user hasn't set a theme preference yet, default to dark to make the page dark by default.
        const storedTheme = localStorage.getItem('theme');
        if (!storedTheme) {
            document.body.classList.add('dark-theme');
            document.documentElement.classList.add('dark-theme');
            localStorage.setItem('theme', 'dark');
        } else if (storedTheme === 'dark') {
            document.body.classList.add('dark-theme');
            document.documentElement.classList.add('dark-theme');
        }
        updateTheme();
    });

    // Basic client-side validation so user sees quick feedback before server round-trip
    const form = document.getElementById('registration-form');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const ageInput = document.getElementById('age');
    const phoneInput = document.getElementById('local-phone');
    const tncCheckbox = document.getElementById('tnc');
    const clearBtn = document.getElementById('clear-btn');

    const nameWarning = document.getElementById('name-warning');
    const emailCapsWarning = document.getElementById('email-caps-warning');
    const phoneWarning = document.getElementById('phone-warning');
    const ageWarning = document.getElementById('age-warning');
    const tncWarning = document.getElementById('tnc-warning');

    if (nameInput) {

        let _composing = false;
        nameInput.addEventListener('compositionstart', () => { _composing = true; });
        nameInput.addEventListener('compositionend', () => {
            _composing = false;
            // finalize composed text to uppercase
            const val = nameInput.value || '';
            const start = nameInput.selectionStart;
            const end = nameInput.selectionEnd;
            nameInput.value = val.toUpperCase();
            if (typeof start === 'number' && typeof end === 'number') {
                try { nameInput.setSelectionRange(start, end); } catch (e) { /* ignore */ }
            }
        });

        nameInput.addEventListener('input', () => {
            // clear any warning text
            nameWarning.textContent = '';
            if (_composing) return; // don't interfere while composing
            const el = nameInput;
            const val = el.value || '';
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const upper = val.toUpperCase();
            if (upper !== val) {
                el.value = upper;
                // restore selection/caret
                if (typeof start === 'number' && typeof end === 'number') {
                    try { el.setSelectionRange(start, end); } catch (e) { /* ignore */ }
                }
            }
        });
    }
    
    // Email field: block input when CapsLock is on and disallow paste of uppercase text
    if (emailInput) {
        let capsLockActive = false;
        const setEmailCapsWarning = (msg) => {
            emailCapsWarning.textContent = msg || '';
            if (msg) {
                try { emailInput.setAttribute('aria-invalid', 'true'); } catch (e) {}
            } else {
                try { emailInput.removeAttribute('aria-invalid'); } catch (e) {}
            }
        };

        // Keep capsLockActive in sync from keyboard events
        emailInput.addEventListener('keydown', (e) => {
            try {
                if (e.getModifierState && e.getModifierState('CapsLock')) {
                    capsLockActive = true;
                    // if this key is a letter, block it and warn
                    if (/^[a-zA-Z]$/.test(e.key)) {
                        e.preventDefault();
                        setEmailCapsWarning('Caps Lock is on — please turn it off to enter your email.');
                        return;
                    }
                } else {
                    // not active
                    capsLockActive = false;
                    setEmailCapsWarning('');
                }
            } catch (err) {
                // feature detection fallback: do nothing
            }
        });

        emailInput.addEventListener('keyup', (e) => {
            try {
                if (e.getModifierState && !e.getModifierState('CapsLock')) {
                    capsLockActive = false;
                    setEmailCapsWarning('');
                }
            } catch (err) {}
        });

        // Prevent paste of text that contains uppercase letters (user requested no data when CapsLock on)
        emailInput.addEventListener('paste', (e) => {
            const paste = (e.clipboardData || window.clipboardData).getData('text') || '';
            if (paste !== paste.toLowerCase()) {
                e.preventDefault();
                setEmailCapsWarning('Pasted text contains uppercase letters; please paste lowercase email or turn off Caps Lock.');
            }
        });

        // On input we sanitize when CapsLock is not active: convert to lowercase so emails are normalized.
        // If CapsLock is active and uppercase remains, clear the field and warn.
        emailInput.addEventListener('input', () => {
            const val = emailInput.value || '';
            if (val !== val.toLowerCase()) {
                if (capsLockActive) {
                    // remove the value so field doesn't keep uppercase characters
                    emailInput.value = '';
                    setEmailCapsWarning('Caps Lock is on — input cleared. Turn Caps Lock off then re-enter your email in lowercase.');
                } else {
                    // auto-normalize to lowercase when caps lock not active
                    emailInput.value = val.toLowerCase();
                    setEmailCapsWarning('');
                }
            }
        });
    }
    if (phoneInput) {
        // Normalize input as user types: remove non-digits and strip leading zeros.
        // Preserve caret/selection position when we modify the value.
        phoneInput.addEventListener('input', () => {
            const el = phoneInput;
            const raw = el.value || '';
            const selStart = el.selectionStart;
            const selEnd = el.selectionEnd;
            // remove non-digits first
            const digits = raw.replace(/\D/g, '');
            // strip leading zeros
            const trimmed = digits.replace(/^0+/, '');
            const delta = digits.length - trimmed.length; // how many characters removed from start
            if (trimmed !== digits) {
                el.value = trimmed;
                // restore caret, moving it left by delta but not below 0
                const newStart = Math.max(0, (typeof selStart === 'number' ? selStart - delta : 0));
                const newEnd = Math.max(0, (typeof selEnd === 'number' ? selEnd - delta : 0));
                try { el.setSelectionRange(newStart, newEnd); } catch (e) { /* ignore */ }
            } else {
                // no leading zeros removed, just ensure digits-only
                el.value = digits;
                try { if (typeof selStart === 'number' && typeof selEnd === 'number') el.setSelectionRange(selStart, selEnd); } catch (e) { /* ignore */ }
            }
            if (el.value.length > 0 && el.value.length < 7) phoneWarning.textContent = 'Phone looks short'; else phoneWarning.textContent = '';
        });
    }
    if (ageInput) ageInput.addEventListener('input', () => { const age = parseInt(ageInput.value); if (age && age < 18) ageWarning.textContent = 'You must be at least 18'; else ageWarning.textContent = ''; });
    if (clearBtn) clearBtn.addEventListener('click', () => form.reset());

    const tncToggleBtn = document.getElementById('tnc-toggle');
    const tncModalBackdrop = document.getElementById('tnc-modal-backdrop');
    const closeTncModal = document.getElementById('close-tnc-modal');
    if (tncToggleBtn) tncToggleBtn.addEventListener('click', (e) => { if (e && e.preventDefault) e.preventDefault(); if (tncModalBackdrop) tncModalBackdrop.style.display = 'flex'; });
    if (closeTncModal) closeTncModal.addEventListener('click', () => { tncModalBackdrop.style.display = 'none'; });

    // Validate on submit; if invalid, prevent submission and show inline warnings
    if (form) {
        form.addEventListener('submit', (e) => {
            let valid = true;
            if (!tncCheckbox || !tncCheckbox.checked) { tncWarning.textContent = 'You must accept terms'; valid = false; }
            if (!phoneInput || phoneInput.value.length < 7) { phoneWarning.textContent = 'Enter a valid phone'; valid = false; }
            if (phoneInput && phoneInput.value.startsWith('0')) { phoneWarning.textContent = 'Phone should not start with 0'; valid = false; }
            const age = parseInt(ageInput.value);
            if (!age || age < 18) { ageWarning.textContent = 'You must be at least 18'; valid = false; }
            if (!valid) e.preventDefault();
            // otherwise allow natural POST to server
        });
    }

    // Show payment account details when user selects a payment method
    const paymentSelect = document.getElementById('payment-method');
    const paymentDetails = document.getElementById('payment-details');
    function renderPaymentDetails(){
        if (!paymentSelect || !paymentDetails) return;
        const opt = paymentSelect.selectedOptions && paymentSelect.selectedOptions[0] ? paymentSelect.selectedOptions[0] : paymentSelect.options[paymentSelect.selectedIndex];
        if (!opt || !opt.value) { paymentDetails.style.display = 'none'; paymentDetails.innerHTML = ''; return; }
        const name = (opt.dataset.accountName || '').trim();
        const number = (opt.dataset.accountNumber || '').trim();
        const instr = (opt.dataset.instructions || '').trim();
        // Build a friendlier, copy-ready layout
        let html = '<div class="payment-details">';
        if (name) html += '<div class="acct-row"><div class="acct-label">Account name:</div><div class="acct-value">' + escapeHtml(name) + '</div></div>';
        if (number) {
            html += '<div class="acct-row"><div class="acct-label">Account / Number:</div><div class="acct-number" id="payment-acct-number">' + escapeHtml(number) + '</div>';
            html += '<button type="button" id="copy-payment-number" class="copy-btn" aria-label="Copy account number">Copy</button></div>';
        }
        if (instr) html += '<div style="margin-top:0.35rem;color:var(--muted)">' + escapeHtml(instr) + '</div>';
        // feedback node for clipboard actions
        html += '<div id="payment-copy-feedback" aria-live="polite" style="color:var(--accent);font-weight:600;margin-top:0.4rem"></div>';
        html += '</div>';
        paymentDetails.innerHTML = html;
        paymentDetails.style.display = 'block';

        // wire up copy button
        const copyBtn = document.getElementById('copy-payment-number');
        const acctNumberNode = document.getElementById('payment-acct-number');
        const copyFeedback = document.getElementById('payment-copy-feedback');
        if (copyBtn && acctNumberNode) {
            copyBtn.addEventListener('click', async () => {
                const text = acctNumberNode.textContent.trim();
                try {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(text);
                    } else {
                        // fallback
                        const ta = document.createElement('textarea');
                        ta.value = text; document.body.appendChild(ta); ta.select(); document.execCommand('copy'); ta.remove();
                    }
                    if (copyFeedback) copyFeedback.textContent = 'Copied!';
                    setTimeout(() => { if (copyFeedback) copyFeedback.textContent = ''; }, 2500);
                } catch (err) {
                    if (copyFeedback) copyFeedback.textContent = 'Copy failed — please copy manually.';
                }
            });
        }
    }

    // small helper to escape text into HTML
    function escapeHtml(s){
        return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    if (paymentSelect) {
        paymentSelect.addEventListener('change', () => {
            // clear any previous warnings and render details
            if (typeof paymentWarning !== 'undefined') paymentWarning.textContent = '';
            renderPaymentDetails();
        });
        // render on load in case a method was preserved from POST
        document.addEventListener('DOMContentLoaded', renderPaymentDetails);
    }

    // Close success modal if server set success
    const successBackdrop = document.getElementById('success-modal-backdrop');
    const closeSuccess = document.getElementById('close-success-modal');
    if (closeSuccess) closeSuccess.addEventListener('click', () => { if (successBackdrop) successBackdrop.style.display = 'none'; window.location.href = 'index.php'; });
    </script>

    <!-- Success Modal -->
    <div id="success-modal-backdrop" class="success-modal-backdrop" style="<?php echo $success ? 'display:flex' : 'display:none'; ?>">
        <div class="success-modal" role="dialog" aria-modal="true" aria-labelledby="success-modal-title" aria-describedby="success-modal-message">
            <div class="celebrate-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" fill="currentColor" opacity="0.12"/><path d="M9 12.5l2 2 4-5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <h3 id="success-modal-title" style="color:var(--accent);margin:0 0 0.5rem 0">🎉Congratulations — you're registered!</h3>
            <p id="success-modal-message" style="margin:0 0 1rem 0"><?php echo htmlspecialchars($successMessage ?: 'Your registration was successful.'); ?></p>
            <p style="margin:0 0 1rem 0;color:var(--muted);font-size:0.95rem">Payment Validates Your Registration To Secure Your Spot!</p>
            <div style="display:flex;gap:0.5rem;justify-content:center">
                <button id="close-success-modal" class="btn-primary"><< Back to Home</button>
            </div>
        </div>
    </div>
    <script>
        // server-side success flag for client behavior
        const serverSuccess = <?php echo $success ? 'true' : 'false'; ?>;
        if (serverSuccess) {
            // focus the close button and auto-redirect after a short pause
            window.addEventListener('load', () => {
                const closeBtn = document.getElementById('close-success-modal');
                const backdrop = document.getElementById('success-modal-backdrop');
                if (closeBtn) {
                    try { closeBtn.focus(); } catch (e) {}
                }
                // auto-redirect after 11 seconds (give user more time to read)
                setTimeout(() => {
                    if (backdrop) backdrop.style.display = 'none';
                    window.location.href = 'index.php';
                }, 11000);
            });
        }
    </script>
    <!-- Contact modal for register page -->
    <div id="contact-modal-backdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:4500;align-items:center;justify-content:center">
        <div role="dialog" aria-modal="true" aria-labelledby="contact-title" style="background:var(--card);padding:1rem;border-radius:10px;max-width:640px;width:94%;box-shadow:0 10px 40px rgba(0,0,0,0.4);">
            <h4 id="contact-title" style="margin-top:0;color:var(--accent)">The Chaplain & The Core</h4>
            <div style="display:flex;flex-direction:column;gap:0.6rem;color:var(--muted)">
                <div>
                    <strong>Chaplain</strong>
                    <div>Rev. Fr. Anthony Afriyie Amponsah</div>
                    <div>Phone: <a href="tel:+233244402101">+233 24 440 2101</a></div>
                    <div>Email: <a href="mailto:chaplain@stgregory.org">chaplain@stgregory.org</a></div>
                </div>
                <div>
                    <strong>President</strong>
                    <div>Ms. Isabella Shamolopo Bukari</div>
                    <div>Phone: <a href="tel:+233244952351">+233 24 495 2351</a></div>
                    <div>Email: <a href="mailto:president@stgregory.org">president@stgregory.org</a></div>
                </div>
                <div>
                    <strong>Vice President</strong>
                    <div>Mr.Appiah Turkson</div>
                    <div>Phone: <a href="tel:+233549446642">+233 54 944 6642</a></div>
                    <div>Email: <a href="mailto:vp@stgregory.org">vp@stgregory.org</a></div>
                </div>
                <div>
                    <strong>Secretary</strong>
                    <div>Ms. Lucia Theodora</div>
                    <div>Phone: <a href="tel:+233240284004">+233 24 028 4004</a></div>
                    <div>Email: <a href="mailto:secretary@stgregory.org">secretary@stgregory.org</a></div>
                </div>
            </div>
            <div style="text-align:right;margin-top:0.75rem"><button id="close-contact" class="btn-ghost">Close</button></div>
        </div>
    </div>
    <script>
    // Contact modal handlers for register.php
    const contactLink = document.getElementById('contact-link');
    const contactBackdrop = document.getElementById('contact-modal-backdrop');
    const closeContact = document.getElementById('close-contact');
    function openContact(){ if(contactBackdrop) contactBackdrop.style.display='flex'; }
    function closeContactModal(){ if(contactBackdrop) contactBackdrop.style.display='none'; }
    if(contactLink) contactLink.addEventListener('click', (e)=>{ e.preventDefault(); openContact(); });
    if(closeContact) closeContact.addEventListener('click', closeContactModal);
    document.addEventListener('keydown', (e)=>{ if(e.key==='Escape'){ closeContactModal(); } });
    </script>