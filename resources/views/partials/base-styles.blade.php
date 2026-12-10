    <style>
        :root {
            --primary: #635bff;
            --sidebar-width: 250px;
            --background: #f7f8fc;
            --text: #20243a;
            --muted: #8b90a5;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 14px;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #eceef5;
            padding: 28px 18px;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 10px;
            margin-bottom: 42px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            background: var(--primary);
            color: white;
            display: grid;
            place-items: center;
            font-size: 22px;
            font-weight: 800;
        }

        .brand-name { font-weight: 800; font-size: 19px; letter-spacing: -.6px; }
        .brand-caption { color: var(--muted); font-size: 11px; margin-top: 2px; }

        .nav-label {
            color: #a1a5b5;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #777d92;
            font-weight: 600;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 10px;
            transition: .2s;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #f0efff;
            color: var(--primary);
        }

        .nav-icon { width: 20px; text-align: center; font-size: 17px; }

        .sidebar-bottom {
            position: absolute;
            bottom: 24px;
            left: 18px;
            right: 18px;
            border-top: 1px solid #eff0f6;
            padding-top: 18px;
        }

        .workspace { margin-left: var(--sidebar-width); min-height: 100vh; }

        .topbar {
            min-height: 82px;
            padding: 18px 34px;
            background: rgba(255,255,255,.9);
            border-bottom: 1px solid #eceef5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .page-title { font-size: 21px; font-weight: 750; letter-spacing: -.5px; }
        .page-subtitle { color: var(--muted); font-size: 12px; margin-top: 4px; }

        .avatar {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #eeedff;
            color: var(--primary);
            font-weight: 800;
        }

        .main-content { padding: 32px 34px; max-width: 1600px; margin: auto; }
        .muted { color: var(--muted); }

        .card-clean {
            background: white;
            border: 1px solid #eceef5;
            border-radius: 16px;
            box-shadow: 0 3px 12px rgba(30,35,90,.025);
        }

        .section-title { font-size: 16px; font-weight: 750; letter-spacing: -.2px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: #5148ed; border-color: #5148ed; }

        .menu-toggle { display: none; }

        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); transition: transform .25s; }
            .sidebar.show { transform: translateX(0); }
            .workspace { margin-left: 0; }
            .menu-toggle { display: inline-block; }
            .topbar { padding: 16px 20px; }
            .main-content { padding: 24px 20px; }
        }

        @media (max-width: 575px) {
            .topbar { align-items: flex-start; }
            .page-title { font-size: 18px; }
            .main-content { padding: 20px 14px; }
            .brand { margin-bottom: 30px; }
        }
    </style>
