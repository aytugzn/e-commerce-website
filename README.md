# PHP E-Ticaret Projesi

Bu proje, üniversite **Bilgisayar Programcılığı** bölümü kapsamında
geliştirilen\
**PHP + MySQL tabanlı bir e-ticaret uygulamasıdır**.

Proje, ders kapsamında istenen şekilde **temel PHP mantığı, veritabanı
ilişkileri ve CRUD işlemleri** üzerine odaklanır.\
Herhangi bir framework veya kütüphane kullanılmamıştır.

---

## Kullanılan Teknolojiler

- PHP (Vanilla)
- MySQL
- HTML5
- CSS3

---

## Kurulum & Çalıştırma

1.  Projeyi klonla:

```bash
git clone https://github.com/aytugzn/e-commerce-website.git
```

2.  Proje klasörünü:

- `htdocs` (XAMPP)\
  veya
- `www` (WAMP)\
  klasörüne taşı.

3.  MySQL üzerinde yeni bir veritabanı oluştur:

```sql
CREATE DATABASE e_commerce;
```

4.  `database/` klasörü içindeki `.sql` dosyasını phpMyAdmin üzerinden
    içe aktar.

5.  Veritabanı bağlantı dosyasını kontrol et:

```php
$host = "localhost";
$user = "root";
$password = "";
$database = "e_commerce";
```

6.  Tarayıcıdan çalıştır:

```{=html}
    http://localhost/e-commerce-website
```

---

## Ekran Görüntüsü

Ana sayfada kategori listesi ve ürünlerin listelenme görünümü:

![Ana Sayfa](screenshots/home.png)

---

## Proje Notları

- Veritabanı **local** olarak çalışır
- Canlı demo **yayınlanmamıştır**
- Kodlar ders kapsamında **temel PHP mantığını göstermek amacıyla**
  yazılmıştır
- Okunabilirlik ve mantık akışı önceliklendirilmiştir

---

## Projenin Amacı

Bu proje ile:

- PHP & MySQL bağlantı mantığının öğrenilmesi
- CRUD işlemlerinin pekiştirilmesi
- Basit e-ticaret yapısının kavranması amaçlanmıştır.

---

## Güvenlik Hakkında Açıklama (Disclaimer)

Bu projede aşağıdaki güvenlik önlemleri **bilinçli olarak
uygulanmamıştır**:

- SQL Injection koruması (Prepared Statements)
- Password hashing (bcrypt / argon2 vb.)
- XSS / CSRF korumaları
- Authentication & Authorization
- Input validation & sanitization

**Sebep:**

- Proje bir **okul ödevi** kapsamındadır
- Ders içeriğinde bu konular **talep edilmemiştir**
- Kod yapısı bilerek basit ve anlaşılır tutulmuştur

Bu repo, ticari bir ürün değil;\
bir öğrencinin **öğrenme sürecini** temsil eder.
