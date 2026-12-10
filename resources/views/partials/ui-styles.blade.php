    <style>
        /* ===== Komponen tambahan (UAS) — mengikuti gaya desain yang sama ===== */
        :root { --primary-soft: #f0efff; --border: #eceef5; }

        .ico { flex-shrink: 0; vertical-align: -3px; }
        .min-w-0 { min-width: 0; }
        .nav-icon .ico { vertical-align: -3px; }
        a { color: var(--primary); }

        .text-primary { color: var(--primary) !important; }
        .btn { border-radius: 10px; font-weight: 600; font-size: 13.5px; padding: 9px 16px; display: inline-flex; align-items: center; justify-content: center; gap: 7px; }
        .btn-sm { padding: 6px 11px; font-size: 12.5px; border-radius: 9px; }
        .btn-outline-primary { color: var(--primary); border-color: #d9d6ff; }
        .btn-outline-primary:hover { background: var(--primary); border-color: var(--primary); color: #fff; }
        .btn-soft { background: var(--primary-soft); color: var(--primary); border: 0; }
        .btn-soft:hover { background: #e3e1ff; color: #5148ed; }
        .btn-soft-danger { background: #fff1f1; color: #e5484d; border: 0; }
        .btn-soft-danger:hover { background: #ffe1e1; color: #c9363b; }
        .btn-icon { width: 34px; height: 34px; padding: 0; }

        .form-label { font-weight: 650; font-size: 13px; margin-bottom: 6px; color: #3a3f58; }
        .form-label .req { color: #e5484d; }
        .form-control, .form-select { border-radius: 10px; border-color: #e3e5ee; padding: 10px 13px; font-size: 14px; }
        .form-control:focus, .form-select:focus { border-color: #b7b2ff; box-shadow: 0 0 0 .22rem rgba(99, 91, 255, .13); }
        .form-text { color: var(--muted); font-size: 12px; }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
        .invalid-feedback { font-size: 12px; }
        .input-icon { position: relative; }
        .input-icon > .ico { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #a1a5b5; pointer-events: none; }
        .input-icon > .form-control { padding-left: 40px; }

        .table-clean { margin: 0; }
        .table-clean thead th { background: #fafbfe; color: #8b90a5; font-size: 11.5px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; border-bottom: 1px solid var(--border); padding: 12px 14px; white-space: nowrap; }
        .table-clean tbody td { padding: 13px 14px; border-color: #f1f2f7; vertical-align: middle; }
        .table-clean tbody tr:hover { background: #fcfcff; }
        .thumb { width: 56px; height: 42px; object-fit: cover; border-radius: 9px; background: #f3f4f8; border: 1px solid var(--border); }
        .thumb-round { width: 40px; height: 40px; border-radius: 12px; object-fit: cover; }

        .badge-soft { display: inline-flex; align-items: center; gap: 5px; padding: 5px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 650; }
        .badge-primary { background: var(--primary-soft); color: var(--primary); }
        .badge-success { background: #ecfdf3; color: #12a150; }
        .badge-warning { background: #fff7ed; color: #d97706; }
        .badge-danger { background: #fff1f1; color: #e5484d; }
        .badge-muted { background: #f2f3f7; color: #6b7088; }
        .badge-dark { background: #20243a; color: #fff; }

        .stat-card { padding: 20px; display: flex; gap: 16px; align-items: center; height: 100%; }
        .stat-icon { width: 48px; height: 48px; border-radius: 14px; display: grid; place-items: center; flex-shrink: 0; }
        .stat-value { font-size: 26px; font-weight: 800; letter-spacing: -.8px; line-height: 1.1; }
        .stat-label { color: var(--muted); font-size: 12.5px; font-weight: 600; }

        .empty-state { text-align: center; padding: 48px 20px; color: var(--muted); }
        .empty-state .ico { color: #c5c8d6; margin-bottom: 12px; }

        .pagination { gap: 4px; margin: 0; flex-wrap: wrap; }
        .page-link { border-radius: 9px !important; border: 1px solid var(--border); color: #5b6078; font-weight: 600; font-size: 13px; padding: 7px 12px; }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        .alert-float { position: fixed; top: 20px; right: 20px; z-index: 2000; min-width: 300px; max-width: 420px; border: 0; border-radius: 14px; box-shadow: 0 12px 32px rgba(30, 35, 90, .14); display: flex; gap: 10px; align-items: flex-start; animation: slideIn .3s ease; }
        @keyframes slideIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: none; } }

        .cover { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; display: block; background: #f3f4f8; }
        .hover-lift { transition: transform .2s, box-shadow .2s; }
        .hover-lift:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(30, 35, 90, .08); }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .line-clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
        .chip { display: inline-block; padding: 7px 14px; border-radius: 999px; background: #fff; border: 1px solid var(--border); color: #5b6078; font-weight: 600; font-size: 13px; text-decoration: none; transition: .2s; }
        .chip:hover { border-color: #cfcbff; color: var(--primary); }
        .chip.active { background: var(--primary); border-color: var(--primary); color: #fff; }
        .hero-gradient { background: linear-gradient(135deg, #635bff, #8b5cf6); color: #fff; }
        .prose p { color: #4a4f66; line-height: 1.85; font-size: 15px; margin-bottom: 1.1rem; }

        .upload-box { border: 1.5px dashed #d6d8e4; border-radius: 14px; padding: 18px; background: #fafbfe; text-align: center; cursor: pointer; transition: .2s; display: block; }
        .upload-box:hover { border-color: var(--primary); background: var(--primary-soft); }
        .upload-box.is-invalid { border-color: #e5484d; }
        .upload-preview { width: 100%; max-height: 220px; object-fit: contain; border-radius: 10px; display: none; margin-bottom: 10px; }
        .upload-preview.show { display: block; }

        .menu-toggle { display: none !important; }
        @media (max-width: 991px) { .menu-toggle { display: inline-flex !important; } }
        .sidebar-scroll { overflow-y: auto; max-height: calc(100vh - 300px); flex-wrap: nowrap; }
        .sidebar-backdrop { display: none; }
        @media (max-width: 991px) {
            .sidebar.show + .sidebar-backdrop { display: block; position: fixed; inset: 0; background: rgba(20, 22, 40, .35); z-index: 999; }
        }
    </style>
