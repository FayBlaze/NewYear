@extends('layouts.app')

@section('title', 'Happy Birthday!')

@section('content')
    {{-- Sticky Music Player --}}
    <div class="music-bar">
        <div class="music-row">
            <button type="button" class="btn btn-lime btn-icon-sq" id="musicToggle" aria-label="Play atau Pause">
                ▶
            </button>
            <div class="music-meta">
                <div class="music-title">Judul Lagu Spesial — Artis</div>
                <div class="music-sub" id="musicStatus">Memuat audio...</div>
            </div>
            <div class="eq" id="musicEq" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
        </div>
        <div class="music-progress" id="musicProgress">
            <div class="music-progress-fill" id="musicFill"></div>
        </div>
        <audio id="bgMusic" src="/audio/lagu.mp3" loop preload="metadata"></audio>
    </div>

    {{-- Hero Section (Grid Putih ala referensi) --}}
    <section class="section">
        <span class="tag tag-purple">HEY, IT'S YOUR DAY!</span>
        <h1 class="font-display title-xl" style="margin-top: 14px;">
            HAPPY<br>BIRTHDAY!
        </h1>
        <p class="text-sm" style="margin-top: 12px;">
            Selamat bertambah usia! Terima kasih sudah selalu jadi versi terbaik dari dirimu dan bikin hari-hari terasa jauh lebih ringan.
        </p>

        <div style="margin-top: 16px; display:flex; flex-wrap:wrap; gap:8px;">
            <span class="tag tag-lime">LEVEL UP</span>
            <span class="tag tag-pink">LIMITED EDITION</span>
            <span class="tag tag-white">MADE FOR YOU</span>
        </div>
    </section>

    {{-- Surat Utama (Blok Pink ala referensi) --}}
    <section class="section bg-pink">
        <div class="card">
            <span class="tag tag-white" style="margin-bottom: 12px;">PESAN UTAMA</span>
            <h2 class="font-display title-md" style="margin-bottom: 10px;">
                UNTUK KAMU YANG SPESIAL
            </h2>
            <p class="text-sm" style="margin-bottom: 10px;">
                Semoga di tahun yang baru ini semua hal baik yang diam-diam kamu doakan mulai menemukan jalannya satu per satu.
            </p>
            <p class="text-sm" style="margin-bottom: 10px;">
                Tetap sehat, jangan terlalu keras sama diri sendiri, dan selalu sempatkan waktu buat istirahat saat dunia terasa terlalu berisik.
            </p>
            <p class="text-sm" style="font-weight: 700;">
                — Dari seseorang yang selalu mendukungmu.
            </p>
        </div>
    </section>

    {{-- Gallery Carousel (ala Featured Projects di referensi) --}}
    <section class="section">
        <div class="carousel-header">
            <h2 class="font-display title-md">OUR MOMENTS</h2>
            <div class="carousel-controls">
                <button type="button" class="btn btn-pink btn-icon-sq" id="prevSlide" aria-label="Foto sebelumnya">&lt;</button>
                <button type="button" class="btn btn-lime btn-icon-sq" id="nextSlide" aria-label="Foto berikutnya">&gt;</button>
            </div>
        </div>

        <div class="carousel-frame">
            <div class="carousel-track" id="carouselTrack">
                @foreach ($photos as $photo)
                    <article class="carousel-slide">
                        <div class="slide-img-wrap">
                            <img
                                src="{{ $photo['src'] }}"
                                alt="{{ $photo['title'] }}"
                                class="slide-img"
                                loading="lazy"
                            >
                        </div>
                        <div class="slide-body">
                            <span class="tag tag-lime" style="margin-bottom: 8px;">{{ $photo['tag'] }}</span>
                            <h3 class="font-display title-md" style="margin-bottom: 6px;">{{ $photo['title'] }}</h3>
                            <p class="text-xs">{{ $photo['caption'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="dots" style="margin-top: 14px;" id="carouselDots">
            @foreach ($photos as $idx => $photo)
                <span class="dot {{ $idx === 0 ? 'active' : '' }}" data-slide="{{ $idx }}"></span>
            @endforeach
        </div>
    </section>

    {{-- Stack Harapan (Blok Lime ala Certifications) --}}
    <section class="section bg-lime">
        <h2 class="font-display title-md" style="margin-bottom: 12px;">DOA &amp; HARAPAN</h2>
        <div class="wish-stack">
            <div class="wish-item">01 — Sehat selalu lahir dan batin</div>
            <div class="wish-item">02 — Rezeki lancar &amp; makin berkah</div>
            <div class="wish-item">03 — Semua target tahun ini tercapai</div>
        </div>
    </section>

    {{-- Penutup (Blok Purple Grid) --}}
    <section class="section bg-purple-grid">
        <h2 class="font-display title-lg" style="margin-bottom: 8px;">
            HERE'S TO<br>ANOTHER<br>GREAT YEAR.
        </h2>
        <p class="text-sm">
            Selamat ulang tahun sekali lagi. Semoga harimu hangat dan penuh tawa!
        </p>
    </section>

    <footer class="footer">
        <span class="brand-pill" style="font-size:0.62rem;">BDAY EDITION</span>
        <span>KEEP SHINING</span>
    </footer>
@endsection

@push('scripts')
<script>
    // === MUSIC PLAYER (Aman untuk kebijakan autoplay iOS/Android) ===
    const audio = document.getElementById('bgMusic');
    const toggleBtn = document.getElementById('musicToggle');
    const statusEl = document.getElementById('musicStatus');
    const eqEl = document.getElementById('musicEq');
    const fillEl = document.getElementById('musicFill');
    const progressEl = document.getElementById('musicProgress');
    let manualAction = false;

    function updatePlayerUI(isPlaying) {
        toggleBtn.textContent = isPlaying ? '❚❚' : '▶';
        eqEl.classList.toggle('playing', isPlaying);
    }

    async function tryPlay() {
        try {
            await audio.play();
            statusEl.textContent = 'Sedang diputar';
            updatePlayerUI(true);
        } catch (err) {
            statusEl.textContent = 'Ketuk layar / tombol ▶ untuk putar lagu';
            updatePlayerUI(false);
        }
    }

    window.addEventListener('DOMContentLoaded', tryPlay);

    // Fallback: jika autoplay diblokir browser HP, putar otomatis pada sentuhan pertama
    document.addEventListener('touchstart', () => {
        if (!manualAction && audio.paused) tryPlay();
    }, { once: true, passive: true });

    document.addEventListener('click', (e) => {
        if (!manualAction && audio.paused && !toggleBtn.contains(e.target)) tryPlay();
    }, { once: true });

    toggleBtn.addEventListener('click', () => {
        manualAction = true;
        if (audio.paused) {
            tryPlay();
        } else {
            audio.pause();
            statusEl.textContent = 'Dijeda';
            updatePlayerUI(false);
        }
    });

    audio.addEventListener('timeupdate', () => {
        if (audio.duration) {
            fillEl.style.width = (audio.currentTime / audio.duration) * 100 + '%';
        }
    });

    progressEl.addEventListener('click', (e) => {
        if (!audio.duration) return;
        const rect = progressEl.getBoundingClientRect();
        const ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
        audio.currentTime = ratio * audio.duration;
    });

    // === GALLERY CAROUSEL + SWIPE ===
    const track = document.getElementById('carouselTrack');
    const dots = document.querySelectorAll('#carouselDots .dot');
    const totalSlides = dots.length;
    let current = 0;

    function goToSlide(index) {
        current = (index + totalSlides) % totalSlides;
        track.style.transform = `translateX(-${current * 100}%)`;
        dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
    }

    document.getElementById('prevSlide').addEventListener('click', () => goToSlide(current - 1));
    document.getElementById('nextSlide').addEventListener('click', () => goToSlide(current + 1));
    dots.forEach((dot) => {
        dot.addEventListener('click', () => goToSlide(Number(dot.dataset.slide)));
    });

    let startX = 0;
    track.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    }, { passive: true });

    track.addEventListener('touchend', (e) => {
        const diff = startX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 45) {
            goToSlide(diff > 0 ? current + 1 : current - 1);
        }
    });
</script>
@endpush