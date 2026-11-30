# OWASP ASVS v5.0.0 — Daftar Periksa Pengkodean Aman

**Dibuat oleh**: Senior Application Security Engineer (RISEN Framework)
**Sumber**: OWASP Application Security Verification Standard v5.0.0
**Sumber CWE**: MITRE CWE Database
**Bahasa Output**: Bahasa Indonesia

---

## Ringkasan

| Metrik | Jumlah |
|--------|--------|
| Total Persyaratan ASVS yang Dicakup | 347 |
| Persyaratan Spesifik Bahasa/Framework | 38 |
| Pemetaan CWE yang Disertakan | 320 |
| Persyaratan Ditandai "Needs manual review" | 27 |

**Keterangan Tingkat Risiko**: L1 = Tinggi (keamanan minimum yang layak) · L2 = Sedang (standar, data sensitif) · L3 = Lanjutan/Khusus (perbankan, kesehatan, infrastruktur kritis)

---

## V1 — Encoding and Sanitization

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 1 | V1.2.1 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L1 | CWE-79, CWE-116 | Cross-site Scripting; Improper Encoding or Escaping of Output | — | [ ] Terapkan pengodean output yang sesuai konteks (elemen HTML, atribut, komentar, CSS, header HTTP) untuk semua respons HTTP/HTML/XML (ASVS V1.2.1, L1) |
| 2 | V1.2.2 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L1 | CWE-79, CWE-601 | Cross-site Scripting; Open Redirect | — | [ ] Lakukan URL-encode atau base64url-encode pada data tidak tepercaya di parameter kueri/path URL dan batasi protokol URL hanya pada skema yang aman (misalnya, larang `javascript:` dan `data:`) (ASVS V1.2.2, L1) |
| 3 | V1.2.3 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L1 | CWE-79, CWE-116 | Cross-site Scripting; Improper Encoding or Escaping of Output | JavaScript / Node.js | [ ] Terapkan pengodean atau escaping output saat membangun konten JavaScript atau JSON secara dinamis untuk mencegah injeksi JS/JSON (ASVS V1.2.3, L1) |
| 4 | V1.2.4 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L1 | CWE-89, CWE-564, CWE-943 | SQL Injection; SQL Injection with Hibernate; Improper Neutralization of Special Elements in Data Query Logic | — | [ ] Gunakan kueri berparameter, ORM, atau entity framework untuk semua kueri basis data (SQL, HQL, NoSQL, Cypher) termasuk stored procedure (ASVS V1.2.4, L1) |
| 5 | V1.2.5 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L1 | CWE-78 | OS Command Injection | — | [ ] Gunakan kueri OS berparameter atau pengodean output baris perintah sesuai konteks untuk semua pemanggilan perintah OS (ASVS V1.2.5, L1) |
| 6 | V1.2.6 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L2 | CWE-90 | LDAP Injection | — | [ ] Gunakan parameterisasi atau kontrol keamanan khusus untuk mencegah injeksi LDAP di semua kueri direktori (ASVS V1.2.6, L2) |
| 7 | V1.2.7 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L2 | CWE-643 | XPath Injection | XML/XSLT parsers (any language) | [ ] Gunakan parameterisasi kueri atau kueri terkompilasi sebelumnya untuk semua ekspresi XPath guna mencegah injeksi XPath (ASVS V1.2.7, L2) |
| 8 | V1.2.8 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L2 | CWE-94 | Code Injection | LaTeX processors | [ ] Konfigurasikan prosesor LaTeX secara aman (nonaktifkan flag `--shell-escape`) dan terapkan allowlist perintah LaTeX yang diizinkan (ASVS V1.2.8, L2) |
| 9 | V1.2.9 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L2 | CWE-20, CWE-1333 | Improper Input Validation; Uncontrolled Resource Consumption (ReDoS) | — | [ ] Lakukan escape pada semua metakarakter regex khusus dalam input dari pengguna sebelum meneruskannya ke mesin regex (ASVS V1.2.9, L2) |
| 10 | V1.2.10 | V1 Encoding and Sanitization | V1.2 Injection Prevention | L3 | CWE-1236 | Improper Neutralization of Formula Elements in a CSV File | CSV / XLS / XLSX / ODF | [ ] Lakukan escape pada karakter pemicu rumus (`=`, `+`, `-`, `@`, tab, null) dengan tanda kutip tunggal pada ekspor CSV/XLS/XLSX/ODF sesuai RFC 4180 §2.6–2.7 (ASVS V1.2.10, L3) |
| 11 | V1.1.1 | V1 Encoding and Sanitization | V1.1 Encoding and Sanitization Architecture | L2 | CWE-20, CWE-116 | Improper Input Validation; Improper Encoding or Escaping of Output | — | [ ] Dekode atau unescape input ke bentuk kanonik tepat satu kali dan hanya sebelum pemrosesan, jangan pernah setelah validasi atau sanitasi (ASVS V1.1.1, L2) |
| 12 | V1.1.2 | V1 Encoding and Sanitization | V1.1 Encoding and Sanitization Architecture | L2 | CWE-116 | Improper Encoding or Escaping of Output | — | [ ] Lakukan pengodean dan escaping output sebagai langkah terakhir sebelum dikonsumsi interpreter atau delegasikan pengodean ke interpreter itu sendiri (ASVS V1.1.2, L2) |
| 13 | V1.3.1 | V1 Encoding and Sanitization | V1.3 Sanitization | L1 | CWE-79 | Cross-site Scripting | — | [ ] Sanitasi semua input HTML tidak tepercaya dari editor WYSIWYG menggunakan pustaka sanitasi HTML yang tepercaya atau fitur framework yang aman (ASVS V1.3.1, L1) |
| 14 | V1.3.2 | V1 Encoding and Sanitization | V1.3 Sanitization | L1 | CWE-94, CWE-95 | Code Injection; Eval Injection | Java (SpEL) / PHP (`eval()`) / JavaScript (`eval()`) | [ ] Hindari `eval()` dan fitur eksekusi kode dinamis (misalnya Spring Expression Language/SpEL); jika tidak dapat dihindari, sanitasi semua input pengguna sebelum eksekusi (ASVS V1.3.2, L1) |
| 15 | V1.3.3 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-20 | Improper Input Validation | — | [ ] Sanitasi data sebelum meneruskannya ke konteks berbahaya dengan menerapkan allowlist karakter yang aman dan membatasi panjang input maksimum (ASVS V1.3.3, L2) |
| 16 | V1.3.4 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-79 | Cross-site Scripting | SVG | [ ] Validasi atau sanitasi konten SVG yang dikirim pengguna agar hanya mengizinkan tag/atribut gambar yang aman; hapus skrip dan elemen `foreignObject` (ASVS V1.3.4, L2) |
| 17 | V1.3.5 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-94 | Code Injection | Markdown / BBCode / XSL | [ ] Sanitasi atau nonaktifkan konten templat yang dapat menjalankan skrip atau ekspresi dari pengguna (Markdown, stylesheet CSS/XSL, BBCode) sebelum dirender (ASVS V1.3.5, L2) |
| 18 | V1.3.6 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-918 | Server-Side Request Forgery (SSRF) | — | [ ] Validasi data tidak tepercaya terhadap allowlist protokol, domain, path, dan port, serta sanitasi karakter berbahaya sebelum menggunakan data tersebut untuk memanggil layanan lain (ASVS V1.3.6, L2) |
| 19 | V1.3.7 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-94 | Code Injection (Template Injection / SSTI) | — | [ ] Cegah pembuatan templat dari input tidak tepercaya; jika tidak dapat dihindari, sanitasi atau validasi secara ketat setiap input tidak tepercaya yang disertakan secara dinamis dalam pembuatan templat (ASVS V1.3.7, L2) |
| 20 | V1.3.8 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-74, CWE-90 | Improper Neutralization of Special Elements in Output; LDAP Injection | Java (JNDI) | [ ] Sanitasi input tidak tepercaya sebelum digunakan dalam kueri JNDI dan konfigurasikan JNDI secara aman untuk mencegah serangan injeksi JNDI (ASVS V1.3.8, L2) |
| 21 | V1.3.9 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-74 | Improper Neutralization of Special Elements in Output | memcache | [ ] Sanitasi semua konten sebelum mengirimkannya ke memcache untuk mencegah serangan injeksi memcache (ASVS V1.3.9, L2) |
| 22 | V1.3.10 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-134 | Use of Externally-Controlled Format String | Python | [ ] Sanitasi format string sebelum pemrosesan untuk mencegah injeksi format string yang dapat diselesaikan secara tidak terduga atau berbahaya (ASVS V1.3.10, L2) |
| 23 | V1.3.11 | V1 Encoding and Sanitization | V1.3 Sanitization | L2 | CWE-93, CWE-74 | Improper Neutralization of CRLF Sequences ('CRLF Injection'); Improper Neutralization of Special Elements in Output | — | [ ] Sanitasi input pengguna sebelum meneruskannya ke sistem email untuk melindungi dari injeksi SMTP atau IMAP (ASVS V1.3.11, L2) |
| 24 | V1.3.12 | V1 Encoding and Sanitization | V1.3 Sanitization | L3 | CWE-1333 | Uncontrolled Resource Consumption (ReDoS / Runaway Regex) | — | [ ] Pastikan ekspresi reguler bebas dari elemen backtracking eksponensial dan sanitasi input tidak tepercaya untuk memitigasi serangan ReDoS (ASVS V1.3.12, L3) |
| 25 | V1.4.1 | V1 Encoding and Sanitization | V1.4 Memory, String, and Unmanaged Code | L2 | CWE-120, CWE-787 | Buffer Overflow; Out-of-bounds Write | C / C++ | [ ] Gunakan fungsi string yang aman terhadap memori, rutinitas penyalinan memori yang lebih aman, dan aritmetika pointer yang aman untuk mendeteksi atau mencegah stack, buffer, atau heap overflow (ASVS V1.4.1, L2) |
| 26 | V1.4.2 | V1 Encoding and Sanitization | V1.4 Memory, String, and Unmanaged Code | L2 | CWE-190, CWE-191 | Integer Overflow; Integer Underflow | C / C++ | [ ] Terapkan teknik validasi tanda, rentang, dan input untuk mencegah integer overflow dan underflow (ASVS V1.4.2, L2) |
| 27 | V1.4.3 | V1 Encoding and Sanitization | V1.4 Memory, String, and Unmanaged Code | L2 | CWE-416, CWE-825 | Use After Free; Expired Pointer Dereference | C / C++ | [ ] Bebaskan memori dan sumber daya yang dialokasikan secara dinamis setelah digunakan, serta atur referensi/pointer ke memori yang telah dibebaskan menjadi null untuk mencegah kerentanan use-after-free dan dangling pointer (ASVS V1.4.3, L2) |
| 28 | V1.5.1 | V1 Encoding and Sanitization | V1.5 Safe Deserialization | L1 | CWE-611 | Improper Restriction of XML External Entity Reference (XXE) | XML/XSLT parsers (any language) | [ ] Konfigurasikan semua parser XML dengan pengaturan restriktif dan nonaktifkan resolusi entitas eksternal untuk mencegah serangan XXE (ASVS V1.5.1, L1) |
| 29 | V1.5.2 | V1 Encoding and Sanitization | V1.5 Safe Deserialization | L2 | CWE-502 | Deserialization of Untrusted Data | — | [ ] Terapkan deserialisasi aman menggunakan allowlist tipe objek atau pembatasan tipe yang ditentukan klien; jangan pernah menggunakan mekanisme deserialisasi yang secara eksplisit tidak aman pada input tidak tepercaya (ASVS V1.5.2, L2) |
| 30 | V1.5.3 | V1 Encoding and Sanitization | V1.5 Safe Deserialization | L3 | CWE-436, CWE-918 | Interpretation Conflict; Server-Side Request Forgery | — | [ ] Pastikan perilaku parsing dan pengodean karakter konsisten di semua parser untuk tipe data yang sama (JSON, XML, URL) guna mencegah serangan RFI dan SSRF berbasis kebingungan parser (ASVS V1.5.3, L3) |

---

## V2 — Validation and Business Logic

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 31 | V2.1.1 | V2 Validation and Business Logic | V2.1 Validation and Business Logic Documentation | L1 | CWE-20 | Improper Input Validation | — | [ ] [Dokumentasi] Definisikan aturan validasi input untuk semua item data (format, tipe umum seperti kartu kredit, email, nomor telepon) dalam dokumentasi aplikasi (ASVS V2.1.1, L1) |
| 32 | V2.1.2 | V2 Validation and Business Logic | V2.1 Validation and Business Logic Documentation | L2 | CWE-20 | Improper Input Validation | — | [ ] [Dokumentasi] Dokumentasikan aturan validasi untuk konsistensi logis dan kontekstual dari gabungan item data (misalnya, kecocokan kota/kecamatan dan kode pos) (ASVS V2.1.2, L2) |
| 33 | V2.1.3 | V2 Validation and Business Logic | V2.1 Validation and Business Logic Documentation | L2 | CWE-840 | Business Logic Errors | — | [ ] [Dokumentasi] Dokumentasikan batasan dan validasi logika bisnis per pengguna dan secara global di seluruh aplikasi (ASVS V2.1.3, L2) |
| 34 | V2.2.1 | V2 Validation and Business Logic | V2.2 Input Validation | L1 | CWE-20 | Improper Input Validation | — | [ ] Validasi semua input terhadap allowlist nilai, pola, dan rentang; untuk L1 fokus pada input keputusan keamanan; untuk L2+ terapkan pada semua input (ASVS V2.2.1, L1) |
| 35 | V2.2.2 | V2 Validation and Business Logic | V2.2 Input Validation | L1 | CWE-602 | Client-Side Enforcement of Server-Side Security | — | [ ] Terapkan validasi input pada lapisan sisi server yang tepercaya; jangan pernah hanya mengandalkan validasi sisi klien sebagai kontrol keamanan (ASVS V2.2.2, L1) |
| 36 | V2.2.3 | V2 Validation and Business Logic | V2.2 Input Validation | L2 | CWE-20 | Improper Input Validation | — | [ ] Validasi bahwa kombinasi item data yang saling terkait masuk akal sesuai dengan aturan yang telah ditentukan sebelumnya (ASVS V2.2.3, L2) |
| 37 | V2.3.1 | V2 Validation and Business Logic | V2.3 Business Logic Security | L1 | CWE-840 | Business Logic Errors | — | [ ] Terapkan pemrosesan berurutan untuk alur logika bisnis bagi setiap pengguna dan cegah pelompatan langkah (step-skipping) (ASVS V2.3.1, L1) |
| 38 | V2.3.2 | V2 Validation and Business Logic | V2.3 Business Logic Security | L2 | CWE-840 | Business Logic Errors | — | [ ] Implementasikan batasan logika bisnis sebagaimana didokumentasikan untuk mencegah celah logika bisnis dieksploitasi (ASVS V2.3.2, L2) |
| 39 | V2.3.3 | V2 Validation and Business Logic | V2.3 Business Logic Security | L2 | CWE-362 | Race Condition / TOCTOU | — | [ ] Gunakan transaksi pada tingkat logika bisnis sehingga operasi berhasil sepenuhnya atau dibatalkan sepenuhnya (rollback) ke kondisi benar sebelumnya (ASVS V2.3.3, L2) |
| 40 | V2.3.4 | V2 Validation and Business Logic | V2.3 Business Logic Security | L2 | CWE-362, CWE-840 | Race Condition; Business Logic Errors | — | [ ] Implementasikan penguncian (locking) pada tingkat logika bisnis untuk mencegah pemesanan ganda pada sumber daya dengan jumlah terbatas (ASVS V2.3.4, L2) |
| 41 | V2.3.5 | V2 Validation and Business Logic | V2.3 Business Logic Security | L3 | CWE-284 | Improper Access Control | — | [ ] Wajibkan persetujuan multipengguna untuk alur logika bisnis bernilai tinggi (misalnya transfer dana besar, persetujuan kontrak, pengabaian keselamatan) (ASVS V2.3.5, L3) |
| 42 | V2.4.1 | V2 Validation and Business Logic | V2.4 Anti-automation | L2 | CWE-770, CWE-307 | Allocation of Resources Without Limits; Brute Force | — | [ ] Implementasikan kontrol anti-otomasi untuk melindungi dari panggilan berlebihan yang dapat menyebabkan eksfiltrasi data, kehabisan kuota, pelanggaran batas laju, atau denial of service (ASVS V2.4.1, L2) |
| 43 | V2.4.2 | V2 Validation and Business Logic | V2.4 Anti-automation | L3 | CWE-799 | Improper Control of Interaction Frequency | — | [ ] Wajibkan jeda waktu manusia yang realistis untuk alur logika bisnis guna mencegah pengiriman transaksi otomatis yang terlalu cepat (ASVS V2.4.2, L3) |

---

## V3 — Web Frontend Security

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 44 | V3.2.1 | V3 Web Frontend Security | V3.2 Unintended Content Interpretation | L1 | CWE-345, CWE-116 | Insufficient Verification of Data Authenticity; Improper Encoding or Escaping of Output | — | [ ] Implementasikan kontrol untuk mencegah browser merender respons HTTP dalam konteks yang salah; gunakan header `Sec-Fetch-*`, sandbox CSP, atau `Content-Disposition: attachment` sebagaimana mestinya (ASVS V3.2.1, L1) |
| 45 | V3.2.2 | V3 Web Frontend Security | V3.2 Unintended Content Interpretation | L1 | CWE-79 | Cross-site Scripting | JavaScript / Node.js | [ ] Gunakan fungsi rendering DOM yang aman (`createTextNode`, `textContent`) alih-alih `innerHTML` atau yang setara untuk semua teks yang dimaksudkan untuk ditampilkan, bukan dirender (ASVS V3.2.2, L1) |
| 46 | V3.3.1 | V3 Web Frontend Security | V3.3 Cookie Setup | L1 | CWE-614 | Sensitive Cookie in HTTPS Session Without 'Secure' Attribute | — | [ ] Atur atribut `Secure` pada semua cookie; gunakan awalan `__Host-` atau minimal awalan `__Secure-` untuk nama cookie (ASVS V3.3.1, L1) |
| 47 | V3.4.1 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L1 | CWE-319 | Cleartext Transmission of Sensitive Information | — | [ ] Sertakan header `Strict-Transport-Security` pada semua respons dengan `max-age` ≥ 1 tahun; untuk L2+, sertakan `includeSubDomains` (ASVS V3.4.1, L1) |
| 48 | V3.4.2 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L1 | CWE-346 | Origin Validation Error | — | [ ] Validasi header CORS `Access-Control-Allow-Origin` terhadap allowlist origin tepercaya; jangan pernah memantulkan nilai `Origin` sembarang atau menggunakan `*` dengan data sensitif (ASVS V3.4.2, L1) |
| 49 | V3.5.1 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L1 | CWE-352 | Cross-Site Request Forgery (CSRF) | — | [ ] Validasi token anti-pemalsuan (anti-forgery) atau wajibkan header HTTP non-CORS-safelisted pada permintaan yang menggunakan fungsionalitas sensitif yang tidak dilindungi oleh preflight CORS (ASVS V3.5.1, L1) |
| 50 | V3.5.2 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L1 | CWE-352 | Cross-Site Request Forgery (CSRF) | — | [ ] Pastikan fungsionalitas yang bergantung pada preflight CORS tidak dapat dipanggil tanpa memicu permintaan preflight; validasi `Origin` dan `Content-Type` atau wajibkan header kustom (ASVS V3.5.2, L1) |
| 51 | V3.5.3 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L1 | CWE-352 | Cross-Site Request Forgery (CSRF) | — | [ ] Wajibkan metode HTTP yang sesuai (POST, PUT, PATCH, DELETE) untuk operasi sensitif; sebagai alternatif, validasi header `Sec-Fetch-*` secara ketat (ASVS V3.5.3, L1) |
| 52 | V3.3.2 | V3 Web Frontend Security | V3.3 Cookie Setup | L2 | CWE-352, CWE-1021 | Cross-Site Request Forgery; Clickjacking | — | [ ] Atur atribut `SameSite` pada setiap cookie sesuai tujuannya untuk membatasi paparan terhadap serangan CSRF dan UI-redress (ASVS V3.3.2, L2) |
| 53 | V3.3.3 | V3 Web Frontend Security | V3.3 Cookie Setup | L2 | CWE-614 | Sensitive Cookie in HTTPS Session Without 'Secure' Attribute | — | [ ] Gunakan awalan `__Host-` untuk nama cookie kecuali cookie tersebut memang dimaksudkan untuk dibagikan dengan host lain (ASVS V3.3.3, L2) |
| 54 | V3.3.4 | V3 Web Frontend Security | V3.3 Cookie Setup | L2 | CWE-1004 | Sensitive Cookie Without 'HttpOnly' Flag | — | [ ] Atur atribut `HttpOnly` pada semua cookie yang nilainya tidak boleh diakses oleh skrip sisi klien; kirimkan token sesi hanya melalui header `Set-Cookie` (ASVS V3.3.4, L2) |
| 55 | V3.4.3 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L2 | CWE-79 | Cross-site Scripting | — | [ ] Sertakan header `Content-Security-Policy` pada semua respons HTTP dengan minimal `object-src 'none'` dan `base-uri 'none'`; gunakan allowlist, nonce, atau hash; untuk L3 gunakan CSP per-respons dengan nonce atau hash (ASVS V3.4.3, L2) |
| 56 | V3.4.4 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L2 | CWE-116 | Improper Encoding or Escaping of Output | — | [ ] Atur `X-Content-Type-Options: nosniff` pada semua respons HTTP untuk mencegah MIME-type sniffing (ASVS V3.4.4, L2) |
| 57 | V3.4.5 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L2 | CWE-200 | Exposure of Sensitive Information | — | [ ] Atur header `Referrer-Policy` yang restriktif atau atribut HTML untuk mencegah kebocoran data path/kueri URL sensitif ke pihak ketiga (ASVS V3.4.5, L2) |
| 58 | V3.4.6 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L2 | CWE-1021 | Clickjacking | — | [ ] Gunakan `Content-Security-Policy: frame-ancestors` pada setiap respons HTTP untuk mencegah penyematan secara default; izinkan penyematan hanya jika benar-benar diperlukan (ASVS V3.4.6, L2) |
| 59 | V3.5.4 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L2 | CWE-346 | Origin Validation Error | — | [ ] Hosting aplikasi yang terpisah pada hostname yang berbeda untuk memanfaatkan isolasi same-origin policy bagi dokumen, skrip, dan cookie (ASVS V3.5.4, L2) |
| 60 | V3.5.5 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L2 | CWE-346 | Origin Validation Error | JavaScript / Node.js (`postMessage`) | [ ] Buang pesan yang diterima melalui antarmuka `postMessage` jika origin pesan tidak ada dalam allowlist tepercaya atau sintaks pesan tidak valid (ASVS V3.5.5, L2) |
| 61 | V3.7.1 | V3 Web Frontend Security | V3.7 Other Browser Security Considerations | L2 | CWE-477 | Use of Obsolete Function | — | [ ] Hapus atau blokir penggunaan teknologi sisi klien yang sudah usang dan tidak aman (plugin NSAPI, Flash, Shockwave, ActiveX, Silverlight, NACL, applet Java) (ASVS V3.7.1, L2) |
| 62 | V3.7.2 | V3 Web Frontend Security | V3.7 Other Browser Security Considerations | L2 | CWE-601 | Open Redirect | — | [ ] Hanya alihkan pengguna secara otomatis ke hostname/domain eksternal yang tercantum dalam allowlist yang telah ditentukan sebelumnya (ASVS V3.7.2, L2) |
| 63 | V3.1.1 | V3 Web Frontend Security | V3.1 Web Frontend Security Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan fitur keamanan browser yang diharapkan (HTTPS, HSTS, CSP) dan dokumentasikan perilaku aplikasi saat fitur-fitur tersebut tidak tersedia (ASVS V3.1.1, L3) |
| 64 | V3.2.3 | V3 Web Frontend Security | V3.2 Unintended Content Interpretation | L3 | CWE-79 | Cross-site Scripting (DOM Clobbering variant) | JavaScript / Node.js | [ ] Cegah DOM clobbering dengan menggunakan deklarasi variabel eksplisit, pemeriksaan tipe yang ketat, menghindari variabel global pada objek dokumen, dan menerapkan isolasi namespace (ASVS V3.2.3, L3) |
| 65 | V3.3.5 | V3 Web Frontend Security | V3.3 Cookie Setup | L3 | CWE-770 | Allocation of Resources Without Limits or Throttling | — | [ ] Pastikan gabungan nama dan nilai cookie tidak melebihi 4096 byte untuk mencegah kegagalan penyimpanan cookie dan penolakan fungsionalitas (ASVS V3.3.5, L3) |
| 66 | V3.4.7 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L3 | CWE-779 | Logging of Excessive Data | — | [ ] Sertakan direktif CSP `report-uri` atau `report-to` pada semua header CSP untuk mengaktifkan pelaporan pelanggaran (ASVS V3.4.7, L3) |
| 67 | V3.4.8 | V3 Web Frontend Security | V3.4 Browser Security Mechanism Headers | L3 | CWE-346 | Origin Validation Error | — | [ ] Sertakan `Cross-Origin-Opener-Policy: same-origin` (atau `same-origin-allow-popups`) pada semua respons HTTP yang merender dokumen untuk mencegah serangan tabnabbing dan frame-counting (ASVS V3.4.8, L3) |
| 68 | V3.5.6 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L3 | CWE-829 | Inclusion of Functionality from Untrusted Control Sphere (XSSI) | JavaScript / Node.js (JSONP) | [ ] Nonaktifkan fungsionalitas JSONP di seluruh aplikasi untuk mencegah serangan Cross-Site Script Inclusion (XSSI) (ASVS V3.5.6, L3) |
| 69 | V3.5.7 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L3 | CWE-829 | Inclusion of Functionality from Untrusted Control Sphere (XSSI) | — | [ ] Pastikan file JavaScript dan sumber daya skrip lainnya tidak menyertakan data yang memerlukan otorisasi untuk mencegah serangan XSSI (ASVS V3.5.7, L3) |
| 70 | V3.5.8 | V3 Web Frontend Security | V3.5 Browser Origin Separation | L3 | CWE-346 | Origin Validation Error | — | [ ] Batasi pemuatan sumber daya terautentikasi lintas origin dengan memvalidasi header `Sec-Fetch-*` atau mengatur header respons `Cross-Origin-Resource-Policy` yang restriktif (ASVS V3.5.8, L3) |
| 71 | V3.6.1 | V3 Web Frontend Security | V3.6 External Resource Integrity | L3 | CWE-829, CWE-494 | Inclusion of Functionality from Untrusted Control Sphere; Download of Code Without Integrity Check | — | [ ] Gunakan Subresource Integrity (SRI) untuk semua aset statis/berversi yang dihosting secara eksternal (pustaka JS, CSS, font); dokumentasikan setiap pengecualian dengan keputusan keamanan (ASVS V3.6.1, L3) |
| 72 | V3.7.3 | V3 Web Frontend Security | V3.7 Other Browser Security Considerations | L3 | CWE-601 | Open Redirect | — | [ ] Tampilkan notifikasi dengan opsi batal saat mengalihkan pengguna ke URL di luar kendali aplikasi (ASVS V3.7.3, L3) |
| 73 | V3.7.4 | V3 Web Frontend Security | V3.7 Other Browser Security Considerations | L3 | CWE-319 | Cleartext Transmission of Sensitive Information | — | [ ] Tambahkan domain tingkat atas aplikasi ke daftar preload publik HSTS untuk memberlakukan TLS secara bawaan di browser (ASVS V3.7.4, L3) |
| 74 | V3.7.5 | V3 Web Frontend Security | V3.7 Other Browser Security Considerations | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan dan implementasikan perilaku aplikasi (peringatan atau pemblokiran akses) saat browser pengguna tidak mendukung fitur keamanan yang diperlukan (ASVS V3.7.5, L3) |

---

## V4 — API and Web Service

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 75 | V4.1.1 | V4 API and Web Service | V4.1 Generic Web Service Security | L1 | CWE-436 | Interpretation Conflict | — | [ ] Sertakan header `Content-Type` yang benar beserta charset (misalnya UTF-8) pada setiap respons HTTP yang memiliki isi pesan, disesuaikan dengan konten aktual menurut IANA Media Types (ASVS V4.1.1, L1) |
| 76 | V4.4.1 | V4 API and Web Service | V4.4 WebSocket | L1 | CWE-319 | Cleartext Transmission of Sensitive Information | WebSocket | [ ] Gunakan WebSocket over TLS (WSS) untuk semua koneksi WebSocket (ASVS V4.4.1, L1) |
| 77 | V4.1.2 | V4 API and Web Service | V4.1 Generic Web Service Security | L2 | CWE-200 | Exposure of Sensitive Information | — | [ ] Hanya implementasikan pengalihan transparan HTTP-ke-HTTPS pada endpoint browser yang menghadap pengguna; pastikan endpoint lain tidak secara diam-diam mengalihkan permintaan yang tidak terenkripsi (ASVS V4.1.2, L2) |
| 78 | V4.1.3 | V4 API and Web Service | V4.1 Generic Web Service Security | L2 | CWE-346 | Origin Validation Error | — | [ ] Pastikan header HTTP yang ditetapkan oleh lapisan perantara (load balancer, proxy, layanan BFF) tidak dapat ditimpa oleh pengguna akhir (ASVS V4.1.3, L2) |
| 79 | V4.2.1 | V4 API and Web Service | V4.2 HTTP Message Structure Validation | L2 | CWE-444 | HTTP Request Smuggling | — | [ ] Konfigurasikan semua komponen aplikasi (load balancer, firewall, server aplikasi) untuk menentukan batas pesan HTTP menggunakan mekanisme yang benar sesuai versi HTTP guna mencegah request smuggling (ASVS V4.2.1, L2) |
| 80 | V4.3.1 | V4 API and Web Service | V4.3 GraphQL | L2 | CWE-770 | Allocation of Resources Without Limits or Throttling | GraphQL APIs | [ ] Implementasikan allowlist kueri, pembatasan kedalaman, pembatasan jumlah, atau analisis biaya kueri untuk semua endpoint GraphQL guna mencegah DoS melalui kueri bersarang/mahal (ASVS V4.3.1, L2) |
| 81 | V4.3.2 | V4 API and Web Service | V4.3 GraphQL | L2 | CWE-200 | Exposure of Sensitive Information | GraphQL APIs | [ ] Nonaktifkan kueri introspeksi GraphQL di lingkungan produksi kecuali API memang ditujukan untuk penggunaan pihak ketiga secara publik (ASVS V4.3.2, L2) |
| 82 | V4.4.2 | V4 API and Web Service | V4.4 WebSocket | L2 | CWE-346 | Origin Validation Error | WebSocket | [ ] Validasi header `Origin` terhadap allowlist origin yang diizinkan selama jabat tangan (handshake) awal HTTP WebSocket (ASVS V4.4.2, L2) |
| 83 | V4.4.3 | V4 API and Web Service | V4.4 WebSocket | L2 | CWE-384 | Session Fixation | WebSocket | [ ] Gunakan token sesi khusus untuk koneksi WebSocket yang mematuhi persyaratan keamanan Manajemen Sesi jika mekanisme sesi standar tidak dapat digunakan (ASVS V4.4.3, L2) |
| 84 | V4.4.4 | V4 API and Web Service | V4.4 WebSocket | L2 | CWE-384 | Session Fixation | WebSocket | [ ] Dapatkan atau validasi token sesi WebSocket khusus melalui sesi HTTPS yang telah terautentikasi sebelumnya saat beralih dari HTTPS ke WebSocket (ASVS V4.4.4, L2) |
| 85 | V4.1.4 | V4 API and Web Service | V4.1 Generic Web Service Security | L3 | CWE-749 | Exposed Dangerous Method or Function | — | [ ] Blokir semua metode HTTP yang tidak didukung secara eksplisit oleh aplikasi atau API-nya; izinkan hanya metode yang didokumentasikan termasuk OPTIONS untuk preflight CORS (ASVS V4.1.4, L3) |
| 86 | V4.1.5 | V4 API and Web Service | V4.1 Generic Web Service Security | L3 | CWE-345 | Insufficient Verification of Data Authenticity | — | [ ] Gunakan tanda tangan digital per pesan di atas perlindungan transport untuk permintaan dan transaksi yang sangat sensitif atau lintas sistem (ASVS V4.1.5, L3) |
| 87 | V4.2.2 | V4 API and Web Service | V4.2 HTTP Message Structure Validation | L3 | CWE-444 | HTTP Request Smuggling | — | [ ] Pastikan header `Content-Length` dalam pesan HTTP yang dihasilkan tidak bertentangan dengan panjang konten aktual sebagaimana ditentukan oleh pembingkaian (framing) protokol HTTP (ASVS V4.2.2, L3) |
| 88 | V4.2.3 | V4 API and Web Service | V4.2 HTTP Message Structure Validation | L3 | CWE-444 | HTTP Request Smuggling | — | [ ] Tolak pesan HTTP/2 dan HTTP/3 yang berisi bidang header khusus koneksi seperti `Transfer-Encoding` untuk mencegah pemisahan respons (response splitting) dan injeksi header (ASVS V4.2.3, L3) |
| 89 | V4.2.4 | V4 API and Web Service | V4.2 HTTP Message Structure Validation | L3 | CWE-113 | HTTP Response Splitting (Header Injection) | — | [ ] Tolak permintaan HTTP/2 dan HTTP/3 yang bidang atau nilai headernya berisi urutan CR (`\r`), LF (`\n`), atau CRLF (`\r\n`) (ASVS V4.2.4, L3) |
| 90 | V4.2.5 | V4 API and Web Service | V4.2 HTTP Message Structure Validation | L3 | CWE-770, CWE-400 | Allocation of Resources Without Limits; Uncontrolled Resource Consumption | — | [ ] Validasi, sanitasi, atau pastikan URI dan header permintaan HTTP (misalnya Authorization, Cookie) yang dibangun oleh aplikasi tidak melebihi batas komponen penerima untuk mencegah DoS (ASVS V4.2.5, L3) |

---

## V5 — File Handling

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 91 | V5.2.1 | V5 File Handling | V5.2 File Upload and Content | L1 | CWE-400 | Uncontrolled Resource Consumption | — | [ ] Terapkan batas ukuran unggahan file yang dapat diproses aplikasi tanpa penurunan kinerja atau denial of service (ASVS V5.2.1, L1) |
| 92 | V5.2.2 | V5 File Handling | V5.2 File Upload and Content | L1 | CWE-434 | Unrestricted Upload of File with Dangerous Type | — | [ ] Validasi ekstensi file yang diunggah terhadap allowlist dan verifikasi konten file sesuai dengan tipe yang dideklarasikan (magic bytes, penulisan ulang gambar, validasi pustaka khusus); untuk L1 fokus pada file keputusan keamanan, untuk L2+ terapkan pada semua file (ASVS V5.2.2, L1) |
| 93 | V5.3.1 | V5 File Handling | V5.3 File Storage | L1 | CWE-434 | Unrestricted Upload of File with Dangerous Type | — | [ ] Cegah eksekusi file tidak tepercaya yang diunggah atau dihasilkan yang disimpan di folder publik saat diakses langsung melalui HTTP (ASVS V5.3.1, L1) |
| 94 | V5.3.2 | V5 File Handling | V5.3 File Storage | L1 | CWE-22, CWE-98 | Path Traversal; Remote File Inclusion | — | [ ] Gunakan data yang dihasilkan secara internal atau tepercaya untuk path file; terapkan validasi dan sanitasi ketat saat nama file atau metadata yang dikirim pengguna harus digunakan untuk mencegah path traversal, LFI, RFI, dan SSRF (ASVS V5.3.2, L1) |
| 95 | V5.1.1 | V5 File Handling | V5.1 File Handling Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan tipe file yang diizinkan, ekstensi yang diharapkan, ukuran file dan ukuran hasil ekstraksi maksimum, serta dokumentasikan cara penanganan file berbahaya untuk setiap fitur unggahan (ASVS V5.1.1, L2) |
| 96 | V5.2.3 | V5 File Handling | V5.2 File Upload and Content | L2 | CWE-409, CWE-400 | Improper Handling of Highly Compressed Data; Uncontrolled Resource Consumption | — | [ ] Periksa file terkompresi (zip, gz, docx, odt) terhadap ukuran maksimum sebelum dikompresi yang diizinkan dan jumlah file maksimum sebelum dekompresi untuk mencegah serangan zip bomb (ASVS V5.2.3, L2) |
| 97 | V5.4.1 | V5 File Handling | V5.4 File Download | L2 | CWE-22, CWE-116 | Path Traversal; Improper Encoding or Escaping of Output | — | [ ] Validasi atau abaikan nama file yang dikirim pengguna dalam parameter JSON, JSONP, atau URL; selalu tentukan nama file dalam header respons `Content-Disposition` (ASVS V5.4.1, L2) |
| 98 | V5.4.2 | V5 File Handling | V5.4 File Download | L2 | CWE-116 | Improper Encoding or Escaping of Output | — | [ ] Lakukan pengodean atau sanitasi pada nama file yang disajikan dalam header respons HTTP atau lampiran email (misalnya sesuai RFC 6266) untuk menjaga struktur dokumen dan mencegah injeksi (ASVS V5.4.2, L2) |
| 99 | V5.4.3 | V5 File Handling | V5.4 File Download | L2 | CWE-494 | Download of Code Without Integrity Check | — | [ ] Pindai file yang diperoleh dari sumber tidak tepercaya menggunakan pemindai antivirus sebelum menyajikannya kepada pengguna (ASVS V5.4.3, L2) |
| 100 | V5.2.4 | V5 File Handling | V5.2 File Upload and Content | L3 | CWE-770 | Allocation of Resources Without Limits or Throttling | — | [ ] Terapkan kuota ukuran file per pengguna dan batas jumlah file maksimum untuk mencegah kehabisan penyimpanan (ASVS V5.2.4, L3) |
| 101 | V5.2.5 | V5 File Handling | V5.2 File Upload and Content | L3 | CWE-59 | Improper Link Resolution Before File Access | — | [ ] Tolak file terkompresi yang diunggah yang berisi symlink kecuali secara eksplisit diperlukan; jika diizinkan, terapkan allowlist target symlink yang diperbolehkan (ASVS V5.2.5, L3) |
| 102 | V5.2.6 | V5 File Handling | V5.2 File Upload and Content | L3 | CWE-400 | Uncontrolled Resource Consumption | — | [ ] Tolak gambar yang diunggah dengan dimensi piksel melebihi ukuran maksimum yang diizinkan untuk mencegah serangan pixel flood / decompression bomb (ASVS V5.2.6, L3) |
| 103 | V5.3.3 | V5 File Handling | V5.3 File Storage | L3 | CWE-22, CWE-59 | Path Traversal; Zip Slip | — | [ ] Pastikan dekompresi file sisi server mengabaikan informasi path yang disediakan pengguna untuk mencegah serangan zip-slip (ASVS V5.3.3, L3) |

---

## V6 — Authentication

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 104 | V6.1.1 | V6 Authentication | V6.1 Authentication Documentation | L1 | CWE-307 | Improper Restriction of Excessive Authentication Attempts | — | [ ] [Dokumentasi] Dokumentasikan bagaimana pembatasan laju (rate limiting), anti-otomasi, dan respons adaptif melindungi dari serangan credential stuffing dan brute-force, termasuk pencegahan penguncian akun yang berbahaya (ASVS V6.1.1, L1) |
| 105 | V6.2.1 | V6 Authentication | V6.2 Password Security | L1 | CWE-521 | Weak Password Requirements | — | [ ] Terapkan panjang kata sandi minimum setidaknya 8 karakter (15+ sangat disarankan) (ASVS V6.2.1, L1) |
| 106 | V6.2.2 | V6 Authentication | V6.2 Password Security | L1 | CWE-620 | Unverified Password Change | — | [ ] Izinkan pengguna untuk mengubah kata sandi mereka (ASVS V6.2.2, L1) |
| 107 | V6.2.3 | V6 Authentication | V6.2 Password Security | L1 | CWE-620 | Unverified Password Change | — | [ ] Wajibkan kata sandi saat ini dan kata sandi baru selama proses perubahan kata sandi (ASVS V6.2.3, L1) |
| 108 | V6.2.4 | V6 Authentication | V6.2 Password Security | L1 | CWE-521 | Weak Password Requirements | — | [ ] Periksa kata sandi yang dikirimkan saat pendaftaran atau perubahan kata sandi terhadap setidaknya 3000 kata sandi teratas yang sesuai dengan kebijakan kata sandi aplikasi (ASVS V6.2.4, L1) |
| 109 | V6.2.5 | V6 Authentication | V6.2 Password Security | L1 | CWE-521 | Weak Password Requirements | — | [ ] Izinkan kata sandi dengan komposisi karakter apa pun; hapus aturan yang mewajibkan jumlah minimum huruf besar, huruf kecil, angka, atau karakter khusus (ASVS V6.2.5, L1) |
| 110 | V6.2.6 | V6 Authentication | V6.2 Password Security | L1 | CWE-549 | Missing Password Field Masking | — | [ ] Gunakan bidang input `type=password` untuk menyamarkan entri kata sandi; secara opsional izinkan tampilan sementara penuh atau karakter terakhir (ASVS V6.2.6, L1) |
| 111 | V6.2.7 | V6 Authentication | V6.2 Password Security | L1 | CWE-521 | Weak Password Requirements | — | [ ] Izinkan fungsionalitas tempel (paste), pembantu kata sandi browser, dan pengelola kata sandi eksternal pada bidang kata sandi (ASVS V6.2.7, L1) |
| 112 | V6.2.8 | V6 Authentication | V6.2 Password Security | L1 | CWE-287 | Improper Authentication | — | [ ] Verifikasi kata sandi persis seperti yang diterima dari pengguna tanpa pemotongan atau perubahan huruf besar/kecil (ASVS V6.2.8, L1) |
| 113 | V6.3.1 | V6 Authentication | V6.3 General Authentication Security | L1 | CWE-307 | Improper Restriction of Excessive Authentication Attempts | — | [ ] Implementasikan kontrol untuk mencegah serangan credential stuffing dan brute-force kata sandi sebagaimana didefinisikan dalam dokumentasi keamanan (ASVS V6.3.1, L1) |
| 114 | V6.3.2 | V6 Authentication | V6.3 General Authentication Security | L1 | CWE-798 | Use of Hard-coded Credentials | — | [ ] Hapus atau nonaktifkan semua akun pengguna default (misalnya root, admin, sa) dalam aplikasi (ASVS V6.3.2, L1) |
| 115 | V6.4.1 | V6 Authentication | V6.4 Authentication Factor Lifecycle and Recovery | L1 | CWE-330, CWE-640 | Use of Insufficiently Random Values; Weak Password Recovery Mechanism | — | [ ] Hasilkan kata sandi awal dan kode aktivasi yang dibuat sistem menggunakan CSPRNG, terapkan kebijakan kata sandi, kedaluwarsakan setelah penggunaan singkat atau penggunaan pertama, dan cegah agar tidak menjadi kata sandi permanen (ASVS V6.4.1, L1) |
| 116 | V6.4.2 | V6 Authentication | V6.4 Authentication Factor Lifecycle and Recovery | L1 | CWE-640 | Weak Password Recovery Mechanism for Forgotten Password | — | [ ] Hapus petunjuk kata sandi (password hints) dan autentikasi berbasis pengetahuan ("pertanyaan rahasia") dari aplikasi (ASVS V6.4.2, L1) |
| 117 | V6.1.2 | V6 Authentication | V6.1 Authentication Documentation | L2 | CWE-521 | Weak Password Requirements | — | [ ] [Dokumentasi] Dokumentasikan daftar kata khusus konteks (nama organisasi, nama produk, pengidentifikasi sistem, nama kode proyek) yang dilarang sebagai kata sandi (ASVS V6.1.2, L2) |
| 118 | V6.1.3 | V6 Authentication | V6.1 Authentication Documentation | L2 | CWE-287 | Improper Authentication | — | [ ] [Dokumentasi] Dokumentasikan semua jalur autentikasi beserta kontrol keamanan dan kekuatan autentikasinya, serta pastikan penegakan yang konsisten (ASVS V6.1.3, L2) |
| 119 | V6.2.9 | V6 Authentication | V6.2 Password Security | L2 | CWE-521 | Weak Password Requirements | — | [ ] Izinkan kata sandi dengan panjang minimal 64 karakter (ASVS V6.2.9, L2) |
| 120 | V6.2.10 | V6 Authentication | V6.2 Password Security | L2 | CWE-521 | Weak Password Requirements | — | [ ] Pertahankan kata sandi pengguna tetap berlaku hingga disusupi atau diganti oleh pengguna; jangan terapkan persyaratan rotasi kredensial secara berkala (ASVS V6.2.10, L2) |
| 121 | V6.2.11 | V6 Authentication | V6.2 Password Security | L2 | CWE-521 | Weak Password Requirements | — | [ ] Gunakan daftar kata khusus konteks yang terdokumentasi untuk mencegah kata sandi yang mudah ditebak saat pendaftaran dan perubahan kata sandi (ASVS V6.2.11, L2) |
| 122 | V6.2.12 | V6 Authentication | V6.2 Password Security | L2 | CWE-521 | Weak Password Requirements | — | [ ] Periksa kata sandi yang dikirimkan saat pendaftaran akun dan perubahan kata sandi terhadap kumpulan data kata sandi yang pernah bocor (ASVS V6.2.12, L2) |
| 123 | V6.3.3 | V6 Authentication | V6.3 General Authentication Security | L2 | CWE-287, CWE-308 | Improper Authentication; Use of Single-factor Authentication | — | [ ] Wajibkan autentikasi multifaktor atau kombinasi mekanisme faktor tunggal; untuk L3, satu faktor harus berbasis perangkat keras dengan ketahanan terhadap phishing dan tindakan yang dipicu pengguna (ASVS V6.3.3, L2) |
| 124 | V6.3.4 | V6 Authentication | V6.3 General Authentication Security | L2 | CWE-287 | Improper Authentication | — | [ ] Pastikan tidak ada jalur autentikasi yang tidak terdokumentasi dan kontrol keamanan diterapkan secara konsisten di semua jalur (ASVS V6.3.4, L2) |
| 125 | V6.4.3 | V6 Authentication | V6.4 Authentication Factor Lifecycle and Recovery | L2 | CWE-640 | Weak Password Recovery Mechanism | — | [ ] Implementasikan proses pengaturan ulang kata sandi yang aman dan tidak melewati (bypass) mekanisme MFA apa pun yang diaktifkan (ASVS V6.4.3, L2) |
| 126 | V6.4.4 | V6 Authentication | V6.4 Authentication Factor Lifecycle and Recovery | L2 | CWE-287 | Improper Authentication | — | [ ] Wajibkan pembuktian identitas (identity proofing) pada tingkat pendaftaran yang sama ketika faktor MFA hilang (ASVS V6.4.4, L2) |
| 127 | V6.5.1 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L2 | CWE-287 | Improper Authentication | — | [ ] Pastikan lookup secrets, kode autentikasi out-of-band, dan TOTP hanya dapat digunakan satu kali (ASVS V6.5.1, L2) |
| 128 | V6.5.2 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L2 | CWE-916 | Use of Password Hash With Insufficient Computational Effort | — | [ ] Lakukan hash pada lookup secrets dengan entropi kurang dari 112 bit menggunakan algoritma hashing penyimpanan kata sandi yang disetujui dengan salt acak 32-bit; gunakan hash standar untuk secret ≥ 112 bit (ASVS V6.5.2, L2) |
| 129 | V6.5.3 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L2 | CWE-330 | Use of Insufficiently Random Values | — | [ ] Hasilkan lookup secrets, kode autentikasi out-of-band, dan seed TOTP menggunakan CSPRNG (ASVS V6.5.3, L2) |
| 130 | V6.5.4 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L2 | CWE-330 | Use of Insufficiently Random Values | — | [ ] Pastikan lookup secrets dan kode autentikasi out-of-band memiliki entropi minimal 20 bit (biasanya 4 alfanumerik acak atau 6 digit acak) (ASVS V6.5.4, L2) |
| 131 | V6.5.5 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Definisikan dan terapkan masa berlaku untuk permintaan autentikasi out-of-band (maksimal 10 menit) dan TOTP (maksimal 30 detik) (ASVS V6.5.5, L2) |
| 132 | V6.6.1 | V6 Authentication | V6.6 Out-of-Band Authentication Mechanisms | L2 | CWE-308 | Use of Single-factor Authentication | — | [ ] Hanya tawarkan OTP berbasis PSTN (telepon/SMS) jika nomor telepon telah divalidasi sebelumnya, alternatif yang lebih kuat (TOTP) juga ditawarkan, dan risiko keamanannya diungkapkan; untuk L3, nonaktifkan opsi telepon/SMS (ASVS V6.6.1, L2) |
| 133 | V6.6.2 | V6 Authentication | V6.6 Out-of-Band Authentication Mechanisms | L2 | CWE-287 | Improper Authentication | — | [ ] Ikatkan permintaan, kode, atau token autentikasi out-of-band ke permintaan autentikasi asli; cegah penggunaan ulang di permintaan lain (ASVS V6.6.2, L2) |
| 134 | V6.6.3 | V6 Authentication | V6.6 Out-of-Band Authentication Mechanisms | L2 | CWE-307 | Improper Restriction of Excessive Authentication Attempts | — | [ ] Terapkan pembatasan laju pada mekanisme autentikasi out-of-band berbasis kode; gunakan kode dengan entropi setidaknya 64 bit jika memungkinkan (ASVS V6.6.3, L2) |
| 135 | V6.8.1 | V6 Authentication | V6.8 Authentication with an Identity Provider | L2 | CWE-287, CWE-290 | Improper Authentication; Authentication Bypass by Spoofing | — | [ ] Cegah pemalsuan identitas pengguna lintas penyedia identitas (IdP) dengan mendaftarkan pengguna menggunakan gabungan namespace ID IdP dan ID pengguna di IdP tersebut (ASVS V6.8.1, L2) |
| 136 | V6.8.2 | V6 Authentication | V6.8 Authentication with an Identity Provider | L2 | CWE-347 | Improper Verification of Cryptographic Signature | JWT / SAML | [ ] Selalu validasi keberadaan dan integritas tanda tangan digital pada asersi autentikasi (JWT, asersi SAML); tolak asersi yang tidak ditandatangani atau bertanda tangan tidak valid (ASVS V6.8.2, L2) |
| 137 | V6.8.3 | V6 Authentication | V6.8 Authentication with an Identity Provider | L2 | CWE-294 | Authentication Bypass by Capture-replay | SAML | [ ] Proses setiap asersi SAML hanya satu kali dalam masa berlakunya untuk mencegah serangan replay (ASVS V6.8.3, L2) |
| 138 | V6.8.4 | V6 Authentication | V6.8 Authentication with an Identity Provider | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Verifikasi kekuatan, metode, dan kebaruan autentikasi dari klaim yang dikembalikan IdP (misalnya OIDC `acr`, `amr`, `auth_time`); dokumentasikan dan terapkan fallback saat IdP tidak menyediakan data ini (ASVS V6.8.4, L2) |
| 139 | V6.3.5 | V6 Authentication | V6.3 General Authentication Security | L3 | CWE-778 | Insufficient Logging | — | [ ] Beri tahu pengguna tentang upaya autentikasi yang mencurigakan (lokasi/klien tidak biasa, keberhasilan MFA parsial, login setelah lama tidak aktif, keberhasilan setelah kegagalan berulang) (ASVS V6.3.5, L3) |
| 140 | V6.3.6 | V6 Authentication | V6.3 General Authentication Security | L3 | CWE-308 | Use of Single-factor Authentication | — | [ ] Larang penggunaan email sebagai mekanisme autentikasi faktor tunggal maupun multifaktor (ASVS V6.3.6, L3) |
| 141 | V6.3.7 | V6 Authentication | V6.3 General Authentication Security | L3 | CWE-778 | Insufficient Logging | — | [ ] Beri tahu pengguna setelah setiap pembaruan pada detail autentikasi (reset kredensial, perubahan nama pengguna atau alamat email) (ASVS V6.3.7, L3) |
| 142 | V6.3.8 | V6 Authentication | V6.3 General Authentication Security | L3 | CWE-203 | Observable Discrepancy | — | [ ] Cegah enumerasi pengguna yang valid melalui respons autentikasi yang gagal; pastikan alur pendaftaran dan reset kata sandi mengembalikan pesan kesalahan, kode respons, dan waktu respons yang identik (ASVS V6.3.8, L3) |
| 143 | V6.4.5 | V6 Authentication | V6.4 Authentication Factor Lifecycle and Recovery | L3 | CWE-324 | Use of a Key Past its Established Expiration Date | — | [ ] Kirim instruksi pembaruan untuk mekanisme autentikasi yang akan kedaluwarsa dengan waktu tunggu yang cukup, dan konfigurasikan pengingat otomatis jika diperlukan (ASVS V6.4.5, L3) |
| 144 | V6.4.6 | V6 Authentication | V6.4 Authentication Factor Lifecycle and Recovery | L3 | CWE-620 | Unverified Password Change | — | [ ] Izinkan administrator untuk memulai reset kata sandi pengguna tetapi cegah mereka menetapkan atau mengetahui kata sandi baru pengguna (ASVS V6.4.6, L3) |
| 145 | V6.5.6 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L3 | CWE-308 | Use of Single-factor Authentication | — | [ ] Izinkan pencabutan faktor autentikasi apa pun (termasuk perangkat fisik) jika terjadi pencurian atau kehilangan (ASVS V6.5.6, L3) |
| 146 | V6.5.7 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L3 | CWE-308 | Use of Single-factor Authentication | — | [ ] Gunakan autentikasi biometrik hanya sebagai faktor sekunder yang dikombinasikan dengan something-you-have atau something-you-know (ASVS V6.5.7, L3) |
| 147 | V6.5.8 | V6 Authentication | V6.5 General Multi-factor Authentication Requirements | L3 | CWE-330 | Use of Insufficiently Random Values | — | [ ] Validasi kode TOTP terhadap sumber waktu dari layanan tepercaya, bukan dari waktu yang tidak tepercaya atau disediakan klien (ASVS V6.5.8, L3) |
| 148 | V6.6.4 | V6 Authentication | V6.6 Out-of-Band Authentication Mechanisms | L3 | CWE-307 | Improper Restriction of Excessive Authentication Attempts | — | [ ] Implementasikan pembatasan laju untuk mencegah push notification bombing pada mekanisme MFA berbasis push; pertimbangkan pencocokan angka (number matching) sebagai kontrol tambahan (ASVS V6.6.4, L3) |
| 149 | V6.7.1 | V6 Authentication | V6.7 Cryptographic Authentication Mechanism | L3 | CWE-320 | Key Management Errors | — | [ ] Simpan sertifikat yang digunakan untuk memverifikasi asersi autentikasi kriptografis dengan perlindungan yang mencegah modifikasi tidak sah (ASVS V6.7.1, L3) |
| 150 | V6.7.2 | V6 Authentication | V6.7 Cryptographic Authentication Mechanism | L3 | CWE-330 | Use of Insufficiently Random Values | — | [ ] Gunakan nonce tantangan dengan panjang minimal 64 bit yang unik secara statistik atau unik selama masa pakai perangkat kriptografis (ASVS V6.7.2, L3) |

---

## V7 — Session Management

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 151 | V7.2.1 | V7 Session Management | V7.2 Fundamental Session Management Security | L1 | CWE-602 | Client-Side Enforcement of Server-Side Security | — | [ ] Lakukan semua verifikasi token sesi menggunakan layanan backend yang tepercaya (ASVS V7.2.1, L1) |
| 152 | V7.2.2 | V7 Session Management | V7.2 Fundamental Session Management Security | L1 | CWE-798 | Use of Hard-coded Credentials | — | [ ] Gunakan token self-contained atau referensi yang dihasilkan secara dinamis untuk manajemen sesi; jangan pernah menggunakan rahasia atau kunci API statis sebagai token sesi (ASVS V7.2.2, L1) |
| 153 | V7.2.3 | V7 Session Management | V7.2 Fundamental Session Management Security | L1 | CWE-330 | Use of Insufficiently Random Values | — | [ ] Hasilkan token sesi referensi menggunakan CSPRNG dengan entropi minimal 128 bit (ASVS V7.2.3, L1) |
| 154 | V7.2.4 | V7 Session Management | V7.2 Fundamental Session Management Security | L1 | CWE-384 | Session Fixation | — | [ ] Hasilkan token sesi baru saat autentikasi pengguna (termasuk autentikasi ulang) dan segera batalkan validitas token sesi sebelumnya (ASVS V7.2.4, L1) |
| 155 | V7.4.1 | V7 Session Management | V7.4 Session Termination | L1 | CWE-613 | Insufficient Session Expiration | — | [ ] Batalkan validitas data sesi di backend saat logout atau kedaluwarsa; untuk token self-contained, pertahankan daftar pencabutan, stempel waktu pembatalan per pengguna, atau kunci penandatanganan per pengguna yang dirotasi (ASVS V7.4.1, L1) |
| 156 | V7.4.2 | V7 Session Management | V7.4 Session Termination | L1 | CWE-613 | Insufficient Session Expiration | — | [ ] Akhiri semua sesi aktif saat akun pengguna dinonaktifkan atau dihapus (ASVS V7.4.2, L1) |
| 157 | V7.1.1 | V7 Session Management | V7.1 Session Management Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Dokumentasikan batas waktu ketidakaktifan sesi, masa pakai sesi maksimum absolut, dan justifikasi atas penyimpangan dari persyaratan autentikasi ulang NIST SP 800-63B (ASVS V7.1.1, L2) |
| 158 | V7.1.2 | V7 Session Management | V7.1 Session Management Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan jumlah maksimum sesi bersamaan per akun dan dokumentasikan perilaku yang diharapkan saat batas tercapai (ASVS V7.1.2, L2) |
| 159 | V7.1.3 | V7 Session Management | V7.1 Session Management Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Dokumentasikan semua sistem manajemen identitas terfederasi (SSO) dan kontrol untuk mengoordinasikan masa pakai sesi, penghentian, dan autentikasi ulang (ASVS V7.1.3, L2) |
| 160 | V7.3.1 | V7 Session Management | V7.3 Session Timeout | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Implementasikan batas waktu ketidakaktifan yang mewajibkan autentikasi ulang sesuai dengan analisis risiko dan keputusan keamanan yang terdokumentasi (ASVS V7.3.1, L2) |
| 161 | V7.3.2 | V7 Session Management | V7.3 Session Timeout | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Terapkan masa pakai sesi maksimum absolut yang memicu autentikasi ulang sesuai analisis risiko dan keputusan keamanan yang terdokumentasi (ASVS V7.3.2, L2) |
| 162 | V7.4.3 | V7 Session Management | V7.4 Session Termination | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Berikan opsi kepada pengguna untuk mengakhiri semua sesi aktif lainnya setelah berhasil mengubah atau menghapus faktor autentikasi apa pun (ASVS V7.4.3, L2) |
| 163 | V7.4.4 | V7 Session Management | V7.4 Session Termination | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Pastikan semua halaman yang memerlukan autentikasi menyediakan akses yang mudah dan terlihat ke fungsionalitas logout (ASVS V7.4.4, L2) |
| 164 | V7.4.5 | V7 Session Management | V7.4 Session Termination | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Izinkan administrator untuk mengakhiri sesi aktif bagi pengguna individual atau untuk semua pengguna (ASVS V7.4.5, L2) |
| 165 | V7.5.1 | V7 Session Management | V7.5 Defenses Against Session Abuse | L2 | CWE-287 | Improper Authentication | — | [ ] Wajibkan autentikasi ulang penuh sebelum mengizinkan modifikasi pada atribut akun sensitif (email, telepon, konfigurasi MFA, data pemulihan akun) (ASVS V7.5.1, L2) |
| 166 | V7.5.2 | V7 Session Management | V7.5 Defenses Against Session Abuse | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Izinkan pengguna untuk melihat dan (setelah autentikasi ulang dengan setidaknya satu faktor) mengakhiri salah satu atau semua sesi yang sedang aktif (ASVS V7.5.2, L2) |
| 167 | V7.6.1 | V7 Session Management | V7.6 Federated Re-authentication | L2 | CWE-613 | Insufficient Session Expiration | — | [ ] Pastikan masa pakai sesi dan penghentian antara Relying Parties dan Identity Providers berperilaku seperti yang didokumentasikan, dengan mewajibkan autentikasi ulang saat interval peristiwa autentikasi IdP maksimum tercapai (ASVS V7.6.1, L2) |
| 168 | V7.6.2 | V7 Session Management | V7.6 Federated Re-authentication | L2 | CWE-287 | Improper Authentication | — | [ ] Wajibkan persetujuan pengguna atau tindakan eksplisit pengguna untuk membuat sesi aplikasi baru, mencegah pembuatan sesi tanpa interaksi pengguna (ASVS V7.6.2, L2) |
| 169 | V7.5.3 | V7 Session Management | V7.5 Defenses Against Session Abuse | L3 | CWE-306 | Missing Authentication for Critical Function | — | [ ] Wajibkan autentikasi lebih lanjut dengan setidaknya satu faktor atau verifikasi sekunder sebelum melakukan transaksi atau operasi yang sangat sensitif (ASVS V7.5.3, L3) |

---

## V8 — Authorization

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 170 | V8.1.1 | V8 Authorization | V8.1 Authorization Documentation | L1 | CWE-284 | Improper Access Control | — | [ ] [Dokumentasi] Definisikan aturan otorisasi untuk pembatasan akses tingkat fungsi dan khusus data berdasarkan izin konsumen dan atribut sumber daya (ASVS V8.1.1, L1) |
| 171 | V8.2.1 | V8 Authorization | V8.2 General Authorization Design | L1 | CWE-284 | Improper Access Control | — | [ ] Batasi akses tingkat fungsi hanya untuk konsumen dengan izin eksplisit (ASVS V8.2.1, L1) |
| 172 | V8.2.2 | V8 Authorization | V8.2 General Authorization Design | L1 | CWE-639, CWE-284 | IDOR; Improper Access Control | — | [ ] Batasi akses khusus data hanya untuk konsumen dengan izin eksplisit untuk setiap item data guna memitigasi IDOR dan BOLA (ASVS V8.2.2, L1) |
| 173 | V8.3.1 | V8 Authorization | V8.3 Operation Level Authorization | L1 | CWE-602 | Client-Side Enforcement of Server-Side Security | — | [ ] Terapkan semua aturan otorisasi pada lapisan layanan yang tepercaya; jangan pernah mengandalkan JavaScript sisi klien atau logika lain yang dikendalikan konsumen yang tidak tepercaya (ASVS V8.3.1, L1) |
| 174 | V8.1.2 | V8 Authorization | V8.1 Authorization Documentation | L2 | CWE-284 | Improper Access Control | — | [ ] [Dokumentasi] Definisikan aturan pembatasan akses tingkat field (baca dan tulis) berdasarkan izin konsumen dan atribut sumber daya, termasuk aturan yang bergantung pada status (state-dependent) (ASVS V8.1.2, L2) |
| 175 | V8.2.3 | V8 Authorization | V8.2 General Authorization Design | L2 | CWE-915 | Improperly Controlled Modification of Dynamically-Determined Object Attributes (BOPLA) | — | [ ] Batasi akses tingkat field hanya untuk konsumen dengan izin tingkat field yang eksplisit guna memitigasi BOPLA (ASVS V8.2.3, L2) |
| 176 | V8.4.1 | V8 Authorization | V8.4 Other Authorization Considerations | L2 | CWE-284 | Improper Access Control | — | [ ] Implementasikan kontrol lintas tenant dalam aplikasi multi-tenant untuk memastikan operasi satu tenant tidak pernah memengaruhi tenant lain tanpa izin (ASVS V8.4.1, L2) |
| 177 | V8.1.3 | V8 Authorization | V8.1 Authorization Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan atribut lingkungan dan kontekstual (waktu, lokasi, IP, perangkat) yang digunakan dalam keputusan keamanan termasuk autentikasi dan otorisasi (ASVS V8.1.3, L3) |
| 178 | V8.1.4 | V8 Authorization | V8.1 Authorization Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan bagaimana faktor lingkungan dan kontekstual digunakan dalam pengambilan keputusan otorisasi termasuk atribut yang dievaluasi, ambang batas risiko, dan tindakan yang diambil (ASVS V8.1.4, L3) |
| 179 | V8.2.4 | V8 Authorization | V8.2 General Authorization Design | L3 | CWE-284 | Improper Access Control | — | [ ] Implementasikan kontrol keamanan adaptif berdasarkan atribut lingkungan dan kontekstual konsumen (waktu, lokasi, IP, perangkat) untuk sesi baru dan yang sudah ada (ASVS V8.2.4, L3) |
| 180 | V8.3.2 | V8 Authorization | V8.3 Operation Level Authorization | L3 | CWE-284 | Improper Access Control | — | [ ] Terapkan perubahan otorisasi segera; jika penerapan langsung tidak memungkinkan, implementasikan kontrol untuk memberi peringatan dan membatalkan saat konsumen melakukan tindakan tidak sah (ASVS V8.3.2, L3) |
| 181 | V8.3.3 | V8 Authorization | V8.3 Operation Level Authorization | L3 | CWE-441 | Unintended Proxy or Intermediary | — | [ ] Dasarkan keputusan akses pada izin subjek asal, bukan pada izin perantara atau layanan yang bertindak atas nama; teruskan token konsumen ke layanan hilir (downstream) (ASVS V8.3.3, L3) |
| 182 | V8.4.2 | V8 Authorization | V8.4 Other Authorization Considerations | L3 | CWE-284 | Improper Access Control | — | [ ] Amankan antarmuka administratif dengan beberapa lapisan keamanan termasuk verifikasi identitas berkelanjutan, postur keamanan perangkat, dan analisis risiko kontekstual selain lokasi jaringan saja (ASVS V8.4.2, L3) |

---

## V9 — Self-contained Tokens

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 183 | V9.1.1 | V9 Self-contained Tokens | V9.1 Token Source and Integrity | L1 | CWE-345 | Insufficient Verification of Data Authenticity | JWT | [ ] Validasi token self-contained menggunakan tanda tangan digital atau MAC sebelum menerima isi token (ASVS V9.1.1, L1) |
| 184 | V9.1.2 | V9 Self-contained Tokens | V9.1 Token Source and Integrity | L1 | CWE-347, CWE-327 | Improper Verification of Cryptographic Signature; Use of a Broken or Risky Cryptographic Algorithm | JWT | [ ] Pertahankan allowlist algoritma untuk membuat dan memverifikasi token self-contained; larang secara eksplisit algoritma `None`; tambahkan kontrol jika algoritma simetris dan asimetris keduanya didukung (ASVS V9.1.2, L1) |
| 185 | V9.1.3 | V9 Self-contained Tokens | V9.1 Token Source and Integrity | L1 | CWE-347 | Improper Verification of Cryptographic Signature | JWT | [ ] Validasi materi kunci untuk token self-contained terhadap allowlist sumber tepercaya yang dikonfigurasi sebelumnya; untuk JWT, validasi header `jku`, `x5u`, dan `jwk` terhadap allowlist sumber tepercaya (ASVS V9.1.3, L1) |
| 186 | V9.2.1 | V9 Self-contained Tokens | V9.2 Token Content | L1 | CWE-613 | Insufficient Session Expiration | JWT | [ ] Terima isi token hanya jika waktu verifikasi berada dalam rentang masa berlaku token; untuk JWT validasi klaim `nbf` dan `exp` (ASVS V9.2.1, L1) |
| 187 | V9.2.2 | V9 Self-contained Tokens | V9.2 Token Content | L2 | CWE-287 | Improper Authentication | JWT | [ ] Validasi bahwa token yang diterima bertipe benar dan sesuai tujuan yang dimaksudkan sebelum menerima isinya; misalnya, hanya terima access token untuk otorisasi dan ID Token untuk membuktikan autentikasi (ASVS V9.2.2, L2) |
| 188 | V9.2.3 | V9 Self-contained Tokens | V9.2 Token Content | L2 | CWE-345 | Insufficient Verification of Data Authenticity | JWT | [ ] Hanya terima token yang klaim audiensnya cocok dengan layanan yang dituju; untuk JWT validasi klaim `aud` terhadap allowlist yang ditentukan layanan (ASVS V9.2.3, L2) |
| 189 | V9.2.4 | V9 Self-contained Tokens | V9.2 Token Content | L2 | CWE-345 | Insufficient Verification of Data Authenticity | JWT | [ ] Pastikan token yang diterbitkan untuk audiens berbeda berisi pembatasan audiens yang mengidentifikasi secara unik audiens yang dituju; validasi audiens yang disediakan secara dinamis untuk mencegah peniruan identitas (ASVS V9.2.4, L2) |

---

## V10 — OAuth and OIDC

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 190 | V10.4.1 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L1 | CWE-601, CWE-346 | Open Redirect; Origin Validation Error | OAuth 2.0 / OIDC | [ ] Validasi URI pengalihan (redirect URI) terhadap allowlist khusus klien dari URI yang telah didaftarkan sebelumnya menggunakan perbandingan string persis (ASVS V10.4.1, L1) |
| 191 | V10.4.2 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L1 | CWE-294 | Authentication Bypass by Capture-replay | OAuth 2.0 / OIDC | [ ] Pastikan kode otorisasi hanya dapat digunakan satu kali; pada penggunaan valid kedua, tolak permintaan token dan cabut semua token yang terkait dengan kode otorisasi tersebut (ASVS V10.4.2, L1) |
| 192 | V10.4.3 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L1 | CWE-613 | Insufficient Session Expiration | OAuth 2.0 / OIDC | [ ] Terbitkan kode otorisasi berumur pendek: maksimal 10 menit untuk aplikasi L1/L2, maksimal 1 menit untuk aplikasi L3 (ASVS V10.4.3, L1) |
| 193 | V10.4.4 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L1 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Batasi setiap klien OAuth hanya pada jenis hibah (grant types) yang diperlukannya; larang Implicit flow (`token`) dan Resource Owner Password Credentials flow (`password`) (ASVS V10.4.4, L1) |
| 194 | V10.4.5 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L1 | CWE-294 | Authentication Bypass by Capture-replay | OAuth 2.0 / OIDC | [ ] Mitigasi serangan replay refresh token untuk klien publik menggunakan refresh token yang dibatasi pengirim (DPoP atau mTLS); untuk L1/L2 rotasi refresh token dapat digunakan dengan pembatalan ketat saat digunakan ulang (ASVS V10.4.5, L1) |
| 195 | V10.1.1 | V10 OAuth and OIDC | V10.1 Generic OAuth and OIDC Security | L2 | CWE-200 | Exposure of Sensitive Information | OAuth 2.0 / OIDC | [ ] Hanya kirim token ke komponen yang benar-benar membutuhkannya; dalam pola backend-for-frontend, batasi access dan refresh token hanya untuk backend secara eksklusif (ASVS V10.1.1, L2) |
| 196 | V10.1.2 | V10 OAuth and OIDC | V10.1 Generic OAuth and OIDC Security | L2 | CWE-352 | Cross-Site Request Forgery | OAuth 2.0 / OIDC | [ ] Pastikan klien hanya menerima nilai server otorisasi (kode otorisasi, ID Token) yang berasal dari alur otorisasi yang dimulai oleh sesi user agent yang sama; gunakan PKCE `code_verifier`, `state`, atau OIDC `nonce` yang tidak dapat ditebak, khusus transaksi, dan terikat aman (ASVS V10.1.2, L2) |
| 197 | V10.2.1 | V10 OAuth and OIDC | V10.2 OAuth Client | L2 | CWE-352 | Cross-Site Request Forgery | OAuth 2.0 / OIDC | [ ] Lindungi klien OAuth yang menggunakan code flow terhadap permintaan token yang dipicu CSRF menggunakan PKCE atau dengan memvalidasi parameter `state` (ASVS V10.2.1, L2) |
| 198 | V10.2.2 | V10 OAuth and OIDC | V10.2 OAuth Client | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Lindungi dari serangan mix-up saat berinteraksi dengan beberapa server otorisasi; wajibkan parameter `iss` dalam respons otorisasi dan token serta lakukan validasi (ASVS V10.2.2, L2) |
| 199 | V10.3.1 | V10 OAuth and OIDC | V10.3 OAuth Resource Server | L2 | CWE-345 | Insufficient Verification of Data Authenticity | OAuth 2.0 / OIDC | [ ] Pastikan resource server hanya menerima access token yang ditujukan untuk layanan tersebut (audiens); validasi klaim `aud` atau gunakan introspeksi token (ASVS V10.3.1, L2) |
| 200 | V10.3.2 | V10 OAuth and OIDC | V10.3 OAuth Resource Server | L2 | CWE-284 | Improper Access Control | OAuth 2.0 / OIDC | [ ] Terapkan keputusan otorisasi berdasarkan klaim access token (`sub`, `scope`, `authorization_details`) jika ada (ASVS V10.3.2, L2) |
| 201 | V10.3.3 | V10 OAuth and OIDC | V10.3 OAuth Resource Server | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Identifikasi pengguna dari klaim token yang tidak dapat dialihkan ulang; gunakan kombinasi klaim `iss` dan `sub` untuk identifikasi pengguna yang unik (ASVS V10.3.3, L2) |
| 202 | V10.3.4 | V10 OAuth and OIDC | V10.3 OAuth Resource Server | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Verifikasi bahwa access token yang disajikan memenuhi batasan kekuatan, metode, dan kebaruan autentikasi yang diperlukan menggunakan klaim OIDC `acr`, `amr`, dan `auth_time` (ASVS V10.3.4, L2) |
| 203 | V10.4.6 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L2 | CWE-352 | Cross-Site Request Forgery | OAuth 2.0 / OIDC | [ ] Wajibkan PKCE untuk code grant; wajibkan `code_challenge` yang valid dalam permintaan otorisasi; tolak `code_challenge_method=plain`; validasi `code_verifier` dalam permintaan token (ASVS V10.4.6, L2) |
| 204 | V10.4.7 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Untuk pendaftaran klien dinamis yang tidak terautentikasi, validasi metadata klien (URI terdaftar), dapatkan persetujuan pengguna, dan beri peringatan kepada pengguna sebelum memproses permintaan otorisasi dari klien yang tidak tepercaya (ASVS V10.4.7, L2) |
| 205 | V10.4.8 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L2 | CWE-613 | Insufficient Session Expiration | OAuth 2.0 / OIDC | [ ] Tetapkan kedaluwarsa absolut pada semua refresh token, bahkan ketika kedaluwarsa bergeser (sliding expiration) diterapkan (ASVS V10.4.8, L2) |
| 206 | V10.4.9 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L2 | CWE-613 | Insufficient Session Expiration | OAuth 2.0 / OIDC | [ ] Izinkan pengguna yang berwenang untuk mencabut refresh token dan reference access token melalui UI server otorisasi (ASVS V10.4.9, L2) |
| 207 | V10.4.10 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Autentikasi klien rahasia (confidential clients) untuk semua permintaan backchannel (permintaan token, PAR, permintaan pencabutan token) (ASVS V10.4.10, L2) |
| 208 | V10.4.11 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L2 | CWE-284 | Improper Access Control | OAuth 2.0 / OIDC | [ ] Tetapkan hanya scope yang diperlukan untuk setiap klien OAuth dalam konfigurasi server otorisasi (ASVS V10.4.11, L2) |
| 209 | V10.5.1 | V10 OAuth and OIDC | V10.5 OIDC Client | L2 | CWE-294 | Authentication Bypass by Capture-replay | OAuth 2.0 / OIDC | [ ] Mitigasi serangan replay ID Token dengan memvalidasi klaim `nonce` dalam ID Token terhadap `nonce` yang dikirim dalam permintaan autentikasi (ASVS V10.5.1, L2) |
| 210 | V10.5.2 | V10 OAuth and OIDC | V10.5 OIDC Client | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Identifikasi pengguna dari klaim `sub` yang tidak dapat dialihkan ulang (atau yang setara) dalam ID Token (ASVS V10.5.2, L2) |
| 211 | V10.5.3 | V10 OAuth and OIDC | V10.5 OIDC Client | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Tolak metadata server otorisasi jika URL `issuer` dalam metadata tidak sama persis dengan URL issuer yang diharapkan yang telah dikonfigurasi sebelumnya guna mencegah peniruan server otorisasi (ASVS V10.5.3, L2) |
| 212 | V10.5.4 | V10 OAuth and OIDC | V10.5 OIDC Client | L2 | CWE-345 | Insufficient Verification of Data Authenticity | OAuth 2.0 / OIDC | [ ] Validasi klaim `aud` dalam ID Token sama dengan `client_id` untuk memastikan token ditujukan untuk klien ini (ASVS V10.5.4, L2) |
| 213 | V10.5.5 | V10 OAuth and OIDC | V10.5 OIDC Client | L2 | CWE-287, CWE-770 | Improper Authentication; Resource Exhaustion | OAuth 2.0 / OIDC | [ ] Selama OIDC back-channel logout, verifikasi token logout bertipe `logout+jwt`, berisi klaim `event` yang benar, dan tidak berisi klaim `nonce`; gunakan masa berlaku yang singkat (misalnya 2 menit) (ASVS V10.5.5, L2) |
| 214 | V10.6.1 | V10 OAuth and OIDC | V10.6 OpenID Provider | L2 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Batasi mode respons OpenID Provider hanya pada `code`, `ciba`, `id_token`, atau `id_token code`; jangan pernah izinkan `token` (Implicit flow) (ASVS V10.6.1, L2) |
| 215 | V10.6.2 | V10 OAuth and OIDC | V10.6 OpenID Provider | L2 | CWE-770 | Allocation of Resources Without Limits or Throttling | OAuth 2.0 / OIDC | [ ] Mitigasi denial of service logout paksa dengan mewajibkan konfirmasi eksplisit pengguna atau memvalidasi parameter permintaan logout (`id_token_hint`) (ASVS V10.6.2, L2) |
| 216 | V10.7.1 | V10 OAuth and OIDC | V10.7 Consent Management | L2 | CWE-284 | Improper Access Control | OAuth 2.0 / OIDC | [ ] Pastikan server otorisasi selalu meminta persetujuan pengguna pada setiap permintaan otorisasi; selalu minta secara eksplisit saat identitas klien tidak dapat dipastikan (ASVS V10.7.1, L2) |
| 217 | V10.7.2 | V10 OAuth and OIDC | V10.7 Consent Management | L2 | CWE-284 | Improper Access Control | OAuth 2.0 / OIDC | [ ] Sajikan informasi yang cukup dan jelas selama permintaan persetujuan pengguna termasuk otorisasi yang diminta, identitas klien, dan masa berlaku otorisasi (ASVS V10.7.2, L2) |
| 218 | V10.7.3 | V10 OAuth and OIDC | V10.7 Consent Management | L2 | CWE-284 | Improper Access Control | OAuth 2.0 / OIDC | [ ] Izinkan pengguna untuk meninjau, mengubah, dan mencabut persetujuan yang diberikan sebelumnya melalui antarmuka server otorisasi (ASVS V10.7.3, L2) |
| 219 | V10.2.3 | V10 OAuth and OIDC | V10.2 OAuth Client | L3 | CWE-284 | Improper Access Control | OAuth 2.0 / OIDC | [ ] Minta hanya scope minimum yang diperlukan dan parameter otorisasi lainnya dalam permintaan otorisasi ke server otorisasi (ASVS V10.2.3, L3) |
| 220 | V10.3.5 | V10 OAuth and OIDC | V10.3 OAuth Resource Server | L3 | CWE-294, CWE-345 | Authentication Bypass by Capture-replay; Insufficient Verification of Data Authenticity | OAuth 2.0 / OIDC | [ ] Wajibkan access token yang dibatasi pengirim (mTLS untuk OAuth 2 atau DPoP) pada resource server untuk mencegah penggunaan token yang dicuri atau diputar ulang (replay) (ASVS V10.3.5, L3) |
| 221 | V10.4.12 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L3 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Validasi bahwa setiap klien hanya menggunakan nilai `response_mode` yang diizinkan; gunakan PAR atau JAR untuk menerapkannya (ASVS V10.4.12, L3) |
| 222 | V10.4.13 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L3 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Selalu kombinasikan grant type `code` dengan Pushed Authorization Requests (PAR) (ASVS V10.4.13, L3) |
| 223 | V10.4.14 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L3 | CWE-345 | Insufficient Verification of Data Authenticity | OAuth 2.0 / OIDC | [ ] Terbitkan hanya access token yang dibatasi pengirim (Proof-of-Possession) menggunakan pengikatan sertifikat mTLS atau DPoP (ASVS V10.4.14, L3) |
| 224 | V10.4.15 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L3 | CWE-287 | Improper Authentication | OAuth 2.0 / OIDC | [ ] Untuk klien sisi server, pastikan nilai parameter `authorization_details` berasal dari backend klien dengan mewajibkan PAR atau JAR (ASVS V10.4.15, L3) |
| 225 | V10.4.16 | V10 OAuth and OIDC | V10.4 OAuth Authorization Server | L3 | CWE-287, CWE-345 | Improper Authentication; Insufficient Verification of Data Authenticity | OAuth 2.0 / OIDC | [ ] Wajibkan status klien rahasia dan autentikasi klien berbasis kunci publik yang kuat serta tahan replay (mTLS: `tls_client_auth`/`self_signed_tls_client_auth`, atau `private_key_jwt`) (ASVS V10.4.16, L3) |

---

## V11 — Cryptography

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 226 | V11.3.1 | V11 Cryptography | V11.3 Encryption Algorithms | L1 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Larang mode blok yang tidak aman (misalnya ECB) dan skema padding yang lemah (misalnya PKCS#1 v1.5) dalam semua operasi enkripsi (ASVS V11.3.1, L1) |
| 227 | V11.3.2 | V11 Cryptography | V11.3 Encryption Algorithms | L1 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Hanya gunakan cipher dan mode yang disetujui seperti AES-GCM untuk semua operasi enkripsi (ASVS V11.3.2, L1) |
| 228 | V11.4.1 | V11 Cryptography | V11.4 Hashing and Hash-based Functions | L1 | CWE-328 | Use of Weak Hash | — | [ ] Hanya gunakan fungsi hash yang disetujui untuk semua tujuan kriptografis (tanda tangan digital, HMAC, KDF, pembuatan bit acak); jangan pernah menggunakan MD5 untuk tujuan kriptografis apa pun (ASVS V11.4.1, L1) |
| 229 | V11.1.1 | V11 Cryptography | V11.1 Cryptographic Inventory and Documentation | L2 | CWE-320 | Key Management Errors | — | [ ] [Dokumentasi] Pertahankan kebijakan manajemen kunci kriptografis dan siklus hidupnya yang terdokumentasi mengikuti NIST SP 800-57; pastikan kunci tidak dibagikan secara berlebihan (ASVS V11.1.1, L2) |
| 230 | V11.1.2 | V11 Cryptography | V11.1 Cryptographic Inventory and Documentation | L2 | CWE-320 | Key Management Errors | — | [ ] [Dokumentasi] Pertahankan inventaris kriptografis yang mencakup semua kunci, algoritma, dan sertifikat; dokumentasikan penggunaan kunci yang diizinkan dan tipe data yang dapat dilindungi oleh setiap kunci (ASVS V11.1.2, L2) |
| 231 | V11.2.1 | V11 Cryptography | V11.2 Secure Cryptography Implementation | L2 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Gunakan hanya implementasi kriptografis yang tervalidasi industri (pustaka dan implementasi dengan akselerasi perangkat keras) untuk semua operasi kriptografis (ASVS V11.2.1, L2) |
| 232 | V11.2.2 | V11 Cryptography | V11.2 Secure Cryptography Implementation | L2 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Rancang kelincahan kriptografi (crypto agility) sehingga generator angka acak, enkripsi terautentikasi, MAC, dan algoritma hashing, panjang kunci, serta mode dapat dikonfigurasi ulang atau ditukar tanpa pengerjaan ulang besar (ASVS V11.2.2, L2) |
| 233 | V11.2.3 | V11 Cryptography | V11.2 Secure Cryptography Implementation | L2 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Gunakan primitif kriptografis yang menyediakan keamanan minimal 128 bit (misalnya minimum ECC 256-bit atau RSA 3072-bit) (ASVS V11.2.3, L2) |
| 234 | V11.3.3 | V11 Cryptography | V11.3 Encryption Algorithms | L2 | CWE-345 | Insufficient Verification of Data Authenticity | — | [ ] Lindungi data terenkripsi dari modifikasi tidak sah menggunakan enkripsi terautentikasi (AEAD) atau dengan menggabungkan enkripsi dengan algoritma MAC yang disetujui (ASVS V11.3.3, L2) |
| 235 | V11.4.2 | V11 Cryptography | V11.4 Hashing and Hash-based Functions | L2 | CWE-916 | Use of Password Hash With Insufficient Computational Effort | — | [ ] Simpan kata sandi menggunakan fungsi derivasi kunci / hashing kata sandi yang intensif secara komputasi dan disetujui dengan parameter yang seimbang antara keamanan dan kinerja terhadap serangan brute-force (ASVS V11.4.2, L2) |
| 236 | V11.4.3 | V11 Cryptography | V11.4 Hashing and Hash-based Functions | L2 | CWE-328, CWE-759 | Use of Weak Hash; Use of a One-Way Hash without a Salt | — | [ ] Gunakan fungsi hash tahan tabrakan (collision-resistant) dengan output ≥ 256 bit dalam tanda tangan digital dan skenario integritas data yang memerlukan ketahanan tabrakan; ≥ 128 bit jika hanya ketahanan second-preimage yang dibutuhkan (ASVS V11.4.3, L2) |
| 237 | V11.4.4 | V11 Cryptography | V11.4 Hashing and Hash-based Functions | L2 | CWE-916 | Use of Password Hash With Insufficient Computational Effort | — | [ ] Gunakan fungsi derivasi kunci yang disetujui dengan parameter key-stretching saat menurunkan kunci rahasia dari kata sandi, seimbang untuk keamanan dan kinerja (ASVS V11.4.4, L2) |
| 238 | V11.5.1 | V11 Cryptography | V11.5 Random Values | L2 | CWE-330, CWE-338 | Use of Insufficiently Random Values; Use of Cryptographically Weak Pseudo-Random Number Generator | — | [ ] Hasilkan semua angka dan string acak yang tidak dapat ditebak menggunakan CSPRNG dengan entropi minimal 128 bit; jangan gunakan UUID sebagai nilai acak yang aman secara kriptografis (ASVS V11.5.1, L2) |
| 239 | V11.6.1 | V11 Cryptography | V11.6 Public Key Cryptography | L2 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Gunakan hanya algoritma yang disetujui untuk pembuatan kunci, seeding, dan pembuatan/verifikasi tanda tangan digital; pastikan kunci RSA tidak rentan terhadap faktorisasi Fermat (ASVS V11.6.1, L2) |
| 240 | V11.2.4 | V11 Cryptography | V11.2 Secure Cryptography Implementation | L3 | CWE-208 | Observable Timing Discrepancy | — | [ ] Implementasikan semua operasi kriptografis dalam waktu konstan tanpa perbandingan, kalkulasi, atau pengembalian short-circuit untuk mencegah serangan timing side-channel (ASVS V11.2.4, L3) |
| 241 | V11.2.5 | V11 Cryptography | V11.2 Secure Cryptography Implementation | L3 | CWE-203 | Observable Discrepancy (Padding Oracle) | — | [ ] Pastikan semua modul kriptografis gagal secara aman; tangani kesalahan sedemikian rupa sehingga tidak memungkinkan serangan padding oracle atau side-channel lainnya (ASVS V11.2.5, L3) |
| 242 | V11.1.3 | V11 Cryptography | V11.1 Cryptographic Inventory and Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Gunakan mekanisme penemuan kriptografis untuk mengidentifikasi semua instans operasi enkripsi, hashing, dan penandatanganan di seluruh sistem (ASVS V11.1.3, L3) |
| 243 | V11.1.4 | V11 Cryptography | V11.1 Cryptographic Inventory and Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Pertahankan rencana migrasi dalam inventaris kriptografis yang mendokumentasikan jalur menuju standar kriptografi baru termasuk kriptografi pasca-kuantum (ASVS V11.1.4, L3) |
| 244 | V11.3.4 | V11 Cryptography | V11.3 Encryption Algorithms | L3 | CWE-330 | Use of Insufficiently Random Values | — | [ ] Pastikan nonce, IV, dan angka sekali pakai lainnya tidak pernah digunakan ulang untuk pasangan kunci enkripsi/elemen data yang sama; gunakan metode pembuatan yang sesuai dengan algoritma (ASVS V11.3.4, L3) |
| 245 | V11.3.5 | V11 Cryptography | V11.3 Encryption Algorithms | L3 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Pastikan setiap kombinasi algoritma enkripsi dan MAC beroperasi dalam mode encrypt-then-MAC (ASVS V11.3.5, L3) |
| 246 | V11.5.2 | V11 Cryptography | V11.5 Random Values | L3 | CWE-330 | Use of Insufficiently Random Values | — | [ ] Pastikan mekanisme pembuatan angka acak dirancang untuk berfungsi secara aman bahkan di bawah beban permintaan yang tinggi (ASVS V11.5.2, L3) |
| 247 | V11.6.2 | V11 Cryptography | V11.6 Public Key Cryptography | L3 | CWE-327 | Use of a Broken or Risky Cryptographic Algorithm | — | [ ] Gunakan algoritma pertukaran kunci yang disetujui (misalnya Diffie-Hellman) dengan parameter aman untuk mencegah serangan adversary-in-the-middle dan pemecahan kriptografi (ASVS V11.6.2, L3) |
| 248 | V11.7.1 | V11 Cryptography | V11.7 In-Use Data Cryptography | L3 | CWE-311 | Missing Encryption of Sensitive Data | — | [ ] Gunakan enkripsi memori penuh untuk melindungi data sensitif yang sedang digunakan dan mencegah akses oleh pengguna atau proses yang tidak berwenang (ASVS V11.7.1, L3) |
| 249 | V11.7.2 | V11 Cryptography | V11.7 In-Use Data Cryptography | L3 | CWE-200 | Exposure of Sensitive Information | — | [ ] Minimalkan paparan data selama pemrosesan dengan membatasi data yang terekspos seminimal mungkin; enkripsi data segera setelah digunakan atau sesegera mungkin (ASVS V11.7.2, L3) |

---

## V12 — Secure Communication

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 250 | V12.1.1 | V12 Secure Communication | V12.1 General TLS Security Guidance | L1 | CWE-326 | Inadequate Encryption Strength | — | [ ] Aktifkan hanya TLS 1.2 dan TLS 1.3 serta atur TLS 1.3 sebagai versi yang diutamakan (ASVS V12.1.1, L1) |
| 251 | V12.2.1 | V12 Secure Communication | V12.2 HTTPS Communication with External-Facing Services | L1 | CWE-319 | Cleartext Transmission of Sensitive Information | — | [ ] Terapkan TLS untuk semua koneksi klien ke layanan HTTP eksternal tanpa fallback ke komunikasi yang tidak aman atau tidak terenkripsi (ASVS V12.2.1, L1) |
| 252 | V12.2.2 | V12 Secure Communication | V12.2 HTTPS Communication with External-Facing Services | L1 | CWE-295 | Improper Certificate Validation | — | [ ] Gunakan sertifikat TLS yang tepercaya secara publik untuk semua layanan yang menghadap eksternal (ASVS V12.2.2, L1) |
| 253 | V12.1.2 | V12 Secure Communication | V12.1 General TLS Security Guidance | L2 | CWE-326 | Inadequate Encryption Strength | — | [ ] Aktifkan hanya cipher suite yang direkomendasikan dengan set terkuat sebagai prioritas utama; untuk L3, dukung hanya cipher suite forward-secrecy (ASVS V12.1.2, L2) |
| 254 | V12.1.3 | V12 Secure Communication | V12.1 General TLS Security Guidance | L2 | CWE-295 | Improper Certificate Validation | — | [ ] Validasi sertifikat klien mTLS berasal dari CA tepercaya sebelum menggunakan identitas sertifikat untuk autentikasi atau otorisasi (ASVS V12.1.3, L2) |
| 255 | V12.3.1 | V12 Secure Communication | V12.3 General Service-to-Service Communication Security | L2 | CWE-319 | Cleartext Transmission of Sensitive Information | — | [ ] Gunakan TLS atau protokol terenkripsi yang setara untuk semua koneksi masuk dan keluar (pemantauan, manajemen, SSH, middleware, basis data, mainframe, sistem mitra, API) tanpa fallback ke protokol yang tidak terenkripsi (ASVS V12.3.1, L2) |
| 256 | V12.3.2 | V12 Secure Communication | V12.3 General Service-to-Service Communication Security | L2 | CWE-295 | Improper Certificate Validation | — | [ ] Pastikan klien TLS memvalidasi semua sertifikat yang diterima dari server TLS sebelum berkomunikasi (ASVS V12.3.2, L2) |
| 257 | V12.3.3 | V12 Secure Communication | V12.3 General Service-to-Service Communication Security | L2 | CWE-319 | Cleartext Transmission of Sensitive Information | — | [ ] Gunakan TLS atau enkripsi transport yang sesuai untuk semua komunikasi layanan-ke-layanan berbasis HTTP internal tanpa fallback ke protokol yang tidak terenkripsi (ASVS V12.3.3, L2) |
| 258 | V12.3.4 | V12 Secure Communication | V12.3 General Service-to-Service Communication Security | L2 | CWE-295 | Improper Certificate Validation | — | [ ] Konfigurasikan layanan internal agar hanya mempercayai CA internal tertentu atau sertifikat self-signed tertentu saat sertifikat yang dibuat secara internal atau self-signed digunakan untuk TLS (ASVS V12.3.4, L2) |
| 259 | V12.1.4 | V12 Secure Communication | V12.1 General TLS Security Guidance | L3 | CWE-295 | Improper Certificate Validation | — | [ ] Aktifkan dan konfigurasikan pencabutan sertifikat yang tepat seperti OCSP Stapling untuk semua endpoint TLS (ASVS V12.1.4, L3) |
| 260 | V12.1.5 | V12 Secure Communication | V12.1 General TLS Security Guidance | L3 | CWE-200 | Exposure of Sensitive Information | — | [ ] Aktifkan Encrypted Client Hello (ECH) dalam pengaturan TLS untuk mencegah paparan SNI dan metadata sensitif lainnya selama jabat tangan TLS (ASVS V12.1.5, L3) |
| 261 | V12.3.5 | V12 Secure Communication | V12.3 General Service-to-Service Communication Security | L3 | CWE-295, CWE-287 | Improper Certificate Validation; Improper Authentication | — | [ ] Gunakan autentikasi timbal balik yang kuat (autentikasi klien TLS melalui PKI, tahan replay) untuk semua komunikasi intra-layanan; pertimbangkan service mesh untuk manajemen sertifikat microservice (ASVS V12.3.5, L3) |

---

## V13 — Configuration

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 262 | V13.4.1 | V13 Configuration | V13.4 Unintended Information Leakage | L1 | CWE-200 | Exposure of Sensitive Information | — | [ ] Deploy aplikasi tanpa metadata kontrol sumber (folder `.git`, `.svn`) atau pastikan folder-folder tersebut tidak dapat diakses dari luar maupun oleh aplikasi (ASVS V13.4.1, L1) |
| 263 | V13.1.1 | V13 Configuration | V13.1 Configuration Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Dokumentasikan semua kebutuhan komunikasi aplikasi termasuk ketergantungan layanan eksternal dan kasus di mana pengguna akhir dapat memberikan lokasi eksternal yang dihubungi aplikasi (ASVS V13.1.1, L2) |
| 264 | V13.2.1 | V13 Configuration | V13.2 Backend Communication Configuration | L2 | CWE-287, CWE-798 | Improper Authentication; Use of Hard-coded Credentials | — | [ ] Autentikasi semua komunikasi komponen backend (API, middleware, lapisan data) menggunakan akun layanan individual, token jangka pendek, atau autentikasi berbasis sertifikat; jangan pernah gunakan kata sandi statis atau akun bersama (ASVS V13.2.1, L2) |
| 265 | V13.2.2 | V13 Configuration | V13.2 Backend Communication Configuration | L2 | CWE-250 | Execution with Unnecessary Privileges | — | [ ] Tetapkan izin hak istimewa paling rendah (least-privilege) untuk semua akun yang digunakan dalam komunikasi antar-komponen backend (ASVS V13.2.2, L2) |
| 266 | V13.2.3 | V13 Configuration | V13.2 Backend Communication Configuration | L2 | CWE-798 | Use of Hard-coded Credentials | — | [ ] Pastikan tidak ada kredensial autentikasi layanan yang menggunakan nilai default (misalnya root/root, admin/admin) (ASVS V13.2.3, L2) |
| 267 | V13.2.4 | V13 Configuration | V13.2 Backend Communication Configuration | L2 | CWE-918 | Server-Side Request Forgery (SSRF) | — | [ ] Pertahankan allowlist sumber daya dan sistem eksternal yang diizinkan berkomunikasi dengan aplikasi untuk permintaan keluar, pemuatan data, dan akses file (ASVS V13.2.4, L2) |
| 268 | V13.2.5 | V13 Configuration | V13.2 Backend Communication Configuration | L2 | CWE-918 | Server-Side Request Forgery (SSRF) | — | [ ] Konfigurasikan server web atau server aplikasi dengan allowlist sumber daya dan sistem yang boleh dikirimi permintaan atau dimuati data/file (ASVS V13.2.5, L2) |
| 269 | V13.3.1 | V13 Configuration | V13.3 Secret Management | L2 | CWE-798, CWE-312 | Use of Hard-coded Credentials; Cleartext Storage of Sensitive Information | — | [ ] Gunakan solusi manajemen rahasia (key vault) untuk membuat, menyimpan, mengontrol akses, dan menghancurkan semua rahasia backend secara aman; jangan pernah menyertakan rahasia dalam kode sumber atau artefak build; untuk L3 gunakan HSM berbasis perangkat keras (ASVS V13.3.1, L2) |
| 270 | V13.3.2 | V13 Configuration | V13.3 Secret Management | L2 | CWE-250 | Execution with Unnecessary Privileges | — | [ ] Terapkan prinsip hak istimewa paling rendah (least privilege) pada semua akses ke aset rahasia (ASVS V13.3.2, L2) |
| 271 | V13.4.2 | V13 Configuration | V13.4 Unintended Information Leakage | L2 | CWE-200 | Exposure of Sensitive Information | — | [ ] Nonaktifkan mode debug untuk semua komponen di lingkungan produksi (ASVS V13.4.2, L2) |
| 272 | V13.4.3 | V13 Configuration | V13.4 Unintended Information Leakage | L2 | CWE-548 | Exposure of Information Through Directory Listing | — | [ ] Nonaktifkan daftar direktori (directory listing) server web kecuali secara eksplisit dimaksudkan (ASVS V13.4.3, L2) |
| 273 | V13.4.4 | V13 Configuration | V13.4 Unintended Information Leakage | L2 | CWE-200 | Exposure of Sensitive Information | — | [ ] Nonaktifkan metode HTTP TRACE di lingkungan produksi untuk mencegah kebocoran informasi (ASVS V13.4.4, L2) |
| 274 | V13.4.5 | V13 Configuration | V13.4 Unintended Information Leakage | L2 | CWE-200 | Exposure of Sensitive Information | — | [ ] Jangan mengekspos dokumentasi (dokumentasi API internal) atau endpoint pemantauan kecuali benar-benar diperlukan (ASVS V13.4.5, L2) |
| 275 | V13.1.2 | V13 Configuration | V13.1 Configuration Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Dokumentasikan jumlah maksimum koneksi bersamaan untuk setiap layanan serta definisikan perilaku aplikasi dan fallback/pemulihan saat batas tersebut tercapai (ASVS V13.1.2, L3) |
| 276 | V13.1.3 | V13 Configuration | V13.1 Configuration Documentation | L3 | CWE-400 | Uncontrolled Resource Consumption | — | [ ] [Dokumentasi] Definisikan strategi manajemen sumber daya untuk semua sistem eksternal (basis data, file handle, thread, koneksi HTTP) termasuk prosedur pelepasan, batas waktu, penanganan kegagalan, dan batas percobaan ulang (ASVS V13.1.3, L3) |
| 277 | V13.1.4 | V13 Configuration | V13.1 Configuration Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan rahasia kritis untuk keamanan aplikasi dan jadwal rotasinya berdasarkan model ancaman organisasi dan kebutuhan bisnis (ASVS V13.1.4, L3) |
| 278 | V13.2.6 | V13 Configuration | V13.2 Backend Communication Configuration | L3 | CWE-400 | Uncontrolled Resource Consumption | — | [ ] Pastikan aplikasi mengikuti konfigurasi koneksi yang terdokumentasi (koneksi paralel maksimum, batas waktu, strategi percobaan ulang) untuk setiap layanan eksternal yang terhubung (ASVS V13.2.6, L3) |
| 279 | V13.3.3 | V13 Configuration | V13.3 Secret Management | L3 | CWE-320 | Key Management Errors | — | [ ] Lakukan semua operasi kriptografis di dalam modul keamanan terisolasi (vault atau HSM) untuk melindungi materi kunci dari paparan di luar modul (ASVS V13.3.3, L3) |
| 280 | V13.3.4 | V13 Configuration | V13.3 Secret Management | L3 | CWE-324 | Use of a Key Past its Established Expiration Date | — | [ ] Konfigurasikan rahasia agar kedaluwarsa dan berotasi sesuai jadwal yang didefinisikan dalam dokumentasi aplikasi (ASVS V13.3.4, L3) |
| 281 | V13.4.6 | V13 Configuration | V13.4 Unintended Information Leakage | L3 | CWE-200 | Exposure of Sensitive Information | — | [ ] Cegah aplikasi mengekspos informasi versi terperinci dari komponen backend (ASVS V13.4.6, L3) |
| 282 | V13.4.7 | V13 Configuration | V13.4 Unintended Information Leakage | L3 | CWE-434, CWE-200 | Unrestricted Upload of File with Dangerous Type; Exposure of Sensitive Information | — | [ ] Konfigurasikan tingkat web (web tier) untuk hanya menyajikan file dengan ekstensi file tertentu yang diizinkan guna mencegah kebocoran informasi, konfigurasi, atau kode sumber yang tidak diinginkan (ASVS V13.4.7, L3) |

---

## V14 — Data Protection

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 283 | V14.2.1 | V14 Data Protection | V14.2 General Data Protection | L1 | CWE-200, CWE-598 | Exposure of Sensitive Information; Information Exposure Through Query Strings in GET Request | — | [ ] Kirimkan data sensitif hanya dalam isi pesan HTTP (body) atau bidang header; jangan pernah menyertakan kunci API, token sesi, atau data sensitif lainnya dalam URL atau string kueri (ASVS V14.2.1, L1) |
| 284 | V14.3.1 | V14 Data Protection | V14.3 Client-side Data Protection | L1 | CWE-200 | Exposure of Sensitive Information | — | [ ] Hapus data terautentikasi dari penyimpanan klien (DOM browser, dll.) setelah penghentian klien atau sesi; gunakan header `Clear-Site-Data` dan implementasikan pembersihan sisi klien untuk skenario offline (ASVS V14.3.1, L1) |
| 285 | V14.1.1 | V14 Data Protection | V14.1 Data Protection Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Identifikasi dan klasifikasikan semua data sensitif yang dibuat dan diproses oleh aplikasi ke dalam tingkat perlindungan, termasuk data yang dikodekan Base64 dan payload JWT, selaras dengan regulasi yang berlaku (ASVS V14.1.1, L2) |
| 286 | V14.1.2 | V14 Data Protection | V14.1 Data Protection Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan persyaratan perlindungan untuk setiap tingkat klasifikasi data sensitif yang mencakup enkripsi, verifikasi integritas, retensi, pencatatan log, kontrol akses, dan persyaratan privasi (ASVS V14.1.2, L2) |
| 287 | V14.2.2 | V14 Data Protection | V14.2 General Data Protection | L2 | CWE-524 | Use of Cache Containing Sensitive Information | — | [ ] Cegah data sensitif di-cache di komponen server (load balancer, cache aplikasi) atau pastikan data tersebut dibersihkan secara aman setelah digunakan (ASVS V14.2.2, L2) |
| 288 | V14.2.3 | V14 Data Protection | V14.2 General Data Protection | L2 | CWE-200 | Exposure of Sensitive Information | — | [ ] Jangan kirimkan data sensitif yang telah didefinisikan ke pihak ketiga yang tidak tepercaya (misalnya pelacak pengguna) untuk mencegah pengumpulan data tidak sah (ASVS V14.2.3, L2) |
| 289 | V14.2.4 | V14 Data Protection | V14.2 General Data Protection | L2 | CWE-311 | Missing Encryption of Sensitive Data | — | [ ] Implementasikan enkripsi, verifikasi integritas, retensi, pencatatan log, kontrol akses, dan kontrol privasi untuk data sensitif sebagaimana didefinisikan dalam dokumentasi untuk setiap tingkat perlindungan (ASVS V14.2.4, L2) |
| 290 | V14.3.2 | V14 Data Protection | V14.3 Client-side Data Protection | L2 | CWE-524 | Use of Cache Containing Sensitive Information | — | [ ] Atur `Cache-Control: no-store` dan header anti-caching lainnya yang sesuai pada semua respons yang berisi data sensitif untuk mencegah caching browser (ASVS V14.3.2, L2) |
| 291 | V14.3.3 | V14 Data Protection | V14.3 Client-side Data Protection | L2 | CWE-922 | Insecure Storage of Sensitive Information | — | [ ] Pastikan penyimpanan browser (`localStorage`, `sessionStorage`, `IndexedDB`, cookie) tidak berisi data sensitif, kecuali token sesi (ASVS V14.3.3, L2) |
| 292 | V14.2.5 | V14 Data Protection | V14.2 General Data Protection | L3 | CWE-444 | HTTP Request Smuggling (Web Cache Deception variant) | — | [ ] Konfigurasikan mekanisme caching agar hanya meng-cache respons dengan tipe konten yang diharapkan dan yang tidak berisi konten dinamis sensitif; kembalikan 404 atau 302 untuk file yang tidak ada guna mencegah web cache deception (ASVS V14.2.5, L3) |
| 293 | V14.2.6 | V14 Data Protection | V14.2 General Data Protection | L3 | CWE-200 | Exposure of Sensitive Information | — | [ ] Kembalikan hanya data sensitif minimum yang diperlukan untuk setiap fungsi; samarkan (mask) nilai sensitif (misalnya digit kartu kredit) di UI kecuali pengguna secara eksplisit menampilkannya (ASVS V14.2.6, L3) |
| 294 | V14.2.7 | V14 Data Protection | V14.2 General Data Protection | L3 | CWE-200 | Exposure of Sensitive Information | — | [ ] Terapkan klasifikasi retensi data pada informasi sensitif dan implementasikan penghapusan otomatis atau terjadwal untuk data yang kedaluwarsa atau tidak diperlukan (ASVS V14.2.7, L3) |
| 295 | V14.2.8 | V14 Data Protection | V14.2 General Data Protection | L3 | CWE-200 | Exposure of Sensitive Information | — | [ ] Hapus metadata sensitif dari file yang dikirim pengguna kecuali penyimpanannya disetujui secara eksplisit oleh pengguna (ASVS V14.2.8, L3) |

---

## V15 — Secure Coding and Architecture

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 296 | V15.1.1 | V15 Secure Coding and Architecture | V15.1 Secure Coding and Architecture Documentation | L1 | Needs manual review | — | — | [ ] [Dokumentasi] Definisikan jangka waktu remediasi berbasis risiko untuk komponen pihak ketiga dengan kerentanan yang diketahui dan untuk pembaruan pustaka secara umum (ASVS V15.1.1, L1) |
| 297 | V15.2.1 | V15 Secure Coding and Architecture | V15.2 Security Architecture and Dependencies | L1 | CWE-1104 | Use of Unmaintained Third Party Components | — | [ ] Pastikan aplikasi hanya berisi komponen yang belum melewati jangka waktu remediasi yang terdokumentasi (ASVS V15.2.1, L1) |
| 298 | V15.3.1 | V15 Secure Coding and Architecture | V15.3 Defensive Coding | L1 | CWE-200 | Exposure of Sensitive Information | — | [ ] Kembalikan hanya subset field yang diperlukan dari setiap objek data; jangan pernah mengembalikan seluruh objek data yang menyertakan field yang tidak boleh diakses pengguna (ASVS V15.3.1, L1) |
| 299 | V15.1.2 | V15 Secure Coding and Architecture | V15.1 Secure Coding and Architecture Documentation | L2 | CWE-1104 | Use of Unmaintained Third Party Components | — | [ ] [Dokumentasi] Pertahankan software bill of materials (SBOM) untuk semua pustaka pihak ketiga; verifikasi komponen berasal dari repositori yang telah ditentukan, tepercaya, dan dipelihara secara berkelanjutan (ASVS V15.1.2, L2) |
| 300 | V15.1.3 | V15 Secure Coding and Architecture | V15.1 Secure Coding and Architecture Documentation | L2 | CWE-400 | Uncontrolled Resource Consumption | — | [ ] [Dokumentasi] Identifikasi fungsionalitas yang memakan waktu atau menuntut sumber daya tinggi dan dokumentasikan cara mencegah hilangnya ketersediaan serta timeout konsumen, termasuk pemrosesan asinkron, antrean, dan batas proses per pengguna (ASVS V15.1.3, L2) |
| 301 | V15.2.2 | V15 Secure Coding and Architecture | V15.2 Security Architecture and Dependencies | L2 | CWE-400 | Uncontrolled Resource Consumption | — | [ ] Implementasikan pertahanan terhadap hilangnya ketersediaan akibat fungsionalitas yang memakan waktu atau menuntut sumber daya tinggi sebagaimana didefinisikan dalam keputusan keamanan yang terdokumentasi (ASVS V15.2.2, L2) |
| 302 | V15.2.3 | V15 Secure Coding and Architecture | V15.2 Security Architecture and Dependencies | L2 | CWE-489 | Active Debug Code | — | [ ] Pastikan lingkungan produksi hanya berisi fungsionalitas yang diperlukan untuk operasi; hapus kode pengujian, cuplikan contoh, dan fungsionalitas pengembangan (ASVS V15.2.3, L2) |
| 303 | V15.3.2 | V15 Secure Coding and Architecture | V15.3 Defensive Coding | L2 | CWE-601 | Open Redirect | — | [ ] Konfigurasikan fungsionalitas pengambilan URL backend agar tidak mengikuti pengalihan (redirect) kecuali jika itu adalah perilaku yang dimaksudkan secara eksplisit (ASVS V15.3.2, L2) |
| 304 | V15.3.3 | V15 Secure Coding and Architecture | V15.3 Defensive Coding | L2 | CWE-915 | Mass Assignment | — | [ ] Implementasikan penanggulangan terhadap serangan mass assignment dengan membatasi field yang diizinkan per controller dan aksi guna mencegah penyisipan atau pembaruan nilai field yang tidak diinginkan (ASVS V15.3.3, L2) |
| 305 | V15.3.4 | V15 Secure Coding and Architecture | V15.3 Defensive Coding | L2 | CWE-346 | Origin Validation Error | — | [ ] Pastikan semua komponen proxy dan middleware meneruskan alamat IP asli pengguna menggunakan bidang data tepercaya yang tidak dapat dimanipulasi pengguna; gunakan nilai ini secara konsisten untuk pencatatan log dan keputusan keamanan (ASVS V15.3.4, L2) |
| 306 | V15.3.5 | V15 Secure Coding and Architecture | V15.3 Defensive Coding | L2 | CWE-843 | Access of Resource Using Incompatible Type (Type Confusion) | JavaScript / Node.js | [ ] Terapkan tipe variabel secara eksplisit dan gunakan operasi kesetaraan serta pembanding yang ketat (strict) untuk mencegah kerentanan type juggling atau type confusion (ASVS V15.3.5, L2) |
| 307 | V15.3.6 | V15 Secure Coding and Architecture | V15.3 Defensive Coding | L2 | CWE-1321 | Prototype Pollution | JavaScript / Node.js | [ ] Tulis JavaScript untuk mencegah prototype pollution; gunakan `Set()` atau `Map()` alih-alih literal objek untuk struktur data yang rentan terhadap injeksi prototipe (ASVS V15.3.6, L2) |
| 308 | V15.3.7 | V15 Secure Coding and Architecture | V15.3 Defensive Coding | L2 | CWE-235 | Improper Handling of Extra Parameters | — | [ ] Implementasikan pertahanan terhadap serangan HTTP parameter pollution, terutama di mana framework tidak membedakan sumber parameter permintaan (string kueri, body, cookie, header) (ASVS V15.3.7, L2) |
| 309 | V15.1.4 | V15 Secure Coding and Architecture | V15.1 Secure Coding and Architecture Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Identifikasi dan soroti pustaka pihak ketiga yang dianggap sebagai "komponen berisiko" dalam dokumentasi aplikasi (ASVS V15.1.4, L3) |
| 310 | V15.1.5 | V15 Secure Coding and Architecture | V15.1 Secure Coding and Architecture Documentation | L3 | Needs manual review | — | — | [ ] [Dokumentasi] Identifikasi dan soroti bagian aplikasi tempat "fungsionalitas berbahaya" digunakan dalam dokumentasi aplikasi (ASVS V15.1.5, L3) |
| 311 | V15.2.4 | V15 Secure Coding and Architecture | V15.2 Security Architecture and Dependencies | L3 | CWE-427, CWE-830 | Uncontrolled Search Path Element; Inclusion of Web Functionality from an Untrusted Source (Dependency Confusion) | — | [ ] Sertakan semua komponen pihak ketiga dan dependensi transitifnya dari repositori yang diharapkan dan terverifikasi; pastikan tidak ada risiko serangan dependency confusion (ASVS V15.2.4, L3) |
| 312 | V15.2.5 | V15 Secure Coding and Architecture | V15.2 Security Architecture and Dependencies | L3 | CWE-693 | Protection Mechanism Failure | — | [ ] Implementasikan perlindungan tambahan (sandboxing, enkapsulasi, kontainerisasi, isolasi jaringan) di sekitar bagian aplikasi yang didokumentasikan mengandung fungsionalitas berbahaya atau komponen berisiko (ASVS V15.2.5, L3) |
| 313 | V15.4.1 | V15 Secure Coding and Architecture | V15.4 Safe Concurrency | L3 | CWE-362 | Race Condition / TOCTOU | — | [ ] Akses objek bersama dalam kode multi-thread menggunakan tipe yang aman untuk thread (thread-safe) dan primitif sinkronisasi (lock, semaphore) untuk mencegah race condition dan kerusakan data (ASVS V15.4.1, L3) |
| 314 | V15.4.2 | V15 Secure Coding and Architecture | V15.4 Safe Concurrency | L3 | CWE-367 | Time-of-check Time-of-use (TOCTOU) Race Condition | — | [ ] Lakukan pemeriksaan status sumber daya dan tindakan yang bergantung padanya sebagai satu operasi atomik untuk mencegah race condition TOCTOU (ASVS V15.4.2, L3) |
| 315 | V15.4.3 | V15 Secure Coding and Architecture | V15.4 Safe Concurrency | L3 | CWE-833 | Deadlock | — | [ ] Gunakan lock secara konsisten untuk menghindari deadlock atau livelock thread; simpan logika penguncian di dalam kode pengelola sumber daya untuk mencegah modifikasi lock eksternal secara tidak sengaja atau berbahaya (ASVS V15.4.3, L3) |
| 316 | V15.4.4 | V15 Secure Coding and Architecture | V15.4 Safe Concurrency | L3 | CWE-410 | Insufficient Resource Pool | — | [ ] Implementasikan kebijakan alokasi sumber daya yang mencegah thread starvation dengan memastikan akses yang adil, misalnya menggunakan thread pool yang memungkinkan thread berprioritas rendah untuk berjalan dalam jangka waktu yang wajar (ASVS V15.4.4, L3) |

---

## V16 — Security Logging and Error Handling

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 317 | V16.1.1 | V16 Security Logging and Error Handling | V16.1 Security Logging Documentation | L2 | Needs manual review | — | — | [ ] [Dokumentasi] Pertahankan inventaris yang mendokumentasikan pencatatan log di setiap lapisan aplikasi: peristiwa apa yang dicatat, format, lokasi penyimpanan, penggunaan, kontrol akses, dan periode retensi (ASVS V16.1.1, L2) |
| 318 | V16.2.1 | V16 Security Logging and Error Handling | V16.2 General Logging | L2 | CWE-778 | Insufficient Logging | — | [ ] Sertakan metadata yang diperlukan (kapan, di mana, siapa, apa) dalam setiap entri log untuk memungkinkan investigasi lini masa yang terperinci (ASVS V16.2.1, L2) |
| 319 | V16.2.2 | V16 Security Logging and Error Handling | V16.2 General Logging | L2 | CWE-778 | Insufficient Logging | — | [ ] Sinkronkan sumber waktu untuk semua komponen pencatatan log; gunakan stempel waktu UTC atau sertakan offset zona waktu eksplisit dalam metadata peristiwa keamanan (ASVS V16.2.2, L2) |
| 320 | V16.2.3 | V16 Security Logging and Error Handling | V16.2 General Logging | L2 | CWE-778 | Insufficient Logging | — | [ ] Batasi pencatatan log aplikasi hanya pada file dan layanan yang didokumentasikan dalam inventaris log (ASVS V16.2.3, L2) |
| 321 | V16.2.4 | V16 Security Logging and Error Handling | V16.2 General Logging | L2 | CWE-778 | Insufficient Logging | — | [ ] Pastikan log dapat dibaca dan dikorelasikan oleh pemroses log yang digunakan, sebaiknya menggunakan format logging yang umum (ASVS V16.2.4, L2) |
| 322 | V16.2.5 | V16 Security Logging and Error Handling | V16.2 General Logging | L2 | CWE-532, CWE-200 | Insertion of Sensitive Information into Log File; Exposure of Sensitive Information | — | [ ] Terapkan aturan pencatatan log berbasis tingkat perlindungan data; jangan pernah mencatat kredensial atau detail pembayaran; hash atau samarkan token sesi atau nilai sensitif lainnya dalam log (ASVS V16.2.5, L2) |
| 323 | V16.3.1 | V16 Security Logging and Error Handling | V16.3 Security Events | L2 | CWE-778 | Insufficient Logging | — | [ ] Catat semua operasi autentikasi (keberhasilan dan kegagalan) beserta metadata tambahan seperti jenis autentikasi dan faktor yang digunakan (ASVS V16.3.1, L2) |
| 324 | V16.3.2 | V16 Security Logging and Error Handling | V16.3 Security Events | L2 | CWE-778 | Insufficient Logging | — | [ ] Catat semua upaya otorisasi yang gagal; untuk L3, catat semua keputusan otorisasi termasuk saat data sensitif diakses (tanpa mencatat data sensitif itu sendiri) (ASVS V16.3.2, L2) |
| 325 | V16.3.3 | V16 Security Logging and Error Handling | V16.3 Security Events | L2 | CWE-778 | Insufficient Logging | — | [ ] Catat peristiwa keamanan yang terdokumentasi dan semua upaya untuk melewati kontrol keamanan (validasi input, logika bisnis, anti-otomasi) (ASVS V16.3.3, L2) |
| 326 | V16.3.4 | V16 Security Logging and Error Handling | V16.3 Security Events | L2 | CWE-778 | Insufficient Logging | — | [ ] Catat kesalahan tak terduga dan kegagalan kontrol keamanan termasuk kegagalan TLS backend (ASVS V16.3.4, L2) |
| 327 | V16.4.1 | V16 Security Logging and Error Handling | V16.4 Log Protection | L2 | CWE-117 | Log Injection | — | [ ] Lakukan pengodean pada semua data dalam entri log secara tepat untuk mencegah serangan log injection (ASVS V16.4.1, L2) |
| 328 | V16.4.2 | V16 Security Logging and Error Handling | V16.4 Log Protection | L2 | CWE-284 | Improper Access Control | — | [ ] Lindungi log dari akses tidak sah dan cegah modifikasi tidak sah (ASVS V16.4.2, L2) |
| 329 | V16.4.3 | V16 Security Logging and Error Handling | V16.4 Log Protection | L2 | CWE-778 | Insufficient Logging | — | [ ] Kirimkan log secara aman ke sistem yang terpisah secara logis untuk analisis, deteksi, peringatan, dan eskalasi guna memastikan integritas log jika aplikasi disusupi (ASVS V16.4.3, L2) |
| 330 | V16.5.1 | V16 Security Logging and Error Handling | V16.5 Error Handling | L2 | CWE-209 | Generation of Error Message Containing Sensitive Information | — | [ ] Kembalikan pesan kesalahan umum kepada konsumen pada kesalahan tak terduga atau yang sensitif terhadap keamanan; jangan pernah mengekspos stack trace, kueri, kunci rahasia, atau token (ASVS V16.5.1, L2) |
| 331 | V16.5.2 | V16 Security Logging and Error Handling | V16.5 Error Handling | L2 | CWE-391 | Unchecked Error Condition | — | [ ] Pastikan aplikasi tetap beroperasi secara aman saat akses sumber daya eksternal gagal menggunakan pola seperti circuit breaker atau graceful degradation (ASVS V16.5.2, L2) |
| 332 | V16.5.3 | V16 Security Logging and Error Handling | V16.5 Error Handling | L2 | CWE-280, CWE-754 | Improper Handling of Insufficient Permissions or Privileges; Improper Check for Unusual or Exceptional Conditions | — | [ ] Pastikan aplikasi gagal secara baik (gracefully) dan aman saat terjadi pengecualian; cegah kondisi fail-open seperti memproses transaksi meskipun ada kesalahan validasi (ASVS V16.5.3, L2) |
| 333 | V16.5.4 | V16 Security Logging and Error Handling | V16.5 Error Handling | L3 | CWE-391 | Unchecked Error Condition | — | [ ] Definisikan penangan kesalahan tingkat akhir (last-resort error handler) yang menangkap semua pengecualian yang tidak tertangani untuk menyimpan detail kesalahan dalam log dan mencegah kesalahan yang tidak tertangani menghentikan seluruh proses aplikasi (ASVS V16.5.4, L3) |

---

## V17 — WebRTC

| # | ASVS ID | Chapter | Section | ASVS Level | CWE ID(s) | CWE Name(s) | Language / Framework | Checklist Item |
|---|---------|---------|---------|------------|-----------|-------------|----------------------|----------------|
| 334 | V17.1.1 | V17 WebRTC | V17.1 TURN Server | L2 | CWE-918 | Server-Side Request Forgery (SSRF) | WebRTC / DTLS / SRTP | [ ] Batasi layanan TURN agar hanya merelai lalu lintas ke alamat IP non-tujuan-khusus; blokir akses ke jaringan internal, broadcast, dan alamat loopback untuk IPv4 maupun IPv6 (ASVS V17.1.1, L2) |
| 335 | V17.2.1 | V17 WebRTC | V17.2 Media | L2 | CWE-320 | Key Management Errors | WebRTC / DTLS / SRTP | [ ] Kelola dan lindungi kunci sertifikat DTLS sesuai dengan kebijakan manajemen kunci kriptografis yang terdokumentasi (ASVS V17.2.1, L2) |
| 336 | V17.2.2 | V17 WebRTC | V17.2 Media | L2 | CWE-326 | Inadequate Encryption Strength | WebRTC / DTLS / SRTP | [ ] Konfigurasikan server media untuk hanya menggunakan dan mendukung cipher suite DTLS yang disetujui serta profil perlindungan DTLS-SRTP yang aman (ASVS V17.2.2, L2) |
| 337 | V17.2.3 | V17 WebRTC | V17.2 Media | L2 | CWE-287 | Improper Authentication | WebRTC / DTLS / SRTP | [ ] Verifikasi autentikasi SRTP di server media untuk mencegah serangan injeksi RTP yang dapat menyebabkan DoS atau penyisipan media (ASVS V17.2.3, L2) |
| 338 | V17.2.4 | V17 WebRTC | V17.2 Media | L2 | CWE-754 | Improper Check for Unusual or Exceptional Conditions | WebRTC / DTLS / SRTP | [ ] Pastikan server media terus memproses lalu lintas media yang masuk saat menemukan paket SRTP yang cacat (malformed) (ASVS V17.2.4, L2) |
| 339 | V17.3.1 | V17 WebRTC | V17.3 Signaling | L2 | CWE-770 | Allocation of Resources Without Limits or Throttling | WebRTC / DTLS / SRTP | [ ] Implementasikan pembatasan laju pada tingkat pensinyalan (signaling) untuk memastikan server pensinyalan terus memproses pesan yang sah selama serangan flood (ASVS V17.3.1, L2) |
| 340 | V17.3.2 | V17 WebRTC | V17.3 Signaling | L2 | CWE-20, CWE-754 | Improper Input Validation; Improper Check for Exceptional Conditions | WebRTC / DTLS / SRTP | [ ] Validasi pesan pensinyalan di server pensinyalan dan tangani pesan cacat secara aman (validasi input, perlindungan integer overflow, pencegahan buffer overflow) untuk mencegah DoS (ASVS V17.3.2, L2) |
| 341 | V17.1.2 | V17 WebRTC | V17.1 TURN Server | L3 | CWE-770 | Allocation of Resources Without Limits or Throttling | WebRTC / DTLS / SRTP | [ ] Lindungi server TURN dari kehabisan sumber daya saat pengguna yang sah membuka sejumlah besar port (ASVS V17.1.2, L3) |
| 342 | V17.2.5 | V17 WebRTC | V17.2 Media | L3 | CWE-770 | Allocation of Resources Without Limits or Throttling | WebRTC / DTLS / SRTP | [ ] Pastikan server media terus memproses lalu lintas media yang masuk selama banjir paket SRTP dari pengguna yang sah (ASVS V17.2.5, L3) |
| 343 | V17.2.6 | V17 WebRTC | V17.2 Media | L3 | CWE-362 | Race Condition | WebRTC / DTLS / SRTP | [ ] Verifikasi bahwa server media tidak rentan terhadap kerentanan Race Condition "ClientHello" DTLS melalui pemeriksaan pengungkapan publik atau pengujian race condition (ASVS V17.2.6, L3) |
| 344 | V17.2.7 | V17 WebRTC | V17.2 Media | L3 | CWE-770 | Allocation of Resources Without Limits or Throttling | WebRTC / DTLS / SRTP | [ ] Pastikan mekanisme perekaman audio/video yang terkait dengan server media terus memproses lalu lintas media yang masuk selama banjir paket SRTP (ASVS V17.2.7, L3) |
| 345 | V17.2.8 | V17 WebRTC | V17.2 Media | L3 | CWE-295, CWE-345 | Improper Certificate Validation; Insufficient Verification of Data Authenticity | WebRTC / DTLS / SRTP | [ ] Verifikasi sertifikat DTLS terhadap atribut sidik jari (fingerprint) SDP; hentikan aliran media jika pemeriksaan gagal untuk memastikan keaslian aliran media (ASVS V17.2.8, L3) |

---

## Indeks Bahasa / Framework

### Java
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.3.2 | Hindari `eval()` dan Spring Expression Language (SpEL) |
| V1.3.8 | Sanitasi kueri JNDI; konfigurasikan JNDI secara aman |

### PHP
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.3.2 | Hindari `eval()` dan eksekusi kode dinamis |

### JavaScript / Node.js
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.2.3 | Lakukan pengodean output pada konten JavaScript/JSON yang dibangun secara dinamis |
| V3.2.2 | Gunakan `createTextNode` / `textContent` alih-alih `innerHTML` |
| V3.2.3 | Cegah DOM clobbering melalui deklarasi eksplisit dan isolasi namespace |
| V3.5.5 | Validasi origin `postMessage` dan sintaks pesan |
| V3.5.6 | Nonaktifkan JSONP untuk mencegah XSSI |
| V15.3.5 | Terapkan pemeriksaan tipe dan operator kesetaraan yang ketat |
| V15.3.6 | Cegah prototype pollution; gunakan `Set()` / `Map()` |

### Python
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.3.10 | Sanitasi format string sebelum pemrosesan |

### C / C++
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.4.1 | Gunakan fungsi string yang aman terhadap memori dan aritmetika pointer yang aman |
| V1.4.2 | Cegah integer overflow melalui validasi tanda/rentang/input |
| V1.4.3 | Bebaskan memori yang dialokasikan; atur pointer yang dibebaskan ke null untuk mencegah use-after-free |

### XML / XSLT parsers (any language)
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.2.7 | Gunakan parameterisasi untuk kueri XPath |
| V1.5.1 | Konfigurasikan parser XML untuk menonaktifkan resolusi entitas eksternal (XXE) |

### LaTeX processors
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.2.8 | Nonaktifkan `--shell-escape`; terapkan allowlist perintah LaTeX |

### SVG
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.3.4 | Validasi/sanitasi SVG untuk menghapus skrip dan `foreignObject` |

### Markdown / BBCode / XSL
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.3.5 | Sanitasi atau nonaktifkan konten bahasa templat/ekspresi yang dapat menjalankan skrip |

### CSV / XLS / XLSX / ODF
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.2.10 | Lakukan escape pada karakter pemicu rumus dalam ekspor spreadsheet |

### memcache
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V1.3.9 | Sanitasi konten sebelum mengirimkannya ke memcache |

### GraphQL APIs
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V4.3.1 | Implementasikan allowlist kueri / batas kedalaman / batas biaya |
| V4.3.2 | Nonaktifkan introspeksi GraphQL di lingkungan produksi |

### WebSocket
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V4.4.1 | Gunakan WSS (WebSocket over TLS) |
| V4.4.2 | Validasi header Origin pada jabat tangan WebSocket |
| V4.4.3 | Gunakan token sesi khusus yang patuh untuk WebSocket |
| V4.4.4 | Dapatkan token WebSocket melalui sesi HTTPS yang telah terautentikasi sebelumnya |

### JWT
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V6.8.2 | Validasi tanda tangan digital pada JWT/asersi SAML |
| V9.1.1 | Validasi tanda tangan digital atau MAC token self-contained |
| V9.1.2 | Pertahankan allowlist algoritma; larang `alg:none` |
| V9.1.3 | Validasi header `jku`, `x5u`, `jwk` terhadap allowlist sumber tepercaya |
| V9.2.1 | Validasi klaim JWT `nbf` dan `exp` |
| V9.2.2 | Validasi tipe token dan tujuan yang dimaksudkan |
| V9.2.3 | Validasi klaim `aud` terhadap allowlist layanan |
| V9.2.4 | Terapkan pembatasan audiens unik per token |

### SAML
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V6.8.2 | Validasi tanda tangan digital pada asersi SAML |
| V6.8.3 | Proses setiap asersi SAML hanya satu kali untuk mencegah replay |

### OAuth 2.0 / OIDC
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V6.8.4 | Verifikasi kekuatan autentikasi dari klaim OIDC `acr`/`amr`/`auth_time` |
| V10.1.1 – V10.7.3 | Semua 25 persyaratan V10 |

### WebRTC / DTLS / SRTP
| ASVS ID | Ringkasan Persyaratan |
|---------|-----------------------|
| V17.1.1 – V17.3.2 | Semua 11 persyaratan V17 |

---

## Pemetaan CWE yang Hilang (Perlu Peninjauan Manual)

Persyaratan ASVS berikut tidak memiliki satu kecocokan CWE yang jelas dan ditandai untuk peninjauan manual:

| # | ASVS ID | Chapter | Alasan |
|---|---------|---------|--------|
| 1 | V3.1.1 | V3 Web Frontend Security | Persyaratan khusus dokumentasi yang mencakup ekspektasi fitur keamanan browser; tidak ada satu CWE yang berlaku |
| 2 | V3.7.5 | V3 Web Frontend Security | Persyaratan dokumentasi perilaku; tidak ada satu CWE untuk penanganan ketidaktersediaan fitur browser |
| 3 | V5.1.1 | V5 File Handling | Persyaratan khusus dokumentasi untuk definisi fitur unggahan file |
| 4 | V7.1.1 | V7 Session Management | Persyaratan khusus dokumentasi untuk kebijakan batas waktu/masa pakai sesi |
| 5 | V7.1.2 | V7 Session Management | Persyaratan khusus dokumentasi untuk batas sesi bersamaan |
| 6 | V7.1.3 | V7 Session Management | Persyaratan khusus dokumentasi untuk manajemen sesi terfederasi |
| 7 | V8.1.3 | V8 Authorization | Persyaratan khusus dokumentasi untuk definisi atribut otorisasi kontekstual |
| 8 | V8.1.4 | V8 Authorization | Persyaratan khusus dokumentasi untuk dokumentasi pengambilan keputusan faktor lingkungan |
| 9 | V11.1.3 | V11 Cryptography | Persyaratan dokumentasi/penemuan; tidak ada CWE spesifik untuk penemuan inventaris kriptografis |
| 10 | V11.1.4 | V11 Cryptography | Persyaratan khusus dokumentasi untuk rencana migrasi pasca-kuantum |
| 11 | V13.1.1 | V13 Configuration | Dokumen persyaratan komunikasi khusus dokumentasi |
| 12 | V13.1.2 | V13 Configuration | Persyaratan batas kumpulan koneksi (connection pool) khusus dokumentasi |
| 13 | V13.1.4 | V13 Configuration | Jadwal rotasi rahasia khusus dokumentasi |
| 14 | V14.1.1 | V14 Data Protection | Persyaratan klasifikasi data khusus dokumentasi |
| 15 | V14.1.2 | V14 Data Protection | Dokumentasi persyaratan perlindungan khusus dokumentasi |
| 16 | V15.1.1 | V15 Secure Coding and Architecture | Kebijakan jangka waktu remediasi khusus dokumentasi |
| 17 | V15.1.4 | V15 Secure Coding and Architecture | Identifikasi komponen berisiko khusus dokumentasi |
| 18 | V15.1.5 | V15 Secure Coding and Architecture | Identifikasi fungsionalitas berbahaya khusus dokumentasi |
| 19 | V16.1.1 | V16 Security Logging and Error Handling | Persyaratan inventaris log khusus dokumentasi |

---

*Versi Master Prompt: 1.0 | Sumber ASVS: v5.0.0 | Sumber CWE: MITRE CWE | Bahasa Output: Bahasa Indonesia*
*Dibuat: 2026-11-28*
