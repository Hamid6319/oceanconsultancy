// script.js
document.addEventListener("DOMContentLoaded", () => {
    const dots = document.querySelectorAll('.dot');
    const textElement = document.querySelector('.text');
    const slides = ['Company Formation', 'Financial Advisory', 'ERP', 'Advisory' , 'Tax'];
   
    let currentSlide = 0;
    let interval;

    const updateSlide = () => {
        textElement.textContent = slides[currentSlide];
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentSlide);
        });
    };

    const changeSlideAutomatically = () => {
        clearInterval(interval);
        interval = setInterval(() => {
            currentSlide = (currentSlide + 1) % slides.length;
            updateSlide();
        }, 3000); // 3 seconds for the animation
    };

    document.querySelector('.left-arrow').addEventListener('click', () => {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlide();
        changeSlideAutomatically();
    });

    document.querySelector('.right-arrow').addEventListener('click', () => {
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlide();
        changeSlideAutomatically();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            updateSlide();
            changeSlideAutomatically();
        });
    });

    updateSlide();
    changeSlideAutomatically();
});


