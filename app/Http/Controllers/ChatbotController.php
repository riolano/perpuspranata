<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function message(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $apiKey = config('services.openai.key');

        if (!$apiKey || stripos($apiKey, 'your_openai_api_key') !== false) {
            $fallbackAnswer = $this->fallbackReply($validated['message']);
            return response()->json([
                'message' => $fallbackAnswer,
            ]);
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'Content-Type' => 'application/json',
            ])->post('https://api.openai.com/v1/chat/completions', [
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'Anda adalah asisten perpustakaan yang membantu pengguna dengan jawaban ringkas, jelas, dan sopan dalam bahasa Indonesia.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $validated['message'],
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 400,
            ]);

            if ($response->failed()) {
                $fallbackAnswer = $this->fallbackReply($validated['message']);
                return response()->json([
                    'message' => $fallbackAnswer,
                ]);
            }

            $answer = $response->json('choices.0.message.content');

            return response()->json([
                'message' => trim($answer ?? 'Maaf, belum ada jawaban dari AI.'),
            ]);
        } catch (\Exception $exception) {
            $fallbackAnswer = $this->fallbackReply($validated['message']);
            return response()->json([
                'message' => $fallbackAnswer,
            ]);
        }
    }

    private function fallbackReply(string $message): string
    {
        $text = strtolower(trim($message));

        $rules = [
            ['keywords' => ['pinjam', 'cara pinjam', 'peminjaman'], 'answer' => 'Untuk pinjam buku, buka halaman Katalog Buku dan klik tombol Pinjam. Pastikan Anda sudah login terlebih dahulu.'],
            ['keywords' => ['denda', 'bayar', 'penalty', 'tagihan'], 'answer' => 'Denda dapat dilihat di halaman Denda. Jika ada tagihan, gunakan tombol Bayar di sebelah denda yang muncul.'],
            ['keywords' => ['katalog', 'buku', 'cari', 'daftar buku'], 'answer' => 'Buka halaman Katalog Buku untuk melihat semua buku yang tersedia. Anda bisa mencari judul atau penulis.'],
            ['keywords' => ['login', 'masuk', 'akun'], 'answer' => 'Gunakan email dan password yang terdaftar. Jika Anda admin, pilih login sebagai Admin di halaman login.'],
            ['keywords' => ['admin', 'kelola', 'anggota'], 'answer' => 'Halaman Admin bisa diakses oleh admin setelah login. Di sana Anda bisa mengelola buku dan anggota.'],
            ['keywords' => ['halo', 'hai', 'hi', 'hello'], 'answer' => 'Halo! Bagaimana saya bisa membantu Anda hari ini?'],
            ['keywords' => ['terima kasih', 'thanks', 'makasih'], 'answer' => 'Sama-sama! Kalau ada pertanyaan lain, silakan tanya lagi.'],
        ];

        foreach ($rules as $rule) {
            foreach ($rule['keywords'] as $keyword) {
                if (strpos($text, $keyword) !== false) {
                    return $rule['answer'];
                }
            }
        }

        if (strpos($text, 'buku') !== false && strpos($text, 'apakah') !== false) {
            return 'Coba tanyakan judul atau penulis buku yang Anda cari. Lihat halaman Katalog Buku untuk informasi lebih lanjut.';
        }

        return 'Maaf, saya belum mengerti pertanyaan Anda. Coba tanyakan tentang katalog buku, peminjaman, atau denda.';
    }
}


