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
  .stage .domain { position: absolute; left: 0; right: 0; bottom: 24px; }
  .arena { display: block; width: min(80vw, 440px); margin: 0 auto; overflow: hidden; }
  .horse {
    stroke-dasharray: 1;
    stroke-dashoffset: 1;
    animation: draw 2s ease forwards;
  }
  @keyframes draw { to { stroke-dashoffset: 0; } }
  .jumper {
    transform-box: fill-box;
    transform-origin: center;
    animation: jump 4s cubic-bezier(0.4, 0, 0.6, 1) 2.2s infinite backwards;
  }
  @keyframes jump {
    0%   { transform: translate(-790px, 30px) rotate(0deg); }
    18%  { transform: translate(-140px, 14px) rotate(-5deg); }
    42%  { transform: translate(0px, -92px) rotate(2deg); }
    66%  { transform: translate(150px, 12px) rotate(7deg); }
    84%  { transform: translate(430px, 24px) rotate(0deg); }
    100% { transform: translate(830px, 30px) rotate(0deg); }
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
      <svg class="arena" viewBox="0 0 720 360" fill="none" role="img" aria-label="Animated outline of a horse and rider jumping over the domain name like a show jumper">
        <path d="M 250 332 H 470" stroke="#1c2a40" stroke-width="3" stroke-linecap="round"/>
        <g class="jumper">
          <path class="horse" pathLength="1" stroke="#4da3ff" stroke-width="5.5" stroke-linejoin="round" d="M 145.3 107.2 L 145.2 121.0 L 145.4 133.3 L 145.9 144.0 L 146.7 153.3 L 147.8 160.9 L 149.2 167.0 L 150.8 171.6 L 152.8 174.7 L 155.0 176.1 L 157.5 176.9 L 160.1 177.0 L 162.8 176.3 L 165.8 174.8 L 168.9 172.7 L 172.2 169.8 L 175.7 166.2 L 179.4 161.9 L 183.1 158.2 L 186.8 155.2 L 190.5 152.8 L 194.3 151.2 L 198.1 150.1 L 201.9 149.8 L 205.8 150.1 L 209.7 151.1 L 213.2 152.9 L 216.4 155.7 L 219.2 159.4 L 221.7 163.9 L 223.8 169.4 L 225.6 175.7 L 227.0 183.0 L 228.0 191.1 L 228.3 198.4 L 227.9 204.6 L 226.7 210.0 L 224.7 214.4 L 222.0 217.9 L 218.6 220.4 L 214.4 222.0 L 209.5 222.7 L 205.0 223.6 L 201.1 224.8 L 197.6 226.2 L 194.7 227.9 L 192.2 229.8 L 190.3 232.0 L 188.8 234.5 L 187.8 237.2 L 187.3 240.0 L 187.1 243.1 L 187.3 246.2 L 188.0 249.6 L 189.0 253.1 L 190.4 256.8 L 192.3 260.7 L 194.5 264.8 L 197.1 268.7 L 200.1 272.6 L 203.4 276.4 L 207.0 280.1 L 211.1 283.7 L 215.4 287.2 L 220.2 290.7 L 225.2 294.0 L 229.9 296.8 L 234.2 299.1 L 238.0 300.8 L 241.4 301.9 L 244.4 302.4 L 246.9 302.4 L 249.1 301.9 L 250.8 300.8 L 252.6 300.3 L 254.7 300.6 L 256.8 301.6 L 259.2 303.3 L 261.6 305.7 L 264.2 308.7 L 267.0 312.5 L 269.9 317.0 L 273.0 320.8 L 276.2 324.0 L 279.5 326.5 L 283.0 328.3 L 286.6 329.5 L 290.4 330.0 L 294.3 329.8 L 298.3 329.0 L 301.9 328.0 L 304.9 326.9 L 307.5 325.7 L 309.7 324.2 L 311.3 322.7 L 312.5 320.9 L 313.2 319.1 L 313.4 317.1 L 313.3 315.2 L 312.8 313.5 L 311.9 312.0 L 310.6 310.6 L 309.0 309.3 L 306.9 308.3 L 304.5 307.4 L 301.8 306.6 L 299.3 305.4 L 297.1 303.8 L 295.1 301.6 L 293.4 299.1 L 292.0 296.0 L 290.9 292.5 L 290.0 288.6 L 289.4 284.2 L 288.7 280.5 L 287.8 277.7 L 286.8 275.6 L 285.6 274.4 L 284.3 273.9 L 282.9 274.2 L 281.3 275.3 L 279.6 277.1 L 277.8 278.5 L 276.0 279.5 L 274.1 280.0 L 272.2 280.1 L 270.3 279.7 L 268.3 278.9 L 266.2 277.7 L 264.1 275.9 L 262.5 274.2 L 261.3 272.5 L 260.5 270.8 L 260.2 269.1 L 260.4 267.3 L 261.0 265.6 L 262.0 263.9 L 263.5 262.2 L 265.9 260.9 L 269.1 260.2 L 273.2 260.0 L 278.1 260.2 L 283.9 261.0 L 290.6 262.3 L 298.1 264.0 L 306.4 266.2 L 313.8 269.1 L 320.0 272.4 L 325.2 276.4 L 329.3 280.9 L 332.3 286.0 L 334.3 291.7 L 335.2 297.9 L 335.1 304.7 L 336.9 310.6 L 340.6 315.6 L 346.3 319.6 L 353.9 322.8 L 363.5 325.0 L 375.0 326.3 L 388.5 326.7 L 403.9 326.2 L 417.6 325.1 L 429.6 323.5 L 439.9 321.4 L 448.5 318.7 L 455.4 315.4 L 460.6 311.7 L 464.1 307.3 L 465.9 302.5 L 468.1 298.1 L 470.7 294.2 L 473.7 290.9 L 477.1 288.0 L 480.9 285.6 L 485.1 283.7 L 489.7 282.3 L 494.7 281.4 L 499.2 279.8 L 503.1 277.5 L 506.6 274.4 L 509.5 270.6 L 511.9 266.1 L 513.7 260.9 L 515.1 255.0 L 515.9 248.3 L 517.7 243.3 L 520.6 239.8 L 524.4 237.9 L 529.3 237.5 L 535.2 238.8 L 542.0 241.6 L 549.9 246.0 L 558.8 252.0 L 565.8 256.1 L 570.7 258.3 L 573.8 258.6 L 574.8 257.0 L 573.9 253.6 L 571.0 248.2 L 566.2 241.0 L 559.4 231.9 L 551.5 223.5 L 542.6 215.9 L 532.7 209.0 L 521.7 202.8 L 509.6 197.5 L 496.6 192.8 L 482.4 188.9 L 467.2 185.8 L 453.7 182.6 L 441.7 179.3 L 431.4 175.9 L 422.7 172.4 L 415.6 168.8 L 410.1 165.2 L 406.3 161.5 L 404.0 157.6 L 401.4 154.4 L 398.5 151.7 L 395.2 149.6 L 391.6 148.1 L 387.6 147.1 L 383.3 146.7 L 378.6 146.9 L 373.6 147.7 L 369.5 147.8 L 366.3 147.4 L 364.0 146.4 L 362.7 144.9 L 362.2 142.7 L 362.6 140.0 L 363.9 136.7 L 366.2 132.8 L 368.1 129.0 L 369.6 125.4 L 370.8 121.9 L 371.6 118.5 L 372.1 115.3 L 372.2 112.2 L 371.9 109.2 L 371.3 106.4 L 369.9 103.0 L 367.6 99.1 L 364.4 94.6 L 360.4 89.5 L 355.6 83.9 L 349.9 77.8 L 343.3 71.1 L 335.9 63.8 L 329.3 56.9 L 323.3 50.5 L 318.0 44.3 L 313.4 38.6 L 309.6 33.3 L 306.4 28.3 L 304.0 23.8 L 302.3 19.6 L 300.3 16.1 L 297.9 13.5 L 295.2 11.6 L 292.2 10.4 L 288.9 10.0 L 285.3 10.4 L 281.4 11.5 L 277.1 13.3 L 273.6 15.4 L 270.9 17.6 L 269.0 20.0 L 267.9 22.6 L 267.6 25.3 L 268.0 28.3 L 269.2 31.4 L 271.3 34.7 L 272.9 38.4 L 274.1 42.5 L 274.9 47.0 L 275.2 51.9 L 275.2 57.2 L 274.7 62.9 L 273.9 69.0 L 272.6 75.5 L 271.2 81.1 L 269.8 85.8 L 268.2 89.7 L 266.6 92.6 L 264.9 94.7 L 263.0 95.9 L 261.1 96.1 L 259.1 95.5 L 257.5 94.6 L 256.3 93.3 L 255.5 91.7 L 255.2 89.8 L 255.3 87.5 L 255.8 84.9 L 256.7 81.9 L 258.1 78.6 L 259.0 75.8 L 259.4 73.5 L 259.5 71.6 L 259.1 70.2 L 258.2 69.2 L 256.9 68.7 L 255.2 68.7 L 253.0 69.2 L 251.1 69.9 L 249.4 70.8 L 247.9 72.1 L 246.7 73.6 L 245.7 75.3 L 244.9 77.3 L 244.4 79.6 L 244.1 82.2 L 242.9 84.0 L 240.9 85.2 L 238.1 85.7 L 234.4 85.5 L 229.8 84.6 L 224.4 83.1 L 218.2 80.9 L 211.1 77.9 L 204.7 75.1 L 199.2 72.2 L 194.4 69.5 L 190.4 66.7 L 187.2 64.1 L 184.7 61.4 L 183.1 58.8 L 182.2 56.3 L 181.1 54.4 L 179.9 53.2 L 178.5 52.6 L 177.0 52.7 L 175.3 53.4 L 173.5 54.8 L 171.4 56.8 L 169.3 59.5 L 167.1 61.7 L 165.0 63.4 L 162.9 64.6 L 160.8 65.3 L 158.7 65.5 L 156.7 65.3 L 154.6 64.5 L 152.6 63.2 L 150.8 63.8 L 149.3 66.3 L 148.0 70.7 L 147.0 77.0 L 146.2 85.2 L 145.6 95.2 Z"/>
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
