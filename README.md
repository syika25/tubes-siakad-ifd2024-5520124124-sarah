# Login
**Admin**
username : admin@gmail.com
password : admin123

**Mahasiswa**
username : andi@gmail.com
password : andi123

# Link
https://saraharsyika.gt.tc/

# Deskripsi Singkat Aplikasi

SIAKAD (Sistem Informasi Akademik) merupakan aplikasi web sederhana yang dibuat menggunakan framework Laravel. Aplikasi ini digunakan untuk membantu pengelolaan data akademik di lingkungan kampus, seperti data dosen, mahasiswa, mata kuliah, jadwal perkuliahan, hingga Kartu Rencana Studi (KRS). Sistem memiliki dua jenis pengguna, yaitu Admin dan Mahasiswa, di mana masing-masing memiliki hak akses dan fitur yang berbeda sesuai kebutuhannya.

# Fitur Aplikasi

## 1 Login
Halaman login digunakan sebagai proses masuk ke dalam aplikasi menggunakan email dan password. Setelah berhasil login, pengguna akan diarahkan ke dashboard sesuai dengan role yang dimiliki, yaitu Admin atau Mahasiswa.

## 2 Dashboard

### Dashboard Admin
Dashboard admin menjadi halaman utama setelah admin login. Pada halaman ini ditampilkan beberapa informasi penting, seperti:
- Statistik jumlah dosen, mahasiswa, mata kuliah, jadwal, tahun akademik, dan mahasiswa aktif.
- Log aktivitas terbaru untuk melihat perubahan data yang dilakukan.
- Menu aksi cepat untuk menambah data dosen, mahasiswa, mata kuliah, dan jadwal.
- Informasi status sistem serta data yang perlu diperiksa.
- Informasi akademik, seperti periode pengisian KRS dan jadwal libur nasional.

### Dashboard Mahasiswa
Dashboard mahasiswa menampilkan ringkasan informasi akademik milik mahasiswa, seperti jumlah mata kuliah yang diambil, total SKS, dan dosen wali. Selain itu, terdapat pengumuman akademik yang berisi informasi penting mengenai jadwal KRS, libur nasional, maupun pengumuman lainnya.

# Fitur Admin

- Dosen
Halaman ini digunakan untuk mengelola data dosen. Admin dapat menambah, melihat, mengubah, dan menghapus data dosen, seperti NIDN dan nama dosen.

- Mahasiswa
Halaman ini digunakan untuk mengelola data mahasiswa. Selain melakukan proses CRUD, admin juga dapat menentukan atau mengubah dosen wali setiap mahasiswa.

- MataKuliah
Halaman ini digunakan untuk mengelola data mata kuliah. Informasi yang dikelola meliputi kode mata kuliah, nama mata kuliah, dan jumlah SKS.

- Jadwal
Halaman ini digunakan untuk mengatur jadwal perkuliahan. Admin dapat menentukan mata kuliah, dosen pengajar, kelas, hari, dan jam kuliah.

- KRS
Halaman ini digunakan untuk melihat seluruh data KRS mahasiswa. Admin dapat melihat mata kuliah yang diambil oleh setiap mahasiswa serta mencetak laporan KRS dalam bentuk PDF.

# Fitur Mahasiswa

- Jadwal Kuliah
Halaman ini menampilkan daftar jadwal perkuliahan yang dapat dilihat oleh mahasiswa sebagai acuan selama mengikuti perkuliahan.

- KRS
Halaman ini digunakan mahasiswa untuk mengisi KRS dengan memilih mata kuliah yang akan diambil. Mahasiswa juga dapat menghapus mata kuliah yang sudah dipilih, melihat total SKS yang diambil, serta mencetak KRS dalam format PDF.