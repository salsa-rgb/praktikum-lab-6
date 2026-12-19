# ANALISIS KEBUTUHAN SISTEM
## SMART INVENTORY REPLENISHMENT

### 1. Pendahuluan

Smart Inventory Replenishment merupakan sistem berbasis web yang dirancang untuk membantu proses pengelolaan persediaan barang. Sistem ini bertujuan mempermudah pemantauan stok, pencatatan transaksi persediaan, pemberian notifikasi pengisian ulang stok, serta pengendalian nilai persediaan.

### 2. Latar Belakang

Pengelolaan persediaan secara manual atau menggunakan spreadsheet terpisah dapat menimbulkan kesalahan pencatatan, keterlambatan pembaruan informasi, dan kesulitan dalam memantau kondisi stok.

Stok yang terlalu rendah dapat menyebabkan kebutuhan pelanggan tidak terpenuhi, sedangkan stok berlebih dapat meningkatkan biaya penyimpanan dan mengikat modal. Oleh karena itu, diperlukan sistem terpusat yang dapat membantu pengelolaan persediaan secara lebih efektif.

### 3. Tujuan Sistem

Sistem ini dikembangkan untuk:

1. Mempermudah pemantauan jumlah stok barang.
2. Membantu pencatatan barang masuk dan barang keluar.
3. Memberikan notifikasi ketika stok mencapai batas minimum.
4. Menyediakan informasi persediaan melalui dashboard.
5. Membantu pengendalian nilai dan biaya persediaan.
6. Mengatur akses pengguna berdasarkan peran masing-masing.

### 4. Pengguna Sistem

Pengguna sistem yang diusulkan terdiri dari:

| Pengguna | Tanggung Jawab |
|---|---|
| Administrator | Mengelola akun pengguna dan hak akses sistem. |
| Pengelola Persediaan | Mengelola data barang serta transaksi barang masuk dan keluar. |
| Manajemen | Memantau kondisi persediaan dan informasi nilai stok. |

*Catatan: Pembagian peran ini masih perlu dikonfirmasi bersama klien dan tim.*

### 5. Kebutuhan Fungsional

| Kode | Kebutuhan |
|---|---|
| FR-01 | Sistem dapat mengelola data barang dan informasi persediaan. |
| FR-02 | Sistem dapat mencatat transaksi barang masuk dan barang keluar. |
| FR-03 | Sistem dapat menentukan batas minimum stok barang. |
| FR-04 | Sistem dapat memberikan notifikasi ketika stok mencapai atau berada di bawah batas minimum. |
| FR-05 | Sistem dapat menampilkan informasi persediaan melalui dashboard. |
| FR-06 | Sistem dapat menampilkan informasi nilai persediaan untuk mendukung pengendalian biaya. |
| FR-07 | Sistem menyediakan fitur autentikasi atau login pengguna. |
| FR-08 | Sistem dapat membatasi akses berdasarkan peran pengguna. |
| FR-09 | Sistem mendukung pencadangan basis data. |

### 6. Kebutuhan Nonfungsional

1. **Keamanan:** Sistem harus melindungi data dan membatasi akses sesuai hak pengguna.
2. **Akurasi:** Perhitungan dan pembaruan jumlah stok harus dilakukan secara konsisten.
3. **Kemudahan penggunaan:** Antarmuka harus mudah dipahami oleh pengguna.
4. **Keandalan:** Data persediaan harus tersimpan dengan baik dan didukung mekanisme pencadangan.
5. **Aksesibilitas:** Sistem dapat diakses