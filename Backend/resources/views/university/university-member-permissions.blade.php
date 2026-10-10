<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>الفريق والصلاحيات — لوحة تحكم الجامعة | NextStep AI</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Main CSS -->
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/admin-shell.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboardcss/settings-dashboard.css') }}">

  <!-- IMPORTANT: make sure a CSRF meta tag exists somewhere in <head> too,
       e.g. <meta name="csrf-token" content="{{ csrf_token() }}">
       (we already read csrf_token() via window.NextStepRoutes.csrfToken below,
       so this is optional but good practice if other scripts rely on the meta tag). -->

  <style>

    /* =========================================================
       GENERAL
    ========================================================= */

    .settings-stepper-wrapper {
      display: grid;
      grid-template-columns: 260px 1fr;
      gap: 2rem;
      align-items: start;
    }


    /* =========================================================
       STEPPER
    ========================================================= */

    .settings-stepper {
      background: var(--white);
      border-radius: var(--radius);
      padding: 1.5rem 1.25rem;
      box-shadow: var(--shadow);
      position: sticky;
      top: 90px;
      border: 1px solid rgba(47,107,255,0.04);
    }

    .settings-stepper h3 {
      font-size: 1rem;
      font-weight: 700;
      color: var(--gray);
      margin-bottom: 1.5rem;
      padding-bottom: .75rem;
      border-bottom: 1px solid var(--gray-bg);
    }

    .settings-stepper ul {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: .3rem;
      padding: 0;
      margin: 0;
    }

    .stepper-item-settings {
      display: flex;
      align-items: center;
      gap: .75rem;
      padding: .8rem;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: .2s ease;
      border: none;
      background: transparent;
      width: 100%;
      text-align: right;
    }

    .stepper-item-settings:hover {
      background: var(--gray-bg);
      transform: translateX(-2px);
    }

    .stepper-item-settings.active {
      background: rgba(47,107,255,0.07);
    }

    .stepper-item-settings.active h4 {
      color: var(--blue);
    }

    .stepper-dot {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: 2px solid var(--gray-light);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: .2s ease;
    }

    .stepper-item-settings.active .stepper-dot {
      border-color: var(--blue);
      background: var(--blue);
    }

    .stepper-item-settings.active .dot-inner {
      background: white;
    }

    .dot-inner {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: var(--gray-light);
    }

    .stepper-item-settings h4 {
      font-size: .9rem;
      font-weight: 700;
      color: var(--navy);
      margin: 0;
    }

    .stepper-item-settings p {
      font-size: .74rem;
      color: var(--gray);
      margin-top: .1rem;
      margin-bottom: 0;
    }


    /* =========================================================
       MAIN SECTIONS
    ========================================================= */

    .settings-section {
      background: var(--white);
      border-radius: var(--radius);
      padding: 1.75rem 2rem;
      box-shadow: var(--shadow);
      border: 1px solid rgba(47,107,255,0.04);
    }

    .settings-section-title {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--navy);
      display: flex;
      align-items: center;
      gap: .75rem;
      padding-bottom: .9rem;
      border-bottom: 2px solid var(--gray-bg);
      margin-bottom: 1.5rem;
    }

    .section-hint {
      font-size: .78rem;
      font-weight: 400;
      color: var(--gray);
      margin-right: auto;
    }


    /* =========================================================
       TEAM STATS
    ========================================================= */

    .team-stats {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1rem;
      margin-bottom: 1.5rem;
    }

    .team-stat {
      border: 1px solid var(--gray-bg);
      border-radius: var(--radius-sm);
      padding: 1rem;
      background: #fff;
      transition: .2s ease;
    }

    .team-stat:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 18px rgba(0,0,0,.05);
    }

    .team-stat-label {
      font-size: .76rem;
      color: var(--gray);
      margin-bottom: .35rem;
    }

    .team-stat-number {
      font-size: 1.45rem;
      font-weight: 800;
      color: var(--navy);
    }

    .team-stat-number.blue {
      color: var(--blue);
    }

    .team-stat-number.green {
      color: #0F9D6F;
    }

    .team-stat-number.gold {
      color: var(--gold);
    }


    /* =========================================================
       SEARCH
    ========================================================= */

    .members-tools {
      display: flex;
      gap: .75rem;
      margin-bottom: 1rem;
      align-items: center;
    }

    .search-box {
      position: relative;
      flex: 1;
    }

    .search-box input {
      width: 100%;
      padding: .7rem 2.5rem .7rem 1rem;
      border: 1px solid var(--gray-bg);
      border-radius: var(--radius-sm);
      font-family: 'Cairo', sans-serif;
      outline: none;
      font-size: .88rem;
      box-sizing: border-box;
    }

    .search-box input:focus {
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(47,107,255,.1);
    }

    .search-icon {
      position: absolute;
      right: .8rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray);
    }

    .filter-select {
      padding: .7rem .9rem;
      border: 1px solid var(--gray-bg);
      border-radius: var(--radius-sm);
      font-family: 'Cairo', sans-serif;
      outline: none;
      background: white;
      color: var(--gray-dark);
      min-width: 145px;
    }


    /* =========================================================
       TABLE
    ========================================================= */

    .table-wrapper {
      overflow-x: auto;
    }

    .mini-table {
      width: 100%;
      border-collapse: collapse;
      font-size: .88rem;
    }

    .mini-table thead th {
      text-align: right;
      padding: 11px 12px;
      font-weight: 700;
      color: var(--gray);
      font-size: .72rem;
      border-bottom: 2px solid var(--gray-bg);
      white-space: nowrap;
    }

    .mini-table tbody td {
      padding: 13px 12px;
      border-bottom: 1px solid var(--gray-bg);
      color: var(--gray-dark);
      white-space: nowrap;
    }

    .mini-table tbody tr:hover {
      background: #fafbff;
    }


    /* =========================================================
       MEMBER
    ========================================================= */

    .member-info {
      display: flex;
      align-items: center;
      gap: .7rem;
    }

    .member-avatar {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--blue), #6c8cff);
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: .82rem;
      flex-shrink: 0;
    }

    .member-name {
      font-weight: 700;
      color: var(--navy);
      font-size: .86rem;
    }

    .member-email {
      color: var(--gray);
      font-size: .73rem;
      margin-top: 1px;
    }


    /* =========================================================
       BADGES
    ========================================================= */

    .role-badge {
      display: inline-flex;
      align-items: center;
      padding: 4px 12px;
      border-radius: 60px;
      font-size: .72rem;
      font-weight: 700;
    }

    .role-badge.admin {
      background: rgba(47,107,255,.1);
      color: var(--blue);
    }

    .role-badge.editor {
      background: rgba(15,157,111,.1);
      color: #0F9D6F;
    }

    .status-pill-mini {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      font-size: .7rem;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 60px;
    }

    .status-pill-mini::before {
      content: "";
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: currentColor;
    }

    .status-pill-mini.active {
      background: rgba(22,192,136,.14);
      color: #0F9D6F;
    }

    .status-pill-mini.pending {
      background: rgba(180,121,12,.12);
      color: var(--gold);
    }

    .status-pill-mini.inactive {
      background: #FDEDEE;
      color: var(--red);
    }


    /* =========================================================
       ACTIONS
    ========================================================= */

    .actions-wrapper {
      display: flex;
      gap: .35rem;
      align-items: center;
    }

    .row-action-btn {
      background: transparent;
      border: none;
      color: var(--blue);
      cursor: pointer;
      font-size: .76rem;
      font-weight: 700;
      font-family: 'Cairo', sans-serif;
      padding: 5px 7px;
      border-radius: 6px;
      transition: .2s;
    }

    .row-action-btn:hover {
      background: rgba(47,107,255,.08);
    }

    .row-action-btn.danger {
      color: var(--red);
    }

    .row-action-btn.danger:hover {
      background: rgba(198,40,40,.07);
    }


    /* =========================================================
       FORM
    ========================================================= */

    .field-group {
      margin-bottom: 1.25rem;
    }

    .field-group label {
      display: block;
      font-weight: 700;
      font-size: .88rem;
      color: var(--navy);
      margin-bottom: .4rem;
    }

    .field-group input,
    .field-group select {
      width: 100%;
      padding: .7rem 1rem;
      border: 1px solid var(--gray-bg);
      border-radius: var(--radius-sm);
      font-family: 'Cairo', sans-serif;
      font-size: .9rem;
      outline: none;
      background: white;
      box-sizing: border-box;
    }

    .field-group input:focus,
    .field-group select:focus {
      border-color: var(--blue);
      box-shadow: 0 0 0 3px rgba(47,107,255,.12);
    }

    .form-row-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.25rem;
    }

    .field-hint {
      font-size: .78rem;
      color: var(--gray);
      margin-top: .3rem;
    }


    /* =========================================================
       BUTTONS
    ========================================================= */

    .btn-save-primary {
      background: var(--blue);
      color: white;
      border: none;
      padding: .7rem 1.5rem;
      border-radius: var(--radius-sm);
      font-weight: 700;
      font-size: .9rem;
      cursor: pointer;
      font-family: 'Cairo', sans-serif;
      transition: .2s;
    }

    .btn-save-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 5px 15px rgba(47,107,255,.2);
    }

    .btn-save-primary:disabled {
      opacity: .6;
      cursor: not-allowed;
      transform: none;
      box-shadow: none;
    }

    .btn-cancel-outline {
      background: transparent;
      color: var(--gray);
      border: 1px solid var(--gray-bg);
      padding: .7rem 1.4rem;
      border-radius: var(--radius-sm);
      font-weight: 600;
      font-size: .9rem;
      cursor: pointer;
      font-family: 'Cairo', sans-serif;
      transition: .2s;
    }

    .btn-cancel-outline:hover {
      background: var(--gray-bg);
    }


    /* =========================================================
       PANELS
    ========================================================= */

    .settings-panel {
      display: none;
      animation: settingsPanelFade .25s ease;
    }

    .settings-panel.active-panel {
      display: block;
    }

    @keyframes settingsPanelFade {
      from {
        opacity: 0;
        transform: translateY(6px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }


    /* =========================================================
       EMPTY / LOADING
    ========================================================= */

    .empty-state {
      text-align: center;
      padding: 2.5rem 1rem;
      color: var(--gray);
    }

    .empty-state-icon {
      width: 55px;
      height: 55px;
      border-radius: 50%;
      background: rgba(47,107,255,.08);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto .8rem;
      font-size: 1.4rem;
    }

    .empty-state h4 {
      color: var(--navy);
      margin-bottom: .3rem;
    }

    .empty-state p {
      font-size: .8rem;
    }


    /* =========================================================
       ROLES & PERMISSIONS
    ========================================================= */

    .roles-layout {
      display: grid;
      grid-template-columns: 245px 1fr;
      gap: 1.5rem;
    }

    .roles-list {
      border-left: 1px solid var(--gray-bg);
      padding-left: 1.25rem;
    }

    .roles-list-title {
      font-size: .78rem;
      font-weight: 700;
      color: var(--gray);
      margin-bottom: .7rem;
    }

    .role-select-card {
      width: 100%;
      display: flex;
      align-items: center;
      gap: .7rem;
      padding: .85rem .75rem;
      margin-bottom: .5rem;
      background: transparent;
      border: 1px solid transparent;
      border-radius: 10px;
      cursor: pointer;
      text-align: right;
      font-family: 'Cairo', sans-serif;
      transition: .2s ease;
    }

    .role-select-card:hover {
      background: var(--gray-bg);
    }

    .role-select-card.active {
      background: rgba(47,107,255,.07);
      border-color: rgba(47,107,255,.12);
    }

    .role-select-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      flex-shrink: 0;
    }

    .admin-icon {
      background: rgba(47,107,255,.1);
    }

    .editor-icon {
      background: rgba(15,157,111,.1);
    }

    .role-select-info {
      display: flex;
      flex-direction: column;
      flex: 1;
    }

    .role-select-info strong {
      font-size: .84rem;
      color: var(--navy);
    }

    .role-select-info span {
      font-size: .68rem;
      color: var(--gray);
      margin-top: 2px;
    }

    .role-arrow {
      color: var(--gray);
      font-size: .85rem;
    }

    .role-select-card.active .role-arrow {
      color: var(--blue);
    }


    /* =========================================================
       PERMISSIONS CONTAINER
    ========================================================= */

    .permissions-container {
      border: 1px solid var(--gray-bg);
      border-radius: 14px;
      overflow: hidden;
    }

    .permissions-header {
      padding: 1.2rem 1.3rem;
      background: #fafbff;
      border-bottom: 1px solid var(--gray-bg);
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
    }

    .permissions-header h3 {
      margin: 0;
      font-size: .98rem;
      color: var(--navy);
    }

    .permissions-header p {
      margin: .25rem 0 0;
      color: var(--gray);
      font-size: .74rem;
    }

    .permissions-count {
      text-align: center;
      background: white;
      border: 1px solid var(--gray-bg);
      border-radius: 10px;
      padding: .45rem .8rem;
      min-width: 80px;
    }

    .permissions-count strong {
      display: block;
      color: var(--blue);
      font-size: 1.1rem;
      line-height: 1.1;
    }

    .permissions-count span {
      color: var(--gray);
      font-size: .62rem;
    }


    /* =========================================================
       PERMISSION ITEM
    ========================================================= */

    .permission-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      padding: 1rem 1.25rem;
      border-bottom: 1px solid var(--gray-bg);
      transition: .2s ease;
    }

    .permission-item:hover {
      background: #fcfdff;
    }

    .permission-info {
      display: flex;
      align-items: center;
      gap: .75rem;
    }

    .permission-icon {
      width: 38px;
      height: 38px;
      border-radius: 10px;
      background: rgba(47,107,255,.07);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: .95rem;
    }

    .permission-title {
      font-size: .83rem;
      font-weight: 700;
      color: var(--navy);
    }

    .permission-description {
      color: var(--gray);
      font-size: .7rem;
      margin-top: .18rem;
    }


    /* =========================================================
       SWITCH
    ========================================================= */

    .permission-switch {
      position: relative;
      width: 44px;
      height: 24px;
      flex-shrink: 0;
      cursor: pointer;
    }

    .permission-switch input {
      display: none;
    }

    .permission-switch.disabled {
      cursor: not-allowed;
      opacity: .55;
    }

    .switch-slider {
      position: absolute;
      inset: 0;
      background: #d9dee8;
      border-radius: 30px;
      transition: .2s ease;
    }

    .switch-slider::before {
      content: "";
      position: absolute;
      width: 18px;
      height: 18px;
      right: 3px;
      top: 3px;
      background: white;
      border-radius: 50%;
      box-shadow: 0 1px 4px rgba(0,0,0,.15);
      transition: .2s ease;
    }

    .permission-switch input:checked + .switch-slider {
      background: var(--blue);
    }

    .permission-switch input:checked + .switch-slider::before {
      transform: translateX(-20px);
    }


    /* =========================================================
       PERMISSIONS FOOTER
    ========================================================= */

    .permissions-footer {
      padding: 1rem 1.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 1rem;
      background: #fafbff;
    }

    .permissions-footer span {
      color: var(--gray);
      font-size: .72rem;
    }


    /* =========================================================
       MODAL
    ========================================================= */

    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15,23,42,.45);
      backdrop-filter: blur(4px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      z-index: 9999;
    }

    .modal-overlay.show {
      display: flex;
    }

    .modal-box {
      width: 100%;
      max-width: 470px;
      background: white;
      border-radius: 18px;
      box-shadow: 0 20px 60px rgba(0,0,0,.18);
      padding: 1.5rem;
      animation: modalIn .2s ease;
    }

    @keyframes modalIn {

      from {
        opacity: 0;
        transform: scale(.96) translateY(8px);
      }

      to {
        opacity: 1;
        transform: scale(1) translateY(0);
      }

    }

    .modal-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1.2rem;
    }

    .modal-head h3 {
      color: var(--navy);
      font-size: 1.05rem;
      margin: 0;
    }

    .modal-close {
      width: 32px;
      height: 32px;
      border: none;
      background: var(--gray-bg);
      color: var(--gray);
      border-radius: 50%;
      cursor: pointer;
      font-size: 1rem;
    }

    .modal-footer {
      display: flex;
      justify-content: flex-start;
      gap: .6rem;
      margin-top: 1.3rem;
    }

    .danger-btn {
      background: var(--red);
      color: white;
      border: none;
      padding: .65rem 1.3rem;
      border-radius: var(--radius-sm);
      font-family: 'Cairo', sans-serif;
      font-weight: 700;
      cursor: pointer;
    }

    .danger-btn:disabled {
      opacity: .6;
      cursor: not-allowed;
    }


    /* =========================================================
       TOAST
    ========================================================= */

    .toast {
      position: fixed;
      bottom: 25px;
      left: 25px;
      min-width: 280px;
      max-width: 360px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 10px 35px rgba(0,0,0,.15);
      padding: .9rem 1rem;
      display: flex;
      align-items: center;
      gap: .7rem;
      transform: translateY(120px);
      opacity: 0;
      transition: .3s ease;
      z-index: 10000;
      border-right: 4px solid #16c088;
    }

    .toast.show {
      transform: translateY(0);
      opacity: 1;
    }

    .toast.error {
      border-right-color: var(--red);
    }

    .toast-icon {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: rgba(22,192,136,.12);
      color: #0F9D6F;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
    }

    .toast.error .toast-icon {
      background: #FDEDEE;
      color: var(--red);
    }

    .toast-text {
      font-size: .8rem;
      color: var(--navy);
      font-weight: 600;
    }


    /* =========================================================
       RESPONSIVE
    ========================================================= */

    @media (max-width: 1200px) {

      .settings-stepper-wrapper {
        grid-template-columns: 1fr;
      }

      .settings-stepper {
        position: relative;
        top: 0;
      }

      .settings-stepper ul {
        flex-direction: row;
        flex-wrap: wrap;
      }

      .stepper-item-settings {
        flex: 1;
        min-width: 170px;
      }

    }


    @media (max-width: 900px) {

      .roles-layout {
        grid-template-columns: 1fr;
      }

      .roles-list {
        border-left: none;
        padding-left: 0;
      }

      .role-select-card {
        display: inline-flex;
        width: calc(50% - .4rem);
        vertical-align: top;
      }

      .role-arrow {
        display: none;
      }

    }


    @media (max-width: 768px) {

      .settings-section {
        padding: 1.25rem;
      }

      .form-row-2 {
        grid-template-columns: 1fr;
      }

      .team-stats {
        grid-template-columns: 1fr;
      }

      .members-tools {
        flex-direction: column;
        align-items: stretch;
      }

      .filter-select {
        width: 100%;
      }

      .permissions-header {
        align-items: flex-start;
        flex-direction: column;
      }

      .permission-item {
        align-items: flex-start;
      }

      .permission-info {
        align-items: flex-start;
      }

      .permissions-footer {
        flex-direction: column;
        align-items: stretch;
      }

      .permissions-footer .btn-save-primary {
        width: 100%;
      }

      .admin-page-head {
        gap: .7rem;
        flex-direction: column;
        align-items: flex-start;
      }

      .settings-stepper ul {
        flex-direction: column;
      }

      .stepper-item-settings {
        min-width: unset;
      }

      .role-select-card {
        width: 100%;
      }

    }

  </style>

</head>

<body data-page="member-permissions">

<!-- =========================================================
     TOP BAR
========================================================= -->

<header class="admin-topbar" id="adminTopbar"></header>

<div class="admin-layout">

  <!-- =======================================================
       SIDEBAR
  ======================================================== -->

  <aside class="admin-sidebar" id="adminSidebar"></aside>

  <!-- =======================================================
       MAIN
  ======================================================== -->

  <main class="admin-main admin-main-content">

<!-- PAGE HEADER -->

<div class="admin-page-head">

  <div>

    <h1>
      الفريق والصلاحيات
    </h1>

    <p>
      إدارة أعضاء فريق الجامعة والتحكم في الأدوار والصلاحيات.
    </p>

  </div>


  <button
    type="button"
    class="btn-cancel-outline"
    onclick="window.location.href='{{ route('university.settings') }}'">

    ← رجوع للإعدادات

  </button>

</div>


<!-- =====================================================
     STEPPER
====================================================== -->

<div class="settings-stepper-wrapper">


  <aside class="settings-stepper">

    <h3>
      أقسام الفريق
    </h3>


    <ul id="stepperList">


      <!-- MEMBERS -->

      <li
        class="stepper-item-settings active"
        data-target="panelMembers">

        <span class="stepper-dot">
          <span class="dot-inner"></span>
        </span>

        <div>

          <h4>
            أعضاء الفريق
          </h4>

          <p>
            القائمة الحالية
          </p>

        </div>

      </li>


      <!-- INVITE -->

      <li
        class="stepper-item-settings"
        data-target="panelInvite">

        <span class="stepper-dot">
          <span class="dot-inner"></span>
        </span>

        <div>

          <h4>
            دعوة عضو
          </h4>

          <p>
            إضافة عضو جديد
          </p>

        </div>

      </li>


      <!-- ROLES -->

      <li
        class="stepper-item-settings"
        data-target="panelRoles">

        <span class="stepper-dot">
          <span class="dot-inner"></span>
        </span>

        <div>

          <h4>
            الأدوار والصلاحيات
          </h4>

          <p>
            ماذا يقدر يفعل كل دور
          </p>

        </div>

      </li>


    </ul>

  </aside>


  <div>


    <!-- ===================================================
         PANEL MEMBERS
    ==================================================== -->

    <section
      class="settings-section settings-panel active-panel"
      id="panelMembers">


      <div class="settings-section-title">

        أعضاء الفريق

        <span class="section-hint">
          إدارة أعضاء الفريق الحاليين
        </span>

      </div>


      <!-- STATS -->

      <div class="team-stats">


        <div class="team-stat">

          <div class="team-stat-label">
            إجمالي الأعضاء
          </div>

          <div
            class="team-stat-number blue"
            id="totalMembers">
            0
          </div>

        </div>


        <div class="team-stat">

          <div class="team-stat-label">
            الأعضاء النشطون
          </div>

          <div
            class="team-stat-number green"
            id="activeMembers">
            0
          </div>

        </div>


        <div class="team-stat">

          <div class="team-stat-label">
            دعوات معلّقة
          </div>

          <div
            class="team-stat-number gold"
            id="pendingMembers">
            0
          </div>

        </div>


      </div>


      <!-- SEARCH -->

      <div class="members-tools">


        <div class="search-box">

          <span class="search-icon">
            ⌕
          </span>

          <input
            type="text"
            id="memberSearch"
            placeholder="ابحث بالاسم أو البريد الإلكتروني...">

        </div>


        <select
          id="roleFilter"
          class="filter-select">

          <option value="all">
            كل الأدوار
          </option>

          <option value="admin">
            مدير الجامعة
          </option>

          <option value="editor">
            محرر المحتوى
          </option>

        </select>


      </div>


      <!-- TABLE -->

      <div class="table-wrapper">

        <table class="mini-table">


          <thead>

            <tr>

              <th>
                العضو
              </th>

              <th>
                الدور
              </th>

              <th>
                الحالة
              </th>

              <th>
                الإجراءات
              </th>

            </tr>

          </thead>


          <tbody id="membersBody">
          </tbody>


        </table>

      </div>


    </section>


    <!-- ===================================================
         PANEL INVITE
    ==================================================== -->

    <section
      class="settings-section settings-panel"
      id="panelInvite">


      <div class="settings-section-title">
        دعوة عضو جديد
      </div>


      <form id="inviteForm">


        <!-- اسم العضو -->
        <div class="field-group">

          <label for="inviteName">
            اسم العضو
          </label>

          <input
            type="text"
            id="inviteName"
            name="name"
            placeholder="أدخل اسم العضو"
            autocomplete="name"
            required>

        </div>


        <div class="form-row-2">


          <div class="field-group">

            <label for="inviteEmail">
              البريد الإلكتروني
            </label>

            <input
              type="email"
              id="inviteEmail"
              name="email"
              placeholder="example@email.com"
              autocomplete="email"
              required>

          </div>


          <div class="field-group">

            <label for="inviteRole">
              الدور
            </label>

            <select id="inviteRole" name="role" required>

              <option value="editor" selected>
                محرر المحتوى
              </option>

              <option value="admin">
                مدير الجامعة
              </option>

            </select>

          </div>


        </div>


        <p
          class="field-hint"
          style="margin-bottom:1.25rem;">

          رح يوصل للعضو إيميل دعوة لتفعيل الحساب،
          وتظل الدعوة معلّقة حتى يتم قبولها.

        </p>


        <button
          type="submit"
          class="btn-save-primary"
          id="sendInviteBtn">

          إرسال الدعوة

        </button>


      </form>


    </section>


    <!-- ===================================================
         PANEL ROLES
    ==================================================== -->

    <section
      class="settings-section settings-panel"
      id="panelRoles">


      <div class="settings-section-title">

        الأدوار والصلاحيات

        <span class="section-hint">
          التحكم في الصلاحيات حسب الدور
        </span>

      </div>


      <div class="roles-layout">


        <!-- ===============================================
             ROLES LIST
        ================================================ -->

        <div class="roles-list">


          <div class="roles-list-title">
            اختر الدور
          </div>


          <!-- ADMIN -->

          <button
            type="button"
            class="role-select-card active"
            data-role="admin">


            <div class="role-select-icon admin-icon">
              ⚙
            </div>


            <div class="role-select-info">

              <strong>
                مدير الجامعة
              </strong>

              <span>
                إدارة كاملة لبيانات الجامعة
              </span>

            </div>


            <span class="role-arrow">
              ←
            </span>


          </button>


          <!-- EDITOR -->

          <button
            type="button"
            class="role-select-card"
            data-role="editor">


            <div class="role-select-icon editor-icon">
              ✎
            </div>


            <div class="role-select-info">

              <strong>
                محرر المحتوى
              </strong>

              <span>
                إدارة المحتوى فقط
              </span>

            </div>


            <span class="role-arrow">
              ←
            </span>


          </button>


        </div>


        <!-- ===============================================
             PERMISSIONS
        ================================================ -->

        <div class="permissions-container">


          <!-- HEADER -->

          <div class="permissions-header">


            <div>

              <h3 id="selectedRoleTitle">
                صلاحيات مدير الجامعة
              </h3>

              <p id="selectedRoleDescription">
                يمتلك هذا الدور صلاحيات إدارية كاملة على بيانات الجامعة.
              </p>

            </div>


            <div class="permissions-count">

              <strong id="permissionCount">
                0
              </strong>

              <span>
                صلاحيات مفعلة
              </span>

            </div>


          </div>

          <div id="permissionsList">

          <!-- PERMISSION 1 -->

          <div class="permission-item">


            <div class="permission-info">


              <div class="permission-icon">
                👨‍🎓
              </div>


              <div>

                <div class="permission-title">
                  عرض بيانات الطلاب
                </div>

                <div class="permission-description">
                  مشاهدة ملفات الطلاب والبيانات الأساسية والإحصائيات.
                </div>

              </div>


            </div>


            <label class="permission-switch">

              <input
                type="checkbox"
                data-permission="students_view">

              <span class="switch-slider"></span>

            </label>


          </div>


          <!-- PERMISSION 2 -->

          <div class="permission-item">


            <div class="permission-info">


              <div class="permission-icon">
                🎓
              </div>


              <div>

                <div class="permission-title">
                  إدارة التخصصات والبرامج
                </div>

                <div class="permission-description">
                  إضافة وتعديل وحذف التخصصات والبرامج الأكاديمية.
                </div>

              </div>


            </div>


            <label class="permission-switch">

              <input
                type="checkbox"
                data-permission="majors_manage">

              <span class="switch-slider"></span>

            </label>


          </div>


          <!-- PERMISSION 3 -->

          <div class="permission-item">


            <div class="permission-info">


              <div class="permission-icon">
                📢
              </div>


              <div>

                <div class="permission-title">
                  إدارة الإشعارات
                </div>

                <div class="permission-description">
                  إنشاء وتعديل وإرسال الإشعارات للطلاب.
                </div>

              </div>


            </div>


            <label class="permission-switch">

              <input
                type="checkbox"
                data-permission="notifications_manage">

              <span class="switch-slider"></span>

            </label>


          </div>


          <!-- PERMISSION 4 -->

          <div class="permission-item">


            <div class="permission-info">


              <div class="permission-icon">
                👥
              </div>


              <div>

                <div class="permission-title">
                  إدارة أعضاء الفريق
                </div>

                <div class="permission-description">
                  دعوة أعضاء الفريق وتعديل أدوارهم وإزالتهم.
                </div>

              </div>


            </div>


            <label class="permission-switch">

              <input
                type="checkbox"
                data-permission="team_manage">

              <span class="switch-slider"></span>

            </label>


          </div>


          <!-- PERMISSION 5 -->

          <div class="permission-item">


            <div class="permission-info">


              <div class="permission-icon">
                💳
              </div>


              <div>

                <div class="permission-title">
                  إدارة الاشتراك والفوترة
                </div>

                <div class="permission-description">
                  تغيير الباقة ومتابعة الاشتراك والفواتير.
                </div>

              </div>


            </div>


            <label class="permission-switch">

              <input
                type="checkbox"
                data-permission="billing_manage">

              <span class="switch-slider"></span>

            </label>


          </div>

          </div>


          <!-- FOOTER -->

          <div class="permissions-footer">

            <span>
              يمكنك تعديل الصلاحيات ثم حفظ التغييرات.
            </span>


            <button
              type="button"
              class="btn-save-primary"
              id="savePermissionsBtn">

              حفظ الصلاحيات

            </button>


          </div>


        </div>


      </div>


    </section>


  </div>

</div>

  </main>

</div>

<!-- =========================================================
     FOOTER
========================================================= -->

<div id="admin-footer-slot"></div>

<!-- =========================================================
     EDIT ROLE MODAL
========================================================= -->

<div
  class="modal-overlay"
  id="editModal">

  <div class="modal-box">

<div class="modal-head">

  <h3>
    تعديل دور العضو
  </h3>


  <button
    type="button"
    class="modal-close"
    onclick="closeModal('editModal')">

    ×

  </button>

</div>


<div class="field-group">

  <label>
    العضو
  </label>

  <input
    type="text"
    id="editMemberName"
    readonly>

</div>


<div class="field-group">

  <label for="editRole">
    الدور الجديد
  </label>

  <select id="editRole">

    <option value="admin">
      مدير الجامعة
    </option>

    <option value="editor">
      محرر المحتوى
    </option>

  </select>

</div>


<div class="modal-footer">


  <button
    type="button"
    class="btn-save-primary"
    id="saveRoleBtn">

    حفظ التعديل

  </button>


  <button
    type="button"
    class="btn-cancel-outline"
    onclick="closeModal('editModal')">

    إلغاء

  </button>


</div>

  </div>

</div>

<!-- =========================================================
     DELETE MODAL
========================================================= -->

<div
  class="modal-overlay"
  id="deleteModal">

  <div class="modal-box">

<div class="modal-head">

  <h3>
    إزالة عضو
  </h3>


  <button
    type="button"
    class="modal-close"
    onclick="closeModal('deleteModal')">

    ×

  </button>

</div>


<p
  style="color:var(--gray);font-size:.88rem;line-height:1.8;">

  هل أنت متأكد من إزالة

  <strong
    id="deleteMemberName"
    style="color:var(--navy);">
  </strong>

  من الفريق؟

  <br>

  يمكنك دعوته مرة أخرى لاحقًا.

</p>


<div class="modal-footer">


  <button
    type="button"
    class="danger-btn"
    id="confirmDeleteBtn">

    إزالة العضو

  </button>


  <button
    type="button"
    class="btn-cancel-outline"
    onclick="closeModal('deleteModal')">

    إلغاء

  </button>


</div>

  </div>

</div>

<!-- =========================================================
     AUTH CONFIRM MODAL (يظهر قبل تنفيذ أي تعديل حساس)
========================================================= -->

<div
  class="modal-overlay"
  id="authConfirmModal">

  <div class="modal-box">

<div class="modal-head">

  <h3>
    تأكيد الهوية
  </h3>


  <button
    type="button"
    class="modal-close"
    onclick="closeModal('authConfirmModal')">

    ×

  </button>

</div>


<p style="color:var(--gray);font-size:.85rem;line-height:1.8;margin-bottom:1.2rem;">
  لأسباب أمنية، الرجاء إدخال اسم المستخدم وكلمة المرور لتأكيد هذا التعديل.
</p>


<div class="field-group">

  <label for="authUsername">
    اسم المستخدم
  </label>

  <input
    type="text"
    id="authUsername"
    autocomplete="username"
    placeholder="اسم المستخدم">

</div>


<div class="field-group">

  <label for="authPassword">
    كلمة المرور
  </label>

  <input
    type="password"
    id="authPassword"
    autocomplete="current-password"
    placeholder="••••••••">

</div>


<p
  id="authError"
  style="display:none;color:var(--red);font-size:.78rem;margin-top:-.6rem;margin-bottom:1rem;">
</p>


<div class="modal-footer">


  <button
    type="button"
    class="btn-save-primary"
    id="authConfirmBtn">

    تأكيد وتنفيذ

  </button>


  <button
    type="button"
    class="btn-cancel-outline"
    onclick="closeModal('authConfirmModal')">

    إلغاء

  </button>


</div>

  </div>

</div>

<!-- =========================================================
     TOAST
========================================================= -->

<div
  class="toast"
  id="toast">

  <div class="toast-icon" id="toastIcon">
    ✓
  </div>

  <div
    class="toast-text"
    id="toastText">

تمت العملية بنجاح

  </div>

</div>

<!-- ======================= HEADER DATA ======================= -->

<script>

window.NextStepRoutes = {

    home:
        "{{ route('home') }}",

    overview:
        "{{ route('university.overview') }}",

    students:
        "{{ route('university.students') }}",

    programs:
        "{{ route('university.academic-content') }}",

    statistics:
        "{{ route('university.statistics') }}",

    support:
        "{{ route('university.support') }}",

    settings:
        "{{ route('university.settings') }}",

    notifications:
        "#",

    addProgram:
        "#",

    addDeanship:
        "#",

    memberPermissions:
        "{{ route('university.member-permissions') }}",

    avatarUrl:
      @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png')),

    userName:
        "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",

    userEmail:
        "{{ auth()->check() ? auth()->user()->email : '' }}",

    logout:
        "{{ route('logout') }}",

    csrfToken:
        "{{ csrf_token() }}"

};

</script>

<!-- ADMIN SHELL -->
<script src="{{ asset('js/admin-shell.js') }}"></script>

<script>

(function () {

  'use strict';


  /* =========================================================
     API CONFIG
     غيّري القيم هون فقط إذا تغيّر مسار الـ API عندك
  ========================================================= */

  var API_BASE = '/api/university/members';
  var API_ROLES_PERMISSIONS = '/api/university/roles-permissions'; // ← تم تفعيلها (كانت معلّقة وهاي كانت أحد أسباب الأعطال)
  var API_VERIFY_CREDENTIALS = '/api/university/verify-credentials';

  function authHeaders(extra) {

    var headers = {
      'Accept': 'application/json',
      'X-CSRF-TOKEN': window.NextStepRoutes.csrfToken
    };

    if (extra) {
      Object.keys(extra).forEach(function (key) {
        headers[key] = extra[key];
      });
    }

    return headers;
  }

  /* =========================================================
     STEPPER
  ========================================================= */

  var stepperItems =
    document.querySelectorAll(
      '.stepper-item-settings'
    );

  var panels =
    document.querySelectorAll(
      '.settings-panel'
    );


  function showPanel(targetId) {

    panels.forEach(function(panel) {

      panel.classList.toggle(
        'active-panel',
        panel.id === targetId
      );

    });


    stepperItems.forEach(function(item) {

      item.classList.toggle(
        'active',
        item.dataset.target === targetId
      );

    });

  }


  stepperItems.forEach(function(item) {

    item.addEventListener(
      'click',
      function () {

        showPanel(
          item.dataset.target
        );

      }
    );

  });


  /* =========================================================
     MEMBERS DATA
  ========================================================= */

  var roleLabels = {

    admin: 'مدير الجامعة',
    editor: 'محرر المحتوى'

  };


  var statusLabels = {

    active: 'نشط',
    pending: 'معلّق',
    inactive: 'موقوف'

  };


  var members = [];

  var editingMemberId = null;
  var deletingMemberId = null;


  /* =========================================================
     LOAD MEMBERS FROM API
  ========================================================= */

  async function loadMembers() {

    try {

      var response = await fetch(API_BASE, {

        method: 'GET',
        credentials: 'same-origin',
        headers: authHeaders()

      });


      var result = await response.json();


      if (!response.ok) {
        throw new Error(result.message || 'حدث خطأ أثناء جلب الأعضاء.');
      }


      members = (result.data && result.data.members) || result.members || [];


      renderMembers();

    } catch (error) {

      console.error(error);

      showToast(error.message || 'تعذر تحميل أعضاء الفريق.', true);

      members = [];

      renderMembers();

    }

  }


  /* =========================================================
     INITIALS
  ========================================================= */

  function getInitials(name) {

    var words =
      (name || '').trim().split(' ');


    if (words.length >= 2) {

      return (
        words[0].charAt(0) +
        words[1].charAt(0)
      );

    }


    return (name || '?').charAt(0);

  }


  function escapeHtml(value) {

    return String(value || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');

  }


  /* =========================================================
     RENDER MEMBERS
  ========================================================= */

  function renderMembers() {

    var body =
      document.getElementById(
        'membersBody'
      );


    var search =
      document.getElementById(
        'memberSearch'
      ).value.trim().toLowerCase();


    var filter =
      document.getElementById(
        'roleFilter'
      ).value;


    var filteredMembers =
      members.filter(function(member) {

        var matchesSearch =
          (member.name || '')
            .toLowerCase()
            .includes(search) ||

          (member.email || '')
            .toLowerCase()
            .includes(search);


        var matchesRole =
          filter === 'all' ||
          member.role === filter;


        return (
          matchesSearch &&
          matchesRole
        );

      });


    body.innerHTML = '';


    if (filteredMembers.length === 0) {

      body.innerHTML =
        '<tr><td colspan="4">' +
          '<div class="empty-state">' +
            '<div class="empty-state-icon">⌕</div>' +
            '<h4>ما لقينا أعضاء</h4>' +
            '<p>جربي تغيير كلمة البحث أو الفلتر.</p>' +
          '</div>' +
        '</td></tr>';


      updateStats();

      return;

    }


    filteredMembers.forEach(
      function(member) {


        var row =
          document.createElement('tr');


        row.innerHTML =
          '<td>' +
            '<div class="member-info">' +
              '<div class="member-avatar">' + getInitials(member.name) + '</div>' +
              '<div>' +
                '<div class="member-name">' + escapeHtml(member.name) + '</div>' +
                '<div class="member-email">' + escapeHtml(member.email) + '</div>' +
              '</div>' +
            '</div>' +
          '</td>' +
          '<td>' +
            '<span class="role-badge ' + member.role + '">' + (roleLabels[member.role] || member.role) + '</span>' +
          '</td>' +
          '<td>' +
            '<span class="status-pill-mini ' + member.status + '">' + (statusLabels[member.status] || member.status) + '</span>' +
          '</td>' +
          '<td>' +
            '<div class="actions-wrapper">' +
              '<button type="button" class="row-action-btn edit-btn" data-id="' + member.id + '">تعديل الدور</button>' +
              '<button type="button" class="row-action-btn danger delete-btn" data-id="' + member.id + '">إزالة</button>' +
            '</div>' +
          '</td>';


        body.appendChild(row);

      }
    );


    attachRowActions();

    updateStats();

  }


  /* =========================================================
     ROW ACTIONS
  ========================================================= */

  function attachRowActions() {


    document
      .querySelectorAll('.edit-btn')
      .forEach(function(button) {


        button.addEventListener(
          'click',
          function () {

            openEditModal(
              button.dataset.id
            );

          }
        );

      });


    document
      .querySelectorAll('.delete-btn')
      .forEach(function(button) {


        button.addEventListener(
          'click',
          function () {

            openDeleteModal(
              button.dataset.id
            );

          }
        );

      });

  }


  /* =========================================================
     EDIT MEMBER (PUT /api/university/members/{id}/role)
  ========================================================= */

  function openEditModal(id) {

    var member =
      members.find(function(m) {

        return String(m.id) === String(id);

      });


    if (!member) return;


    editingMemberId = id;


    document.getElementById(
      'editMemberName'
    ).value = member.name;


    document.getElementById(
      'editRole'
    ).value = member.role;


    document.getElementById(
      'editModal'
    ).classList.add('show');

  }


  window.closeModal =
    function(id) {

      document.getElementById(
        id
      ).classList.remove('show');

    };


  document.getElementById(
    'saveRoleBtn'
  ).addEventListener(
    'click',
    function () {

      var chosenRole =
        document.getElementById(
          'editRole'
        ).value;

      var memberId =
        editingMemberId;


      closeModal('editModal');


      openAuthModal(async function () {

        try {

          var response = await fetch(
            API_BASE + '/' + memberId + '/role',
            {
              method: 'PUT',
              credentials: 'same-origin',
              headers: authHeaders({ 'Content-Type': 'application/json' }),
              body: JSON.stringify({ role: chosenRole })
            }
          );


          var result = await response.json();


          if (!response.ok) {
            throw new Error(result.message || 'تعذر تعديل دور العضو.');
          }


          var member =
            members.find(function(m) {
              return String(m.id) === String(memberId);
            });


          if (member) {
            member.role = chosenRole;
          }


          renderMembers();


          showToast('تم تعديل دور ' + (member ? member.name : '') + ' بنجاح');

        } catch (error) {

          console.error(error);

          showToast(error.message || 'تعذر تعديل دور العضو.', true);

        }

      });

    }
  );


  /* =========================================================
     DELETE MEMBER (DELETE /api/university/members/{id})
  ========================================================= */

  function openDeleteModal(id) {

    var member =
      members.find(function(m) {

        return String(m.id) === String(id);

      });


    if (!member) return;


    deletingMemberId = id;


    document.getElementById(
      'deleteMemberName'
    ).textContent =
      member.name;


    document.getElementById(
      'deleteModal'
    ).classList.add('show');

  }


  document.getElementById(
    'confirmDeleteBtn'
  ).addEventListener(
    'click',
    function () {

      var memberId =
        deletingMemberId;


      closeModal('deleteModal');


      openAuthModal(async function () {

        try {

          var response = await fetch(
            API_BASE + '/' + memberId,
            {
              method: 'DELETE',
              credentials: 'same-origin',
              headers: authHeaders()
            }
          );


          var result =
            response.status !== 204
              ? await response.json()
              : {};


          if (!response.ok) {
            throw new Error(result.message || 'تعذر إزالة العضو.');
          }


          var member =
            members.find(function(m) {
              return String(m.id) === String(memberId);
            });


          members =
            members.filter(function(m) {
              return String(m.id) !== String(memberId);
            });


          renderMembers();


          showToast('تمت إزالة ' + (member ? member.name : 'العضو') + ' من الفريق');

        } catch (error) {

          console.error(error);

          showToast(error.message || 'تعذر إزالة العضو.', true);

        }

      });

    }
  );


  /* =========================================================
     INVITE MEMBER (POST /api/university/members/invite)
  ========================================================= */

  document.getElementById(

  'inviteForm'
  ).addEventListener(
    'submit',
    function (e) {


      e.preventDefault();


      var name =
        document.getElementById(
          'inviteName'
        ).value.trim();


      var email =
        document.getElementById(
          'inviteEmail'
        ).value.trim();


      var role =
        document.getElementById(
          'inviteRole'
        ).value;


      if (!name || !email) return;


      var existing =
        members.some(function(member) {

          return (
            (member.email || '').toLowerCase() ===
            email.toLowerCase()
          );

        });


      if (existing) {

        showToast(
          'هذا البريد موجود بالفعل في الفريق',
          true
        );

        return;

      }


      var formEl = this;


      openAuthModal(async function () {

        try {

          var response = await fetch(
            API_BASE + '/invite',
            {
              method: 'POST',
              credentials: 'same-origin',
              headers: authHeaders({ 'Content-Type': 'application/json' }),
              body: JSON.stringify({ name: name, email: email, role: role })
            }
          );


          var result = await response.json();


          if (!response.ok) {
            throw new Error(result.message || 'تعذر إرسال الدعوة.');
          }



       var newMember = {
  id: result.data.member_id,
  name: result.data.name,
  email: result.data.email,
  role: result.data.role,
  status: result.data.status
};

          members.push(newMember);


          formEl.reset();


          renderMembers();


          showPanel('panelMembers');


          showToast('تم إرسال الدعوة إلى ' + email);

        } catch (error) {

          console.error(error);

          showToast(error.message || 'تعذر إرسال الدعوة.', true);

        }

      });

    }
  );


  /* =========================================================
     SEARCH
  ========================================================= */

  document.getElementById(
    'memberSearch'
  ).addEventListener(
    'input',
    renderMembers
  );


  document.getElementById(
    'roleFilter'
  ).addEventListener(
    'change',
    renderMembers
  );


  /* =========================================================
     STATS
  ========================================================= */

  function updateStats() {


    document.getElementById(
      'totalMembers'
    ).textContent =
      members.length;


    document.getElementById(
      'activeMembers'
    ).textContent =
      members.filter(function(m) {

        return m.status ===
          'active';

      }).length;


    document.getElementById(
      'pendingMembers'
    ).textContent =
      members.filter(function(m) {

        return m.status ===
          'pending';

      }).length;

  }


  /* =========================================================
     TOAST
  ========================================================= */

  var toastTimer;


  function showToast(message, isError) {


    var toast =
      document.getElementById(
        'toast'
      );

    var icon =
      document.getElementById(
        'toastIcon'
      );


    document.getElementById(
      'toastText'
    ).textContent = message;


    toast.classList.toggle('error', !!isError);

    icon.textContent = isError ? '!' : '✓';


    toast.classList.add('show');


    clearTimeout(toastTimer);


    toastTimer =
      setTimeout(
        function () {

          toast.classList.remove(
            'show'
          );

        },
        3000
      );

  }


  /* =========================================================
     AUTH CONFIRM MODAL (POST /api/university/verify-credentials)
  ========================================================= */

  var pendingAuthAction = null;


  function openAuthModal(actionCallback) {

    pendingAuthAction = actionCallback;


    document.getElementById(
      'authUsername'
    ).value = '';

    document.getElementById(
      'authPassword'
    ).value = '';

    document.getElementById(
      'authError'
    ).style.display = 'none';


    document.getElementById(
      'authConfirmModal'
    ).classList.add('show');


    document.getElementById(
      'authUsername'
    ).focus();

  }


  async function verifyCredentials(username, password) {

    var response = await fetch(
      API_VERIFY_CREDENTIALS,
      {
        method: 'POST',
        credentials: 'same-origin',
        headers: authHeaders({ 'Content-Type': 'application/json' }),
        body: JSON.stringify({ username: username, password: password })
      }
    );


    var result = await response.json();


    return {

      ok: response.ok && result.valid !== false,

      message: result.message

    };

  }


  document.getElementById(
    'authConfirmBtn'
  ).addEventListener(
    'click',
    async function () {


      var username =
        document.getElementById(
          'authUsername'
        ).value.trim();


      var password =
        document.getElementById(
          'authPassword'
        ).value.trim();


      var errorEl =
        document.getElementById(
          'authError'
        );


      if (!username || !password) {

        errorEl.textContent =
          'الرجاء إدخال اسم المستخدم وكلمة المرور';

        errorEl.style.display =
          'block';

        return;

      }


      var confirmBtn = this;

      confirmBtn.disabled = true;


      try {

        var check =
          await verifyCredentials(
            username,
            password
          );


        if (!check.ok) {

          errorEl.textContent =
            check.message || 'اسم المستخدم أو كلمة المرور غير صحيحة';

          errorEl.style.display =
            'block';

          confirmBtn.disabled = false;

          return;

        }


        closeModal('authConfirmModal');


        if (typeof pendingAuthAction === 'function') {

          pendingAuthAction();

          pendingAuthAction = null;

        }

      } catch (error) {

        errorEl.textContent =
          'تعذر التحقق من الهوية، حاول مرة أخرى.';

        errorEl.style.display =
          'block';

      } finally {

        confirmBtn.disabled = false;

      }

    }
  );


  /* =========================================================
     CLOSE MODAL OUTSIDE
  ========================================================= */

  document
    .querySelectorAll('.modal-overlay')
    .forEach(function(modal) {


      modal.addEventListener(
        'click',
        function(e) {


          if (e.target === modal) {

            modal.classList.remove(
              'show'
            );

          }

        }
      );

    });


  /* =========================================================
     ROLES & PERMISSIONS
  ========================================================= */

  var roleMeta = {

    admin: {
      title: 'صلاحيات مدير الجامعة',
      description: 'يمتلك هذا الدور صلاحيات إدارية كاملة على بيانات الجامعة.'
    },

    editor: {
      title: 'صلاحيات محرر المحتوى',
      description: 'يستطيع إدارة المحتوى فقط، بدون صلاحيات الفريق والفوترة.'
    }

  };


  // القيم الافتراضية، بتنعدّل فورًا بعد تحميلها من الـ API
  var permissionsData = {

    admin: {
      students_view: true,
      majors_manage: true,
      notifications_manage: true,
      team_manage: true,
      billing_manage: true
    },

    editor: {
      students_view: true,
      majors_manage: true,
      notifications_manage: true,
      team_manage: false,
      billing_manage: false
    }

  };


  var selectedPermissionRole = 'admin';


  var roleCards =
    document.querySelectorAll(
      '.role-select-card'
    );


  var permissionInputs =
    document.querySelectorAll(
      '.permission-switch input'
    );


  /* =========================================================
     LOAD ROLES PERMISSIONS FROM API
  ========================================================= */

  async function loadRolesPermissions() {

    try {

      var response = await fetch(API_ROLES_PERMISSIONS, {

        method: 'GET',
        credentials: 'same-origin',
        headers: authHeaders()

      });


      var result = await response.json();


      if (!response.ok) {
        throw new Error(result.message || 'تعذر تحميل الصلاحيات.');
      }


      var data =
        (result.data && result.data.roles) || result.roles;


      if (data) {

        if (data.admin && data.admin.permissions) {
          permissionsData.admin = data.admin.permissions;
        }

        if (data.editor && data.editor.permissions) {
          permissionsData.editor = data.editor.permissions;
        }

      }

    } catch (error) {

      console.error(error);

      showToast(error.message || 'تعذر تحميل صلاحيات الأدوار، تم عرض القيم الافتراضية.', true);

    } finally {

      loadRolePermissions(selectedPermissionRole);

    }

  }


  /* =========================================================
     RENDER SELECTED ROLE
  ========================================================= */

  function loadRolePermissions(role) {


    selectedPermissionRole =
      role;


    document.getElementById(
      'selectedRoleTitle'
    ).textContent =
      roleMeta[role].title;


    document.getElementById(
      'selectedRoleDescription'
    ).textContent =
      roleMeta[role].description;


    roleCards.forEach(
      function(card) {


        card.classList.toggle(
          'active',
          card.dataset.role ===
          role
        );

      }
    );


    permissionInputs.forEach(
      function(input) {


        var permission =
          input.dataset.permission;


        input.checked =
          !!permissionsData[role][
            permission
          ];

      }
    );


    updatePermissionCount();

  }


  /* =========================================================
     PERMISSION COUNT
  ========================================================= */

  function updatePermissionCount() {


    var checked =
      Array.from(
        permissionInputs
      ).filter(
        function(input) {

          return input.checked;

        }
      ).length;


    document.getElementById(
      'permissionCount'
    ).textContent =
      checked;

  }


  /* =========================================================
     ROLE CLICK
  ========================================================= */

  roleCards.forEach(
    function(card) {


      card.addEventListener(
        'click',
        function () {


          loadRolePermissions(
            card.dataset.role
          );

        }
      );

    }
  );


  /* =========================================================
     PERMISSION SWITCH
  ========================================================= */

  permissionInputs.forEach(
    function(input) {


      input.addEventListener(
        'change',
        function () {


          permissionsData[
            selectedPermissionRole
          ][
            input.dataset.permission
          ] = input.checked;


          updatePermissionCount();

        }
      );

    }
  );


  /* =========================================================
     SAVE PERMISSIONS (PUT /api/university/roles-permissions/{role})
  ========================================================= */

  document.getElementById(
    'savePermissionsBtn'
  ).addEventListener(
    'click',
    function () {


      var roleForToast =
        selectedPermissionRole;


      openAuthModal(async function () {

        try {

          var response = await fetch(
            API_ROLES_PERMISSIONS + '/' + roleForToast,
            {
              method: 'PUT',
              credentials: 'same-origin',
              headers: authHeaders({ 'Content-Type': 'application/json' }),
              body: JSON.stringify({
                permissions: permissionsData[roleForToast]
              })
            }
          );


          var result = await response.json();


          if (!response.ok) {
            throw new Error(result.message || 'تعذر حفظ الصلاحيات.');
          }


          showToast(
            'تم حفظ ' +
            roleMeta[roleForToast].title +
            ' بنجاح'
          );

        } catch (error) {

          console.error(error);

          showToast(error.message || 'تعذر حفظ الصلاحيات.', true);

        }

      });

    }
  );


  /* =========================================================
     INITIAL LOAD
  ========================================================= */

  loadMembers();

  loadRolesPermissions();


})();

</script>
 <script>
  window.NextStepRoutes = {
    home:          "{{ route('home') }}",
    overview:      "{{ route('university.overview') }}",
    students:      "{{ route('university.students') }}",
    programs:      "{{ route('university.academic-content') }}",
    statistics:    "{{ route('university.statistics') }}",
    support:       "{{route('university.support')}}",
    settings:      "{{ route('university.settings') }}",
    notifications: "{{ route('university.notifications')}}",
    addProgram:    "{{ route('university.majors') }}",
    addDeanship:   "{{ route('university.browse-deanships') }}",
    avatarUrl: @json(auth()->user()?->university?->logo ? (filter_var(auth()->user()->university->logo, FILTER_VALIDATE_URL) ? auth()->user()->university->logo : asset('storage/' . auth()->user()->university->logo)) : asset('assets/admin-avatar.png')),

    userName:      "{{ auth()->check() ? auth()->user()->name : 'أدمن الجامعة' }}",
    userEmail:     "{{ auth()->check() ? auth()->user()->email : '' }}",
    logout:        "{{ route('logout') }}",
    csrfToken:     "{{ csrf_token() }}"
  };
</script>
<script src="{{ asset('js/admin-shell.js') }}"></script>

</body>

</html>
