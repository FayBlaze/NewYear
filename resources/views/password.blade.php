@extends('layouts.app')

@section('title', 'a key')

@section('content')
    <header class="topbar">
        <span class="brand-pill">❄ NEW-YEAR.EDITION</span>
        <span class="tag tag-pink" id="stepBadge">01 / 02</span>
    </header>

    <section class="auth-center">
        <div>
            <!-- <span class="tag tag-pink">PRIVATE ACCESS</span> -->
            <h1 class="font-display title-xl title-lines" style="margin-top: 12px; margin-bottom: 24px;">
                <span class="title-word">SELAMAT</span>
                <span class="title-word title-word-spread title-word-tahun">
                    <span>T</span><span>A</span><span>H</span><span>U</span><span>N</span>
                </span>
                <span class="title-word title-word-spread title-word-baru">
                    <span>B</span><span>A</span><span>R</span><span>U</span>
                </span>
            </h1>
            <p class="text-sm" style="margin-top: 8px;">
                disclaimer: ini sebenarnya udah gw buat jauh sebelum kejadian malam itu yak,
                cuma karena dibuang sayang, ya tetap gw kirim aja deh, dengan beberapa perubahan
                he he he
            </p>
        </div>

        <div class="card" id="passwordCard">
            {{-- STEP 1 --}}
            <div class="step-panel active" id="step1">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <span class="tag tag-purple">PERTANYAAN 1</span>
                    <span class="text-xs" style="font-weight:700;">STEP 1</span>
                </div>

                <p class="text-sm" style="font-weight:700; margin-bottom:14px;">
                    {{ $hint1 }}
                </p>

                <form id="formStep1" autocomplete="off">
                    <label class="field-label" for="inputPass1">Password Pertama</label>
                    <div class="input-wrap">
                        <input id="inputPass1" type="password" class="input" placeholder="Ketik jawaban..." required>
                        <button type="button" class="eye-btn" data-toggle="inputPass1">SHOW</button>
                    </div>

                    <button type="submit" class="btn btn-lime btn-block" id="btnCheck1" style="margin-top:14px;">
                        CEK JAWABAN ↗
                    </button>
                </form>

                <div id="alertStep1" class="alert hidden"></div>

                <button type="button" class="btn btn-pink btn-block hidden" id="btnNext" style="margin-top:12px;">
                    NEXT →
                </button>
            </div>

            {{-- STEP 2 --}}
            <div class="step-panel" id="step2">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <span class="tag tag-purple">PERTANYAAN 2</span>
                    <span class="text-xs" style="font-weight:700;">TERAKHIR</span>
                </div>

                <p class="text-sm" style="font-weight:700; margin-bottom:14px;">
                    {{ $hint2 }}
                </p>

                <form id="formStep2" autocomplete="off">
                    <label class="field-label" for="inputPass2">Password Kedua</label>
                    <div class="input-wrap">
                        <input id="inputPass2" type="password" class="input" placeholder="Ketik jawaban..." required>
                        <button type="button" class="eye-btn" data-toggle="inputPass2">SHOW</button>
                    </div>

                    <button type="submit" class="btn btn-purple btn-block" id="btnCheck2" style="margin-top:14px;">
                        BUKA UCAPAN →
                    </button>
                </form>

                <div id="alertStep2" class="alert hidden"></div>
            </div>
        </div>

        <div class="dots" aria-label="Progress">
            <span class="dot active" id="dot1"></span>
            <span class="dot" id="dot2"></span>
        </div>
    </section>

    <footer class="footer">
        <span class="brand-pill" style="font-size:0.62rem;">TO MANNA</span>
        <span>//MADE BY HEART</span>
    </footer>
@endsection

@push('scripts')
<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const card = document.getElementById('passwordCard');

    // Show/hide password toggle
    document.querySelectorAll('[data-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.toggle);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? 'HIDE' : 'SHOW';
        });
    });

    function showAlert(el, message, isOk) {
        el.textContent = message;
        el.className = 'alert ' + (isOk ? 'alert-ok' : 'alert-error');
        el.classList.remove('hidden');
    }

    function shakeCard() {
        card.classList.remove('shake');
        void card.offsetWidth;
        card.classList.add('shake');
    }

    async function submitPassword(step, password) {
        const res = await fetch('/verify-password', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ step, password }),
        });

        const data = await res.json();
        return { ok: res.ok && data.ok, data };
    }

    // Step 1
    const formStep1 = document.getElementById('formStep1');
    const alertStep1 = document.getElementById('alertStep1');
    const btnCheck1 = document.getElementById('btnCheck1');
    const btnNext = document.getElementById('btnNext');

    formStep1.addEventListener('submit', async (e) => {
        e.preventDefault();
        btnCheck1.disabled = true;
        btnCheck1.textContent = 'MENGECEK...';

        const { ok, data } = await submitPassword(1, document.getElementById('inputPass1').value);

        if (ok) {
            showAlert(alertStep1, data.message, true);
            document.getElementById('inputPass1').disabled = true;
            btnCheck1.classList.add('hidden');
            btnNext.classList.remove('hidden');
        } else {
            showAlert(alertStep1, data.message || 'Gagal memverifikasi.', false);
            shakeCard();
            btnCheck1.disabled = false;
            btnCheck1.textContent = 'CEK JAWABAN ↗';
        }
    });

    // Tombol Next ke Step 2
    btnNext.addEventListener('click', () => {
        document.getElementById('step1').classList.remove('active');
        document.getElementById('step2').classList.add('active');
        document.getElementById('dot1').classList.remove('active');
        document.getElementById('dot2').classList.add('active');
        document.getElementById('stepBadge').textContent = '02 / 02';
        document.getElementById('inputPass2').focus();
    });

    // Step 2
    const formStep2 = document.getElementById('formStep2');
    const alertStep2 = document.getElementById('alertStep2');
    const btnCheck2 = document.getElementById('btnCheck2');

    formStep2.addEventListener('submit', async (e) => {
        e.preventDefault();
        btnCheck2.disabled = true;
        btnCheck2.textContent = 'MEMBUKA...';

        const { ok, data } = await submitPassword(2, document.getElementById('inputPass2').value);

        if (ok) {
            showAlert(alertStep2, data.message, true);
            setTimeout(() => {
                window.location.href = data.redirect || '/ucapan';
            }, 650);
        } else {
            showAlert(alertStep2, data.message || 'Gagal memverifikasi.', false);
            shakeCard();
            btnCheck2.disabled = false;
            btnCheck2.textContent = 'BUKA UCAPAN →';
        }
    });
</script>
@endpush