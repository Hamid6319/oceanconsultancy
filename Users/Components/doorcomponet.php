<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doors</title>
    <style>
        <?php include "Doors.css" ?>
    </style>
</head>
<body>

<div class="MainDiv">
  <!-- Door 1 -->
  <div class="door-wrapper">
    <div class="door-heading-label">Company Formation</div>
    <div class="arrow-connector">
      <div class="arrow-line"></div>
      <div class="arrow-head"></div>
    </div>
    <div class="service-door" onclick="toggleDoor(this)">
      <div class="left-door"></div>
      <div class="right-door"></div>
      <div class="service-content">
        <div style="display:flex;justify-content:center;align-items:center">
          <span class="service-number">01</span>
        </div>
        <h2>Company Formation</h2>
        <p>We simplify the process of starting a new business, from small startups to large corporations.
        Our team provides clear guidance at every step and helps entrepreneurs turn their vision into reality.</p>
      </div>
    </div>
  </div>

  <!-- Door 2 -->
  <div class="door-wrapper">
    <div class="door-heading-label">Advisory</div>
    <div class="arrow-connector">
      <div class="arrow-line"></div>
      <div class="arrow-head"></div>
    </div>
    <div class="service-door" onclick="toggleDoor(this)">
      <div class="left-door"></div>
      <div class="right-door"></div>
      <div class="service-content">
        <div style="display:flex;justify-content:center;align-items:center">
          <span class="service-number">02</span>
        </div>
        <h2>Advisory</h2>
        <p>Our advisory services help businesses handle challenges, find new opportunities, reduce risks,
        and build strong long-term growth strategies.</p>
      </div>
    </div>
  </div>

  <!-- Door 3 -->
  <div class="door-wrapper">
    <div class="door-heading-label">Accounting</div>
    <div class="arrow-connector">
      <div class="arrow-line"></div>
      <div class="arrow-head"></div>
    </div>
    <div class="service-door" onclick="toggleDoor(this)">
      <div class="left-door"></div>
      <div class="right-door"></div>
      <div class="service-content">
        <div style="display:flex;justify-content:center;align-items:center">
          <span class="service-number">03</span>
        </div>
        <h2>Accounting</h2>
        <p>We provide complete accounting support to manage financial records, improve reporting,
        streamline processes, and support better business decisions.</p>
      </div>
    </div>
  </div>


  <!-- Door 4 -->
  <div class="door-wrapper">
    <div class="door-heading-label">Taxation</div>
    <div class="arrow-connector">
      <div class="arrow-line"></div>
      <div class="arrow-head"></div>
    </div>
    <div class="service-door" onclick="toggleDoor(this)">
      <div class="left-door"></div>
      <div class="right-door"></div>
      <div class="service-content">
        <div style="display:flex;justify-content:center;align-items:center">
          <span class="service-number">04</span>
        </div>
        <h2>Taxation</h2>
        <p>We help businesses stay compliant with tax regulations while improving tax planning,
        savings, and overall financial efficiency.</p>
      </div>
    </div>
  </div>

  <!-- Door 5 -->
  <div class="door-wrapper">
    <div class="door-heading-label">Audit</div>
    <div class="arrow-connector">
      <div class="arrow-line"></div>
      <div class="arrow-head"></div>
    </div>
    <div class="service-door" onclick="toggleDoor(this)">
      <div class="left-door"></div>
      <div class="right-door"></div>
      <div class="service-content">
        <div style="display:flex;justify-content:center;align-items:center">
          <span class="service-number">05</span>
        </div>
        <h2>Audit</h2>
        <p>Our audit services provide confidence in financial statements, business operations,
        internal controls, and overall reporting accuracy.</p>
      </div>
    </div>
  </div>

  <!-- Door 6 -->
  <div class="door-wrapper">
    <div class="door-heading-label">ERP / Accounting Software</div>
    <div class="arrow-connector">
      <div class="arrow-line"></div>
      <div class="arrow-head"></div>
    </div>
    <div class="service-door" onclick="toggleDoor(this)">
      <div class="left-door"></div>
      <div class="right-door"></div>
      <div class="service-content">
        <div style="display:flex;justify-content:center;align-items:center">
          <span class="service-number">06</span>
        </div>
        <h2>ERP/Accounting Software</h2>
        <p>We provide organizations with ERP consultation, installation support, process optimization,
        and post-implementation guidance. In order to improve operational effectiveness,
        fortify internal controls, and facilitate well-informed decision-making and reporting.</p>
      </div>
    </div>
  </div>

</div>

<script>
  function toggleDoor(door) {
    door.classList.toggle("open");
  }
</script>

<br><br>
</body>
</html> 