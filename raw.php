<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ocean Consultancy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&display=swap" rel="stylesheet">
    <style>
        /* --- 1. Animation & Anti-Jerk CSS --- */
         <?php include("./index.css")?>

        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #000b1a, #001a33); /* Thoda dark background taaki dots nazar aayein */
            overflow-x: hidden;
        }

        #animation-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 2000;
            pointer-events: none;
            background: linear-gradient(135deg, #000b1a, #001a33); /* Dark Virtuo theme background */
        }

        /* Dotted Canvas Style */
        #particleCanvas {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .logo-box {
            position: absolute;
            left: -50%;
            transform: translate(-50%, -50%);
            text-align: center;
            animation: logoSequence 8s cubic-bezier(0.19, 1, 0.22, 1) forwards;
        }

        /* --- 2. Page Content Wrapper (Slide Logic) --- */
        #page-content-wrapper {
            position: absolute;
            top: 0;
            left: -100%; /* Shuru mein bahar */
            width: 100%;
            min-height: 100vh;
            background: white;
            z-index: 1000;
            box-shadow: 10px 0 50px rgba(0,0,0,0.3);
            
            /* In properties se about section ki image bahar nazar nahi aayegi */
            overflow: hidden; 
            visibility: hidden; 
            
            animation: pageSlideIn 8s cubic-bezier(0.19, 1, 0.22, 1) forwards;
        }

        @keyframes logoSequence {
            0% { left: -50%; top: 50%; }
            15% { left: 50%; top: 50%; } 
            65% { left: 50%; top: 50%; } 
            100% { left: 150%; top: 50%; } 
        }

        @keyframes pageSlideIn {
            0% { left: -100%; visibility: hidden; }
            64% { left: -100%; visibility: hidden; } 
            65% { left: -100%; visibility: visible; } /* 5 sec baad slide shuru hote hi dikhega */
            100% { left: 0%; visibility: visible; }
        }

        /* --- 3. Refresh State (No Animation) --- */
        .no-anim #animation-container { display: none !important; }
        .no-anim #page-content-wrapper { 
            left: 0 !important; 
            animation: none !important; 
            position: relative; 
            visibility: visible !important; 
            overflow: visible !important; 
        }
        .no-anim { background: white !important; }

        /* --- 4. Your Original CSS --- */
        <?php include("./index.css")?>
        .faq-question-Nested {
            display:flex;
            align-items:center;
            gap:20px;
        }
    </style>
    <script>
        // Check if already visited in this session to skip animation
        if (sessionStorage.getItem('visited') === 'true') {
            document.documentElement.classList.add('no-anim');
        }
    </script>
</head>
<body>

    <!-- Intro Animation Layer -->
    <div id="animation-container">
        <!-- Virtuo Dotted Particles Canvas -->
        <canvas id="particleCanvas"></canvas>
        
        <div class="logo-box">
             <!-- Check your logo path here -->
             <img src="../img/logo.jpeg" alt="Logo" style="width:200px; border-radius:10px;">
             <h1 style="font-family: 'Montserrat'; color: white; margin-top:15px; font-weight:900;">OCEAN CONSULTANCY</h1>
        </div>
    </div>

    <!-- Main Page Content (Starting from here - No code removed) -->
    <div id="page-content-wrapper">
        <header>
            <nav class="navbar">
                <div class="logo">
                    <a href="#">Ocean Consultancy</a>
                </div>
                <button class="nav-toggle" aria-label="Toggle navigation">
                    <span></span>
                </button>
                <ul class="nav-links">
                    <li><a href="./Home.php" class="hire-btn">Hire Services</a></li>
                </ul>
            </nav>
        </header>
        
        <div class="slider">
            <div class="clouds"></div>
            <div class="slider-content">
                <div class="LeftArrowtext">
                    <button class="arrow left-arrow">&larr;</button>
                    <div class="text">Company Formation</div>
                </div>
                <button class="arrow right-arrow">&rarr;</button>
            </div>
            <div class="pagination">
                <span class="dot active" data-index="0"><span class="loading-circle"></span></span>
                <span class="dot" data-index="1"><span class="loading-circle"></span></span>
                <span class="dot" data-index="2"><span class="loading-circle"></span></span>
                <span class="dot" data-index="3"><span class="loading-circle"></span></span>
                <span class="dot" data-index="4"><span class="loading-circle"></span></span>
            </div>
        </div>
        <br>

        <!-- About Us Section -->
        <section class="about-section">
            <div class="about-container">
                <div class="about-text">
                    <h2>About Ocean Consultancy</h2>
                    <p>At Ocean Consultancy, we specialize in providing high-quality, tailored solutions for businesses in various industries. Our mission is to help organizations navigate complex challenges with innovative strategies and professional services. With years of expertise in consulting, we guide our clients toward success with a focus on growth, efficiency, and sustainability. Whether you're a startup or a well-established company, our team is committed to delivering results that exceed expectations. Let us help you chart a course to success in an ever-evolving business landscape.</p>
                </div>
                <div class="about-image">
                    <img src="https://images.pexels.com/photos/8171208/pexels-photo-8171208.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Ocean Consultancy Team" />
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <div class="ServicesHeading">
            <h2>Services</h2>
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
                        <li>Pakistan</li>
                        <li>United States</li>
                        <li>United Kingdom</li>
                        <li>Dubai</li>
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
                    <ul><li> Corporate Hierarchy | C suite Structure<br></li></ul>
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><span><li>Financial Advisory</li></span></ul>
                            <span class="faq-toggle" style="margin-left:54px"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer"><span><i class="fa-regular fa-star"></i></span> Financial Planning <br></div>
                    </div>
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><span><li>Tax Advisory</li></span></ul>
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
                            <ul><li><span>Pakistan</span></li></ul>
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
                            <ul><li> <span>USA</span> </li></ul>
                            <span class="faq-toggle" style="margin-left:80px"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <ul><li> Individual Income Tax Return (Form 1040) <br> </li></ul>
                            <div class="faq nested-faq">
                                <div class="faq-question-Nested">
                                    <ul><li> <span>Business Tax Return</span> </li></ul>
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
                                    <ul><li> <span>Employment Tax</span></li></ul>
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
                            <ul><li> <span>United Kingdom</span> </li></ul>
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
                        <li>Financial Advisory</li>
                        <li>Financial Reporting</li>
                        <li>Financial Analysis</li>
                    </ul>
                    <div class="faq nested-faq">
                        <div class="faq-question-Nested">
                            <ul><li><span>Audit</span> </li></ul>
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
                            <ul><li> <span>Quick Books</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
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
                            <ul><li><span>Oracle</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
                        </div>
                        <div class="faq-answer">
                            <span><i class="fa-regular fa-star"></i></span> Daily Support<br>
                            <span><i class="fa-regular fa-star"></i></span> Year End Closing<br>
                            <div class="faq nested-faq">
                                <div class="faq-question-nested">
                                    <ul><li><span>Standard Implementation</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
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
                            <ul><li><span>Excel</span> <span class="faq-toggle"><i class="fa-solid fa-chevron-down"></i></span></li></ul>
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
        <div class="Doors">
            <?php require('./Components/doorcomponet.php')?>
        </div>

        <!-- --- ALL JAVASCRIPT --- -->
        <script src="index.js" defer></script>
        <script>
            // --- Virtuo Dotted Particle Script (NEW) ---
            const canvas = document.getElementById('particleCanvas');
            const ctx = canvas.getContext('2d');
            let particlesArray = [];

            function resizeCanvas() {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
            window.addEventListener('resize', resizeCanvas);
            resizeCanvas();

            class Particle {
                constructor() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height;
                    this.size = Math.random() * 2 + 0.1;
                    this.speedX = Math.random() * 0.5 - 0.25;
                    this.speedY = Math.random() * 0.5 - 0.25;
                    this.color = 'rgba(255, 255, 255, 0.5)';
                }
                update() {
                    this.x += this.speedX;
                    this.y += this.speedY;
                    if (this.x > canvas.width) this.x = 0;
                    else if (this.x < 0) this.x = canvas.width;
                    if (this.y > canvas.height) this.y = 0;
                    else if (this.y < 0) this.y = canvas.height;
                }
                draw() {
                    ctx.fillStyle = this.color;
                    ctx.beginPath();
                    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            function initParticles() {
                particlesArray = [];
                for (let i = 0; i < 150; i++) {
                    particlesArray.push(new Particle());
                }
            }

            function animateParticles() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                for (let i = 0; i < particlesArray.length; i++) {
                    particlesArray[i].update();
                    particlesArray[i].draw();
                }
                requestAnimationFrame(animateParticles);
            }
            initParticles();
            animateParticles();


            // --- 1. Animation Logic ---
            const wrapper = document.getElementById('page-content-wrapper');
            const animContainer = document.getElementById('animation-container');

            if (sessionStorage.getItem('visited') !== 'true') {
                setTimeout(() => {
                    sessionStorage.setItem('visited', 'true');
                    animContainer.style.display = 'none';
                    // Animation ke baad scroll enable karne ke liye:
                    wrapper.style.overflow = 'visible';
                }, 8000);
            } else {
                // Agar animation bypass hui hai to bhi overflow theek rakhein
                wrapper.style.overflow = 'visible';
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

            // --- 3. Original Navbar Toggle ---
            const navToggle = document.querySelector('.nav-toggle');
            const navLinks = document.querySelector('.nav-links');
            navToggle.addEventListener('click', function() {
                navLinks.classList.toggle('active');
                navToggle.classList.toggle('active');
            });
        </script>
    </div> <!-- End Page Content Wrapper -->
</body>
</html>

















<section class="premium-services">
    <div class="section-title">
        <h2>Our Strategic Expertise</h2>
    </div>

    <div class="services-wrapper">
        <!-- Service 1: Expanded by default via CSS -->
        <div class="service-panel" style="--img: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop')">
            <div class="panel-content">
                <span class="panel-num">01</span>
                <h3>Company Formation</h3>
            </div>
        </div>

        <div class="service-panel" style="--img: url('https://images.unsplash.com/photo-1497215728101-856f4ea42174?q=80&w=2070&auto=format&fit=crop')">
            <div class="panel-content">
                <span class="panel-num">02</span>
                <h3>Advisory</h3>
            </div>
        </div>

        <div class="service-panel" style="--img: url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=2070&auto=format&fit=crop')">
            <div class="panel-content">
                <span class="panel-num">03</span>
                <h3>Tax</h3>
            </div>
        </div>

        <div class="service-panel" style="--img: url('https://images.unsplash.com/photo-1554469384-e58fac16e23a?q=80&w=1974&auto=format&fit=crop')">
            <div class="panel-content">
                <span class="panel-num">04</span>
                <h3>Financial</h3>
            </div>
        </div>

       <!-- Service 05 - ERP Systems -->
<div class="service-panel" style="--img: url('https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=2070&auto=format&fit=crop')">
    <div class="panel-content">
        <span class="panel-num">05</span>
        <h3>ERP Systems</h3>
    </div>
</div>
    </div>
</section>