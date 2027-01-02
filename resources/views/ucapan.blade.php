@extends('layouts.app')

@section('title', 'a message!')

@section('content')
    {{-- Sticky Music Player --}}
    <div class="music-bar">
        <div class="music-row">
            <button type="button" class="btn btn-lime btn-icon-sq" id="musicToggle" aria-label="Play atau Pause">
                ▶
            </button>
            <div class="music-meta">
                <div class="music-title">Bertaut — Nadin Amizah</div>
                <div class="music-sub" id="musicStatus">Memuat audio...</div>
            </div>
            <div class="eq" id="musicEq" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
        </div>
        <div class="music-progress" id="musicProgress">
            <div class="music-progress-fill" id="musicFill"></div>
        </div>
        <audio id="bgMusic" src="/audio/Nadin%20Amizah%20-%20Bertaut.mp3" autoplay loop preload="auto" playsinline></audio>
    </div>

    {{-- Hero Section (Grid Putih ala referensi) --}}
    <section class="section">
        <span class="tag tag-purple">HEY, HOW ARE YOU?</span>
        <h1 class="font-display title-xl" style="margin-top: 14px;">
            MANNA,<br>KESAYANGANKU
        </h1>
    </section>

    {{-- Surat Utama (Blok Pink ala referensi) --}}
    <section class="section bg-pink">
        <div class="card">
            <h2 class="font-display title-md tag tag-purple" style="margin-bottom: 12px;">
                PROLOGUE
            </h2>
            @include('partials.message-photo', ['photo' => $photos['prologue']])
            <p class="text-sm" style="margin-bottom: 10px;">
                Kau ingat awal² kita bertemu? Awalnya kita duduk di warkop samping kosmu yang dulu(sekarang udah jadi toko bangunan), sama naili, ada hambra juga, reisya ada juga(kayaknya). Kita bahas soal kelas TCA, trus aku ingat kau nyeletuk(kurang lebih) "when yh?", terus aku balas, "yaudah sih, when when". Disini aku udah mulai ngerasa lu flirty, tapi gw coba tepis(karna masi trauma juga sih). Terus kita udah mulai sering ketemu, walaupun ⅔ pembahasanya rapat sii.
            </p>

            <h2 class="font-display title-md tag tag-purple" style="margin-bottom: 12px;">
                CHAPTER 12
            </h2>
            @include('partials.message-photo', ['photo' => $photos['chapter-12']])
            <p class="text-sm" style="margin-bottom: 10px;">
                Disini si syahru udah mulai menyebalkan. Walaupun aku rasa interaksi kita udah mulai intense. But, deep down... ada perang yang tak pernah bisa kau lihat. Antara bagian yang meyakinkan dan yang meragukan. Kalau di deskripsikan kayak potongan lagu balonku ada 5. Jadi, aku mencoba "menguji" dan kau selalu lulus. Dan ada suara dari hatiku yang berkata "mungkin dia berbeda". Dan perlahan aku mulai memberikan kau akses lebih dalam.... ke tempat yang belum dijangkau siapapun. Gw inget banget kegiatan kita pas bencana itu duduk di warkop dari pagi ke pagi. Gw sempat mikir, ni anak ga punya kawan apa gimana yak?
            </p>

            <h2 class="font-display title-md tag tag-pink" style="margin-bottom: 12px;">
                A TRAGEDY
            </h2>
            @include('partials.message-photo', ['photo' => $photos['a-tragedy']])
            <p class="text-sm" style="margin-bottom: 10px;">
                Lalu selesailah semester ganjil kita, kita pulang ke rumah masing masing. Dan kau tahu? Aku sebenarnya udah gelisah, i feel something bad about you. Dan, untunglah kau ada disisiku saat itu. Waktu itu kau engga langsung pulang, kau ikut volunteer dulu. I was impressed, untuk aku yang gapernah ikut kegiatan sosial, gw merasa lu keren banget. But.... keras kepalamu itu.... everyone try to warn you, dan jadilah apa yg terjadi. U know what i feel? Macam kena serangan jantung bjir, pernapasan jadi manual, pikiran? Hohoho.... tapi syukurlah aku masih diberi kesempatan bertemu dengan mu lagi.
            </p>

            <h2 class="font-display title-md tag tag-purple" style="margin-bottom: 12px;">
                BRAVERY FOR CONFESSION
            </h2>
            @include('partials.message-photo', ['photo' => $photos['bravery-for-confession']])
            <p class="text-sm" style="margin-bottom: 10px;">
                Hubungan yang makin intense ini masih membingungkan ku, apakah kau mau membangun hubungan atau lagi gabut. Terus aku konsultasi lah ke cewe jidan(sekarang mantan), dan aku pun menyatakannya. Padahal aku udah siap dengan kemungkinan kemungkinan buruk. Dan yah tak satu pun terjadi. Kau menerima aku dan aku sangat senang, detik itu langsung ku taruh di kalender, wkwkwkwk. Sudah terbayang semua rencana date(pasti kau katain alay)
            </p>

            <h2 class="font-display title-md tag tag-purple" style="margin-bottom: 12px;">
                THE STORMY SEA
            </h2>
            @include('partials.message-photo', ['photo' => $photos['the-stormy-sea']])
            <p class="text-sm" style="margin-bottom: 10px;">
                Dan.... tiba tiba kau berubah, chat tidak intense, kabar harus kuminta, dan aku merasa kau mulai tidak tertarik lagi padaku. Aku marah, kesal, kecewa. Marah karena memberikan kesempatan untuk orang lain masuk ke duniaku. Kesal, karena mengemis untuk hal yang tidak seharusnya aku mengemis. Kecewa, karena seberapa kurang sih aku.... yah tapi.... aku selalu melihat ke diriku dahulu sebelum menyalahkan orang lain. Bahasanya apa yak? Oh ya, ngaca. Dan setelah lama ngaca, aku masi ga bisa nyalahin kamu. Dan aku mencoba bertanya, apa.. salahku..?, dan ternyata kau makin ilfeel kalau ditanyain... jujur kalau aku pakai logika, aku rasa kita udah asing disini
            </p>

            <h2 class="font-display title-md tag tag-lime" style="margin-bottom: 12px;">
                ACCEPTANCES
            </h2>
            @include('partials.message-photo', ['photo' => $photos['acceptances']])
            <p class="text-sm" style="margin-bottom: 10px;">
                Perlahan... aku mulai menerima ngambekmu, bencimu, diam mu, jarak mu. Walaupun dengan cara dikubur, gw gabisa nelan kayak lu. But.. ternyata sifat itu lucu juga. Aku mulai menyukai dirimu yang baru. Mungkin aku cuma banyak berharap. Kau ingat TCO, aku sangat senang, soalnya akhir akhir ini kita jarang ketemu. Disitu, aku punya lebih banyak waktu denganmu. Semoga tahun depan kita ketemu lebih sering yak. Makasih untuk semuanya :p
            </p>

            <h2 class="font-display title-md tag tag-purple" style="margin-bottom: 12px;">
                EXTRA CHAPTER: YAH PUTUS
            </h2>
            @include('partials.message-photo', ['photo' => $photos['yah-putus']])
            <p class="text-sm" style="margin-bottom: 10px;">
                Hal yang paling aku takutkan terjadi, kau memilih pergi. Apapun yang kau baca dibawah ini tolong jangan merasa ini salahmu.
                <br><br>
                Oh ya, pas mau pergi ke photobooth itu padahal aku udah potong rambut tau. Mungkin itu salah satu alasanku kesel. Wkwkwk ngapain dibahas yak. Dan pas malam kita putus bulan nya bagus banget lagi. Kau ada liat kah?
                <br><br>
                Paginya ngapain? tentu saja kuras air mata sebelum meet n greet sama ortu. Aku gamau tiba tiba hujan(rusak image ku). Dari jam 3 aku udah kebangun, gelisah gimana gitu. Kacaw lah. Yaudah aku beres beres buat pulang.(dengan kucuran hujan). Habis solat subuh aku ngide ke lhoknga. Pergilah aku. Aku duduk dekat pabrik semen itu. Untung gaada orang. Duduk lah aku disitu menumpahkan semua hujan. Kenapa ga ke gunung? Soalnya jam 2 aku pulang. Yah jadi aku ke lawd. Pulangnya.... motorku majok, 3 kali copot rantai, kali ke tiga rantai dalam. Gabisa diakalin lagi. Dorong aku dari simpang surabaya ke arah ulee kareng, cape? prikitiw lah. Makannya aku post 2000 langkah itu. 
            </p>

            <p class="text-sm" style="margin-bottom: 10px; line-height:2.5;">
                bukan scorpio kalau ga ada misterinya.<br>
                jadi aku ninggalin sedikit jejak di halaman ini.
                <br>clue?<br>"< ! - - - - >"
            </p>

        </div>
    </section>

    {{-- Stack Harapan (Blok Lime ala Certifications) --}}
    <section class="section bg-lime">
        <h2 class="font-display title-md" style="margin-bottom: 12px;">WISH FOR YOU IN 2027</h2>
        <div class="wish-stack">
            <div class="wish-item">01 — SKRIPSI DAN ANTEK ANTEKNYA LANCAR MACAM JALAN TOL</div>
            <div class="wish-item">02 — bisa beli 12 buku pertahun</div>
            <div class="wish-item">03 — diberikan keberuntungan yang melimpah</div>
            <div class="wish-item">04 — punya hidup yang damai, tenang</div>
            <div class="wish-item">05 — ga sering alergi lagi</div>
        </div>
    </section>

    {{-- Penutup (Blok Purple Grid) --}}
    <section class="section bg-purple-grid">
        <h2 class="font-display title-lg" style="margin-bottom: 8px;">
            HERE'S TO<br>ANOTHER<br>GREAT YEAR.
        </h2>
        <p class="text-sm">
            may all beauty be blessed 
        </p>
    </section>

    <footer class="footer">
        <span class="brand-pill" style="font-size:0.62rem;">NEW-YEAR EDITION</span>
        <span>//KEEP SHINING</span>
    </footer>

<!--
    HEBAT, ketemu sendiri apa pakai AI? kalau ketemu sendiri wahh... bangga aku.
    noh link rahasia:
    https://new-year-three-sigma.vercel.app/balas-rahasia
    Kau ingat, aku kan bilang gimana kita mulai dari 0? Karena... Sebenarnya aku nyesel, 
    seandainya aku engga meluapkan emosiku, seandainya aku lebih menerima mu, seandainya aku lebih peka, seandainya.... 
    ah sudahlah, akan ada banyak seandainya. Ingin ku begitu, kita balikan. Tapi ternyata, senyummu lebih lebar tanpa ku. 
    Kau juga lebih bebas tanpa ku dan lebih bahagia. Dari kata katamu juga kau cuma mempertahankan chat agar mereka tidak tahu.
    Terima kasih. Jadi, sebaiknya aku tahan aja, permintaan ini. berani pacaran, berani putus. everything comes with the price. maybe
    this the price of my ego. 
    Maaf ku juga pasti tak gubris, untuk apa maaf kalau masih diulangi lagi. But, maaf. 
    Maaf atas hal hal yang menyakitimu, maaf aku gagal mempertahankan hubungan kita, maaf aku gabisa bawa hubungan kita ke 2027.
    Maaf karena aku ga memikirkan harga dirimu. semoga kedepannya kau tidak dapat yang sepertiku lagi. agar kau tenang.
    Maaf... -->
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
            statusEl.textContent = err.name === 'NotAllowedError'
                ? 'Ketuk tombol ▶ untuk memutar lagu'
                : 'Lagu gagal dimuat';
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

</script>
@endpush