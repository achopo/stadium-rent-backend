# Stadium Management API

A Laravel-based REST API for managing stadiums, owners, rents, and financial tracking.

## Requirements

- PHP 8.1+
- Composer
- MySQL/MariaDB
- Node.js (for frontend assets)

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/AjroudiRida/stadium-management.git
cd stadium-management
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure database

Edit `.env` file and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stadium_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Run migrations and seed data

```bash
php artisan migrate
php artisan db:seed
```

### 6. Start the server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

---

## API Endpoints

**Base URL:** `http://localhost:8000/api/v1`

### Stadiums

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/stadiums` | List all stadiums (paginated) |
| GET | `/stadiums/{id}` | Get single stadium |
| POST | `/stadiums` | Create stadium |
| PUT | `/stadiums/{id}` | Update stadium |
| DELETE | `/stadiums/{id}` | Delete stadium |

### Other Resources

| Resource | Endpoint |
|----------|----------|
| Owners | `/owners` |
| Rents | `/rents` |
| Users | `/users` |
| Owner Earnings | `/owner-earnings` |
| Owner Expenses | `/owner-expenses` |

---

## Filtering

The API supports advanced query filtering on stadiums.

### Supported Operators

| Operator | Meaning |
|----------|---------|
| `eq` | Equal to |
| `gt` | Greater than |
| `gte` | Greater than or equal |
| `lt` | Less than |
| `lte` | Less than or equal |
| `ne` | Not equal |
| `like` | Contains (partial match) |

### Examples

```bash
# Get all stadiums
GET /api/v1/stadiums

# Filter by price greater than 30000
GET /api/v1/stadiums?pricePerHour[gt]=30000

# Filter by price range (between 30000 and 40000)
GET /api/v1/stadiums?pricePerHour[gt]=30000&pricePerHour[lt]=40000

# Filter by surface type
GET /api/v1/stadiums?surfaceType[eq]=grass

# Search by name
GET /api/v1/stadiums?name[like]=Olympic

# Filter by number of players
GET /api/v1/stadiums?numberPlayers[gte]=10
```

---

## Response Format

All responses are in JSON format with pagination:

```json
{
  "data": [...],
  "links": {
    "first": "...",
    "last": "...",
    "prev": null,
    "next": "..."
  },
  "meta": {
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 19
  }
}
```

---

## License

This project is open-source software.
