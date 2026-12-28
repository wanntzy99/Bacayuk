# PRD — BacaYuk (Toko Buku Online Lokal)
> Product Requirements Document (MVP)

## 1. Tujuan & Ringkasan Masalah
BacaYuk adalah platform e-commerce buku lokal yang menyederhanakan proses pembelian buku fisik dengan antarmuka bersih dan alur transaksi terstruktur. MVP ini bertujuan memvalidasi kebutuhan dasar pembeli untuk menemukan, membeli, dan melacak pesanan, serta memberikan alat bagi admin untuk mengelola katalog dan status pengiriman secara manual namun efisien dalam lingkungan localhost. Nilai inti terletak pada kemudahan navigasi katalog dan transparansi status pesanan.

## 2. Target Pengguna
*   **Pembeli (End-User):** Pencari buku yang membutuhkan filter kategori/penerbit yang akurat, simulasi biaya kirim yang jelas, dan kemampuan melacak resi setelah pembayaran transfer bank.
*   **Admin Toko:** Pengelola konten yang memerlukan dashboard sederhana untuk CRUD buku/promo dan pembaruan status pesanan dari "Menunggu Pembayaran" menjadi "Dikirim".

## 3. Fitur Utama & Alur Pengguna
Fitur kunci mencakup Autentikasi berbasis peran, Katalog dengan filter dinamis, Keranjang & Checkout dengan validasi stok, Simulasi Pembayaran Transfer Bank, dan Dashboard Admin untuk manajemen pesanan.

```mermaid
graph TD
    A[Pengguna] -->|Login/Register| B(Katalog Buku)
    B -->|Filter Kategori/Penerbit| C[Detail Buku]
    C -->|Tambah ke Keranjang| D[Keranjang Belanja]
    D -->|Checkout + Kode Promo| E[Metode: Transfer Bank]
    E -->|Konfirmasi Manual| F[Status: Menunggu Verifikasi]
    G[Admin] -->|Verifikasi Bukti/Transfer| H[Update Status: Diproses/Dikirim]
    H -->|Input Nomor Resi| I[Pengguna Lacak Pesanan]
    I -->|Beri Ulasan| J[Ulasan Buku]
```