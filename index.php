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
  .domain { font-size: clamp(20px, 4.2vw, 28px); font-weight: 700; letter-spacing: .5px; margin: 0 0 6px;
    background: linear-gradient(90deg, #9cc8ff, var(--accent)); -webkit-background-clip: text; background-clip: text; color: transparent;
    word-break: break-all; }

  .stage { position: relative; margin-top: 6px; }
  .stage .domain { position: absolute; left: 0; right: 0; bottom: 16px; margin: 0; }
  .arena { display: block; width: min(82vw, 460px); margin: 0 auto; overflow: hidden; }
  .horse path {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    animation: draw 1.4s ease forwards;
  }
  .horse .body { animation-delay: 0s; }
  .horse .tail { animation-delay: 0.3s; }
  .horse .ear  { animation-delay: 0.5s; }
  .horse .mane { animation-delay: 0.55s; }
  .horse .leg1 { animation-delay: 0.7s; }
  .horse .leg2 { animation-delay: 0.8s; }
  .horse .leg3 { animation-delay: 0.9s; }
  .horse .leg4 { animation-delay: 1.0s; }
  @keyframes draw { to { stroke-dashoffset: 0; } }
  .jumper {
    transform-box: fill-box;
    transform-origin: center;
    animation: jump 4.5s cubic-bezier(0.4, 0, 0.6, 1) 2.4s infinite backwards;
  }
  @keyframes jump {
    0%   { transform: translate(-760px, 8px) rotate(0deg); }
    18%  { transform: translate(-360px, 4px) rotate(-3deg); }
    38%  { transform: translate(-140px, -85px) rotate(-2deg); }
    50%  { transform: translate(0px, -90px) rotate(2deg); }
    62%  { transform: translate(150px, -85px) rotate(3deg); }
    80%  { transform: translate(400px, 6px) rotate(0deg); }
    100% { transform: translate(780px, 8px) rotate(0deg); }
  }
  @media (prefers-reduced-motion: reduce) {
    .horse path, .jumper { animation: none; }
    .horse path { stroke-dashoffset: 0; }
  }
</style>
</head>
<body>
  <main class="card">
    <div class="stage">
      <svg class="arena" viewBox="0 0 720 360" fill="none" role="img" aria-label="Animated outline of a horse running up and jumping over the domain name like a show jumper">
        <path d="M 250 344 H 470" stroke="#1c2a40" stroke-width="3" stroke-linecap="round"/>
        <g class="jumper">
          <g class="horse" stroke="#4da3ff" stroke-linecap="round" stroke-linejoin="round">
          <path class="body" pathLength="1" stroke-width="6" d="M 583.2 154.0 C 573.9 138.5 561.5 129.2 546.0 126.1 L 533.6 123.0 C 499.5 135.4 459.2 154.0 425.1 172.6 C 397.2 181.9 366.2 147.8 338.3 150.9 C 307.3 154.0 279.4 172.6 265.4 191.2 C 253.0 206.7 246.8 217.6 246.8 226.8 C 265.4 242.3 293.3 245.5 315.0 242.3 C 346.0 239.2 381.7 236.2 412.7 233.1 C 426.6 230.0 435.9 223.8 442.1 214.5 C 454.5 195.8 466.9 177.2 482.4 164.8 C 497.9 155.6 519.7 155.6 538.2 158.7 C 555.3 160.2 573.9 158.7 583.2 154.0 Z"/>
          <path class="ear" pathLength="1" stroke-width="6" d="M 530.5 124.5 L 538.2 99.8 L 549.1 119.9"/>
          <path class="mane" pathLength="1" stroke-width="6" d="M 524.3 129.2 C 490.2 143.2 459.2 161.8 431.3 177.2"/>
          <path class="tail" pathLength="1" stroke-width="6" d="M 245.3 216.0 C 217.4 225.3 186.4 243.9 164.7 268.7 C 155.4 278.0 146.1 287.3 136.8 293.5"/>
          <path class="tail" pathLength="1" stroke-width="6" d="M 251.5 228.4 C 229.8 240.8 205.0 259.4 186.4 281.1 C 178.6 290.4 170.9 298.2 163.1 304.4"/>
          <path class="leg1" pathLength="1" stroke-width="5" d="M 425.1 225.3 L 420.4 262.5 L 381.7 279.6 L 367.8 271.8"/>
          <path class="leg2" pathLength="1" stroke-width="5" d="M 440.6 228.4 L 442.1 265.6 L 408.0 287.3 L 395.6 279.6"/>
          <path class="leg3" pathLength="1" stroke-width="5" d="M 304.2 237.7 C 270.1 259.4 236.0 287.3 208.1 307.4 L 174.0 324.5 L 149.2 332.2"/>
          <path class="leg4" pathLength="1" stroke-width="5" d="M 319.7 240.8 C 291.8 265.6 265.4 293.5 239.1 313.7 L 205.0 330.7 L 183.3 340.0"/>
          </g>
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
