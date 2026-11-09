@extends('layouts.app')

@section('title', 'بوابة الوظائف وفرص التدريب المهني والتقني | NextStep AI')

@push('styles')
<style>

        :root {
            --primary: #2166FF;
            --primary-dark: #1535C6;
            --cobalt: #0D226B;
            --navy-deep: #071233;
            --navy-surface: #0A1B44;
            --accent-cyan: #00DCDC;
            --accent-glow: rgba(0, 220, 220, 0.45);
            --bg-page: #F8FAFC;
            --surface: #FFFFFF;
            --surface-hover: #FAFCFF;
            --border: #E2E8F0;
            --border-light: #F1F5F9;
            --text-main: #0F172A;
            --text-muted: #64748B;
            --text-light: #94A3B8;
            --radius-lg: 24px;
            --radius-md: 16px;
            --radius-sm: 10px;
            --shadow-sm: 0 4px 14px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 10px 30px rgba(15, 23, 42, 0.07);
            --shadow-hover: 0 20px 48px rgba(33, 102, 255, 0.14);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background: #F8FAFC;
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.7;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            margin: 0;
            padding: 0;
            padding-top: 85px;
        }

        /* Transparent Header Setup */
        header.site-header {
            background: transparent !important;
            background-color: transparent !important;
            border: none !important;
            box-shadow: none !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        /* Container */
        .public-page-wrapper {
            max-width: 1520px;
            margin: 0 auto;
            padding: 24px 32px 90px;
            width: 100%;
            flex: 1;
            box-sizing: border-box;
        }

        /* =========================================================
           1. HERO BANNER — Ultra Professional Royal Navy Enterprise
           ========================================================= */
        .jobs-hero {
            background: radial-gradient(circle at 80% 20%, #1535C6 0%, #0B1B4A 45%, #071233 100%);
            color: #FFFFFF;
            border-radius: 28px;
            padding: 60px 48px;
            position: relative;
            overflow: hidden;
            margin-bottom: 40px;
            box-shadow: 0 24px 60px rgba(7, 18, 51, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .jobs-hero::before {
            content: '';
            position: absolute;
            top: -100px;
            right: 15%;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(0, 220, 220, 0.25) 0%, transparent 68%);
            border-radius: 50%;
            pointer-events: none;
        }

        .jobs-hero::after {
            content: '';
            position: absolute;
            bottom: -120px;
            left: 10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(33, 102, 255, 0.28) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 8px 22px;
            border-radius: 9999px;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--accent-cyan);
            border: 1px solid rgba(0, 220, 220, 0.35);
            margin-bottom: 22px;
            box-shadow: 0 4px 20px rgba(0, 220, 220, 0.18);
        }

        .hero-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent-cyan);
            box-shadow: 0 0 10px var(--accent-cyan);
            animation: pulseCyan 2s infinite ease-in-out;
        }

        @keyframes pulseCyan {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.35); opacity: 0.6; }
        }

        .jobs-hero h1 {
            font-size: clamp(30px, 4.4vw, 44px);
            font-weight: 900;
            line-height: 1.35;
            margin-bottom: 16px;
            letter-spacing: -0.5px;
        }

        .jobs-hero h1 span {
            color: var(--accent-cyan);
            text-shadow: 0 0 24px rgba(0, 220, 220, 0.4);
        }

        .jobs-hero p {
            font-size: 17px;
            color: rgba(255, 255, 255, 0.88);
            max-width: 820px;
            margin-bottom: 34px;
            line-height: 1.8;
            font-weight: 500;
        }

        /* Modern Search Input Container */
        .hero-search-box {
            max-width: 820px;
            position: relative;
            z-index: 5;
            display: flex;
            align-items: center;
            background: #FFFFFF;
            border-radius: 20px;
            padding: 8px 10px 8px 24px;
            box-shadow: 0 16px 44px rgba(0, 0, 0, 0.28);
            border: 2px solid transparent;
            transition: all 0.25s ease;
        }

        .hero-search-box:focus-within {
            border-color: var(--primary);
            box-shadow: 0 20px 50px rgba(33, 102, 255, 0.35);
        }

        .hero-search-box svg {
            width: 24px;
            height: 24px;
            stroke: var(--primary);
            flex-shrink: 0;
            margin-left: 14px;
        }

        .hero-search-input {
            width: 100%;
            height: 50px;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 16px;
            font-weight: 600;
            color: var(--text-main);
            background: transparent;
        }

        .hero-search-input::placeholder {
            color: #94A3B8;
        }

        .hero-search-btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #FFFFFF;
            border: none;
            padding: 13px 32px;
            border-radius: 14px;
            font-family: inherit;
            font-size: 15.5px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.25s ease;
            white-space: nowrap;
            box-shadow: 0 4px 14px rgba(33, 102, 255, 0.35);
        }

        .hero-search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(33, 102, 255, 0.45);
        }

        /* =========================================================
           2. QUICK STATS ROW — High-End Metric Cards
           ========================================================= */
        .jobs-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
            margin-bottom: 38px;
        }

        .job-stat-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 22px;
            padding: 24px 26px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .job-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: #BFDBFE;
        }

        .job-stat-icon-wrap {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.25s ease;
        }

        .job-stat-card:hover .job-stat-icon-wrap {
            transform: scale(1.08);
        }

        .job-stat-icon-wrap svg {
            width: 26px;
            height: 26px;
        }

        .job-stat-icon-wrap.blue {
            background: #EEF4FF;
            color: #2166FF;
            border: 1px solid #DBEAFE;
        }

        .job-stat-icon-wrap.emerald {
            background: #ECFDF5;
            color: #059669;
            border: 1px solid #A7F3D0;
        }

        .job-stat-icon-wrap.amber {
            background: #FFFBEB;
            color: #D97706;
            border: 1px solid #FDE68A;
        }

        .job-stat-icon-wrap.purple {
            background: #F5F3FF;
            color: #7C3AED;
            border: 1px solid #DDD6FE;
        }

        .job-stat-info h4 {
            font-size: 26px;
            font-weight: 900;
            color: var(--text-main);
            margin: 0 0 2px;
            font-family: 'Poppins', 'Cairo', sans-serif;
            letter-spacing: -0.5px;
        }

        .job-stat-info p {
            font-size: 13.5px;
            color: var(--text-muted);
            margin: 0;
            font-weight: 700;
        }

        /* =========================================================
           3. FILTER SECTION — Clean Pills & Dropdowns
           ========================================================= */
        .jobs-filter-section {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 24px;
            padding: 24px 30px;
            margin-bottom: 34px;
            box-shadow: var(--shadow-sm);
        }

        .filter-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border-light);
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-tabs-row {
            display: flex;
            align-items: center;
            gap: 10px;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 4px;
        }
        .filter-tabs-row::-webkit-scrollbar { display: none; }

        .filter-tab-pill {
            background: #F8FAFC;
            border: 1.5px solid var(--border);
            color: #475569;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            padding: 9px 20px;
            border-radius: 9999px;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.22s ease;
        }

        .filter-tab-pill:hover {
            background: #EEF4FF;
            color: var(--primary);
            border-color: #BFDBFE;
            transform: translateY(-1px);
        }

        .filter-tab-pill.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #FFFFFF;
            border-color: var(--primary);
            box-shadow: 0 4px 14px rgba(33, 102, 255, 0.3);
        }

        .results-count-pill {
            font-size: 13px;
            font-weight: 700;
            color: var(--primary);
            background: #EEF4FF;
            border: 1px solid #DBEAFE;
            padding: 6px 16px;
            border-radius: 9999px;
            white-space: nowrap;
        }

        .filter-dropdowns-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr) auto;
            gap: 16px;
            align-items: center;
        }

        .select-input-wrapper {
            position: relative;
            width: 100%;
        }

        .filter-select {
            width: 100%;
            height: 46px;
            border-radius: 14px;
            border: 1.5px solid var(--border);
            padding: 0 16px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            background: #FFFFFF;
            outline: none;
            cursor: pointer;
            transition: all 0.2s ease;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: left 14px center;
            background-size: 16px;
        }

        .filter-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(33, 102, 255, 0.12);
        }

        .btn-reset-filters {
            height: 46px;
            padding: 0 22px;
            background: #F1F5F9;
            color: #475569;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-reset-filters:hover {
            background: #E2E8F0;
            color: var(--text-main);
            border-color: #CBD5E1;
        }

        /* =========================================================
           4. JOBS GRID & CARD DESIGN — Luxury Clean SaaS Cards
           ========================================================= */
        .jobs-cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(470px, 1fr));
            gap: 26px;
            margin-bottom: 60px;
        }

        .job-card {
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 24px;
            padding: 30px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .job-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .job-card:hover {
            transform: translateY(-5px);
            border-color: #BFDBFE;
            box-shadow: var(--shadow-hover);
        }

        .job-card:hover::before {
            opacity: 1;
        }

        .job-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .company-meta-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .company-logo-avatar {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            background: #EEF4FF;
            border: 1.5px solid #DBEAFE;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 20px;
            flex-shrink: 0;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 4px 12px rgba(33, 102, 255, 0.08);
        }

        .job-titles-box h3 {
            font-size: 18.5px;
            font-weight: 800;
            color: var(--text-main);
            margin: 0 0 4px;
            line-height: 1.35;
            unicode-bidi: isolate;
        }

        .job-company-name {
            font-size: 13.5px;
            color: var(--primary);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .job-type-pill {
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 9999px;
            background: #EEF4FF;
            color: var(--primary);
            border: 1px solid #DBEAFE;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .job-type-pill.remote {
            background: #ECFDF5;
            color: #059669;
            border-color: #A7F3D0;
        }

        .job-type-pill.internship {
            background: #FFFBEB;
            color: #D97706;
            border-color: #FDE68A;
        }

        .job-type-pill.hybrid {
            background: #F5F3FF;
            color: #7C3AED;
            border-color: #DDD6FE;
        }

        .job-description-excerpt {
            font-size: 14.5px;
            color: var(--text-muted);
            line-height: 1.75;
            margin-bottom: 20px;
            flex: 1;
        }

        .job-tags-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 22px;
        }

        .skill-chip {
            background: #F8FAFC;
            border: 1px solid var(--border);
            color: #334155;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            font-family: 'Poppins', 'Cairo', sans-serif;
            transition: all 0.2s;
        }

        .skill-chip:hover {
            background: #EEF4FF;
            color: var(--primary);
            border-color: #BFDBFE;
        }

        .job-card-footer {
            border-top: 1px solid var(--border-light);
            padding-top: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .job-salary-tag {
            font-size: 14px;
            font-weight: 800;
            color: #0F172A;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .job-salary-tag span {
            color: #059669;
            font-family: 'Poppins', 'Cairo', sans-serif;
        }

        .job-card-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-job-details {
            background: #F1F5F9;
            color: #334155;
            border: 1.5px solid var(--border);
            padding: 8px 18px;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-job-details:hover {
            background: #E2E8F0;
            color: #0F172A;
            border-color: #CBD5E1;
        }

        .btn-job-apply {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #FFFFFF;
            border: none;
            padding: 9px 22px;
            border-radius: 12px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.22s ease;
            box-shadow: 0 4px 14px rgba(33, 102, 255, 0.25);
        }

        .btn-job-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(33, 102, 255, 0.4);
        }

        /* =========================================================
           5. MODALS — Clean Modern Dialogs
           ========================================================= */
        .jobs-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(7, 18, 51, 0.65);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            z-index: 2500;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
        }

        .jobs-modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .jobs-modal-card {
            background: #FFFFFF;
            width: 100%;
            max-width: 680px;
            border-radius: 26px;
            box-shadow: 0 25px 60px rgba(7, 18, 51, 0.35);
            border: 1.5px solid var(--border);
            overflow: hidden;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            transform: scale(0.95);
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .jobs-modal-overlay.active .jobs-modal-card {
            transform: scale(1);
        }

        .modal-card-header {
            padding: 22px 28px;
            border-bottom: 1px solid var(--border-light);
            background: #FAFCFF;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-card-header h3 {
            font-size: 18.5px;
            font-weight: 800;
            color: #0F172A;
            margin: 0;
        }

        .modal-close-btn {
            background: #F1F5F9;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 12px;
            cursor: pointer;
            color: #64748B;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .modal-close-btn:hover {
            background: #FEE2E2;
            color: #DC2626;
        }

        .modal-card-body {
            padding: 28px;
            overflow-y: auto;
        }

        .modal-form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

        .form-full { grid-column: 1 / -1; }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-input {
            width: 100%;
            height: 46px;
            border-radius: 12px;
            border: 1.5px solid var(--border);
            padding: 0 16px;
            font-family: inherit;
            font-size: 14px;
            color: #0F172A;
            background: #FFFFFF;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(33, 102, 255, 0.12);
        }

        .modal-card-footer {
            padding: 18px 28px;
            border-top: 1px solid var(--border-light);
            background: #FAFCFF;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        /* =========================================================
           RESPONSIVE BREAKPOINTS
           ========================================================= */
        @media (max-width: 1200px) {
            .jobs-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .jobs-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 860px) {
            .public-page-wrapper {
                padding: 20px 20px 60px;
            }
            .filter-dropdowns-row {
                grid-template-columns: 1fr 1fr;
            }
            .filter-header-bar {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 600px) {
            .jobs-hero {
                padding: 40px 20px;
                border-radius: 20px;
            }
            .hero-search-box {
                flex-direction: column;
                padding: 10px;
                gap: 10px;
            }
            .hero-search-btn {
                width: 100%;
            }
            .jobs-stats-grid {
                grid-template-columns: 1fr;
            }
            .filter-dropdowns-row {
                grid-template-columns: 1fr;
            }
            .modal-form-grid {
                grid-template-columns: 1fr;
            }
        }
nav[role="navigation"] > div:first-child { display: none; }          /* نسخة الموبايل المكررة */
nav[role="navigation"] > div:last-child > div:first-child { display: none; } /* نص "Showing x to y" */
nav[role="navigation"] span.relative.z-0,
nav[role="navigation"] span.inline-flex {
    display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; direction: rtl;
}
nav[role="navigation"] a,
nav[role="navigation"] span[aria-current] span,
nav[role="navigation"] span[aria-disabled] span {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 42px; height: 42px; padding: 0 14px;
    border: 1.5px solid #E2E8F0; border-radius: 12px;
    background: #fff; color: #334155; font-weight: 700; font-size: 14px;
    text-decoration: none; transition: all .2s;
}
nav[role="navigation"] a:hover { background: #EEF4FF; color: #2166FF; border-color: #BFDBFE; }
nav[role="navigation"] span[aria-current] span {
    background: linear-gradient(135deg, #2166FF, #1535C6); color: #fff; border-color: #2166FF;
}
nav[role="navigation"] span[aria-disabled] span { opacity: .5; }
nav[role="navigation"] svg { width: 16px; height: 16px; }
    a.filter-tab-pill, a.btn-job-apply, a.btn-reset-filters { text-decoration: none; }
    .job-description-excerpt, .modal-desc { white-space: pre-line; }
</style>
@endpush

@section('content')
@php
    $workLabels = ['onsite' => 'حضوري', 'remote' => 'عن بُعد', 'hybrid' => 'هجين'];
    $keep = fn (array $over) => route('jobs.index', array_filter(
        array_merge(['q' => $q, 'mode' => $mode, 'source' => $source, 'exp' => $exp, 'loc' => $loc], $over),
        fn ($v) => $v !== null && $v !== '' && $v !== 'all'
    ));
@endphp

{{-- حقول الفلترة كلها ترتبط بهذا الفورم عبر form="jobsFilterForm" --}}
<form id="jobsFilterForm" method="GET" action="{{ route('jobs.index') }}">
    <input type="hidden" name="mode" value="{{ $mode }}">
</form>

<main class="public-page-wrapper">

    <!-- 1. HERO BANNER -->
    <section class="jobs-hero">
        <div class="hero-badge-pill">
            <span class="hero-badge-dot"></span>
            <span>بوابة الوظائف والتدريب التعاوني المعتمدة {{ now()->year }}</span>
        </div>
        <h1>وظائف وتدريب يؤسس لمستقبلك المهني</h1>
        <p>
            استكشف مئات الفرص الوظيفية وبرامج التدريب التقني المعتمدة مع كبرى الشركات والمؤسسات الشريكة، المصممة لمطابقة قدراتك ومهاراتك الأكاديمية.
        </p>

        <div class="hero-search-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" form="jobsFilterForm" name="q" value="{{ $q }}" class="hero-search-input" id="jobsKeywordInput" placeholder="ابحث باسم الوظيفة، المسمى، أو الشركة (مثال: ذكاء اصطناعي، React، أمن سيبراني...)">
            <button type="submit" form="jobsFilterForm" class="hero-search-btn">بحث الفرص</button>
        </div>
    </section>

    <!-- 2. QUICK STATS ROW -->
    <section class="jobs-stats-grid">
        <div class="job-stat-card">
            <div class="job-stat-icon-wrap blue">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                </svg>
            </div>
            <div class="job-stat-info">
                <h4>{{ number_format($stats['total']) }}</h4>
                <p>فرصة وظيفية نشطة</p>
            </div>
        </div>

        <div class="job-stat-card">
            <div class="job-stat-icon-wrap emerald">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
            </div>
            <div class="job-stat-info">
                <h4>{{ number_format($stats['remote']) }}</h4>
                <p>وظائف عن بُعد (Remote)</p>
            </div>
        </div>

        <div class="job-stat-card">
            <div class="job-stat-icon-wrap amber">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
            </div>
            <div class="job-stat-info">
                <h4>{{ number_format($stats['internship']) }}</h4>
                <p>تدريب صيفي وتعاوني</p>
            </div>
        </div>

        <div class="job-stat-card">
            <div class="job-stat-icon-wrap purple">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18M3 7v14M21 7v14M6 11h2M6 15h2M16 11h2M16 15h2M10 21v-4h4v4M12 3l9 4H3l9-4z"></path>
                </svg>
            </div>
            <div class="job-stat-info">
                <h4>{{ number_format($stats['companies']) }}</h4>
                <p>شركة ومؤسسة</p>
            </div>
        </div>
    </section>

    <!-- 3. FILTER SECTION -->
    <section class="jobs-filter-section">
        <div class="filter-header-bar">
            <div class="filter-tabs-row" id="workModeTabs">
                @foreach (['all' => 'كافة الأنماط', 'remote' => 'عن بُعد (Remote)', 'onsite' => 'حضوري (On-site)', 'hybrid' => 'هجين (Hybrid)', 'internship' => 'تدريب تعاوني'] as $key => $label)
                    <a href="{{ $keep(['mode' => $key]) }}" class="filter-tab-pill {{ $mode === $key ? 'active' : '' }}">{{ $label }}@if($key === 'all') ({{ number_format($stats['total']) }})@endif</a>
                @endforeach
            </div>
            <span class="results-count-pill" id="resultsCountBadge">عرض {{ $jobs->total() }} وظيفة متاحة</span>
        </div>

        <div class="filter-dropdowns-row">
            <select class="filter-select" form="jobsFilterForm" name="source" onchange="this.form.submit()">
                <option value="all">كافة المصادر</option>
                @foreach ($sources as $s)
                    <option value="{{ $s->id }}" @selected((string) $source === (string) $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>

            <select class="filter-select" form="jobsFilterForm" name="exp" onchange="this.form.submit()">
                <option value="all">كافة مستويات الخبرة</option>
                @foreach ($levels as $lvl)
                    <option value="{{ $lvl }}" @selected($exp === $lvl)>{{ $lvl }}</option>
                @endforeach
            </select>

            <select class="filter-select" form="jobsFilterForm" name="loc" onchange="this.form.submit()">
                <option value="all">كافة المدن والدول</option>
                @foreach ($places as $p)
                    <option value="{{ $p }}" @selected($loc === $p)>{{ $p }}</option>
                @endforeach
            </select>

            <a href="{{ route('jobs.index') }}" class="btn-reset-filters">إعادة ضبط</a>
        </div>
    </section>

    <!-- 4. JOBS GRID -->
    <div class="jobs-cards-grid" id="jobsGridContainer">
        @forelse ($jobs as $job)
            @php
                $place   = $job->city ?: ($job->location_text ?: $job->country);
                $isIntern = $job->employment_type && preg_match('/intern|training/i', $job->employment_type);
                $pillCls = $isIntern ? 'internship' : ($job->workplace_type === 'remote' ? 'remote' : ($job->workplace_type === 'hybrid' ? 'hybrid' : ''));
                $pillTxt = $isIntern ? 'تدريب تعاوني' : ($workLabels[$job->workplace_type] ?? null);
                $initials = mb_strtoupper(mb_substr($job->company_name ?: $job->title, 0, 2));
                $salary = null;
                if ($job->salary_min || $job->salary_max) {
                    $salary = trim(
                        ($job->salary_min ? number_format($job->salary_min) : '') .
                        ($job->salary_min && $job->salary_max ? ' - ' : '') .
                        ($job->salary_max ? number_format($job->salary_max) : '') .
                        ' ' . $job->salary_currency
                    );
                }
            @endphp
            <article class="job-card">
                <div class="job-card-header">
                    <div class="company-meta-wrap">
                        <div class="company-logo-avatar">{{ $initials }}</div>
                        <div class="job-titles-box">
                            <h3><bdi>{{ $job->title }}</bdi></h3>
                            <span class="job-company-name">🏢 {{ $job->company_name ?: 'شركة غير محددة' }}@if($place) • {{ \Illuminate\Support\Str::limit($place, 40) }}@endif</span>
                        </div>
                    </div>
                    @if ($pillTxt)
                        <span class="job-type-pill {{ $pillCls }}">{{ $pillTxt }}</span>
                    @endif
                </div>
<p class="job-description-excerpt">{{ \Illuminate\Support\Str::limit((string) $job->clean_description, 220) ?:
'اضغط "التفاصيل" لعرض معلومات الفرصة.' }}</p>

                <div class="job-card-footer">
                    <div class="job-salary-tag">
                        @if ($salary) الراتب: <span>{{ $salary }}</span>
                        @elseif ($job->source_posted_at) 📅 <span>{{ $job->source_posted_at->format('Y-m-d') }}</span>
                        @endif
                    </div>
                    <div class="job-card-actions">
                        <button type="button" class="btn-job-details" onclick="openJobDetailsModal({{ $job->id }})">التفاصيل</button>
                        @if ($job->safe_apply_url)
                            <a class="btn-job-apply" href="{{ $job->safe_apply_url }}" target="_blank" rel="noopener noreferrer nofollow">تقديم الآن</a>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <div style="grid-column:1/-1;text-align:center;padding:50px 20px;background:#fff;border:1.5px solid var(--border);border-radius:24px;color:var(--text-muted);">
                لا توجد وظائف مطابقة حالياً. جرّب تغيير الفلاتر.
            </div>
        @endforelse
    </div>

    <div style="margin-bottom:40px;">{{ $jobs->links() }}</div>

</main>

<!-- ======================= DETAILS MODAL ======================= -->
<div class="jobs-modal-overlay" id="detailsModal">
    <div class="jobs-modal-card">
        <div class="modal-card-header">
            <div>
                <h3 id="detailsModalTitle">تفاصيل الفرصة الوظيفية</h3>
                <p style="font-size: 12.5px; color: var(--text-muted); margin: 2px 0 0;" id="detailsModalCompany"></p>
            </div>
            <button type="button" class="modal-close-btn" onclick="closeDetailsModal()">✕</button>
        </div>

        <div class="modal-card-body" id="detailsModalBody"></div>

        <div class="modal-card-footer">
            <button type="button" class="btn-reset-filters" onclick="closeDetailsModal()">إغلاق</button>
            <a class="btn-job-apply" id="detailsApplyBtn" href="#" target="_blank" rel="noopener noreferrer nofollow" style="display:none;">التقديم على هذه الفرصة</a>
        </div>
    </div>
</div>
@endsection

@php
    $detailsData = $jobs->getCollection()->mapWithKeys(fn ($j) => [
        $j->id => [
            'title'   => $j->title,
            'company' => ($j->company_name ?: 'شركة غير محددة'),
            'desc'    => \Illuminate\Support\Str::limit((string) $j->clean_description, 6000),
            'url'     => $j->safe_apply_url,
            'info'    => array_filter([
                'نوع الدوام' => $j->employment_type,
                'نمط العمل'  => ['onsite' => 'حضوري', 'remote' => 'عن بُعد', 'hybrid' => 'هجين'][$j->workplace_type] ?? null,
                'الموقع'     => $j->city ?: ($j->location_text ?: $j->country),
                'الخبرة'     => $j->experience_level ?: ($j->experience_min_years ? $j->experience_min_years . '+ سنوات' : null),
                'التعليم'    => $j->education_level,
                'اللغة'      => $j->language,
                'تاريخ النشر' => $j->source_posted_at?->format('Y-m-d'),
                'ينتهي في'   => $j->expires_at?->format('Y-m-d'),
            ]),
            'skills'  => $j->skills->map(fn ($s) => [
                'name'      => $s->name_ar ?: ($s->name_en ?: $s->name),
                'mandatory' => (bool) $s->pivot->is_mandatory,
            ])->values(),
        ],
    ]);
@endphp

@push('scripts')
<script>
    const JOBS = @json($detailsData);
    const esc = s => String(s ?? '').replace(/[&<>"']/g,
        c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

function openJobDetailsModal(id) {
    const j = JOBS[id];
    if (!j) return;

    document.getElementById('detailsModalTitle').textContent = j.title;
    document.getElementById('detailsModalCompany').textContent = j.company;

    const info = Object.entries(j.info || {}).map(([k, v]) => `
        <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:10px 14px;">
            <div style="font-size:12px;color:#64748B;font-weight:700;">${esc(k)}</div>
            <div style="font-size:14px;color:#0F172A;font-weight:700;">${esc(v)}</div>
        </div>`).join('');

    const skills = (j.skills || []).map(s => `
        <span class="skill-chip" style="${s.mandatory ? 'background:#EEF4FF;color:#2166FF;border-color:#BFDBFE;' : ''}">${esc(s.name)}</span>`).join('');

    document.getElementById('detailsModalBody').innerHTML = `
        ${info ? `<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-bottom:18px;">${info}</div>` : ''}
        ${skills ? `<h4 style="font-size:15px;font-weight:800;margin-bottom:10px;">المهارات المطلوبة</h4>
                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;">${skills}</div>` : ''}
        ${j.desc ? `<div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:14px;padding:18px;">
                    <h4 style="font-size:15px;font-weight:800;margin-bottom:6px;">نبذة عن الفرصة</h4>
                    <p class="modal-desc" style="font-size:14px;color:#475569;margin:0;line-height:1.7;">${esc(j.desc)}</p></div>` : ''}
        ${(!info && !skills && !j.desc) ? '<p style="color:#64748B;">لا تتوفر تفاصيل إضافية. اضغط "التقديم" لعرض الإعلان الأصلي.</p>' : ''}`;

    const btn = document.getElementById('detailsApplyBtn');
    if (j.url) { btn.href = j.url; btn.style.display = ''; } else { btn.style.display = 'none'; }

    document.getElementById('detailsModal').classList.add('active');
}

    function closeDetailsModal() {
        document.getElementById('detailsModal').classList.remove('active');
    }

    document.addEventListener('click', e => {
        if (e.target.classList.contains('jobs-modal-overlay')) closeDetailsModal();
    });
</script>
@endpush
