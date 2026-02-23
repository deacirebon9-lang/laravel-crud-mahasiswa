# 📚 Quiz Evaluasi: Controller & Routing (Modul 5)

**Mata Kuliah:** Pemrograman Web Lanjut (Laravel 12)  
**Nama:** [Dea Nova Refalina]  
**NIM:** [43240361]  
**Kampus:** STMIK IKMI Cirebon

---

## 🛠️ Tugas yang Dikerjakan
Implementasi sistem manajemen perpustakaan sederhana dengan fokus pada:
* **Resource Controller:** `BukuController` untuk manajemen CRUD.
* **Resource Routing:** Route `/koleksi` (7 method standar).
* **Data Binding:** Passing array ke Laravel Blade.
* **Dynamic URL:** Parameter ID pada method `show`.

---

## 🛣️ Daftar Route (Routing Table)
Gunakan perintah berikut untuk memverifikasi:
`php artisan route:list --path=koleksi`

| Method | URI | Action | Route Name |
| :--- | :--- | :--- | :--- |
| GET | `/koleksi` | index | koleksi.index |
| GET | `/koleksi/{id}` | show | koleksi.show |
| POST | `/koleksi` | store | koleksi.store |

---

## 🚀 Cara Menjalankan Proyek

1. **Jalankan Server Lokal:**
   ```bash
   php artisan serve