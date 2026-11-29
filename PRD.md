# PRD Fitur Catatan Favorit

## Masalah

Pengguna SPIRA mengumpulkan banyak catatan dari waktu ke waktu, sehingga catatan yang paling sering dibuka menjadi sulit ditemukan karena tenggelam di antara catatan lain. Pengguna membutuhkan cara untuk menandai sedikit catatan paling penting agar cepat diakses. Agar daftar pilihan ini tetap ringkas dan bermakna, jumlah catatan favorit sengaja dibatasi sehingga pengguna terdorong memilih yang benar-benar penting, bukan menandai semuanya.

## Penggunanya siapa

Pengguna yang sudah memiliki akun dan masuk melalui token Sanctum. Setiap pengguna hanya mengelola catatan favoritnya sendiri dan tidak dapat melihat atau mengubah favorit pengguna lain.

## Out of scope

Fitur ini tidak mengurutkan atau mengelompokkan catatan favorit, tidak membagikan favorit antarpengguna, tidak memberi notifikasi, dan tidak menyediakan pencarian khusus di dalam daftar favorit. Perubahan pada struktur catatan yang sudah ada juga di luar lingkup, karena fitur ini hanya menambah penanda favorit.

## Acceptance criteria

Pertama, pengguna yang sudah masuk dapat menandai catatan miliknya sendiri sebagai favorit, dan permintaan yang berhasil mengembalikan kode 201 serta mencatat catatan tersebut sebagai favorit pengguna itu.

Kedua, setiap pengguna hanya boleh memiliki paling banyak tiga catatan favorit pada satu waktu. Permintaan menandai catatan favorit keempat ditolak dengan kode 422 dan jumlah favorit pengguna tetap tiga. Aturan batas tiga ini adalah aturan bisnis yang tidak dapat ditebak dari nama tabel maupun kolom.

Ketiga, satu catatan tidak dapat difavoritkan dua kali oleh pengguna yang sama. Permintaan kedua atas catatan yang sudah menjadi favorit ditolak dengan kode 409 dan tidak menambah data.

Keempat, pengguna tidak dapat menandai catatan milik pengguna lain sebagai favorit. Permintaan semacam itu ditolak dengan kode 404 sehingga keberadaan catatan milik orang lain tidak terungkap.
