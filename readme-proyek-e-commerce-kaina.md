# KAINA — Minimalist Apparel E-Commerce

**KAINA** adalah aplikasi web *e-commerce* minimalis yang berfokus pada penjualan baju (*Shirts*) dan celana (*Pants*). Dirancang dengan tampilan *clean*, lapang (*whitespace*), dan responsif (*mobile-first* & *PWA-ready*) agar nyaman digunakan di desktop maupun *smartphone*.

---

## ✨ Fitur Utama

### Storefront (Customer)

* **Katalog Responsif:** Tampilan *grid* otomatis (4 kolom di desktop, 2 kolom di HP).
* **Filter & Sorting:** Filter horizontal berdasarkan kategori (*Shirts/Pants*), ukuran, warna, dan harga (*slide-over drawer* di HP).
* **Product Detail Page (PDP):** Galeri foto studio, pemilih varian warna (*swatch*) & ukuran (*S, M, L, XL*), *Size Guide*, dan cek stok *real-time*.
* **Slide-over Cart:** Ubah kuantitas dan hapus item langsung tanpa *reload* halaman.
* **Checkout & Pelacakan:** Perhitungan ongkir otomatis (RajaOngkir), pembayaran (Midtrans/Xendit), dan pelacakan nomor resi pesanan.

### Back-Office (Admin)

* **Dashboard Laporan:** Ringkasan omzet, jumlah pesanan masuk, dan peringatan stok menipis.
* **Manajemen Produk & Varian:** CRUD produk beserta manajemen stok per kombinasi warna dan ukuran (`product_variants`).
* **Manajemen Pesanan:** Pembaruan status pesanan (`Pending` → `Paid` → `Processing` → `Shipped` → `Completed`) dan input nomor resi.

---

## 🛠️ Tech Stack

| Lapisan | Teknologi |
| :--- | :--- |
| **Environment Lokal** | Laragon (Full) + Composer |
| **Backend Framework** | Laravel |
| **Database** | MySQL |
| **Frontend & Styling** | Blade + Tailwind CSS + Vite |
| **Interaktivitas** | Alpine.js |
| **Ikon** | Lucide Icons / Heroicons |
| **Integrasi Eksternal** | Midtrans/Xendit (Payment) & RajaOngkir (Shipping) |
| **Mobile Experience** | Progressive Web App (PWA) |

---

## 👥 Role Pengguna

1. **`customer`** — Pelanggan yang berbelanja, melakukan *checkout*, dan memantau pesanan.
2. **`admin`** — Pengelola toko yang mengatur katalog, stok varian, pesanan, dan laporan.

---

## 🚀 Cara Instalasi & Menjalankan (Lokal)

1. **Buat Project Laravel Baru** (jika belum ada):

   ```bash
   composer create-project laravel/laravel kaina-ecommerce
   cd kaina-ecommerce
   ```

2. **Install Dependensi Frontend & Tailwind CSS:**

   ```bash
   npm install
   npm install alpinejs
   ```

3. **Konfigurasi Environment:** Salin file `.env.example` menjadi `.env`, lalu sesuaikan koneksi database MySQL Anda:

   ```env
   APP_NAME=KAINA
   APP_URL=http://kaina-ecommerce.test
   
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kaina_ecommerce
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Key & Jalankan Migrasi:**

   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate
   ```

5. **Jalankan Server Development:**

   ```bash
   npm run dev
   ```

   Buka `http://kaina-ecommerce.test` (via Laragon) atau jalankan `php artisan serve` untuk akses di `http://127.0.0.1:8000`.

---

## 📁 Struktur Proyek Utama

```text
kaina-ecommerce/
├── app/
│   ├── Http/Controllers/
│   │   ├── Storefront/          # Home, Product, Cart, Checkout
│   │   └── Admin/               # Dashboard, Product, Order
│   ├── Models/                  # User, Category, Product, ProductVariant, Order, dll.
│   └── Services/                # PaymentService & ShippingService
├── public/
│   ├── manifest.json            # Konfigurasi PWA
│   └── images/                  # Aset statis (logo, hero banner)
├── resources/views/
│   ├── layouts/                 # app.blade.php & admin.blade.php
│   ├── storefront/              # home, catalog, product-detail, checkout
│   └── admin/                   # dashboard, products/, orders/
└── routes/
    ├── web.php                  # Route storefront & admin
    └── api.php                  # Webhook payment gateway
```

---

## 📄 Lisensi

Proyek ini dibuat untuk kebutuhan pengembangan *e-commerce* **KAINA**.