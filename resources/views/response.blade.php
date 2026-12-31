@extends('layouts.app')

@section('title', 'Tulis Balasanmu')

@section('content')
    <header class="topbar">
        <span class="brand-pill">❄ NEW-YEAR.EDITION</span>
        <span class="tag tag-pink">SECRET LINK</span>
    </header>

    <section class="section bg-purple-grid">
        <span class="tag tag-lime" style="margin-bottom: 12px;">DROP A MESSAGE</span>
        <h1 class="font-display title-lg">
            WAH,<br>HEBAT
        </h1>
        <p class="text-sm" style="margin-top: 8px;">
            mau maki akupun boleh, ga dibalas juga boleh.<br>
            pencet dulu ini tapi<br>
            ▼
        </p>
        <p class="text-xs" style="margin-top: 12px;"><strong>♫ What If I Call — Alex Crichton</strong></p>
    </section>

    <section class="section">
        <div class="card" id="responseCard">
            <form id="responseForm" action="{{ $formspreeUrl }}" method="POST">
                <input type="hidden" name="_subject" value="Balasan Ucapan Ulang Tahun!">

                <div style="margin-bottom: 16px;">
                    <span class="field-label">Perasaanmu sekarang?</span>
                    <div class="mood-grid">
                        <label class="mood-option">
                            <input type="radio" name="mood" value="Bahagia banget" checked>
                            <span>Bahagia Banget</span>
                        </label>
                        <label class="mood-option">
                            <input type="radio" name="mood" value="Terharu">
                            <span>Terharu</span>
                        </label>
                        <label class="mood-option">
                            <input type="radio" name="mood" value="Senyum-senyum">
                            <span>Senyum-Senyum</span>
                        </label>
                        <label class="mood-option">
                            <input type="radio" name="mood" value="Ngakak">
                            <span>Ngakak</span>
                        </label>
                    </div>
                </div>

                <div style="margin-bottom: 16px;">
                    <label class="field-label" for="replyMessage">Pesan / Balasan</label>
                    <textarea id="replyMessage" name="pesan" class="textarea" placeholder="Tulis apa aja yang mau kamu sampaikan..." required></textarea>
                </div>

                <button type="submit" class="btn btn-lime btn-block" id="btnSend">
                    KIRIM BALASAN ↗
                </button>

                <div id="responseAlert" class="alert hidden"></div>
            </form>

            <div id="responseSuccess" class="hidden" style="text-align: center; padding: 12px 4px;">
                <span class="tag tag-lime" style="margin-bottom: 12px;">TERKIRIM!</span>
                <h2 class="font-display title-md" style="margin-bottom: 8px;">
                    MAKASIH BANYAK!
                </h2>
                <p class="text-sm">
                    Balasanmu sudah diterima dengan aman. Semoga harimu selalu menyenangkan!
                </p>
            </div>
        </div>
    </section>

    <footer class="footer">
        <span class="brand-pill" style="font-size:0.62rem;">PRIVATE</span>
        <span>POWERED BY FORMSPREE</span>
    </footer>
    <audio id="responseMusic" src="/audio/Alex%20Crichton%20-%20What%20If%20I%20Call.mp3" autoplay loop preload="auto" playsinline></audio>
@endsection

@push('scripts')
<script>
    const responseMusic = document.getElementById('responseMusic');

    async function tryPlayResponseMusic() {
        try {
            await responseMusic.play();
        } catch (err) {
            if (err.name !== 'NotAllowedError') {
                console.error('Gagal memutar lagu:', err);
            }
        }
    }

    tryPlayResponseMusic();
    document.addEventListener('touchstart', () => {
        if (responseMusic.paused) tryPlayResponseMusic();
    }, { once: true, passive: true });
    document.addEventListener('click', () => {
        if (responseMusic.paused) tryPlayResponseMusic();
    }, { once: true });

    const form = document.getElementById('responseForm');
    const btnSend = document.getElementById('btnSend');
    const alertBox = document.getElementById('responseAlert');
    const successBox = document.getElementById('responseSuccess');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        alertBox.classList.add('hidden');
        btnSend.disabled = true;
        btnSend.textContent = 'MENGIRIM...';

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 'Accept': 'application/json' },
            });

            if (res.ok) {
                form.classList.add('hidden');
                successBox.classList.remove('hidden');
            } else {
                const err = await res.json().catch(() => ({}));
                alertBox.textContent = err.errors?.[0]?.message || 'Gagal mengirim. Pastikan URL Formspree sudah benar.';
                alertBox.className = 'alert alert-error';
                alertBox.classList.remove('hidden');
                btnSend.disabled = false;
                btnSend.textContent = 'KIRIM BALASAN ↗';
            }
        } catch (err) {
            alertBox.textContent = 'Koneksi bermasalah. Coba kirim ulang sebentar lagi.';
            alertBox.className = 'alert alert-error';
            alertBox.classList.remove('hidden');
            btnSend.disabled = false;
            btnSend.textContent = 'KIRIM BALASAN ↗';
        }
    });
</script>
@endpush