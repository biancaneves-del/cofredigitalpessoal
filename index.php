<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cofre Digital Pessoal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700;900&family=Share+Tech+Mono&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    /* ============================================================
       RESET & VARIABLES
    ============================================================ */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --teal:         #2A8B7A;
      --teal-light:   #35A090;
      --teal-dark:    #1D6B5C;
      --teal-bg:      #2D8B7A;
      --navy:         #1A1E5E;
      --navy-light:   #222870;
      --navy-card:    #1C2068;
      --navy-deep:    #141850;
      --cyan:         #00D4FF;
      --cyan-dim:     #4FC3F7;
      --white:        #FFFFFF;
      --input-bg:     rgba(170,175,205,0.30);
      --input-border: rgba(170,175,205,0.45);
      --text-muted:   rgba(255,255,255,0.65);
      --shadow-deep:  0 12px 40px rgba(0,0,0,0.45);
      --shadow-card:  0 6px 24px rgba(0,0,0,0.35);
      --r-card:       18px;
      --r-btn:        50px;
      --r-input:      50px;
      --f-title:      'Orbitron', sans-serif;
      --f-mono:       'Share Tech Mono', monospace;
      --f-body:       'Rajdhani', sans-serif;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: var(--f-body);
      background: var(--teal-bg);
      color: var(--white);
      min-height: 100vh;
      overflow-x: hidden;
    }

    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: var(--teal-dark); }
    ::-webkit-scrollbar-thumb { background: var(--navy); border-radius: 3px; }

    /* ============================================================
       PAGE SYSTEM
    ============================================================ */
    .page { display: none; min-height: 100vh; flex-direction: column; position: relative; z-index: 1; }
    .page.active { display: flex; }

    /* ============================================================
       NAVBAR
    ============================================================ */
    .navbar {
      background: var(--navy);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 2.5rem;
      height: 72px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 20px rgba(0,0,0,0.5);
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.8rem;
      cursor: pointer;
      text-decoration: none;
    }

    .brand-text {
      font-family: var(--f-title);
      font-size: clamp(0.9rem, 2vw, 1.15rem);
      font-weight: 700;
      color: var(--white);
      letter-spacing: 0.02em;
      white-space: nowrap;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 2.5rem;
    }

    .nav-links a {
      font-family: var(--f-mono);
      font-size: 0.88rem;
      color: var(--white);
      text-decoration: none;
      letter-spacing: 0.12em;
      cursor: pointer;
      transition: color 0.2s;
      text-transform: uppercase;
    }

    .nav-links a:hover { color: var(--cyan); }

    .hamburger {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      padding: 5px;
    }

    .hamburger span {
      display: block;
      width: 26px;
      height: 3px;
      background: var(--white);
      border-radius: 2px;
      transition: all 0.3s;
    }

    .nav-sep {
      height: 3px;
      background: linear-gradient(90deg, var(--teal-dark), var(--teal-light), var(--teal-dark));
    }

    .mobile-nav {
      display: none;
      background: var(--navy-light);
      flex-direction: column;
      padding: 0.5rem 0;
    }

    .mobile-nav.open { display: flex; }

    .mobile-nav a {
      font-family: var(--f-mono);
      font-size: 0.9rem;
      color: var(--white);
      text-decoration: none;
      letter-spacing: 0.12em;
      padding: 0.9rem 2rem;
      border-bottom: 1px solid rgba(255,255,255,0.08);
      cursor: pointer;
      transition: background 0.2s;
    }

    .mobile-nav a:hover { background: rgba(255,255,255,0.06); }

    /* ============================================================
       HERO
    ============================================================ */
    .hero {
      flex: 1;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
      padding: 3.5rem 3.5rem 4rem;
      background: var(--teal-bg);
    }

    .hero-left { max-width: 560px; }

    .hero-title {
      font-family: var(--f-title);
      font-size: clamp(1.4rem, 3vw, 2.2rem);
      font-weight: 900;
      line-height: 1.25;
      color: var(--white);
      margin-bottom: 1.4rem;
    }

    .hero-desc {
      font-family: var(--f-mono);
      font-size: clamp(0.78rem, 1.3vw, 0.9rem);
      line-height: 1.75;
      color: var(--white);
      margin-bottom: 2.5rem;
    }

    /* ============================================================
       ACCORDION
    ============================================================ */
    .accordion { display: flex; flex-direction: column; gap: 0.7rem; }

    .acc-item { border-radius: 8px; overflow: hidden; }

    .acc-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--navy);
      padding: 0.9rem 1.3rem;
      cursor: pointer;
      border-radius: 8px;
      transition: background 0.25s;
      user-select: none;
    }

    .acc-header:hover { background: var(--navy-light); }
    .acc-header.open { border-radius: 8px 8px 0 0; background: var(--navy-light); }

    .acc-label {
      font-family: var(--f-title);
      font-size: clamp(0.65rem, 1.3vw, 0.8rem);
      font-weight: 700;
      color: var(--white);
      letter-spacing: 0.02em;
    }

    .acc-arrow {
      color: var(--cyan);
      font-size: 0.85rem;
      transition: transform 0.3s;
      flex-shrink: 0;
      margin-left: 0.5rem;
    }

    .acc-header.open .acc-arrow { transform: rotate(180deg); }

    .acc-body {
      background: var(--navy);
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.45s ease, padding 0.3s;
      padding: 0 1.3rem;
    }

    .acc-body.open { max-height: 600px; padding: 1.3rem; }

    .acc-body p {
      font-family: var(--f-mono);
      font-size: 0.83rem;
      line-height: 1.75;
      color: var(--white);
      margin-bottom: 1rem;
    }

    .feat-list { list-style: none; display: flex; flex-direction: column; gap: 0.45rem; }

    .feat-list li {
      font-family: var(--f-mono);
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--white);
      display: flex;
      align-items: center;
      gap: 0.55rem;
    }

    .feat-list li::before {
      content: '';
      width: 7px;
      height: 7px;
      background: var(--cyan);
      border-radius: 50%;
      flex-shrink: 0;
    }

    /* ============================================================
       HERO IMAGE (SVG)
    ============================================================ */
    .hero-right {
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .hero-frame {
      border: 3px solid var(--navy-deep);
      border-radius: 18px;
      overflow: hidden;
      width: 100%;
      max-width: 460px;
      box-shadow: 0 0 50px rgba(0,212,255,0.2), var(--shadow-deep);
      animation: float 4s ease-in-out infinite;
    }

    .hero-frame svg { display: block; width: 100%; height: auto; }

    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-10px); }
    }

    /* ============================================================
       MODAL OVERLAY
    ============================================================ */
    .overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(15, 50, 45, 0.72);
      backdrop-filter: blur(5px);
      -webkit-backdrop-filter: blur(5px);
      z-index: 200;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      animation: fadeIn 0.2s ease;
    }

    .overlay.active { display: flex; }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    .modal {
      background: var(--navy);
      border-radius: var(--r-card);
      padding: 2.5rem 2rem;
      width: 100%;
      max-width: 460px;
      box-shadow: var(--shadow-deep), 0 0 80px rgba(0,0,0,0.6);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1.2rem;
      position: relative;
      animation: slideUp 0.3s ease;
    }

    .modal-wide { max-width: 660px; padding: 2.5rem 3rem; }

    @keyframes slideUp {
      from { transform: translateY(28px); opacity: 0; }
      to   { transform: translateY(0);    opacity: 1; }
    }

    .modal-close {
      position: absolute;
      top: 1rem;
      right: 1.1rem;
      background: none;
      border: none;
      color: var(--text-muted);
      font-size: 1.5rem;
      cursor: pointer;
      line-height: 1;
      transition: color 0.2s, transform 0.2s;
    }

    .modal-close:hover { color: var(--white); transform: scale(1.1); }

    .modal-title {
      font-family: var(--f-title);
      font-size: 1.45rem;
      font-weight: 900;
      color: var(--white);
      letter-spacing: 0.06em;
      text-align: center;
      padding-bottom: 0.5rem;
      border-bottom: 2px solid var(--white);
      width: 100%;
    }

    /* ============================================================
       FORM
    ============================================================ */
    .fg { width: 100%; display: flex; flex-direction: column; gap: 0.35rem; }

    .frow { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; width: 100%; }

    .flabel {
      font-family: var(--f-mono);
      font-size: 0.72rem;
      color: var(--white);
      letter-spacing: 0.14em;
      text-transform: uppercase;
    }

    .fsub {
      font-family: var(--f-mono);
      font-size: 0.6rem;
      color: var(--text-muted);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-top: -0.15rem;
    }

    .finput {
      background: var(--input-bg);
      border: 1.5px solid var(--input-border);
      border-radius: var(--r-input);
      padding: 0.72rem 1.2rem;
      color: var(--white);
      font-family: var(--f-mono);
      font-size: 0.88rem;
      outline: none;
      width: 100%;
      transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
    }

    .finput::placeholder { color: rgba(255,255,255,0.28); }

    .finput:focus {
      border-color: var(--cyan);
      background: rgba(170,175,205,0.42);
      box-shadow: 0 0 0 3px rgba(0,212,255,0.12);
    }

    .finput.error { border-color: #ff6b6b; }

    .ftextarea { border-radius: 14px; min-height: 100px; resize: vertical; }

    .errmsg {
      font-family: var(--f-mono);
      font-size: 0.68rem;
      color: #ff8080;
      margin-top: 0.15rem;
    }

    /* ============================================================
       BUTTONS
    ============================================================ */
    .btn {
      font-family: var(--f-mono);
      font-size: 0.82rem;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      border: none;
      border-radius: var(--r-btn);
      padding: 0.78rem 2.8rem;
      cursor: pointer;
      transition: all 0.25s;
      font-weight: 600;
    }

    .btn-teal {
      background: var(--teal);
      color: var(--white);
      box-shadow: 0 4px 18px rgba(42,139,122,0.45);
    }

    .btn-teal:hover {
      background: var(--teal-light);
      transform: translateY(-2px);
      box-shadow: 0 7px 22px rgba(42,139,122,0.65);
    }

    .btn-navy {
      background: var(--navy-deep);
      color: var(--white);
      box-shadow: 0 4px 15px rgba(20,24,80,0.5);
    }

    .btn-navy:hover {
      background: var(--navy);
      transform: translateY(-2px);
    }

    /* ============================================================
       DASHBOARD
    ============================================================ */
    .dash-body {
      flex: 1;
      background: var(--teal-bg);
      padding: 2.5rem;
    }

    .docs-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(175px, 215px));
      gap: 1.5rem;
    }

    .doc-card {
      background: var(--navy-card);
      border-radius: 14px;
      padding: 1.5rem 1.25rem;
      min-height: 185px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      box-shadow: var(--shadow-card);
      transition: transform 0.22s, box-shadow 0.22s;
    }

    .doc-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 14px 36px rgba(0,0,0,0.45);
    }

    .doc-new {
      border: 2px dashed rgba(255,255,255,0.18);
      background: var(--navy-card);
    }

    .doc-plus {
      font-size: 2.2rem;
      color: var(--text-muted);
      margin-bottom: 0.5rem;
      line-height: 1;
    }

    .doc-new-lbl {
      font-family: var(--f-mono);
      font-size: 0.68rem;
      color: var(--text-muted);
      letter-spacing: 0.14em;
      text-transform: uppercase;
    }

    .doc-item { align-items: flex-start; }

    .doc-name {
      font-family: var(--f-mono);
      font-size: 0.82rem;
      font-weight: 700;
      color: var(--white);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      margin-bottom: 0.75rem;
    }

    .doc-data {
      font-family: var(--f-mono);
      font-size: 0.73rem;
      color: var(--text-muted);
      line-height: 1.65;
    }

    .doc-data span {
      display: block;
      filter: blur(4px);
      transition: filter 0.3s;
      user-select: none;
    }

    .doc-item:hover .doc-data span { filter: none; }

    .doc-hint {
      font-family: var(--f-mono);
      font-size: 0.58rem;
      color: rgba(255,255,255,0.35);
      margin-top: 0.6rem;
      letter-spacing: 0.05em;
    }

    /* ============================================================
       IMPORTANT MODAL TEXT
    ============================================================ */
    .imp-text {
      font-family: var(--f-mono);
      font-size: 0.87rem;
      line-height: 1.85;
      color: var(--white);
      text-align: center;
      max-width: 520px;
    }

    /* ============================================================
       PASSWORD CONFIRM OVERLAY
    ============================================================ */
    .pwd-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.55);
      backdrop-filter: blur(4px);
      z-index: 300;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .pwd-overlay.active { display: flex; }

    .pwd-box {
      background: rgba(110,115,150,0.88);
      border-radius: 16px;
      padding: 2rem 2rem;
      width: 100%;
      max-width: 340px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1.2rem;
      box-shadow: 0 8px 36px rgba(0,0,0,0.55);
      animation: slideUp 0.3s ease;
    }

    .pwd-title {
      font-family: var(--f-mono);
      font-size: 0.88rem;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--white);
      text-align: center;
    }

    /* ============================================================
       TOAST
    ============================================================ */
    .toast {
      position: fixed;
      bottom: 2rem;
      left: 50%;
      transform: translateX(-50%) translateY(120px);
      background: var(--navy);
      color: var(--white);
      font-family: var(--f-mono);
      font-size: 0.82rem;
      padding: 0.85rem 2rem;
      border-radius: 50px;
      border: 1px solid var(--cyan);
      box-shadow: 0 4px 24px rgba(0,212,255,0.3);
      z-index: 999;
      transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1);
      white-space: nowrap;
      pointer-events: none;
    }

    .toast.show { transform: translateX(-50%) translateY(0); }

    /* ============================================================
       LOCK SVG SIZES
    ============================================================ */
    .lock-lg { width: 58px; height: 58px; }
    .lock-md { width: 44px; height: 44px; }
    .lock-sm { width: 36px; height: 36px; }

    /* ============================================================
       ANIMATIONS
    ============================================================ */
    @keyframes pulseGlow {
      0%, 100% { filter: drop-shadow(0 0 5px rgba(0,212,255,0.5)); }
      50%       { filter: drop-shadow(0 0 16px rgba(0,212,255,0.95)); }
    }

    .pulse { animation: pulseGlow 2.8s infinite; }

    @keyframes circuitPulse {
      0%, 100% { opacity: 0.2; }
      50%       { opacity: 0.6; }
    }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 900px) {
      .hero { grid-template-columns: 1fr; padding: 2rem 1.75rem 2.5rem; gap: 2rem; }
      .hero-right { order: -1; }
      .hero-frame { max-width: 300px; margin: 0 auto; }
      .hero-left { max-width: 100%; }
    }

    @media (max-width: 768px) {
      .navbar { padding: 0 1.25rem; }
      .nav-links { display: none; }
      .hamburger { display: flex; }
      .modal { padding: 2rem 1.25rem; }
      .modal-wide { padding: 2rem 1.5rem; }
      .frow { grid-template-columns: 1fr; }
      .dash-body { padding: 1.5rem; }
      .docs-grid { grid-template-columns: repeat(auto-fill, minmax(145px, 1fr)); }
    }

    @media (min-width: 769px) { .hamburger { display: none; } }
  </style>
</head>
<body>

<!-- ============================================================
     TOAST
============================================================ -->
<div class="toast" id="toast"></div>

<!-- ============================================================
     LOCK SVG TEMPLATE (hidden, cloned via JS)
============================================================ -->
<svg style="display:none" id="lock-tpl" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
  <defs>
    <linearGradient id="lg1" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#00D4FF"/>
      <stop offset="100%" stop-color="#4FC3F7"/>
    </linearGradient>
    <linearGradient id="lg2" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#00BFFF"/>
      <stop offset="100%" stop-color="#0080C0"/>
    </linearGradient>
  </defs>
  <!-- Body -->
  <rect x="9" y="26" width="42" height="30" rx="8" fill="url(#lg2)" opacity="0.85"/>
  <!-- Shackle -->
  <path d="M17 26V19C17 11.268 23.268 5 31 5C38.732 5 45 11.268 45 19V26" stroke="url(#lg1)" stroke-width="4.5" stroke-linecap="round" fill="none"/>
  <!-- Keyhole -->
  <circle cx="30" cy="40" r="5.5" fill="#0d1540"/>
  <rect x="27.5" y="40" width="5" height="7" rx="2.5" fill="#0d1540"/>
  <circle cx="30" cy="40" r="3" fill="url(#lg1)" opacity="0.7"/>
  <!-- Shine -->
  <ellipse cx="24" cy="32" rx="3" ry="1.5" fill="white" opacity="0.12" transform="rotate(-20 24 32)"/>
</svg>

<!-- ============================================================
     PAGE: LANDING
============================================================ -->
<div class="page active" id="page-landing">

  <nav class="navbar">
    <div class="brand" onclick="goTo('page-landing')">
      <svg class="lock-lg pulse" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="nlg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#00D4FF"/><stop offset="100%" stop-color="#4FC3F7"/></linearGradient>
          <linearGradient id="nlg2" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#00BFFF"/><stop offset="100%" stop-color="#0080C0"/></linearGradient>
        </defs>
        <rect x="9" y="26" width="42" height="30" rx="8" fill="url(#nlg2)" opacity="0.85"/>
        <path d="M17 26V19C17 11.268 23.268 5 31 5C38.732 5 45 11.268 45 19V26" stroke="url(#nlg1)" stroke-width="4.5" stroke-linecap="round" fill="none"/>
        <circle cx="30" cy="40" r="5.5" fill="#0d1540"/>
        <rect x="27.5" y="40" width="5" height="7" rx="2.5" fill="#0d1540"/>
        <circle cx="30" cy="40" r="3" fill="url(#nlg1)" opacity="0.7"/>
      </svg>
      <span class="brand-text">Cofre Digital Pessoal</span>
    </div>

    <div class="nav-links">
      <a onclick="openOverlay('ov-cadastro')">CADASTRO</a>
      <a onclick="openOverlay('ov-login')">LOGIN</a>
    </div>

    <div class="hamburger" id="hbg" onclick="toggleMobileMenu()">
      <span></span><span></span><span></span>
    </div>
  </nav>
  <div class="nav-sep"></div>

  <div class="mobile-nav" id="mobile-nav">
    <a onclick="openOverlay('ov-cadastro'); closeMobileMenu()">CADASTRO</a>
    <a onclick="openOverlay('ov-login'); closeMobileMenu()">LOGIN</a>
  </div>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-left">
      <h1 class="hero-title">Bem-vindo ao Cofre Digital Pessoal</h1>
      <p class="hero-desc">
        No mundo digital de hoje, nossas informações mais importantes estão espalhadas por inúmeros aplicativos, contas e dispositivos. Pensando nisso, criamos o Cofre Digital Pessoal: um espaço seguro, prático e totalmente seu, para armazenar senhas, documentos, dados pessoais e qualquer informação que você queira manter protegida.
      </p>

      <div class="accordion" id="accordion">

        <div class="acc-item">
          <div class="acc-header" id="ah0" onclick="toggleAcc(0)">
            <span class="acc-label">Segurança em Primeiro Lugar</span>
            <span class="acc-arrow">&#9660;</span>
          </div>
          <div class="acc-body" id="ab0">
            <p>No Cofre Digital Pessoal, sua segurança é nossa prioridade. Todos os dados são protegidos com criptografia de ponta a ponta, garantindo que apenas você tenha acesso. Nem mesmo nossa equipe consegue visualizar suas informações. Utilizamos autenticação segura, monitoramento constante e backups criptografados, para que suas senhas, documentos e dados pessoais estejam sempre protegidos e disponíveis quando você precisar.</p>
            <ul class="feat-list">
              <li>Criptografia de ponta a ponta</li>
              <li>Autenticação segura</li>
              <li>Proteção contra ataques</li>
              <li>Privacidade total</li>
              <li>Backup seguro</li>
            </ul>
          </div>
        </div>

        <div class="acc-item">
          <div class="acc-header" id="ah1" onclick="toggleAcc(1)">
            <span class="acc-label">Organize com Facilidade</span>
            <span class="acc-arrow">&#9660;</span>
          </div>
          <div class="acc-body" id="ab1">
            <p>No Cofre Digital Pessoal, você pode guardar senhas, documentos, notas e qualquer informação importante em um só lugar. Tudo é organizado de forma intuitiva, com pastas, categorias e etiquetas, para que você encontre o que precisa em segundos. A busca rápida permite localizar qualquer item instantaneamente, e você ainda pode marcar favoritos ou adicionar notas extras para manter tudo sob controle total.</p>
            <ul class="feat-list">
              <li>Tudo ao seu alcance</li>
              <li>Busca rápida e eficiente</li>
              <li>Controle total</li>
              <li>Centralização inteligente</li>
            </ul>
          </div>
        </div>

        <div class="acc-item">
          <div class="acc-header" id="ah2" onclick="toggleAcc(2)">
            <span class="acc-label">Acesso a Qualquer Hora, de Qualquer Lugar</span>
            <span class="acc-arrow">&#9660;</span>
          </div>
          <div class="acc-body" id="ab2">
            <p>Com o Cofre Digital Pessoal, suas informações estão sempre ao seu alcance. Seja no computador, tablet ou smartphone, você pode acessar seu cofre de forma rápida, segura e prática. Não importa onde você esteja: viagens, trabalho ou em casa, você mantém o controle total dos seus dados sem depender de papel ou dispositivos específicos. Seu cofre viaja com você, garantindo que senhas, documentos e notas importantes estejam sempre disponíveis quando você precisar.</p>
            <ul class="feat-list">
              <li>Disponível em todos os dispositivos</li>
              <li>Acesso rápido e seguro</li>
              <li>Seus dados viajam com você</li>
            </ul>
          </div>
        </div>

      </div>
    </div>

    <!-- HERO IMAGE SVG -->
    <div class="hero-right">
      <div class="hero-frame">
        <svg viewBox="0 0 500 560" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <radialGradient id="bgGrad" cx="50%" cy="45%" r="65%">
              <stop offset="0%" stop-color="#0d1b4b"/>
              <stop offset="70%" stop-color="#08102e"/>
              <stop offset="100%" stop-color="#050a1e"/>
            </radialGradient>
            <linearGradient id="shieldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#00D4FF"/>
              <stop offset="50%" stop-color="#4FC3F7"/>
              <stop offset="100%" stop-color="#0080FF"/>
            </linearGradient>
            <linearGradient id="handGrad" x1="0%" y1="0%" x2="100%" y2="100%">
              <stop offset="0%" stop-color="#6B5CE7"/>
              <stop offset="100%" stop-color="#8B7CF7"/>
            </linearGradient>
            <filter id="glow">
              <feGaussianBlur stdDeviation="4" result="blur"/>
              <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
            <filter id="softGlow">
              <feGaussianBlur stdDeviation="8" result="blur"/>
              <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
            </filter>
          </defs>

          <!-- Background -->
          <rect width="500" height="560" fill="url(#bgGrad)"/>

          <!-- Circuit board lines -->
          <g opacity="0.25" stroke="#00D4FF" stroke-width="1" fill="none">
            <line x1="30" y1="80" x2="120" y2="80"/><line x1="120" y1="80" x2="120" y2="40"/>
            <line x1="380" y1="60" x2="460" y2="60"/><line x1="460" y1="60" x2="460" y2="110"/>
            <line x1="30" y1="200" x2="70" y2="200"/><line x1="70" y1="200" x2="70" y2="160"/>
            <line x1="430" y1="200" x2="470" y2="200"/><line x1="470" y1="200" x2="470" y2="250"/>
            <line x1="50" y1="380" x2="90" y2="380"/>
            <line x1="410" y1="400" x2="460" y2="400"/><line x1="460" y1="400" x2="460" y2="450"/>
            <line x1="150" y1="30" x2="200" y2="30"/><line x1="200" y1="30" x2="200" y2="55"/>
            <line x1="300" y1="510" x2="350" y2="510"/>
          </g>

          <!-- Circuit dots -->
          <g fill="#00D4FF" opacity="0.45">
            <circle cx="120" cy="40" r="3.5"/><circle cx="460" cy="110" r="3.5"/>
            <circle cx="70" cy="160" r="3.5"/><circle cx="470" cy="250" r="3.5"/>
            <circle cx="90" cy="380" r="3.5"/><circle cx="460" cy="450" r="3.5"/>
            <circle cx="200" cy="55" r="3.5"/><circle cx="350" cy="510" r="3.5"/>
          </g>

          <!-- Glow halo behind shield -->
          <circle cx="250" cy="210" r="130" fill="none" stroke="#00D4FF" stroke-width="1" opacity="0.12" filter="url(#softGlow)"/>
          <circle cx="250" cy="210" r="100" fill="none" stroke="#4FC3F7" stroke-width="1.5" opacity="0.18"/>
          <circle cx="250" cy="210" r="75" fill="none" stroke="#00D4FF" stroke-width="1" opacity="0.25"/>

          <!-- Shield shape -->
          <path d="M250 80 L340 115 L340 220 C340 280 250 330 250 330 C250 330 160 280 160 220 L160 115 Z"
                fill="url(#shieldGrad)" opacity="0.12" filter="url(#softGlow)"/>
          <path d="M250 80 L340 115 L340 220 C340 280 250 330 250 330 C250 330 160 280 160 220 L160 115 Z"
                fill="none" stroke="url(#shieldGrad)" stroke-width="2.5" filter="url(#glow)"/>
          <!-- Shield inner -->
          <path d="M250 100 L322 130 L322 218 C322 268 250 310 250 310 C250 310 178 268 178 218 L178 130 Z"
                fill="none" stroke="url(#shieldGrad)" stroke-width="1.5" opacity="0.5"/>

          <!-- Lock on shield -->
          <rect x="228" y="195" width="44" height="34" rx="7" fill="url(#shieldGrad)" opacity="0.9" filter="url(#glow)"/>
          <path d="M236 195V183C236 172 264 172 264 183V195" stroke="url(#shieldGrad)" stroke-width="4" fill="none" stroke-linecap="round" filter="url(#glow)"/>
          <circle cx="250" cy="212" r="6" fill="#08102e"/>
          <rect x="247" y="212" width="6" height="9" rx="3" fill="#08102e"/>
          <circle cx="250" cy="212" r="3.5" fill="#00D4FF" opacity="0.8"/>

          <!-- Hand (stylized) -->
          <!-- Palm -->
          <ellipse cx="250" cy="450" rx="95" ry="28" fill="url(#handGrad)" opacity="0.35" filter="url(#softGlow)"/>
          <!-- Fingers -->
          <path d="M175 430 Q185 400 195 390 Q205 382 210 395 L215 430" fill="url(#handGrad)" opacity="0.55"/>
          <path d="M200 425 Q210 390 220 378 Q230 368 235 383 L238 425" fill="url(#handGrad)" opacity="0.6"/>
          <path d="M228 420 Q238 385 248 374 Q258 365 260 380 L260 420" fill="url(#handGrad)" opacity="0.65"/>
          <path d="M255 420 Q265 388 275 378 Q285 370 285 386 L283 420" fill="url(#handGrad)" opacity="0.6"/>
          <path d="M278 425 Q292 400 305 395 Q315 392 312 408 L305 430" fill="url(#handGrad)" opacity="0.55"/>
          <!-- Palm base -->
          <path d="M175 430 Q180 465 210 475 Q250 485 290 475 Q320 465 325 430 Q295 445 250 448 Q205 445 175 430Z" fill="url(#handGrad)" opacity="0.6"/>

          <!-- Particle dots around shield -->
          <g fill="#00D4FF" filter="url(#glow)">
            <circle cx="145" cy="180" r="2.5" opacity="0.7"/>
            <circle cx="130" cy="240" r="2" opacity="0.5"/>
            <circle cx="355" cy="170" r="2.5" opacity="0.7"/>
            <circle cx="370" cy="250" r="2" opacity="0.5"/>
            <circle cx="200" cy="100" r="2" opacity="0.6"/>
            <circle cx="300" cy="95" r="2" opacity="0.6"/>
            <circle cx="160" cy="310" r="2" opacity="0.5"/>
            <circle cx="340" cy="315" r="2" opacity="0.5"/>
          </g>

          <!-- Small floating squares (circuit nodes) -->
          <g stroke="#4FC3F7" stroke-width="1" fill="none" opacity="0.3">
            <rect x="100" y="130" width="8" height="8" rx="1"/>
            <rect x="392" y="145" width="8" height="8" rx="1"/>
            <rect x="85" y="290" width="8" height="8" rx="1"/>
            <rect x="408" y="300" width="8" height="8" rx="1"/>
          </g>
        </svg>
      </div>
    </div>
  </section>
</div><!-- /page-landing -->


<!-- ============================================================
     PAGE: DASHBOARD
============================================================ -->
<div class="page" id="page-dashboard">
  <nav class="navbar">
    <div class="brand" onclick="goTo('page-dashboard')">
      <svg class="lock-lg pulse" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="dlg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#00D4FF"/><stop offset="100%" stop-color="#4FC3F7"/></linearGradient>
          <linearGradient id="dlg2" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#00BFFF"/><stop offset="100%" stop-color="#0080C0"/></linearGradient>
        </defs>
        <rect x="9" y="26" width="42" height="30" rx="8" fill="url(#dlg2)" opacity="0.85"/>
        <path d="M17 26V19C17 11.268 23.268 5 31 5C38.732 5 45 11.268 45 19V26" stroke="url(#dlg1)" stroke-width="4.5" stroke-linecap="round" fill="none"/>
        <circle cx="30" cy="40" r="5.5" fill="#0d1540"/>
        <rect x="27.5" y="40" width="5" height="7" rx="2.5" fill="#0d1540"/>
        <circle cx="30" cy="40" r="3" fill="url(#dlg1)" opacity="0.7"/>
      </svg>
      <span class="brand-text">Cofre Digital Pessoal</span>
    </div>
    <div class="nav-links">
      <a onclick="logout()" style="color:var(--text-muted);font-size:0.8rem">SAIR</a>
    </div>
  </nav>
  <div class="nav-sep"></div>

  <div class="dash-body">
    <div class="docs-grid" id="docs-grid"></div>
  </div>
</div><!-- /page-dashboard -->


<!-- ============================================================
     OVERLAY: CADASTRO
============================================================ -->
<div class="overlay" id="ov-cadastro">
  <div class="modal">
    <button class="modal-close" onclick="closeOverlay('ov-cadastro')">&times;</button>

    <svg class="lock-lg pulse" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="clg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#00D4FF"/><stop offset="100%" stop-color="#4FC3F7"/></linearGradient>
        <linearGradient id="clg2" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#00BFFF"/><stop offset="100%" stop-color="#0080C0"/></linearGradient>
      </defs>
      <rect x="9" y="26" width="42" height="30" rx="8" fill="url(#clg2)" opacity="0.85"/>
      <path d="M17 26V19C17 11.268 23.268 5 31 5C38.732 5 45 11.268 45 19V26" stroke="url(#clg1)" stroke-width="4.5" stroke-linecap="round" fill="none"/>
      <circle cx="30" cy="40" r="5.5" fill="#0d1540"/>
      <rect x="27.5" y="40" width="5" height="7" rx="2.5" fill="#0d1540"/>
      <circle cx="30" cy="40" r="3" fill="url(#clg1)" opacity="0.7"/>
    </svg>

    <div class="modal-title">CADASTRO</div>

    <div class="fg">
      <label class="flabel">Nome Sobrenome</label>
      <input class="finput" id="c-nome" type="text" placeholder="Seu nome completo" autocomplete="name"/>
    </div>
    <div class="fg">
      <label class="flabel">CPF</label>
      <input class="finput" id="c-cpf" type="text" placeholder="000.000.000-00" maxlength="14" oninput="maskCPF(this)"/>
    </div>
    <div class="fg">
      <label class="flabel">Telefone</label>
      <input class="finput" id="c-tel" type="tel" placeholder="(00) 00000-0000" maxlength="15" oninput="maskPhone(this)"/>
    </div>
    <div class="fg">
      <label class="flabel">E-mail</label>
      <input class="finput" id="c-email" type="email" placeholder="seu@email.com"/>
    </div>
    <div class="frow">
      <div class="fg">
        <label class="flabel">Senha</label>
        <div class="fsub">4 dígitos</div>
        <input class="finput" id="c-pwd" type="password" placeholder="••••" maxlength="4" inputmode="numeric"/>
      </div>
      <div class="fg">
        <label class="flabel">Repitir Senha</label>
        <div class="fsub">4 dígitos</div>
        <input class="finput" id="c-pwd2" type="password" placeholder="••••" maxlength="4" inputmode="numeric"/>
      </div>
    </div>
    <button class="btn btn-teal" onclick="doCadastro()">CADASTRAR</button>
  </div>
</div>


<!-- ============================================================
     OVERLAY: LOGIN
============================================================ -->
<div class="overlay" id="ov-login">
  <div class="modal">
    <button class="modal-close" onclick="closeOverlay('ov-login')">&times;</button>

    <svg class="lock-lg pulse" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="llg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#00D4FF"/><stop offset="100%" stop-color="#4FC3F7"/></linearGradient>
        <linearGradient id="llg2" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#00BFFF"/><stop offset="100%" stop-color="#0080C0"/></linearGradient>
      </defs>
      <rect x="9" y="26" width="42" height="30" rx="8" fill="url(#llg2)" opacity="0.85"/>
      <path d="M17 26V19C17 11.268 23.268 5 31 5C38.732 5 45 11.268 45 19V26" stroke="url(#llg1)" stroke-width="4.5" stroke-linecap="round" fill="none"/>
      <circle cx="30" cy="40" r="5.5" fill="#0d1540"/>
      <rect x="27.5" y="40" width="5" height="7" rx="2.5" fill="#0d1540"/>
      <circle cx="30" cy="40" r="3" fill="url(#llg1)" opacity="0.7"/>
    </svg>

    <div class="modal-title">LOGIN</div>

    <div class="fg">
      <label class="flabel">E-mail</label>
      <input class="finput" id="l-email" type="email" placeholder="seu@email.com"/>
    </div>
    <div class="fg">
      <label class="flabel">CPF</label>
      <input class="finput" id="l-cpf" type="text" placeholder="000.000.000-00" maxlength="14" oninput="maskCPF(this)"/>
    </div>
    <div class="frow">
      <div class="fg">
        <label class="flabel">Senha</label>
        <div class="fsub">4 dígitos</div>
        <input class="finput" id="l-pwd" type="password" placeholder="••••" maxlength="4" inputmode="numeric"/>
      </div>
      <div class="fg">
        <label class="flabel">Repitir Senha</label>
        <div class="fsub">4 dígitos</div>
        <input class="finput" id="l-pwd2" type="password" placeholder="••••" maxlength="4" inputmode="numeric"/>
      </div>
    </div>
    <button class="btn btn-teal" onclick="doLogin()">ENTRAR</button>
  </div>
</div>


<!-- ============================================================
     OVERLAY: IMPORTANTE
============================================================ -->
<div class="overlay" id="ov-importante">
  <div class="modal modal-wide">
    <div style="display:flex;align-items:center;gap:1rem;width:100%">
      <svg class="lock-md pulse" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="ilg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#00D4FF"/><stop offset="100%" stop-color="#4FC3F7"/></linearGradient>
          <linearGradient id="ilg2" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#00BFFF"/><stop offset="100%" stop-color="#0080C0"/></linearGradient>
        </defs>
        <rect x="9" y="26" width="42" height="30" rx="8" fill="url(#ilg2)" opacity="0.85"/>
        <path d="M17 26V19C17 11.268 23.268 5 31 5C38.732 5 45 11.268 45 19V26" stroke="url(#ilg1)" stroke-width="4.5" stroke-linecap="round" fill="none"/>
        <circle cx="30" cy="40" r="5.5" fill="#0d1540"/>
        <rect x="27.5" y="40" width="5" height="7" rx="2.5" fill="#0d1540"/>
        <circle cx="30" cy="40" r="3" fill="url(#ilg1)" opacity="0.7"/>
      </svg>
      <div style="font-family:var(--f-title);font-size:1.4rem;font-weight:900;letter-spacing:0.06em;color:var(--white);text-decoration:underline;text-underline-offset:5px">IMPORTANTE</div>
    </div>

    <p class="imp-text">
      Cofre Digital Pessoal é um site seguro e confiável para armazenar suas informações pessoais, como senhas e dados de aplicativos. Para começar, basta informar o nome do aplicativo ou serviço que deseja guardar, seguido das informações relacionadas a ele. Por fim, insira a senha correspondente e pronto! Seu dado será armazenado com segurança para acesso futuro. Com o Cofre Digital Pessoal, você tem total controle sobre suas informações, tudo em um só lugar, de maneira prática e protegida.
    </p>

    <button class="btn btn-teal" onclick="closeOverlay('ov-importante'); goTo('page-dashboard')">CONTINUAR</button>
  </div>
</div>


<!-- ============================================================
     OVERLAY: NOVO DOCUMENTO
============================================================ -->
<div class="overlay" id="ov-novo-doc">
  <div class="modal">
    <button class="modal-close" onclick="closeOverlay('ov-novo-doc')">&times;</button>

    <svg class="lock-sm pulse" style="align-self:flex-start" viewBox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <linearGradient id="ndlg1" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#00D4FF"/><stop offset="100%" stop-color="#4FC3F7"/></linearGradient>
        <linearGradient id="ndlg2" x1="0%" y1="0%" x2="0%" y2="100%"><stop offset="0%" stop-color="#00BFFF"/><stop offset="100%" stop-color="#0080C0"/></linearGradient>
      </defs>
      <rect x="9" y="26" width="42" height="30" rx="8" fill="url(#ndlg2)" opacity="0.85"/>
      <path d="M17 26V19C17 11.268 23.268 5 31 5C38.732 5 45 11.268 45 19V26" stroke="url(#ndlg1)" stroke-width="4.5" stroke-linecap="round" fill="none"/>
      <circle cx="30" cy="40" r="5.5" fill="#0d1540"/>
      <rect x="27.5" y="40" width="5" height="7" rx="2.5" fill="#0d1540"/>
      <circle cx="30" cy="40" r="3" fill="url(#ndlg1)" opacity="0.7"/>
    </svg>

    <div class="fg">
      <label class="flabel" style="font-size:0.78rem;letter-spacing:0.16em">SERVIÇO</label>
      <input class="finput" id="nd-srv" type="text" placeholder="Ex: Instagram, Gmail, Netflix..."/>
    </div>

    <div class="fg">
      <label class="flabel" style="font-size:0.78rem;letter-spacing:0.16em">DADOS</label>
      <textarea class="finput ftextarea" id="nd-dados" placeholder="Usuário, e-mail, informações relevantes..."></textarea>
    </div>

    <button class="btn btn-teal" onclick="openPwdConfirm()">CONTINUAR</button>
  </div>
</div>


<!-- ============================================================
     OVERLAY: CONFIRMAR SENHA
============================================================ -->
<div class="pwd-overlay" id="ov-pwd">
  <div class="pwd-box">
    <p class="pwd-title">Digite sua senha para salvar</p>
    <input class="finput" id="pwd-input" type="password" placeholder="••••" maxlength="4" inputmode="numeric"
           style="background:rgba(255,255,255,0.88);color:#0d1540;text-align:center;font-size:1.3rem;letter-spacing:0.4em;border-radius:50px"/>
    <button class="btn btn-navy" onclick="saveDoc()">SALVAR</button>
  </div>
</div>


<!-- ============================================================
     JAVASCRIPT
============================================================ -->
<script>
  /* ---- App State ---- */
  const app = {
    user: null,
    docs: [],
    pending: null,
  };

  /* ---- Navigation ---- */
  function goTo(id) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  /* ---- Mobile Menu ---- */
  function toggleMobileMenu() {
    document.getElementById('mobile-nav').classList.toggle('open');
  }
  function closeMobileMenu() {
    document.getElementById('mobile-nav').classList.remove('open');
  }

  /* ---- Overlays ---- */
  function openOverlay(id) {
    document.getElementById(id).classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeOverlay(id) {
    document.getElementById(id).classList.remove('active');
    const anyOpen = document.querySelector('.overlay.active, .pwd-overlay.active');
    if (!anyOpen) document.body.style.overflow = '';
  }

  // Click outside to close
  document.querySelectorAll('.overlay').forEach(el => {
    el.addEventListener('click', function(e) {
      if (e.target === this) closeOverlay(this.id);
    });
  });

  /* ---- Accordion ---- */
  function toggleAcc(i) {
    const h = document.getElementById('ah' + i);
    const b = document.getElementById('ab' + i);
    const wasOpen = b.classList.contains('open');

    for (let k = 0; k < 3; k++) {
      document.getElementById('ah' + k).classList.remove('open');
      document.getElementById('ab' + k).classList.remove('open');
    }

    if (!wasOpen) { h.classList.add('open'); b.classList.add('open'); }
  }

  /* ---- Input Masks ---- */
  function maskCPF(el) {
    let v = el.value.replace(/\D/g, '').slice(0, 11);
    v = v.replace(/(\d{3})(\d)/, '$1.$2')
         .replace(/(\d{3})(\d)/, '$1.$2')
         .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    el.value = v;
  }

  function maskPhone(el) {
    let v = el.value.replace(/\D/g, '').slice(0, 11);
    if (v.length > 10)
      v = v.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
    else
      v = v.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
    el.value = v;
  }

  /* ---- Toast ---- */
  function toast(msg, ms = 3200) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), ms);
  }

  /* ---- Validation ---- */
  function clearErr() {
    document.querySelectorAll('.finput.error').forEach(el => el.classList.remove('error'));
    document.querySelectorAll('.errmsg').forEach(el => el.remove());
  }

  function setErr(id, msg) {
    const el = document.getElementById(id);
    el.classList.add('error');
    const span = document.createElement('span');
    span.className = 'errmsg';
    span.textContent = msg;
    el.parentNode.appendChild(span);
  }

  function isEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }

  /* ---- Cadastro ---- */
  function doCadastro() {
    clearErr();
    const nome  = document.getElementById('c-nome').value.trim();
    const cpf   = document.getElementById('c-cpf').value.trim();
    const email = document.getElementById('c-email').value.trim();
    const pwd   = document.getElementById('c-pwd').value;
    const pwd2  = document.getElementById('c-pwd2').value;
    let ok = true;

    if (!nome)                          { setErr('c-nome',  'Informe seu nome'); ok = false; }
    if (cpf.replace(/\D/g,'').length < 11) { setErr('c-cpf', 'CPF inválido'); ok = false; }
    if (!isEmail(email))                { setErr('c-email', 'E-mail inválido'); ok = false; }
    if (pwd.length < 4)                 { setErr('c-pwd',   'Mínimo 4 dígitos'); ok = false; }
    if (pwd !== pwd2)                   { setErr('c-pwd2',  'Senhas não coincidem'); ok = false; }
    if (!ok) return;

    app.user = { nome, cpf, email, pwd };
    closeOverlay('ov-cadastro');
    toast('Cadastro realizado com sucesso!');
    setTimeout(() => openOverlay('ov-importante'), 700);
  }

  /* ---- Login ---- */
  function doLogin() {
    clearErr();
    const email = document.getElementById('l-email').value.trim();
    const cpf   = document.getElementById('l-cpf').value.trim();
    const pwd   = document.getElementById('l-pwd').value;
    const pwd2  = document.getElementById('l-pwd2').value;
    let ok = true;

    if (!isEmail(email))                { setErr('l-email', 'E-mail inválido'); ok = false; }
    if (cpf.replace(/\D/g,'').length < 11) { setErr('l-cpf', 'CPF inválido'); ok = false; }
    if (pwd.length < 4)                 { setErr('l-pwd',   'Mínimo 4 dígitos'); ok = false; }
    if (pwd !== pwd2)                   { setErr('l-pwd2',  'Senhas não coincidem'); ok = false; }
    if (!ok) return;

    app.user = { email, cpf, pwd };
    closeOverlay('ov-login');
    toast('Login realizado com sucesso!');
    setTimeout(() => openOverlay('ov-importante'), 700);
  }

  /* ---- Logout ---- */
  function logout() {
    app.user = null;
    goTo('page-landing');
    toast('Sessão encerrada.');
  }

  /* ---- Novo Documento ---- */
  function openPwdConfirm() {
    clearErr();
    const srv   = document.getElementById('nd-srv').value.trim();
    const dados = document.getElementById('nd-dados').value.trim();
    if (!srv)   { setErr('nd-srv',   'Informe o serviço'); return; }
    if (!dados) { setErr('nd-dados', 'Informe os dados'); return; }

    app.pending = { srv, dados };
    document.getElementById('pwd-input').value = '';
    document.getElementById('ov-pwd').classList.add('active');
  }

  function saveDoc() {
    const pwd = document.getElementById('pwd-input').value;

    if (!app.user) { toast('Faça login primeiro!'); return; }
    if (pwd !== app.user.pwd) {
      toast('Senha incorreta!');
      document.getElementById('pwd-input').classList.add('error');
      setTimeout(() => document.getElementById('pwd-input').classList.remove('error'), 1500);
      return;
    }

    app.docs.push({ ...app.pending, id: Date.now() });
    app.pending = null;

    document.getElementById('ov-pwd').classList.remove('active');
    closeOverlay('ov-novo-doc');
    document.getElementById('nd-srv').value = '';
    document.getElementById('nd-dados').value = '';

    renderDocs();
    toast('Documento salvo com segurança!');
  }

  /* ---- Render Dashboard ---- */
  function renderDocs() {
    const grid = document.getElementById('docs-grid');
    grid.innerHTML = '';

    app.docs.forEach(doc => {
      const card = document.createElement('div');
      card.className = 'doc-card doc-item';
      card.innerHTML = `
        <div class="doc-name">${esc(doc.srv)}</div>
        <div class="doc-data"><span>${esc(doc.dados)}</span></div>
        <div class="doc-hint">Passe o mouse para revelar</div>`;
      grid.appendChild(card);
    });

    const add = document.createElement('div');
    add.className = 'doc-card doc-new';
    add.onclick = () => openOverlay('ov-novo-doc');
    add.innerHTML = `<div class="doc-plus">+</div><div class="doc-new-lbl">Novo Documento</div>`;
    grid.appendChild(add);
  }

  function esc(s) {
    return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  /* ---- ESC key ---- */
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    document.querySelectorAll('.overlay.active').forEach(el => closeOverlay(el.id));
    document.getElementById('ov-pwd').classList.remove('active');
    document.body.style.overflow = '';
  });

  /* ---- Init ---- */
  renderDocs();

  /* ---- Partículas de fundo ---- */
  (function createParticles() {
    const canvas = document.createElement('canvas');
    canvas.id = 'particles';
    canvas.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;pointer-events:none;z-index:0;opacity:0.35';
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    let W, H, particles = [];

    function resize() {
      W = canvas.width  = window.innerWidth;
      H = canvas.height = window.innerHeight;
    }
    resize();
    window.addEventListener('resize', resize);

    function rand(min, max) { return Math.random() * (max - min) + min; }

    for (let i = 0; i < 55; i++) {
      particles.push({
        x: rand(0, W), y: rand(0, H),
        r: rand(1, 2.5),
        vx: rand(-0.25, 0.25),
        vy: rand(-0.4, -0.1),
        alpha: rand(0.2, 0.7)
      });
    }

    function draw() {
      ctx.clearRect(0, 0, W, H);
      particles.forEach(p => {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(0,212,255,${p.alpha})`;
        ctx.fill();
        p.x += p.vx;
        p.y += p.vy;
        if (p.y < -5) { p.y = H + 5; p.x = rand(0, W); }
        if (p.x < -5) p.x = W + 5;
        if (p.x > W + 5) p.x = -5;
      });
      requestAnimationFrame(draw);
    }
    draw();
  })();
</script>
</body>
</html>