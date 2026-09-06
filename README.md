# ITCS333 — Assignment 8 (OPTIONAL): Laravel REST API

Build a **Laravel REST API** for an `items` resource: migration, Eloquent model, validation, and JSON responses — the Laravel way (the modern equivalent of what you built in vanilla PHP in A5).

> Optional assignment: a passing A8 can **replace your lowest core-assignment grade** (see course README).

## Learning outcomes
CILO 4 — MVC, routing, Eloquent ORM, migrations, request validation, JSON APIs.

## API contract (`/api/items`)
| Method | Endpoint | Success | Error |
|---|---|---|---|
| GET | `/api/items` | 200 JSON `{"data": [...]}` | — |
| POST | `/api/items` | 201 created | 422 validation |
| GET | `/api/items/{id}` | 200 item | 404 |
| PUT | `/api/items/{id}` | 200 updated | 404 / 422 |
| DELETE | `/api/items/{id}` | 200 | 404 |

`name`: required string · `price`: required numeric ≥ 0 · `stock`: integer ≥ 0.

## What you implement
- `database/migrations/2025_01_01_000000_create_items_table.php` — the `items` table (`id`, `name`, `price`, `stock`, timestamps).
- `app/Models/Item.php` — `$fillable` for mass assignment.
- `app/Http/Controllers/ItemController.php` — the 5 REST actions.
- `database/seeders/ItemSeeder.php` — at least 5 items.
- `routes/api.php` — already wired (`Route::apiResource('items', ItemController::class)`).

## Rubric (100 points)
| # | Check | Points |
|---|---|---|
| 1 | Migration creates `items` table with the specified columns | 15 |
| 2 | `GET /api/items` returns a JSON list | 15 |
| 3 | `POST` valid → 201; invalid → 422 | 25 |
| 4 | `GET/PUT/DELETE /api/items/{id}` correct status codes | 25 |
| 5 | Seeder populates ≥5 items | 10 |
| 6 | RESTful routing conventions (code review) | 10 |

## How to work
Fork → enable Actions → clone → `composer install` → implement → push → submit fork URL in Blackboard (Sunday 23:59, Week 14, +48h grace).

## Run the tests locally
```bash
composer install
cp .env.example .env && php artisan key:generate
./run_tests.sh    # = php artisan test (sqlite :memory:, RefreshDatabase)
```

## Rules
Individual assignment. Do not modify `tests/` or `.github/`. Official grading uses the instructor's pristine test copy.
