<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fiscal Support Helpdesk - Professional IT Support Platform</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favi.png') }}">
    <!-- Premium Financial Tech Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        heading: ['Rajdhani', 'sans-serif'],
                        body: ['Exo 2', 'sans-serif'],
                    },
                },
            },
        }
    </script>
    <style>
        /* ═══════════════════════════════════════════════════════════════
           DESIGN PHILOSOPHY: Premium Financial Tech (Neo-Brutalism)
           
           Color Palette:
           - Primary Navy: #0a0f1a (Deep foundation)
           - Accent Green: #22c55e (Emerald - growth, success)
           - Secondary Charcoal: #1a1f2e (Depth)
           - Accent Gold: #d4af37 (Premium touches)
           - Text Light: #e2e8f0 (Primary text)
           - Text Muted: #7a8a9e (Secondary text)
           
           Typography:
           - Headings: Rajdhani Bold (700) - Professional, geometric
           - Body: Exo 2 Regular (400) - Modern, readable
        ═══════════════════════════════════════════════════════════════ */
        :root {
            --clr-bg:        #0a0f1a;
            --clr-surface:   #1a1f2e;
            --clr-accent:    #22c55e;
            --clr-accent-light: #4ade80;
            --clr-accent-gold: #d4af37;
            --clr-text:      #e2e8f0;
            --clr-text-muted:#7a8a9e;
            --clr-border:    rgba(34, 197, 94, 0.15);
        }

        /* ═══════════════════════════════════════════════════════════════
           RESET & BASE
        ═══════════════════════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Exo 2', sans-serif;
            background: var(--clr-bg);
            color: var(--clr-text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ═══════════════════════════════════════════════════════════════
           BACKGROUND - PREMIUM GRADIENT MESH WITH FLOATING ORBS
        ═══════════════════════════════════════════════════════════════ */
        .bg-branded {
            position: fixed;
            inset: 0;
            z-index: 0;
            background: linear-gradient(135deg, #0a0f1a 0%, #0f1420 50%, #0a0f1a 100%);
        }

        .bg-radial {
            position: fixed;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            background:
                radial-gradient(ellipse 80% 60% at 20% 30%, rgba(34, 197, 94, 0.12), transparent 50%),
                radial-gradient(ellipse 60% 70% at 80% 70%, rgba(14, 165, 233, 0.08), transparent 50%),
                radial-gradient(ellipse 100% 80% at 50% 50%, rgba(212, 175, 55, 0.06), transparent 70%);
            animation: radial-shift 25s ease-in-out infinite alternate;
        }

        @keyframes radial-shift {
            0% { 
                transform: translate(0, 0) scale(1);
                opacity: 0.6;
            }
            50% { 
                transform: translate(-3%, 2%) scale(1.05);
                opacity: 0.9;
            }
            100% { 
                transform: translate(-2%, -1%) scale(1.03);
                opacity: 0.6;
            }
        }

        /* Floating Orbs */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.25;
            z-index: 2;
            pointer-events: none;
        }
        
        .orb-1 { 
            width: 420px; height: 420px; 
            background: radial-gradient(circle, rgba(34,197,94,0.3), transparent 70%);
            top: -120px; left: -100px; 
            animation: float-1 18s ease-in-out infinite; 
        }
        
        .orb-2 { 
            width: 350px; height: 350px; 
            background: radial-gradient(circle, rgba(14,165,233,0.25), transparent 70%);
            bottom: 5%; right: -80px; 
            animation: float-2 22s ease-in-out infinite; 
        }

        .orb-3 {
            width: 380px; height: 380px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.2), transparent 70%);
            top: 50%; left: 10%;
            animation: float-3 28s ease-in-out infinite;
        }

        @keyframes float-1 { 
            0%, 100% { transform: translate(0, 0) scale(1); } 
            33% { transform: translate(80px, 100px) scale(1.15); }
            66% { transform: translate(-40px, 60px) scale(0.95); }
        }
        
        @keyframes float-2 { 
            0%, 100% { transform: translate(0, 0) rotate(0deg); } 
            50% { transform: translate(-90px, -70px) rotate(180deg); } 
        }

        @keyframes float-3 {
            0%, 100% { transform: translate(0, 0); }
            40% { transform: translate(40px, -60px); }
            70% { transform: translate(-30px, 30px); }
        }

        /* ═══════════════════════════════════════════════════════════════
           GRID OVERLAY - GEOMETRIC PRECISION
        ═══════════════════════════════════════════════════════════════ */
        .bg-grid {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(34,197,94,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34,197,94,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black 20%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 50%, black 20%, transparent 80%);
            animation: grid-pulse 6s ease-in-out infinite;
        }

        @keyframes grid-pulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 0.65; }
        }

        /* ═══════════════════════════════════════════════════════════════
           CONTENT LAYER
        ═══════════════════════════════════════════════════════════════ */
        .content-layer { position: relative; z-index: 10; }

        /* ═══════════════════════════════════════════════════════════════
           NAVIGATION - PREMIUM GLASSMORPHISM
        ═══════════════════════════════════════════════════════════════ */
        .nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10, 15, 26, 0.75);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-bottom: 1px solid rgba(34, 197, 94, 0.15);
            transition: all 0.3s ease;
            box-shadow: 0 2px 24px rgba(0,0,0,0.4);
        }

        .nav.scrolled {
            background: rgba(10, 15, 26, 0.95);
            box-shadow: 0 4px 30px rgba(0,0,0,0.5);
        }

        .nav-inner {
            max-width: 1320px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        /* Brand - Premium Logo */
        .brand { display: flex; align-items: center; gap: 1rem; }
        .logo-wrap { 
            position: relative; 
            width: 52px; 
            height: 52px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            border-radius: 12px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            box-shadow: 0 4px 20px rgba(34, 197, 94, 0.3);
        }
        .logo-wrap img { 
            width: 44px; 
            height: 44px; 
            object-fit: contain; 
            position: relative; 
            z-index: 2; 
            filter: drop-shadow(0 0 10px rgba(34, 197, 94, 0.45));
            transition: transform .4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .logo-wrap:hover img { transform: scale(1.1) rotate(5deg); }

        .brand-text h1 { 
            font-family: 'Rajdhani', sans-serif; 
            font-size: 1.55rem; 
            font-weight: 700; 
            letter-spacing: .5px; 
            line-height: 1.1;
            background: linear-gradient(135deg, #4ade80, #86efac);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .brand-text p { 
            font-size: .78rem; 
            font-weight: 600; 
            color: var(--clr-text-muted); 
            letter-spacing: 1.2px; 
            text-transform: uppercase; 
            margin-top: 1px; 
        }

        .brand-badge {
            display: inline-flex; 
            align-items: center; 
            gap: .45rem;
            margin-left: 1.25rem;
            padding: .28rem .75rem;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            border-radius: 50px;
            box-shadow: 0 2px 12px rgba(34, 197, 94, 0.2);
            transition: all 0.3s ease;
        }
        .brand-badge:hover {
            background: rgba(34, 197, 94, 0.15);
            border-color: rgba(34, 197, 94, 0.35);
        }
        .badge-dot { 
            width: 6px; 
            height: 6px; 
            border-radius: 50%; 
            background: var(--clr-accent);
            animation: pulse-dot 2s infinite; 
        }
        @keyframes pulse-dot { 
            0%, 100% { opacity: 1; transform: scale(1); } 
            50% { opacity: .4; transform: scale(0.85); } 
        }
        .badge-dot + span { 
            font-size: .7rem; 
            font-weight: 600; 
            color: var(--clr-accent); 
            letter-spacing: 1px; 
            text-transform: uppercase; 
        }

        /* ─── Nav Buttons - Premium ─── */
        .nav-actions { display: flex; gap: .9rem; align-items: center; }

        .btn {
            position: relative; 
            overflow: hidden;
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            gap: .5rem;
            padding: .7rem 1.7rem;
            border-radius: 10px;
            font-family: 'Exo 2', sans-serif;
            font-size: .88rem; 
            font-weight: 600;
            cursor: pointer; 
            text-decoration: none;
            transition: all .25s cubic-bezier(.4,0,.2,1);
            border: 2px solid transparent;
        }

        .btn::after {
            content: '';
            position: absolute; top: 50%; left: 50%;
            width: 0; height: 0;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width .5s ease, height .5s ease, opacity .5s;
            opacity: 0;
        }
        .btn:active::after { width: 300px; height: 300px; opacity: 1; transition: width 0s, height 0s, opacity 0s; }

        /* Login – outline style */
        .btn-login {
            background: rgba(34,197,94,0.08);
            border-color: rgba(34,197,94,0.35);
            color: var(--clr-text);
        }
        .btn-login svg { stroke: var(--clr-accent); transition: transform .3s; }
        .btn-login:hover {
            background: rgba(34,197,94,0.15);
            border-color: var(--clr-accent);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(34,197,94,0.2), inset 0 1px 0 rgba(255,255,255,0.05);
        }
        .btn-login:hover svg { transform: translateX(3px); }

        /* Register – filled gradient style */
        .btn-register {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            box-shadow: 0 4px 16px rgba(34,197,94,0.35);
        }
        .btn-register svg { stroke: #fff; transition: transform .3s; }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(34,197,94,0.45);
        }
        .btn-register:hover svg { transform: translateX(3px); }

        /* Dashboard */
        .btn-dashboard {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: #fff;
            box-shadow: 0 4px 16px rgba(34,197,94,0.35);
        }
        .btn-dashboard:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(34,197,94,0.45); }

        /* ─── Hero ─── */
        .hero {
            max-width: 1200px; margin: 0 auto;
            padding: 5.5rem 2rem 2rem;
            text-align: left;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .hero-label {
            display: inline-flex; align-items: center; gap: .5rem;
            margin-bottom: 1.4rem;
            padding: .35rem .9rem;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.2);
            border-radius: 50px;
            animation: fadeDown .6s ease both;
        }
        .hero-label span { font-size: .72rem; font-weight: 700; color: var(--clr-accent); letter-spacing: 1.4px; text-transform: uppercase; }
        @keyframes fadeDown { from { opacity:0; transform: translateY(-16px); } to { opacity:1; transform: translateY(0); } }

        .hero h1 {
            font-family: 'Rajdhani', sans-serif;
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 700;
            letter-spacing: .5px;
            line-height: 1.15;
            margin-bottom: 1.5rem;
        }

        .hero h1 .accent {
            background: linear-gradient(135deg, #4ade80, #22c55e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 1.1rem;
            line-height: 1.7;
            color: var(--clr-text-muted);
            margin-bottom: 2rem;
            max-width: 500px;
        }

        .hero-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chart-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.05), transparent);
            border: 1px solid rgba(34, 197, 94, 0.15);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .chart-canvas {
            position: relative;
            width: 100%;
            height: 100%;
            padding: 2rem;
        }

        .chart-glow {
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at center, rgba(34, 197, 94, 0.1), transparent);
            pointer-events: none;
        }

        .chart-grid {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            opacity: 0.3;
        }

        .grid-line {
            height: 1px;
            background: linear-gradient(90deg, rgba(34, 197, 94, 0.2), transparent);
        }

        .chart-bars {
            position: absolute;
            bottom: 80px;
            left: 5%;
            right: 5%;
            height: 200px;
            display: flex;
            align-items: flex-end;
            justify-content: space-around;
            gap: 12px;
        }

        .bar {
            flex: 1;
            background: linear-gradient(180deg, #22c55e, #16a34a);
            border-radius: 8px 8px 0 0;
            box-shadow: 0 -4px 16px rgba(34, 197, 94, 0.4);
            animation: bar-grow 1.5s ease-out forwards;
            position: relative;
            overflow: hidden;
        }

        .bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(180deg, #6ee7b7, #34d399);
            border-radius: 8px 8px 0 0;
            box-shadow: 0 -2px 10px rgba(34, 197, 94, 0.5);
        }

        .bar::after {
            content: '';
            position: absolute;
            top: 0;
            right: -8px;
            width: 8px;
            height: 100%;
            background: linear-gradient(90deg, rgba(34, 197, 94, 0.6), rgba(34, 197, 94, 0.3));
            transform: skewY(-45deg);
            transform-origin: top right;
        }

        .bar:nth-child(1) { height: 40%; animation-delay: 0.1s; }
        .bar:nth-child(2) { height: 60%; animation-delay: 0.2s; }
        .bar:nth-child(3) { height: 50%; animation-delay: 0.3s; }
        .bar:nth-child(4) { height: 80%; animation-delay: 0.4s; }
        .bar:nth-child(5) { height: 70%; animation-delay: 0.5s; }
        .bar:nth-child(6) { height: 90%; animation-delay: 0.6s; }

        @keyframes bar-grow {
            from { 
                height: 0; 
                opacity: 0;
            }
        }

        /* Chart line */
        .chart-line {
            position: absolute;
            bottom: 80px;
            left: 5%;
            right: 5%;
            height: 300px;
            pointer-events: none;
        }

        .line-path {
            fill: none;
            stroke: #d4af37;
            stroke-width: 3;
            filter: drop-shadow(0 0 10px rgba(212, 175, 55, 0.6));
            animation: draw-line 2s ease-out forwards;
            stroke-dasharray: 1000;
            stroke-dashoffset: 1000;
        }

        @keyframes draw-line {
            to { stroke-dashoffset: 0; }
        }

        .line-dot {
            fill: #d4af37;
            filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.8));
            animation: dot-appear 0.5s ease-out backwards;
        }

        .line-dot:nth-child(1) { animation-delay: 0.3s; }
        .line-dot:nth-child(2) { animation-delay: 0.5s; }
        .line-dot:nth-child(3) { animation-delay: 0.7s; }
        .line-dot:nth-child(4) { animation-delay: 0.9s; }
        .line-dot:nth-child(5) { animation-delay: 1.1s; }
        .line-dot:nth-child(6) { animation-delay: 1.3s; }

        @keyframes dot-appear {
            from { 
                opacity: 0; 
                transform: scale(0);
            }
        }

        /* ─── Welcome Card - Premium ─── */
        .welcome-wrap { 
            max-width: 900px; 
            margin: 4rem auto 0; 
        }
        .welcome-card {
            background: linear-gradient(135deg, rgba(26, 31, 46, 0.7), rgba(26, 31, 46, 0.5));
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border: 1px solid rgba(34, 197, 94, 0.15);
            border-radius: 20px;
            padding: 2.5rem;
            position: relative; 
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .welcome-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        }
        .welcome-card::before {
            content: '';
            position: absolute; 
            top: 0; 
            left: 10%; 
            right: 10%; 
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--clr-accent), transparent);
        }

        .card-header { 
            display: flex; 
            align-items: center; 
            gap: 1rem; 
            margin-bottom: 1.2rem; 
        }
        .card-icon {
            width: 46px; 
            height: 46px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 12px;
            display: flex; 
            align-items: center; 
            justify-content: center;
            box-shadow: 0 4px 18px rgba(34, 197, 94, 0.4);
        }
        .card-icon svg { 
            width: 24px; 
            height: 24px; 
            stroke: #fff; 
        }
        .card-header h2 { 
            font-family: 'Rajdhani', sans-serif; 
            font-size: 1.5rem; 
            font-weight: 700; 
            color: var(--clr-text); 
        }

        .card-body { 
            font-size: 1rem; 
            line-height: 1.7; 
            color: var(--clr-text-muted); 
            font-weight: 400; 
        }
        .card-body strong { 
            color: var(--clr-accent-light); 
            font-weight: 700; 
        }

        /* Stats */
        .stats { 
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 1rem; 
            margin-top: 2rem; 
        }
        .stat {
            text-align: center; 
            padding: 1.3rem 1rem;
            background: rgba(34, 197, 94, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(34, 197, 94, 0.15);
            border-radius: 14px;
            transition: all .4s cubic-bezier(.4,0,.2,1);
        }
        .stat:hover { 
            transform: translateY(-5px) scale(1.02); 
            border-color: var(--clr-accent); 
            box-shadow: 0 14px 40px rgba(34, 197, 94, 0.3);
        }
        .stat-num {
            font-family: 'Rajdhani', sans-serif;
            font-size: 2.2rem; 
            font-weight: 700;
            background: linear-gradient(135deg, #22c55e, #4ade80);
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent;
            display: block;
        }
        .stat-label { 
            font-size: .85rem; 
            color: var(--clr-text-muted); 
            font-weight: 600; 
            margin-top: .15rem; 
        }

        /* ─── Scrolling Banner ─── */
        .banner-wrap { 
            margin-top: 4rem; 
            overflow: hidden; 
            position: relative; 
        }
        .banner-wrap::before,
        .banner-wrap::after {
            content: ''; 
            position: absolute; 
            top: 0; 
            bottom: 0;
            width: 150px; 
            z-index: 10; 
            pointer-events: none;
        }
        .banner-wrap::before {
            left: 0;
            background: linear-gradient(90deg, var(--clr-bg) 0%, transparent 100%);
        }
        .banner-wrap::after {
            right: 0;
            background: linear-gradient(270deg, var(--clr-bg) 0%, transparent 100%);
        }
        .banner {
            background: rgba(34, 197, 94, 0.08);
            border-top: 1px solid rgba(34, 197, 94, 0.15);
            border-bottom: 1px solid rgba(34, 197, 94, 0.15);
            padding: 1.5rem 0;
        }
        .banner-track { 
            display: flex; 
            gap: 3rem; 
            animation: scroll-left 32s linear infinite; 
        }
        @keyframes scroll-left { 
            0% { transform: translateX(0); } 
            100% { transform: translateX(-50%); } 
        }
        .banner-item { 
            display: flex; 
            align-items: center; 
            gap: .75rem; 
            white-space: nowrap; 
            font-size: 1rem; 
            font-weight: 700; 
            color: var(--clr-text); 
        }
        .banner-icon {
            width: 32px; 
            height: 32px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 8px;
            display: flex; 
            align-items: center; 
            justify-content: center;
            box-shadow: 0 4px 16px rgba(34, 197, 94, 0.4);
        }
        .banner-icon svg { 
            width: 16px; 
            height: 16px; 
            stroke: #fff; 
        }

        .banner-separator {
            width: 5px; 
            height: 5px; 
            border-radius: 50%; 
            background: var(--clr-accent); 
            opacity: .6; 
        }

        /* ─── Typewriter ─── */
        .typewriter-wrap { 
            max-width: 780px; 
            margin: 4rem auto 4rem; 
            text-align: center; 
        }
        .typewriter-card {
            background: linear-gradient(135deg, rgba(26, 31, 46, 0.7), rgba(26, 31, 46, 0.5));
            backdrop-filter: blur(25px) saturate(180%);
            border: 1px solid rgba(34, 197, 94, 0.15);
            border-radius: 18px;
            padding: 2.5rem 2rem;
            box-shadow: 0 16px 48px rgba(0,0,0,0.4);
            position: relative;
        }
        .typewriter-card::before {
            content: '';
            position: absolute; 
            top: 0; 
            left: 12%; 
            right: 12%; 
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--clr-accent), transparent);
        }
        .tw-label { 
            font-size: .72rem; 
            font-weight: 800; 
            color: var(--clr-accent-light); 
            letter-spacing: 1.8px; 
            text-transform: uppercase; 
            margin-bottom: .9rem; 
        }
        .tw-text {
            font-family: 'Rajdhani', sans-serif;
            font-size: clamp(1.6rem, 4vw, 2.2rem);
            font-weight: 700; 
            color: var(--clr-text);
            min-height: 72px;
            display: flex; 
            align-items: center; 
            justify-content: center;
        }
        .tw-text .cursor {
            display: inline-block;
            border-right: 4px solid var(--clr-accent);
            padding-right: 6px;
            animation: blink .8s step-end infinite;
        }
        @keyframes blink { 
            0%, 100% { border-color: var(--clr-accent); } 
            50% { border-color: transparent; } 
        }

        /* ─── Footer ─── */
        .footer {
            position: relative;
            margin-top: 3rem;
            padding: 3rem 2rem 1.5rem;
            background: linear-gradient(180deg, rgba(10, 15, 26, 0.5), rgba(10, 15, 26, 0.95));
            backdrop-filter: blur(30px);
            border-top: 1px solid rgba(34, 197, 94, 0.15);
        }
        .footer::before {
            content: '';
            position: absolute; 
            top: 0; 
            left: 12%; 
            right: 12%; 
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--clr-accent), transparent);
        }

        .footer-inner {
            max-width: 1120px; 
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 2.5rem;
        }

        .footer-brand { 
            display: flex; 
            flex-direction: column; 
            gap: .9rem; 
        }
        .footer-logo { 
            display: flex; 
            align-items: center; 
            gap: .85rem; 
        }
        .footer-logo img { 
            width: 38px; 
            height: 38px; 
            object-fit: contain; 
            filter: drop-shadow(0 0 12px rgba(34, 197, 94, 0.4)); 
        }
        .footer-logo-text { 
            font-family: 'Rajdhani', sans-serif; 
            font-size: 1.2rem; 
            font-weight: 700; 
            color: var(--clr-text);
            line-height: 1.15; 
        }
        .footer-logo-text span { 
            display: block; 
            font-size: .68rem; 
            font-weight: 600; 
            color: var(--clr-text-muted); 
            letter-spacing: 1.2px; 
            text-transform: uppercase; 
            margin-top: 2px; 
        }
        .footer-desc { 
            font-size: .88rem; 
            line-height: 1.7; 
            color: var(--clr-text-muted); 
            max-width: 280px; 
        }

        .footer-status {
            display: inline-flex; 
            align-items: center; 
            gap: .45rem;
            padding: .3rem .75rem;
            background: rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.2);
            border-radius: 50px;
            width: fit-content;
        }
        .footer-status span { 
            font-size: .7rem; 
            font-weight: 700; 
            color: var(--clr-accent-light); 
            letter-spacing: .9px; 
            text-transform: uppercase; 
        }

        .footer-col h4 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 1rem; 
            font-weight: 700;
            color: var(--clr-text);
            letter-spacing: .6px; 
            text-transform: uppercase;
            margin-bottom: 1rem;
            position: relative; 
            padding-bottom: .6rem;
        }
        .footer-col h4::after {
            content: '';
            position: absolute; 
            bottom: 0; 
            left: 0;
            width: 30px; 
            height: 3px;
            background: linear-gradient(90deg, var(--clr-accent), transparent);
            border-radius: 3px;
        }

        .footer-links { 
            list-style: none; 
            display: flex; 
            flex-direction: column; 
            gap: .55rem; 
        }
        .footer-links li a {
            text-decoration: none;
            font-size: .88rem; 
            font-weight: 500;
            color: var(--clr-text-muted);
            display: inline-flex; 
            align-items: center; 
            gap: .4rem;
            transition: all .3s ease;
        }
        .footer-links li a svg { 
            width: 13px; 
            height: 13px; 
            stroke: var(--clr-accent); 
            opacity: .5; 
            transition: all .3s ease; 
        }
        .footer-links li a:hover { 
            color: var(--clr-text); 
            gap: .7rem; 
            transform: translateX(3px);
        }
        .footer-links li a:hover svg { 
            opacity: 1; 
        }

        .footer-bottom {
            max-width: 1120px; 
            margin: 2rem auto 0;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(34, 197, 94, 0.15);
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            flex-wrap: wrap; 
            gap: .8rem;
        }
        .footer-copy { 
            font-size: .78rem; 
            color: var(--clr-text-muted); 
            font-weight: 500; 
        }
        .footer-copy .year { 
            color: var(--clr-accent-light); 
            font-weight: 700; 
        }
        .footer-social { 
            display: flex; 
            gap: .7rem; 
        }
        .footer-social a {
            width: 36px; 
            height: 36px;
            display: flex; 
            align-items: center; 
            justify-content: center;
            border-radius: 8px;
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid rgba(34, 197, 94, 0.15);
            transition: all .3s ease;
            text-decoration: none;
        }
        .footer-social a svg { 
            width: 16px; 
            height: 16px; 
            stroke: var(--clr-text-muted); 
            transition: stroke .3s ease; 
        }
        .footer-social a:hover { 
            background: rgba(34, 197, 94, 0.2);
            border-color: var(--clr-accent); 
            transform: translateY(-3px); 
            box-shadow: 0 6px 22px rgba(34, 197, 94, 0.3);
        }
        .footer-social a:hover svg { 
            stroke: var(--clr-accent-light); 
        }

        /* ─── Responsive ─── */
        @media (max-width: 1024px) {
            .hero-content {
                grid-template-columns: 1fr;
            }
            .chart-container {
                margin-top: 3rem;
            }
        }
        @media (max-width: 768px) {
            .nav-inner { flex-direction: column; gap: 1rem; }
            .brand { flex-wrap: wrap; justify-content: center; text-align: center; }
            .brand-badge { margin-left: 0; }
            .nav-actions { flex-direction: column; width: 100%; }
            .btn { width: 100%; justify-content: center; }
            .welcome-card { padding: 1.8rem 1.2rem; }
            .stats { grid-template-columns: 1fr; }
            .footer-inner { grid-template-columns: 1fr; gap: 1.8rem; }
            .footer-bottom { flex-direction: column; align-items: center; text-align: center; }
            .chart-bars { gap: 15px; }
            .bar { width: 40px; }
        }
    </style>
</head>
<body>

<!-- ═══ BACKGROUND LAYERS ═══ -->
<div class="bg-branded"></div>
<div class="bg-radial"></div>
<div class="orb orb-1"></div>
<div class="orb orb-2"></div>
<div class="orb orb-3"></div>
<div class="bg-grid"></div>

<!-- ═══ CONTENT ═══ -->
<div class="content-layer">

    <!-- Navigation -->
    <nav class="nav" id="navbar">
        <div class="nav-inner">
            <div class="brand">
                <div class="logo-wrap">
                    <img src="{{ asset('assets/img/favi.png') }}" alt="Logo">
                </div>
                <div class="brand-text">
                    <h1>Fiscal Support Services</h1>
                    <p>Helpdesk System</p>
                </div>
                <div class="brand-badge">
                    <span class="badge-dot"></span>
                    <span>System Operational</span>
                </div>
            </div>

            <div class="nav-actions">
                @if (Auth::check())
                    <a href="{{ route('admin.index') }}" class="btn btn-dashboard">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1m-6 0h6"/></svg>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('show.login') }}" class="btn btn-login">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4 4m0 0l4 4m-4-4h12m0-13a5 5 0 11-10 0 5 5 0 0110 0zM3 8v13"/></svg>
                        Login
                    </a>
                    <a href="{{ route('show.register') }}" class="btn btn-register">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        Get Started
                    </a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section with Chart -->
    <section class="hero">
        <div class="hero-content">
            <!-- Left Column - Text -->
            <div>
                <div class="hero-label">
                    <span class="badge-dot"></span>
                    <span>Now Available</span>
                </div>
                <h1>
                    Manage Jobs & Support Tickets
                    <span class="accent">Without the Chaos</span>
                </h1>
                <p>
                    A local-first system built for technicians and support teams. Track tickets, 
                    assign jobs, and stay productive — all in one place.
                </p>
                <div class="hero-actions">
                    @if (!Auth::check())
                        <a href="{{ route('show.register') }}" class="btn btn-register">
                            Start Free Trial
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        <a href="#" class="btn btn-login">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="18" height="18">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Watch Demo
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right Column - 3D Chart -->
            <div class="chart-container">
                <div class="chart-wrapper">
                    <div class="chart-canvas">
                        <div class="chart-glow"></div>
                        
                        <!-- Grid lines -->
                        <div class="chart-grid">
                            <div class="grid-line"></div>
                            <div class="grid-line"></div>
                            <div class="grid-line"></div>
                            <div class="grid-line"></div>
                        </div>

                        <!-- 3D Bars -->
                        <div class="chart-bars">
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                            <div class="bar"></div>
                        </div>

                        <!-- Line graph -->
                        <svg class="chart-line" viewBox="0 0 600 300" preserveAspectRatio="none">
                            <path class="line-path" d="M 20,250 L 100,180 L 180,200 L 260,120 L 340,140 L 420,60 L 500,80" />
                            <circle class="line-dot" cx="20" cy="250" r="5" />
                            <circle class="line-dot" cx="100" cy="180" r="5" />
                            <circle class="line-dot" cx="180" cy="200" r="5" />
                            <circle class="line-dot" cx="260" cy="120" r="5" />
                            <circle class="line-dot" cx="340" cy="140" r="5" />
                            <circle class="line-dot" cx="420" cy="60" r="5" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Welcome Card -->
    <div class="welcome-wrap">
        <div class="welcome-card">
            <div class="card-header">
                <div class="card-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"/></svg>
                </div>
                <h2>Welcome to Your Command Center</h2>
            </div>
            <p class="card-body">
                We're excited to have you here! Our platform is designed by technicians, for technicians.
                Whether you're managing a team or working solo, we've built the tools you need to
                <strong>streamline your workflow</strong>, <strong>stay organized</strong>, and
                <strong>deliver exceptional service</strong> to your clients.
            </p>
            <div class="stats">
                <div class="stat">
                    <span class="stat-num">24/7</span>
                    <span class="stat-label">Always Available</span>
                </div>
                <div class="stat">
                    <span class="stat-num">100%</span>
                    <span class="stat-label">Local First</span>
                </div>
                <div class="stat">
                    <span class="stat-num">∞</span>
                    <span class="stat-label">Unlimited Tickets</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Scrolling Feature Banner -->
    <div class="banner-wrap">
        <div class="banner">
            <div class="banner-track" id="bannerTrack"></div>
        </div>
    </div>

    <!-- Typewriter -->
    <div class="typewriter-wrap">
        <div class="typewriter-card">
            <div class="tw-label">What We Help You Do</div>
            <div class="tw-text">
                <span class="cursor" id="typewriter"></span>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-brand">
                <div class="footer-logo">
                    <img src="{{ asset('assets/img/favi.png') }}" alt="Logo">
                    <div class="footer-logo-text">
                        Fiscal Support Services
                        <span>Helpdesk System</span>
                    </div>
                </div>
                <p class="footer-desc">A local-first helpdesk platform built for technicians and support teams. Stay organised, deliver faster, work smarter.</p>
                <div class="footer-status">
                    <span class="badge-dot"></span>
                    <span>System Operational</span>
                </div>
            </div>

            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="{{ route('show.login') }}"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/></svg> Login</a></li>
                    <li><a href="{{ route('show.register') }}"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg> Register</a></li>
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1m-6 0h6"/></svg> Dashboard</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Features</h4>
                <ul class="footer-links">
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Job Tracking</a></li>
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Scheduling</a></li>
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg> Team Management</a></li>
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg> Analytics</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4>Support</h4>
                <ul class="footer-links">
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Help Center</a></li>
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> Contact Us</a></li>
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg> Privacy Policy</a></li>
                    <li><a href="#"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h12m-6-8h6m-6 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Terms of Service</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy">&copy; <span class="year">2026</span> Fiscal Support Services. All Rights Reserved.</p>
            <div class="footer-social">
                <a href="#" aria-label="Facebook">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 2h-3a6 6 0 00-6 6v3H7v4h3v8h4v-8h3l1-4h-4V8a1 1 0 011-1h3z"/></svg>
                </a>
                <a href="#" aria-label="Twitter">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2s9 5 20 5a9.5 9.5 0 00-9-5.5c4.75 2.25 7-7 7-7"/></svg>
                </a>
                <a href="#" aria-label="LinkedIn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/></svg>
                </a>
            </div>
        </div>
    </footer>

</div>

<!-- ═══ SCRIPTS ═══ -->
<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Banner items generator
    const bannerItems = [
        { icon: '✓', text: 'Job Tracking' },
        { icon: '⏱', text: 'Real-time Scheduling' },
        { icon: '👥', text: 'Team Management' },
        { icon: '📊', text: 'Advanced Analytics' },
        { icon: '🔒', text: 'Enterprise Security' },
        { icon: '⚡', text: 'Lightning Fast' },
    ];

    const bannerTrack = document.getElementById('bannerTrack');
    const createBannerItems = () => {
        bannerItems.forEach(item => {
            const div = document.createElement('div');
            div.className = 'banner-item';
            div.innerHTML = `
                <div class="banner-icon">
                    <span>${item.icon}</span>
                </div>
                <span>${item.text}</span>
                <div class="banner-separator"></div>
            `;
            bannerTrack.appendChild(div);
        });
        // Duplicate for seamless loop
        bannerItems.forEach(item => {
            const div = document.createElement('div');
            div.className = 'banner-item';
            div.innerHTML = `
                <div class="banner-icon">
                    <span>${item.icon}</span>
                </div>
                <span>${item.text}</span>
                <div class="banner-separator"></div>
            `;
            bannerTrack.appendChild(div);
        });
    };
    createBannerItems();

    // Typewriter effect
    const phrases = [
        'Manage support tickets efficiently',
        'Track jobs in real-time',
        'Organize your team',
        'Deliver exceptional service',
        'Streamline your workflow',
    ];

    let currentPhrase = 0;
    let currentChar = 0;
    let isDeleting = false;

    function typeWriter() {
        const typewriterElement = document.getElementById('typewriter');
        const phrase = phrases[currentPhrase];

        if (isDeleting) {
            currentChar--;
        } else {
            currentChar++;
        }

        typewriterElement.textContent = phrase.substring(0, currentChar);

        if (!isDeleting && currentChar === phrase.length) {
            setTimeout(() => {
                isDeleting = true;
                typeWriter();
            }, 2000);
        } else if (isDeleting && currentChar === 0) {
            isDeleting = false;
            currentPhrase = (currentPhrase + 1) % phrases.length;
            typeWriter();
        } else {
            setTimeout(typeWriter, isDeleting ? 50 : 100);
        }
    }

    typeWriter();
</script>

</body>
</html>