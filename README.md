# Shopify Product Sync

A minimal, production-grade Laravel 12 + Nuxt 3 application that syncs products from the Shopify Admin GraphQL API.

> For a detailed architecture walkthrough (in Spanish), see [ARCHITECTURE.md](./ARCHITECTURE.md)

## Project Structure

```
shopify-challenge/
├── docker-compose.yml
├── ARCHITECTURE.md           ← Detailed architecture doc (ES)
├── backend/                  ← Laravel 12 + Lighthouse GraphQL
│   └── app/
│       ├── Domain/Product/           # Model + Repository interface
│       ├── Application/Product/      # ProductSyncService
│       ├── Infrastructure/           # Shopify HTTP client, Eloquent repo
│       └── GraphQL/                  # Thin resolvers
└── frontend/                 ← Nuxt 3 (Dark theme dashboard)
    ├── composables/useGraphql.ts     # Generic typed GraphQL client
    ├── components/
    │   ├── SyncButton.vue            # Triggers sync mutation
    │   └── ProductList.vue           # Displays product table
    ├── types/product.ts              # TypeScript interfaces
    └── pages/index.vue               # Dashboard page
```

## Architecture

```
  Frontend (Nuxt 3)                    Backend (Laravel 12)                  Shopify
┌────────────────────┐              ┌──────────────────────┐           ┌──────────────┐
│                    │  POST /graphql│                      │  GraphQL  │              │
│  useGraphql()  ────┼──────────────►  Lighthouse Router   ├──────────►  Admin API    │
│                    │              │       │               │           │              │
│  SyncButton.vue    │              │  ┌────▼─────────┐    │           └──────────────┘
│  ProductList.vue   │  JSON response│  │ Thin Resolver │    │
│                    │◄──────────────┤  └────┬─────────┘    │
└────────────────────┘              │  ┌────▼─────────┐    │
                                    │  │ SyncService   │    │
                                    │  └────┬─────────┘    │
                                    │  ┌────▼─────────┐    │
                                    │  │ Repository    │──► SQLite
                                    │  └──────────────┘    │
                                    └──────────────────────┘
```

## Quick Start (Docker)

```bash
cp backend/.env.example backend/.env
# Edit backend/.env → set SHOPIFY_STORE_DOMAIN and SHOPIFY_ACCESS_TOKEN

docker compose up --build
```

Backend on `http://localhost:8000` | Frontend on `http://localhost:3000`

### Docker Commands

```bash
docker compose up --build       # Build and start
docker compose up --build -d    # Build and start (background)
docker compose down             # Stop all
docker compose logs -f          # Tail logs
```

## Manual Setup

### Backend

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Add your Shopify credentials to `backend/.env`:

```
SHOPIFY_STORE_DOMAIN=your-store.myshopify.com
SHOPIFY_ACCESS_TOKEN=shpat_xxxxxxxxxxxxx
```

### Frontend

```bash
cd frontend
npm install
npm run dev
```

Open `http://localhost:3000` — click "Sync now" to fetch products from Shopify.

## Running Tests

```bash
cd backend
php artisan test
```

All tests run against an in-memory SQLite database with `Http::fake()` for Shopify API calls.

### Test Coverage

| File | Type | Tests | What it covers |
|------|------|-------|----------------|
| `ShopifyClientTest` | Unit | 3 | HTTP client, query shape, error handling |
| `ProductSyncServiceTest` | Unit | 3 | Orchestration logic with mocked dependencies |
| `SyncProductsMutationTest` | Feature | 2 | Full mutation flow + DB assertions + upsert |
| `ProductsQueryTest` | Feature | 2 | Query returns seeded products + empty state |

**Total: 10 tests, 28 assertions**

## Design Decisions

### Backend
- **Clean Architecture**: Domain, Application, Infrastructure layers with dependency inversion via interfaces
- **Thin GraphQL Resolvers**: Resolvers only delegate to injected services — no business logic
- **Interface-Driven DI**: `ShopifyClientInterface` and `ProductRepositoryInterface` bound in `AppServiceProvider`, making the system easy to test and swap implementations
- **SQLite**: Zero-config for local development; swap to MySQL/Postgres by changing `DB_CONNECTION`
- **Pest Tests**: Unit tests mock interfaces; feature tests use `Http::fake()` + Lighthouse's `MakesGraphQLRequests`

### Frontend
- **Composable pattern**: `useGraphql<T>()` provides a typed, reusable GraphQL client with reactive `data`, `loading`, `error` state
- **Component communication**: `SyncButton` emits `synced` event → page calls `ProductList.refresh()` via template ref
- **No external UI library**: Pure scoped CSS with CSS variables for the entire dark theme — zero dependencies beyond Nuxt
- **UX states**: Every component handles loading (skeleton), error, empty, and success states
- **Dark theme**: Obsidian base with emerald accent, JetBrains Mono for data, Outfit for headings

### Infrastructure
- **Docker**: Lightweight — PHP CLI server + Node, no nginx/redis overhead
- **Monorepo**: Single repo with `backend/` and `frontend/` for easy setup and review

## Intentionally Excluded

- **OAuth / Shopify App auth**: This is a sync tool, not a Shopify embedded app
- **Pagination / Cursor-based fetching**: Fetches first 20 products for demo simplicity
- **Webhooks**: No real-time sync — manual trigger via mutation
- **Queue / Background jobs**: Sync is synchronous for simplicity

## GraphQL API

**Endpoint**: `POST http://localhost:8000/graphql`

### Query: Get Products

```graphql
{
  products {
    id
    shopify_id
    title
    description
    price
  }
}
```

### Mutation: Sync Products

```graphql
mutation {
  syncProducts {
    count
    message
  }
}
```

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend Framework | Laravel 12 |
| GraphQL Server | Lighthouse v6 |
| Database | SQLite |
| Testing | Pest v3 + Mockery |
| Frontend Framework | Nuxt 3 |
| Language | TypeScript |
| Containerization | Docker Compose |
