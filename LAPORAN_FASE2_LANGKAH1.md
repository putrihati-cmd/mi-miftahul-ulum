# Laporan Fase 2 - Langkah 1: Arsitektur Sistem Konten

**Tanggal**: 21 Januari 2026  
**Fase**: 2 - Content System  
**Langkah**: 1 - Arsitektur Data  
**Status**: ✅ Selesai  
**Database**: MySQL (`mi_miftahul_ulum`)  
**Migration**: ✅ Berhasil dijalankan

---

## 1. Ringkasan Eksekutif

Pada fase ini, telah dibangun **arsitektur data untuk sistem konten storytelling** yang akan menjadi fondasi untuk website sekolah berkelas internasional. Struktur ini dirancang untuk mendukung konten yang membangun kepercayaan orang tua, bukan sekadar papan pengumuman.

### Filosofi Desain

| Pendekatan Lama | Pendekatan Baru |
|-----------------|-----------------|
| Berita kegiatan | Cerita kehidupan sekolah |
| Laporan acara | Artikel edukatif |
| Pengumuman formal | Konten yang membangun kepercayaan |

---

## 2. Output yang Dihasilkan

### 2.1 File yang Dibuat

| File | Lokasi | Deskripsi |
|------|--------|-----------|
| Migration Posts | `database/migrations/2026_01_21_033003_create_posts_table.php` | Tabel untuk konten dinamis |
| Migration Pages | `database/migrations/2026_01_21_033007_create_pages_table.php` | Tabel untuk halaman naratif |
| Model Post | `app/Models/Post.php` | Eloquent model dengan scopes |
| Model Page | `app/Models/Page.php` | Eloquent model sederhana |

### 2.2 File yang TIDAK Dibuat (Sesuai Scope)

- ❌ Controllers
- ❌ Seeders
- ❌ Views/UI
- ❌ Admin Panel
- ❌ Routes baru

---

## 3. Struktur Tabel Posts

### 3.1 Schema

```sql
CREATE TABLE posts (
    id              BIGINT PRIMARY KEY AUTO_INCREMENT,
    title           VARCHAR(255) NOT NULL,
    slug            VARCHAR(255) UNIQUE NOT NULL,
    excerpt         VARCHAR(500) NULL,
    body            LONGTEXT NOT NULL,
    cover_image     VARCHAR(255) NULL,
    type            ENUM('story', 'article', 'announcement') DEFAULT 'story',
    is_featured     BOOLEAN DEFAULT FALSE,
    published_at    TIMESTAMP NULL,
    created_at      TIMESTAMP,
    updated_at      TIMESTAMP,
    
    INDEX idx_type_published (type, published_at),
    INDEX idx_featured (is_featured)
);
```

### 3.2 Penjelasan Field

| Field | Type | Deskripsi |
|-------|------|-----------|
| `title` | string | Judul konten |
| `slug` | string (unique) | URL-friendly identifier |
| `excerpt` | string (500) | Ringkasan emosional untuk preview |
| `body` | longText | Konten utama (HTML/Markdown) |
| `cover_image` | string (nullable) | Path gambar sampul |
| `type` | enum | Jenis: story, article, announcement |
| `is_featured` | boolean | Ditampilkan di homepage? |
| `published_at` | timestamp | Tanggal publikasi (null = draft) |

### 3.3 Jenis Konten (Type)

| Type | Label | Kegunaan |
|------|-------|----------|
| `story` | Cerita | Kisah kehidupan sekolah, momen siswa |
| `article` | Artikel | Konten edukatif untuk orang tua |
| `announcement` | Pengumuman | Informasi penting sekolah |

---

## 4. Struktur Tabel Pages

### 4.1 Schema

```sql
CREATE TABLE pages (
    id          BIGINT PRIMARY KEY AUTO_INCREMENT,
    title       VARCHAR(255) NOT NULL,
    slug        VARCHAR(255) UNIQUE NOT NULL,
    body        LONGTEXT NOT NULL,
    created_at  TIMESTAMP,
    updated_at  TIMESTAMP
);
```

### 4.2 Contoh Penggunaan

| Slug | Judul Halaman |
|------|---------------|
| `tentang-kami` | Tentang Kami |
| `cara-kami-mendidik` | Cara Kami Mendidik |
| `nilai-dan-budaya` | Nilai & Budaya |
| `profil-kepala-sekolah` | Profil Kepala Sekolah |

---

## 5. Model Post

### 5.1 Fillable Attributes

```php
protected $fillable = [
    'title',
    'slug',
    'excerpt',
    'body',
    'cover_image',
    'type',
    'is_featured',
    'published_at',
];
```

### 5.2 Casting

```php
protected function casts(): array
{
    return [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
    ];
}
```

### 5.3 Query Scopes

| Scope | Contoh Penggunaan | Deskripsi |
|-------|-------------------|-----------|
| `published()` | `Post::published()->get()` | Hanya konten yang sudah dipublish |
| `featured()` | `Post::featured()->get()` | Hanya konten featured |
| `ofType($type)` | `Post::ofType('story')->get()` | Filter berdasarkan type |
| `stories()` | `Post::stories()->get()` | Shortcut untuk type = story |
| `articles()` | `Post::articles()->get()` | Shortcut untuk type = article |
| `announcements()` | `Post::announcements()->get()` | Shortcut untuk type = announcement |

### 5.4 Accessors

| Accessor | Return | Deskripsi |
|----------|--------|-----------|
| `is_published` | boolean | Cek apakah sudah dipublish |
| `url` | string | URL berdasarkan type |
| `type_label` | string | Label dalam Bahasa Indonesia |

### 5.5 Contoh Query

```php
// Ambil 3 cerita terbaru yang featured untuk homepage
$featuredStories = Post::published()
    ->stories()
    ->featured()
    ->latest('published_at')
    ->take(3)
    ->get();

// Ambil semua artikel yang sudah dipublish
$articles = Post::published()
    ->articles()
    ->latest('published_at')
    ->paginate(10);

// Ambil pengumuman terbaru
$latestAnnouncement = Post::published()
    ->announcements()
    ->latest('published_at')
    ->first();
```

---

## 6. Model Page

### 6.1 Fillable Attributes

```php
protected $fillable = [
    'title',
    'slug',
    'body',
];
```

### 6.2 Accessors

| Accessor | Return | Deskripsi |
|----------|--------|-----------|
| `url` | string | URL halaman (`/{slug}`) |

### 6.3 Contoh Query

```php
// Ambil halaman berdasarkan slug
$page = Page::where('slug', 'tentang-kami')->first();

// Render di view
return view('page.show', compact('page'));
```

---

## 7. Langkah Selanjutnya

### Fase 2 - Langkah 2 (Rekomendasi)

1. **Jalankan Migration**
   ```bash
   php artisan migrate
   ```

2. **Buat Seeder** (opsional, untuk testing)
   - Sample stories
   - Sample articles  
   - Sample pages

3. **Buat Routes & Controllers**
   - Route untuk menampilkan post berdasarkan type
   - Route untuk menampilkan page berdasarkan slug

4. **Update Blade Views**
   - Integrasikan data dinamis ke halaman yang sudah ada
   - Homepage menampilkan featured stories

---

## 8. Catatan Teknis

### 8.1 Indexes yang Ditambahkan

```php
$table->index(['type', 'published_at']); // Query filter + sorting
$table->index('is_featured');            // Query homepage
```

### 8.2 Slug Unique Constraint

Kedua tabel menggunakan `slug` sebagai unique identifier untuk URL yang SEO-friendly.

### 8.3 Nullable Fields

| Field | Alasan Nullable |
|-------|-----------------|
| `excerpt` | Tidak semua konten perlu ringkasan |
| `cover_image` | Tidak semua konten punya gambar |
| `published_at` | NULL = draft, tidak dipublish |

---

## 9. Verifikasi

### 9.1 Cek Syntax Migration

```bash
php artisan migrate:status
```

### 9.2 Cek Model Loading

```bash
php artisan tinker
>>> new \App\Models\Post()
>>> new \App\Models\Page()
```

---

## 10. Kesimpulan

Arsitektur data untuk sistem konten storytelling telah selesai dibangun dengan:

- ✅ **2 Tabel**: posts dan pages
- ✅ **2 Model**: Post dan Page dengan Eloquent best practices
- ✅ **Query Scopes**: Untuk filtering yang efisien
- ✅ **Type System**: story, article, announcement
- ✅ **Publishing System**: Draft vs Published via `published_at`
- ✅ **Featured System**: Untuk highlight di homepage

Struktur ini siap digunakan untuk fase selanjutnya, yaitu admin editor dan integrasi dengan tampilan frontend.

---

*Dokumen ini adalah bagian dari dokumentasi proyek MI Miftahul Ulum Tegalsari.*
