<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<style>
.ring-section {
  background: #071a4a;
  padding: 60px 20px 50px;
  display: flex;
  flex-direction: column;
  align-items: center;
  overflow: hidden;
}
.ring-scene {
  width: min(900px, 95vw);
  height: 200px;
  position: relative;
  perspective: 1000px;
}
.ring-belt {
  width: 100%;
  height: 100%;
  position: relative;
  transform-style: preserve-3d;
  /* ✅ CSS animation hata di — JS se rotate hoga */
}
.logo-slot {
  position: absolute;
  width: 155px;
  height: 82px;
  left: 50%;
  top: 50%;
  margin-left: -77px;
  margin-top: -41px;
  border-radius: 14px;
  border: 1.5px solid rgba(255,255,255,0.12);
  background: rgba(255,255,255,0.06);
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 12px 18px;
  box-sizing: border-box;
}
.logo-slot img {
  max-width: 95px;
  max-height: 40px;
  width: auto;
  height: auto;
  object-fit: contain;
  filter: brightness(0) invert(1) opacity(0.9);
  pointer-events: none;
}
.ellipse-shadow {
  width: min(700px, 80vw);
  height: 28px;
  border-radius: 50%;
  background: rgba(0,0,0,0.3);
  filter: blur(10px);
  margin-top: 12px;
}
@media (max-width: 768px) {
  .ring-scene { height: 150px; }
  .logo-slot { width: 110px; height: 62px; margin-left: -55px; margin-top: -31px; }
  .logo-slot img { max-width: 70px; max-height: 30px; }
}
</style>
</head>
<body>

<div class="ring-section">
  <div class="ring-scene">
    <div class="ring-belt" id="ringBelt"></div>
  </div>
  <div class="ellipse-shadow"></div>
</div>

<script>
const logos = [
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/google.svg',     alt: 'Google' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/amazon.svg',     alt: 'Amazon' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/microsoft.svg',  alt: 'Microsoft' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/apple.svg',      alt: 'Apple' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/netflix.svg',    alt: 'Netflix' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/linkedin.svg',   alt: 'LinkedIn' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/ibm.svg',        alt: 'IBM' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/spotify.svg',    alt: 'Spotify' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/salesforce.svg', alt: 'Salesforce' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/oracle.svg',     alt: 'Oracle' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/intel.svg',      alt: 'Intel' },
  { src: 'https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/samsung.svg',    alt: 'Samsung' },
];

(function() {
  const belt   = document.getElementById('ringBelt');
  const count  = logos.length;
  const radius = 400;
  const slots  = [];
  let   beltAngle = 0;
  let   paused = false;
  const speed  = 0.35;

  logos.forEach(function(logo, i) {
    const baseAngle = (360 / count) * i;
    const slot = document.createElement('div');
    slot.className = 'logo-slot';
    slot.style.transform = 'rotateY(' + baseAngle + 'deg) translateZ(' + radius + 'px)';
    const img = document.createElement('img');
    img.src = logo.src;
    img.alt = logo.alt;
    slot.appendChild(img);
    belt.appendChild(slot);
    slots.push({ el: slot, baseAngle: baseAngle });
  });

  belt.addEventListener('mouseenter', function() { paused = true; });
  belt.addEventListener('mouseleave', function() { paused = false; });

  function tick() {
    if (!paused) beltAngle = (beltAngle + speed) % 360;

    belt.style.transform = 'rotateY(' + beltAngle + 'deg)';

    slots.forEach(function(item) {
      var worldAngle = ((item.baseAngle + beltAngle) % 360 + 360) % 360;
      var cosVal     = Math.cos(worldAngle * Math.PI / 180);
      item.el.style.opacity = (0.2 + 0.8 * ((cosVal + 1) / 2)).toFixed(3);
    });

    requestAnimationFrame(tick);
  }

  tick();
})();
</script>

</body>
</html>