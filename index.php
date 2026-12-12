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
    animation: draw 2.2s ease forwards;
  }
  @keyframes draw { to { stroke-dashoffset: 0; } }
  .jumper {
    transform-box: fill-box;
    transform-origin: center;
    animation: jump 4.2s cubic-bezier(0.4, 0, 0.6, 1) 2.4s infinite backwards;
  }
  @keyframes jump {
    0%   { transform: translate(-790px, 30px) rotate(0deg); }
    15%  { transform: translate(-560px, 18px) rotate(-4deg); }
    30%  { transform: translate(-250px, -105px) rotate(0deg); }
    45%  { transform: translate(0px, -125px) rotate(2deg); }
    60%  { transform: translate(250px, -105px) rotate(5deg); }
    78%  { transform: translate(560px, 16px) rotate(0deg); }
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
      <svg class="arena" viewBox="0 0 720 360" fill="none" role="img" aria-label="Animated outline of a horse jumping over the domain name like a show jumper">
        <path d="M 250 332 H 470" stroke="#1c2a40" stroke-width="3" stroke-linecap="round"/>
        <g class="jumper">
          <path class="horse" pathLength="1" stroke="#4da3ff" stroke-width="7" stroke-linejoin="round" d="M 578.9 102.8 L 579.0 116.9 L 578.8 129.4 L 578.3 140.4 L 577.5 149.8 L 576.4 157.6 L 575.0 163.8 L 573.3 168.5 L 571.3 171.6 L 569.0 173.1 L 566.5 173.9 L 563.9 173.9 L 561.0 173.2 L 558.0 171.8 L 554.8 169.6 L 551.5 166.7 L 547.9 163.0 L 544.2 158.6 L 540.4 154.8 L 536.6 151.8 L 532.8 149.4 L 528.9 147.6 L 525.1 146.6 L 521.2 146.2 L 517.2 146.6 L 513.3 147.5 L 509.7 149.5 L 506.4 152.3 L 503.5 156.0 L 501.0 160.7 L 498.9 166.2 L 497.1 172.7 L 495.6 180.1 L 494.6 188.4 L 494.3 195.8 L 494.7 202.2 L 496.0 207.6 L 497.9 212.1 L 500.7 215.7 L 504.2 218.3 L 508.5 219.9 L 513.5 220.6 L 518.0 221.5 L 522.0 222.7 L 525.6 224.2 L 528.6 225.9 L 531.1 227.9 L 533.1 230.1 L 534.6 232.6 L 535.6 235.3 L 536.1 238.3 L 536.3 241.3 L 536.1 244.6 L 535.4 248.0 L 534.4 251.6 L 532.9 255.4 L 531.0 259.4 L 528.7 263.5 L 526.1 267.5 L 523.1 271.4 L 519.7 275.3 L 516.0 279.1 L 511.9 282.8 L 507.4 286.4 L 502.6 289.9 L 497.4 293.3 L 492.6 296.2 L 488.3 298.5 L 484.4 300.2 L 481.0 301.3 L 477.9 301.9 L 475.3 301.9 L 473.1 301.3 L 471.4 300.2 L 469.5 299.8 L 467.4 300.0 L 465.2 301.0 L 462.8 302.8 L 460.3 305.2 L 457.6 308.3 L 454.8 312.2 L 451.8 316.8 L 448.7 320.7 L 445.5 323.9 L 442.1 326.4 L 438.5 328.3 L 434.8 329.5 L 431.0 330.0 L 427.0 329.8 L 422.9 329.0 L 419.3 328.0 L 416.1 326.9 L 413.5 325.6 L 411.3 324.1 L 409.6 322.5 L 408.4 320.8 L 407.7 318.9 L 407.5 316.8 L 407.6 314.9 L 408.2 313.2 L 409.1 311.6 L 410.4 310.2 L 412.1 308.9 L 414.1 307.9 L 416.6 306.9 L 419.4 306.2 L 421.9 304.9 L 424.2 303.2 L 426.2 301.1 L 427.9 298.4 L 429.3 295.3 L 430.5 291.8 L 431.4 287.8 L 432.0 283.3 L 432.7 279.6 L 433.6 276.7 L 434.7 274.6 L 435.9 273.3 L 437.2 272.8 L 438.7 273.1 L 440.3 274.2 L 442.0 276.1 L 443.8 277.5 L 445.7 278.5 L 447.6 279.1 L 449.5 279.1 L 451.5 278.8 L 453.5 277.9 L 455.6 276.6 L 457.8 274.9 L 459.4 273.1 L 460.7 271.4 L 461.4 269.6 L 461.7 267.9 L 461.6 266.1 L 461.0 264.3 L 459.9 262.6 L 458.4 260.8 L 456.0 259.6 L 452.7 258.8 L 448.5 258.6 L 443.5 258.9 L 437.6 259.6 L 430.8 260.9 L 423.1 262.7 L 414.6 265.0 L 407.2 267.9 L 400.8 271.3 L 395.5 275.3 L 391.3 280.0 L 388.2 285.2 L 386.2 290.9 L 385.3 297.3 L 385.4 304.2 L 383.6 310.2 L 379.8 315.3 L 374.0 319.4 L 366.2 322.6 L 356.4 324.9 L 344.7 326.2 L 331.0 326.6 L 315.3 326.1 L 301.3 325.0 L 289.1 323.4 L 278.6 321.2 L 269.8 318.4 L 262.8 315.1 L 257.5 311.3 L 253.9 306.9 L 252.1 301.9 L 249.8 297.5 L 247.2 293.5 L 244.1 290.1 L 240.6 287.2 L 236.8 284.7 L 232.5 282.8 L 227.8 281.4 L 222.7 280.5 L 218.1 278.8 L 214.1 276.4 L 210.6 273.3 L 207.6 269.5 L 205.1 264.9 L 203.2 259.6 L 201.9 253.5 L 201.0 246.7 L 199.2 241.6 L 196.3 238.0 L 192.3 236.0 L 187.4 235.7 L 181.4 237.0 L 174.4 239.8 L 166.3 244.3 L 157.3 250.4 L 150.2 254.6 L 145.1 256.9 L 142.0 257.2 L 141.0 255.6 L 141.9 252.1 L 144.9 246.6 L 149.8 239.2 L 156.7 229.9 L 164.7 221.4 L 173.8 213.6 L 183.9 206.6 L 195.2 200.3 L 207.4 194.9 L 220.8 190.1 L 235.2 186.2 L 250.7 183.0 L 264.5 179.7 L 276.7 176.3 L 287.2 172.8 L 296.1 169.3 L 303.3 165.7 L 308.9 161.9 L 312.8 158.1 L 315.1 154.3 L 317.8 151.0 L 320.7 148.2 L 324.1 146.1 L 327.8 144.5 L 331.8 143.5 L 336.2 143.1 L 341.0 143.3 L 346.1 144.1 L 350.4 143.9 L 353.8 142.7 L 356.3 140.6 L 358.1 137.6 L 358.9 133.6 L 358.9 128.6 L 358.1 122.7 L 356.4 115.9 L 356.1 108.4 L 357.2 100.3 L 359.6 91.7 L 363.4 82.4 L 368.6 72.6 L 375.2 62.1 L 383.1 51.0 L 392.4 39.4 L 401.1 29.4 L 409.2 21.1 L 416.6 14.5 L 423.4 9.7 L 429.6 6.5 L 435.2 5.0 L 440.2 5.2 L 444.5 7.1 L 448.1 9.2 L 450.8 11.5 L 452.8 13.9 L 453.9 16.6 L 454.3 19.4 L 453.8 22.4 L 452.5 25.5 L 450.5 28.9 L 448.8 32.6 L 447.6 36.8 L 446.8 41.4 L 446.4 46.4 L 446.5 51.8 L 446.9 57.6 L 447.8 63.8 L 449.1 70.5 L 450.5 76.2 L 452.0 81.0 L 453.6 84.9 L 455.2 87.9 L 457.0 90.1 L 458.9 91.3 L 460.8 91.6 L 462.9 90.9 L 464.5 90.0 L 465.7 88.7 L 466.5 87.1 L 466.8 85.1 L 466.8 82.7 L 466.2 80.1 L 465.3 77.1 L 463.9 73.7 L 463.0 70.8 L 462.5 68.4 L 462.5 66.5 L 462.9 65.1 L 463.8 64.1 L 465.1 63.6 L 466.9 63.6 L 469.1 64.0 L 471.1 64.8 L 472.8 65.7 L 474.3 67.0 L 475.5 68.5 L 476.6 70.3 L 477.3 72.4 L 477.9 74.7 L 478.2 77.3 L 479.4 79.2 L 481.4 80.4 L 484.3 80.9 L 488.1 80.7 L 492.7 79.8 L 498.2 78.2 L 504.6 76.0 L 511.9 73.0 L 518.3 70.1 L 524.0 67.2 L 528.8 64.4 L 532.9 61.6 L 536.2 58.8 L 538.7 56.1 L 540.4 53.5 L 541.3 50.9 L 542.4 49.0 L 543.6 47.7 L 545.0 47.1 L 546.6 47.2 L 548.3 48.0 L 550.2 49.4 L 552.3 51.4 L 554.5 54.2 L 556.7 56.4 L 558.8 58.2 L 561.0 59.4 L 563.1 60.1 L 565.2 60.3 L 567.3 60.1 L 569.4 59.3 L 571.5 58.0 L 573.3 58.6 L 574.8 61.2 L 576.2 65.6 L 577.2 72.0 L 578.0 80.4 L 578.6 90.6 Z"/>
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
