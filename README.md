# Mini CRM

A mini CRM for collecting and processing support tickets from any website via an embeddable widget.

**Stack:** Laravel 12, PHP 8.4, MySQL 8, Nginx, Docker Compose

---

## Quick Start (Docker)

```bash
# 1. Clone and enter the directory
git clone <repo-url> crm && cd crm

# 2. Copy environment file
cp .env.example .env

# 3. Edit .env — set DB credentials (must match docker-compose.yml):
#   DB_CONNECTION=mysql
#   DB_HOST=db
#   DB_PORT=3306
#   DB_DATABASE=crm
#   DB_USERNAME=crm_user
#   DB_PASSWORD=crm_pass

# 4. Build and start containers
docker compose up -d --build

# 5. Generate app key
docker compose exec app php artisan key:generate

# 6. Publish vendor migrations and run seeder
docker compose exec app php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
docker compose exec app php artisan vendor:publish --provider="Spatie\MediaLibrary\MediaLibraryServiceProvider" --tag="medialibrary-migrations"
docker compose exec app php artisan migrate --seed

# 7. Create storage symlink
docker compose exec app php artisan storage:link
```

App is now running at **http://localhost:8080**

---

## Test Credentials

| Role    | Email               | Password |
|---------|---------------------|----------|
| Admin   | admin@crm.test      | password |
| Manager | manager@crm.test    | password |

---

## URLs

| URL                                  | Description                          |
|--------------------------------------|--------------------------------------|
| `GET /widget`                        | Embeddable feedback form             |
| `GET /admin/login`                   | Admin panel login                    |
| `GET /admin/tickets`                 | Ticket list with filters             |
| `GET /admin/tickets/{id}`            | Ticket detail + file downloads       |
| `PATCH /admin/tickets/{id}/status`   | Change ticket status                 |
| `POST /api/tickets`                  | Create ticket (REST API)             |
| `GET /api/tickets/statistics`        | Ticket statistics (daily/weekly/monthly) |

---

## Embedding the Widget

```html
<iframe
  src="https://your-domain.com/widget"
  width="520"
  height="700"
  frameborder="0"
  style="border:none;border-radius:12px"
></iframe>
```

---

## API Examples

### Create a ticket

```bash
curl -X POST http://localhost:8080/api/tickets \
  -H "Accept: application/json" \
  -F "name=John Doe" \
  -F "phone=+79001234567" \
  -F "email=john@example.com" \
  -F "subject=Need help with my order" \
  -F "text=I placed an order 3 days ago..." \
  -F "files[]=@/path/to/screenshot.png"
```

**Response 201:**
```json
{
  "data": {
    "id": 1,
    "subject": "Need help with my order",
    "status": "new",
    "answered_at": null,
    "created_at": "2026-02-20T10:00:00+00:00",
    "customer": {
      "id": 1,
      "name": "John Doe",
      "phone": "+79001234567",
      "email": "john@example.com"
    },
    "files": []
  }
}
```

### Get statistics

```bash
curl http://localhost:8080/api/tickets/statistics \
  -H "Accept: application/json"
```

**Response 200:**
```json
{
  "data": {
    "daily": 3,
    "weekly": 17,
    "monthly": 58
  }
}
```

---

## Running Tests

```bash
docker compose exec app php artisan test
```

---

## Seeded Test Data

After `php artisan migrate --seed`:
- **2 users**: admin + manager (credentials above)
- **11 customers** with random names, E.164 phones, emails
- **~30–57 tickets** spread across statuses (new / in_progress / processed)
- **2 recent tickets** for today and this week (for statistics demo)

---

## Full API Documentation

See [`swagger.yaml`](./swagger.yaml) — open with [Swagger Editor](https://editor.swagger.io/) or import into Postman.

---

## Architecture Notes

See [`ARCHITECTURE.md`](./ARCHITECTURE.md) for design decisions.
