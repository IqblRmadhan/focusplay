<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Orang Tua - FocusPlay</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Baloo+2:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #25313c;
            --yellow: #ffdd00;
            --peach: #ff9658;
            --accent-green: #4b7f52;
            --accent-blue: #2157d8;
            --accent-teal: #4fd0bb;
            --danger: #d96b6b;
            --text: #25313c;
            --muted: #667085;
            --paper: rgba(255, 255, 255, 0.94);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Nunito', 'Segoe UI', Arial, sans-serif;
            color: var(--text);
            background: #f7d6a8;
            overflow-x: hidden;
        }

        body.modal-open {
            overflow: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        button,
        input,
        select {
            font-family: inherit;
        }

        .page-bg {
            position: fixed;
            inset: 0;
            z-index: -2;
            background-color: #f7d6a8;
            background-image: url("{{ asset('images/support-room-bg.webp') }}");
            background-size: cover;
            background-position: center top;
            background-repeat: no-repeat;
        }

        .page-bg::after {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(to bottom,
                    rgba(255, 248, 232, 0.10) 0%,
                    rgba(255, 248, 232, 0.26) 48%,
                    rgba(255, 236, 195, 0.62) 100%);
        }

        .page {
            width: 100%;
            min-height: 100vh;
            padding: 132px 24px 0;
            position: relative;
            z-index: auto;
        }

        .navbar {
            width: 82%;
            max-width: 1180px;
            padding: 14px 24px;
            background: rgba(255, 255, 255, 0.74);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px rgba(37, 49, 60, 0.13);
            position: fixed;
            top: 28px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
        }

        .nav-left,
        .nav-right {
            display: flex;
            gap: 24px;
            align-items: center;
            font-size: 13px;
            font-weight: 900;
        }

        .nav-left a,
        .nav-right a {
            transition: 0.25s ease;
            letter-spacing: 0.2px;
        }

        .nav-left a:hover,
        .nav-right a:hover {
            color: var(--accent-blue);
            transform: translateY(-2px);
        }

        .brand {
            width: auto;
            min-width: 150px;
            height: 64px;
            background: rgba(255, 255, 255, 0.82);
            border: 2px solid rgba(33, 87, 216, 0.12);
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            padding: 8px 18px 8px 10px;
            transition: 0.25s ease;
            box-shadow: 0 8px 20px rgba(37, 49, 60, 0.08);
        }

        .brand:hover {
            transform: translate(-50%, -50%) scale(1.04);
        }

        .brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand span {
            font-size: 17px;
            font-weight: 900;
            color: var(--dark);
            white-space: nowrap;
            font-family: 'Baloo 2', cursive;
            letter-spacing: -0.3px;
        }

        .btn,
        .btn-outline,
        .btn-green,
        .btn-danger,
        .btn-peach {
            border: none;
            text-decoration: none;
            border-radius: 999px;
            padding: 12px 20px;
            font-weight: 900;
            cursor: pointer;
            transition: 0.25s ease;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .btn-outline {
            border: 2px solid var(--accent-blue);
            color: var(--accent-blue);
            background: rgba(255, 255, 255, 0.7);
        }

        .btn-outline:hover {
            background: var(--accent-blue);
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(33, 87, 216, 0.25);
        }

        .btn-green {
            background: linear-gradient(135deg, var(--accent-green), #315f39);
            color: white;
            box-shadow: 0 7px 0 rgba(47, 92, 52, 0.22);
        }

        .btn-green:hover,
        .btn-peach:hover,
        .btn-danger:hover {
            transform: translateY(-3px);
        }

        .btn-peach {
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            color: var(--dark);
            box-shadow: 0 7px 0 rgba(255, 150, 88, 0.24);
        }

        .btn-danger {
            background: #fff0f0;
            color: #9b3535;
            border: 2px solid rgba(217, 107, 107, 0.30);
        }

        .btn-danger:hover {
            background: var(--danger);
            color: white;
            box-shadow: 0 12px 24px rgba(217, 107, 107, 0.22);
        }

        .logout-form {
            display: inline-flex;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 8px;
            border-radius: 12px;
            transition: 0.2s ease;
            background: none;
            border: none;
        }

        .hamburger span {
            display: block;
            width: 24px;
            height: 2.5px;
            background: var(--dark);
            border-radius: 4px;
            transition: 0.3s ease;
        }

        .hamburger.open span:nth-child(1) {
            transform: translateY(7.5px) rotate(45deg);
        }

        .hamburger.open span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .hamburger.open span:nth-child(3) {
            transform: translateY(-7.5px) rotate(-45deg);
        }

        .mobile-menu {
            display: none;
            position: fixed;
            top: 92px;
            right: 5%;
            width: min(310px, 90vw);
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 2px solid rgba(33, 87, 216, 0.12);
            box-shadow: 0 18px 40px rgba(37, 49, 60, 0.18);
            border-radius: 28px;
            padding: 16px;
            z-index: 9998;
            opacity: 0;
            transform: translateY(-10px);
            transition: 0.25s ease;
        }

        .mobile-menu.open {
            display: block;
            opacity: 1;
            transform: translateY(0);
        }

        .mobile-menu a,
        .mobile-menu button {
            display: flex;
            width: 100%;
            padding: 14px 16px;
            border-radius: 18px;
            font-weight: 900;
            color: var(--dark);
            background: transparent;
            border: none;
            font-size: 15px;
            cursor: pointer;
            text-align: left;
        }

        .mobile-menu a:hover,
        .mobile-menu button:hover {
            background: #edf6ff;
            color: var(--accent-blue);
        }

        .mobile-menu .mobile-highlight {
            margin-top: 8px;
            background: linear-gradient(135deg, var(--yellow), var(--peach));
            color: var(--dark);
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 1180px;
            margin: 0 auto 78px;
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 24px;
            align-items: end;
            margin-bottom: 28px;
        }

        .badge {
            display: inline-block;
            padding: 9px 22px;
            border: 2px solid rgba(201, 123, 42, 0.18);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.86);
            font-size: 13px;
            margin-bottom: 16px;
            font-weight: 900;
            color: #c97b2a;
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 58px);
            line-height: 1.05;
            font-family: 'Baloo 2', cursive;
            font-weight: 800;
            color: #7a4c22;
            text-shadow: 0 2px 12px rgba(255, 255, 255, 0.58);
            margin-bottom: 12px;
        }

        .hero h1 span {
            color: #ff8a3d;
            font-weight: 900;
        }

        .hero p {
            max-width: 650px;
            color: #7b5b42;
            line-height: 1.8;
            font-weight: 800;
            text-shadow: 0 2px 10px rgba(255, 255, 255, 0.38);
        }

        .child-picker {
            min-width: 270px;
            padding: 18px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.92);
            border: 2px solid rgba(255, 255, 255, 0.78);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.16), 0 16px 30px rgba(121, 80, 42, 0.12);
        }

        .child-profile-tools {
            min-width: 270px;
        }

        .child-profile-tools .child-picker {
            min-width: 0;
        }

        .delete-child-form {
            margin-top: 12px;
        }

        .delete-child-button {
            width: 100%;
            border: 2px solid rgba(194, 57, 52, 0.30);
            background: rgba(255, 255, 255, 0.88);
            color: #a83232;
        }

        .delete-child-button:hover {
            color: white;
            background: #c23b36;
            border-color: #c23b36;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(194, 59, 54, 0.22);
        }

        .child-picker label {
            display: block;
            font-size: 13px;
            font-weight: 900;
            color: #7b5b42;
            margin-bottom: 8px;
        }

        .child-picker select,
        .setting-input {
            width: 100%;
            border: 2px solid rgba(37, 49, 60, 0.10);
            border-radius: 18px;
            padding: 13px 16px;
            background: white;
            color: var(--dark);
            font-size: 15px;
            font-weight: 900;
            outline: none;
        }

        .child-picker select:focus,
        .setting-input:focus {
            border-color: rgba(33, 87, 216, 0.42);
            box-shadow: 0 0 0 4px rgba(33, 87, 216, 0.10);
        }

        .success-alert {
            margin-bottom: 24px;
            background: rgba(227, 243, 228, 0.95);
            color: #3d7443;
            border-left: 7px solid #6fae75;
            padding: 16px 20px;
            border-radius: 22px;
            font-weight: 900;
            box-shadow: 0 10px 24px rgba(47, 92, 52, 0.10);
        }

        .page-back {
            display: inline-flex;
            align-items: center;
            width: max-content;
            margin-bottom: 20px;
            padding: 11px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            border: 2px solid rgba(201, 123, 42, 0.16);
            color: #7a4c22;
            font-size: 13px;
            font-weight: 900;
            box-shadow: 0 8px 22px rgba(113, 73, 38, 0.10);
            transition: 0.25s ease;
        }

        .page-back:hover {
            transform: translateY(-2px);
            color: var(--accent-blue);
            border-color: rgba(33, 87, 216, 0.20);
        }

        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 24px;
        }

        .metric-card,
        .empty-box {
            background: var(--paper);
            border-radius: 28px;
            border: 2px solid rgba(255, 255, 255, 0.78);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.14), 0 16px 30px rgba(121, 80, 42, 0.11);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .panel {
            background: var(--paper);
            border-radius: 28px;
            border: 2px solid rgba(255, 255, 255, 0.78);
            box-shadow: 8px 10px 0 rgba(255, 150, 88, 0.14), 0 16px 30px rgba(121, 80, 42, 0.11);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .metric-card {
            min-height: 150px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            position: relative;
        }

        .metric-card::after {
            content: "";
            position: absolute;
            width: 120px;
            height: 120px;
            right: -42px;
            top: -42px;
            border-radius: 50%;
            background: rgba(255, 221, 0, 0.20);
        }

        .metric-label {
            color: #7b5b42;
            font-size: 13px;
            font-weight: 900;
            position: relative;
            z-index: 2;
        }

        .metric-value {
            font-family: 'Baloo 2', cursive;
            font-size: 36px;
            line-height: 1;
            font-weight: 900;
            color: #7a4c22;
            position: relative;
            z-index: 2;
        }

        .metric-note {
            color: #7b5b42;
            font-size: 13px;
            font-weight: 800;
            position: relative;
            z-index: 2;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(310px, 0.7fr);
            gap: 24px;
            align-items: start;
        }

        .panel {
            padding: 24px;
            overflow: hidden;
        }

        .panel + .panel {
            margin-top: 20px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
        }

        .panel h2,
        .panel h3 {
            font-family: 'Baloo 2', cursive;
            color: #7a4c22;
            font-weight: 900;
            line-height: 1.1;
        }

        .panel h2 {
            font-size: 30px;
        }

        .panel h3 {
            font-size: 26px;
            margin-bottom: 8px;
        }

        .panel p {
            color: #7b5b42;
            line-height: 1.7;
            font-weight: 800;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 22px;
            border: 1px solid rgba(37, 49, 60, 0.08);
            background: rgba(255, 255, 255, 0.74);
        }

        .history-modal {
            position: fixed;
            inset: 0;
            z-index: 30000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 86px 28px 28px;
            background: rgba(37, 49, 60, 0.42);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .history-modal.is-open {
            display: flex;
        }

        .history-dialog {
            width: min(1160px, calc(100vw - 56px));
            max-height: calc(100vh - 114px);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.97);
            border: 2px solid rgba(255, 255, 255, 0.86);
            box-shadow: 0 26px 70px rgba(37, 49, 60, 0.28);
        }

        .history-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 18px;
            padding: 18px 22px 14px;
            border-bottom: 1px solid rgba(37, 49, 60, 0.08);
            background: linear-gradient(135deg, rgba(255, 244, 222, 0.92), rgba(255, 255, 255, 0.96));
        }

        .history-modal-header h2 {
            font-family: 'Baloo 2', cursive;
            color: #7a4c22;
            font-size: 26px;
            line-height: 1.05;
            font-weight: 900;
            margin-bottom: 6px;
        }

        .history-modal-header p {
            color: #7b5b42;
            line-height: 1.6;
            font-weight: 800;
            font-size: 14px;
        }

        .history-modal-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }

        .history-modal-summary span {
            display: inline-flex;
            align-items: center;
            padding: 7px 11px;
            border-radius: 999px;
            background: white;
            border: 1px solid rgba(37, 49, 60, 0.08);
            color: #7a4c22;
            font-size: 12px;
            font-weight: 900;
        }

        .history-export-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .history-export-btn {
            border: 1px solid rgba(37, 49, 60, 0.08);
            border-radius: 999px;
            padding: 7px 11px;
            background: rgba(255, 255, 255, 0.66);
            color: #7b5b42;
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            opacity: 1;
        }

        .history-export-btn.is-ready {
            cursor: pointer;
            background: var(--accent-blue);
            color: white;
        }

        .history-export-note-small {
            display: flex;
            align-items: center;
            color: #7b5b42;
            font-size: 12px;
            font-weight: 800;
            opacity: 0.82;
        }

        .history-close {
            width: 40px;
            height: 40px;
            flex: 0 0 auto;
            border: 2px solid rgba(37, 49, 60, 0.10);
            border-radius: 50%;
            background: white;
            color: #7a4c22;
            font-size: 26px;
            line-height: 1;
            font-weight: 900;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .history-close:hover {
            transform: translateY(-2px);
            color: white;
            background: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        .history-table-wrap {
            display: none;
        }

        .history-table {
            table-layout: fixed;
            min-width: 1040px;
        }

        .history-table caption {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
        }

        .history-table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #fff4de;
            color: #7a4c22;
            font-size: 12px;
            padding: 12px 14px;
        }

        .history-table tbody tr:nth-child(even) {
            background: rgba(255, 248, 235, 0.58);
        }

        .history-table td {
            color: #4b5965;
            vertical-align: middle;
            padding: 12px 14px;
        }

        .history-date {
            color: #7a4c22;
            font-weight: 900;
        }

        .history-date span,
        .history-note span {
            display: block;
            color: #7b5b42;
            font-size: 12px;
            font-weight: 800;
            opacity: 0.82;
        }

        .history-accuracy {
            display: inline-flex;
            min-width: 62px;
            justify-content: center;
            padding: 7px 10px;
            border-radius: 999px;
            background: #e8f7ef;
            color: #2f6f45;
            font-weight: 900;
        }

        .history-accuracy.low {
            background: #fff0df;
            color: #b65f1f;
        }

        .history-number {
            font-family: 'Baloo 2', cursive;
            color: #25313c;
            font-size: 20px;
            font-weight: 900;
            line-height: 1;
        }

        .history-note {
            line-height: 1.55;
        }

        .history-note summary {
            width: max-content;
            max-width: 100%;
            padding: 7px 12px;
            border-radius: 999px;
            background: #edf6ff;
            color: var(--accent-blue);
            font-size: 12px;
            font-weight: 900;
            cursor: pointer;
            list-style: none;
        }

        .history-note summary::-webkit-details-marker {
            display: none;
        }

        .history-note-text {
            max-height: 150px;
            overflow-y: auto;
            margin-top: 10px;
            padding: 12px;
            border-radius: 14px;
            background: #fffaf1;
            color: #4b5965;
            font-size: 13px;
            line-height: 1.6;
            font-weight: 800;
            white-space: normal;
        }

        .history-export-meta {
            display: none;
        }

        .history-table th:nth-child(1),
        .history-table td:nth-child(1) {
            width: 128px;
        }

        .history-table th:nth-child(2),
        .history-table td:nth-child(2) {
            width: 150px;
        }

        .history-table th:nth-child(3),
        .history-table td:nth-child(3) {
            width: 90px;
            text-align: center;
        }

        .history-table th:nth-child(4),
        .history-table td:nth-child(4),
        .history-table th:nth-child(5),
        .history-table td:nth-child(5),
        .history-table th:nth-child(6),
        .history-table td:nth-child(6),
        .history-table th:nth-child(7),
        .history-table td:nth-child(7) {
            width: 86px;
            text-align: center;
        }

        .history-table th:nth-child(8),
        .history-table td:nth-child(8) {
            width: auto;
        }

        .history-session-cards {
            display: block;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 18px;
            background: linear-gradient(180deg, #fffaf1 0%, #ffffff 100%);
        }

        .history-session-card {
            display: grid;
            gap: 14px;
            padding: 18px;
            border-radius: 20px;
            background: white;
            border: 1px solid rgba(37, 49, 60, 0.08);
            box-shadow: 0 10px 22px rgba(121, 80, 42, 0.08);
        }

        .history-session-card + .history-session-card {
            margin-top: 12px;
        }

        .history-card-top {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: flex-start;
        }

        .history-card-title {
            display: grid;
            gap: 8px;
            min-width: 0;
        }

        .history-card-date {
            color: #7a4c22;
            font-size: 13px;
            font-weight: 900;
        }

        .history-card-date span {
            display: block;
            color: #7b5b42;
            font-size: 12px;
            font-weight: 800;
            opacity: 0.82;
            margin-top: 2px;
        }

        .history-card-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 10px;
        }

        .history-card-stat {
            min-width: 0;
            padding: 12px;
            border-radius: 14px;
            background: #fff4de;
        }

        .history-card-stat span {
            display: block;
            color: #7b5b42;
            font-size: 11px;
            font-weight: 900;
            margin-bottom: 4px;
        }

        .history-card-stat strong {
            color: #25313c;
            font-size: 16px;
            font-weight: 900;
        }

        .history-card-note {
            color: #51606d;
            line-height: 1.55;
            font-size: 13px;
            font-weight: 800;
        }

        .history-card-note details {
            border-radius: 16px;
            background: #f8fbff;
            border: 1px solid rgba(33, 87, 216, 0.08);
            overflow: hidden;
        }

        .history-card-note summary {
            padding: 12px 14px;
            color: var(--accent-blue);
            font-weight: 900;
            cursor: pointer;
            list-style: none;
        }

        .history-card-note summary::-webkit-details-marker {
            display: none;
        }

        .history-card-note-text {
            max-height: 170px;
            overflow-y: auto;
            padding: 0 14px 14px;
            color: #4b5965;
        }

        .history-empty {
            padding: 40px 28px;
            text-align: center;
            color: #7b5b42;
            font-weight: 900;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 860px;
        }

        th,
        td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid rgba(37, 49, 60, 0.08);
            font-size: 14px;
            vertical-align: top;
        }

        th {
            color: #7a4c22;
            background: rgba(255, 244, 222, 0.82);
            font-weight: 900;
        }

        td {
            color: #51606d;
            font-weight: 800;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: #edf6ff;
            color: var(--accent-blue);
            font-size: 12px;
            font-weight: 900;
            white-space: nowrap;
        }

        .setting-form {
            display: grid;
            gap: 12px;
            margin-top: 14px;
        }

        .setting-form label {
            color: #7b5b42;
            font-size: 13px;
            font-weight: 900;
        }

        .setting-unit {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .setting-unit small {
            color: #7b5b42;
            font-weight: 900;
        }

        .profile-actions {
            display: grid;
            gap: 12px;
            margin-top: 16px;
        }

        .empty-box {
            max-width: 660px;
            margin: 34px auto 0;
            padding: 44px;
            text-align: center;
        }

        .empty-box h2 {
            font-family: 'Baloo 2', cursive;
            font-size: 34px;
            color: #7a4c22;
            margin-bottom: 10px;
        }

        .empty-box p {
            color: #7b5b42;
            line-height: 1.75;
            margin-bottom: 24px;
            font-weight: 800;
        }

        @media (max-width: 1100px) {
            .navbar {
                width: 90%;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .metrics {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 900px) {
            .navbar {
                width: 90%;
                top: 20px;
                padding: 14px 22px;
                border-radius: 32px;
            }

            .nav-left,
            .nav-right {
                display: none;
            }

            .brand {
                position: static;
                transform: none;
                height: 54px;
                min-width: auto;
                padding: 7px 16px 7px 8px;
            }

            .brand:hover {
                transform: scale(1.03);
            }

            .brand img {
                width: 38px;
                height: 38px;
            }

            .brand span {
                font-size: 16px;
            }

            .hamburger {
                display: flex;
            }

            .page {
                padding-top: 112px;
            }

            .page-bg {
                background-image: url("{{ asset('images/support-room-bg-mobile.webp') }}");
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .child-picker {
                min-width: 0;
                width: 100%;
            }

            .child-profile-tools {
                min-width: 0;
                width: 100%;
            }
        }

        @media (max-width: 720px) {
            .metrics {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 760px) {
            .history-modal {
                padding: 80px 12px 12px;
                align-items: stretch;
            }

            .history-dialog {
                width: 100%;
                height: calc(100vh - 92px);
                max-height: none;
                border-radius: 20px;
            }

            .history-card-stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 620px) {
            .page {
                padding: 96px 14px 0;
            }

            .navbar {
                width: 92%;
                top: 14px;
                padding: 14px 18px;
                border-radius: 24px;
            }

            .mobile-menu {
                top: 82px;
                right: 4%;
            }

            .hero h1 {
                font-size: 34px;
            }

            .hero p {
                font-size: 14px;
            }

            .panel {
                padding: 20px;
                border-radius: 24px;
            }

            .panel-header {
                display: block;
            }

            .panel-header .btn {
                margin-top: 12px;
            }

            .metric-card {
                min-height: 132px;
            }

            .empty-box {
                padding: 34px 22px;
                border-radius: 28px;
            }

            .history-modal-header {
                padding: 18px;
            }

            .history-modal-header h2 {
                font-size: 24px;
            }

            .history-modal-header p {
                font-size: 13px;
            }

            .history-close {
                width: 38px;
                height: 38px;
                font-size: 24px;
            }

            .history-modal-summary {
                gap: 6px;
            }

            .history-export-actions {
                display: none;
            }
        }

        @media print {
            body {
                background: white;
            }

            .navbar,
            .page-bg,
            .page,
            .history-close,
            .history-export-actions,
            .history-session-cards {
                display: none !important;
            }

            .history-modal,
            .history-modal.is-open {
                position: static;
                display: block;
                padding: 0;
                background: white;
                backdrop-filter: none;
            }

            .history-dialog {
                width: 100%;
                max-height: none;
                border: none;
                box-shadow: none;
                border-radius: 0;
            }

            .history-modal-header {
                padding: 0 0 12px;
                border-bottom: 1px solid #ddd;
                background: white;
            }

            .history-table-wrap {
                display: block;
                overflow: visible;
            }

            .history-table {
                min-width: 0;
                table-layout: auto;
            }

            .history-table thead th {
                position: static;
                background: #f5f5f5;
            }

            .history-note details {
                display: none;
            }

            .history-export-meta {
                display: block;
                color: #222;
                font-size: 11px;
                line-height: 1.45;
            }
        }
    </style>
</head>

<body>
    <div class="page-bg"></div>

    <nav class="navbar">
        <div class="nav-left">
            <a class="btn-outline" href="{{ route('anak.create') }}">Tambah Anak</a>
        </div>

        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo.webp') }}" alt="Logo FocusPlay">
            <span>FocusPlay</span>
        </a>

        <div class="nav-right">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-outline">Logout</button>
            </form>
        </div>

        <button class="hamburger" id="hamburger" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" id="mobileMenu">
        <a href="{{ route('anak.index') }}">Pilih Anak</a>
        <a href="{{ route('anak.create') }}" class="mobile-highlight">+ Tambah Anak</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>

    <main class="page">
        <div class="container">
            <a href="{{ route('pilih-peran') }}" class="page-back">&larr; Kembali</a>

            @if (session('success'))
                <div class="success-alert">
                    {{ session('success') }}
                </div>
            @endif

            <section class="hero">
                <div>
                    <span class="badge">Dashboard Orang Tua</span>
                    <h1>Pantau perkembangan <span>anak</span>.</h1>
                    <p>
                        Lihat durasi bermain, akurasi, riwayat sesi, dan atur batas waktu permainan
                        agar latihan FocusPlay tetap ringan dan terarah.
                    </p>
                </div>

                @if ($anaks->count() > 0)
                    <div class="child-profile-tools">
                        <form action="{{ route('dashboard') }}" method="GET" class="child-picker">
                            <label for="anak_id">Pilih profil anak</label>
                            <select name="anak_id" id="anak_id" onchange="this.form.submit()">
                                @foreach ($anaks as $anak)
                                    <option value="{{ $anak->id }}"
                                        {{ $anakDipilih && $anakDipilih->id == $anak->id ? 'selected' : '' }}>
                                        {{ $anak->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        @if ($anakDipilih)
                            <form action="{{ route('anak.destroy', $anakDipilih->id) }}"
                                method="POST"
                                class="delete-child-form"
                                data-child-name="{{ $anakDipilih->nama }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete-child-button">
                                    Hapus Profil {{ $anakDipilih->nama }}
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </section>

            @if ($anakDipilih)
                @php
                    $durasiMenit = floor($waktuHariIni / 60);
                    $durasiDetik = $waktuHariIni % 60;
                    $sesiTerakhir = $riwayat->first();
                @endphp

                <section class="metrics">
                    <article class="metric-card">
                        <div class="metric-label">Waktu bermain hari ini</div>
                        <div class="metric-value">{{ $durasiMenit }}m {{ $durasiDetik }}d</div>
                        <div class="metric-note">Total durasi sesi tanggal ini.</div>
                    </article>

                    <article class="metric-card">
                        <div class="metric-label">Rata-rata akurasi</div>
                        <div class="metric-value">{{ number_format($rataAkurasi, 0) }}%</div>
                        <div class="metric-note">Dihitung dari semua sesi tersimpan.</div>
                    </article>

                    <article class="metric-card">
                        <div class="metric-label">Jumlah sesi</div>
                        <div class="metric-value">{{ $riwayat->count() }}</div>
                        <div class="metric-note">
                            {{ $sesiTerakhir ? 'Terakhir ' . $sesiTerakhir->created_at->timezone('Asia/Makassar')->format('d M Y') : 'Belum ada sesi.' }}
                        </div>
                    </article>
                </section>

                <section class="dashboard-grid">
                    <div>
                        <section class="panel">
                            <div class="panel-header">
                                <div>
                                    <h2>Akurasi Per Hari</h2>
                                    <p>Grafik rata-rata akurasi permainan per hari dalam 14 hari terakhir.</p>
                                </div>
                            </div>
                            @if(isset($chart) && $chart)
                                {!! $chart->container() !!}
                            @else
                                <div style="text-align:center; padding:50px; color:#999;">
                                    Belum ada data akurasi untuk ditampilkan
                                </div>
                            @endif
                        </section>

                        <section class="panel">
                            <div class="panel-header">
                                <div>
                                    <h2>Riwayat Sesi</h2>
                                    <p>Daftar permainan yang sudah diselesaikan oleh {{ $anakDipilih->nama }}.</p>
                                </div>
                                <div>
                                    <button id="openHistoryModal" class="btn btn-outline" type="button">Lihat Riwayat Sesi</button>
                                </div>
                            </div>
                        </section>
                    </div>

                    <aside>
                        <section class="panel">
                            <h3>Pengaturan Permainan</h3>
                            <p>Atur batas waktu permainan untuk profil aktif.</p>

                            <form action="{{ route('game-setting.update') }}" method="POST" class="setting-form">
                                @csrf

                                <input type="hidden" name="anak_id" value="{{ $anakDipilih->id }}">

                                <label for="batas_waktu">Total waktu permainan</label>
                                <div class="setting-unit">
                                    <input
                                        type="number"
                                        id="batas_waktu"
                                        name="batas_waktu"
                                        class="setting-input"
                                        value="{{ $setting->batas_waktu ?? 60 }}"
                                        min="30"
                                        max="300">
                                    <small>detik</small>
                                </div>

                                <label for="mode_adaptif" style="margin-top:8px;">Mode Adaptif</label>
                                <div class="setting-unit">
                                    <input type="checkbox" id="mode_adaptif" name="mode_adaptif" value="1" {{ $setting->mode_adaptif ? 'checked' : '' }}>
                                    <small style="margin-left:10px; font-weight:800;">Nyalakan logika adaptif fase</small>
                                </div>

                                <div id="adaptiveOptions" style="margin-top:8px; {{ $setting->mode_adaptif ? '' : 'display:none;' }}">
                                    <small style="display:block; color:#7b5b42; font-weight:800; line-height:1.6;">
                                        Saat aktif, fase naik setelah 5 keberhasilan berurutan dan turun setelah 3 kegagalan berurutan. Antar si Domba dihitung per penempatan, sedangkan Kartu Ingatan dan Urutkan Angka dihitung per sesi permainan.
                                    </small>
                                </div>

                                <button type="submit" class="btn btn-green">Simpan Pengaturan</button>
                            </form>
                        </section>

                        
                    </aside>
                </section>

                <div class="history-modal" id="historyModal" aria-hidden="true">
                    <div class="history-dialog" role="dialog" aria-modal="true" aria-labelledby="historyModalTitle">
                        <div class="history-modal-header">
                            <div>
                                <h2 id="historyModalTitle">Riwayat Sesi {{ $anakDipilih->nama }}</h2>
                                <p>
                                    Ringkasan permainan terbaru, diurutkan dari sesi paling baru.
                                    Akurasi 80% ke atas ditandai hijau.
                                </p>
                                <div class="history-modal-summary">
                                    <span>{{ $riwayat->count() }} sesi</span>
                                    <span>Rata-rata {{ number_format($rataAkurasi, 0) }}%</span>
                                    <span>{{ $sesiTerakhir ? 'Terakhir ' . $sesiTerakhir->created_at->timezone('Asia/Makassar')->format('d M Y H:i') . ' WITA' : 'Belum ada sesi' }}</span>
                                </div>
                                <div class="history-export-actions" aria-label="Aksi export riwayat sesi">
                                    <a class="history-export-btn is-ready" href="{{ route('dashboard.export.pdf', ['anak_id' => $anakDipilih->id]) }}">Export PDF</a>
                                    <a class="history-export-btn is-ready" href="{{ route('dashboard.export.excel', ['anak_id' => $anakDipilih->id]) }}">Export Excel</a>
                                    <span class="history-export-note-small">Download riwayat sesi anak aktif.</span>
                                </div>
                            </div>
                            <button type="button" class="history-close" id="closeHistoryModal" aria-label="Tutup riwayat sesi">&times;</button>
                        </div>

                        @if ($riwayat->count() > 0)
                            <div class="table-wrap history-table-wrap">
                                <table
                                    class="history-table"
                                    id="historySessionsTable"
                                    data-export-title="Riwayat Sesi {{ $anakDipilih->nama }}"
                                    data-child-name="{{ $anakDipilih->nama }}"
                                    data-total-sessions="{{ $riwayat->count() }}"
                                    data-average-accuracy="{{ number_format($rataAkurasi, 1, '.', '') }}">
                                    <caption>Riwayat sesi permainan {{ $anakDipilih->nama }}</caption>
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Permainan</th>
                                            <th>Akurasi</th>
                                            <th>Skor</th>
                                            <th>Durasi</th>
                                            <th>Fase</th>
                                            <th>Respons</th>
                                            <th>Catatan Untuk Orang Tua</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($riwayat as $sesi)
                                            @php
                                                $durasiSesiMenit = floor($sesi->durasi / 60);
                                                $durasiSesiDetik = $sesi->durasi % 60;
                                                $akurasiSesi = number_format($sesi->akurasi, 0);
                                                $tanggalExport = $sesi->created_at->timezone('Asia/Makassar')->format('Y-m-d H:i:s');
                                                $catatanExport = $sesi->ai_message ?: 'Belum ada catatan AI untuk sesi ini.';
                                            @endphp
                                            <tr
                                                data-session-id="{{ $sesi->id }}"
                                                data-export-date="{{ $tanggalExport }}"
                                                data-export-game="{{ $sesi->game->nama_game ?? '-' }}"
                                                data-export-accuracy="{{ number_format($sesi->akurasi, 1, '.', '') }}"
                                                data-export-score="{{ $sesi->skor }}"
                                                data-export-duration="{{ $sesi->durasi }}"
                                                data-export-phase="{{ $sesi->fase }}"
                                                data-export-response-time="{{ $sesi->response_time ?? '' }}"
                                                data-export-note="{{ $catatanExport }}">
                                                <td class="history-date">
                                                    {{ $sesi->created_at->timezone('Asia/Makassar')->format('d M Y') }}
                                                    <span>{{ $sesi->created_at->timezone('Asia/Makassar')->format('H:i') }} WITA</span>
                                                </td>
                                                <td><span class="pill">{{ $sesi->game->nama_game ?? '-' }}</span></td>
                                                <td>
                                                    <span class="history-accuracy {{ $sesi->akurasi >= 80 ? '' : 'low' }}">
                                                        {{ $akurasiSesi }}%
                                                    </span>
                                                </td>
                                                <td><span class="history-number">{{ $sesi->skor }}</span></td>
                                                <td>
                                                    {{ $durasiSesiMenit > 0 ? $durasiSesiMenit . 'm ' : '' }}{{ $durasiSesiDetik }}d
                                                </td>
                                                <td>Fase {{ $sesi->fase }}</td>
                                                <td>{{ $sesi->response_time ? number_format($sesi->response_time, 1) . ' d' : '-' }}</td>
                                                <td class="history-note">
                                                    <details>
                                                        <summary>Lihat catatan</summary>
                                                        <div class="history-note-text">
                                                            {{ $catatanExport }}
                                                        </div>
                                                    </details>
                                                    <span class="history-export-meta">{{ $catatanExport }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="history-session-cards">
                                @foreach ($riwayat as $sesi)
                                    @php
                                        $durasiSesiMenit = floor($sesi->durasi / 60);
                                        $durasiSesiDetik = $sesi->durasi % 60;
                                        $akurasiSesi = number_format($sesi->akurasi, 0);
                                        $durasiSesi = ($durasiSesiMenit > 0 ? $durasiSesiMenit . 'm ' : '') . $durasiSesiDetik . 'd';
                                    @endphp
                                    <article class="history-session-card">
                                        <div class="history-card-top">
                                            <div class="history-card-title">
                                                <span class="pill">{{ $sesi->game->nama_game ?? '-' }}</span>
                                                <div class="history-card-date">
                                                    {{ $sesi->created_at->timezone('Asia/Makassar')->format('d M Y') }}
                                                    <span>{{ $sesi->created_at->timezone('Asia/Makassar')->format('H:i') }} WITA</span>
                                                </div>
                                            </div>
                                            <span class="history-accuracy {{ $sesi->akurasi >= 80 ? '' : 'low' }}">
                                                {{ $akurasiSesi }}%
                                            </span>
                                        </div>

                                        <div class="history-card-stats">
                                            <div class="history-card-stat">
                                                <span>Skor</span>
                                                <strong>{{ $sesi->skor }}</strong>
                                            </div>
                                            <div class="history-card-stat">
                                                <span>Durasi</span>
                                                <strong>{{ $durasiSesi }}</strong>
                                            </div>
                                            <div class="history-card-stat">
                                                <span>Fase</span>
                                                <strong>{{ $sesi->fase }}</strong>
                                            </div>
                                            <div class="history-card-stat">
                                                <span>Respons</span>
                                                <strong>{{ $sesi->response_time ? number_format($sesi->response_time, 1) . 'd' : '-' }}</strong>
                                            </div>
                                        </div>

                                        <div class="history-card-note">
                                            <details>
                                                <summary>Lihat Recap AI</summary>
                                                <div class="history-card-note-text">
                                                    {{ $sesi->ai_message ?: 'Belum ada catatan AI untuk sesi ini.' }}
                                                </div>
                                            </details>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="history-empty">
                                Belum ada sesi. Ajak anak bermain dulu ya.
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <section class="empty-box">
                    <h2>Belum ada profil anak</h2>
                    <p>
                        Tambahkan profil anak terlebih dahulu agar dashboard dapat menampilkan
                        durasi bermain, akurasi, pengaturan, dan riwayat sesi.
                    </p>
                    <a href="{{ route('anak.create') }}" class="btn btn-peach">Tambah Anak</a>
                </section>
            @endif
        </div>
    </main>

    

    <script>
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => {
                hamburger.classList.toggle('open');
                mobileMenu.classList.toggle('open');
            });

            mobileMenu.querySelectorAll('a, button').forEach(item => {
                item.addEventListener('click', () => {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                });
            });

            document.addEventListener('click', (event) => {
                if (!hamburger.contains(event.target) && !mobileMenu.contains(event.target)) {
                    hamburger.classList.remove('open');
                    mobileMenu.classList.remove('open');
                }
            });
        }
    </script>
    <script>
        const openHistoryModalBtn = document.getElementById('openHistoryModal');
        const closeHistoryModalBtn = document.getElementById('closeHistoryModal');
        const historyModal = document.getElementById('historyModal');

        function openHistoryModal() {
            if (!historyModal) return;

            historyModal.classList.add('is-open');
            historyModal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');

            if (closeHistoryModalBtn) {
                closeHistoryModalBtn.focus();
            }
        }

        function closeHistoryModal() {
            if (!historyModal) return;

            historyModal.classList.remove('is-open');
            historyModal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('modal-open');

            if (openHistoryModalBtn) {
                openHistoryModalBtn.focus();
            }
        }

        if (openHistoryModalBtn && historyModal) {
            openHistoryModalBtn.addEventListener('click', openHistoryModal);
        }

        if (closeHistoryModalBtn) {
            closeHistoryModalBtn.addEventListener('click', closeHistoryModal);
        }

        if (historyModal) {
            historyModal.addEventListener('click', function(event) {
                if (event.target === historyModal) {
                    closeHistoryModal();
                }
            });
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && historyModal && historyModal.classList.contains('is-open')) {
                closeHistoryModal();
            }
        });

        if (historyModal) {
            historyModal.querySelectorAll('.history-dialog').forEach(dialog => {
                dialog.addEventListener('click', event => event.stopPropagation());
            });
        }

        window.getHistoryExportRows = function() {
            const table = document.getElementById('historySessionsTable');
            if (!table) return [];

            return Array.from(table.querySelectorAll('tbody tr')).map(row => ({
                tanggal: row.dataset.exportDate || '',
                permainan: row.dataset.exportGame || '',
                akurasi: row.dataset.exportAccuracy || '',
                skor: row.dataset.exportScore || '',
                durasi_detik: row.dataset.exportDuration || '',
                fase: row.dataset.exportPhase || '',
                response_time: row.dataset.exportResponseTime || '',
                catatan: row.dataset.exportNote || '',
            }));
        };

        const modeAdaptifCheckbox = document.getElementById('mode_adaptif');
        const adaptiveOptions = document.getElementById('adaptiveOptions');
        if (modeAdaptifCheckbox && adaptiveOptions) {
            modeAdaptifCheckbox.addEventListener('change', function(){
                adaptiveOptions.style.display = this.checked ? 'block' : 'none';
            });
        }

        document.querySelectorAll('.delete-child-form').forEach(form => {
            form.addEventListener('submit', function(event) {
                const childName = this.dataset.childName || 'anak ini';
                const confirmed = window.confirm(
                    'Hapus profil ' + childName + '? Seluruh riwayat sesi dan pengaturan game juga akan dihapus permanen.'
                );

                if (!confirmed) {
                    event.preventDefault();
                }
            });
        });
    </script>

    @if(isset($chart) && $chart)
        <script src="{{ $chart->cdn() }}"></script>
        {!! $chart->script() !!}
    @endif

    @include('layout.footer')
</body>

</html>
