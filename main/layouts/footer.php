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
        search: '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
        target: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        logout: '<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>',
    };
    const icon = (n, c = '') => `<svg class="${c}" viewBox="0 0 24 24" aria-hidden="true">${P[n]}</svg>`;

    /* ===== MENU: ubah di sini (children = submenu) ===== */
    const BASE = '/lifora';

    const MENU = [{
            section: 'UTAMA'
        },
        {
            title: 'Dashboard',
            icon: 'home',
            url: BASE + '/main/dashboard/'
        },
        {
            title: 'Target Career',
            icon: 'target',
            children: [{
                    title: 'Category Career',
                    url: BASE + '/main/target-karir/kategori-karir/'
                },
                {
                    title: 'Subtest Career',
                    url: BASE + '/main/target-karir/subtest-karir/'
                },
                {
                    title: 'Materi Subtest',
                    url: '#materi-subtest'
                },
                {
                    title: 'Try Out',
                    url: '#try-out'
                }
            ]
        },
        {
            title: 'Keluar',
            icon: 'logout',
            url: BASE + '/logout.php'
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

    /* Menandai menu aktif berdasarkan path halaman */
    const normalize = u => new URL(u, location.href).pathname
        .replace(/index\.php$/, '')
        .replace(/\/+$/, '');
    const isCurrent = u => !u.startsWith('#') && normalize(u) === normalize(location.pathname);

    function setActive() {
        let title = 'Dashboard',
            crumb = 'Home';
        nav.querySelectorAll('.active,.has-active').forEach(e => e.classList.remove('active', 'has-active'));
        MENU.forEach((m, i) => {
            if (m.section) return;
            const el = nav.querySelector(`[data-i="${i}"]`);
            if (m.url && isCurrent(m.url)) {
                el.classList.add('active');
                title = m.title;
            }
            const c = m.children?.find(c => isCurrent(c.url));
            if (c) {
                el.classList.add('has-active');
                openParent(el, true);
                el.nextElementSibling.querySelector(`[href="${c.url}"]`).classList.add('active');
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
            `<a class="child ${isCurrent(c.url) ? 'active' : ''}" href="${c.url}">${c.title}</a>`).join('');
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

    /* Data contoh hanya jalan di halaman dashboard */
    if ($('cards')) {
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
    }

    setActive();
</script>
</body>

</html>