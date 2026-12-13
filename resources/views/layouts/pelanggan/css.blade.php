<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* Reset dasar border */
    *,
    *::before,
    *::after {
        border-width: 0;
    }

    /* Border 2px untuk elemen ber-border umum, KECUALI ikon dan area profil header */
    [class*="border"]:not(.border-0):not(.border-none):not(svg):not(i):not(.bi):not(header .border-l),
    .border:not(svg):not(i):not(.bi),
    .border-t:not(svg):not(i):not(.bi),
    .border-b:not(svg):not(i):not(.bi),
    .border-r:not(svg):not(i):not(.bi),
    .border-x:not(svg):not(i):not(.bi),
    .border-y:not(svg):not(i):not(.bi),
    .border-2:not(svg):not(i):not(.bi),
    .border-4:not(svg):not(i):not(.bi),
    .border-8:not(svg):not(i):not(.bi),
    input,
    select,
    textarea,
    button[class*="border"],
    table,
    th,
    td {
        border-width: 2px !important;
    }

    /* Garis pemisah di samping kiri profil: hitam (#18181b) tebal 2px, tanpa kotak penuh */
    header .border-l,
    header .border-l * {
        border-top: none !important;
        border-right: none !important;
        border-bottom: none !important;
    }

    header .border-l {
        border-left: 2px solid #18181b !important;
    }

    /* Pastikan ikon (SVG & Bootstrap Icons) tetap bersih tanpa border */
    svg,
    svg *,
    i,
    i.bi,
    .bi {
        border: none !important;
        border-width: 0px !important;
    }

    .border-0,
    .border-none {
        border-width: 0px !important;
    }

    /* Untuk error saat input di auth */
    .is-invalid {
        border-color: #ef4444 !important;
        box-shadow: 0 0 3px rgba(239, 68, 68, 0.35);
        outline: none;
    }

    .is-invalid:focus {
        border-color: #dc2626 !important;
        box-shadow: 0 0 4px rgba(239, 68, 68, 0.55);
    }

    .error-text {
        color: #ef4444;
        font-size: 11px;
        margin-top: 4px;
        line-height: 1.2;
    }

    input[type="password"]::-ms-reveal,
    input[type="password"]::-ms-clear {
        display: none;
    }

    /* Slider Hot Items tanpa border & kotak abu-abu berlebih */
    .hot-slider-wrapper {
        overflow: hidden;
        width: 100%;
        position: relative;
        border-radius: 16px;
        border: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }

    .hot-slider-track {
        display: flex;
        width: 100%;
        transition: transform 1s ease-in-out;
    }

    /* 1 kartu dengan jarak ~5pt (63px) dari tombol arrow */
    .hot-card-item {
        min-width: 100%;
        width: 100%;
        height: 360px;
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
        box-sizing: border-box;
        padding-left: 63px;
        padding-right: 63px;
        background-color: transparent !important;
        border: none !important;
    }

    .hot-card-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 12px;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        display: block;
    }

    .hot-card-overlay {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 63px;
        right: 63px;
        border-radius: 12px;
        border: none !important;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.15) 45%, transparent 100%);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 1.75rem;
        transition: background 0.3s ease;
    }

    .hot-card-item.is-hovered .hot-card-overlay {
        background: linear-gradient(to top, rgba(0, 0, 0, 0.92) 0%, rgba(0, 0, 0, 0.35) 55%, transparent 100%);
    }

    .hot-card-price {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, opacity 0.3s ease, margin-top 0.3s ease;
    }

    .hot-card-item.is-hovered .hot-card-price {
        max-height: 36px;
        opacity: 1;
        margin-top: 6px;
    }

    .hot-close-btn {
        position: absolute;
        top: 16px;
        right: 79px;
        width: 32px;
        height: 32px;
        border-radius: 9999px;
        background-color: rgba(0, 0, 0, 0.65);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        cursor: pointer;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease, background-color 0.2s ease;
        z-index: 25;
        border: none !important;
    }

    .hot-close-btn:hover {
        background-color: #ef4444;
    }

    .hot-card-item.is-hovered .hot-close-btn {
        opacity: 1;
        pointer-events: auto;
    }

    /* Tombol Back & Next dengan border 2px yang jelas */
    #prevHotBtn,
    #nextHotBtn {
        background-color: #ffffff !important;
        color: #18181b !important;
        border: 2px solid #18181b !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14) !important;
    }

    #prevHotBtn:hover,
    #nextHotBtn:hover {
        background-color: #4f46e5 !important;
        color: #ffffff !important;
        border-color: #4f46e5 !important;
    }

    /* Mencegah teks kartu katalog tertimpa gambar */
    .catalog-card-thumb {
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    .catalog-card-body {
        position: relative;
        z-index: 2;
        background-color: #ffffff;
    }

    @keyframes scrollFourCards {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(calc(-5 * ((100% - 4.5rem) / 4 + 1.5rem)));
        }
    }

    /* Hanya card luar per bagian di halaman bayar pesanan yang punya border hitam (#18181b) */
    .pay-page,
    .pay-page section,
    .pay-page nav,
    .pay-page .pay-card *,
    .pay-page .pay-card [class*="border"],
    .pay-page .pay-card .divide-y>* {
        border-width: 0px !important;
        border-color: transparent !important;
    }

    .pay-page .pay-card {
        border: 1.8px solid #18181b !important;
    }

    /* Hilangkan border & outline pada input di dalam floating pill search bar */
    #belowHeaderSearchBar input,
    #belowHeaderSearchBar input:focus,
    #belowHeaderSearchBar input:active,
    #navbarSearchInput,
    #navbarSearchInput:focus,
    #navbarSearchInput:active {
        border: 0 !important;
        border-width: 0px !important;
        border-color: transparent !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent !important;
    }
</style>
