# Hidden Item (PHP CLI)

CLI PHP native untuk **TASK 2: HIDDEN ITEM**. **Peta bawaan** mengikuti layout resmi **8×6** dari soal (lihat `grids/task2-official.txt`). Pemain bergerak **A** langkah ke **Utara**, lalu **B** ke **Timur**, lalu **C** ke **Selatan**. Program mencetak semua koordinat **jalur bebas** (`.`) yang **masih mungkin** menjadi lokasi item tersembunyi, dan secara bawaan menampilkan **bonus**: grid dengan penanda `$`.

## Cara menjalankan

```bash
php hidden-item.php <A> <B> <C>
```

Opsional:

- `--grid=path/ke/file.txt` — memuat peta dari file teks UTF-8.
- `--no-grid` — hanya mencetak koordinat (tanpa bonus grid `$`).

Contoh:

```bash
php hidden-item.php 1 2 1
php hidden-item.php 2 3 1 --grid=grids/instruksi-match.txt
php hidden-item.php 1 1 1 --grid=grids/sample.txt
```

Perintah pertama memakai **peta resmi** bawaan. Perintah kedua memakai peta kecil alternatif yang untuk `2 3 1` menghasilkan tepat `(2,3)` dan `(3,3)` (berguna dibandingkan dengan contoh angka di brief bahasa Indonesia).

## Logika (sesuai brief)

- **Gerakan**: baris `1` adalah **paling atas** peta. **Utara** menurunkan indeks baris; **Timur** menaikkan indeks kolom; **Selatan** menaikkan indeks baris. `X` diperlakukan sebagai lantai yang bisa dilalui (sama seperti `.` untuk simulasi gerak).
- **Gerak tidak valid**: keluar peta atau menginjak `#` menghentikan simulasi dan menampilkan pesan kesalahan (menyebut segmen gerak yang gagal).
- **Sel yang mungkin berisi item**: item berada di tepat satu sel `.` dan memperlakukan sel itu seperti dinding tak terlihat. Karena pemain **berhasil** menyelesaikan seluruh rute `A → B → C` pada peta sebenarnya, item tidak boleh berada di sel `.` mana pun yang dilalui **langkah demi langkah** (sel awal bertipe `X`, bukan `.`, jadi tidak masuk daftar). Setiap `.` lain tetap **mungkin** dan dicetak. Pada tampilan bonus, sel-sel itu digambar sebagai `$`.

## Format keluaran

- Koordinat memakai **basis-1** `(baris, kolom)` dengan `baris` dihitung dari atas, selaras dengan gaya contoh assessment.
- Bagian bonus **Grid** mengulang peta dengan sel probable ditampilkan sebagai `$` (tanda `X` dan `#` tetap).

## Tes

```bash
php tests.php
```

## Struktur proyek

- `hidden-item.php` — titik masuk CLI.
- `src/` — inti OOP ringkas: `Grid`, `Position`, `PathSimulator`, `HiddenItemResolver`, `CliRenderer`.
- `grids/task2-official.txt` — peta **TASK 2** bawaan dari spesifikasi (`#` / `.` / `X`).
- `grids/` — peta contoh tambahan untuk tes dan demo.
