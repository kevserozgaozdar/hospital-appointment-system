# Hastane Randevu Sistemi

PHP, MySQL, HTML/CSS ve JavaScript ile hazirlanmis basit bir hastane randevu sistemi.

## Ozellikler

- Kullanici kaydi ve girisi
- Hasta paneli
- Doktor listesi
- Bransa gore doktor filtreleme
- Doktor secerek tarih/saat bazli randevu alma
- Hastanin kendi randevularini goruntulemesi
- Randevu iptali
- Admin paneli
- Admin doktor ekleme ve silme
- Admin tum randevulari goruntuleme

## Klasor Yapisi

```text
hospital-appointment-system/
+-- admin/
|   +-- appointments.php
|   +-- dashboard.php
|   +-- doctor_delete.php
|   +-- doctors.php
+-- assets/
|   +-- css/style.css
|   +-- js/app.js
+-- config/
|   +-- database.php
+-- database/
|   +-- hospital_appointment.sql
+-- includes/
|   +-- auth.php
|   +-- footer.php
|   +-- header.php
+-- patient/
|   +-- appointment_cancel.php
|   +-- appointment_create.php
|   +-- appointments.php
|   +-- dashboard.php
|   +-- doctors.php
+-- index.php
+-- login.php
+-- logout.php
+-- register.php
```

## Kurulum

1. Proje klasorunu web sunucusunun calistirdigi dizine koyun.
   - XAMPP icin ornek: `C:\xampp\htdocs\hospital-appointment-system`
   - WAMP icin ornek: `C:\wamp64\www\hospital-appointment-system`

2. MySQL veritabanini olusturun.
   - phpMyAdmin acin.
   - `database/hospital_appointment.sql` dosyasini ice aktarin.
   - Bu dosya `hospital_appointment` veritabanini, tablolari ve demo verileri olusturur.

3. Veritabani baglanti bilgilerini kontrol edin.
   - Dosya: `config/database.php`
   - Varsayilan bilgiler:

```php
$host = 'localhost';
$dbName = 'hospital_appointment';
$username = 'root';
$password = '';
```

4. Tarayicida projeyi acin.

```text
http://localhost/hospital-appointment-system/
```

## Demo Admin Girisi

```text
E-posta: admin@hospital.test
Sifre: admin123
```

Admin sifresi SQL dosyasinda demo olarak duz metin eklenmistir. Ilk basarili giriste uygulama bu sifreyi PHP `password_hash` ile otomatik olarak guvenli hash formatina cevirir.

## Dosyalarin Gorevleri

- `config/database.php`: PDO ile MySQL baglantisi.
- `includes/auth.php`: Oturum, rol kontrolu, yonlendirme ve flash mesaj yardimcilari.
- `includes/header.php` ve `includes/footer.php`: Ortak sayfa taslaklari.
- `register.php`: Hasta kaydi.
- `login.php`: Kullanici ve admin girisi.
- `patient/doctors.php`: Doktor listesi ve brans filtresi.
- `patient/appointment_create.php`: Randevu olusturma.
- `patient/appointments.php`: Hastanin kendi randevulari.
- `admin/doctors.php`: Doktor ekleme ve listeleme.
- `admin/appointments.php`: Tum randevularin admin tarafindan goruntulenmesi.

## Notlar

- Randevu iptali kaydi silmez, durumunu `cancelled` yapar.
- Doktor silinirse eski randevular silinmez; randevuda doktor alani `NULL` olur ve ekranda `Silinmis doktor` olarak gorunur.
- Ayni doktor icin ayni tarih ve saatte aktif randevu alinmasi engellenir.
