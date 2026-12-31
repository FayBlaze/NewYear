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
            'prologue' => [
                'src' => '/images/prologue.jpg',
                'title' => 'PROLOGUE',
            ],
            'chapter-12' => [
                'src' => '/images/chapter-12.jpg',
                'title' => 'CHAPTER 12',
            ],
            'a-tragedy' => [
                'src' => '/images/a-tragedy.jpg',
                'title' => 'A TRAGEDY',
            ],
            'bravery-for-confession' => [
                'src' => '/images/bravery%20for%20confession.jpg',
                'title' => 'BRAVERY FOR CONFESSION',
            ],
            'the-stormy-sea' => [
                'src' => '/images/the-stormy-sea.png',
                'title' => 'THE STORMY SEA',
            ],
            'acceptances' => [
                'src' => '/images/acceptances.jpg',
                'title' => 'ACCEPTANCES',
            ],
            'yah-putus' => [
                'src' => '/images/yah-putus.jpg',
                'title' => 'EXTRA CHAPTER: YAH PUTUS',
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