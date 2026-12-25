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