<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## BangunSewa

Laravel application for the BangunSewa building-tool rental catalog. The home page lists tools and supports searching by keyword or category.

### Local setup (Laragon)

1. Start MySQL from Laragon.
2. Create a MySQL database named `bangun_sewa` (or update `DB_DATABASE` in `.env`). The default `.env` values use `127.0.0.1:3306`, user `root`, and an empty password; change them if your MySQL credentials differ.
<<<<<<< HEAD
3. From this directory, install dependencies and prepare `.env`:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
=======
3. From this directory, run:

   ```bash
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db
   php artisan migrate --seed
   php artisan serve
   ```

4. Open `http://127.0.0.1:8000`.

The migrations create `categories`, `tools`, and `rental_requests`. The seeder inserts four categories and six sample tools for the catalog. The Eloquent models are `Category`, `Tool`, and `RentalRequest`; the `/` route uses `ToolController@index` and renders `resources/views/tools/index.blade.php`.

<<<<<<< HEAD
### Week 11: JWT login and protected Program API

The API signs JWTs with `JWT_SECRET`, or with Laravel's `APP_KEY` when `JWT_SECRET` is not set. `JWT_TTL` sets token lifetime in minutes (default `60`). Generate `APP_KEY` as part of setup and keep it secret. Create a local demo user after migrations:

```bash
php artisan tinker --execute="App\Models\User::updateOrCreate(['email' => 'user@example.com'], ['name' => 'Demo User', 'password' => 'password']);"
```

Do not use the example account or a shared development key in production.

Changed and added files:

- `app/Services/JwtTokenService.php` (new): issues and validates HS256 tokens.
- `app/Http/Controllers/AuthController.php` (new): validates credentials and returns a token.
- `app/Http/Middleware/AuthenticateWithJwt.php` (new): protects Program API routes.
- `config/jwt.php` (new), `app/Http/Kernel.php`, and `.env.example`: JWT configuration and middleware registration.
- `routes/api.php` and `app/Http/Controllers/ProgramController.php`: login, protected routes, and the requested `data` response format.
- `tests/Feature/JwtAuthenticationTest.php` (new), `tests/Feature/ProgramApiTest.php`, and `tests/Feature/ProgramValidationTest.php`: authentication and API tests.
- `README.md`: this setup and demo guide.

#### Demo flow

Base URL: `http://127.0.0.1:8000`. Set `Accept: application/json` on requests.

**01 Login** — `POST /api/login`, JSON body:

```json
{"email":"user@example.com","password":"password"}
```

**02 JWT** — expect `200 OK`; copy `access_token` from the response:

```json
{"access_token":"<jwt_token>","token_type":"bearer"}
```

**03 Protected API** — call `GET /api/programs` with `Authorization: Bearer <jwt_token>`.

**04 Valid Token** — expect `200 OK`, with programs inside `data`:

```json
{"data":[]}
```

**05 No Token** — call `GET /api/programs` without the Authorization header. Expect `401 Unauthorized`:

```json
{"message":"Unauthenticated."}
```

**06 Invalid Token** — call `GET /api/programs` with `Authorization: Bearer invalid-token`. Expect `401 Unauthorized`:

```json
{"message":"Token is invalid."}
```

#### Postman or Insomnia

Create these requests against the base URL:

1. `POST /api/login`, body type **JSON**, with the demo credentials above. Confirm `200 OK` and copy `access_token`.
2. `GET /api/programs`, add header `Authorization` with value `Bearer <copied-token>`. Confirm `200 OK` and a `data` array.
3. Repeat `GET /api/programs` after removing the Authorization header. Confirm `401` and `{"message":"Unauthenticated."}`.
4. Repeat with `Authorization: Bearer invalid-token`. Confirm `401` and `{"message":"Token is invalid."}`.

#### cURL

Run login first, then replace `<jwt_token>` with the returned `access_token`:

```powershell
curl.exe -i -X POST http://127.0.0.1:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d '{"email":"user@example.com","password":"password"}'
curl.exe -i http://127.0.0.1:8000/api/programs -H "Accept: application/json" -H "Authorization: Bearer <jwt_token>"
curl.exe -i http://127.0.0.1:8000/api/programs -H "Accept: application/json"
curl.exe -i http://127.0.0.1:8000/api/programs -H "Accept: application/json" -H "Authorization: Bearer invalid-token"
```

The feature tests use `RefreshDatabase`. Before running them, point `.env.testing` at a separate test database (for example, create `bangun_sewa_test` and set `DB_DATABASE=bangun_sewa_test`) so test migrations do not touch your development data. Then run `php artisan test` from this directory.
=======
### API login

Send a `POST` request to `/api/login` with JSON credentials:

```json
{
  "email": "user@example.com",
  "password": "password"
}
```

Successful requests return a signed HS256 JWT in `access_token` and `token_type: "bearer"`. The token expires after one hour and is signed with the Laravel `APP_KEY`. Invalid credentials return `401`; invalid request fields return `422`.
>>>>>>> 13077196765bf03b40668c14a8b116fe7686c6db

The `/api/programs` endpoints require the login token. In your API client, set Authorization to **Bearer Token** and paste the `access_token` value from the login response. Missing, invalid, or expired tokens return `401 Unauthorized`.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
