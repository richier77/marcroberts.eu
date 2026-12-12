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
  .domain { font-size: clamp(20px, 4.2vw, 28px); font-weight: 700; letter-spacing: .5px; margin: 0;
    background: linear-gradient(90deg, #9cc8ff, var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent;
    word-break: break-all; }

  .stage { position: relative; margin-top: 6px; }
  .stage .domain { position: absolute; left: 0; right: 0; bottom: 16px; }
  .arena { display: block; width: min(82vw, 460px); margin: 0 auto; overflow: hidden; }
  .horse {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    animation: draw 2.2s ease forwards;
  }
  @keyframes draw { to { stroke-dashoffset: 0; } }
  .jumper {
    transform-box: fill-box;
    transform-origin: center;
    animation: jump 4.5s cubic-bezier(0.4, 0, 0.6, 1) 2.4s infinite backwards;
  }
  @keyframes jump {
    0%   { transform: translate(-760px, 8px) rotate(0deg); }
    18%  { transform: translate(-360px, 4px) rotate(-3deg); }
    38%  { transform: translate(-140px, -90px) rotate(-2deg); }
    50%  { transform: translate(0px, -100px) rotate(2deg); }
    62%  { transform: translate(150px, -90px) rotate(3deg); }
    80%  { transform: translate(400px, 6px) rotate(0deg); }
    100% { transform: translate(780px, 8px) rotate(0deg); }
  }
  @media (prefers-reduced-motion: reduce) {
    .horse, .jumper, .pulse { animation: none; }
    .horse { stroke-dashoffset: 0; }
  }
</style>
</head>
<body>
  <main class="card">
    <div class="pulse"></div>
    <div class="stage">
      <svg class="arena" viewBox="0 0 720 360" fill="none" role="img" aria-label="Animated outline of a horse running up and jumping over the domain name like a show jumper">
        <path d="M 250 344 H 470" stroke="#1c2a40" stroke-width="3" stroke-linecap="round"/>
        <g class="jumper">
          <path class="horse" pathLength="1" stroke="#4da3ff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" d="M 519.6 171.6 L 519.7 192.2 L 516.2 206.9 L 509.0 215.8 L 498.1 218.8 L 483.5 216.1 L 472.2 217.0 L 464.2 221.7 L 459.4 230.1 L 457.8 242.2 L 458.8 252.5 L 462.5 261.0 L 468.6 267.8 L 477.4 272.8 L 479.6 280.6 L 475.1 291.1 L 463.9 304.3 L 446.2 320.3 L 431.2 331.2 L 419.2 337.1 L 410.0 337.9 L 403.7 333.7 L 401.0 328.1 L 402.1 321.0 L 406.8 312.4 L 415.3 302.4 L 418.5 295.7 L 416.5 292.4 L 409.3 292.4 L 396.8 295.7 L 387.6 300.8 L 381.5 307.5 L 378.5 315.9 L 378.7 326.0 L 373.2 333.4 L 361.9 338.1 L 344.8 340.0 L 321.9 339.2 L 304.1 336.8 L 291.3 332.8 L 283.6 327.2 L 280.9 320.0 L 277.0 314.3 L 272.0 310.0 L 265.7 307.2 L 258.3 305.8 L 252.4 302.4 L 248.1 296.8 L 245.3 289.0 L 244.1 279.1 L 239.9 273.9 L 232.6 273.4 L 222.4 277.6 L 209.2 286.5 L 201.8 289.8 L 200.3 287.5 L 204.5 279.5 L 214.7 266.0 L 230.6 253.5 L 252.3 242.1 L 279.8 231.8 L 313.1 222.6 L 337.5 213.2 L 352.9 203.6 L 359.4 193.8 L 357.0 183.8 L 358.5 172.1 L 364.1 158.6 L 373.6 143.3 L 387.2 126.3 L 398.9 114.3 L 408.9 107.2 L 417.0 105.0 L 423.3 107.8 L 427.8 113.5 L 430.4 122.2 L 431.2 133.8 L 430.1 148.3 L 429.5 157.8 L 429.4 162.2 L 429.9 161.5 L 430.9 155.7 L 432.5 152.5 L 434.9 151.8 L 437.9 153.7 L 441.5 158.1 L 447.3 159.4 L 455.0 157.6 L 464.9 152.6 L 476.8 144.5 L 487.2 139.0 L 496.3 136.0 L 503.9 135.5 L 510.1 137.7 L 514.8 144.4 L 518.0 155.7 Z"/>
        </g>
      </svg>
      <h1 class="domain" id="domain"><?= $safe ?></h1>
    </div>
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
