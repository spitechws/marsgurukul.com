<!-- Hero Slider -->
<section class="hero-slider">
    <div class="hero-slider-wrapper">
        <?php
        $count = 0;
        $total = count($aBanner);
        foreach ($aBanner as $item) {
            $count++;
            $active = $count == 1 ? 'active' : '';
            $img_src = mediaUrl($item->image);
        ?>
            <div class="hero-slide <?php echo $active; ?>" style="background-image: url('<?php echo $img_src; ?>')">
            </div>
        <?php } ?>

        <!-- Navigation Arrows -->
        <button class="hero-nav hero-prev" aria-label="Previous slide">
            <i class="fa fa-chevron-left"></i>
        </button>
        <button class="hero-nav hero-next" aria-label="Next slide">
            <i class="fa fa-chevron-right"></i>
        </button>

        <!-- Dot Indicators -->
        <div class="hero-dots">
            <?php for ($i = 1; $i <= $total; $i++) { ?>
                <button class="hero-dot <?php echo $i == 1 ? 'active' : ''; ?>" data-slide="<?php echo $i - 1; ?>" aria-label="Slide <?php echo $i; ?>"></button>
            <?php } ?>
        </div>

        <!-- Progress Bar -->
        <div class="hero-progress">
            <div class="hero-progress-bar"></div>
        </div>
    </div>
</section>

<style>
/* ========== HERO SLIDER ========== */
.hero-slider {
    position: relative;
    width: 100%;
    overflow: hidden;
}

.hero-slider-wrapper {
    position: relative;
    width: 100%;
    height: 75vh;
    min-height: 380px;
    max-height: 600px;
}

/* Slides */
.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0;
    transition: opacity 1s ease-in-out;
    z-index: 1;
}

.hero-slide.active {
    opacity: 1;
    z-index: 2;
    animation: heroZoom 7s ease-out forwards;
}

@keyframes heroZoom {
    0% { transform: scale(1.06); }
    100% { transform: scale(1); }
}

/* Navigation Arrows */
.hero-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 10;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.35);
    background: rgba(5, 38, 78, 0.55);
    color: #fff;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.hero-nav:hover {
    background: #E4C01F;
    border-color: #E4C01F;
    color: #05264E;
    transform: translateY(-50%) scale(1.1);
}

.hero-prev { left: 18px; }
.hero-next { right: 18px; }

/* Dot Indicators */
.hero-dots {
    position: absolute;
    bottom: 22px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 10;
    display: flex;
    gap: 9px;
}

.hero-dot {
    width: 11px;
    height: 11px;
    border-radius: 50%;
    border: 2px solid rgba(255,255,255,0.5);
    background: transparent;
    cursor: pointer;
    transition: all 0.3s ease;
    padding: 0;
}

.hero-dot.active {
    background: #E4C01F;
    border-color: #E4C01F;
    transform: scale(1.2);
    box-shadow: 0 0 8px rgba(228, 192, 31, 0.5);
}

.hero-dot:hover {
    border-color: #E4C01F;
}

/* Progress Bar */
.hero-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 3px;
    background: rgba(255,255,255,0.15);
    z-index: 10;
}

.hero-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #E4C01F, #f0d04a);
    width: 0%;
    animation: heroProgress 6s linear infinite;
}

@keyframes heroProgress {
    0% { width: 0%; }
    100% { width: 100%; }
}

/* Responsive */
@media (max-width: 768px) {
    .hero-slider-wrapper {
        height: 45vh;
        min-height: 280px;
    }
    .hero-nav {
        width: 36px;
        height: 36px;
        font-size: 13px;
    }
    .hero-prev { left: 10px; }
    .hero-next { right: 10px; }
}

@media (max-width: 480px) {
    .hero-slider-wrapper {
        height: 35vh;
        min-height: 220px;
    }
}
</style>

<script>
(function() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    const prevBtn = document.querySelector('.hero-prev');
    const nextBtn = document.querySelector('.hero-next');
    const progressBar = document.querySelector('.hero-progress-bar');
    let currentSlide = 0;
    let slideInterval;
    const SLIDE_DURATION = 6000;

    function goToSlide(index) {
        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        currentSlide = (index + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
        resetProgress();
    }

    function nextSlide() { goToSlide(currentSlide + 1); }
    function prevSlide() { goToSlide(currentSlide - 1); }

    function resetProgress() {
        if (progressBar) {
            progressBar.style.animation = 'none';
            progressBar.offsetHeight;
            progressBar.style.animation = 'heroProgress ' + (SLIDE_DURATION / 1000) + 's linear';
        }
        clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, SLIDE_DURATION);
    }

    if (nextBtn) nextBtn.addEventListener('click', function() { nextSlide(); });
    if (prevBtn) prevBtn.addEventListener('click', function() { prevSlide(); });
    dots.forEach(function(dot, i) {
        dot.addEventListener('click', function() { goToSlide(i); });
    });

    resetProgress();
})();
</script>
