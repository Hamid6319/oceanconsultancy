<?php
session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocean Consultancy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* --- 1. Master Sequence Animation --- */
        <?php include("./index.css")?>

        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background: #000b1a; 
            /* Scrollbar shuru mein gayab rahegi */
            overflow: hidden; 
            font-family:'Plus Jakarta Sans',sans-serif !important;
        }

        /* Intro Container */
        #animation-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        /* Logo Box Animation */
        .logo-box {
            text-align: center;
            transform: translateX(-150vw); 
            animation: logoMove 7.5s cubic-bezier(0.8, 0, 0.2, 1) forwards;
        }

        @keyframes logoMove {
            0%   { transform: translateX(-150vw); opacity: 0; }
            20%  { transform: translateX(0); opacity: 1; }      /* Center Arrive */
            75%  { transform: translateX(0); opacity: 1; }      /* Stay in Center */
            100% { transform: translateX(150vw); opacity: 0; }    /* Exit Right */
        }

        /* Page Wrapper (Higher z-index) */
        #page-content-wrapper {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            min-height: 100vh;
            background: white;
            z-index: 2000; 
            transform: translateX(-100%);
            visibility: hidden;
            animation: pageSlideIn 7.5s cubic-bezier(0.8, 0, 0.2, 1) forwards;
        }

        @keyframes pageSlideIn {
            0%, 70% { transform: translateX(-100%); visibility: hidden; }
            71%     { visibility: visible; }
            100%    { transform: translateX(0); visibility: visible; }
        }

        /* Revisited State (No animation, scroll allowed) */
        .no-anim { background: white !important; overflow-y: auto !important; }
        .no-anim #animation-container { display: none !important; }
        .no-anim #page-content-wrapper { 
            transform: translateX(0) !important; 
            animation: none !important; 
            position: relative; 
            visibility: visible !important; 
        }

        .faq-question-Nested { display:flex; align-items:center; gap:20px; }
    </style>

       <script>
        // Check if already visited in this session to skip animation
        if (sessionStorage.getItem('visited') === 'true') {
            document.documentElement.classList.add('no-anim');
        }
    </script>
  
</head>
<body>

    <div id="animation-container">
        <video src="../video/water.mp4" autoplay muted loop style="position: absolute; top:0; left:0; width:100%; height:100%; object-fit: cover; z-index: -1;"></video>
        <div class="logo-box">
             <img src="../img/logo.png" alt="Logo" style="width:500px; border-radius:10px;">
           
        </div>
    </div>

    <div id="page-content-wrapper">
      <header>
    <nav class="navbar">
        <div class="nav-container"> 
            <div class="logo">
                <a href="#">Ocean Consultancy</a>
            </div>

            <button class="nav-toggle">
                <span></span>
            </button>

            <ul class="nav-links">
                <li>
                    <?php
                    if (isset($_SESSION['email']) || isset($_SESSION['email_company'])) {
                    ?>
                        <a href="./User-Pages/Services.php" class="hire-btn">
                            Hire Services
                        </a>
                    <?php
                    } else {
                    ?>
                        <a href="./Home.php" class="hire-btn">
                            Hire Services
                        </a>
                    <?php
                    }
                    ?>
                </li>
            </ul> 
        </div>
    </nav>
</header>
        
        <!-- <div class="slider">
            <div class="clouds"></div>
            <div class="slider-content">
                <div class="LeftArrowtext">
                    <button class="arrow left-arrow">&larr;</button>
                    <div class="text">Company Formation</div>
                </div>
                <button class="arrow right-arrow">&rarr;</button>
            </div>
            <div class="pagination">
                <span class="dot active" data-index="0"></span>
                <span class="dot" data-index="1"></span>
                <span class="dot" data-index="2"></span>
                <span class="dot" data-index="3"></span>
                <span class="dot" data-index="4"></span>
            </div>
        </div> -->


 
        <!-- Section content -->
        <!-- About Us Section -->
    <!-- Font Awesome CDN (add in <head> if not already added) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<section class="about-section">
    <div class="about-container">

        <div class="about-text">

            <!-- Heading -->
            <h2 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 20px;">
                About Ocean Consultancy
            </h2>

            <!-- Paragraph -->
            <p style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">
                At Ocean Consultancy, we specialize in providing high-quality, tailored solutions for businesses in various industries. Our mission is to help organizations navigate complex challenges with innovative strategies and professional services. With years of expertise in consulting, we guide our clients toward success with a focus on growth, efficiency, and sustainability. Whether you're a startup or a well-established company, our team is committed to delivering results that exceed expectations. Let us help you chart a course to success in an ever-evolving business landscape.
            </p>

            <!-- CONTACT ROW (Heading + Icons SAME ROW) -->
            <div style="
                margin-top: 18px;
                display: flex;
                align-items: center;
                gap: 18px;
                flex-wrap: wrap;
            ">

                <!-- Heading -->
                <h3 style="
                    margin: 0;
                    font-family: 'Plus Jakarta Sans', sans-serif;
                    font-weight: 600;
                    font-size: 16px;
                     color: #003366;I. Hey, Cortana. Yeah, yeah. Next song. Yeah. Play.
                ">
                    Connect With Us
                </h3>

                <!-- Icons -->
                <div style="
                    display: flex;
                    align-items: center;
                    gap: 14px;
                ">

                    <a href="https://www.linkedin.com/company/ocean-consult%E4%BA%BAncy/" target="_blank" style="color:#0A66C2; font-size:20px;">
                        <i class="fab fa-linkedin"></i>
                    </a>

                    <a href="https://www.facebook.com/people/Ocean-Consultancy/61563790850322/" target="_blank" style="color:#1877F2; font-size:20px;">
                        <i class="fab fa-facebook"></i>
                    </a>

                    <a href="https://www.instagram.com/ocean_consultancy?igsh=OXhjenloZGhsaTE0&utm_source=qr" target="_blank" style="color:#E4405F; font-size:20px;">
                        <i class="fab fa-instagram"></i>
                    </a>

                    <a href="https://api.whatsapp.com/send/?phone=923198879031" target="_blank" style="color:#25D366; font-size:20px;">
                        <i class="fab fa-whatsapp"></i>
                    </a>

                    <a href="mailto:director@oceanconsultancy.co" style="color:#333; font-size:20px;">
                        <i class="fas fa-envelope"></i>
                    </a>

                </div>

            </div>

        </div>

        <!-- Image -->
        <div class="about-image">
            <img src="https://images.pexels.com/photos/8171208/pexels-photo-8171208.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Ocean Consultancy Team" />
        </div>

    </div>
</section>



         <!-- Services Section -->
        <div class="ServicesHeading">
            <h2 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 20px;">Services</h2>
        </div>
        <div class="faq-section">
            <!-- Company Formation -->
            <div class="faq">
                <div class="faq-question">
                    <span>Company Formation</span>
                    <span class="faq-icon"><i class="fa-solid fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <ul>
                        <li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">Pakistan</li>
                        <li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">United States</li>
                        <li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">United Kingdom</li>
                        <li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">Dubai</li>
                    </ul>
                </div>
            </div>
        
            <!-- Advisory -->
            <div class="faq">
                <div class="faq-question">
                    <span>Advisory</span>
                    <span class="faq-icon"><i class="fa-solid fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"> Corporate Hierarchy | C suite Structure<br></li></ul>
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><span><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">Financial Advisory</li></span></ul>
                            <span class="faq-toggle" style="margin-left:54px"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer"><span><i class="fa-regular fa-star"></i></span> Financial Planning <br></div>
                    </div>
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><span><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">Tax Advisory</li></span></ul>
                            <span class="faq-toggle" style="margin-left:54px"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> Tax Exemption Guidance<br>
                            <span><i class="fa-regular fa-star"></i></span> Tax Notices<br>
                            <span><i class="fa-regular fa-star"></i></span> Tax Planning<br>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tax -->
            <div class="faq">
                <div class="faq-question">
                    <span style="color:#1e1e1e">Tax</span>
                    <span class="faq-icon"><i class="fa-solid fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <!-- Pakistan -->
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"><span>Pakistan</span></li></ul>
                            <span class="faq-toggle" style="margin-left:54px"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> NTN <br>
                            <span><i class="fa-regular fa-star"></i></span> Income Tax Return <br>
                            <span><i class="fa-regular fa-star"></i></span> Corporate Tax Return <br>
                            <span><i class="fa-regular fa-star"></i></span> Sales Tax Return <br>
                            <span><i class="fa-regular fa-star"></i></span> Withholding Tax Return
                        </div>
                    </div>
                    <!-- USA -->
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"> <span>USA</span> </li></ul>
                            <span class="faq-toggle" style="margin-left:80px"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"> Individual Income Tax Return (Form 1040) <br> </li></ul>
                            <div class="faq nested-faq">
                                <div class="faq-question-Nested">
                                    <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"> <span>Business Tax Return</span> </li></ul>
                                    <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
                                </div>
                                <div class="faq-answer">
                                    <span><i class="fa-regular fa-star"></i></span> Sole Proprietorship (Form 1040) <br>
                                    <span><i class="fa-regular fa-star"></i></span> Partnership (Form 1065) <br>
                                    <span><i class="fa-regular fa-star"></i></span> Corporation (Form 1120)
                                </div>
                            </div>
                            <div class="faq nested-faq">
                                <div class="faq-question-Nested">
                                    <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"> <span>Employment Tax</span></li></ul>
                                    <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
                                </div>
                                <div class="faq-answer">
                                    <span><i class="fa-regular fa-star"></i></span> Quarterly Federal Tax Return (Form 941) <br>
                                    <span><i class="fa-regular fa-star"></i></span> Employer's Annual Federal Unemployment Tax Return (Form 940) <br>
                                    <span><i class="fa-regular fa-star"></i></span> Wage and Tax Statement (Form W-2)
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- UK -->
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"> <span>United Kingdom</span> </li></ul>
                            <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> Income Tax Return <br>
                            <span><i class="fa-regular fa-star"></i></span> Corporate Tax Return <br>
                            <span><i class="fa-regular fa-star"></i></span> Value Added Tax Return <br>
                            <span><i class="fa-regular fa-star"></i></span> Capital Gain Tax Return <br>
                            <span><i class="fa-regular fa-star"></i></span> Payroll Tax
                        </div>
                    </div>
                </div>
            </div>

            <!-- Financial -->
            <div class="faq">
                <div class="faq-question">
                    <span>Financial</span>
                    <span class="faq-icon"><i class="fa-solid fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <ul>
                        <li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">Financial Advisory</li>
                        <li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">Financial Reporting</li>
                        <li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;">Financial Analysis</li>
                    </ul>
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"><span>Audit</span> </li></ul>
                            <span class="faq-toggle" ><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> Finance Audit <br>
                            <span><i class="fa-regular fa-star"></i></span> Tax Audit <br>
                            <span><i class="fa-regular fa-star"></i></span> Inventory Audit <br>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ERP -->
            <div class="faq">
                <div class="faq-question">
                    <span>ERP</span>
                    <span class="faq-icon"><i class="fa-solid fa-plus"></i></span>
                </div>
                <div class="faq-answer">
                    <div class="faq nested-faq">
                        <div class="faq-question-nested">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"> <span>Quick Books</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> Full Implementation<br>
                            <span><i class="fa-regular fa-star"></i></span> Book Keeping<br>
                            <span><i class="fa-regular fa-star"></i></span> VAT Recording<br>
                            <span><i class="fa-regular fa-star"></i></span> Accounts Preparation<br>
                            <span><i class="fa-regular fa-star"></i></span> Daily Transaction Recording
                        </div>
                    </div>
                    <div class="faq nested-faq">
                        <div class="faq-question-nested">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"><span>Oracle</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> Daily Support<br>
                            <span><i class="fa-regular fa-star"></i></span> Year End Closing<br>
                            <div class="faq nested-faq">
                                <div class="faq-question-nested">
                                    <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"><span>Standard Implementation</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
                                </div>
                                <div class="faq-answer">
                                    <span><i class="fa-regular fa-star"></i></span> Financial<br>
                                    <span><i class="fa-regular fa-star"></i></span> Inventory <br>
                                    <span><i class="fa-regular fa-star"></i></span> Procure To Pay | P2P<br>
                                    <span><i class="fa-regular fa-star"></i></span> Order to Cash | O2C<br>
                                    <span><i class="fa-regular fa-star"></i></span> Landed Cost Management<br>
                                    <span><i class="fa-regular fa-star"></i></span> Costing
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="faq nested-faq">
                        <div class="faq-question-nested">
                            <ul><li style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 500; font-size: 16px;"><span>Excel</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> Accounting<br>
                            <span><i class="fa-regular fa-star"></i></span> Daily Transaction Recording<br>
                            <span><i class="fa-regular fa-star"></i></span> Work Sheet Automation and Controls<br>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <br>


            <!-- Services Section -->
        <div class="ServicesHeading">
            <h2 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 20px;">Services Details</h2>
        </div>


        <br>
        <div class="Doors">
            <?php require('./Components/doorcomponet.php')?>
        </div>




         <!-- Clients Section -->
<div class="ServicesHeading">
    <h2 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 20px;">Our Trusted Clients</h2>
</div>

<br>
<div class="ClientSlider">
    <?php require('./Components/clientslider.php') ?>
</div>

<br>
<div class="ServicesHeading">
  <h2 style="font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 600; font-size: 20px;">Our Trusted Clients</h2>
</div>
<br>
<div>
<?php require('./Components/logoring.php') ?>
</div>


<?php require('./Components/footer.php') ?>




        <script>
            // Scrolling control Logic
            if (sessionStorage.getItem('visited') !== 'true') {
                setTimeout(() => {
                    sessionStorage.setItem('visited', 'true');
                    // 1. Intro container gayab karein
                    document.getElementById('animation-container').style.display = 'none';
                    // 2. White background karein
                    document.body.style.background = 'white';
                    // 3. Scrollbar enable karein
                    document.body.style.overflowY = 'auto';
                    document.documentElement.style.overflowY = 'auto';
                    // 4. Page wrapper ko normal flow mein layein
                    document.getElementById('page-content-wrapper').style.position = 'relative';
                }, 7500); // Matching animation time
            } else {
                // Agar pehle visit kar chuka hai
                document.body.style.overflowY = 'auto';
                document.documentElement.style.overflowY = 'auto';
            }

        


              // --- 2. Original FAQ Script ---
            document.querySelectorAll('.faq-question').forEach(question => {
                question.addEventListener('click', () => {
                    const faq = question.closest('.faq');
                    const answer = faq.querySelector('.faq-answer');
                    const icon = question.querySelector('.faq-icon');
                    const isOpen = answer.style.display === 'block';

                    const parent = faq.parentElement;
                    parent.querySelectorAll(':scope > .faq > .faq-answer').forEach(otherAnswer => {
                        if (otherAnswer !== answer) otherAnswer.style.display = 'none';
                    });
                    parent.querySelectorAll(':scope > .faq > .faq-question > .faq-icon').forEach(otherIcon => {
                        if (otherIcon !== icon) {
                            otherIcon.classList.remove('open');
                            otherIcon.innerHTML = '<i class="fa-solid fa-plus"></i>';
                        }
                    });

                    if (!isOpen) {
                        answer.style.display = 'block';
                        icon.classList.add('open');
                        icon.innerHTML = '<i class="fa-solid fa-xmark"></i>';
                    } else {
                        answer.style.display = 'none';
                        icon.classList.remove('open');
                        icon.innerHTML = '<i class="fa-solid fa-plus"></i>';
                    }
                });
            });

            document.querySelectorAll('.faq-toggle').forEach(toggle => {
              toggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const faq = toggle.closest('.faq');
                const answer = faq.querySelector(':scope > .faq-answer');
                const isOpen = answer.style.display === 'block';

                const parent = faq.parentElement;
                parent.querySelectorAll(':scope > .faq > .faq-answer').forEach(otherAnswer => {
                  if (otherAnswer !== answer) otherAnswer.style.display = 'none';
                });

                if (!isOpen) {
                  answer.style.display = 'block';
                  toggle.classList.add('open');
                } else {
                  answer.style.display = 'none';
                  toggle.classList.remove('open');
                }
              });
            });

        </script>

        
         <!-- --- ALL JAVASCRIPT --- -->
        <script src="index.js" defer></script>
    </div>
</body>
</html>