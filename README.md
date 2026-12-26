# 📋 SIMDK - Sistem Informasi Manajemen Data Kepegawaian

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.4-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-7.x-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Water-Scrum-Fall](https://img.shields.io/badge/Methodology-Water--Scrum--Fall-0F766E?style=for-the-badge)

---

## 📖 Overview

**SIMDK (Sistem Informasi Manajemen Data Kepegawaian)** adalah platform berbasis website yang dikembangkan untuk **Telkom University Surabaya** sebagai sistem terpusat pengelolaan data kepegawaian.

SIMDK dirancang sebagai **satu aplikasi besar yang menaungi tiga modul utama** — Manajemen Data Kepegawaian, Monitoring Kinerja Pegawai, dan DUPAK Dosen. Ketiga modul tersebut saling terintegrasi dalam satu ekosistem data dan berada dalam satu repositori, sehingga pengelolaan data kepegawaian, pemantauan kinerja, dan pengusulan angka kredit dosen dapat dilakukan secara terpadu melalui satu platform.

Dengan arsitektur ini, SIMDK diharapkan menjadi fondasi digital yang menyeluruh bagi Unit Sumber Daya Manusia Telkom University Surabaya dalam mendukung pengelolaan data, penyajian informasi, dan pengambilan keputusan.

### 🎯 Tujuan Sistem

- Menyediakan pusat pengelolaan data kepegawaian yang terintegrasi.
- Menyajikan informasi kepegawaian secara otomatis, akurat, dan mudah diakses.
- Mendukung pemantauan kinerja pegawai secara terukur dan berkelanjutan.
- Memfasilitasi proses pengusulan penetapan angka kredit (DUPAK) dosen secara tertib dan transparan.
- Membantu pimpinan memperoleh informasi kepegawaian yang relevan untuk pengambilan keputusan.
- Meningkatkan efisiensi proses administrasi kepegawaian di Telkom University Surabaya.

---

## 🧩 Arsitektur Modul

SIMDK terdiri dari **3 modul utama** dalam satu repositori:

| # | Modul                                                 | Deskripsi                                                                                                                                      |
| - | ----------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| 1 | **Sistem Informasi Manajemen Data Kepegawaian** | Pengelolaan data pegawai, struktur organisasi (SOTK), data akademik dosen, data referensi kepegawaian, serta laporan dan export data.          |
| 2 | **Sistem Monitoring Kinerja Pegawai**           | Pemantauan dan pengelolaan kinerja pegawai, termasuk pencatatan capaian, evaluasi, dan pelaporan kinerja.                                      |
| 3 | **DUPAK Dosen**                                 | Pengelolaan Daftar Usulan Penetapan Angka Kredit (DUPAK) dosen, mencakup pengusulan, verifikasi, dan pemantauan status penetapan angka kredit. |

---

## ✨ Fitur Utama

### 1️⃣ Sistem Informasi Manajemen Data Kepegawaian

**Autentikasi & Keamanan**

- Login pengguna
- Verifikasi email pribadi
- Lupa password & reset password
- Manajemen password

**Manajemen Pegawai**

- Profil pegawai
- Nomor Induk Pegawai (NIP)
- Emergency contact
- Riwayat pendidikan & studi lanjut
- Sertifikasi dosen

**Manajemen Data Referensi**

- Fakultas & Program Studi
- Bagian Kerja & Unit
- Status Kepegawaian
- Pangkat & Golongan
- Jenjang Pendidikan
- Kelompok Keahlian (KK)
- Center of Excellence (CoE)
- Research Group

**Manajemen SOTK**

- Level SOTK
- Formasi jabatan
- Pemetaan/pengawakan
- Surat Keputusan (SK) & Amandemen

**Data Akademik Dosen**

- Entry Level Dosen
- Entry Level TPA
- JFA & JFK
- Riwayat pemetaan KK

**Laporan & Export**

- Export data ke Excel
- Laporan kepegawaian


**Blast Email**

- Kirim email massal ke pegawai
- Template email yang dapat disesuaikan
- Manajemen penerima & grup email
- Riwayat pengiriman email

### 2️⃣ Sistem Monitoring Kinerja Pegawai

- Pencatatan capaian kinerja pegawai
- Evaluasi dan pemantauan kinerja
- Pelaporan kinerja pegawai
- *[Fitur lain menyusul]*

### 3️⃣ DUPAK Dosen

- Pengelolaan usulan penetapan angka kredit dosen
- Verifikasi berkas dan usulan DUPAK
- Pemantauan status penetapan angka kredit
- *[Fitur lain menyusul]*

---

## 🛠️ Tech Stack

### Backend

| Teknologi         | Versi | Keterangan                 |
| ----------------- | ----- | -------------------------- |
| **PHP**     | ^8.2  | Bahasa pemrograman utama   |
| **Laravel** | ^12.0 | Framework backend          |
| **MySQL**   | 8.0+  | Database management system |

### Frontend

| Teknologi                    | Versi   | Keterangan                     |
| ---------------------------- | ------- | ------------------------------ |
| **HTML5**              | —      | Struktur halaman web           |
| **Tailwind CSS**       | ^3.4.18 | Framework CSS utility-first    |
| **Alpine.js**          | ^3.4.2  | Interaktivitas frontend ringan |
| **Blade**              | —      | Template engine Laravel        |
| **@tailwindcss/forms** | ^0.5.2  | Plugin form styling Tailwind   |

### Build & Tooling

| Tools                         | Versi    | Fungsi                        |
| ----------------------------- | -------- | ----------------------------- |
| **Vite**                | ^7.2.2   | Bundler & dev server          |
| **laravel-vite-plugin** | ^2.0.1   | Integrasi Vite dengan Laravel |
| **PostCSS**             | ^8.5.6   | CSS processor                 |
| **Autoprefixer**        | ^10.4.22 | Vendor prefix otomatis        |
| **Axios**               | ^1.11.0  | HTTP client                   |
| **concurrently**        | ^9.0.1   | Menjalankan script paralel    |

### Package & Library (Backend)

| Package                  | Versi | Fungsi                      |
| ------------------------ | ----- | --------------------------- |
| `maatwebsite/excel`    | ^3.1  | Export/Import data ke Excel |
| `webklex/laravel-imap` | ^6.2  | Integrasi email/IMAP        |
| `laravel/breeze`       | ^2.3  | Authentication scaffolding  |
| `laravel/tinker`       | ^2.10 | REPL untuk Laravel          |

### Development Tools

| Tools                      | Fungsi                        |
| -------------------------- | ----------------------------- |
| **Laravel Pint**     | Code style formatter          |
| **Laravel Debugbar** | Debugging & profiling         |
| **Laravel Pail**     | Log viewer                    |
| **PHPUnit**          | Unit testing                  |
| **Mockery**          | Mocking library untuk testing |

### Design & Documentation

| Tools                                     | Fungsi                              |
| ----------------------------------------- | ----------------------------------- |
| **UML (Unified Modeling Language)** | Perancangan sistem                  |
| **BPMN**                            | Business Process Model and Notation |
| **ERD**                             | Entity Relationship Diagram         |

### 🎨 Konfigurasi Tailwind

- **Dark Mode**: `class` strategy
- **Font**: Poppins
- **Primary Color**: `#1C2762`
- **Secondary Palette**: Blue 50–700
- **Custom Breakpoint**: `hp` (max-width 615px)
- **Plugin**: `@tailwindcss/forms`

---

## 🔄 Metodologi Pengembangan

SIMDK dikembangkan menggunakan metodologi **Water-Scrum-Fall**, yang menggabungkan tahapan perencanaan kebutuhan secara terstruktur dengan pengembangan iteratif berbasis Scrum, serta pengujian dan deployment yang terkontrol.

```text
┌─────────────────────────────────────────────────────────────────┐
│                         WATER PHASE                             │
│  Requirements → Analysis → Specification → Validation           │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                         SCRUM PHASE                             │
│  Sprint 1 → Sprint 2 → Sprint 3 → Sprint 4 → ...                │
│  Planning → Daily Scrum → Review → Retrospective                │
└─────────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────────┐
│                         FALL PHASE                              │
│  Testing → Deployment                                           │
│  Black Box Testing, Security Testing, User Acceptance Testing   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🧪 Pengujian

> **Ringkasan Hasil:** Seluruh tahapan pengujian pada sistem mencapai **100% keberhasilan** setelah proses bug fixing.

| Aspek                      | Metode            |           Hasil           |
| :------------------------- | :---------------- | :------------------------: |
| ⚙️ Functional Testing    | Black Box Testing |     ✅ **100%**     |
| 🔒 Security Testing        | Black Box Testing |     ✅ **100%**     |
| 👤 User Acceptance Testing | UAT               | ✅ **100% Diterima** |

---

## 👥 Tim Pengembang

<table>
  <tr>
    <th align="left">Modul</th>
    <th align="left">Pengembang</th>
  </tr>
  <tr>
    <td>📋 Sistem Informasi Manajemen Data Kepegawaian</td>
    <td><strong>Evi Fitriya</strong></td>
  </tr>
  <tr>
    <td>📊 Sistem Monitoring Kinerja Pegawai</td>
    <td><strong>Naufal</strong></td>
  </tr>
  <tr>
    <td>🎓 DUPAK Dosen</td>
    <td><strong>Yoga</strong></td>
  </tr>
</table>


### 🎓 Dosen Pembimbing

**Achmad Muzakki, S.Kom., M.Kom** · **Dahliar Ananda, S.T., M.T**


### 🏢 Lokasi Penelitian

**Bagian Sumber Daya Manusia — Telkom University Surabaya**
*Periode: 2025 – 2026*


---

## 🔗 Akses Aplikasi

**URL:** [smdk-tus.telu-sby.id](https://smdk-tus.telu-sby.id)

> ⚠️ **Akses Terbatas:** Aplikasi ini ditujukan **khusus untuk keperluan internal Bagian Sumber Daya Manusia Telkom University Surabaya** dan **tidak dapat diakses oleh publik**. Akses hanya diberikan kepada pengguna yang telah memiliki kredensial resmi dari unit SDM.

---


## 📚 Referensi

- 📘 [Laravel Documentation](https://laravel.com/docs)
- 🎨 [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- 📊 [Maatwebsite Excel](https://docs.laravel-excel.com/)
- 📧 [Webklex Laravel IMAP](https://github.com/Webklex/laravel-imap)

---

## 📄 Lisensi

> Proyek ini dikembangkan untuk keperluan akademik di **Telkom University Surabaya**.

---

<div align="center">
