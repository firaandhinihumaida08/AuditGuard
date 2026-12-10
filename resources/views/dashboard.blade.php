<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUDITGUARD | Security Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --navy: #020C18;
            --midnight: #00336C;
            --electric: #0055FF;
            --horizon: #0093DD;
            --cyan: #00D4FF;
            --mint: #00FFB3;
            --gold: #FFB700;
            --red: #E11D48;
            --ice: #E2F0FF;
            --surface: #FFFFFF;
            --background: #F5F8FC;
            --text: #172B45;
            --muted: #718096;
            --border: #E3EAF2;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--navy);
            color: white;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .brand {
            padding: 27px 23px;
            border-bottom: 1px solid #17314C;
        }

        .brand-lines {
            display: flex;
            gap: 5px;
            margin-bottom: 15px;
        }

        .brand-lines span {
            height: 4px;
            width: 28px;
            background: var(--cyan);
            border-radius: 5px;
        }

        .brand-lines span:nth-child(2) {
            width: 13px;
            background: var(--red);
        }

        .brand-lines span:nth-child(3) {
            width: 8px;
            background: var(--gold);
        }

        .brand h1 {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
            margin: 0;
        }

        .brand h1 span {
            color: var(--cyan);
        }

        .brand p {
            font-size: 11px;
            color: #A8C1DA;
            margin: 7px 0 0;
        }

        .sidebar-nav {
            flex: 1;
            padding: 25px 13px;
        }

        .nav-label {
            color: #829BB5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin: 9px 0 13px;
            text-transform: uppercase;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            margin-bottom: 5px;
            border-radius: 6px;
            color: #C1D0DF;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .nav-item i {
            width: 20px;
            font-size: 17px;
            text-align: center;
        }

        .nav-item:hover {
            background: #102B48;
            color: white;
        }

        .nav-item.active {
            background: var(--midnight);
            border-left: 3px solid var(--cyan);
            color: white;
            font-weight: 700;
        }

        .sidebar-footer {
            padding: 18px;
            border-top: 1px solid #17314C;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #A8B9CC;
            font-size: 11px;
        }

        .version {
            color: var(--cyan);
            background: #00336C;
            padding: 5px 8px;
            border-radius: 4px;
        }

        /* MAIN */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-title {
            color: var(--midnight);
            font-size: 19px;
            font-weight: 700;
            margin: 0;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            height: 39px;
            width: 39px;
            border-radius: 50%;
            background: var(--ice);
            color: var(--electric);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .user-name {
            font-size: 13px;
            font-weight: 700;
        }

        .user-role {
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .logout {
            background: white;
            border: 1px solid #F5CCD7;
            color: var(--red);
            padding: 9px 13px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .logout:hover {
            background: #FFF1F4;
        }

        /* CONTENT */
        .content {
            padding: 28px 30px;
            max-width: 1600px;
            margin: auto;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            font-size: 23px;
            color: var(--midnight);
            font-weight: 700;
            margin: 0;
        }

        .welcome p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 8px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--midnight);
            margin: 0;
        }

        .section-desc {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* STATISTICS */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(2, 12, 24, .035);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-label {
            color: #64748B;
            font-size: 12px;
            font-weight: 600;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 7px;
            font-size: 19px;
        }

        .blue {
            background: #E8F0FF;
            color: var(--electric);
        }

        .green {
            background: #E5FFF7;
            color: #008F70;
        }

        .orange {
            background: #FFF7E5;
            color: #B77B00;
        }

        .red {
            background: #FFF0F3;
            color: var(--red);
        }

        .stat-number {
            color: var(--midnight);
            font-size: 29px;
            font-weight: 700;
            margin-top: 17px;
        }

        .stat-desc {
            color: var(--muted);
            font-size: 11px;
            margin-top: 5px;
        }

        /* PANELS */
        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(250px, .95fr);
            gap: 19px;
            margin-bottom: 20px;
        }

        .panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 22px;
            box-shadow: 0 2px 6px rgba(2, 12, 24, .035);
            min-width: 0;
        }

        .panel-header {
            margin-bottom: 18px;
        }

        /* TABLE */
        .table-wrap {
            overflow-x: auto;
        }

        .app-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
            font-size: 12px;
        }

        .app-table th {
            text-align: left;
            padding: 13px 12px;
            background: #F1F6FC;
            color: var(--midnight);
            font-weight: 700;
            border-bottom: 1px solid var(--border);
        }

        .app-table td {
            padding: 15px 12px;
            color: #58677A;
            border-bottom: 1px solid #EDF1F6;
        }

        .app-table tbody tr:hover {
            background: #F8FBFF;
        }

        .app-name {
            color: var(--midnight) !important;
            font-weight: 700;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 700;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-active {
            background: #E5FFF7;
            color: #008F70;
        }

        .status-inactive {
            background: #FFF0F3;
            color: var(--red);
        }

        .integration {
            color: var(--electric);
            font-weight: 600;
        }

        /* SYSTEM STATUS */
        .system-list {
            margin-top: 15px;
        }

        .system-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 15px 0;
            border-bottom: 1px solid #EDF1F6;
            font-size: 12px;
        }

        .system-item:last-child {
            border-bottom: none;
        }

        .system-label {
            color: #58677A;
        }

        .system-value {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #008F70;
        }

        .system-value i {
            font-size: 13px;
        }

        .last-update {
            color: var(--muted);
            font-weight: 500;
        }

        /* ACTIVITY */
        .activity-list {
            margin-top: 15px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 0;
            border-bottom: 1px solid #EDF1F6;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 37px;
            height: 37px;
            flex-shrink: 0;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--midnight);
        }

        .activity-desc {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .activity-time {
            font-size: 10px;
            color: #98A3B1;
            white-space: nowrap;
        }

        .footer {
            text-align: center;
            padding: 22px 0 8px;
            font-size: 11px;
            color: #98A3B1;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                display: none;
            }

            .topbar {
                padding: 0 16px;
            }

            .content {
                padding: 22px 16px;
            }

            .user-role {
                display: none;
            }
        }

        @media(max-width: 480px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .topbar {
                height: 68px;
            }

            .page-title {
                font-size: 16px;
            }

            .logout {
                padding: 8px;
            }

            .user-area {
                gap: 8px;
            }

            .welcome h2 {
                font-size: 19px;
            }

            .panel {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="layout">
        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <div class="brand-lines">
                    <span></span><span></span><span></span>
                </div>

                <h1>AUDIT<span>GUARD</span></h1>
                <p>Application Security Monitoring</p>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-label">Main Menu</div>
                <a href="{{ route('dashboard') }}" class="nav-item active">
                    <i class="bi bi-grid-1x2-fill"></i>
                    Dashboard
                </a>

                <a href="#" class="nav-item">
                    <i class="bi bi-window-stack"></i>
                    Application Inventory
                </a>

                <a href="#" class="nav-item">
                    <i class="bi bi-shield-check"></i>
                    Security Monitoring
                </a>

                <a href="#" class="nav-item">
                    <i class="bi bi-journal-text"></i>
                    Log Management
                </a>

                <a href="#" class="nav-item">
                    <i class="bi bi-bug"></i>
                    Security Findings
                </a>

                <a href="#" class="nav-item">
                    <i class="bi bi-bell"></i>
                    Alert Management
                </a>

                <a href="#" class="nav-item">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    Security Reports
                </a>

                <div class="nav-label" style="margin-top:30px;">System</div>
                <a href="#" class="nav-item">
                    <i class="bi bi-gear"></i>
                    Settings
                </a>
            </nav>

            <div class="sidebar-footer">
                <span>Security Monitoring System</span>
                <span class="version">v1.0</span>
            </div>
        </aside>

        <!-- MAIN -->
        <main class="main">
            <!-- HEADER -->
            <header class="topbar">
                <div>
                    <h2 class="page-title">Security Dashboard</h2>
                    <p class="page-subtitle">Application Security Overview</p>
                </div>

                <div class="user-area">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <div class="user-name">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="user-role">
                            {{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </header>
            <div class="content">

                <!-- WELCOME -->
                <div class="welcome">
                    <h2>Welcome to AUDITGUARD</h2>
                    <p>
                        Monitor and manage your application security in one centralized platform.
                    </p>
                </div>

                <!-- STATISTICS -->
                <div class="stats">

                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Total Applications</span>
                            <div class="stat-icon blue">
                                <i class="bi bi-window-stack"></i>
                            </div>
                        </div>
                        <div class="stat-number">12</div>
                        <div class="stat-desc">Registered applications</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Active Applications</span>
                            <div class="stat-icon green">
                                <i class="bi bi-check-circle"></i>
                            </div>
                        </div>
                        <div class="stat-number">09</div>
                        <div class="stat-desc">Currently connected</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Security Findings</span>
                            <div class="stat-icon orange">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>
                        </div>
                        <div class="stat-number">07</div>
                        <div class="stat-desc">Need to be reviewed</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-top">
                            <span class="stat-label">Active Alerts</span>
                            <div class="stat-icon red">
                                <i class="bi bi-bell"></i>
                            </div>
                        </div>
                        <div class="stat-number">03</div>
                        <div class="stat-desc">Require attention</div>
                    </div>
                </div>

                <!-- APPLICATION + SYSTEM -->
                <div class="content-grid">
                    <section class="panel">
                        <div class="panel-header">
                            <h3 class="section-title">Application Monitoring</h3>
                            <p class="section-desc">Overview of connected applications</p>
                        </div>

                        <div class="table-wrap">
                            <table class="app-table">
                                <thead>
                                    <tr>
                                        <th>Application</th>
                                        <th>Owner</th>
                                        <th>Status</th>
                                        <th>Integration</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="app-name">Application A</td>
                                        <td>IT Department</td>
                                        <td>
                                            <span class="status status-active">
                                                <span class="status-dot"></span>Active
                                            </span>
                                        </td>
                                        <td class="integration">REST API</td>
                                    </tr>

                                    <tr>
                                        <td class="app-name">Application B</td>
                                        <td>Development Team</td>
                                        <td>
                                            <span class="status status-active">
                                                <span class="status-dot"></span>Active
                                            </span>
                                        </td>
                                        <td class="integration">Agent</td>
                                    </tr>

                                    <tr>
                                        <td class="app-name">Application C</td>
                                        <td>IT Department</td>
                                        <td>
                                            <span class="status status-inactive">
                                                <span class="status-dot"></span>Inactive
                                            </span>
                                        </td>
                                        <td class="integration">REST API</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section class="panel">
                        <div class="panel-header">
                            <h3 class="section-title">System Status</h3>
                            <p class="section-desc">Current monitoring status</p>
                        </div>

                        <div class="system-list">
                            <div class="system-item">
                                <span class="system-label">API Connection</span>
                                <span class="system-value">
                                    <i class="bi bi-check-circle-fill"></i> Connected
                                </span>
                            </div>

                            <div class="system-item">
                                <span class="system-label">Database</span>
                                <span class="system-value">
                                    <i class="bi bi-check-circle-fill"></i> Online
                                </span>
                            </div>

                            <div class="system-item">
                                <span class="system-label">Monitoring</span>
                                <span class="system-value">
                                    <i class="bi bi-check-circle-fill"></i> Running
                                </span>
                            </div>

                            <div class="system-item">
                                <span class="system-label">Last Update</span>
                                <span class="system-value last-update">
                                    <i class="bi bi-clock"></i> Just now
                                </span>
                            </div>

                        </div>

                    </section>

                </div>

                <!-- RECENT ACTIVITY -->
                <section class="panel">

                    <div class="panel-header">
                        <h3 class="section-title">Recent Security Activity</h3>
                        <p class="section-desc">Latest recorded security events</p>
                    </div>

                    <div class="activity-list">

                        <div class="activity-item">
                            <div class="activity-icon red">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>

                            <div class="activity-content">
                                <div class="activity-title">Security alert detected</div>
                                <div class="activity-desc">Application A · Example event</div>
                            </div>

                            <span class="activity-time">Recent</span>
                        </div>

                        <div class="activity-item">
                            <div class="activity-icon blue">
                                <i class="bi bi-arrow-repeat"></i>
                            </div>

                            <div class="activity-content">
                                <div class="activity-title">Application connected</div>
                                <div class="activity-desc">Application B · Integration</div>
                            </div>
                            <span class="activity-time">Recent</span>
                        </div>

                        <div class="activity-item">
                            <div class="activity-icon orange">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>

                            <div class="activity-content">
                                <div class="activity-title">Security finding recorded</div>
                                <div class="activity-desc">Application C · Example finding</div>
                            </div>
                            <span class="activity-time">Recent</span>
                        </div>
                    </div>
                </section>

                <footer class="footer">
                    © {{ date('Y') }} AUDITGUARD. All rights reserved.
                </footer>
            </div>
        </main>
    </div>

</body>
</html>
