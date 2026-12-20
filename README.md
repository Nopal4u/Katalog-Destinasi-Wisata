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

## Bukti Pengujian

![01 Register](postman/screenshots/01-register.png)
![02 Register Email Duplikat](postman/screenshots/02-register-email-duplikat.png)
![03 Login](postman/screenshots/03-login.png)
![04 Login Password Salah](postman/screenshots/04-login-password-salah.png)
![05 Tampilkan Semua Data](postman/screenshots/05-tampilkan-semua-data.png)
![06 Tampilkan Detail Data](postman/screenshots/06-tampilkan-detail-data.png)
![07 Tambah Data Tanpa Token](postman/screenshots/07-tambah-tanpa-token.png)
![08 Tambah Data Dengan Token](postman/screenshots/08-tambah-dengan-token.png)
![09 Tambah Data Tidak Valid](postman/screenshots/09-tambah-tidak-valid.png)
![10 Update Seluruh Data PUT](postman/screenshots/10-update-put.png)
![11 Update Sebagian Data PATCH](postman/screenshots/11-update-patch.png)
![12 Akses ID Tidak Tersedia](postman/screenshots/12-akses-id-tidak-tersedia.png)
![13 Hapus Data Dengan Token](postman/screenshots/13-hapus-data.png)
![14 Akses Data Yang Sudah Dihapus](postman/screenshots/14-akses-data-dihapus.png)
![15 Profile Dengan Token Valid](postman/screenshots/15-profile-token-valid.png)
![16 Profile Dengan Token Palsu](postman/screenshots/16-profile-token-palsu.png)
![17 Logout](postman/screenshots/17-logout.png)
![18 Profile Dengan Token Setelah Logout](postman/screenshots/18-profile-token-setelah-logout.png)
