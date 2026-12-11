# PixelPulse API — Laborator 3 (PHP + MySQL)

API REST în PHP 8.1+ (PDO, fără framework) pentru portalul de noutăți Tech & Gaming.
Răspunsurile au exact forma modelului `Stire` din Angular, deci în Laboratorul 4
frontend-ul doar schimbă adresa de la care citește.

## Cerințe

- PHP 8.1+ cu extensiile pdo_mysql și mbstring (poți folosi PHP din XAMPP).
- MySQL Server, MySQL Workbench și Postman sau curl.exe.

## 1. Baza de date

În Workbench, deschide conexiunea la MySQL Server. Prin File → Open SQL Script deschide și execută integral database/schema.sql. Pentru prima instalare, pe tabele goale, execută apoi database/seed.sql. Schema păstrează datele existente. Seed-ul este pentru o singură încărcare a celor zece știri.

În PowerShell intră în folderul pixelpulse-api. Dacă serverul cere autentificare, introdu datele conexiunii local înainte să pornești PHP:

    $dbCredential = Get-Credential -Message "Contul MySQL pentru PixelPulse"
    $env:DB_USER = $dbCredential.UserName
    $env:DB_PASS = $dbCredential.GetNetworkCredential().Password

Conexiunea implicită folosește 127.0.0.1, portul 3306 și baza pixelpulse. Poți configura DB_HOST, DB_PORT și DB_NAME. Dacă serviciul MySQL este deja pornit, acesta poate fi folosit direct cu PHP din XAMPP.

## Pornire locală cu Apache din XAMPP

Pornește Apache din XAMPP Control Panel. Aplicația folosește serviciul MySQL80 existent pe portul 3306. În PowerShell 7, din folderul pixelpulse-api, rulează:

    ./start-local.ps1 -Xampp

Introdu parola MySQL și lasă fereastra deschisă cât folosești API-ul. Apache trimite cererile PixelPulse către PHP FastCGI pe 127.0.0.1:19081. Parola este păstrată în memoria procesului. Colecția Postman folosește http://localhost/pixelpulse ca baseUrl.

    curl.exe http://localhost/pixelpulse/api/health
    curl.exe http://localhost/pixelpulse/api/stiri

## Alternativă cu serverul PHP integrat

În PowerShell, în folderul proiectului:

    & "C:\xampp\php\php.exe" -S localhost:8000 -t public public/index.php

(dacă `php` este în PATH, merge și `php -S localhost:8000 -t public public/index.php`).
Lasă fereastra deschisă. API-ul răspunde la http://localhost:8000.

## 3. Testează

    curl.exe http://localhost:8000/api/health
    curl.exe http://localhost:8000/api/stiri
    curl.exe "http://localhost:8000/api/stiri?categorie=gaming"
    curl.exe http://localhost:8000/api/stiri/top
    curl.exe -X POST http://localhost:8000/api/stiri -H "Content-Type: application/json" --data "@tests/stire-noua.json"

În PowerShell scrie `curl.exe`, nu `curl` (acesta este alias pentru alt comandă).
Pentru Postman: Import → `tests/pixelpulse.postman_collection.json`.

## Endpoint-uri

| Metodă | Rută | Descriere | Răspuns |
| --- | --- | --- | --- |
| GET | /api/health | Verifică conexiunea la baza de date | 200 |
| GET | /api/stiri | Lista știrilor; parametri: `categorie`, `q`, `limit`, `offset` | 200 |
| GET | /api/stiri/top | Cele mai citite 5 știri | 200 |
| GET | /api/stiri/{id} | O știre | 200 / 404 |
| POST | /api/stiri | Adaugă o știre (corp JSON) | 201 / 422 |
| PUT | /api/stiri/{id} | Înlocuiește o știre | 200 / 404 / 422 |
| DELETE | /api/stiri/{id} | Șterge o știre | 204 / 404 |
| POST | /api/newsletter | Abonare: `{ "email": "..." }` | 201 / 409 / 422 |

Erorile au forma `{ "error": "...", "details": { "câmp": "mesaj" } }`.

## Structura

    pixelpulse-api/
    ├── public/
    │   ├── index.php            punctul de intrare: CORS, rute, erori
    │   └── .htaccess            doar pentru Apache
    ├── src/
    │   ├── config.php           conexiune DB, CORS
    │   ├── Database.php         conexiunea PDO
    │   ├── Router.php           potrivește metoda + ruta
    │   ├── Request.php          citește corpul JSON
    │   ├── Response.php         răspunsuri JSON
    │   ├── Controllers/         StiriController, NewsletterController
    │   └── Repositories/        StiriRepository (tot SQL-ul)
    ├── database/                schema.sql, seed.sql
    └── tests/                   corpuri JSON + colecția Postman

## Pentru Laboratorul 4 (legarea cu Angular)

- În `StiriService` din Angular, schimbi `/data/stiri.json` în `http://localhost:8000/api/stiri`.
- CORS este deja permis pentru http://localhost:4200.
- Secțiunea „Top” poate folosi `/api/stiri/top`; abonarea la newsletter, `POST /api/newsletter`.

## Probleme frecvente

| Mesaj | Cauză |
| --- | --- |
| `could not find driver (în terminalul PHP)` | Extensia `pdo_mysql` nu este activă în `php.ini` |
| `Access denied for user 'root'` | Parola MySQL diferă; setează DB_USER și DB_PASS |
| `Unknown database 'pixelpulse'` | Nu ai importat `schema.sql` |
| `Ruta nu există` | Ai pornit serverul fără `public/index.php` la final sau URL-ul nu începe cu `/api` |
