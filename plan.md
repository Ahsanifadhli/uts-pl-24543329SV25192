# Rencana Kerja Fitur Catatan Favorit

Dokumen desain berupa PRD, ERD, kontrak OpenAPI, dan rencana ini ditulis dan di-commit terlebih dahulu sebelum satu baris kode fitur dibuat. Setiap langkah di bawah dikerjakan menjadi satu commit tersendiri sehingga riwayat commit dapat dicocokkan dengan rencana ini. Commit tes mendahului commit kode pada langkah yang menegakkan aturan batas tiga favorit.

## Langkah 1: Migrasi dan model favorit

Membuat migrasi tabel `favorits` dengan kolom `user_id` dan `catatan_id`, batasan unik gabungan atas kedua kolom tersebut, serta foreign key ke tabel `users` dan `catatans` dengan penghapusan berantai. Membuat model `Favorit` beserta relasinya ke pengguna dan catatan. Langkah ini dinyatakan selesai jika perintah migrasi berjalan tanpa galat dan skema tabel memuat batasan unik serta foreign key. Langkah ini gagal jika migrasi menimbulkan galat atau batasan tidak terbentuk.

## Langkah 2: Tes aturan batas tiga favorit

Menulis tes fitur yang membuat satu pengguna dengan empat catatan, menandai tiga catatan sebagai favorit, lalu memastikan percobaan menandai catatan keempat ditolak dengan kode 422. Tes dijalankan dan ditunjukkan berstatus merah karena endpoint favorit belum ada. Langkah ini selesai jika tes sudah ditulis dan terbukti gagal saat dijalankan. Langkah ini gagal jika tes tidak dapat dijalankan sama sekali. Commit langkah ini masuk sebelum commit kode pada langkah tiga.

## Langkah 3: Endpoint favorit dan penegakan batas tiga

Membuat endpoint untuk menandai dan membatalkan favorit, serta menegakkan batas paling banyak tiga favorit per pengguna di dalam controller. Tes dari langkah dua dijalankan ulang hingga berstatus hijau tanpa mengubah isi tesnya. Langkah ini selesai jika tes batas tiga favorit lulus. Langkah ini gagal jika tes masih merah.

## Langkah 4: Penolakan duplikat dan catatan milik orang lain

Menambahkan penolakan menandai catatan yang sudah menjadi favorit dengan kode 409, dan menolak menandai catatan milik pengguna lain dengan kode 404, masing-masing beserta tesnya. Langkah ini selesai jika kedua tes tersebut lulus dengan kode respons yang sesuai. Langkah ini gagal jika salah satu respons tidak sesuai kode yang diharapkan.

## Langkah 5: Tombol favorit pada frontend

Menambahkan tombol favorit pada tampilan daftar catatan di frontend Vue yang memanggil endpoint favorit dan menampilkan status favorit sebuah catatan. Langkah ini selesai jika tombol berfungsi dari antarmuka ketika aplikasi dijalankan lewat docker compose, yaitu dapat menandai dan membatalkan favorit serta menolak favorit keempat. Langkah ini gagal jika tombol tidak memanggil endpoint atau status favorit tidak berubah.
