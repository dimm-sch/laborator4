# Raport Lucrare de Laborator Nr. 4

## Informații generale

**Student:** Darii Dumitru
**Grupa:** IAFR2301
**Profesor:** Borș Dumitru
**Disciplina:** Containerizare și virtualizare

---

## Tema lucrării

**Implementarea unui site bazat pe Apache + PHP + MariaDB utilizând Docker și WordPress**

---

## 1. Scopul și sarcinile lucrării

### Scopul lucrării
După finalizarea acestei lucrări, studentul va fi capabil:
- Să pregătească o imagine Docker pentru rularea unui site web bazat pe Apache HTTP Server + PHP (mod_php) + MariaDB
- Să configureze volume pentru stocarea datelor și jurnalelor (logurilor) MariaDB
- Să configureze fișierele de configurare ale Apache, PHP și MariaDB
- Să instaleze WordPress într-un container și să verifice funcționarea site-ului

### Sarcinile lucrării
- Crearea unui repozitoriu GitHub pentru proiect
- Crearea unui Dockerfile complex care include Apache, PHP și MariaDB
- Configurarea volume-urilor pentru persistența datelor
- Modificarea fișierelor de configurare pentru Apache, PHP și MariaDB
- Configurarea Supervisor pentru gestionarea serviciilor multiple
- Crearea bazei de date și utilizatorului pentru WordPress
- Instalarea și configurarea WordPress
- Testarea funcționării site-ului

---

## 2. Descrierea pașilor realizați

### 2.1 Crearea repozitoriului și structurii proiectului
S-a creat repozitoriul `laborator4` pe GitHub și s-a clonat local. S-a creat structura de directoare pentru fișierele de configurare:
```bash
git clone https://github.com/<utilizatorul_tău>/laborator4.git
cd laborator4
mkdir -p files/apache2 files/php files/mariadb files/supervisor
```

### 2.2 Crearea fișierului Dockerfile
S-a creat fișierul Dockerfile cu următoarele componente principale:
- Imagine de bază: Debian latest
- Instalarea pachetelor: Apache2, PHP, mod_php, php-mysql, MariaDB, Supervisor
- Configurarea volume-urilor pentru `/var/lib/mysql` și `/var/log`
- Descărcarea și adăugarea WordPress
- Copierea fișierelor de configurare personalizate
- Expunerea portului 80
- Configurarea comenzii de pornire cu Supervisor

### 2.3 Configurarea Apache
În fișierele de configurare Apache s-au efectuat următoarele modificări:
- **000-default.conf**: Setarea `ServerName localhost` și `ServerAdmin`
- Adăugarea directivei `DirectoryIndex index.php index.html`
- **apache2.conf**: Adăugarea `ServerName localhost` la sfârșitul fișierului

### 2.4 Configurarea PHP
În fișierul `php.ini` s-au modificat următorii parametri:
- `error_log = /var/log/php_errors.log`
- `memory_limit = 128M`
- `upload_max_filesize = 128M`
- `post_max_size = 128M`
- `max_execution_time = 120`

### 2.5 Configurarea MariaDB
În fișierul `50-server.cnf` s-a decomenttat linia:
```
log_error = /var/log/mysql/error.log
```

### 2.6 Configurarea Supervisor
S-a creat fișierul `supervisord.conf` pentru gestionarea serviciilor Apache2 și MariaDB, configurând pornirea automată și repornirea în caz de eroare.

### 2.7 Crearea bazei de date WordPress
S-a accesat consola MySQL în container și s-au executat comenzile pentru crearea bazei de date `wordpress` și a utilizatorului cu privilegii complete.

### 2.8 Configurarea WordPress
S-a accesat interfața de instalare WordPress prin browser la `http://localhost:8000/`, s-au introdus parametrii de conectare la baza de date și s-a generat fișierul `wp-config.php`.

### 2.9 Construirea și rularea containerului
S-a construit imaginea Docker și s-a rulat containerul:
```bash
docker build -t apache2-php-mariadb .
docker run -d -p 8000:80 --name laborator4 apache2-php-mariadb
```

---

## 3. Capturi de ecran

### 3.1 Structura proiectului

![image1](/images/image1.png)
*Structura directorului laborator4 cu toate subdirectoarele și fișierele de configurare*

### 3.2 Dockerfile

![image2](/images/image2.png)
*Conținutul fișierului Dockerfile complet*

### 3.3 Construirea imaginii 

![image3](/images/image3.png)
*Procesul de build al imaginii Docker cu toate layerele*

### 3.4 Rularea containerului

![image4](/images/image4.png)
*Comanda docker run și confirmarea pornirii containerului*

### 3.5 Verificarea containerului

![image5](/images/image5.png)
*Verificați funcționarea site-ului WordPress accesând `http://localhost:8000`*

### 3.6 Crearea bazei de date

![image6](/images/image6.png)

### 3.7 Instalare WordPress - Configurare bază de date

![image7](/images/image7.png)
*Interfața WordPress cu formular de introducere a datelor pentru conectarea la baza de date*

### 3.8 Dockerfile final, build & run

![image8](/images/image8.png)
*Dockerfile versiunea finala*

![image9](/images/image9.png)
*Docker build*

### 3.9 Pagina principală WordPress

![image10](/images/image10.png)
*Pagina principală a site-ului WordPress afișată în browser*

---

## 5. Răspunsuri la întrebările de control

### 1. Ce fișiere de configurare au fost modificate?

În cadrul acestei lucrări au fost modificate următoarele fișiere de configurare:

**Apache:**
- `files/apache2/000-default.conf` - configurarea host-ului virtual implicit
  - Modificat: `ServerName localhost`
  - Adăugat: `DirectoryIndex index.php index.html`
  - Modificat: `ServerAdmin` cu adresa de email
  
- `files/apache2/apache2.conf` - configurarea generală a Apache
  - Adăugat: `ServerName localhost` la sfârșitul fișierului

**PHP:**
- `files/php/php.ini` - configurarea PHP
  - Modificat: `error_log = /var/log/php_errors.log`
  - Modificat: `memory_limit = 128M`
  - Modificat: `upload_max_filesize = 128M`
  - Modificat: `post_max_size = 128M`
  - Modificat: `max_execution_time = 120`

**MariaDB:**
- `files/mariadb/50-server.cnf` - configurarea serverului MariaDB
  - Decomenttat: `log_error = /var/log/mysql/error.log`

**Supervisor:**
- `files/supervisor/supervisord.conf` - fișier creat pentru gestionarea serviciilor Apache și MariaDB

**WordPress:**
- `files/wp-config.php` - fișier de configurare WordPress generat și copiat manual

### 2. La ce servește directiva DirectoryIndex din Apache?

Directiva `DirectoryIndex` din Apache specifică lista de fișiere pe care serverul le caută automat atunci când un utilizator accesează un director fără a specifica un fișier anume.

**Funcționare:**
- Când un utilizator accesează `http://localhost:8000/`, Apache verifică directorul `/var/www/html/` pentru fișierele listate în `DirectoryIndex`
- Apache caută fișierele în ordinea specificată și servește primul fișier găsit
- Dacă niciun fișier nu este găsit, Apache poate afișa un listing al directorului (dacă este permis) sau o eroare 403/404

**În cazul nostru:**
```apache
DirectoryIndex index.php index.html
```

Această configurare înseamnă că:
1. Apache va căuta mai întâi `index.php` (important pentru WordPress care folosește PHP)
2. Dacă `index.php` nu există, va căuta `index.html`
3. Dacă niciun fișier nu este găsit, va afișa o eroare

Această directivă este esențială pentru WordPress deoarece WordPress folosește `index.php` ca punct de intrare principal pentru toate cererile.

### 3. Care este rolul fișierului wp-config.php?

Fișierul `wp-config.php` este fișierul principal de configurare al WordPress și joacă un rol esențial în funcționarea platformei.

**Funcții principale:**

1. **Configurarea conexiunii la baza de date:**
   - Numele bazei de date (`DB_NAME`)
   - Utilizatorul bazei de date (`DB_USER`)
   - Parola (`DB_PASSWORD`)
   - Serverul bazei de date (`DB_HOST`)
   - Setul de caractere și collation

2. **Chei de securitate și salt-uri:**
   - Conține chei de autentificare unice
   - Securizează cookie-urile și sesiunile utilizatorilor
   - Protejează împotriva atacurilor de tip session hijacking

3. **Configurări specifice WordPress:**
   - Prefixul tabelelor bazei de date (`$table_prefix`)
   - Setări de debugging (`WP_DEBUG`)
   - Definirea constantelor personalizate
   - Limitări de memorie și timeout-uri

4. **Setări avansate:**
   - Configurarea FTP pentru actualizări
   - Definirea căilor personalizate pentru conținut
   - Setări multisite (dacă este activat)

**Exemplu de configurare din laborator:**
```php
define('DB_NAME', 'wordpress');
define('DB_USER', 'wordpress');
define('DB_PASSWORD', 'wordpress');
define('DB_HOST', 'localhost');
```

Fișierul este generat automat în timpul instalării WordPress, dar poate fi și creat manual. Este extrem de important să fie protejat și să nu fie accesibil public, deoarece conține informații sensibile despre baza de date.

### 4. Ce parametru PHP controlează dimensiunea maximă a fișierelor încărcate (post_max_size)?

Dimensiunea maximă a fișierelor încărcate în PHP este controlată de **doi parametri principali** care lucrează împreună:

**1. `upload_max_filesize`:**
- Controlează dimensiunea maximă a unui singur fișier încărcat prin formulare HTML
- În configurația noastră: `upload_max_filesize = 128M`
- Se aplică fiecărui fișier individual din încărcare

**2. `post_max_size`:**
- Controlează dimensiunea maximă a întregii cereri POST
- În configurația noastră: `post_max_size = 128M`
- Include toate datele POST: fișiere + alte câmpuri din formular
- **Trebuie să fie mai mare sau egal cu `upload_max_filesize`**

**Relația dintre parametri:**
```
post_max_size >= upload_max_filesize
```

**Parametri suplimentari relevanți:**

3. `memory_limit`:
   - Memoria maximă pe care un script PHP o poate consuma
   - Trebuie să fie mai mare decât `post_max_size`
   - În configurația noastră: `memory_limit = 128M`

4. `max_execution_time`:
   - Timpul maxim de execuție a unui script (în secunde)
   - În configurația noastră: `max_execution_time = 120`
   - Important pentru încărcarea fișierelor mari pe conexiuni lente

**Ierarhia corectă:**
```
memory_limit >= post_max_size >= upload_max_filesize
```

**Exemplu practic:**
Pentru a permite încărcarea de fișiere de 128MB în WordPress (pentru teme, plugin-uri, media):
- `upload_max_filesize = 128M` (fișierul individual)
- `post_max_size = 128M` (cererea completă)
- `memory_limit = 128M` (memoria scriptului)
- `max_execution_time = 120` (2 minute pentru încărcare)

### 5. Ce dezavantaje are imaginea Docker creată, din punctul tău de vedere?

Imaginea Docker creată în acest laborator prezintă mai multe dezavantaje semnificative:

**1. Anti-pattern: Servicii multiple într-un singur container**
- Containerul rulează atât Apache, cât și MariaDB simultan folosind Supervisor
- Încalcă principiul Docker "un proces per container"
- Dificultate în scalare - nu poți scala separat serverul web și baza de date
- Debugging complicat - probleme greu de izolat între servicii

**2. Lipsa persistenței adecvate a datelor**
- Deși sunt definite VOLUME-uri, datele pot fi pierdute la ștergerea containerului
- Nu sunt configurate volume-uri externe montate explicit
- WordPress și baza de date ar trebui să aibă volume-uri separate și persistente

**3. Securitate:**
- Parolele sunt hardcodate în Dockerfile și fișiere de configurare (wordpress/wordpress)
- Lipsa variabilelor de mediu pentru credențiale sensibile
- MariaDB rulează fără o configurare inițială de securitate adecvată
- Fișierul wp-config.php cu credențiale este inclus în imagine

**4. Dimensiune mare a imaginii:**
- Folosește `debian:latest` care este relativ mare
- Include pachete care ar putea să nu fie necesare
- Nu se folosesc imagini multi-stage pentru optimizare
- Lipsa comenzii `apt-get clean` sau ștergerea cache-urilor

**5. Lipsa mecanismelor de backup:**
- Nu există o strategie clară pentru backup-ul bazei de date
- Logurile pot umple rapid spațiul de stocare
- Lipsa unor mecanisme de rotație a logurilor

**6. Dependență de versiuni:**
- `debian:latest` și pachetele pot schimba între build-uri
- Lipsa specificării versiunilor exacte pentru pachete
- Inconsistență potențială între diferite rulări

**7. Management deficitar al proceselor:**
- Supervisor adaugă un layer suplimentar de complexitate
- Procesele nu beneficiază de mecanismele native de restart Docker
- Semnalele de oprire pot să nu fie gestionate corect

**Soluții recomandate:**

1. **Separarea serviciilor:**
```yaml
   # docker-compose.yml
   services:
     wordpress:
       image: wordpress:latest
     db:
       image: mariadb:latest
```

2. **Utilizarea docker-compose:**
   - Orchestrare mai bună a serviciilor
   - Volume-uri și rețele gestionate mai ușor
   - Configurare prin variabile de mediu

3. **Imagini oficiale:**
   - Folosirea imaginilor oficiale WordPress și MariaDB
   - Sunt optimizate, securizate și întreținute de comunitate

4. **Volume-uri externe:**
```bash
   docker run -v wordpress_data:/var/www/html
   docker run -v mysql_data:/var/lib/mysql
```

5. **Securizare:**
   - Folosirea secretelor Docker sau variabilelor de mediu
   - Configurarea SSL/TLS
   - Actualizări regulate de securitate

**Concluzie:**
Deși imaginea creată funcționează și îndeplinește scopul educational al lucrării, într-un mediu de producție ar trebui folosită o arhitectură bazată pe docker-compose cu containere separate pentru fiecare serviciu, volume-uri persistente și practici adecvate de securitate.

---
