<?php
require_once __DIR__ . '/includes/init.php';

// Logged-in users go to their dashboard
if (is_logged_in()) {
    $role = get_user_role();
    switch ($role) {
        case 'super_admin':
            redirect(APP_URL . '/modules/superadmin/dashboard.php');
            break;
        case 'employee':
            redirect(APP_URL . '/modules/employee/dashboard.php');
            break;
        default:
            redirect(APP_URL . '/modules/company/dashboard.php');
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaaS HRMS - Smart HR Management for Modern Companies</title>
    <meta name="description" content="Automate HR operations, payroll, attendance, leave management and more with SaaS HRMS. Trusted by 500+ companies.">
    <link rel="icon" type="image/svg+xml" href="<?php echo APP_URL; ?>/assets/images/favicon.svg">
    <link rel="icon" type="image/x-icon" href="<?php echo APP_URL; ?>/assets/images/favicon.ico">
    <link rel="shortcut icon" href="<?php echo APP_URL; ?>/assets/images/favicon.ico" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
    /* ================================================================
       SaaS HRMS Landing Page Styles
       ================================================================ */
    :root {
        --brand: #4F46E5;
        --brand-hover: #4338CA;
        --brand-light: #EEF2FF;
        --brand-dark: #3730A3;
        --accent: #7C3AED;
        --success: #059669;
        --gray-50: #F9FAFB;
        --gray-100: #F3F4F6;
        --gray-200: #E5E7EB;
        --gray-400: #9CA3AF;
        --gray-500: #6B7280;
        --gray-600: #4B5563;
        --gray-700: #374151;
        --gray-800: #1F2937;
        --gray-900: #111827;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        color: var(--gray-700);
        line-height: 1.6;
        overflow-x: hidden;
    }

    /* ---- Navbar ---- */
    .lp-navbar {
        position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
        background: rgba(255,255,255,.92);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--gray-200);
        transition: box-shadow .3s;
    }
    .lp-navbar.scrolled { box-shadow: 0 2px 20px rgba(0,0,0,.08); }
    .lp-navbar .navbar-brand {
        font-weight: 800; font-size: 1.5rem; color: var(--brand);
        display: flex; align-items: center; gap: 8px;
    }
    .lp-navbar .navbar-brand i { font-size: 1.6rem; }
    .lp-navbar .nav-link {
        font-weight: 500; color: var(--gray-600); padding: .5rem 1rem !important;
        transition: color .2s;
    }
    .lp-navbar .nav-link:hover { color: var(--brand); }

    /* ---- Buttons ---- */
    .btn-brand {
        background: var(--brand); color: #fff; border: none;
        padding: 12px 28px; border-radius: 8px; font-weight: 600;
        transition: all .3s; font-size: .95rem;
    }
    .btn-brand:hover { background: var(--brand-hover); color: #fff; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(79,70,229,.3); }
    .btn-brand-outline {
        background: transparent; color: var(--brand); border: 2px solid var(--brand);
        padding: 10px 26px; border-radius: 8px; font-weight: 600;
        transition: all .3s; font-size: .95rem;
    }
    .btn-brand-outline:hover { background: var(--brand); color: #fff; transform: translateY(-2px); }
    .btn-accent {
        background: var(--accent); color: #fff; border: none;
        padding: 12px 28px; border-radius: 8px; font-weight: 600;
        transition: all .3s; font-size: .95rem;
    }
    .btn-accent:hover { background: #6D28D9; color: #fff; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(124,58,237,.3); }

    /* ---- Section ---- */
    .lp-section { padding: 100px 0; }
    .section-label {
        display: inline-block; padding: 6px 16px; border-radius: 50px;
        background: var(--brand-light); color: var(--brand);
        font-weight: 600; font-size: .85rem; margin-bottom: 12px;
    }
    .section-title {
        font-size: 2.4rem; font-weight: 800; color: var(--gray-900);
        margin-bottom: 16px; line-height: 1.2;
    }
    .section-subtitle {
        font-size: 1.1rem; color: var(--gray-500);
        max-width: 600px; margin: 0 auto 48px;
    }

    /* ---- Hero ---- */
    .hero-section {
        padding: 140px 0 100px;
        background: linear-gradient(135deg, #EEF2FF 0%, #F5F3FF 40%, #FDF2F8 100%);
        position: relative; overflow: hidden;
    }
    .hero-section::before {
        content: ''; position: absolute; top: -50%; right: -20%; width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(79,70,229,.08) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-section::after {
        content: ''; position: absolute; bottom: -30%; left: -10%; width: 500px; height: 500px;
        background: radial-gradient(circle, rgba(124,58,237,.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .hero-title {
        font-size: 3.5rem; font-weight: 900; color: var(--gray-900);
        line-height: 1.1; margin-bottom: 20px;
    }
    .hero-title .highlight {
        background: linear-gradient(135deg, var(--brand), var(--accent));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero-subtitle {
        font-size: 1.2rem; color: var(--gray-500);
        margin-bottom: 36px; line-height: 1.7;
    }
    .hero-buttons { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 40px; }
    .hero-stats { display: flex; gap: 40px; flex-wrap: wrap; }
    .hero-stat .number {
        font-size: 1.8rem; font-weight: 800; color: var(--brand);
        display: block; line-height: 1;
    }
    .hero-stat .label { font-size: .85rem; color: var(--gray-500); margin-top: 4px; }

    /* Dashboard SVG illustration */
    .hero-illustration {
        position: relative;
        background: white;
        border-radius: 16px;
        box-shadow: 0 25px 60px rgba(0,0,0,.12);
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }
    .hero-illustration .dash-header {
        background: var(--brand);
        padding: 14px 20px;
        display: flex; align-items: center; gap: 8px;
    }
    .hero-illustration .dash-dot {
        width: 10px; height: 10px; border-radius: 50%;
    }
    .hero-illustration .dash-dot.r { background: #EF4444; }
    .hero-illustration .dash-dot.y { background: #F59E0B; }
    .hero-illustration .dash-dot.g { background: #10B981; }
    .hero-illustration .dash-body { padding: 20px; }
    .dash-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; margin-bottom: 16px; }
    .dash-stat-card {
        background: var(--gray-50); border-radius: 10px; padding: 14px;
        text-align: center;
    }
    .dash-stat-card .val { font-size: 1.3rem; font-weight: 800; color: var(--brand); }
    .dash-stat-card .lbl { font-size: .7rem; color: var(--gray-500); text-transform: uppercase; }
    .dash-chart-area { display: grid; grid-template-columns: 2fr 1fr; gap: 12px; }
    .dash-chart-box {
        background: var(--gray-50); border-radius: 10px; padding: 16px;
        min-height: 120px; position: relative;
    }
    .dash-chart-box .title { font-size: .75rem; font-weight: 700; color: var(--gray-700); margin-bottom: 10px; }
    .bar-row { display: flex; align-items: center; gap: 8px; margin-bottom: 6px; }
    .bar-row .bar-label { font-size: .65rem; color: var(--gray-500); width: 30px; }
    .bar-row .bar-track { flex: 1; height: 8px; background: var(--gray-200); border-radius: 4px; overflow: hidden; }
    .bar-row .bar-fill { height: 100%; border-radius: 4px; }
    .donut-placeholder {
        width: 80px; height: 80px; border-radius: 50%; margin: 0 auto;
        background: conic-gradient(var(--brand) 0% 45%, #10B981 45% 70%, #F59E0B 70% 85%, var(--gray-200) 85% 100%);
        display: flex; align-items: center; justify-content: center;
    }
    .donut-placeholder .inner {
        width: 50px; height: 50px; border-radius: 50%; background: var(--gray-50);
        display: flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 800; color: var(--brand);
    }

    /* ---- Logos ---- */
    .logos-section { padding: 60px 0; background: #fff; border-bottom: 1px solid var(--gray-100); }
    .logos-track {
        display: flex; align-items: center; justify-content: center;
        gap: 50px; flex-wrap: wrap; opacity: .5;
    }
    .logo-item {
        font-size: 1.4rem; font-weight: 800; color: var(--gray-400);
        display: flex; align-items: center; gap: 8px; white-space: nowrap;
    }
    .logo-item i { font-size: 1.6rem; }

    /* ---- Features ---- */
    .features-section { background: #fff; }
    .feature-card {
        background: #fff; border: 1px solid var(--gray-200);
        border-radius: 14px; padding: 32px 24px;
        transition: all .3s; text-align: center; height: 100%;
    }
    .feature-card:hover {
        border-color: var(--brand);
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(79,70,229,.1);
    }
    .feature-icon {
        width: 64px; height: 64px; border-radius: 14px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: 18px;
    }
    .feature-icon.blue { background: #EEF2FF; color: var(--brand); }
    .feature-icon.green { background: #ECFDF5; color: #059669; }
    .feature-icon.purple { background: #F5F3FF; color: #7C3AED; }
    .feature-icon.orange { background: #FFF7ED; color: #EA580C; }
    .feature-icon.teal { background: #F0FDFA; color: #0D9488; }
    .feature-icon.pink { background: #FDF2F8; color: #DB2777; }
    .feature-icon.indigo { background: #EEF2FF; color: #4F46E5; }
    .feature-icon.cyan { background: #ECFEFF; color: #0891B2; }
    .feature-card h5 { font-weight: 700; color: var(--gray-800); margin-bottom: 8px; font-size: 1.05rem; }
    .feature-card p { font-size: .9rem; color: var(--gray-500); margin: 0; line-height: 1.6; }

    /* ---- Dashboard Preview ---- */
    .preview-section { background: var(--gray-50); }
    .preview-tabs { display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-bottom: 40px; }
    .preview-tab {
        padding: 10px 24px; border-radius: 8px; background: #fff;
        border: 1px solid var(--gray-200); font-weight: 600; font-size: .9rem;
        color: var(--gray-600); cursor: pointer; transition: all .2s;
    }
    .preview-tab.active, .preview-tab:hover {
        background: var(--brand); color: #fff; border-color: var(--brand);
    }
    .preview-window {
        background: #fff; border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0,0,0,.08);
        border: 1px solid var(--gray-200); overflow: hidden;
        max-width: 900px; margin: 0 auto;
    }
    .preview-topbar {
        background: var(--gray-900); padding: 12px 20px;
        display: flex; align-items: center; gap: 8px;
    }
    .preview-topbar .dot { width: 10px; height: 10px; border-radius: 50%; }
    .preview-topbar .dot.r { background: #EF4444; }
    .preview-topbar .dot.y { background: #F59E0B; }
    .preview-topbar .dot.g { background: #10B981; }
    .preview-topbar .url-bar {
        flex: 1; margin-left: 12px; background: var(--gray-800);
        border-radius: 6px; padding: 6px 14px; font-size: .75rem; color: var(--gray-400);
    }
    .preview-content { padding: 24px; min-height: 350px; }
    .preview-content .panel { display: none; }
    .preview-content .panel.active { display: block; }

    /* Mock dashboard rows */
    .mock-stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; margin-bottom: 20px; }
    .mock-stat {
        background: var(--gray-50); border-radius: 10px; padding: 16px; text-align: center;
        border: 1px solid var(--gray-100);
    }
    .mock-stat .val { font-size: 1.6rem; font-weight: 800; }
    .mock-stat .lbl { font-size: .75rem; color: var(--gray-500); text-transform: uppercase; }
    .mock-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
    .mock-table th {
        background: var(--gray-50); padding: 10px 14px; text-align: left;
        font-weight: 600; color: var(--gray-600); font-size: .75rem;
        text-transform: uppercase; border-bottom: 2px solid var(--gray-200);
    }
    .mock-table td { padding: 12px 14px; border-bottom: 1px solid var(--gray-100); }
    .mock-badge {
        display: inline-block; padding: 3px 10px; border-radius: 50px;
        font-size: .75rem; font-weight: 600;
    }
    .mock-badge.green { background: #ECFDF5; color: #059669; }
    .mock-badge.red { background: #FEF2F2; color: #DC2626; }
    .mock-badge.yellow { background: #FFFBEB; color: #D97706; }
    .mock-badge.blue { background: #EFF6FF; color: #2563EB; }
    .mock-avatar {
        width: 32px; height: 32px; border-radius: 50%;
        background: var(--brand-light); color: var(--brand);
        display: inline-flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: .75rem; margin-right: 8px;
    }
    .mock-progress { height: 6px; background: var(--gray-200); border-radius: 3px; overflow: hidden; }
    .mock-progress .fill { height: 100%; border-radius: 3px; }

    /* ---- Benefits ---- */
    .benefits-section { background: #fff; }
    .benefit-item {
        display: flex; gap: 16px; margin-bottom: 28px;
    }
    .benefit-icon {
        width: 48px; height: 48px; min-width: 48px; border-radius: 12px;
        background: var(--brand-light); color: var(--brand);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
    }
    .benefit-item h6 { font-weight: 700; color: var(--gray-800); margin-bottom: 4px; }
    .benefit-item p { font-size: .9rem; color: var(--gray-500); margin: 0; }
    .benefits-image {
        background: linear-gradient(135deg, var(--brand-light), #F5F3FF);
        border-radius: 16px; padding: 40px;
        display: flex; align-items: center; justify-content: center;
        min-height: 400px;
    }
    .benefits-graphic {
        text-align: center;
    }
    .benefits-graphic .big-icon {
        font-size: 5rem; color: var(--brand); opacity: .2; margin-bottom: 16px;
    }
    .benefits-counter {
        display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 20px;
    }
    .counter-box {
        background: #fff; border-radius: 12px; padding: 20px;
        text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,.06);
    }
    .counter-box .num { font-size: 1.8rem; font-weight: 800; color: var(--brand); }
    .counter-box .txt { font-size: .8rem; color: var(--gray-500); }

    /* ---- Testimonials ---- */
    .testimonials-section { background: var(--gray-50); }
    .testimonial-card {
        background: #fff; border-radius: 14px; padding: 32px;
        border: 1px solid var(--gray-200); height: 100%;
        transition: all .3s;
    }
    .testimonial-card:hover {
        box-shadow: 0 12px 30px rgba(0,0,0,.06);
        transform: translateY(-4px);
    }
    .testimonial-stars { color: #F59E0B; margin-bottom: 14px; font-size: .9rem; }
    .testimonial-text { font-size: .95rem; color: var(--gray-600); line-height: 1.7; margin-bottom: 20px; font-style: italic; }
    .testimonial-author { display: flex; align-items: center; gap: 12px; }
    .testimonial-avatar {
        width: 48px; height: 48px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 1.1rem; color: #fff;
    }
    .testimonial-name { font-weight: 700; color: var(--gray-800); font-size: .95rem; }
    .testimonial-role { font-size: .8rem; color: var(--gray-500); }

    /* ---- Pricing ---- */
    .pricing-section { background: #fff; }
    .pricing-card {
        background: #fff; border: 2px solid var(--gray-200);
        border-radius: 16px; padding: 36px 28px; height: 100%;
        transition: all .3s; position: relative; overflow: hidden;
    }
    .pricing-card.popular {
        border-color: var(--brand);
        box-shadow: 0 20px 50px rgba(79,70,229,.12);
        transform: scale(1.03);
    }
    .pricing-card.popular .popular-badge {
        position: absolute; top: 16px; right: -30px;
        background: var(--brand); color: #fff;
        padding: 4px 40px; font-size: .75rem; font-weight: 700;
        transform: rotate(45deg);
    }
    .pricing-card .plan-name { font-size: 1.1rem; font-weight: 700; color: var(--gray-800); margin-bottom: 6px; }
    .pricing-card .plan-desc { font-size: .85rem; color: var(--gray-500); margin-bottom: 20px; }
    .pricing-card .plan-price {
        font-size: 3rem; font-weight: 900; color: var(--gray-900);
        line-height: 1; margin-bottom: 4px;
    }
    .pricing-card .plan-price .currency { font-size: 1.4rem; vertical-align: super; }
    .pricing-card .plan-price .period { font-size: .9rem; font-weight: 400; color: var(--gray-500); }
    .pricing-card .plan-billing { font-size: .8rem; color: var(--gray-400); margin-bottom: 24px; }
    .pricing-card .plan-features { list-style: none; padding: 0; margin: 0 0 28px; }
    .pricing-card .plan-features li {
        padding: 8px 0; font-size: .9rem; color: var(--gray-600);
        display: flex; align-items: center; gap: 10px;
        border-bottom: 1px solid var(--gray-100);
    }
    .pricing-card .plan-features li:last-child { border: none; }
    .pricing-card .plan-features li i.fa-check { color: var(--success); font-size: .8rem; }
    .pricing-card .plan-features li i.fa-xmark { color: var(--gray-400); font-size: .8rem; }
    .pricing-card .plan-features li.disabled { color: var(--gray-400); }

    /* ---- Free Trial ---- */
    .trial-section {
        background: linear-gradient(135deg, var(--brand) 0%, var(--accent) 100%);
        padding: 80px 0; text-align: center; color: #fff; position: relative; overflow: hidden;
    }
    .trial-section::before {
        content: ''; position: absolute; top: -50%; right: -20%;
        width: 400px; height: 400px;
        background: rgba(255,255,255,.06); border-radius: 50%;
    }
    .trial-section h2 { font-size: 2.4rem; font-weight: 800; margin-bottom: 16px; }
    .trial-section p { font-size: 1.1rem; opacity: .85; margin-bottom: 32px; max-width: 550px; margin-left: auto; margin-right: auto; }
    .btn-white {
        background: #fff; color: var(--brand); border: none;
        padding: 14px 36px; border-radius: 8px; font-weight: 700;
        font-size: 1rem; transition: all .3s;
    }
    .btn-white:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,.2); color: var(--brand); }
    .trial-features {
        display: flex; gap: 32px; justify-content: center; flex-wrap: wrap;
        margin-top: 36px;
    }
    .trial-features span {
        display: flex; align-items: center; gap: 8px;
        font-size: .9rem; opacity: .9;
    }
    .trial-features i { font-size: .8rem; }

    /* ---- CTA ---- */
    .cta-section { background: var(--gray-900); padding: 80px 0; text-align: center; color: #fff; }
    .cta-section h2 { font-size: 2.2rem; font-weight: 800; margin-bottom: 14px; }
    .cta-section p { font-size: 1.05rem; color: var(--gray-400); margin-bottom: 32px; max-width: 500px; margin-left: auto; margin-right: auto; }
    .cta-buttons { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

    /* ---- Footer ---- */
    .lp-footer { background: var(--gray-900); color: var(--gray-400); padding: 60px 0 0; border-top: 1px solid rgba(255,255,255,.1); }
    .footer-brand { font-size: 1.4rem; font-weight: 800; color: #fff; margin-bottom: 12px; }
    .footer-desc { font-size: .9rem; line-height: 1.7; margin-bottom: 20px; }
    .footer-social { display: flex; gap: 12px; }
    .footer-social a {
        width: 36px; height: 36px; border-radius: 8px;
        background: rgba(255,255,255,.08); color: var(--gray-400);
        display: flex; align-items: center; justify-content: center;
        transition: all .2s; font-size: .9rem;
    }
    .footer-social a:hover { background: var(--brand); color: #fff; }
    .footer-heading { font-weight: 700; color: #fff; margin-bottom: 16px; font-size: .95rem; }
    .footer-links { list-style: none; padding: 0; margin: 0; }
    .footer-links li { margin-bottom: 10px; }
    .footer-links a { color: var(--gray-400); text-decoration: none; font-size: .9rem; transition: color .2s; }
    .footer-links a:hover { color: #fff; }
    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,.08);
        padding: 20px 0; margin-top: 40px;
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 12px; font-size: .85rem;
    }

    /* ---- Demo Modal ---- */
    .demo-modal .modal-content { border-radius: 16px; border: none; overflow: hidden; }
    .demo-modal .modal-header {
        background: linear-gradient(135deg, var(--brand), var(--accent));
        color: #fff; padding: 24px 28px; border: none;
    }
    .demo-modal .modal-header .btn-close { filter: invert(1); }
    .demo-modal .modal-body { padding: 28px; }
    .demo-modal .form-label { font-weight: 600; color: var(--gray-700); font-size: .9rem; }
    .demo-modal .form-control {
        border-radius: 8px; border: 1.5px solid var(--gray-200);
        padding: 10px 14px; font-size: .9rem; transition: border-color .2s;
    }
    .demo-modal .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(79,70,229,.1); }

    /* ---- Animations ---- */
    .fade-up {
        opacity: 0; transform: translateY(30px);
        transition: opacity .6s ease, transform .6s ease;
    }
    .fade-up.visible { opacity: 1; transform: translateY(0); }

    /* ---- Responsive ---- */
    @media (max-width: 991px) {
        .hero-title { font-size: 2.5rem; }
        .section-title { font-size: 2rem; }
        .hero-illustration { margin-top: 40px; }
        .pricing-card.popular { transform: scale(1); }
        .dash-stats { grid-template-columns: repeat(2,1fr); }
        .dash-chart-area { grid-template-columns: 1fr; }
    }
    @media (max-width: 767px) {
        .hero-title { font-size: 2rem; }
        .hero-section { padding: 120px 0 60px; }
        .lp-section { padding: 60px 0; }
        .section-title { font-size: 1.6rem; }
        .hero-stats { gap: 24px; }
        .hero-stat .number { font-size: 1.4rem; }
        .mock-stats { grid-template-columns: repeat(2,1fr); }
        .trial-section h2 { font-size: 1.8rem; }
        .cta-section h2 { font-size: 1.6rem; }
        .logos-track { gap: 30px; }
        .logo-item { font-size: 1.1rem; }
        .footer-bottom { justify-content: center; text-align: center; }
        .benefits-image { min-height: 300px; padding: 28px; }
    }
    @media (max-width: 480px) {
        .hero-title { font-size: 1.7rem; }
        .hero-buttons .btn-brand, .hero-buttons .btn-brand-outline, .hero-buttons .btn-accent { width: 100%; text-align: center; }
        .dash-stats { grid-template-columns: 1fr 1fr; }
        .mock-stats { grid-template-columns: 1fr; }
        .pricing-card { padding: 28px 20px; }
        .trial-features { flex-direction: column; align-items: center; }
    }
    </style>
</head>
<body>

<!-- ============ NAVBAR ============ -->
<nav class="lp-navbar navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#"><i class="fas fa-cube"></i> SaaS HRMS</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#lpNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="lpNav">
            <ul class="navbar-nav ms-auto me-3">
                <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="#preview">Product</a></li>
                <li class="nav-item"><a class="nav-link" href="#benefits">Benefits</a></li>
                <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
                <li class="nav-item"><a class="nav-link" href="#testimonials">Reviews</a></li>
            </ul>
            <div class="d-flex gap-2">
                <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-brand-outline btn-sm px-3">Login</a>
                <a href="#trial" class="btn btn-brand btn-sm px-3">Start Free Trial</a>
            </div>
        </div>
    </div>
</nav>

<!-- ============ HERO ============ -->
<section class="hero-section" id="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="fade-up">
                    <span class="section-label"><i class="fas fa-bolt"></i> #1 HR Management Platform</span>
                    <h1 class="hero-title">
                        Smart HR Management for <span class="highlight">Modern Companies</span>
                    </h1>
                    <p class="hero-subtitle">
                        Streamline your entire HR workflow from hiring to retiring. Manage employees, attendance, payroll, leave, performance and more from one powerful platform.
                    </p>
                    <div class="hero-buttons">
                        <a href="#trial" class="btn btn-brand"><i class="fas fa-rocket me-2"></i>Get Started Free</a>
                        <a href="#" class="btn btn-brand-outline" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="fas fa-calendar me-2"></i>Book Demo</a>
                        <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-accent"><i class="fas fa-play me-2"></i>Live Demo</a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat"><span class="number">500+</span><span class="label">Companies Trust Us</span></div>
                        <div class="hero-stat"><span class="number">50K+</span><span class="label">Employees Managed</span></div>
                        <div class="hero-stat"><span class="number">99.9%</span><span class="label">Uptime Guaranteed</span></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-illustration fade-up" style="transition-delay:.2s">
                    <div class="dash-header">
                        <span class="dash-dot r"></span>
                        <span class="dash-dot y"></span>
                        <span class="dash-dot g"></span>
                        <span style="color:rgba(255,255,255,.7);font-size:.8rem;margin-left:12px">SaaS HRMS Dashboard</span>
                    </div>
                    <div class="dash-body">
                        <div class="dash-stats">
                            <div class="dash-stat-card"><div class="val">248</div><div class="lbl">Employees</div></div>
                            <div class="dash-stat-card"><div class="val" style="color:#059669">92%</div><div class="lbl">Attendance</div></div>
                            <div class="dash-stat-card"><div class="val" style="color:#7C3AED">18</div><div class="lbl">On Leave</div></div>
                            <div class="dash-stat-card"><div class="val" style="color:#EA580C">6</div><div class="lbl">Pending</div></div>
                        </div>
                        <div class="dash-chart-area">
                            <div class="dash-chart-box">
                                <div class="title">Monthly Attendance</div>
                                <div class="bar-row"><span class="bar-label">Mon</span><div class="bar-track"><div class="bar-fill" style="width:92%;background:var(--brand)"></div></div></div>
                                <div class="bar-row"><span class="bar-label">Tue</span><div class="bar-track"><div class="bar-fill" style="width:88%;background:var(--brand)"></div></div></div>
                                <div class="bar-row"><span class="bar-label">Wed</span><div class="bar-track"><div class="bar-fill" style="width:95%;background:#059669"></div></div></div>
                                <div class="bar-row"><span class="bar-label">Thu</span><div class="bar-track"><div class="bar-fill" style="width:78%;background:#F59E0B"></div></div></div>
                                <div class="bar-row"><span class="bar-label">Fri</span><div class="bar-track"><div class="bar-fill" style="width:85%;background:var(--brand)"></div></div></div>
                            </div>
                            <div class="dash-chart-box" style="display:flex;flex-direction:column;align-items:center;justify-content:center">
                                <div class="title" style="align-self:flex-start">Departments</div>
                                <div class="donut-placeholder">
                                    <div class="inner">45%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ LOGOS ============ -->
<section class="logos-section">
    <div class="container">
        <p class="text-center text-muted mb-4" style="font-size:.85rem;font-weight:600;text-transform:uppercase;letter-spacing:1px">Trusted by leading companies worldwide</p>
        <div class="logos-track">
            <div class="logo-item"><i class="fab fa-google"></i> Google</div>
            <div class="logo-item"><i class="fab fa-microsoft"></i> Microsoft</div>
            <div class="logo-item"><i class="fab fa-slack"></i> Slack</div>
            <div class="logo-item"><i class="fab fa-stripe"></i> Stripe</div>
            <div class="logo-item"><i class="fab fa-shopify"></i> Shopify</div>
            <div class="logo-item"><i class="fab fa-spotify"></i> Spotify</div>
            <div class="logo-item"><i class="fab fa-airbnb"></i> Airbnb</div>
        </div>
    </div>
</section>

<!-- ============ FEATURES ============ -->
<section class="lp-section features-section" id="features">
    <div class="container">
        <div class="text-center fade-up">
            <span class="section-label">Powerful Features</span>
            <h2 class="section-title">Everything you need to manage HR</h2>
            <p class="section-subtitle">A complete suite of tools designed to automate your HR processes and empower your workforce.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon blue"><i class="fas fa-users"></i></div>
                    <h5>Employee Management</h5>
                    <p>Centralized employee database with profiles, documents, and complete lifecycle tracking.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon green"><i class="fas fa-fingerprint"></i></div>
                    <h5>Attendance Tracking</h5>
                    <p>Real-time check-in/out, shift management, overtime tracking, and automated reports.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon purple"><i class="fas fa-calendar-check"></i></div>
                    <h5>Leave Management</h5>
                    <p>Configurable leave types, balance tracking, approval workflows, and holiday calendars.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon orange"><i class="fas fa-money-bill-wave"></i></div>
                    <h5>Payroll Management</h5>
                    <p>Automated salary processing, tax calculations, payslips, and compliance management.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon teal"><i class="fas fa-chart-line"></i></div>
                    <h5>Performance Tracking</h5>
                    <p>KPI management, goal setting, reviews, appraisals, and 360-degree feedback.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon pink"><i class="fas fa-chart-pie"></i></div>
                    <h5>Reports & Analytics</h5>
                    <p>Actionable insights with visual dashboards, custom reports, and data exports.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon indigo"><i class="fas fa-shield-halved"></i></div>
                    <h5>Role Based Access</h5>
                    <p>Granular permissions for Super Admin, HR, Manager, Finance, and Employee roles.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 fade-up">
                <div class="feature-card">
                    <div class="feature-icon cyan"><i class="fas fa-cloud"></i></div>
                    <h5>Cloud Based System</h5>
                    <p>Secure, scalable cloud infrastructure with automatic backups and 99.9% uptime.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ DASHBOARD PREVIEW ============ -->
<section class="lp-section preview-section" id="preview">
    <div class="container">
        <div class="text-center fade-up">
            <span class="section-label">Product Preview</span>
            <h2 class="section-title">See the HRMS dashboard in action</h2>
            <p class="section-subtitle">Intuitive interfaces designed for every role in your organization.</p>
        </div>
        <div class="preview-tabs fade-up">
            <div class="preview-tab active" onclick="showPanel('employees')">Employees</div>
            <div class="preview-tab" onclick="showPanel('attendance')">Attendance</div>
            <div class="preview-tab" onclick="showPanel('payroll')">Payroll</div>
            <div class="preview-tab" onclick="showPanel('analytics')">Analytics</div>
        </div>
        <div class="preview-window fade-up">
            <div class="preview-topbar">
                <span class="dot r"></span><span class="dot y"></span><span class="dot g"></span>
                <div class="url-bar"><i class="fas fa-lock me-2"></i>https://app.saashrms.com/dashboard</div>
            </div>
            <div class="preview-content">
                <!-- Employees Panel -->
                <div class="panel active" id="panel-employees">
                    <div class="mock-stats">
                        <div class="mock-stat"><div class="val" style="color:var(--brand)">248</div><div class="lbl">Total Employees</div></div>
                        <div class="mock-stat"><div class="val" style="color:#059669">232</div><div class="lbl">Active</div></div>
                        <div class="mock-stat"><div class="val" style="color:#F59E0B">12</div><div class="lbl">On Notice</div></div>
                        <div class="mock-stat"><div class="val" style="color:#7C3AED">4</div><div class="lbl">New This Month</div></div>
                    </div>
                    <div class="table-responsive">
                    <table class="mock-table">
                        <thead><tr><th>Employee</th><th>Department</th><th>Designation</th><th>Status</th><th>Joined</th></tr></thead>
                        <tbody>
                            <tr><td><span class="mock-avatar">RK</span>Rahul Kumar</td><td>Engineering</td><td>Sr. Developer</td><td><span class="mock-badge green">Active</span></td><td>12 Jan 2024</td></tr>
                            <tr><td><span class="mock-avatar" style="background:#F5F3FF;color:#7C3AED">PS</span>Priya Sharma</td><td>Marketing</td><td>Manager</td><td><span class="mock-badge green">Active</span></td><td>05 Mar 2023</td></tr>
                            <tr><td><span class="mock-avatar" style="background:#ECFDF5;color:#059669">AJ</span>Amit Joshi</td><td>Finance</td><td>Analyst</td><td><span class="mock-badge yellow">On Notice</span></td><td>18 Jul 2022</td></tr>
                            <tr><td><span class="mock-avatar" style="background:#FDF2F8;color:#DB2777">NP</span>Neha Patel</td><td>HR</td><td>HR Lead</td><td><span class="mock-badge green">Active</span></td><td>22 Sep 2023</td></tr>
                        </tbody>
                    </table>
                    </div>
                </div>
                <!-- Attendance Panel -->
                <div class="panel" id="panel-attendance">
                    <div class="mock-stats">
                        <div class="mock-stat"><div class="val" style="color:#059669">92%</div><div class="lbl">Present Today</div></div>
                        <div class="mock-stat"><div class="val" style="color:#DC2626">8</div><div class="lbl">Absent</div></div>
                        <div class="mock-stat"><div class="val" style="color:#F59E0B">5</div><div class="lbl">Late Arrivals</div></div>
                        <div class="mock-stat"><div class="val" style="color:var(--brand)">18</div><div class="lbl">On Leave</div></div>
                    </div>
                    <div class="table-responsive">
                    <table class="mock-table">
                        <thead><tr><th>Employee</th><th>Check In</th><th>Check Out</th><th>Hours</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td><span class="mock-avatar">RK</span>Rahul Kumar</td><td>09:02 AM</td><td>06:15 PM</td><td>8.2 hrs</td><td><span class="mock-badge green">Present</span></td></tr>
                            <tr><td><span class="mock-avatar" style="background:#F5F3FF;color:#7C3AED">PS</span>Priya Sharma</td><td>09:35 AM</td><td>06:00 PM</td><td>7.4 hrs</td><td><span class="mock-badge yellow">Late</span></td></tr>
                            <tr><td><span class="mock-avatar" style="background:#ECFDF5;color:#059669">AJ</span>Amit Joshi</td><td>-</td><td>-</td><td>-</td><td><span class="mock-badge blue">On Leave</span></td></tr>
                            <tr><td><span class="mock-avatar" style="background:#FDF2F8;color:#DB2777">NP</span>Neha Patel</td><td>08:55 AM</td><td>05:45 PM</td><td>8.8 hrs</td><td><span class="mock-badge green">Present</span></td></tr>
                        </tbody>
                    </table>
                    </div>
                </div>
                <!-- Payroll Panel -->
                <div class="panel" id="panel-payroll">
                    <div class="mock-stats">
                        <div class="mock-stat"><div class="val" style="color:var(--brand)">248</div><div class="lbl">Processed</div></div>
                        <div class="mock-stat"><div class="val" style="color:#059669">$842K</div><div class="lbl">Total Gross</div></div>
                        <div class="mock-stat"><div class="val" style="color:#DC2626">$126K</div><div class="lbl">Deductions</div></div>
                        <div class="mock-stat"><div class="val" style="color:#7C3AED">$716K</div><div class="lbl">Net Payout</div></div>
                    </div>
                    <div class="table-responsive">
                    <table class="mock-table">
                        <thead><tr><th>Employee</th><th>Basic</th><th>Gross</th><th>Deductions</th><th>Net Pay</th><th>Status</th></tr></thead>
                        <tbody>
                            <tr><td><span class="mock-avatar">RK</span>Rahul Kumar</td><td>$4,200</td><td>$5,400</td><td>$810</td><td><strong>$4,590</strong></td><td><span class="mock-badge green">Paid</span></td></tr>
                            <tr><td><span class="mock-avatar" style="background:#F5F3FF;color:#7C3AED">PS</span>Priya Sharma</td><td>$5,000</td><td>$6,500</td><td>$975</td><td><strong>$5,525</strong></td><td><span class="mock-badge green">Paid</span></td></tr>
                            <tr><td><span class="mock-avatar" style="background:#ECFDF5;color:#059669">AJ</span>Amit Joshi</td><td>$3,500</td><td>$4,200</td><td>$630</td><td><strong>$3,570</strong></td><td><span class="mock-badge yellow">Pending</span></td></tr>
                            <tr><td><span class="mock-avatar" style="background:#FDF2F8;color:#DB2777">NP</span>Neha Patel</td><td>$4,800</td><td>$6,100</td><td>$915</td><td><strong>$5,185</strong></td><td><span class="mock-badge green">Paid</span></td></tr>
                        </tbody>
                    </table>
                    </div>
                </div>
                <!-- Analytics Panel -->
                <div class="panel" id="panel-analytics">
                    <div class="mock-stats">
                        <div class="mock-stat"><div class="val" style="color:var(--brand)">94.2%</div><div class="lbl">Avg Attendance</div></div>
                        <div class="mock-stat"><div class="val" style="color:#059669">4.2/5</div><div class="lbl">Avg Performance</div></div>
                        <div class="mock-stat"><div class="val" style="color:#F59E0B">3.8%</div><div class="lbl">Attrition Rate</div></div>
                        <div class="mock-stat"><div class="val" style="color:#7C3AED">87%</div><div class="lbl">Satisfaction</div></div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div style="background:var(--gray-50);border-radius:10px;padding:20px;border:1px solid var(--gray-100)">
                                <div style="font-weight:700;font-size:.85rem;margin-bottom:12px">Department Headcount</div>
                                <div class="bar-row"><span class="bar-label" style="width:70px;font-size:.75rem">Engineering</span><div class="bar-track" style="height:12px"><div class="bar-fill" style="width:78%;background:var(--brand);border-radius:6px"></div></div><span style="font-size:.75rem;font-weight:600;width:25px;text-align:right">78</span></div>
                                <div class="bar-row"><span class="bar-label" style="width:70px;font-size:.75rem">Marketing</span><div class="bar-track" style="height:12px"><div class="bar-fill" style="width:45%;background:#7C3AED;border-radius:6px"></div></div><span style="font-size:.75rem;font-weight:600;width:25px;text-align:right">45</span></div>
                                <div class="bar-row"><span class="bar-label" style="width:70px;font-size:.75rem">Finance</span><div class="bar-track" style="height:12px"><div class="bar-fill" style="width:35%;background:#059669;border-radius:6px"></div></div><span style="font-size:.75rem;font-weight:600;width:25px;text-align:right">35</span></div>
                                <div class="bar-row"><span class="bar-label" style="width:70px;font-size:.75rem">HR</span><div class="bar-track" style="height:12px"><div class="bar-fill" style="width:22%;background:#F59E0B;border-radius:6px"></div></div><span style="font-size:.75rem;font-weight:600;width:25px;text-align:right">22</span></div>
                                <div class="bar-row"><span class="bar-label" style="width:70px;font-size:.75rem">Operations</span><div class="bar-track" style="height:12px"><div class="bar-fill" style="width:68%;background:#EA580C;border-radius:6px"></div></div><span style="font-size:.75rem;font-weight:600;width:25px;text-align:right">68</span></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div style="background:var(--gray-50);border-radius:10px;padding:20px;border:1px solid var(--gray-100)">
                                <div style="font-weight:700;font-size:.85rem;margin-bottom:12px">Monthly Trends</div>
                                <div class="d-flex align-items-end justify-content-between" style="height:120px;padding-top:10px">
                                    <div style="width:12%;background:var(--brand);border-radius:4px 4px 0 0;height:60%;opacity:.7"></div>
                                    <div style="width:12%;background:var(--brand);border-radius:4px 4px 0 0;height:75%;opacity:.8"></div>
                                    <div style="width:12%;background:var(--brand);border-radius:4px 4px 0 0;height:65%;opacity:.7"></div>
                                    <div style="width:12%;background:var(--brand);border-radius:4px 4px 0 0;height:85%"></div>
                                    <div style="width:12%;background:var(--brand);border-radius:4px 4px 0 0;height:90%"></div>
                                    <div style="width:12%;background:var(--brand);border-radius:4px 4px 0 0;height:95%"></div>
                                </div>
                                <div class="d-flex justify-content-between" style="font-size:.65rem;color:var(--gray-400);margin-top:6px">
                                    <span>Oct</span><span>Nov</span><span>Dec</span><span>Jan</span><span>Feb</span><span>Mar</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ BENEFITS ============ -->
<section class="lp-section benefits-section" id="benefits">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 fade-up">
                <span class="section-label">Why Choose Us</span>
                <h2 class="section-title" style="max-width:none">Transform your HR operations</h2>
                <p style="color:var(--gray-500);margin-bottom:32px">SaaS HRMS helps companies of all sizes modernize their human resource management with powerful automation and intuitive tools.</p>
                <div class="benefit-item">
                    <div class="benefit-icon"><i class="fas fa-robot"></i></div>
                    <div><h6>Automates HR Work</h6><p>Eliminate repetitive tasks with automated workflows for onboarding, leave approval, and payroll processing.</p></div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="background:#ECFDF5;color:#059669"><i class="fas fa-clock"></i></div>
                    <div><h6>Saves Time & Effort</h6><p>Reduce HR admin work by 70%. Focus on people strategy instead of paperwork and spreadsheets.</p></div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="background:#FEF2F2;color:#DC2626"><i class="fas fa-bug-slash"></i></div>
                    <div><h6>Reduces Manual Errors</h6><p>Automated calculations ensure accurate payroll, tax deductions, and attendance tracking every time.</p></div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="background:#F5F3FF;color:#7C3AED"><i class="fas fa-database"></i></div>
                    <div><h6>Centralized Employee Data</h6><p>All employee information in one secure place. Access records, documents, and history instantly.</p></div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="background:#FFF7ED;color:#EA580C"><i class="fas fa-file-chart-line"></i></div>
                    <div><h6>Easy HR Reporting</h6><p>Generate comprehensive reports on attendance, payroll, performance, and workforce analytics in seconds.</p></div>
                </div>
                <div class="benefit-item">
                    <div class="benefit-icon" style="background:#ECFEFF;color:#0891B2"><i class="fas fa-lock"></i></div>
                    <div><h6>Secure Cloud System</h6><p>Enterprise-grade security with encrypted data, role-based access, and automatic daily backups.</p></div>
                </div>
            </div>
            <div class="col-lg-6 fade-up" style="transition-delay:.2s">
                <div class="benefits-image">
                    <div class="benefits-graphic">
                        <div class="big-icon"><i class="fas fa-chart-line"></i></div>
                        <h4 style="color:var(--gray-800);font-weight:800;margin-bottom:4px">Measurable Results</h4>
                        <p style="color:var(--gray-500);font-size:.9rem;margin-bottom:0">Companies using SaaS HRMS report</p>
                        <div class="benefits-counter">
                            <div class="counter-box"><div class="num">70%</div><div class="txt">Less Admin Work</div></div>
                            <div class="counter-box"><div class="num">99%</div><div class="txt">Payroll Accuracy</div></div>
                            <div class="counter-box"><div class="num">3x</div><div class="txt">Faster Onboarding</div></div>
                            <div class="counter-box"><div class="num">50%</div><div class="txt">Cost Savings</div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ TESTIMONIALS ============ -->
<section class="lp-section testimonials-section" id="testimonials">
    <div class="container">
        <div class="text-center fade-up">
            <span class="section-label">Customer Stories</span>
            <h2 class="section-title">Loved by HR teams everywhere</h2>
            <p class="section-subtitle">See what HR professionals and business leaders are saying about SaaS HRMS.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 fade-up">
                <div class="testimonial-card">
                    <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testimonial-text">"SaaS HRMS transformed our HR department. Payroll that took 3 days now completes in 2 hours. The automation is incredible and the support team is always responsive."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar" style="background:var(--brand)">RS</div>
                        <div><div class="testimonial-name">Rajesh Subramaniam</div><div class="testimonial-role">HR Director, TechNova Solutions</div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:.1s">
                <div class="testimonial-card">
                    <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testimonial-text">"We evaluated 10+ HRMS solutions before choosing SaaS HRMS. The multi-tenant architecture and role-based access made it perfect for our growing organization of 500+ employees."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar" style="background:#7C3AED">AM</div>
                        <div><div class="testimonial-name">Anita Mehta</div><div class="testimonial-role">COO, CloudFirst Enterprises</div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:.2s">
                <div class="testimonial-card">
                    <div class="testimonial-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                    <p class="testimonial-text">"The employee self-service portal is a game changer. Our employees love being able to view payslips, apply for leave, and track attendance from their phones. It reduced HR queries by 60%."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar" style="background:#059669">VK</div>
                        <div><div class="testimonial-name">Vikram Khanna</div><div class="testimonial-role">Founder, StartupBridge Inc</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ PRICING ============ -->
<section class="lp-section pricing-section" id="pricing">
    <div class="container">
        <div class="text-center fade-up">
            <span class="section-label">Simple Pricing</span>
            <h2 class="section-title">Plans that scale with your business</h2>
            <p class="section-subtitle">Start free, upgrade when you're ready. No hidden fees, cancel anytime.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <!-- Starter -->
            <div class="col-lg-4 col-md-6 fade-up">
                <div class="pricing-card">
                    <div class="plan-name">Starter</div>
                    <div class="plan-desc">Perfect for small teams getting started</div>
                    <div class="plan-price"><span class="currency">$</span>29<span class="period">/month</span></div>
                    <div class="plan-billing">Billed annually. $39/mo if billed monthly.</div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> Up to 25 employees</li>
                        <li><i class="fas fa-check"></i> Employee management</li>
                        <li><i class="fas fa-check"></i> Attendance tracking</li>
                        <li><i class="fas fa-check"></i> Leave management</li>
                        <li><i class="fas fa-check"></i> Basic payroll</li>
                        <li><i class="fas fa-check"></i> Email support</li>
                        <li class="disabled"><i class="fas fa-xmark"></i> Performance reviews</li>
                        <li class="disabled"><i class="fas fa-xmark"></i> Custom reports</li>
                    </ul>
                    <a href="#trial" class="btn btn-brand-outline w-100">Start Free Trial</a>
                </div>
            </div>
            <!-- Business -->
            <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:.1s">
                <div class="pricing-card popular">
                    <div class="popular-badge">POPULAR</div>
                    <div class="plan-name">Business</div>
                    <div class="plan-desc">For growing companies with advanced needs</div>
                    <div class="plan-price"><span class="currency">$</span>79<span class="period">/month</span></div>
                    <div class="plan-billing">Billed annually. $99/mo if billed monthly.</div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> Up to 200 employees</li>
                        <li><i class="fas fa-check"></i> Everything in Starter</li>
                        <li><i class="fas fa-check"></i> Advanced payroll & tax</li>
                        <li><i class="fas fa-check"></i> Performance tracking</li>
                        <li><i class="fas fa-check"></i> Custom reports</li>
                        <li><i class="fas fa-check"></i> Onboarding workflows</li>
                        <li><i class="fas fa-check"></i> Priority support</li>
                        <li><i class="fas fa-check"></i> API access</li>
                    </ul>
                    <a href="#trial" class="btn btn-brand w-100">Start Free Trial</a>
                </div>
            </div>
            <!-- Enterprise -->
            <div class="col-lg-4 col-md-6 fade-up" style="transition-delay:.2s">
                <div class="pricing-card">
                    <div class="plan-name">Enterprise</div>
                    <div class="plan-desc">For large organizations with custom requirements</div>
                    <div class="plan-price"><span class="currency">$</span>199<span class="period">/month</span></div>
                    <div class="plan-billing">Billed annually. Custom pricing available.</div>
                    <ul class="plan-features">
                        <li><i class="fas fa-check"></i> Unlimited employees</li>
                        <li><i class="fas fa-check"></i> Everything in Business</li>
                        <li><i class="fas fa-check"></i> Multi-company support</li>
                        <li><i class="fas fa-check"></i> Advanced analytics</li>
                        <li><i class="fas fa-check"></i> Custom integrations</li>
                        <li><i class="fas fa-check"></i> Dedicated account manager</li>
                        <li><i class="fas fa-check"></i> SLA guarantee</li>
                        <li><i class="fas fa-check"></i> On-premise deployment</li>
                    </ul>
                    <a href="#" class="btn btn-brand-outline w-100" data-bs-toggle="modal" data-bs-target="#demoModal">Contact Sales</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ FREE TRIAL ============ -->
<section class="trial-section" id="trial">
    <div class="container fade-up">
        <h2>Start your free 14-day trial today</h2>
        <p>No credit card required. Set up your account in under 5 minutes and start managing your workforce smarter.</p>
        <a href="<?php echo APP_URL; ?>/login.php" class="btn btn-white"><i class="fas fa-rocket me-2"></i>Start Free Trial</a>
        <div class="trial-features">
            <span><i class="fas fa-check-circle"></i> No credit card needed</span>
            <span><i class="fas fa-check-circle"></i> 14 days free access</span>
            <span><i class="fas fa-check-circle"></i> Full feature access</span>
            <span><i class="fas fa-check-circle"></i> Cancel anytime</span>
        </div>
    </div>
</section>

<!-- ============ CTA ============ -->
<section class="cta-section">
    <div class="container fade-up">
        <h2>Start managing your workforce smarter with SaaS HRMS</h2>
        <p>Join 500+ companies who already trust SaaS HRMS for their HR operations.</p>
        <div class="cta-buttons">
            <a href="#trial" class="btn btn-brand"><i class="fas fa-rocket me-2"></i>Start Free Trial</a>
            <a href="#" class="btn btn-brand-outline" style="border-color:rgba(255,255,255,.3);color:#fff" data-bs-toggle="modal" data-bs-target="#demoModal"><i class="fas fa-calendar me-2"></i>Book a Demo</a>
        </div>
    </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="lp-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand"><i class="fas fa-cube"></i> SaaS HRMS</div>
                <p class="footer-desc">Smart HR Management for Modern Companies. Automate your HR processes and focus on what matters most - your people.</p>
                <div class="footer-social">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <div class="footer-heading">Product</div>
                <ul class="footer-links">
                    <li><a href="#features">Features</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#preview">Product Tour</a></li>
                    <li><a href="#testimonials">Reviews</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <div class="footer-heading">Company</div>
                <ul class="footer-links">
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <div class="footer-heading">Legal</div>
                <ul class="footer-links">
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Security</a></li>
                    <li><a href="#">GDPR</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <div class="footer-heading">Support</div>
                <ul class="footer-links">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">API Reference</a></li>
                    <li><a href="<?php echo APP_URL; ?>/login.php">Login</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?php echo date('Y'); ?> SaaS HRMS. All rights reserved.</span>
            <span>Made with <i class="fas fa-heart" style="color:#EF4444"></i> for modern HR teams</span>
        </div>
    </div>
</footer>

<!-- ============ DEMO MODAL ============ -->
<div class="modal fade demo-modal" id="demoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" style="font-weight:800"><i class="fas fa-calendar-check me-2"></i>Book a Demo</h5>
                    <p class="mb-0" style="font-size:.85rem;opacity:.8">See SaaS HRMS in action with a personalized walkthrough</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="demoForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Name *</label>
                            <input type="text" class="form-control" placeholder="Acme Corp" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Work Email *</label>
                            <input type="email" class="form-control" placeholder="john@company.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" placeholder="+91 98765 43210" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company Size</label>
                            <select class="form-select" style="border-radius:8px;border:1.5px solid var(--gray-200);padding:10px 14px;font-size:.9rem">
                                <option>1-25 employees</option>
                                <option>26-100 employees</option>
                                <option>101-500 employees</option>
                                <option>500+ employees</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Preferred Time</label>
                            <select class="form-select" style="border-radius:8px;border:1.5px solid var(--gray-200);padding:10px 14px;font-size:.9rem">
                                <option>Morning (9AM-12PM)</option>
                                <option>Afternoon (12PM-4PM)</option>
                                <option>Evening (4PM-7PM)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" rows="3" placeholder="Tell us about your HR challenges..."></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-brand w-100 py-3"><i class="fas fa-paper-plane me-2"></i>Request Demo</button>
                        </div>
                    </div>
                </form>
                <div id="demoSuccess" style="display:none;text-align:center;padding:40px 20px">
                    <div style="font-size:3rem;color:#059669;margin-bottom:16px"><i class="fas fa-check-circle"></i></div>
                    <h4 style="font-weight:800;color:var(--gray-800)">Demo Request Submitted!</h4>
                    <p style="color:var(--gray-500)">Our team will reach out within 24 hours to schedule your personalized demo.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Navbar scroll effect
window.addEventListener('scroll', function() {
    document.querySelector('.lp-navbar').classList.toggle('scrolled', window.scrollY > 50);
});

// Scroll animations
var observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.fade-up').forEach(function(el) { observer.observe(el); });

// Preview tabs
function showPanel(name) {
    document.querySelectorAll('.preview-tab').forEach(function(t) { t.classList.remove('active'); });
    document.querySelectorAll('.panel').forEach(function(p) { p.classList.remove('active'); });
    document.getElementById('panel-' + name).classList.add('active');
    event.target.classList.add('active');
}

// Demo form submit
document.getElementById('demoForm').addEventListener('submit', function(e) {
    e.preventDefault();
    this.style.display = 'none';
    document.getElementById('demoSuccess').style.display = 'block';
});

// Close navbar on mobile after click
document.querySelectorAll('.navbar-nav .nav-link').forEach(function(link) {
    link.addEventListener('click', function() {
        var collapse = document.querySelector('.navbar-collapse');
        if (collapse.classList.contains('show')) {
            new bootstrap.Collapse(collapse).hide();
        }
    });
});
</script>
</body>
</html>
