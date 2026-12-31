<?php

namespace Database\Seeders;

use App\Models\Story;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $avatarPath = 'avatars/seed-curator.png';
        $avatarBytes = $this->generatePosterPng(
            width: 320,
            height: 320,
            bgTop: [22, 26, 16],
            bgBottom: [52, 74, 18],
            accent: [200, 255, 61],
            title: 'FP',
            subtitle: 'CURATOR'
        );
        Storage::disk('public')->put($avatarPath, $avatarBytes);

        $curator = User::updateOrCreate(
            ['email' => 'kurator@flipplay.id'],
            [
                'name' => 'Raka Pratama',
                'role' => 'creator',
                'password' => Hash::make('password123'),
                'bio' => 'Kurator anime cyberpunk & drama melankolis di FlipPlay.',
                'avatar_path' => $avatarPath,
                'avatar_original_name' => 'raka-avatar.png',
                'avatar_size' => strlen($avatarBytes),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@flipplay.id'],
            [
                'name' => 'FlipPlay User',
                'role' => 'user',
                'password' => Hash::make('password123'),
                'bio' => 'Pengguna komunitas FlipPlay.',
            ]
        );

        $seedStories = [
            [
                'title' => 'Midnight Echo',
                'type' => 'Anime',
                'aura' => 'melancholy',
                'genres' => ['Drama', 'Sci-Fi', 'Mystery'],
                'episodes' => 12,
                'score' => 9.1,
                'synopsis' => 'Di kota neon yang tak pernah tidur, seorang teknisi radio menemukan siaran misterius dari masa lalu yang menghubungkan dua dunia.',
                'external_url' => 'https://myanimelist.net/',
                'poster_file' => 'posters/seed-midnight-echo.png',
                'poster_orig' => 'midnight-echo-poster.png',
                'colors' => [[14, 18, 28], [46, 26, 68], [200, 255, 61]],
                'tag' => 'SEASON 01',
                'attachment_file' => 'attachments/seed-midnight-echo-guide.txt',
                'attachment_orig' => 'midnight-echo-episode-guide.txt',
                'attachment_content' => "FlipPlay Curated Guide — Midnight Echo (S1)\n===========================================\nEP 01: Frekuensi 02:14\nEP 02: Gang Lampu Neon\nEP 08: Suara dari Masa Lalu\nEP 12: Gema Terakhir\n\nDisimpan aman pada Private Local Disk (storage/app/private/attachments).\n",
            ],
            [
                'title' => 'Neon Ronin: Overdrive',
                'type' => 'Anime',
                'aura' => 'high-energy',
                'genres' => ['Action', 'Cyberpunk', 'Adventure'],
                'episodes' => 24,
                'score' => 8.8,
                'synopsis' => 'Pendekar cyber terakhir di distrik vertikal Neo-Jakarta melawan korporasi sindikat dengan katana berenergi plasma.',
                'external_url' => 'https://myanimelist.net/',
                'poster_file' => 'posters/seed-neon-ronin.png',
                'poster_orig' => 'neon-ronin-poster.png',
                'colors' => [[32, 14, 18], [90, 24, 34], [255, 116, 85]],
                'tag' => 'ACTION 24 EP',
                'attachment_file' => null,
                'attachment_orig' => null,
                'attachment_content' => null,
            ],
            [
                'title' => 'Arsip Senja Kyoto',
                'type' => 'Light Novel',
                'aura' => 'binge-mode',
                'genres' => ['Slice of Life', 'Supernatural', 'Drama'],
                'episodes' => 26,
                'score' => 8.9,
                'synopsis' => 'Kumpulan catatan penjaga perpustakaan tua yang menyimpan kenangan pengunjungnya di balik rak kayu beraroma hujan.',
                'external_url' => 'https://myanimelist.net/',
                'poster_file' => 'posters/seed-senja-kyoto.png',
                'poster_orig' => 'arsip-senja-kyoto.png',
                'colors' => [[18, 28, 24], [38, 68, 56], [244, 244, 237]],
                'tag' => 'MARATON 26 EP',
                'attachment_file' => 'attachments/seed-senja-kyoto-notes.txt',
                'attachment_orig' => 'arsip-senja-kyoto-ringkasan.txt',
                'attachment_content' => "FlipPlay Curated Notes — Arsip Senja Kyoto\n==========================================\nRekomendasi maraton akhir pekan untuk suasana tenang.\nTotal bab adaptasi: 26 episode.\n",
            ],
        ];

        foreach ($seedStories as $item) {
            $png = $this->generatePosterPng(
                width: 600,
                height: 800,
                bgTop: $item['colors'][0],
                bgBottom: $item['colors'][1],
                accent: $item['colors'][2],
                title: strtoupper($item['title']),
                subtitle: $item['tag']
            );
            Storage::disk('public')->put($item['poster_file'], $png);

            $attSize = null;
            if ($item['attachment_file'] && $item['attachment_content']) {
                Storage::disk('local')->put($item['attachment_file'], $item['attachment_content']);
                $attSize = strlen($item['attachment_content']);
            }

            Story::updateOrCreate(
                ['user_id' => $curator->id, 'title' => $item['title']],
                [
                    'type' => $item['type'],
                    'aura' => $item['aura'],
                    'genres' => $item['genres'],
                    'episodes' => $item['episodes'],
                    'score' => $item['score'],
                    'synopsis' => $item['synopsis'],
                    'external_url' => $item['external_url'],
                    'poster_path' => $item['poster_file'],
                    'poster_original_name' => $item['poster_orig'],
                    'poster_mime' => 'image/png',
                    'poster_size' => strlen($png),
                    'attachment_path' => $item['attachment_file'],
                    'attachment_original_name' => $item['attachment_orig'],
                    'attachment_mime' => $item['attachment_file'] ? 'text/plain' : null,
                    'attachment_size' => $attSize,
                ]
            );
        }
    }

    /**
     * Membuat gambar PNG poster bergaya modern untuk data seed awal.
     *
     * @param  array{int, int, int}  $bgTop
     * @param  array{int, int, int}  $bgBottom
     * @param  array{int, int, int}  $accent
     */
    private function generatePosterPng(
        int $width,
        int $height,
        array $bgTop,
        array $bgBottom,
        array $accent,
        string $title,
        string $subtitle
    ): string {
        $img = imagecreatetruecolor($width, $height);
        imagesavealpha($img, true);

        for ($y = 0; $y < $height; $y++) {
            $ratio = $y / max(1, $height - 1);
            $r = (int) round($bgTop[0] + ($bgBottom[0] - $bgTop[0]) * $ratio);
            $g = (int) round($bgTop[1] + ($bgBottom[1] - $bgTop[1]) * $ratio);
            $b = (int) round($bgTop[2] + ($bgBottom[2] - $bgTop[2]) * $ratio);
            $color = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $width, $y, $color);
        }

        $accentCol = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]);
        $softGlow = imagecolorallocatealpha($img, $accent[0], $accent[1], $accent[2], 105);
        $gridLine = imagecolorallocatealpha($img, 255, 255, 255, 114);
        $white = imagecolorallocate($img, 244, 244, 237);
        $dark = imagecolorallocate($img, 16, 17, 13);

        // Dekorasi geometris orbital
        imagefilledellipse($img, (int) ($width * 0.78), (int) ($height * 0.24), (int) ($width * 0.65), (int) ($width * 0.65), $softGlow);
        imageellipse($img, (int) ($width * 0.5), (int) ($height * 0.48), (int) ($width * 0.72), (int) ($width * 0.72), $gridLine);
        imageellipse($img, (int) ($width * 0.5), (int) ($height * 0.48), (int) ($width * 0.46), (int) ($width * 0.46), $accentCol);

        // Garis frame tipografi
        imagerectangle($img, 26, 26, $width - 27, $height - 27, $gridLine);
        imagefilledrectangle($img, 42, 46, 180, 74, $accentCol);
        imagestring($img, 4, 54, 52, substr($subtitle, 0, 14), $dark);

        // Judul di bagian bawah
        $lines = explode("\n", wordwrap($title, 18, "\n", true));
        $startY = $height - 120 - (count($lines) * 20);
        foreach ($lines as $idx => $line) {
            imagestring($img, 5, 42, $startY + ($idx * 24), $line, $white);
        }
        imagestring($img, 3, 42, $height - 56, 'FLIPPLAY COMMUNITY STORAGE', $accentCol);

        ob_start();
        imagepng($img);
        $binary = (string) ob_get_clean();
        imagedestroy($img);

        return $binary;
    }
}
