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

  .arena { display: block; width: min(76vw, 360px); margin: 14px auto 0; overflow: hidden; }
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
    0%   { transform: translate(-400px, 8px); }
    42%  { transform: translate(223px, -58px); }
    78%  { transform: translate(620px, 8px); }
    100% { transform: translate(620px, 8px); }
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
    <svg class="arena" viewBox="0 0 560 340" fill="none" role="img" aria-label="Animated outline of a horse jumping over a fence like a show jumper">
      <path d="M 20 290 H 540" stroke="#1c2a40" stroke-width="3" stroke-linecap="round"/>
      <g stroke="#7e93b4" stroke-width="5" stroke-linecap="round">
        <path d="M 400 290 V 150 M 500 290 V 150"/>
      </g>
      <path d="M 392 168 H 508" stroke="#e6eefb" stroke-width="6" stroke-linecap="round"/>
      <path d="M 392 190 H 508" stroke="#7e93b4" stroke-width="6" stroke-linecap="round"/>
      <g class="jumper">
        <g class="horse" stroke="#4da3ff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round">
          <path class="tail" pathLength="1" d="M 178 154 C 162 158, 140 168, 124 184 C 118 189, 112 194, 106 198"/>
          <path class="body" pathLength="1" d="M 365 100
                   C 358 90, 348 84, 338 82
                   C 322 88, 308 100, 296 110
                   C 284 118, 266 110, 248 108
                   C 228 106, 210 116, 198 128
                   C 188 138, 182 148, 178 156
                   C 190 162, 204 164, 216 162
                   C 236 160, 262 158, 282 154
                   C 292 152, 300 148, 306 142
                   C 314 134, 318 122, 322 112
                   C 328 108, 336 104, 344 102
                   C 352 101, 360 101, 365 100 Z"/>
          <path class="ear" pathLength="1" d="M 336 82 L 342 70 L 348 80"/>
          <path class="leg1" pathLength="1" d="M 296 152 C 300 164, 298 176, 288 184 C 280 190, 270 191, 262 187"/>
          <path class="leg2" pathLength="1" d="M 304 150 C 310 160, 312 172, 306 182 C 301 189, 292 193, 283 193"/>
          <path class="leg3" pathLength="1" d="M 205 158 C 190 172, 172 188, 152 200 C 142 206, 130 212, 118 216"/>
          <path class="leg4" pathLength="1" d="M 214 160 C 202 178, 188 196, 172 210 C 164 217, 154 222, 144 225"/>
        </g>
      </g>
    </svg>
  </main>
  <script>
    // fallback when the file is served as static .html (no PHP): use the browser's own hostname
    (function () {
      var d = (location.hostname || '').replace(/^www\./i, '');
      if (d) document.getElementById('domain').textContent = d;
    })();
  </script>
</body>
</html>
