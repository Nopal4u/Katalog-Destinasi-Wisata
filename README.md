# REST API Katalog Destinasi Wisata

REST API untuk mengelola katalog destinasi wisata menggunakan **Laravel 12** dan **Laravel Sanctum** (Bearer token). Proyek ini merupakan tugas praktikum (Pertemuan 10–11) dengan cakupan **backend API saja**.

- **Mahasiswa:** M. Novaldi Al Husaini
- **Studi kasus:** Katalog Destinasi Wisata
- **Atribut destinasi:** `name`, `location`, `ticket_price`

## Teknologi

- PHP `^8.2`, Laravel `^12`
- Laravel Sanctum `^4` (autentikasi token)
- SQLite (default), Pest untuk testing

## Endpoint

| Method | Endpoint | Akses | Keterangan |
|---|---|---|---|
| POST | `/api/register` | Public | Registrasi user, mengembalikan user + token |
| POST | `/api/login` | Public | Login, mengembalikan user + token |
| GET | `/api/profile` | Protected | Data user yang sedang login |
| POST | `/api/logout` | Protected | Hapus token aktif |
| GET | `/api/destinations` | Public | Daftar destinasi (paginasi 10/halaman) |
| GET | `/api/destinations/{id}` | Public | Detail destinasi |
| POST | `/api/destinations` | Protected | Tambah destinasi |
| PUT | `/api/destinations/{id}` | Protected | Update seluruh data |
| PATCH | `/api/destinations/{id}` | Protected | Update sebagian data |
| DELETE | `/api/destinations/{id}` | Protected | Hapus destinasi |

## Format Response

- **Sukses:** `{"message":"...","data": ...}`
- **Validasi gagal (422):** `{"message":"...","errors":{"field":["..."]}}`
- **Unauthenticated/token salah (401):** `{"message":"Unauthenticated."}`
- **Login gagal (401):** `{"message":"Email atau password salah"}`
- **Data tidak ditemukan (404):** `{"message":"Data tidak ditemukan"}`
- **Delete berhasil:** `204 No Content` (tanpa body)

## Autentikasi

Gunakan Bearer token dari `POST /api/register` atau `POST /api/login`:

```http
Authorization: Bearer <token>
Accept: application/json
```

Token yang sudah di-logout tidak bisa dipakai lagi (401).

## Validasi

- **Register:** `name` required|string|max:255, `email` required|email|max:255|unique, `password` required|string|min:8|confirmed.
- **Login:** `email` required|email, `password` required|string.
- **Destinasi (POST/PUT):** `name` required|string|min:3|max:150, `location` required|string|min:3|max:255, `ticket_price` required|numeric|min:0|max:99999999.99.
- **Destinasi (PATCH):** field opsional (`sometimes|required`) dengan aturan yang sama; body kosong ditolak (422).

## Skenario Pengujian

| No | Skenario | Status |
|---|---|---:|
| 1 | Registrasi berhasil | 201 |
| 2 | Registrasi email duplikat | 422 |
| 3 | Login berhasil | 200 |
| 4 | Login password salah | 401 |
| 5 | Menampilkan seluruh data | 200 |
| 6 | Menampilkan detail data | 200 |
| 7 | Menambah data tanpa token | 401 |
| 8 | Menambah data dengan token | 201 |
| 9 | Menambah data tidak valid dengan token | 422 |
| 10 | Update seluruh data (PUT) dengan token | 200 |
| 11 | Update sebagian data (PATCH) dengan token | 200 |
| 12 | Akses ID tidak tersedia | 404 |
| 13 | Hapus data dengan token | 204 |
| 14 | Akses data yang sudah dihapus | 404 |
| 15 | Profile dengan token valid | 200 |
| 16 | Profile dengan token palsu | 401 |
| 17 | Logout | 200 |
| 18 | Profile dengan token setelah logout | 401 |
