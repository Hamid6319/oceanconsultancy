<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
<link rel="stylesheet" href="clientslider.css">
</head>
<body>
<style>
.slider-outer {
  overflow: hidden;
  position: relative;
  padding: 30px 0;
  background: #071a4a;
}
.slider-outer::before,
.slider-outer::after {
  content: '';
  position: absolute;
  top: 0;
  height: 100%;
  width: 140px;
  z-index: 3;
  pointer-events: none;
}
.slider-outer::before { left: 0;  background: linear-gradient(to right, #071a4a, transparent); }
.slider-outer::after  { right: 0; background: linear-gradient(to left,  #071a4a, transparent); }

.slider-row {
  display: flex;
  flex-wrap: nowrap;
  align-items: center;
  gap: 20px;
  width: max-content;
  will-change: transform;
}

.logo-card {
  flex-shrink: 0;
  width: 170px;
  height: 90px;
  border-radius: 16px;
  border: 1.5px solid rgba(255, 255, 255, 0.12);
  background: rgba(255, 255, 255, 0.06);
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  padding: 14px 20px;
  transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s, background 0.3s;
}
.logo-card:hover {
  transform: translateY(-5px);
  background: rgba(255, 255, 255, 0.14);
  border-color: rgba(76, 142, 247, 0.6);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.3);
}

.logo-card img {
  max-width: 110px;
  max-height: 46px;
  width: auto;
  height: auto;
  object-fit: contain;
  filter: brightness(0) invert(1) opacity(0.5);
  transition: filter 0.3s, transform 0.3s;
}
.logo-card:hover img {
  filter: brightness(0) invert(1) opacity(1);
  transform: scale(1.07);
}

@media (max-width: 768px) {
  .logo-card { width: 130px; height: 70px; }
  .logo-card img { max-width: 80px; max-height: 34px; }
  .slider-outer::before,
  .slider-outer::after { width: 60px; }
}
</style>

<div class="slider-outer">
  <div class="slider-row" id="logoRow">

    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/google.svg" alt="Google">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/amazon.svg" alt="Amazon">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/microsoft.svg" alt="Microsoft">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/apple.svg" alt="Apple">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/netflix.svg" alt="Netflix">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/linkedin.svg" alt="LinkedIn">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/ibm.svg" alt="IBM">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/spotify.svg" alt="Spotify">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/salesforce.svg" alt="Salesforce">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/oracle.svg" alt="Oracle">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/intel.svg" alt="Intel">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/samsung.svg" alt="Samsung">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/tesla.svg" alt="Tesla">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/shopify.svg" alt="Shopify">
    </div>
    <div class="logo-card">
      <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/adobe.svg" alt="Adobe">
    </div>

  </div>
</div>

<script>
(function(){
  var row = document.getElementById('logoRow');
  var orig = row.innerHTML;
  row.innerHTML = orig + orig + orig;

  var x = 0, speed = 0.7, paused = false, third = 0;

  function calcW(){ third = row.scrollWidth / 3; }
  calcW();
  setTimeout(calcW, 600);
  window.addEventListener('load', calcW);

  function tick(){
    if(!paused){
      x -= speed;
      if(Math.abs(x) >= third) x = 0;
      row.style.transform = 'translateX('+x+'px)';
    }
    requestAnimationFrame(tick);
  }
  tick();

  row.addEventListener('mouseenter', function(){ paused = true; });
  row.addEventListener('mouseleave', function(){ paused = false; });
})();
</script>                                         
</body>
</html>