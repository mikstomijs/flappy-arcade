# Flappy

Flappy spēle ar līderu sarakstu. Frontends ir tikai statisks HTML (`public/index.html`), datus glabā Laravel API.

## Struktūra

| Ceļš | Loma |
|---|---|
| `public/index.html` | visa spēle + līderu saraksts (canvas) |
| `server.js` | statisks serveris priekš `public/` |
| `C:\laragon\www\flappy-api` | Laravel API: `/api/season`, `/api/seasons`, `/api/players`, `/api/scores`, `/api/leaderboard` |

## Palaist

```
# 1) API
cd C:\laragon\www\flappy-api
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan serve --port=8000

# 2) Spēle
cd C:\laragon\www\flappy
npm install
npm start            →  http://localhost:3000
```

API adrese ir iekšā `public/index.html`: `const API = "http://127.0.0.1:8000/api";`

## Datubāze

MySQL (Laragon), DB `flappy`. Tabulas `seasons`, `players`, `scores` izveido Laravel migrācija.

Sezonu maiņa:

```
php artisan tinker
>>> App\Models\Season::whereNull('ends_at')->update(['ends_at' => now()]);
>>> App\Models\Season::create(['name' => 'Sezona 2', 'starts_at' => now()]);
```
