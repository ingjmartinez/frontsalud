function updateNavbar() {
    const navbar = document.getElementById('navbar');

    if (navbar) {
        navbar.classList.toggle('is-sticky', window.scrollY >= 50);
    }
}

window.addEventListener('scroll', updateNavbar, { passive: true });
updateNavbar();

const mobileMenu = document.getElementById('navbarSupportedContent');

if (mobileMenu) {
    mobileMenu.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', () => {
            if (window.matchMedia('(max-width: 991.98px)').matches && mobileMenu.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(mobileMenu).hide();
            }
        });
    });
}

const reviewSlider = document.querySelector('.client-review-swiper');

if (reviewSlider) {
    new Swiper(reviewSlider, {
        loop: false,
        autoplay: { delay: 2500, disableOnInteraction: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        pagination: { clickable: true, el: '.swiper-pagination' },
    });
}

const teamCarousel = document.querySelector('.equipo-carrusel');

if (teamCarousel) {
    const sliderElement = teamCarousel.querySelector('.equipo-swiper');
    const controls = teamCarousel.querySelector('.equipo-carrusel__controles');
    const counter = teamCarousel.querySelector('[data-equipo-contador]');
    const toggleButton = teamCarousel.querySelector('[data-equipo-pausa]');
    const toggleIcon = toggleButton.querySelector('[data-equipo-pausa-icono]');
    const toggleLabel = toggleButton.querySelector('[data-equipo-pausa-texto]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const teamSwiper = new Swiper(sliderElement, {
        slidesPerView: 1,
        spaceBetween: 24,
        rewind: true,
        speed: reducedMotion.matches ? 0 : 400,
        a11y: {
            containerRoleDescriptionMessage: 'carrusel',
            itemRoleDescriptionMessage: 'diapositiva',
            slideLabelMessage: '{{index}} de {{slidesLength}}',
        },
    });
    let rotationTimer = null;

    function updateTeamSlide() {
        counter.textContent = `${teamSwiper.activeIndex + 1} / ${teamSwiper.slides.length}`;

        teamSwiper.slides.forEach((slide, index) => {
            const isActive = index === teamSwiper.activeIndex;

            slide.inert = !isActive;
            slide.setAttribute('aria-hidden', String(!isActive));
        });
    }

    function setTeamRotation(shouldRotate) {
        window.clearInterval(rotationTimer);
        rotationTimer = shouldRotate ? window.setInterval(() => teamSwiper.slideNext(), 2000) : null;
        toggleLabel.textContent = shouldRotate ? 'Pausar carrusel' : 'Reanudar carrusel';
        toggleIcon.className = shouldRotate ? 'ri-pause-line' : 'ri-play-line';
        counter.setAttribute('aria-live', shouldRotate ? 'off' : 'polite');
    }

    toggleButton.addEventListener('click', () => setTeamRotation(rotationTimer === null));

    teamCarousel.querySelector('[data-equipo-anterior]').addEventListener('click', () => {
        setTeamRotation(false);
        teamSwiper.slidePrev();
    });

    teamCarousel.querySelector('[data-equipo-siguiente]').addEventListener('click', () => {
        setTeamRotation(false);
        teamSwiper.slideNext();
    });

    sliderElement.addEventListener('focusin', () => setTeamRotation(false));
    teamSwiper.on('sliderFirstMove', () => setTeamRotation(false));
    teamSwiper.on('slideChange', updateTeamSlide);
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            setTeamRotation(false);
        }
    });
    reducedMotion.addEventListener('change', () => {
        teamSwiper.params.speed = reducedMotion.matches ? 0 : 400;

        if (reducedMotion.matches) {
            setTeamRotation(false);
        }
    });

    controls.hidden = false;
    updateTeamSlide();
    setTeamRotation(!reducedMotion.matches);
}

const contactForm = document.querySelector('form[action$="/contacto"]');

if (contactForm) {
    contactForm.addEventListener('submit', () => {
        const submitButton = contactForm.querySelector('button[type="submit"]');

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Enviando…';
        }
    });
}
