<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Image;

#[Signature('app:optimize-quiz-image {path : Path gambar relatif terhadap folder public} {--max=1200 : Ukuran maksimum sisi gambar} {--quality=80 : Kualitas WebP dari 1 sampai 100}')]
#[Description('Mengoptimalkan gambar kuis menjadi WebP tanpa mengubah gambar asli.')]
class OptimizeQuizImage extends Command
{
    public function handle(): int
    {
        // Mengambil lokasi gambar
        $relativePath = $this->argument('path');

        $publicRoot = realpath(public_path());

        $sourcePath = realpath(
            public_path($relativePath)
        );

        // Memastikan file ditemukan
        if (!$publicRoot || !$sourcePath || !is_file($sourcePath)) {
            $this->error('Gambar tidak ditemukan di dalam folder public.');

            return self::FAILURE;
        }

        // Memastikan file berada di dalam folder public
        $publicPrefix = rtrim($publicRoot, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR;

        if (!str_starts_with($sourcePath, $publicPrefix)) {
            $this->error('Lokasi gambar tidak valid.');

            return self::FAILURE;
        }

        // Memeriksa format gambar
        $extension = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));

        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $this->error('Format yang didukung: JPG, JPEG, PNG, dan WebP.');

            return self::FAILURE;
        }

        // Mengambil pengaturan optimasi
        $maxSize = (int) $this->option('max');
        $quality = (int) $this->option('quality');

        if ($maxSize < 100 || $maxSize > 4000) {
            $this->error('Ukuran maksimum harus antara 100 sampai 4000 piksel.');

            return self::FAILURE;
        }

        if ($quality < 1 || $quality > 100) {
            $this->error('Kualitas harus antara 1 sampai 100.');

            return self::FAILURE;
        }

        try {
            $originalSize = filesize($sourcePath);

            // Mengoptimalkan gambar
            $optimizedImage = Image::fromPath($sourcePath)
                ->orient()
                ->scale($maxSize, $maxSize)
                ->toWebp()
                ->quality($quality);

            // Mengambil hasil gambar
            $imageBytes = $optimizedImage->toBytes();

            // Menyimpan hasil pada folder terpisah
            $outputDirectory = dirname($sourcePath)
                . DIRECTORY_SEPARATOR
                . 'optimized';

            if (!is_dir($outputDirectory)) {
                if (!mkdir($outputDirectory, 0755, true) && !is_dir($outputDirectory)) {
                    $this->error('Gagal membuat folder hasil optimasi.');

                    return self::FAILURE;
                }
            }

            $fileName = pathinfo($sourcePath, PATHINFO_FILENAME)
                . '.webp';

            $outputPath = $outputDirectory
                . DIRECTORY_SEPARATOR
                . $fileName;

            $written = file_put_contents($outputPath, $imageBytes);

            if ($written === false) {
                $this->error('Gagal menyimpan gambar hasil optimasi.');

                return self::FAILURE;
            }

            // Menghitung ukuran sebelum dan sesudah optimasi
            $difference = $originalSize - $written;

            $this->newLine();
            $this->info('Gambar berhasil dioptimalkan!');

            $this->table(
                ['Informasi', 'Hasil'],
                [
                    ['Ukuran asli', number_format($originalSize / 1024, 2) . ' KB'],
                    ['Ukuran hasil', number_format($written / 1024, 2) . ' KB'],
                    ['Format hasil', 'WebP'],
                    ['Resolusi maksimum', $maxSize . ' x ' . $maxSize . ' px'],
                    ['Kualitas', $quality . '%'],
                ]
            );

            if ($originalSize > 0 && $difference > 0) {
                $percentage = round(
                    ($difference / $originalSize) * 100,
                    2
                );

                $this->info("Ukuran gambar berkurang {$percentage}%.");
            } else {
                $this->warn('Ukuran hasil tidak lebih kecil dari gambar asli.');
            }

            $outputRelativePath = str_replace(
                $publicPrefix,
                '',
                $outputPath
            );

            $this->info("Lokasi hasil: public/{$outputRelativePath}");
            $this->comment('Gambar asli tetap aman dan tidak diubah.');

            return self::SUCCESS;

        } catch (\Throwable $exception) {
            $this->error('Optimasi gagal: ' . $exception->getMessage());

            return self::FAILURE;
        }
    }
}
