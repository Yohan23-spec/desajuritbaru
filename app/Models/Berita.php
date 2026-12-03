<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    // Mengizinkan pengisian data pada kolom-kolom ini
    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'excerpt',
        'content',
        'author',
    ];

    /**
     * URL gambar yang aman dipakai di semua lingkungan.
     *
     * Data baru disimpan sebagai path relatif (contoh: berita/foto.jpg),
     * sedangkan data lama bisa berisi URL absolut localhost. Accessor ini
     * menormalkan keduanya sehingga gambar tetap tampil setelah pindah host.
     */
    public function getImageUrlAttribute(): string
    {
        $image = trim((string) ($this->attributes['image'] ?? ''));

        if ($image === '') {
            return 'https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=800&q=80';
        }

        // URL eksternal (Unsplash/CDN) dipakai apa adanya.
        if (preg_match('#^https?://#i', $image)) {
            // Khusus data lama yang menunjuk ke localhost, ambil path storage-nya.
            if (preg_match('#^https?://(?:127\.0\.0\.1|localhost)(?::\d+)?/storage/(.+)$#i', $image, $matches)) {
                return asset('storage/' . ltrim($matches[1], '/'));
            }

            return $image;
        }

        // Data baru: path relatif di disk public.
        $path = ltrim($image, '/');
        $path = preg_replace('#^storage/#i', '', $path);

        return asset('storage/' . $path);
    }
}