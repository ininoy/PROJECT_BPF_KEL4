<script>
    console.log('Storefront Project Kelompok Azahra Loaded');

    // Sembunyikan HANYA tag <img> yang kosong/gagal muat
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('img').forEach(function(img) {
            function hideBrokenImg() {
                img.style.display = 'none';
            }

            if (!img.getAttribute('src') || img.getAttribute('src').trim() === '') {
                hideBrokenImg();
                return;
            }

            img.addEventListener('error', hideBrokenImg, {
                once: true
            });
            if (img.complete && img.naturalWidth === 0) {
                hideBrokenImg();
            }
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

    // Slider Hot Items (Back, Next, Hover, Close X)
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

    // Floating Pill Search Bar + Tombol X (Hapus Isi Dulu, Baru Tutup Saat Kosong) + Limit 20 Produk
    (function() {
        const STEP = 20;
        let limit = STEP;

        const toggleSearchBtn = document.getElementById('toggleNavbarSearchBtn');
        const closeSearchBtn = document.getElementById('closeNavbarSearchBtn');
        const belowHeaderBar = document.getElementById('belowHeaderSearchBar');
        const navSearchForm = document.getElementById('navbarSearchForm');
        const navSearchInput = document.getElementById('navbarSearchInput');

        const cards = Array.from(document.querySelectorAll('[data-product-card]'));
        const loadMoreWrap = document.getElementById('loadMoreContainer');
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        const remainingLabel = document.getElementById('remainingCountLabel');
        const visibleLabel = document.getElementById('visibleCountLabel');
        const totalLabel = document.getElementById('totalMatchedLabel');
        const emptyBox = document.getElementById('noSearchResultBox');

        function setSearchBarVisibility(show) {
            if (!belowHeaderBar) return;
            belowHeaderBar.classList.toggle('hidden', !show);
            if (show && navSearchInput) {
                setTimeout(() => navSearchInput.focus(), 60);
            }
        }

        function updateCatalogView() {
            if (cards.length === 0) return;

            const keyword = (navSearchInput ? navSearchInput.value : '').trim().toLowerCase();

            const filtered = cards.filter(card => {
                if (!keyword) return true;
                return (card.dataset.search || '').includes(keyword);
            });

            let shown = 0;
            cards.forEach(card => card.classList.add('hidden'));

            filtered.forEach((card, index) => {
                if (index < limit) {
                    card.classList.remove('hidden');
                    shown++;
                }
            });

            if (visibleLabel) visibleLabel.textContent = shown;
            if (totalLabel) totalLabel.textContent = filtered.length;
            if (emptyBox) emptyBox.classList.toggle('hidden', filtered.length > 0);

            const sisa = filtered.length - shown;
            if (loadMoreWrap && loadMoreBtn) {
                loadMoreWrap.classList.toggle('hidden', sisa <= 0);
                if (remainingLabel && sisa > 0) {
                    remainingLabel.textContent = `(${sisa} produk lagi)`;
                }
            }
        }

        toggleSearchBtn?.addEventListener('click', () => {
            const isHidden = belowHeaderBar ? belowHeaderBar.classList.contains('hidden') : true;
            setSearchBarVisibility(isHidden);
        });

        closeSearchBtn?.addEventListener('click', () => {
            if (!navSearchInput) {
                setSearchBarVisibility(false);
                return;
            }

            if (navSearchInput.value.trim() !== '') {
                // Tahap 1: ada isinya -> hapus isinya dulu, tetap buka search bar
                navSearchInput.value = '';
                limit = STEP;
                updateCatalogView();
                navSearchInput.focus();
            } else {
                // Tahap 2: isinya sudah kosong -> tutup search bar
                setSearchBarVisibility(false);
            }
        });

        navSearchInput?.addEventListener('input', () => {
            limit = STEP;
            updateCatalogView();
        });

        navSearchForm?.addEventListener('submit', (e) => {
            if (!document.getElementById('catalogGrid')) return;
            e.preventDefault();
            limit = STEP;
            updateCatalogView();
            document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
        });

        loadMoreBtn?.addEventListener('click', () => {
            limit += STEP;
            updateCatalogView();
        });

        updateCatalogView();
    })();
</script>