<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pilgrimage_db";
$con = mysqli_connect($servername, $username, $password, $dbname);
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    country_code VARCHAR(10) NOT NULL,
    local_phone VARCHAR(15) NOT NULL,
    age INT(3) NOT NULL,
    trip VARCHAR(50) NOT NULL,
    catholic ENUM('yes', 'no') NOT NULL,
    payment_method VARCHAR(20) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($con, $sql);
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect input values safely
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $country_code = isset($_POST['countryCode']) ? trim($_POST['countryCode']) : '';
    $local_phone = isset($_POST['localPhone']) ? trim($_POST['localPhone']) : '';
    $age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
    $trip = isset($_POST['trip']) ? trim($_POST['trip']) : '';
    $catholic = isset($_POST['catholic']) ? trim($_POST['catholic']) : '';
    $payment_method = isset($_POST['paymentMethod']) ? trim($_POST['paymentMethod']) : '';

    // Basic server-side validation
    $errors = [];

    /* Make the theme toggle icon orange in dark mode */
    if ($name === '') $errors[] = 'Name is required';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if ($local_phone === '' || !preg_match('/^\d{7,15}$/', $local_phone)) $errors[] = 'Valid phone number is required';
    if ($age < 1) $errors[] = 'Valid age is required';
    if ($trip === '') $errors[] = 'Trip selection is required';
    if ($catholic !== 'yes' && $catholic !== 'no') $errors[] = 'Catholic field invalid';
    if ($payment_method === '') $errors[] = 'Payment method required';

    if (!empty($errors)) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'errors' => $errors]);
        exit;
    }

    // Use prepared statement to avoid SQL injection and return JSON for fetch()
    $stmt = mysqli_prepare($con, "INSERT INTO users (name, email, country_code, local_phone, age, trip, catholic, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ssssisss', $name, $email, $country_code, $local_phone, $age, $trip, $catholic, $payment_method);
        if (mysqli_stmt_execute($stmt)) {
            $response = ['success' => true, 'message' => 'Registration was created successfully'];
        } else {
            $response = ['success' => false, 'message' => 'Database error: ' . mysqli_stmt_error($stmt)];
        }
        mysqli_stmt_close($stmt);
    } else {
        $response = ['success' => false, 'message' => 'Database error: ' . mysqli_error($con)];
    }

    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>St. Gregory's Day Trip — Explore & Enjoy</title>
    <style>
/* Inlined styles from styles.css */
/* Base styles for body, headings, and paragraphs */
body {
    font-family: Inter, system-ui, Arial, sans-serif;
    line-height: 1.6;
    margin: 0;
    padding: 0;
    /* subtle polished green-tinged gradient for a softer, non-white background */
    background: linear-gradient(180deg,#f6fffb 0%, #eef9f3 100%);
    color: #063627; /* deep green for good contrast against the pale background */
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    /* Performance optimizations */
    -webkit-overflow-scrolling:touch;
    scroll-behavior:smooth;
    backface-visibility:hidden;
    perspective:1000px;
    /* ensure footer hugs the bottom and no space appears beneath it */
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}
/* ensure html is full height so body min-height behaves consistently */
html { height: 100%; }

/* Responsive typography and images */
html{font-size:16px}
body{font-size:clamp(14px, 1.2vw, 16px)}
h1{font-size:clamp(1.4rem, 3.4vw, 2.1rem)}
h2{font-size:clamp(1.2rem, 2.6vw, 1.6rem)}
h3{font-size:clamp(1rem, 2.2vw, 1.2rem)}

/* Responsive containers */
.container{max-width:1200px;margin:0 auto;padding:0 1rem;box-sizing:border-box}
.card{max-width:1100px}

/* Images scale to device width */
.hero-image, .site-thumb, .side-image, .social-img, .site-logo{max-width:100%;height:auto;display:block}

@media (max-width:720px){
    .topbar{height:52px;padding:0 10px}
    .admin-btn{padding:6px 8px;font-size:0.9rem}
    .site-logo{width:56px}
}

/* Top navigation bar (fixed) */
.topbar{position:fixed;top:0;left:0;right:0;height:48px;display:flex;align-items:center;justify-content:space-between;padding:0 12px;background:rgba(255,255,255,0.88);backdrop-filter:blur(4px);box-shadow:0 2px 6px rgba(0,0,0,0.06);z-index:1000}
.topbar .brand{display:flex;align-items:center;gap:0.6rem}
.topbar .brand .logo{width:34px;height:auto;border-radius:6px}
.topbar .nav-actions{display:flex;gap:8px;align-items:center}
.admin-btn{background:var(--btn-bg);color:var(--btn-color);padding:8px 10px;border-radius:8px;text-decoration:none;font-weight:700;display:inline-flex;align-items:center;gap:0.5rem}
.topbar a.admin-btn{box-shadow:0 4px 12px rgba(16,185,129,0.08)}
.dark-theme .topbar{background:rgba(18,18,18,0.88);color:#dfeee0}


/* Performance optimizations for all elements: avoid promoting every element to a GPU layer */
*,*::before,*::after{
    box-sizing:border-box;
    -webkit-backface-visibility:hidden;
    backface-visibility:hidden;
}

/* Optimize scrolling containers: avoid will-change unless animating */
.container,.hero,.features,.card{
    /* intentionally avoid will-change here to reduce GPU layer pressure */
}

/* make the main content grow so the footer stays at the bottom */
.container { flex: 1 1 auto; }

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

/* Theme palette (fresh, inviting greens + teal accents) */
:root{
    --brand:#0f766e;        /* primary brand teal */
    --accent:#0b5f50;       /* headings */
    --accent-2:#34d399;     /* highlights / buttons */
    --muted:#4b5563;        /* secondary text */
    --card-bg:linear-gradient(180deg,#ffffff,#f1fbf7);
    --header-gradient:linear-gradient(90deg,#d1fae5 0%, #e6fffa 100%);
    --btn-bg:linear-gradient(90deg,#10b981,#059669);
    --btn-color:#ffffff;
    /* video variables (left for compatibility if present elsewhere) */
    --video-opacity:0.56;--video-tint:rgba(20,34,38,0.14);--video-blend:multiply
}
/* Glassmorphism variables */
:root{
    --glass-bg: rgba(255,255,255,0.62);
    --glass-bg-dark: rgba(18,18,18,0.48);
    --glass-border: rgba(255,255,255,0.35);
    --glass-border-dark: rgba(255,255,255,0.06);
    --glass-blur: 6px;
}
.bg-video-container{position:fixed;inset:0;overflow:hidden;z-index:-2;pointer-events:none}
.bg-video-container video{position:absolute;top:50%;left:50%;min-width:100%;min-height:100%;width:auto;height:auto;transform:translate(-50%,-50%);object-fit:cover;filter:brightness(0.62) saturate(1.02);opacity:var(--video-opacity);mix-blend-mode:var(--video-blend);}
.bg-video-overlay{position:fixed;inset:0;z-index:-1;background:linear-gradient(rgba(255,255,255,0.04),rgba(0,0,0,0.04));pointer-events:none;mix-blend-mode:normal}

/* Dark-mode adjustments for background video */

/* Respect users who prefer reduced motion: hide video and fallback to poster/background */
@media (prefers-reduced-motion: reduce) {
    .bg-video-container{display:none}
    .bg-video-overlay{background:var(--video-tint)}
}
/* Background video removed — pages use static backgrounds now */

h1, h2, h3, h4 {
    margin: 0 0 1rem 0;
    padding: 0;
}

p {
    margin: 0 0 1rem 0;
}

.container {
    display: flex;
    flex-direction: row;
    gap: 1.2rem;
    max-width: 1400px;
    margin: 0 auto;
    padding: 1.2rem;
}

.left-col {
    flex: 0 0 45%;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-section {
    flex: 1;
    min-width: 0;
}

.hero-image {
    width: 100%;
    height: auto;
    border-radius: 8px;
}

.sites-title {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.sites-beneath-image ul {
    list-style-type: disc;
    padding-left: 1.5rem;
}

.feature-cards {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

 .card {
    background: var(--card-bg);
    border: 1px solid rgba(6,95,77,0.06);
    border-radius: 8px;
    padding: 1rem;
}

.form-group {
    margin-bottom: 1rem;
}

label {
    display: block;
    margin-bottom: 0.5rem;
}

input[type="text"],
input[type="email"],
input[type="text"],
input[type="number"],
select {
    width: 100%;
    padding: 0.5rem;
    border: 1px solid #ccc;
    border-radius: 4px;
}

 .btn {
    background: var(--btn-bg);
    color: var(--btn-color);
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.btn-secondary {
    background-color: #6c757d;
}

.btn-toggle {
    background-color: transparent;
    border: 1px solid #007bff;
    color: #007bff;
}

.btn,
.btn-secondary,
.btn-toggle,
.link-button,
.close-success-btn {
    /* transitions removed to eliminate animations */
}

/* Theme toggle (half-moon) — placed inside the topbar so it doesn't overlap other fixed controls */
.theme-toggle-btn {
    position: relative; /* default inline within the topbar's nav-actions */
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #ffffff;
    color: #2c5f2d; /* icon color */
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    cursor: pointer;
}
.theme-toggle-btn:focus {
    outline: 3px solid rgba(76,175,80,0.25);
}
.dark-theme .theme-toggle-btn {
    background: #2a2a2a;
    color: #ff9800; /* orange moon icon in dark mode */
}

/* Ensure topbar actions line up and keep spacing for Admin + toggle */
.topbar .nav-actions{ display:flex; gap:0.5rem; align-items:center }
.topbar .nav-actions .admin-btn{ order: 1 }
.topbar .nav-actions .theme-toggle-btn{ order: 2 }

/* Wli falls list item: thumbnail beside text */
.site-row {
    display: flex;
    align-items: center;
    gap: 1rem;
}

/* Add small spacing between site list items for better visual separation */
.sites-beneath-image ul li.site-row {
    margin-bottom: 0.9rem;
    padding-bottom: 0.25rem;
}

.site-thumb {
    /* Uniform thumbnail size for all site images */
    width: 200px; /* desktop width */
    height: 150px; /* desktop height */
    object-fit: cover;
    border-radius: 8px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

/* Ensure Wli (first thumbnail) explicitly matches the other thumbnails */
.sites-beneath-image ul li.site-row:first-of-type .site-thumb {
    /* Make Wli wider and slightly shorter as requested */
    width: 300px;
    height: 140px;
}

.site-row:hover .site-thumb {
    /* hover transform removed to eliminate animation; keep box-shadow change instantaneous */
    box-shadow: 0 10px 26px rgba(0,0,0,0.14);
}

@media (max-width: 600px) {
    .site-row { flex-direction: column; align-items: flex-start; }
    .site-thumb { width: 100%; height: auto; }
    .sites-beneath-image ul li.site-row:first-of-type .site-thumb { width: 100%; height: auto; }
    .sites-beneath-image ul li.site-row:nth-of-type(2) .site-thumb,
    .sites-beneath-image ul li.site-row:nth-of-type(3) .site-thumb { width: 100%; height: auto; }
    /* ensure stacked items have spacing on small screens too */
    .sites-beneath-image ul li.site-row { margin-bottom: 0.9rem; }
}

.success-modal h3 {
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: #2c5f2d;
}

.success-modal p {
    font-size: 1.1rem;
    margin-bottom: 1rem;
    color: #333;
}

.close-success-btn {
    background-color: #2c5f2d;
    color: white;
    border: none;
    padding: 0.7rem 1.8rem;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    /* transition removed to eliminate animations */
}

.close-success-btn:hover {
    background-color: #1e4620;
}

.tnc-modal-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    z-index: 2000;
    justify-content: center;
    align-items: center;
}

.tnc-modal {
    background: #fff;
    color: #222;
    padding: 2rem;
    border-radius: 10px;
    max-width: 500px;
    width: 90%;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    text-align: left;
    /* slideIn animation removed */
}

.tnc-modal h4 {
    margin-top: 0;
    color: #2c5f2d;
}

.tnc-modal ul {
    margin: 1rem 0 1.5rem 1.2rem;
    padding: 0;
    color: #333;
}

.close-tnc-btn {
    background-color: #2c5f2d;
    color: #fff;
    border: none;
    padding: 0.6rem 1.8rem;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    /* transition removed to eliminate animations */
}

.close-tnc-btn:hover {
    background-color: #1e4620;
}

.dark-theme .success-modal {
    background: #2a2a2a;
    color: #e0e0e0;
}

.dark-theme .success-modal h3 {
    color: #4caf50;
}

.dark-theme .success-modal p {
    color: #e0e0e0;
}

.dark-theme .tnc-modal {
    background: #232323;
    color: #e0e0e0;
}

.dark-theme .tnc-modal h4 {
    color: #4caf50;
}

.dark-theme .tnc-modal ul {
    color: #e0e0e0;
}

.dark-theme .close-tnc-btn {
    background-color: #388e3c;
    color: #fff;
}

.dark-theme .close-tnc-btn:hover {
    background-color: #2c5f2d;
}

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
.dark-theme [role="dialog"], .dark-theme .tnc-modal, .dark-theme .success-modal, .dark-theme .card, .dark-theme .site-footer, .dark-theme .heading-container {
    background: #121212 !important;
    color: #e0e0e0 !important;
    border-color: rgba(255,255,255,0.03) !important;
    box-shadow: 0 8px 36px rgba(0,0,0,0.6) !important;
}
.dark-theme a { color: #80e6b3 !important; }
.dark-theme .social-img { filter: saturate(0.6) brightness(0.9) !important; }

/* force-dark: utility to make a specific block look like dark-theme regardless of page theme */
.force-dark,
.force-dark [role="dialog"],
.force-dark .tnc-modal,
.force-dark .success-modal,
.force-dark .card,
.force-dark .card-side,
.force-dark .site-footer,
.force-dark .heading-container {
    background: linear-gradient(180deg,#0f1216,#07100b) !important;
    color: #e0e0e0 !important;
    border-color: rgba(11, 6, 6, 0.03) !important;
    box-shadow: 0 8px 36px rgba(0,0,0,0.6) !important;
}
.force-dark a { color: #80e6b3 !important; }
.force-dark h1, .force-dark h2, .force-dark h3, .force-dark h4 { color: #4caf50 !important; }
.force-dark .social-link{ border-color: rgba(255,255,255,0.04) !important; color: #cfeadf !important; }
.force-dark .small, .force-dark .contacts { color: #e0e0e0 !important; }
/* also allow forcing the topbar into dark appearance */
.force-dark .topbar,
.topbar.force-dark{
    background: linear-gradient(180deg,#0f1216,#07100b) !important;
    color: #e0e0e0 !important;
    border-color: rgba(255,255,255,0.03) !important;
    box-shadow: 0 8px 36px rgba(0,0,0,0.6) !important;
}
.force-dark .topbar .brand, .topbar.force-dark .brand{ color: #e0e0e0 !important; }
.force-dark .topbar a, .topbar.force-dark a{ color: #80e6b3 !important; }

.site-footer{width:100%;background:linear-gradient(90deg, rgba(6,95,80,0.06), rgba(12,107,92,0.03));border-top:2px solid rgba(11,95,80,0.10);padding:0.8rem 0.6rem;color:var(--muted);margin-top:0.8rem}
.site-footer{margin-bottom:0;padding-bottom:0}
/* Ensure footer participates in normal flow; increase vertical spacing so footer is taller */
.site-footer{position:relative;width:100%;background:linear-gradient(90deg, rgba(6,95,80,0.06), rgba(12,107,92,0.03));border-top:2px solid rgba(11,95,80,0.10);padding:0.8rem 0.6rem;color:var(--muted);margin-top:0.8rem}
.site-footer .footer-inner{max-width:1100px;margin:0 auto;display:flex;gap:0.6rem;align-items:flex-start;justify-content:space-between}
.site-footer .footer-inner{max-width:1100px;margin:0 auto;display:flex;gap:0.6rem;align-items:flex-start;justify-content:space-between}
.site-footer .brand{display:flex;gap:0.5rem;align-items:center}
.site-footer .brand img{width:40px;height:auto;border-radius:6px}
.site-footer .links{display:flex;flex-direction:column;gap:0.25rem}
.site-footer a{color:var(--accent);text-decoration:none;font-weight:700}
.site-footer .contacts{font-size:0.82rem;color:var(--muted)}
.site-footer .small{font-size:0.72rem;color:var(--muted);opacity:0.9;margin-top:0.4rem}
@media (max-width:720px){ .site-footer .footer-inner{flex-direction:column;align-items:center;text-align:center} .site-footer{padding:0.8rem 0.6rem} }
/* Social icons in footer (compact) */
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

header {
    text-align: center;
    margin: 2rem 0 1.5rem 0;
}

header h1,
header p {
    text-align: center;
}

 .heading-container {
    background: var(--header-gradient);
    border-radius: 12px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.2rem;
    box-shadow: 0 2px 8px rgba(44, 95, 45, 0.07);
    display: inline-block;
}

/* Apply glass look to common panels */
.heading-container, .card, .card-side, .site-footer, .topbar, .theme-toggle-btn, .back-home-btn, .admin-btn {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    backdrop-filter: blur(var(--glass-blur));
    -webkit-backdrop-filter: blur(var(--glass-blur));
}
.dark-theme .heading-container, .dark-theme .card, .dark-theme .card-side, .dark-theme .site-footer, .dark-theme .topbar, .dark-theme .theme-toggle-btn, .dark-theme .back-home-btn, .dark-theme .admin-btn {
    background: var(--glass-bg-dark) !important;
    border: 1px solid var(--glass-border-dark) !important;
}

@media (prefers-reduced-motion: reduce) {
    .heading-container, .card, .card-side, .site-footer, .topbar { backdrop-filter:none; -webkit-backdrop-filter:none; }
}

/* (visual polish removed) */

.heading-container h1,
.heading-container h2,
.heading-container h3,
.heading-container h4 {
    margin: 0;
    padding: 0;
    text-align: center;
}

.logo-heading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
}
    
.site-logo {
    width: 84px;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

/* Use brand color for heading accents */
.heading-container h1,
.heading-container h2,
.heading-container h3,
.heading-container h4 { color: var(--accent); }

@media (max-width: 600px) {
    .logo-heading { flex-direction: column; }
}

.dark-theme .heading-container {
    background: linear-gradient(90deg, #263238 0%, #1b5e20 100%);
    box-shadow: 0 2px 8px rgba(44, 95, 45, 0.18);
}

.dark-theme .heading-container h1,
.dark-theme .heading-container h2,
.dark-theme .heading-container h3,
.dark-theme .heading-container h4 {
    color: #a5d6a7;
}

.payment-details {
    margin-top: 0.5rem;
    font-size: 1rem;
    color: #2c5f2d;
    background: #f9fbe7;
    border-radius: 6px;
    padding: 0.75rem 1rem;
    display: none;
}

.dark-theme .payment-details {
    background: #263238;
    color: #a5d6a7;
}

.payment-info {
    margin-top: 0.75rem;
    padding: 0.75rem 1rem;
    background: #e3f2fd;
    border-radius: 6px;
}

.payment-info label {
    margin-bottom: 0.3rem;
    font-weight: bold;
}

.payment-info input {
    margin-bottom: 0.7rem;
}

.dark-theme .payment-info {
    background: #263238;
    color: #a5d6a7;
}

@media (max-width: 968px) {
    .container {
        flex-direction: column;
    }
    
    .left-col {
        flex: 1;
    }

    /* Dark-mode tweaks for animated background and dialogs */
    body.dark-theme::before{
        /* darken and reduce saturation of the floating blobs (reduced for perf) */
        filter: blur(10px) brightness(0.5) saturate(0.6);
        opacity:0.45;
    }
    body.dark-theme::after{
        background: linear-gradient(120deg, rgba(0,0,0,0.18), rgba(0,0,0,0.06));
        mix-blend-mode:normal;
    }
    /* Ensure inline-styled dialogs and modals are readable in dark mode */
    .dark-theme [role="dialog"]{
        background: #121212 !important;
        color: #dfeee0 !important;
        box-shadow: 0 8px 36px rgba(0,0,0,0.6) !important;
        border-color: rgba(255,255,255,0.03) !important;
    }
    /* darken footer and cards consistently */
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
}

/* Layout-debug styles (activated when URL has ?layout_debug=1) */
.layout-debug .layout-debug-outline-body{outline:2px solid rgba(0,128,0,0.22);}
.layout-debug .layout-debug-outline-container{outline:2px dashed rgba(0,0,255,0.22);}
.layout-debug .layout-debug-outline-footer{outline:3px solid rgba(255,0,0,0.28);}
.layout-debug #layout-debug-overlay{position:fixed;right:12px;top:12px;padding:10px;background:rgba(0,0,0,0.78);color:#fff;z-index:99999;font-size:13px;border-radius:8px;max-width:340px;line-height:1.3}
.layout-debug #layout-debug-overlay button{margin-top:8px;padding:6px 8px;border-radius:5px;background:#fff;color:#000;border:none;cursor:pointer}

/* Ensure dark mode reliably covers the whole page and main containers */
body.dark-theme,
html.dark-theme {
    background: linear-gradient(180deg,#070707 0%, #0f0f0f 100%) !important;
    color: #e6f4ea !important;
}

/* Apply dark glass and readable colors to the primary layout containers */
body.dark-theme .container,
body.dark-theme .left-col,
body.dark-theme .form-section,
body.dark-theme .heading-container,
body.dark-theme .card,
body.dark-theme .card-side,
body.dark-theme .site-footer,
body.dark-theme .topbar,
body.dark-theme .footer-inner {
    background: var(--glass-bg-dark) !important;
    color: #e0e0e0 !important;
    border-color: rgba(255,255,255,0.03) !important;
    box-shadow: 0 6px 20px rgba(0,0,0,0.55) !important;
}

/* Form controls and interactive elements in dark mode */
body.dark-theme input,
body.dark-theme select,
body.dark-theme textarea,
body.dark-theme button,
body.dark-theme .btn,
body.dark-theme .btn-secondary,
body.dark-theme .link-button {
    background-color: #222 !important;
    color: #e0e0e0 !important;
    border-color: #444 !important;
}

/* Links and action colors in dark mode */
body.dark-theme a,
body.dark-theme .nav-actions a,
body.dark-theme .admin-btn,
body.dark-theme .footer-links a {
    color: #80e6b3 !important;
}

/* Theme toggle appearance in dark mode */
body.dark-theme .theme-toggle-btn {
    background: #2a2a2a !important;
    color: #ff9800 !important;
}

/* Ensure modal/backdrop and dialogs are dark-friendly */
body.dark-theme [role="dialog"],
body.dark-theme .tnc-modal,
body.dark-theme .success-modal,
body.dark-theme .card,
body.dark-theme .site-footer,
body.dark-theme .heading-container {
    background: #121212 !important;
    color: #e0e0e0 !important;
    border-color: rgba(255,255,255,0.03) !important;
}

    </style>
<style>
/* Quick safety: ensure no trailing bottom spacing from last child */
body > *:last-child { margin-bottom: 0 !important; padding-bottom: 0 !important; }
html, body { height: 0; }
</style>
</head>
<body>
    <!-- Fixed top nav with Admin button -->
    <div class="topbar force-dark" role="navigation" aria-label="Top navigation">
        <div class="brand">
            <img src="Church's Logo.jpg" alt="logo" class="logo" loading="lazy" />
            <div style="font-weight:700;color:var(--accent);font-size:0.95rem">A Trip To Volta</div>
        </div>
        <div class="nav-actions">
            <a class="admin-btn" href="admin.php" title="Admin">Admin</a>
            <!-- moved theme toggle into the topbar so it doesn't overlap fixed positioning -->
            <button id="theme-toggle" class="theme-toggle-btn" aria-pressed="false" aria-label="Switch to dark mode" title="Toggle dark mode">
                <!-- Half-moon SVG -->
                <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
                    <path id="theme-toggle-icon" fill="currentColor" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Background video removed per request -->
    <header>
            <div class="logo-heading">
            <img src="Church's Logo.jpg" alt="St. Gregory Church logo" class="site-logo" loading="lazy" />
            <div class="heading-container">
                <h1>Join Our Trip To Volta — Explore, Adventure & Enjoy</h1>
                <br>
                <p>Discover waterfalls, peaks and wildlife, meet new people, and make memories.<br>
                    This outing is purely recreational — focused on exploration, photography and having fun.</p>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="left-col">
            <img src="WhatsApp Image 2025-10-08 at 10.09.07 PM.jpeg" alt="Volta image" class="hero-image" loading="lazy" />
            <div class="sites-beneath-image">
                <div class="heading-container">
                    <h3 class="sites-title">Sites we'll visit</h3>
                </div>
                <ul>
                    <li class="site-row">
                        <img src="Wli falls.jpg" alt="Wli (Agumatsa) Waterfalls" class="site-thumb" loading="lazy" />
                        <div class="site-text">Wli (Agumatsa) Waterfalls — the highest waterfall in West Africa</div>
                    </li>
                    <li class="site-row">
                        <img src="Mount Afadjato.jpg" alt="Mount Afadja (Afadjato)" class="site-thumb" loading="lazy" />
                        <div class="site-text">Mount Afadja (Afadjato) — Ghana's highest peak with scenic views</div>
                    </li>
                    <li class="site-row">
                        <img src="Monkey Sanctuary.jpg" alt="Tafi Atome Monkey Sanctuary" class="site-thumb" loading="lazy" />
                        <div class="site-text">Tafi Atome Monkey Sanctuary — community-run wildlife and cultural site</div>
                    </li>
                </ul>
                <!-- feature-cards moved to the right-side form section per user request -->
            </div>
        </div>

        <div class="form-section">
            <div class="trip-info">
                <p>This one-day outing is hosted by St. Gregory The Great Catholic Chaplaincy but is purely recreational. Expect scenic waterfalls, gentle hikes, panoramic viewpoints and friendly company. The focus is exploration, photography and fun.</p>
            </div>

            <!-- moved feature-cards to the right side as requested (placed above the registration CTA) -->
            <div class="feature-cards" style="margin-top:1.25rem;">
                <div class="card">
                    <div class="heading-container">
                        <h4>Trip Highlights</h4>
                    </div>
                    <p>Waterfalls, scenic viewpoints, community trails and photo stops — a friendly, well-paced day of outdoor exploration and relaxation.</p>
                </div>
                <div class="card">
                    <div class="heading-container">
                        <h4>What to Bring</h4>
                    </div>
                    <p>Comfortable shoes, water, a camera or phone for photos, sun protection, a light rain jacket, snacks and any necessary medication.</p>
                </div>
                <div class="card">
                    <div class="heading-container">
                        <h4>Safety & Support</h4>
                    </div>
                    <p>First aid trained leaders will accompany the trip. Emergency contact details and vehicle insurance are in place.</p>
                </div>
            </div>

                <div class="heading-container" style="margin-top:1rem;">
                <h2>Register for the Pilgrimage</h2>
            </div>
            <div class="card" style="padding:1.25rem; margin-top:1rem;">
                <h3 style="margin-top:0;color:var(--accent);">Reserve your spot</h3>
                <p style="color:var(--muted);">🌟 Secure your place for an unforgettable day trip to Volta! Join fellow adventurers for scenic waterfalls, breathtaking views, and memories that will last a lifetime. Limited slots available — don't miss out!</p>
                <div style="margin-top:1rem;display:flex;gap:0.5rem;">
                    <a href="register.php" class="btn" style="text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">Click To Register Now</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating theme toggle removed; toggle now lives inside the topbar nav-actions to avoid overlap -->

    <footer class="site-footer force-dark" role="contentinfo" aria-label="Site footer">
            <div class="footer-inner">
                <div style="display:flex;align-items:center;justify-content:center;gap:0.5rem;margin-bottom:0.2rem;grid-column:1/-1">
                    <img src="Church's Logo.jpg" alt="St. Gregory logo" style="width:40px;height:auto;border-radius:5px;box-shadow:0 2px 8px rgba(0,0,0,0.06);" loading="lazy" />
                    <div style="text-align:center;">
                        <div style="font-weight:800;color:var(--accent);font-size:0.9rem;">A Trip To Volta — St. Gregory</div>
                        <div class="small" style="font-size:0.72rem;">A relaxed recreational outing — scenic views, good company, and safe travel.</div>
                    </div>
                </div>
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
                <div class="small" style="margin-top:0.8rem">&copy; <?php echo date('Y'); ?> St. Gregory The Great — All rights reserved.</div>
            </div>
    </footer>

    <!-- Privacy modal -->
    <div id="privacy-modal-backdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:5000;align-items:center;justify-content:center">
        <div role="dialog" aria-modal="true" aria-labelledby="privacy-title" style="background:#fff;color:#111;padding:1.25rem;border-radius:10px;max-width:680px;width:92%;box-shadow:0 10px 40px rgba(0,0,0,0.4);">
            <h3 id="privacy-title" style="margin-top:0;color:#2c5f2d">Privacy Notice</h3>
            <p style="color:#333;line-height:1.4">We collect the information you submit during registration (name, contact details, age, meal choices and limited trip preferences) in order to manage your participation in the trip. Your data will be used only for trip organisation, emergency contact, and sending confirmations. We do not sell or share personal information with third parties for marketing. We retain registration records for administrative and safety purposes and remove or anonymise personal data when no longer required.</p>
            <p style="color:#333;line-height:1.4"><strong>Security:</strong> We take reasonable steps to protect your information. However, no method of transmission or storage is completely secure — if you have concerns, contact us using the contact details below.</p>
            <p style="color:#333;line-height:1.4"><strong>Your rights:</strong> You may request access, correction or deletion of your registration data by contacting us. For urgent matters, use the phone numbers in the contact panel.</p>
            <div style="text-align:right;margin-top:0.75rem"><button id="close-privacy" class="btn" style="background:#2c5f2d;color:#fff;border:none;padding:0.6rem 0.9rem;border-radius:8px;cursor:pointer">Close</button></div>
        </div>
    </div>

    <!-- Contact modal -->
    <div id="contact-modal-backdrop" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:5000;align-items:center;justify-content:center">
        <div role="dialog" aria-modal="true" aria-labelledby="contact-title" style="background:#fff;color:#111;padding:1rem;border-radius:10px;max-width:640px;width:94%;box-shadow:0 10px 40px rgba(0,0,0,0.4);">
            <h3 id="contact-title" style="margin-top:0;color:#2c5f2d"><strong>The Chaplain & The Core</strong></h3>
            <div style="display:flex;flex-direction:column;gap:0.6rem;color:#333">
                <div>
                    <strong>Chaplain</strong>
                    <div>Rev. Fr. Anthony Afriyie Amonsah</div>
                    <div>Phone: <a href="tel:+233244402101">+233 24 440 2101</a></div>
                    <div>Email: chaplain@stgregory.org</div>
                </div>
                <div>
                    <strong>President</strong>
                    <div>Ms. Isabella Shamolopo Bukari</div>
                    <div>Phone: +233 244952351</div>
                    <div>Email: president@stgregory.org</div>
                </div>
                <div>
                    <strong>Vice President</strong>
                    <div>Mr. Appiah Turkson</div>
                    <div>Phone: +233 549446642</div>
                    <div>Email: vp@stgregory.org</div>
                </div>
                <div>
                    <strong>Secretary</strong>
                    <div>Ms. Lucia Theodora</div>
                    <div>Phone: +233 240284004</div>
                    <div>Email: secretary@stgregory.org</div>
                </div>
            </div>
            <div style="text-align:right;margin-top:0.75rem"><button id="close-contact" class="btn" style="background:#2c5f2d;color:#fff;border:none;padding:0.6rem 0.9rem;border-radius:8px;cursor:pointer">Close</button></div>
        </div>
    </div>
    <script>
    // Minimal theme toggle for index page
    const themeToggle = document.getElementById('theme-toggle');
    function updateTheme() {
        const isDark = document.body.classList.contains('dark-theme');
        if (themeToggle) themeToggle.setAttribute('aria-pressed', String(isDark));
        if (themeToggle) themeToggle.title = isDark ? 'Switch to light mode' : 'Switch to dark mode';
    }
    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const now = document.body.classList.toggle('dark-theme');
            localStorage.setItem('theme', now ? 'dark' : 'light');
            updateTheme();
        });
    }
    document.addEventListener('DOMContentLoaded', () => {
        if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark-theme');
        updateTheme();
        // Clear any inline bottom padding previously set for a fixed footer
        try{ document.body.style.paddingBottom = ''; }catch(e){}
    });
    // Privacy & Contact modal handlers
    const privacyLink = document.getElementById('privacy-link');
    const contactLink = document.getElementById('contact-link');
    const privacyBackdrop = document.getElementById('privacy-modal-backdrop');
    const contactBackdrop = document.getElementById('contact-modal-backdrop');
    const closePrivacy = document.getElementById('close-privacy');
    const closeContact = document.getElementById('close-contact');

    function openModal(backdrop){ if(!backdrop) return; backdrop.style.display='flex'; backdrop.querySelector('[role=dialog]')?.focus(); }
    function closeModal(backdrop){ if(!backdrop) return; backdrop.style.display='none'; }

    if (privacyLink) privacyLink.addEventListener('click', (e)=>{ e.preventDefault(); openModal(privacyBackdrop); });
    if (contactLink) contactLink.addEventListener('click', (e)=>{ e.preventDefault(); openModal(contactBackdrop); });
    if (closePrivacy) closePrivacy.addEventListener('click', ()=> closeModal(privacyBackdrop));
    if (closeContact) closeContact.addEventListener('click', ()=> closeModal(contactBackdrop));

    // Close modals with Escape
    document.addEventListener('keydown', (e)=>{
        if(e.key === 'Escape'){
            closeModal(privacyBackdrop);
            closeModal(contactBackdrop);
        }
    });

    // Layout debug: if URL contains ?layout_debug=1, add debug outlines and an overlay with heights
    (function(){
        try{
            const params = new URLSearchParams(window.location.search);
            if(params.get('layout_debug') === '1'){
                document.documentElement.classList.add('layout-debug');
                const overlay = document.createElement('div');
                overlay.id = 'layout-debug-overlay';
                function fmt(n){return (Math.round(n*10)/10)+'px'}
                function update(){
                    const bodyH = document.body.getBoundingClientRect().height;
                    const container = document.querySelector('.container');
                    const contH = container ? container.getBoundingClientRect().height : 0;
                    const footer = document.querySelector('.site-footer');
                    const footerH = footer ? footer.getBoundingClientRect().height : 0;
                    overlay.innerHTML = `<strong>Layout debug</strong><br>body height: ${fmt(bodyH)}<br>.container: ${fmt(contH)}<br>footer: ${fmt(footerH)}<br><button id=close-layout-debug>Hide</button>`;
                }
                document.body.appendChild(overlay);
                // add outlines
                document.body.classList.add('layout-debug-outline-body');
                const c = document.querySelector('.container'); if(c) c.classList.add('layout-debug-outline-container');
                const f = document.querySelector('.site-footer'); if(f) f.classList.add('layout-debug-outline-footer');
                update();
                // update on resize/scroll (debounced)
                let t;['resize','scroll'].forEach(evt=>window.addEventListener(evt,()=>{clearTimeout(t);t=setTimeout(update,120)}));
                overlay.addEventListener('click',(e)=>{ if(e.target && e.target.id === 'close-layout-debug'){ document.documentElement.classList.remove('layout-debug'); overlay.remove(); document.body.classList.remove('layout-debug-outline-body'); if(c) c.classList.remove('layout-debug-outline-container'); if(f) f.classList.remove('layout-debug-outline-footer'); } });
            }
            // layout_debug=2: scan for elements with bottom margin/padding and list them
            if(params.get('layout_debug') === '2'){
                const out = document.createElement('div'); out.id='layout-debug-overlay'; out.style.position='fixed'; out.style.right='12px'; out.style.top='12px'; out.style.zIndex='99999'; out.style.maxHeight='80vh'; out.style.overflow='auto'; out.style.background='rgba(0,0,0,0.78)'; out.style.color='#fff'; out.style.padding='10px'; out.style.borderRadius='8px';
                const els = Array.from(document.querySelectorAll('body *'));
                const results = [];
                els.forEach(el=>{
                    const cs = window.getComputedStyle(el);
                    const mb = parseFloat(cs.marginBottom) || 0;
                    const pb = parseFloat(cs.paddingBottom) || 0;
                    if(mb>0 || pb>0){
                        results.push({el:el, marginBottom:mb, paddingBottom:pb, selector:el.tagName.toLowerCase() + (el.id?('#'+el.id):'') + (el.className?('.'+el.className.split(' ').join('.')):'')});
                    }
                });
                results.sort((a,b)=> b.marginBottom - a.marginBottom || b.paddingBottom - a.paddingBottom);
                let html = '<strong>Margin/padding report (elements with bottom spacing)</strong><br><small>Showing top 40 matches</small><br><ol>';
                results.slice(0,40).forEach(r=>{ html += `<li style="margin:6px 0"><code style="color:#9be7c4">${r.selector}</code> — margin-bottom: ${r.marginBottom}px; padding-bottom: ${r.paddingBottom}px</li>` });
                html += '</ol><button id="close-layout-debug">Close</button>';
                out.innerHTML = html;
                document.body.appendChild(out);
                out.addEventListener('click', (e)=>{ if(e.target && e.target.id === 'close-layout-debug'){ out.remove(); } });
            }
        }catch(err){console.warn('layout-debug failed',err)}
    })();

    // Footer participates in normal flow (no fixed overlay)

    // Adjust body padding-top to account for the fixed topbar
    (function(){
        try{
            const topbar = document.querySelector('.topbar');
            if(!topbar) return;
            function adjustTopPadding(){
                const h = Math.ceil(topbar.getBoundingClientRect().height);
                // preserve any existing padding-bottom we set earlier
                const prev = document.body.style.paddingBottom || '';
                document.body.style.paddingTop = h + 'px';
            }
            adjustTopPadding();
            let t2;
            window.addEventListener('resize', ()=>{ clearTimeout(t2); t2 = setTimeout(adjustTopPadding, 120); });
        }catch(e){ console.warn('topbar padding failed', e); }
    })();
    </script>
</body>
</html>
