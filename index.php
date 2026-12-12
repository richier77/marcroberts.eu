<?php
// Holding / parking page — one file for many domains.
// Drop this as index.php (or index.html) in each domain's docroot; it shows that domain's name.
// Server-side: HTTP_HOST (escaped). If saved as plain .html, the JS fallback uses location.hostname.
$host = isset($_SERVER['HTTP_HOST']) ? (string)$_SERVER['HTTP_HOST'] : '';
$host = preg_replace('/^www\./i', '', $host);
$safe = htmlspecialchars($host, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= $safe ?></title>
<style>
  :root { --bg:#070b12; --panel:#0d1420; --line:#1c2a40; --text:#e6eefb; --muted:#7e93b4; --accent:#4da3ff; }
  * { box-sizing: border-box; }
  html, body { height: 100%; }
  body {
    margin: 0; background: var(--bg); color: var(--text);
    font: 15px/1.6 -apple-system, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    display: flex; align-items: center; justify-content: center;
    background-image:
      radial-gradient(600px 300px at 20% 10%, rgba(77,163,255,.12), transparent 60%),
      radial-gradient(700px 380px at 85% 90%, rgba(77,163,255,.08), transparent 60%),
      linear-gradient(var(--line) 1px, transparent 1px),
      linear-gradient(90deg, var(--line) 1px, transparent 1px);
    background-size: auto, auto, 44px 44px, 44px 44px;
  }
  .card {
    text-align: center; padding: 48px 56px; border: 1px solid var(--line); border-radius: 16px;
    background: rgba(13,20,32,.82); backdrop-filter: blur(6px);
    box-shadow: 0 20px 60px rgba(0,0,0,.5), inset 0 1px 0 rgba(255,255,255,.04);
    max-width: min(92vw, 640px);
  }
  .pulse { width: 10px; height: 10px; border-radius: 50%; background: var(--accent); margin: 0 auto 22px;
    box-shadow: 0 0 0 0 rgba(77,163,255,.5); animation: pulse 2.2s infinite; }
  @keyframes pulse { 70% { box-shadow: 0 0 0 14px rgba(77,163,255,0); } 100% { box-shadow: 0 0 0 0 rgba(77,163,255,0); } }
  .domain { font-size: clamp(26px, 5vw, 44px); font-weight: 700; letter-spacing: .5px; margin: 0 0 6px;
    background: linear-gradient(90deg, #9cc8ff, var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent;
    word-break: break-all; }

  .arena { display: block; width: min(80vw, 420px); margin: 10px auto 0; overflow: hidden; }
  .horse path {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    animation: draw 1.4s ease forwards;
  }
  .horse .body { animation-delay: 0s; }
  .horse .tail { animation-delay: 0.35s; }
  .horse .ear  { animation-delay: 0.55s; }
  .horse .leg1 { animation-delay: 0.7s; }
  .horse .leg2 { animation-delay: 0.8s; }
  .horse .leg3 { animation-delay: 0.9s; }
  .horse .leg4 { animation-delay: 1.0s; }
  @keyframes draw { to { stroke-dashoffset: 0; } }
  .jumper {
    animation: hop 3.6s cubic-bezier(0.45, 0.05, 0.55, 0.95) 2.4s infinite backwards;
  }
  @keyframes hop {
    0%   { transform: translate(-470px, 6px); }
    42%  { transform: translate(172px, -24px); }
    78%  { transform: translate(760px, 6px); }
    100% { transform: translate(760px, 6px); }
  }
  @media (prefers-reduced-motion: reduce) {
    .horse path, .jumper, .pulse { animation: none; }
    .horse path { stroke-dashoffset: 0; }
  }
</style>
</head>
<body>
  <main class="card">
    <div class="pulse"></div>
    <h1 class="domain" id="domain"><?= $safe ?></h1>
    <svg class="arena" viewBox="0 0 720 300" fill="none" role="img" aria-label="Animated outline of a horse jumping over the domain name like a show jumper">
      <path d="M 320 262 H 540" stroke="#1c2a40" stroke-width="3" stroke-linecap="round"/>
      <text id="jumpDomain" x="430" y="248" text-anchor="middle" font-size="26" font-weight="700" fill="#7e93b4"><?= $safe ?></text>
      <g class="jumper">
        <g class="horse" stroke="#4da3ff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round">
          <path class="tail" pathLength="1" d="M 184 140 C 166 146, 146 158, 132 174 C 126 180, 120 186, 114 190"/>
          <path class="tail" pathLength="1" d="M 188 148 C 174 156, 158 168, 146 182 C 141 188, 136 193, 131 197"/>
          <path class="body" pathLength="1" d="M 402 100
                   C 396 90, 388 84, 378 82
                   L 370 80
                   C 348 88, 322 100, 300 112
                   C 282 118, 262 96, 244 98
                   C 224 100, 206 112, 197 124
                   C 189 134, 185 141, 185 147
                   C 197 157, 215 159, 229 157
                   C 249 155, 272 153, 292 151
                   C 301 149, 307 145, 311 139
                   C 319 127, 327 115, 337 107
                   C 347 101, 361 101, 373 103
                   C 384 104, 396 103, 402 100 Z"/>
          <path class="ear" pathLength="1" d="M 368 81 L 373 65 L 380 78"/>
          <path class="tail" pathLength="1" stroke-width="3.5" d="M 364 84 C 342 93, 322 105, 304 115"/>
          <path class="leg1" pathLength="1" stroke-width="5.5" d="M 300 146 L 297 170 L 272 181 L 263 176"/>
          <path class="leg2" pathLength="1" stroke-width="5.5" d="M 310 148 L 311 172 L 289 186 L 281 181"/>
          <path class="leg3" pathLength="1" stroke-width="5.5" d="M 222 154 C 200 168, 178 186, 160 199 L 138 210 L 122 215"/>
          <path class="leg4" pathLength="1" stroke-width="5.5" d="M 232 156 C 214 172, 197 190, 180 203 L 158 214 L 144 220"/>
        </g>
      </g>
    </svg>
  </main>
  <script>
    // fallback when the file is served as static .html (no PHP): use the browser's own hostname
    (function () {
      var d = (location.hostname || '').replace(/^www\./i, '');
      if (d) {
        document.getElementById('domain').textContent = d;
        var j = document.getElementById('jumpDomain');
        if (j) j.textContent = d;
      }
    })();
  </script>
</body>
</html>
