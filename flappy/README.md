# Flappy

Flappy spēle ar līderu sarakstu. Frontends ir tikai statisks HTML (`public/index.html`) ar [Slopstrap](https://slopstrap.mikelacher.com/) CSS, datus glabā Laravel API. Rezultātu saglabāšana iet caur Laravel Sanctum tokenu.

## Struktūra

| Ceļš | Loma |
|---|---|
| `public/index.html` | visa spēle + līderu saraksts (canvas) + pieteikšanās |
| `public/slopstrap/` | Slopstrap CSS/JS |
| `server.js` | statisks serveris priekš `public/` |
| `C:\laragon\www\flappy-arcade\flappy-api` | Laravel API (Sanctum) |

## Palaist

```
# 1) API
cd C:\laragon\www\flappy-arcade\flappy-api
C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe artisan serve --port=8000

# 2) Spēle
cd C:\laragon\www\flappy-arcade\flappy
npm install
npm start            →  http://localhost:3000
```

API adrese ir iekšā `public/index.html`: `const API = "http://127.0.0.1:8000/api";`

## API

| Metode | Ceļš | Auth | Apraksts |
|---|---|---|---|
| GET | `/api/season` | – | aktīvā sezona |
| GET | `/api/seasons` | – | visas sezonas |
| GET | `/api/leaderboard?seasonId=1&limit=10` | – | top saraksts (`scope=all` = visu laiku) |
| POST | `/api/register` | – | `{name, password}` → `{token, id, name}` |
| POST | `/api/login` | – | `{name, password}` → `{token, id, name}` |
| POST | `/api/scores` | Bearer token | `{score}` → `{id, seasonId, score, rank, best}` |

Sena spēlētāja vārds bez paroles tiek «pievienots» ar pirmo reģistrāciju ar to pašu vārdu.

## Datubāze

MySQL (Laragon), DB `flappy`. Tabulas `seasons`, `players`, `scores`, `personal_access_tokens` izveido Laravel migrācijas.

Sezonu maiņa:

```
php artisan tinker
>>> App\Models\Season::whereNull('ends_at')->update(['ends_at' => now()]);
>>> App\Models\Season::create(['name' => 'Sezona 3', 'starts_at' => now()]);
```
