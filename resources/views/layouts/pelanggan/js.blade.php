<script>
    console.log('Storefront Project Kelompok Azahra Loaded');

    // Animasi Intip Password
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.toggle-password').forEach(function(icon) {
            icon.addEventListener('click', function() {
                const targetSelector = this.getAttribute('data-target');
                const targetInput = document.querySelector(targetSelector);

                if (!targetInput) return;

                const isPassword = targetInput.getAttribute('type') === 'password';
                targetInput.setAttribute('type', isPassword ? 'text' : 'password');

                this.classList.toggle('bi-eye');
                this.classList.toggle('bi-eye-slash');
            });
        });
    });

    // Pop up Card Hot Items
    const sliderWrapper = document.getElementById('hotSliderWrapper');
    if (sliderWrapper) {
        function updateCenterHotCard() {
            const wrapperRect = sliderWrapper.getBoundingClientRect();
            const wrapperCenter = wrapperRect.left + (wrapperRect.width / 2);
            const cards = sliderWrapper.querySelectorAll('.hot-card-item');

            let closestCard = null;
            let minDistance = Infinity;

            cards.forEach(card => {
                const cardRect = card.getBoundingClientRect();
                const cardCenter = cardRect.left + (cardRect.width / 2);
                const distance = Math.abs(wrapperCenter - cardCenter);

                if (distance < minDistance) {
                    minDistance = distance;
                    closestCard = card;
                }
            });

            cards.forEach(card => {
                if (card === closestCard) {
                    card.classList.add('is-center');
                } else {
                    card.classList.remove('is-center');
                }
            });

            requestAnimationFrame(updateCenterHotCard);
        }

        requestAnimationFrame(updateCenterHotCard);
    }

    const hotTrack = document.getElementById('hotSliderTrack');
    const prevHotBtn = document.getElementById('prevHotBtn');
    const nextHotBtn = document.getElementById('nextHotBtn');

    if (hotTrack) {
        const hotCards = hotTrack.querySelectorAll('.hot-card-item');
        const totalSlides = hotCards.length;
        let currentIndex = 0;
        let isPaused = false;
        let autoSlideTimer;

        function goToHotSlide(index) {
            if (totalSlides <= 1) return;
            currentIndex = (index + totalSlides) % totalSlides;
            hotTrack.style.transform = `translateX(-${currentIndex * 100}%)`;
        }

        function startAutoSlide() {
            clearInterval(autoSlideTimer);
            autoSlideTimer = setInterval(() => {
                if (!isPaused) {
                    goToHotSlide(currentIndex + 1);
                }
            }, 5000);
        }

        startAutoSlide();

        if (prevHotBtn) {
            prevHotBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                goToHotSlide(currentIndex - 1);
                startAutoSlide();
            });
        }

        if (nextHotBtn) {
            nextHotBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                goToHotSlide(currentIndex + 1);
                startAutoSlide();
            });
        }

        hotCards.forEach(card => {
            const closeBtn = card.querySelector('.hot-close-btn');

            card.addEventListener('mouseenter', () => {
                if (!card.classList.contains('is-dismissed')) {
                    card.classList.add('is-hovered');
                    isPaused = true;
                }
            });

            card.addEventListener('mouseleave', () => {
                card.classList.remove('is-hovered', 'is-dismissed');
                isPaused = false;
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    card.classList.remove('is-hovered');
                    card.classList.add('is-dismissed');
                    isPaused = false;
                });
            }
        });
    }
</script>
