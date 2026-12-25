<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Lifora</title>
    <link rel="icon" href="/LTC-System/assets/images/lifora.ico">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap');

        :root {
            --ink: #0f1a3d;
            --deep: #1a2a72;
            --blue: #4f6bff;
            --blue-2: #3b4fd6;
            --sun: #ff9f43;
            --mint: #34d399;
            --paper: #f3f6ff;
            --bg: var(--paper);
            --card: #fff;
            --text: var(--ink);
            --muted: #5b6490;
            --line: #dde3f7;
            --side: var(--ink);
            --side-2: rgba(255, 255, 255, .09);
            --side-text: #c3cbf0;
            --primary: var(--blue);
            --primary-2: var(--sun);
            --ok: #0f9d6e;
            --warn: #d9771a;
            --bad: #e5484d;
            --w: 264px;
            --w-min: 78px;
            --shadow: 0 18px 40px -22px rgba(15, 26, 61, .28);
        }

        [data-theme="dark"] {
            --bg: #090f26;
            --card: #121b40;
            --text: #eef1ff;
            --muted: #aab4e6;
            --line: #27346b;
            --side: #0b132f;
            --ok: #34d399;
            --warn: #ff9f43;
            --shadow: 0 18px 40px -22px rgba(0, 0, 0, .6);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        body {
            font-family: "DM Sans", "Segoe UI", system-ui, -apple-system, Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            font-size: 14px
        }

        button,
        input {
            font: inherit;
            color: inherit
        }

        button {
            cursor: pointer;
            background: none;
            border: 0
        }

        svg {
            width: 20px;
            height: 20px;
            flex: none;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round
        }

        h1,
        h2,
        h3,
        .brand b,
        .stat b,
        .donut b {
            font-family: Outfit, "Segoe UI", sans-serif;
            letter-spacing: -.02em
        }

        :focus-visible {
            outline: 2px solid var(--primary-2);
            outline-offset: 2px
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--w);
            background: radial-gradient(90% 30% at 0% 100%, rgba(79, 107, 255, .35), transparent 70%), linear-gradient(170deg, var(--side), var(--deep));
            color: var(--side-text);
            display: flex;
            flex-direction: column;
            transition: width .25s, transform .25s;
            z-index: 30
        }

        .brand {
            height: 72px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 18px;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
            white-space: nowrap;
            overflow: hidden
        }

        .logo,
        .avatar {
            width: 42px;
            height: 42px;
            flex: none;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #5b76ff, var(--blue-2))
        }

        .logo {
            background: #fff;
            color: var(--deep);
            padding: 8px;
            overflow: hidden
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain
        }

        .brand b {
            display: block;
            color: #fff;
            font-size: 16px
        }

        .brand small,
        .side-user small {
            font-size: 11px;
            opacity: .7
        }

        nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 12px
        }

        .section {
            font-size: 11px;
            letter-spacing: .1em;
            opacity: .55;
            padding: 14px 12px 8px;
            white-space: nowrap
        }

        .item {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 17px;
            border-radius: 12px;
            color: var(--side-text);
            text-decoration: none;
            text-align: left;
            white-space: nowrap;
            margin-bottom: 4px;
            transition: background .15s, color .15s
        }

        .item:hover,
        .item.open {
            background: var(--side-2);
            color: #fff
        }

        .item.active {
            background: linear-gradient(135deg, #5b76ff, var(--blue-2));
            color: #fff;
            box-shadow: 0 8px 18px rgba(59, 79, 214, .55)
        }

        .label {
            flex: 1;
            overflow: hidden
        }

        .chev {
            width: 16px;
            height: 16px;
            transition: transform .25s
        }

        .item.open .chev {
            transform: rotate(90deg)
        }

        .sub {
            display: grid;
            grid-template-rows: 0fr;
            visibility: hidden;
            transition: grid-template-rows .25s, visibility .25s
        }

        .sub>div {
            overflow: hidden
        }

        .sub.open {
            grid-template-rows: 1fr;
            visibility: visible
        }

        .sub ul {
            list-style: none;
            margin: 2px 0 8px 27px;
            border-left: 1px solid rgba(255, 255, 255, .14);
            padding-left: 10px
        }

        .child {
            display: block;
            padding: 8px 12px;
            border-radius: 9px;
            color: var(--side-text);
            text-decoration: none;
            white-space: nowrap
        }

        .child:hover {
            color: #fff;
            background: var(--side-2)
        }

        .child.active {
            color: #fff;
            background: rgba(255, 159, 67, .18);
            box-shadow: inset 3px 0 var(--sun);
            font-weight: 600
        }

        .side-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-top: 1px solid rgba(255, 255, 255, .07);
            white-space: nowrap;
            overflow: hidden
        }

        .side-user b {
            display: block;
            color: #fff
        }

        /* ===== MODE ICON SAJA ===== */
        @media (min-width:901px) {
            body.mini .sidebar {
                width: var(--w-min)
            }

            body.mini .main {
                margin-left: var(--w-min)
            }

            body.mini .brand div:not(.logo),
            body.mini .label,
            body.mini .chev,
            body.mini .sub,
            body.mini .side-user div:not(.avatar) {
                display: none
            }

            body.mini .brand,
            body.mini .side-user {
                padding-inline: 18px
            }

            body.mini .item {
                justify-content: center;
                padding: 11px 0
            }

            body.mini .section {
                font-size: 0;
                height: 1px;
                padding: 0;
                margin: 12px 10px;
                background: rgba(255, 255, 255, .12)
            }

            body.mini .item.has-active {
                background: linear-gradient(135deg, #5b76ff, var(--blue-2));
                color: #fff
            }
        }

        .flyout {
            position: fixed;
            left: calc(var(--w-min) - 4px);
            min-width: 200px;
            background: var(--side);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 12px;
            padding: 8px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, .35);
            z-index: 40;
            display: none
        }

        .flyout.show {
            display: block
        }

        .flyout strong {
            display: block;
            padding: 6px 12px
        }

        /* ===== HEADER & KONTEN ===== */
        .main {
            margin-left: var(--w);
            transition: margin .25s;
            min-height: 100vh
        }

        header {
            height: 72px;
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 24px;
            background: var(--card);
            border-bottom: 1px solid var(--line)
        }

        .btn-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            border: 1px solid var(--line);
            display: grid;
            place-items: center;
            position: relative;
            flex: none
        }

        .btn-icon:hover {
            color: var(--primary);
            border-color: var(--primary)
        }

        .dot {
            position: absolute;
            top: 8px;
            right: 9px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--bad)
        }

        .crumb {
            color: var(--muted);
            font-size: 12px
        }

        header h1 {
            font-size: 18px
        }

        .search {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--bg);
            border-radius: 11px;
            padding: 0 12px;
            height: 40px;
            width: 260px;
            color: var(--muted)
        }

        .search input {
            border: 0;
            background: none;
            outline: 0;
            width: 100%;
            color: var(--text)
        }

        main {
            padding: 24px;
            display: grid;
            gap: 20px
        }

        .hero {
            border-radius: 24px;
            padding: 26px 28px;
            color: #fff;
            background: radial-gradient(55% 90% at 90% 0%, rgba(255, 159, 67, .45), transparent 70%), radial-gradient(50% 100% at 0% 100%, rgba(79, 107, 255, .4), transparent 70%), linear-gradient(160deg, var(--ink), var(--deep))
        }

        .hero h2 {
            font-size: 23px;
            margin-bottom: 6px
        }

        .hero p {
            opacity: .9
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            box-shadow: var(--shadow);
            min-width: 0
        }

        .stat {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            transition: transform .2s
        }

        .stat:hover {
            transform: translateY(-4px)
        }

        .stat span {
            color: var(--muted)
        }

        .stat b {
            display: block;
            font-size: 28px;
            margin: 4px 0
        }

        .stat small {
            font-weight: 600
        }

        .ico {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 15%, transparent)
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px
        }

        .card h3 {
            font-size: 15px;
            margin-bottom: 18px
        }

        .bars {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            height: 220px
        }

        .bar {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            color: var(--muted);
            font-size: 12px
        }

        .bar:nth-child(4) i {
            background: linear-gradient(#ffd8a8, var(--sun)) !important
        }

        .bar i {
            width: 100%;
            max-width: 38px;
            height: var(--h);
            border-radius: 10px 10px 4px 4px;
            background: linear-gradient(#7b91ff, var(--blue-2));
            animation: grow .8s ease-out
        }

        @keyframes grow {
            from {
                height: 0
            }
        }

        .donut {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            background: conic-gradient(var(--ok) 0 72%, var(--warn) 72% 90%, var(--bad) 90%)
        }

        .donut div {
            width: 116px;
            height: 116px;
            border-radius: 50%;
            background: var(--card);
            display: grid;
            place-content: center;
            text-align: center
        }

        .donut b {
            font-size: 26px
        }

        .legend {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
            border-bottom: 1px solid var(--line)
        }

        .table-wrap {
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap
        }

        th,
        td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid var(--line)
        }

        th {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600
        }

        .badge {
            padding: 4px 11px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 600;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 15%, transparent)
        }

        .overlay {
            position: fixed;
            inset: 0;
            background: rgba(10, 10, 30, .55);
            z-index: 25;
            display: none
        }

        @media (max-width:1150px) {
            .cards {
                grid-template-columns: repeat(2, 1fr)
            }

            .grid-2 {
                grid-template-columns: 1fr
            }
        }

        @media (max-width:900px) {
            .sidebar {
                transform: translateX(-100%)
            }

            body.drawer .sidebar {
                transform: none
            }

            body.drawer .overlay {
                display: block
            }

            .main {
                margin-left: 0
            }

            .search {
                display: none
            }

            header .spacer {
                margin-left: auto
            }

            header,
            main {
                padding-inline: 14px
            }
        }

        @media (max-width:520px) {
            .cards {
                grid-template-columns: 1fr
            }

            .bars {
                gap: 6px
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <div class="logo"><img src="/LTC-System/assets/images/lifora.ico" alt="" onerror="this.replaceWith('L')"></div>
            <div><b>Lifora</b><small>Manage Your Day</small></div>
        </div>
        <nav id="nav" aria-label="Menu utama"></nav>
        <div class="side-user">
            <div class="avatar">AD</div>
            <div><b>Administrator</b><small>Super Admin</small></div>
        </div>
    </aside>
    <div class="overlay" id="overlay"></div>
    <div class="flyout" id="flyout"></div>

    <div class="main">
        <header>
            <button class="btn-icon" id="toggle" aria-label="Buka atau tutup sidebar"></button>
            <div>
                <div class="crumb" id="crumb">Home</div>
                <h1 id="title">Dashboard</h1>
            </div>
            <label class="search" id="search"><input placeholder="Cari di tabel..." id="q" aria-label="Cari di tabel"></label>
            <span class="spacer"></span>
            <button class="btn-icon" id="theme" aria-label="Ganti tema"></button>
            <button class="btn-icon" id="bell" aria-label="Notifikasi"><span class="dot"></span></button>
        </header>

        <main>
            <section class="hero">
                <h2>Selamat datang, Admin 👋</h2>
                <p>Ringkasan aktivitas hari ini (data contoh).</p>
            </section>
            <section class="cards" id="cards"></section>
            <section class="grid-2">
                <div class="card">
                    <h3>Output per Hari (pcs)</h3>
                    <div class="bars" id="bars"></div>
                </div>
                <div class="card">
                    <h3>Status Mesin</h3>
                    <div class="donut">
                        <div><b>72%</b><small>Running</small></div>
                    </div>
                    <div class="legend"><span style="color:var(--ok)">● Running</span><b>36</b></div>
                    <div class="legend"><span style="color:var(--warn)">● Idle</span><b>9</b></div>
                    <div class="legend"><span style="color:var(--bad)">● Down</span><b>5</b></div>
                </div>
            </section>
            <section class="card">
                <h3>Aktivitas Terbaru</h3>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Pekerjaan</th>
                                <th>PIC</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="rows"></tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        /* ===== ICON ===== */
        const P = {
            home: '<path d="M3 11l9-8 9 8M5 10v10h14V10"/>',
            box: '<path d="M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8"/>',
            db: '<ellipse cx="12" cy="5" rx="8" ry="3"/><path d="M4 5v14c0 1.7 3.6 3 8 3s8-1.3 8-3V5M4 12c0 1.7 3.6 3 8 3s8-1.3 8-3"/>',
            chart: '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
            users: '<circle cx="9" cy="8" r="4"/><path d="M2 21c0-4 3-6 7-6s7 2 7 6M16 4a4 4 0 010 8M18 15c2.5.6 4 2.6 4 6"/>',
            gear: '<circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2"/>',
            menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
            chev: '<path d="M9 6l6 6-6 6"/>',
            bell: '<path d="M6 9a6 6 0 1112 0c0 6 2 7 2 7H4s2-1 2-7M10 20a2 2 0 004 0"/>',
            moon: '<path d="M20 14A8 8 0 0110 4a8 8 0 1010 10z"/>',
            search: '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>'
        };
        const icon = (n, c = '') => `<svg class="${c}" viewBox="0 0 24 24" aria-hidden="true">${P[n]}</svg>`;

        /* ===== MENU: ubah di sini (children = submenu) ===== */
        const MENU = [{
                section: 'UTAMA'
            },
            {
                title: 'Dashboard',
                icon: 'home',
                url: '#dashboard'
            },
            {
                title: 'Produksi',
                icon: 'box',
                children: [{
                        title: 'Production Tracking',
                        url: '#tracking'
                    },
                    {
                        title: 'Jadwal Produksi',
                        url: '#jadwal'
                    },
                    {
                        title: 'Status Mesin',
                        url: '#mesin'
                    }
                ]
            },
            {
                title: 'Master Data',
                icon: 'db',
                children: [{
                        title: 'Data Barang',
                        url: '#barang'
                    },
                    {
                        title: 'Data Mesin',
                        url: '#data-mesin'
                    },
                    {
                        title: 'Data Proses',
                        url: '#proses'
                    }
                ]
            },
            {
                title: 'Laporan',
                icon: 'chart',
                children: [{
                        title: 'Laporan Harian',
                        url: '#harian'
                    },
                    {
                        title: 'Laporan Bulanan',
                        url: '#bulanan'
                    }
                ]
            },
            {
                section: 'SISTEM'
            },
            {
                title: 'Pengguna',
                icon: 'users',
                children: [{
                        title: 'Daftar User',
                        url: '#user'
                    },
                    {
                        title: 'Hak Akses',
                        url: '#akses'
                    }
                ]
            },
            {
                title: 'Pengaturan',
                icon: 'gear',
                url: '#pengaturan'
            }
        ];

        const $ = id => document.getElementById(id);
        const nav = $('nav'),
            fly = $('flyout'),
            body = document.body;
        const desktop = matchMedia('(min-width:901px)');
        const isMini = () => desktop.matches && body.classList.contains('mini');
        const store = {
            get(k) {
                try {
                    return localStorage.getItem(k)
                } catch (e) {
                    return null
                }
            },
            set(k, v) {
                try {
                    localStorage.setItem(k, v)
                } catch (e) {}
            }
        };

        nav.innerHTML = MENU.map((m, i) => {
            if (m.section) return `<div class="section">${m.section}</div>`;
            const inner = `${icon(m.icon)}<span class="label">${m.title}</span>`;
            if (!m.children) return `<a class="item" data-i="${i}" href="${m.url}" aria-label="${m.title}">${inner}</a>`;
            return `<button class="item parent" data-i="${i}" aria-expanded="false" aria-label="${m.title}">${inner}${icon('chev','chev')}</button>
        <div class="sub"><div><ul>${m.children.map(c => `<li><a class="child" href="${c.url}">${c.title}</a></li>`).join('')}</ul></div></div>`;
        }).join('');

        function openParent(btn, open) {
            btn.classList.toggle('open', open);
            btn.setAttribute('aria-expanded', open);
            btn.nextElementSibling.classList.toggle('open', open);
        }

        /* Menandai menu aktif berdasarkan URL */
        function setActive() {
            const url = location.hash || '#dashboard';
            let title = 'Dashboard',
                crumb = 'Home';
            nav.querySelectorAll('.active,.has-active').forEach(e => e.classList.remove('active', 'has-active'));
            MENU.forEach((m, i) => {
                if (m.section) return;
                const el = nav.querySelector(`[data-i="${i}"]`);
                if (m.url === url) {
                    el.classList.add('active');
                    title = m.title;
                }
                const c = m.children?.find(c => c.url === url);
                if (c) {
                    el.classList.add('has-active');
                    openParent(el, true);
                    el.nextElementSibling.querySelector(`[href="${url}"]`).classList.add('active');
                    title = c.title;
                    crumb = 'Home / ' + m.title;
                }
            });
            $('title').textContent = title;
            $('crumb').textContent = crumb;
        }

        /* Popup submenu saat sidebar tinggal icon */
        let timer;
        const hideFly = () => fly.classList.remove('show');
        const laterHide = () => {
            timer = setTimeout(hideFly, 180)
        };

        function showFly(el) {
            if (!isMini()) return;
            clearTimeout(timer);
            const m = MENU[el.dataset.i];
            fly.innerHTML = `<strong>${m.title}</strong>` + (m.children || []).map(c =>
                `<a class="child ${location.hash === c.url ? 'active' : ''}" href="${c.url}">${c.title}</a>`).join('');
            fly.classList.add('show');
            const top = el.getBoundingClientRect().top;
            fly.style.top = Math.max(8, Math.min(top, innerHeight - fly.offsetHeight - 8)) + 'px';
        }
        nav.querySelectorAll('.item').forEach(el => {
            el.addEventListener('mouseenter', () => showFly(el));
            el.addEventListener('focus', () => showFly(el));
            el.addEventListener('mouseleave', laterHide);
        });
        fly.addEventListener('mouseenter', () => clearTimeout(timer));
        fly.addEventListener('mouseleave', laterHide);
        fly.addEventListener('click', hideFly);
        nav.addEventListener('scroll', hideFly);

        nav.addEventListener('click', e => {
            const p = e.target.closest('.parent');
            if (p) {
                if (isMini()) return showFly(p);
                const open = !p.classList.contains('open');
                nav.querySelectorAll('.parent').forEach(x => openParent(x, false)); // accordion
                openParent(p, open);
            } else if (e.target.closest('a')) body.classList.remove('drawer');
        });

        /* Toggle sidebar, drawer mobile, tema */
        $('toggle').onclick = () => {
            hideFly();
            if (desktop.matches) store.set('mini', body.classList.toggle('mini') ? 1 : 0);
            else body.classList.toggle('drawer');
        };
        $('overlay').onclick = () => body.classList.remove('drawer');
        addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                hideFly();
                body.classList.remove('drawer');
            }
        });
        $('theme').onclick = () => {
            const dark = document.documentElement.dataset.theme !== 'dark';
            document.documentElement.dataset.theme = dark ? 'dark' : '';
            store.set('theme', dark ? 'dark' : '');
        };
        if (store.get('mini') === '1') body.classList.add('mini');
        document.documentElement.dataset.theme = store.get('theme') || '';

        $('toggle').innerHTML = icon('menu');
        $('theme').innerHTML = icon('moon');
        $('bell').insertAdjacentHTML('afterbegin', icon('bell'));
        $('search').insertAdjacentHTML('afterbegin', icon('search'));

        /* ===== DATA CONTOH: ganti dengan data dari PHP/API ===== */
        $('cards').innerHTML = [
            ['Total Order', '1.248', '▲ 12% dari kemarin', 'box', '#4f6bff', 'var(--ok)'],
            ['Output Hari Ini', '8.530', '▲ 5% dari kemarin', 'chart', '#ff9f43', 'var(--ok)'],
            ['Operator Aktif', '86', 'Shift 1', 'users', '#12a979', 'var(--muted)'],
            ['Mesin Down', '5', '▲ 2 dari kemarin', 'gear', '#e5484d', 'var(--bad)']
        ].map(([t, v, n, i, c, nc]) => `<div class="card stat"><div><span>${t}</span><b>${v}</b><small style="color:${nc}">${n}</small></div><div class="ico" style="--c:${c}">${icon(i)}</div></div>`).join('');

        $('bars').innerHTML = [
                ['Sen', 62],
                ['Sel', 78],
                ['Rab', 55],
                ['Kam', 90],
                ['Jum', 72],
                ['Sab', 45],
                ['Min', 20]
            ]
            .map(([d, h]) => `<div class="bar" title="${d}: ${h*100} pcs"><i style="--h:${h}%"></i>${d}</div>`).join('');

        const ST = {
            Selesai: 'var(--ok)',
            Proses: 'var(--warn)',
            Tertunda: 'var(--bad)'
        };
        $('rows').innerHTML = [
            ['WO-001', 'Cutting kabel', 'Budi', 'Selesai'],
            ['WO-002', 'Crimping terminal', 'Sari', 'Proses'],
            ['WO-003', 'Assembly harness', 'Andi', 'Proses'],
            ['WO-004', 'Inspeksi QC', 'Dewi', 'Tertunda'],
            ['WO-005', 'Packing', 'Rudi', 'Selesai']
        ].map(([k, j, p, s]) => `<tr><td><b>${k}</b></td><td>${j}</td><td>${p}</td><td><span class="badge" style="--c:${ST[s]}">${s}</span></td></tr>`).join('');

        $('q').oninput = e => {
            const q = e.target.value.toLowerCase();
            [...$('rows').rows].forEach(r => r.hidden = !r.textContent.toLowerCase().includes(q));
        };

        addEventListener('hashchange', setActive);
        setActive();
    </script>
</body>

</html>