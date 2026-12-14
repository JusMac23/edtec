// --- Carousel System Logic Implementation ---
document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('carouselTrack');
    const indicatorsContainer = document.getElementById('carouselIndicators');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    if (!track) return;

    const slides = Array.from(track.children);
    const indicators = indicatorsContainer ? Array.from(indicatorsContainer.children) : [];
    const backdropImgs = Array.from(document.querySelectorAll('#heroCarouselBackdrop .hero-backdrop-img'));
    
    let currentIndex = 0;
    const slideIntervalTime = 5000;
    let slideInterval;

    const updateCarousel = (targetIndex) => {
        slides[currentIndex].classList.remove('active');
        if (indicators.length) indicators[currentIndex].classList.remove('active');

        slides[targetIndex].classList.add('active');
        if (indicators.length) indicators[targetIndex].classList.add('active');

        const activeSlideImg = slides[targetIndex]?.querySelector('.pure-carousel-img');
        const activeSrc = activeSlideImg ? (activeSlideImg.getAttribute('src') || activeSlideImg.currentSrc) : '';

        backdropImgs.forEach((backdropImg, idx) => {
            if (idx === targetIndex) {
                if (activeSrc && backdropImg.getAttribute('src') !== activeSrc) {
                    backdropImg.setAttribute('src', activeSrc);
                }
                backdropImg.classList.add('active');
            } else {
                backdropImg.classList.remove('active');
            }
        });
        
        track.style.transform = `translateX(-${targetIndex * 100}%)`;
        currentIndex = targetIndex;
    };

    updateCarousel(0);

    const startAutoSlide = () => {
        if (slides.length <= 1) return;
        slideInterval = setInterval(() => {
            const nextIndex = (currentIndex + 1) % slides.length;
            updateCarousel(nextIndex);
        }, slideIntervalTime);
    };

    const resetAutoSlide = () => {
        clearInterval(slideInterval);
        startAutoSlide();
    };

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            const nextIndex = (currentIndex + 1) % slides.length;
            updateCarousel(nextIndex);
            resetAutoSlide();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            const prevIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateCarousel(prevIndex);
            resetAutoSlide();
        });
    }

    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', () => {
            if (index === currentIndex) return;
            updateCarousel(index);
            resetAutoSlide();
        });
    });

    startAutoSlide();
});

// --- Flash Alert Logic ---
const flash = document.getElementById('flashBanner');
if(flash){
    setTimeout(() => { flash.style.opacity = '0'; setTimeout(() => flash.remove(), 400); }, 4500);
}

// --- Modal System Logic Implementation ---
const modal = document.getElementById('articleModal');
const closeBtn = document.getElementById('modalCloseBtn');
const openBtns = document.querySelectorAll('.open-modal-btn');

const mTitle = document.getElementById('modalTitle');
const mImg = document.getElementById('modalImg');
const mMeta = document.getElementById('modalMeta');
const mText = document.getElementById('modalText');

// Open Modal Event
openBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
        e.preventDefault();
        
        // Populate Modal Data
        mTitle.textContent = btn.dataset.title;
        mImg.src = btn.dataset.image;
        mImg.alt = btn.dataset.title;
        
        // Handle optional meta visibility
        if (btn.dataset.meta) {
            mMeta.innerHTML = btn.dataset.meta;
            mMeta.style.display = 'block';
        } else {
            mMeta.style.display = 'none';
        }

        // Inject full HTML content
        mText.innerHTML = btn.dataset.content; 

        // Trigger animations
        modal.classList.add('active');
        document.body.classList.add('modal-open');
    });
});

// Close Logic Variables
const closeModal = () => {
    if (!modal) return;
    modal.classList.remove('active');
    document.body.classList.remove('modal-open');
};

// Close on 'X' Button Click
if (closeBtn) {
    closeBtn.addEventListener('click', closeModal);
}

// Close on Outside Overlay Click
if (modal) {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
}

// Close on ESC Key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal && modal.classList.contains('active')) closeModal();
});