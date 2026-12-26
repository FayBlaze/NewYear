<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BirthdayController extends Controller
{
    public function showPassword()
    {
        // Reset progres step saat halaman password dibuka ulang dari awal
        session()->forget('birthday_step_1');

        return view('password', [
            'hint1' => config('birthday.hint_1'),
            'hint2' => config('birthday.hint_2'),
        ]);
    }

    public function verifyPassword(Request $request)
    {
        $request->validate([
            'step' => 'required|in:1,2',
            'password' => 'required|string',
        ]);

        $step = (int) $request->input('step');
        $input = mb_strtolower(trim($request->input('password')));

        if ($step === 1) {
            $expected = mb_strtolower(trim((string) config('birthday.password_1')));

            if (hash_equals($expected, $input)) {
                session(['birthday_step_1' => true]);

                return response()->json([
                    'ok' => true,
                    'message' => 'Benar! Tekan tombol Next untuk lanjut.',
                ]);
            }

            return response()->json([
                'ok' => false,
                'message' => 'Hmm, belum tepat. Coba ingat lagi!',
            ], 422);
        }

        // Pastikan step 1 sudah terverifikasi agar tidak bisa di-bypass
        if (! session('birthday_step_1')) {
            return response()->json([
                'ok' => false,
                'message' => 'Selesaikan password pertama dulu ya.',
            ], 403);
        }

        $expected = mb_strtolower(trim((string) config('birthday.password_2')));

        if (hash_equals($expected, $input)) {
            session(['birthday_unlocked' => true]);
            session()->forget('birthday_step_1');

            return response()->json([
                'ok' => true,
                'message' => 'Berhasil! Membuka kado...',
                'redirect' => '/ucapan',
            ]);
        }

        return response()->json([
            'ok' => false,
            'message' => 'Masih salah nih, coba cek clue-nya lagi!',
        ], 422);
    }

    public function showUcapan()
    {
        if (! session('birthday_unlocked')) {
            return redirect()->route('password');
        }

        $photos = [
            [
                'src' => '/images/foto1.jpg',
                'tag' => 'MEMORI 01',
                'title' => 'Hari Pertama Kita',
                'caption' => 'Masih ingat nggak momen random ini? Salah satu hari paling seru.',
            ],
            [
                'src' => '/images/foto2.jpg',
                'tag' => 'MEMORI 02',
                'title' => 'Tawa Paling Keras',
                'caption' => 'Entah kenapa kalau sudah kumpul selalu lupa waktu.',
            ],
            [
                'src' => '/images/foto3.jpg',
                'tag' => 'MEMORI 03',
                'title' => 'Favorit Sepanjang Masa',
                'caption' => 'Semoga lebih banyak lagi foto kayak gini di umur barumu.',
            ],
        ];

        return view('ucapan', compact('photos'));
    }

    public function showResponse()
    {
        return view('response', [
            'formspreeUrl' => config('birthday.formspree_url'),
        ]);
    }
}