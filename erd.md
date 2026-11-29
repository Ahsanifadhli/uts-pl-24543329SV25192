# ERD Fitur Catatan Favorit

Fitur ini menambah satu tabel baru bernama `favorits` yang menghubungkan pengguna dengan catatan yang ditandainya sebagai favorit. Tabel `users` dan `catatans` sudah ada sebelumnya dan tidak diubah.

## Diagram

```mermaid
erDiagram
    users ||--o{ catatans : memiliki
    users ||--o{ favorits : menandai
    catatans ||--o{ favorits : ditandai

    users {
        bigint id PK
        string name
        string email
        string password
    }

    catatans {
        bigint id PK
        bigint user_id FK
        string nama_catatan
        string pemateri
        string tempat
        date tanggal
        text isi_catatan
        json referensi
    }

    favorits {
        bigint id PK
        bigint user_id FK
        bigint catatan_id FK
        timestamp created_at
        timestamp updated_at
    }
```

## Tabel favorits

Tabel `favorits` memuat kolom `id` sebagai kunci utama, `user_id` yang menunjuk ke tabel `users`, `catatan_id` yang menunjuk ke tabel `catatans`, serta kolom waktu `created_at` dan `updated_at`. Satu baris pada tabel ini berarti satu pengguna menandai satu catatan sebagai favorit.

## Aturan yang ditegakkan di database

Kolom `user_id` dan `catatan_id` keduanya berupa foreign key yang tidak boleh kosong, sehingga setiap baris favorit selalu terikat pada pengguna dan catatan yang benar-benar ada. Keduanya memakai penghapusan berantai, sehingga ketika sebuah pengguna atau catatan dihapus, baris favorit yang terkait ikut terhapus dan tidak meninggalkan data menggantung.

Pasangan `user_id` dan `catatan_id` diberi batasan unik gabungan. Batasan ini membuat seorang pengguna tidak mungkin menandai catatan yang sama lebih dari satu kali, karena database sendiri yang menolak baris kedua yang identik. Aturan ini ditegakkan di database karena memang dapat dinyatakan sebagai constraint.

## Aturan yang ditegakkan di aplikasi

Batas paling banyak tiga catatan favorit per pengguna ditegakkan di dalam logika aplikasi, bukan di database. Batas berupa hitungan baris seperti ini tidak dapat dinyatakan sebagai constraint sederhana pada tabel, sehingga pemeriksaannya dilakukan di controller sebelum sebuah favorit baru disimpan.
