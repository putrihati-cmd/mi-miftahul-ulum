# Laporan Fase 3 - Langkah 1: Cover Image Upload

**Tanggal**: 21 Januari 2026  
**Fase**: 3 - Media System  
**Langkah**: 1 - Cover Image Upload  
**Status**: ✅ Selesai

---

## 1. Ringkasan

Sistem upload gambar cover sederhana untuk konten (story, article, announcement) telah berhasil diimplementasikan. Guru dapat dengan mudah menambahkan gambar cover saat membuat atau mengedit konten.

---

## 2. Yang Dikerjakan

### Storage Setup
- ✅ Storage link dibuat: `public/storage` → `storage/app/public`
- ✅ Folder penyimpanan: `/storage/posts/`

### Controller Update
File: `app/Http/Controllers/Admin/PostController.php`

| Method | Fitur Upload |
|--------|--------------|
| `store()` | Upload gambar baru |
| `update()` | Replace/hapus gambar |
| `destroy()` | Hapus gambar saat delete post |
| `deleteOldCover()` | Helper hapus file lama |

### Validasi
```php
'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
```

### Form Update
| File | Perubahan |
|------|-----------|
| `admin/post/create.blade.php` | + File input + Preview |
| `admin/post/edit.blade.php` | + File input + Preview + Remove button |

---

## 3. Cara Kerja

### Upload Baru (Create)
1. User pilih gambar via file input
2. Preview langsung tampil
3. Saat submit, gambar disimpan ke `/storage/posts/`
4. Path disimpan ke field `cover_image`

### Update Gambar (Edit)
1. Gambar lama ditampilkan
2. User bisa:
   - Upload gambar baru (replace)
   - Klik X untuk hapus gambar
3. Gambar lama otomatis dihapus dari storage

### Hapus Post
- Gambar cover otomatis dihapus dari storage

---

## 4. Path Penyimpanan

```
/storage/app/public/posts/
└── 1737443123_aBc123xyz.jpg
```

Database menyimpan:
```
/storage/posts/1737443123_aBc123xyz.jpg
```

---

## 5. Frontend Display

Gambar cover sudah tampil di:
- ✅ Homepage cards (featured stories/articles)
- ✅ Post listing pages
- ✅ Post detail pages

Fallback jika tidak ada gambar:
- Gradient placeholder dengan icon

---

## 6. File yang Dimodifikasi

| File | Perubahan |
|------|-----------|
| `app/Http/Controllers/Admin/PostController.php` | Upload logic |
| `resources/views/admin/post/create.blade.php` | File input + preview |
| `resources/views/admin/post/edit.blade.php` | File input + preview + remove |

---

## 7. Keamanan

- ✅ Validasi tipe file (hanya image)
- ✅ Validasi format (jpg, jpeg, png, webp)
- ✅ Validasi ukuran (max 2MB)
- ✅ Nama file random (mencegah overwrite)
- ✅ File lama dihapus saat replace

---

*Dokumen ini adalah bagian dari dokumentasi proyek MI Miftahul Ulum Tegalsari.*
