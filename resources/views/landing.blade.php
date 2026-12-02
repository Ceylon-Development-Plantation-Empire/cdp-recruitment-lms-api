<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CDP Recruitment API</title>
  <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet" />
  <style>
    :root {
      --ember:   #A2533D;
      --fire:    #C46F52;
      --dusk:    #D98D6F;
      --sand:    #E7B79B;
      --mist:    #F2D4BE;
      --cloud:   #FAE8D6;
      --cream:   #FFF4E6;
      --bg-dark: #0E0604;
      --bg-mid:  #1A0A05;
      --bg-card: #1f0e08;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }

    body {
      font-family: 'Rajdhani', sans-serif;
      background: var(--bg-dark);
      color: var(--cloud);
      overflow-x: hidden;
      min-height: 100vh;
    }

    /* ---- CANVAS ---- */
    #particleCanvas {
      position: fixed; top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: 0; pointer-events: none;
    }

    /* ---- SCANLINES ---- */
    .scanlines {
      position: fixed; top: 0; left: 0;
      width: 100%; height: 100%;
      z-index: 1; pointer-events: none;
      background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0,0,0,0.07) 2px, rgba(0,0,0,0.07) 4px);
    }

    /* ---- GRID FLOOR ---- */
    .grid-floor {
      position: fixed; bottom: 0; left: 50%;
      width: 200%; height: 60vh;
      z-index: 0; pointer-events: none;
      background-image:
        linear-gradient(rgba(162,83,61,0.12) 1px, transparent 1px),
        linear-gradient(90deg, rgba(162,83,61,0.12) 1px, transparent 1px);
      background-size: 60px 60px;
      transform: translateX(-50%) perspective(600px) rotateX(70deg);
      transform-origin: bottom center;
      mask-image: linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 80%);
      -webkit-mask-image: linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 80%);
      animation: gridPulse 4s ease-in-out infinite;
    }
    @keyframes gridPulse { 0%,100%{opacity:0.5;} 50%{opacity:0.9;} }

    /* ---- RADIAL GLOW ---- */
    .bg-glow {
      position: fixed; top: 30%; left: 50%;
      transform: translate(-50%, -50%);
      width: 800px; height: 600px;
      background: radial-gradient(ellipse, rgba(162,83,61,0.12) 0%, transparent 70%);
      z-index: 0; pointer-events: none;
      animation: glowPulse 5s ease-in-out infinite;
    }
    @keyframes glowPulse { 0%,100%{opacity:0.6;} 50%{opacity:1;} }

    /* ---- NAV ---- */
    nav {
      position: fixed; top: 0; left: 0; right: 0;
      z-index: 100;
      display: flex; align-items: center; justify-content: space-between;
      padding: 16px 48px;
      background: rgba(14,6,4,0.75);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid rgba(162,83,61,0.2);
    }
    .nav-logo {
      font-family: 'Orbitron', sans-serif;
      font-size: 1rem; font-weight: 700;
      color: var(--fire); letter-spacing: 2px;
      display: flex; align-items: center; gap: 10px;
    }
    .nav-logo .live-dot {
      width: 7px; height: 7px; border-radius: 50%;
      background: var(--fire);
      box-shadow: 0 0 8px var(--fire);
      animation: blink 1.3s ease-in-out infinite;
    }
    @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.15;} }

    .nav-links { display: flex; gap: 28px; align-items: center; }
    .nav-links a {
      font-family: 'Rajdhani', sans-serif; font-weight: 600;
      font-size: 0.9rem; letter-spacing: 1px; color: var(--sand);
      text-decoration: none; text-transform: uppercase;
      position: relative; transition: color 0.2s;
    }
    .nav-links a::after {
      content: ''; position: absolute; bottom: -3px; left: 0;
      width: 0; height: 1px; background: var(--fire);
      transition: width 0.3s;
    }
    .nav-links a:hover { color: var(--fire); }
    .nav-links a:hover::after { width: 100%; }

    .btn-nav {
      font-family: 'Orbitron', sans-serif !important;
      font-size: 0.72rem !important;
      background: var(--ember) !important;
      color: var(--cream) !important;
      padding: 8px 20px;
      border: 1px solid var(--fire);
      clip-path: polygon(8px 0%, 100% 0%, calc(100% - 8px) 100%, 0% 100%);
      transition: background 0.2s, box-shadow 0.2s !important;
    }
    .btn-nav:hover {
      background: var(--fire) !important;
      box-shadow: 0 0 20px rgba(196,111,82,0.45) !important;
    }
    .btn-nav::after { display: none !important; }

    /* ---- HERO ---- */
    .hero {
      position: relative; z-index: 10;
      min-height: 100vh;
      display: flex; flex-direction: column;
      justify-content: center; align-items: center;
      text-align: center;
      padding: 120px 24px 100px;
    }

    .version-badge {
      display: inline-flex; align-items: center; gap: 8px;
      background: rgba(162,83,61,0.12);
      border: 1px solid rgba(196,111,82,0.35);
      padding: 6px 18px; margin-bottom: 32px;
      font-family: 'Share Tech Mono', monospace;
      font-size: 0.72rem; color: var(--sand); letter-spacing: 2px;
      clip-path: polygon(6px 0%, 100% 0%, calc(100% - 6px) 100%, 0% 100%);
      animation: fadeUp 0.7s ease both;
    }
    .version-badge .green-dot {
      width: 6px; height: 6px; border-radius: 50%;
      background: #4ade80; box-shadow: 0 0 8px #4ade80;
      animation: blink 1s infinite;
    }

    .hero-title {
      font-family: 'Orbitron', sans-serif;
      font-weight: 900;
      font-size: clamp(2.2rem, 6.5vw, 5.5rem);
      line-height: 1.08; margin-bottom: 18px;
      animation: fadeUp 0.8s ease 0.15s both;
    }
    .hero-title .line1 { color: var(--cream); display: block; }
    .hero-title .line2 {
      display: block;
      background: linear-gradient(130deg, var(--ember), var(--fire), var(--dusk));
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: fadeUp 0.8s ease 0.25s both, glitch 7s infinite 3s;
    }
    .hero-title .line3 {
      display: block; color: var(--sand);
      font-size: 0.45em; letter-spacing: 6px;
      font-weight: 400; margin-top: 6px;
    }
    @keyframes glitch {
      0%,95%,100%{ text-shadow:none; transform:none; }
      96%{ text-shadow:-3px 0 var(--fire),3px 0 var(--dusk); transform:skewX(-2deg); }
      97%{ text-shadow:3px 0 var(--ember),-3px 0 var(--sand); transform:skewX(1deg); }
      98%{ text-shadow:none; transform:none; }
    }

    .hero-tagline {
      font-family: 'Share Tech Mono', monospace;
      font-size: clamp(0.8rem, 1.8vw, 1rem);
      color: var(--dusk); margin-bottom: 44px;
      letter-spacing: 1.5px; min-height: 1.5em;
      animation: fadeUp 0.8s ease 0.4s both;
    }
    .cursor-blink {
      display: inline-block; width: 2px; height: 1em;
      background: var(--fire); vertical-align: middle; margin-left: 2px;
      animation: cursorBlink 0.8s step-end infinite;
    }
    @keyframes cursorBlink { 0%,100%{opacity:1;} 50%{opacity:0;} }

    /* ---- CTA ---- */
    .cta-group {
      display: flex; gap: 18px; flex-wrap: wrap;
      justify-content: center; margin-bottom: 64px;
      animation: fadeUp 0.8s ease 0.55s both;
    }
    .btn-primary {
      position: relative;
      display: inline-flex; align-items: center; gap: 8px;
      background: linear-gradient(135deg, var(--ember), var(--fire));
      color: var(--cream);
      font-family: 'Orbitron', sans-serif; font-size: 0.75rem;
      font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
      padding: 15px 34px; border: none; cursor: pointer; text-decoration: none;
      clip-path: polygon(12px 0%, 100% 0%, calc(100% - 12px) 100%, 0% 100%);
      overflow: hidden; transition: transform 0.2s, box-shadow 0.3s;
    }
    .btn-primary::before {
      content: ''; position: absolute; top: 0; left: -100%;
      width: 100%; height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,244,230,0.22), transparent);
      transition: left 0.5s;
    }
    .btn-primary:hover::before { left: 100%; }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 32px rgba(162,83,61,0.5), 0 0 50px rgba(196,111,82,0.18);
    }

    .btn-outline {
      display: inline-flex; align-items: center; gap: 8px;
      background: transparent; color: var(--sand);
      font-family: 'Orbitron', sans-serif; font-size: 0.75rem;
      font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
      padding: 14px 34px; border: 1px solid rgba(196,111,82,0.4);
      cursor: pointer; text-decoration: none;
      clip-path: polygon(12px 0%, 100% 0%, calc(100% - 12px) 100%, 0% 100%);
      transition: all 0.3s;
    }
    .btn-outline:hover {
      background: rgba(162,83,61,0.12);
      border-color: var(--fire); color: var(--fire);
      box-shadow: 0 0 24px rgba(196,111,82,0.18);
    }

    /* ---- TERMINAL ---- */
    .terminal-wrap {
      width: 100%; max-width: 740px; margin: 0 auto;
      animation: fadeUp 0.9s ease 0.7s both;
    }
    .terminal {
      background: rgba(8,3,1,0.92);
      border: 1px solid rgba(162,83,61,0.45);
      border-radius: 3px; overflow: hidden;
      box-shadow: 0 0 60px rgba(162,83,61,0.12), inset 0 1px 0 rgba(255,244,230,0.04);
      position: relative;
    }
    .terminal::after {
      content: ''; position: absolute; inset: 0; pointer-events: none;
      background: repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(162,83,61,0.025) 2px,rgba(162,83,61,0.025) 4px);
      animation: flicker 10s infinite;
    }
    @keyframes flicker { 0%,96%,100%{opacity:1;} 97%{opacity:0.82;} 98.5%{opacity:1;} 99%{opacity:0.9;} }

    .t-bar {
      display: flex; align-items: center; gap: 7px;
      padding: 11px 16px;
      background: rgba(20,8,4,0.95);
      border-bottom: 1px solid rgba(162,83,61,0.25);
    }
    .td { width: 11px; height: 11px; border-radius: 50%; }
    .td.r{ background: #A2533D; } .td.a{ background: #C46F52; } .td.g{ background: #D98D6F; }
    .t-bar-title {
      margin: 0 auto;
      font-family: 'Share Tech Mono', monospace; font-size: 0.7rem;
      color: rgba(231,183,155,0.4); letter-spacing: 1px;
    }
    .t-body {
      padding: 18px 22px 22px;
      font-family: 'Share Tech Mono', monospace; font-size: 0.8rem;
      line-height: 1.85; text-align: left; min-height: 180px;
    }
    .tl{ display: block; opacity: 0; animation: lineIn 0.08s ease forwards; }
    .tp { color: var(--fire); }
    .tc { color: var(--cream); }
    .tk { color: var(--sand); }
    .ts { color: var(--dusk); }
    .tn { color: #a3e635; }
    .tg { color: #4ade80; }
    .tm { color: rgba(231,183,155,0.3); }
    .tb-cur {
      display: inline-block; width: 8px; height: 13px;
      background: var(--fire); vertical-align: middle;
      animation: cursorBlink 0.7s step-end infinite;
    }
    @keyframes lineIn { to{ opacity:1; } }

    /* ---- STATS ---- */
    .stats-row {
      display: flex; gap: 20px; flex-wrap: wrap;
      justify-content: center; margin-top: 52px;
      animation: fadeUp 0.9s ease 0.9s both;
    }
    .stat-card {
      background: rgba(20,8,4,0.7);
      border: 1px solid rgba(162,83,61,0.3);
      padding: 18px 28px; min-width: 150px; text-align: center;
      clip-path: polygon(10px 0%, 100% 0%, calc(100% - 10px) 100%, 0% 100%);
      transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
    }
    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 36px rgba(162,83,61,0.22);
      border-color: var(--fire);
    }
    .stat-icon { font-size: 1.5rem; display: block; margin-bottom: 6px; }
    .stat-num {
      font-family: 'Orbitron', sans-serif; font-size: 1.7rem;
      font-weight: 900; color: var(--fire); display: block; line-height: 1;
    }
    .stat-label {
      font-size: 0.68rem; letter-spacing: 2px; color: var(--sand);
      text-transform: uppercase; margin-top: 5px; display: block;
    }
    .xp-bar {
      margin-top: 10px; height: 3px;
      background: rgba(162,83,61,0.15); border-radius: 2px; overflow: hidden;
    }
    .xp-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--ember), var(--fire));
      width: 0%; border-radius: 2px;
      transition: width 1.8s cubic-bezier(0.16,1,0.3,1);
    }

    /* ---- SCROLL HINT ---- */
    .scroll-hint {
      position: absolute; bottom: 28px; left: 50%; transform: translateX(-50%);
      display: flex; flex-direction: column; align-items: center; gap: 5px;
      animation: fadeUp 1s ease 1.4s both; z-index: 10;
    }
    .scroll-hint span {
      font-family: 'Share Tech Mono', monospace; font-size: 0.6rem;
      letter-spacing: 3px; color: rgba(196,111,82,0.35);
    }
    .scroll-arrow {
      width: 18px; height: 18px;
      border-right: 2px solid var(--fire);
      border-bottom: 2px solid var(--fire);
      transform: rotate(45deg); opacity: 0.5;
      animation: bounce 1.4s ease-in-out infinite;
    }
    @keyframes bounce { 0%,100%{transform:rotate(45deg) translateY(-3px);} 50%{transform:rotate(45deg) translateY(4px);} }

    /* ---- TECH MARQUEE ---- */
    .tech-bar {
      position: relative; z-index: 10;
      border-top: 1px solid rgba(162,83,61,0.18);
      border-bottom: 1px solid rgba(162,83,61,0.18);
      padding: 18px 0; overflow: hidden;
    }
    .tech-track {
      display: flex; gap: 44px; white-space: nowrap;
      animation: marquee 22s linear infinite;
    }
    .tech-item {
      display: flex; align-items: center; gap: 8px;
      font-family: 'Rajdhani', sans-serif; font-weight: 600;
      font-size: 0.9rem; color: rgba(231,183,155,0.45);
      letter-spacing: 2px; text-transform: uppercase; flex-shrink: 0;
    }
    .tech-item .ti { color: var(--fire); font-size: 1rem; }
    @keyframes marquee { from{transform:translateX(0);} to{transform:translateX(-50%);} }

    /* ---- DIVIDER ---- */
    .divider {
      width: 100%; height: 1px;
      background: linear-gradient(90deg, transparent, rgba(162,83,61,0.35), transparent);
      position: relative; z-index: 10;
    }

    /* ---- FEATURES ---- */
    .section {
      position: relative; z-index: 10;
      padding: 72px 48px;
      max-width: 1200px; margin: 0 auto;
    }
    .eyebrow {
      text-align: center;
      font-family: 'Share Tech Mono', monospace; font-size: 0.72rem;
      color: var(--fire); letter-spacing: 4px; text-transform: uppercase;
      margin-bottom: 10px;
    }
    .sec-title {
      text-align: center;
      font-family: 'Orbitron', sans-serif;
      font-size: clamp(1.5rem, 3.2vw, 2.6rem); font-weight: 700;
      color: var(--cream); margin-bottom: 48px;
    }
    .sec-title span { color: var(--fire); }

    .feat-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
      gap: 18px;
    }
    .feat-card {
      background: rgba(20,8,4,0.6);
      border: 1px solid rgba(162,83,61,0.22);
      padding: 26px; border-radius: 2px;
      position: relative; overflow: hidden;
      transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s;
      cursor: default;
    }
    .feat-card::before {
      content: ''; position: absolute; top: 0; left: 0;
      width: 3px; height: 0%;
      background: linear-gradient(to bottom, var(--ember), var(--dusk));
      transition: height 0.4s ease;
    }
    .feat-card:hover { transform: translateY(-4px); border-color: rgba(196,111,82,0.45); box-shadow: 0 14px 44px rgba(162,83,61,0.14); }
    .feat-card:hover::before { height: 100%; }
    .feat-icon { font-size: 1.9rem; margin-bottom: 14px; display: inline-block; transition: transform 0.3s; filter: drop-shadow(0 0 6px rgba(196,111,82,0.35)); }
    .feat-card:hover .feat-icon { transform: scale(1.1) rotate(-5deg); }
    .feat-title { font-family: 'Orbitron', sans-serif; font-size: 0.95rem; font-weight: 700; color: var(--sand); margin-bottom: 8px; letter-spacing: 1px; }
    .feat-desc { font-size: 0.88rem; color: rgba(231,183,155,0.6); line-height: 1.6; }
    .feat-tag {
      display: inline-block; margin-top: 12px;
      font-family: 'Share Tech Mono', monospace; font-size: 0.62rem;
      color: var(--fire); border: 1px solid rgba(196,111,82,0.28);
      padding: 2px 10px; letter-spacing: 1.5px;
    }

    /* ---- ENDPOINTS ---- */
    .ep-tabs { display: flex; gap: 4px; margin-bottom: 20px; flex-wrap: wrap; }
    .ep-tab {
      font-family: 'Share Tech Mono', monospace; font-size: 0.7rem;
      padding: 8px 16px;
      background: rgba(20,8,4,0.6);
      border: 1px solid rgba(162,83,61,0.22);
      color: var(--sand); cursor: pointer; letter-spacing: 1px;
      transition: all 0.2s;
    }
    .ep-tab:hover, .ep-tab.active { background: rgba(162,83,61,0.18); border-color: var(--fire); color: var(--fire); }

    .ep-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(255px, 1fr)); gap: 9px; }
    .ep-item {
      display: flex; align-items: center; gap: 10px;
      background: rgba(8,3,1,0.75);
      border: 1px solid rgba(162,83,61,0.18);
      padding: 11px 14px;
      transition: border-color 0.2s, background 0.2s;
    }
    .ep-item:hover { border-color: rgba(196,111,82,0.38); background: rgba(20,8,4,0.95); }
    .ep-method {
      font-family: 'Share Tech Mono', monospace; font-size: 0.62rem;
      font-weight: bold; padding: 2px 7px; letter-spacing: 1px; flex-shrink: 0;
    }
    .m-get  { background: rgba(74,222,128,0.09); color: #4ade80; border: 1px solid rgba(74,222,128,0.28); }
    .m-post { background: rgba(196,111,82,0.09); color: var(--fire); border: 1px solid rgba(196,111,82,0.28); }
    .m-put  { background: rgba(251,146,60,0.09); color: #fb923c; border: 1px solid rgba(251,146,60,0.28); }
    .m-del  { background: rgba(248,113,113,0.09); color: #f87171; border: 1px solid rgba(248,113,113,0.28); }
    .ep-path { font-family: 'Share Tech Mono', monospace; font-size: 0.7rem; color: var(--mist); }

    /* ---- FOOTER ---- */
    footer {
      position: relative; z-index: 10; text-align: center;
      padding: 36px 24px;
      border-top: 1px solid rgba(162,83,61,0.18);
      font-family: 'Share Tech Mono', monospace; font-size: 0.7rem;
      color: rgba(231,183,155,0.28); letter-spacing: 2px;
    }
    footer strong { color: var(--fire); }

    /* ---- KEYFRAMES ---- */
    @keyframes fadeUp {
      from{ opacity:0; transform:translateY(22px); }
      to{ opacity:1; transform:translateY(0); }
    }

    /* ---- RESPONSIVE ---- */
    @media (max-width: 768px) {
      nav { padding: 13px 18px; }
      .nav-links { gap: 14px; }
      .section { padding: 56px 20px; }
    }
    @media (max-width: 540px) {
      .hide-sm { display: none; }
    }
  </style>
</head>
<body>

<canvas id="particleCanvas"></canvas>
<div class="scanlines"></div>
<div class="grid-floor"></div>
<div class="bg-glow"></div>

<!-- NAV -->
<nav>
  <div class="nav-logo">
    <div class="live-dot"></div>
    CDP<span style="color:var(--sand);margin:0 2px">·</span>RECRUITMENT
  </div>
  <div class="nav-links">
    <a href="#features" class="hide-sm">Features</a>
    <a href="#endpoints" class="hide-sm">Endpoints</a>
    <a href="{{ url('/health') }}" class="hide-sm">Health</a>
    <a href="{{ url('/api/v1/health-check') }}" class="btn-nav">API Status</a>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">

  <div class="version-badge">
    <div class="green-dot"></div>
    v1.0 &nbsp;·&nbsp; LARAVEL 12 &nbsp;·&nbsp; REST API &nbsp;·&nbsp; JWT AUTH
  </div>

  <h1 class="hero-title">
    <span class="line1">CDP RECRUITMENT</span>
    <span class="line2">API PLATFORM</span>
    <span class="line3">Lead Management &nbsp;·&nbsp; Pipeline &nbsp;·&nbsp; Workforce</span>
  </h1>

  <p class="hero-tagline" id="tagline"><span class="cursor-blink"></span></p>

  <div class="cta-group">
    <a href="{{ url('/api/v1/health-check') }}" class="btn-primary">⚡ Check API Status</a>
    <a href="#endpoints" class="btn-outline">◈ Explore Endpoints</a>
  </div>

  <!-- TERMINAL -->
  <div class="terminal-wrap">
    <div class="terminal">
      <div class="t-bar">
        <div class="td r"></div>
        <div class="td a"></div>
        <div class="td g"></div>
        <span class="t-bar-title">cdp-recruitment-api ~ /api/v1</span>
      </div>
      <div class="t-body" id="termBody">
        <span class="tb-cur"></span>
      </div>
    </div>
  </div>

  <!-- STATS -->
  <div class="stats-row">
    <div class="stat-card">
      <span class="stat-icon">⚔️</span>
      <span class="stat-num" data-to="30">0</span>
      <span class="stat-label">API Endpoints</span>
      <div class="xp-bar"><div class="xp-fill" data-w="85"></div></div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🛡️</span>
      <span class="stat-num" data-to="99" data-sfx=".9%">0</span>
      <span class="stat-label">Uptime</span>
      <div class="xp-bar"><div class="xp-fill" data-w="99"></div></div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">⚡</span>
      <span class="stat-num" data-to="5" data-pfx="&lt;" data-sfx="ms">0</span>
      <span class="stat-label">Response Time</span>
      <div class="xp-bar"><div class="xp-fill" data-w="95"></div></div>
    </div>
    <div class="stat-card">
      <span class="stat-icon">🎯</span>
      <span class="stat-num" data-to="12">0</span>
      <span class="stat-label">Modules</span>
      <div class="xp-bar"><div class="xp-fill" data-w="72"></div></div>
    </div>
  </div>

  <div class="scroll-hint">
    <span>SCROLL</span>
    <div class="scroll-arrow"></div>
  </div>
</section>

<!-- TECH MARQUEE -->
<div class="tech-bar">
  <div class="tech-track" id="techTrack"></div>
</div>

<div class="divider"></div>

<!-- FEATURES -->
<section class="section" id="features">
  <p class="eyebrow">// SYSTEM MODULES</p>
  <h2 class="sec-title">What Powers <span>CDP Recruitment</span></h2>
  <div class="feat-grid">
    <div class="feat-card">
      <span class="feat-icon">🎯</span>
      <div class="feat-title">Lead Pipeline</div>
      <div class="feat-desc">Track recruitment candidates through fully configurable stages and statuses with complete history, metrics, and exports.</div>
      <span class="feat-tag">LEADS · STAGES · STATUSES</span>
    </div>
    <div class="feat-card">
      <span class="feat-icon">🔐</span>
      <div class="feat-title">JWT Auth & RBAC</div>
      <div class="feat-desc">Secure JWT authentication with Google Socialite. Granular role & permission management via Spatie.</div>
      <span class="feat-tag">JWT · ROLES · PERMISSIONS</span>
    </div>
    <div class="feat-card">
      <span class="feat-icon">🏢</span>
      <div class="feat-title">Org Hierarchy</div>
      <div class="feat-desc">Country → Province → Zonal → Region → Branch — 5-level structure with departments, designations and groups.</div>
      <span class="feat-tag">5-LEVEL STRUCTURE</span>
    </div>
    <div class="feat-card">
      <span class="feat-icon">📱</span>
      <div class="feat-title">SMS Campaigns</div>
      <div class="feat-desc">Send targeted SMS to individual leads or broadcast to all. Template management and full delivery logs.</div>
      <span class="feat-tag">SMS · TEMPLATES · LOGS</span>
    </div>
    <div class="feat-card">
      <span class="feat-icon">📊</span>
      <div class="feat-title">Dashboard & Reports</div>
      <div class="feat-desc">Real-time recruitment metrics, employee hierarchy views (list + tree) and pipeline performance analytics.</div>
      <span class="feat-tag">METRICS · ANALYTICS</span>
    </div>
    <div class="feat-card">
      <span class="feat-icon">📥</span>
      <div class="feat-title">Bulk Import / Export</div>
      <div class="feat-desc">CSV import with table templates, database export, and per-employee lead exports for seamless data operations.</div>
      <span class="feat-tag">CSV · DB EXPORT</span>
    </div>
    <div class="feat-card">
      <span class="feat-icon">📢</span>
      <div class="feat-title">Campaigns & Events</div>
      <div class="feat-desc">Create announcements and campaigns with event-driven architecture. Calendar-ready event management.</div>
      <span class="feat-tag">EVENTS · ANNOUNCEMENTS</span>
    </div>
    <div class="feat-card">
      <span class="feat-icon">🔔</span>
      <div class="feat-title">Notifications & Logs</div>
      <div class="feat-desc">In-app notifications, real-time activity logs, and full audit trail for every user action in the system.</div>
      <span class="feat-tag">AUDIT · ACTIVITY LOG</span>
    </div>
  </div>
</section>

<div class="divider"></div>

<!-- ENDPOINTS -->
<section class="section" id="endpoints">
  <p class="eyebrow">// API ROUTES · /api/v1</p>
  <h2 class="sec-title">Explore <span>Endpoints</span></h2>
  <div class="ep-tabs" id="epTabs"></div>
  <div class="ep-grid" id="epGrid"></div>
</section>

<div class="divider"></div>

<!-- FOOTER -->
<footer>
  <strong>CDP RECRUITMENT API</strong> &nbsp;·&nbsp; Laravel 12 &nbsp;·&nbsp; PHP 8.2+ &nbsp;·&nbsp; JWT Auth &nbsp;·&nbsp; Proprietary<br/>
  <span style="margin-top:8px;display:block;">© {{ date('Y') }} CDP Recruitment — All rights reserved</span>
</footer>

<script>
/* PARTICLES */
(function(){
  const cv = document.getElementById('particleCanvas');
  const cx = cv.getContext('2d');
  let W, H, pts=[];
  const C=['#A2533D','#C46F52','#D98D6F','#E7B79B'];
  const S=['+','×','◆','·','▸'];
  function resize(){ W=cv.width=window.innerWidth; H=cv.height=window.innerHeight; }
  window.addEventListener('resize', resize); resize();
  function r(a,b){ return a+Math.random()*(b-a); }
  for(let i=0;i<65;i++){
    pts.push({ x:r(0,1)*W, y:r(0,1)*H,
      vx:r(-0.25,0.25), vy:r(-0.55,-0.08),
      sz:r(8,15), al:r(0.05,0.28),
      col:C[Math.floor(r(0,C.length))],
      sh:S[Math.floor(r(0,S.length))],
      fd:Math.random()>.5?1:-1, fs:r(0.003,0.007)
    });
  }
  function draw(){
    cx.clearRect(0,0,W,H);
    pts.forEach(p=>{
      p.x+=p.vx; p.y+=p.vy;
      p.al+=p.fs*p.fd;
      if(p.al>=0.28||p.al<=0.03) p.fd*=-1;
      if(p.y<-20){ p.y=H+10; p.x=r(0,W); }
      if(p.x<-20) p.x=W+10;
      if(p.x>W+20) p.x=-10;
      cx.save(); cx.globalAlpha=p.al;
      cx.fillStyle=p.col;
      cx.font=`${p.sz}px 'Share Tech Mono'`;
      cx.fillText(p.sh,p.x,p.y);
      cx.restore();
    });
    requestAnimationFrame(draw);
  }
  draw();
})();

/* TYPING */
(function(){
  const lines=[
    'Onboarding Lead Management · REST API',
    'JWT Auth · Role-Based Access Control',
    'Pipeline Tracking · SMS Campaigns',
    'Dashboard Analytics · Real-Time Logs'
  ];
  let li=0,ci=0,del=false;
  const el=document.getElementById('tagline');
  function type(){
    const cur=lines[li];
    if(!del){ ci++;
      el.innerHTML=cur.substring(0,ci)+'<span class="cursor-blink"></span>';
      if(ci===cur.length){ del=true; setTimeout(type,2000); return; }
      setTimeout(type,55);
    } else { ci--;
      el.innerHTML=cur.substring(0,ci)+'<span class="cursor-blink"></span>';
      if(ci===0){ del=false; li=(li+1)%lines.length; setTimeout(type,350); return; }
      setTimeout(type,28);
    }
  }
  setTimeout(type,1200);
})();

/* TERMINAL */
(function(){
  const tb=document.getElementById('termBody');
  const lines=[
    {h:'<span class="tm"># CDP Recruitment API — Lead Management System</span>', d:400},
    {h:'<span class="tp">$</span> <span class="tc">curl -X POST https://api.cdprecruitment.com/api/v1/login</span>', d:900},
    {h:'  <span class="tk">-H</span> <span class="ts">"Content-Type: application/json"</span>', d:1300},
    {h:'  <span class="tk">-d</span> <span class="ts">\'{"email":"recruiter@cdp.com","password":"••••••••"}\'</span>', d:1700},
    {h:'', d:2100},
    {h:'<span class="tg">✓ 200 OK — Token Issued</span>', d:2500},
    {h:'<span class="tk">{</span>', d:2700},
    {h:'  <span class="tk">"token"</span>: <span class="ts">"eyJhbGciOiJIUzI1NiJ9.eyJzdWIi..."</span>,', d:2900},
    {h:'  <span class="tk">"user"</span>: { <span class="tk">"role"</span>: <span class="ts">"branch_manager"</span>, <span class="tk">"branch"</span>: <span class="ts">"Dhaka HQ"</span> }', d:3100},
    {h:'<span class="tk">}</span>', d:3350},
    {h:'', d:3600},
    {h:'<span class="tm"># Get recruitment pipeline metrics</span>', d:3900},
    {h:'<span class="tp">$</span> <span class="tc">curl /api/v1/leads/metrics</span> <span class="tk">-H</span> <span class="ts">"Authorization: Bearer $TOKEN"</span>', d:4400},
    {h:'', d:4800},
    {h:'<span class="tg">✓ 200 OK</span>', d:5100},
    {h:'{ <span class="tk">"total_leads"</span>: <span class="tn">1248</span>, <span class="tk">"converted"</span>: <span class="tn">387</span>, <span class="tk">"active_stage"</span>: <span class="ts">"Interview"</span> }', d:5500},
    {h:'<span class="tp">$</span> <span class="tb-cur"></span>', d:6000},
  ];
  lines.forEach(({h,d})=>{
    setTimeout(()=>{
      const s=document.createElement('span');
      s.className='tl'; s.innerHTML=h+'<br/>'; s.style.animationDelay='0s';
      const oc=tb.querySelector('.tb-cur');
      if(oc&&!h.includes('tb-cur')) oc.remove();
      tb.appendChild(s); tb.scrollTop=tb.scrollHeight;
    },d);
  });
})();

/* STATS */
(function(){
  let done=false;
  function run(){
    if(done) return; done=true;
    document.querySelectorAll('[data-to]').forEach(el=>{
      const t=+el.dataset.to;
      const pre=el.dataset.pfx||'';
      const sfx=el.dataset.sfx||'';
      let n=0; const id=setInterval(()=>{
        n=Math.min(n+1,t);
        el.innerHTML=pre+n+sfx;
        if(n>=t) clearInterval(id);
      }, 1600/t);
    });
    document.querySelectorAll('.xp-fill').forEach(b=>{
      setTimeout(()=>{ b.style.width=b.dataset.w+'%'; },200);
    });
  }
  const obs=new IntersectionObserver(entries=>{
    if(entries.some(e=>e.isIntersecting)) run();
  },{threshold:0.3});
  document.querySelectorAll('.stat-card').forEach(c=>obs.observe(c));
})();

/* TECH MARQUEE */
(function(){
  const items=[
    ['⚡','Laravel 12'],['🔐','JWT Auth'],['🛡️','Spatie RBAC'],['🐘','PHP 8.2'],
    ['🗄️','MySQL'],['📱','SMS API'],['🌐','Google OAuth'],['🧪','Pest Testing'],
    ['🔗','REST API'],['📦','Composer'],['⚙️','Sanctum'],['🎯','Pipeline Engine'],
  ];
  const track=document.getElementById('techTrack');
  [...items,...items].forEach(([icon,label])=>{
    const d=document.createElement('div');
    d.className='tech-item';
    d.innerHTML=`<span class="ti">${icon}</span>${label}`;
    track.appendChild(d);
  });
})();

/* ENDPOINTS */
(function(){
  const groups={
    'Auth':[
      {m:'POST',p:'/login'},{m:'POST',p:'/logout'},{m:'GET',p:'/me'},
    ],
    'Leads':[
      {m:'GET',p:'/leads'},{m:'POST',p:'/leads'},{m:'PUT',p:'/leads/{id}'},
      {m:'DEL',p:'/leads/{id}'},{m:'GET',p:'/leads/metrics'},
      {m:'POST',p:'/leads/{id}/change-status'},{m:'GET',p:'/leads/export-by-employee'},
    ],
    'Pipeline':[
      {m:'GET',p:'/lead-stages'},{m:'POST',p:'/lead-stages'},
      {m:'GET',p:'/statuses'},{m:'PUT',p:'/statuses/reorder'},
    ],
    'Org':[
      {m:'GET',p:'/countries'},{m:'GET',p:'/provinces'},
      {m:'GET',p:'/zonals'},{m:'GET',p:'/regions'},
      {m:'GET',p:'/branches'},{m:'GET',p:'/departments'},{m:'GET',p:'/designations'},
    ],
    'Messaging':[
      {m:'POST',p:'/sms/send'},{m:'POST',p:'/sms/send-to-all'},
      {m:'GET',p:'/sms/logs'},{m:'GET',p:'/sms-templates'},
      {m:'POST',p:'/campaigns'},{m:'POST',p:'/announcements'},
    ],
    'System':[
      {m:'GET',p:'/dashboard'},{m:'GET',p:'/reports/employee-hierarchy'},
      {m:'GET',p:'/notifications'},{m:'GET',p:'/logs'},
      {m:'GET',p:'/settings'},{m:'GET',p:'/database/export'},
    ],
  };
  const mc={GET:'m-get',POST:'m-post',PUT:'m-put',DEL:'m-del'};
  const tabs=document.getElementById('epTabs');
  const grid=document.getElementById('epGrid');
  let active='Auth';

  function render(key){
    active=key;
    tabs.querySelectorAll('.ep-tab').forEach(t=>t.classList.toggle('active',t.dataset.k===key));
    grid.innerHTML='';
    groups[key].forEach(ep=>{
      const d=document.createElement('div');
      d.className='ep-item';
      d.innerHTML=`<span class="ep-method ${mc[ep.m]||'m-get'}">${ep.m}</span><span class="ep-path">/api/v1${ep.p}</span>`;
      grid.appendChild(d);
    });
  }
  Object.keys(groups).forEach(k=>{
    const btn=document.createElement('div');
    btn.className='ep-tab'+(k===active?' active':'');
    btn.dataset.k=k; btn.textContent=k;
    btn.onclick=()=>render(k);
    tabs.appendChild(btn);
  });
  render(active);
})();
</script>
</body>
</html>
