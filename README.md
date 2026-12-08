# CargoTrace

CargoTrace is a Laravel shipment visibility and operations control tower for international cargo. It demonstrates shipment lifecycle management, tracking history, delay and exception monitoring, role-based access, operational dashboards, a Leaflet map, and a JSON REST API.

## Assignment overview

CargoTrace is an **individual final project (UAS) for Web Programming 2**. The assignment is to design and build a web-based information system for cargo transportation and shipment monitoring. The project presents a centralized control tower where users can manage shipments, follow their progress, review delays and exceptions, and view operational data in one place.

The system demonstrates these assignment objectives:

- Model cargo operations with related customers, carriers, locations, shipments, tracking events, and exceptions.
- Support the shipment lifecycle and keep a history of status changes.
- Give administrators, logistics operators, and customers access to the functions and shipment data relevant to their roles.
- Present operational status through a dashboard, reports, and an interactive route map.
- Provide a JSON REST API for common authentication and cargo-management workflows.

| Assignment area | CargoTrace implementation |
| --- | --- |
| Shipment operations | Create and manage shipments, routes, carriers, and locations. |
| Shipment visibility | Review tracking history, estimated arrival, and simulated vessel positions on a map. |
| Operational control | Monitor delay thresholds, report exceptions, and record their resolution. |
| User roles | Admin manages system data, Operator handles logistics work, and Customer sees their own shipments. |
| Application integration | Use authenticated REST API endpoints and the included Postman collection. |

Tracking positions and telemetry are simulated project data; the application is an academic demonstration and does not connect to physical GPS devices or live carrier systems.

## Requirements

- PHP 8.3+, Composer, Node.js and npm
- SQLite for local development, or MySQL for a shared deployment database

## Local setup

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`. Demo accounts created by the seeder:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@cargotrace.com` | `CargoTrack#2026!` |
| Operator | `operator@cargotrace.com` | `CargoTrack#2026!` |
| Customer | `budi@globalindotech.com` | `CargoTrack#2026!` |

The public academic demo also uses these seeded accounts. Enter the email for the role you want to try and the shared demo password manually. These shared credentials and all seeded shipment records are for demonstration only. Do not enter personal or real business data, reuse these passwords, or use this setup for real cargo operations.

## Roles

- **Admin:** manage operational records and users, view audit logs, and remove records.
- **Operator:** register shipments, update lifecycle status and tracking events, and report or resolve exceptions.
- **Customer:** view their own shipments, tracking history, dashboard, map and reports.

## Main capabilities

- Lifecycle: `CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED`; invalid transitions are rejected and delivery is terminal.
- ETA and delay severity are calculated from each route scenario's threshold. Demo scenarios use 12, 18 and 24 hours.
- Operational exceptions create tracking history and customer notifications.
- Dashboard and reports use database records; shipment listings support filters, sorting and server-side pagination.
- Global map uses Leaflet with OpenStreetMap, Esri imagery and CARTO attribution. Search can find shipments locally or geocode a place through OpenStreetMap Nominatim.
- Payments, physical GPS hardware, machine learning and microservices are outside this project's scope.

## REST API

Base path: `/api`. All endpoints except `POST /auth/login` require `Authorization: Bearer <token>` and return JSON. Login returns the plain token once; only its SHA-256 hash is stored. Revoke it using `POST /auth/logout`.

| Method | Endpoint | Access |
| --- | --- | --- |
| POST | `/auth/login` | Public, rate limited |
| GET, POST | `/auth/me`, `/auth/logout` | Authenticated |
| GET, POST, GET id, PUT id, DELETE id | `/shipments` | Read is tenant scoped; writes require Admin/Operator; delete Admin |
| GET | `/shipments/{id}/tracking` | Authenticated, tenant scoped |
| POST | `/shipments/{id}/transition` | Admin/Operator |
| GET, POST, GET id, PUT id, DELETE id | `/carriers` | Read authenticated; writes Admin/Operator; delete Admin |
| GET, POST, GET id, PUT id, DELETE id | `/locations` | Read authenticated; writes Admin/Operator; delete Admin |
| GET, POST, GET id, PUT id, DELETE id | `/exceptions` | Read tenant scoped; writes Admin/Operator; delete Admin |
| POST | `/exceptions/{id}/resolve` | Admin/Operator |
| GET | `/geocode?q=Jakarta` | Authenticated; proxies Nominatim, rate limited |

Shipment list filters: `search`, `status`, `carrier_id`, `origin_id`, `destination_id`, `from`, `to`, `delayed`, `sort`, `direction`, `per_page`. Allowed sort fields are `created_at`, `shipment_number`, `status`, `current_eta`, and `expected_arrival`; page size is capped at 100. Validation errors return 422, missing/invalid token 401, insufficient role 403, and inaccessible customer shipment 404.

Import [`postman/CargoTrace.postman_collection.json`](postman/CargoTrace.postman_collection.json) into Postman. Set `base_url` to the local or deployed address. Run **Login** first; its test script saves the token for the collection.

## Project documentation

- [Architecture and ERD](docs/architecture.md)
- [Data dictionary](docs/data-dictionary.md)
- [UAS brief checklist](docs/uas-checklist.md)

## Tests

```bash
php artisan test --compact
```

Feature tests cover authentication, tenant isolation, lifecycle transitions, role restrictions, exception handling, dashboard access and API behavior.

## Online demo

The application is deployed on Railway and opens at the sign-in page:

- **Live URL:** <https://cargotrace-uas-production-7fbecd8a.up.railway.app/login>
- **Admin:** `admin@cargotrace.com`
- **Operator:** `operator@cargotrace.com`
- **Customer:** `budi@globalindotech.com`
- **Demo password:** `CargoTrack#2026!` for each account

Enter one of the demo email addresses and the shared password, then select **Masuk ke Sistem**. After signing in, the application opens the dashboard and the menus allowed for that role. The demo uses synthetic academic data and shared public credentials; it is not a secure production account system.

## Deployment (Railway)

The Railway service is connected to this GitHub repository's `main` branch. Pushing a commit to `main` triggers a Railway deployment. The deployed app uses HTTPS and the configured production environment variables; do not commit `.env`, `APP_KEY`, database passwords, or other secrets.

For a fresh deployment, configure `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL`, and database connection variables in Railway. Build the frontend assets with `npm run build` and apply schema changes with `php artisan migrate --force` as part of the deployment process. Seed demo data only when initializing or intentionally resetting an academic demo environment:

```bash
php artisan db:seed --force
```

The public demo currently contains the shared accounts above, so use only synthetic data. Confirm that the production database is persistent and that records survive a redeploy before relying on it for ongoing use. For a real production service, provision a persistent database, replace the public demo accounts with securely created accounts, and remove the public demo credentials.

See the [UAS delivery checklist](docs/uas-checklist.md) for the feature, testing, and deployment status.
