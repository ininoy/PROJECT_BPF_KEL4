<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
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

    /* Wadah luar slider (lebarnya sama persis dengan 4 kolom grid di bawahnya) */
    .hot-slider-wrapper {
        overflow: hidden;
        width: 100%;
        position: relative;
        border-radius: 16px;
    }

    /* Jalur lintasan horizontal dengan transisi geser lambat & mulus (1 detik) */
    .hot-slider-track {
        display: flex;
        width: 100%;
        transition: transform 1s ease-in-out;
    }

    /* 1 kartu memanjang penuh selebar 4 kolom kartu di bawahnya */
    .hot-card-item {
        min-width: 100%;
        width: 100%;
        height: 360px;
        flex-shrink: 0;
        position: relative;
        overflow: hidden;
    }

    /* Gradien gelap di bawah agar nama & harga terbaca jelas */
    .hot-card-overlay {
        position: absolute;
        inset: 0;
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

    /* Harga tersembunyi secara default */
    .hot-card-price {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, opacity 0.3s ease, margin-top 0.3s ease;
    }

    /* Harga muncul saat kartu di-hover */
    .hot-card-item.is-hovered .hot-card-price {
        max-height: 36px;
        opacity: 1;
        margin-top: 6px;
    }

    /* Tombol X di pojok kanan atas */
    .hot-close-btn {
        position: absolute;
        top: 16px;
        right: 16px;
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
    }

    .hot-close-btn:hover {
        background-color: #ef4444;
    }

    .hot-card-item.is-hovered .hot-close-btn {
        opacity: 1;
        pointer-events: auto;
    }

    /* Geser sejauh 5 kartu + 5 gap lalu mengulang mulus tanpa celah */
    @keyframes scrollFourCards {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(calc(-5 * ((100% - 4.5rem) / 4 + 1.5rem)));
        }
    }
</style>
