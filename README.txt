Yemekhane Otomasyonu - Docker Deney Seti
=======================================
Bu proje, **Docker ve PHP/MySQL** ile hazırlanmış basit bir Yemekhane Otomasyonu örneğidir. Kullanıcıları yönetmek ve yemek kayıtlarını takip etmek için web arayüzü sağlar.  

Klasör yapısı:
- docker-compose.yml
- db/
  - init.sql
- web/
  - Dockerfile
  - src/
    - db.php
    - index.php
    - kullanici_list.php
    - kullanici_form.php
    - kullanici_kaydet.php
    - kullanici_sil.php

Çalıştırma Adımları (özet):
1. Bu klasörde bir terminal açın.
2. docker compose up -d komutunu çalıştırın.
3. docker ps ile konteynerlerin çalıştığını doğrulayın.
4. Tarayıcıdan http://localhost:8080 adresine giderek web arayüzüne erişin.
5. İsterseniz http://localhost:8081 adresinden phpMyAdmin arayüzüne bağlanabilirsiniz.

Not: Şifreler ve bağlantı ayarları docker-compose.yml içinde tanımlıdır.
