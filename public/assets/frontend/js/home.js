let currentSlide = 0;
let slideInterval;
const slideDelay = 4000;

let slides = [];
let dots = [];
let slider = null;

// SHOW SLIDE
function showSlide(index) {
    if (!slides.length) return;

    currentSlide = (index + slides.length) % slides.length;

    slides.forEach((slide, i) => {
        slide.classList.remove('active');
        if (dots[i]) dots[i].classList.remove('active');
    });

    slides[currentSlide].classList.add('active');
    if (dots[currentSlide]) dots[currentSlide].classList.add('active');
}

// NEXT
function nextSlide() {
    showSlide(currentSlide + 1);
}

// START AUTO
function startAutoSlide() {
    stopAutoSlide(); // prevent duplicate interval
    slideInterval = setInterval(nextSlide, slideDelay);
}

// STOP AUTO
function stopAutoSlide() {
    if (slideInterval) {
        clearInterval(slideInterval);
        slideInterval = null;
    }
}

// INIT
document.addEventListener('DOMContentLoaded', () => {

    slider = document.getElementById('mainSlider');
    slides = document.querySelectorAll('#mainSlider .slide');
    dots = document.querySelectorAll('.slider-dot');

    if (!slider || slides.length === 0) {
        console.log("Slider not found ❌");
        return;
    }

    console.log("Slider Loaded ✅");

    showSlide(0);
    startAutoSlide();

    // DOT CLICK
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            showSlide(index);
            startAutoSlide(); // restart
        });
    });

    // HOVER PAUSE
    slider.addEventListener('mouseenter', stopAutoSlide);
    slider.addEventListener('mouseleave', startAutoSlide);
});