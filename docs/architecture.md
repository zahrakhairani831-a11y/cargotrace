# CargoTrace Architecture

## Request flow

```mermaid
flowchart LR
    Browser[Browser UI] --> Web[Laravel web routes]
    Client[Postman / API client] --> API[JSON API routes]
    Web --> Controllers[Controllers]
    API --> Token[Bearer token middleware]
    Token --> Controllers
    Controllers --> Policy[Role checks and ShipmentPolicy]
    Controllers --> Service[ShipmentService]
    Service --> DB[(MySQL / SQLite)]
    Controllers --> Nominatim[OpenStreetMap Nominatim]
    Browser --> Leaflet[Leaflet map]
    Leaflet --> Tiles[OSM / Esri / CARTO tiles]
```

The web UI uses Laravel session authentication. API clients authenticate through `POST /api/auth/login`; tokens are generated with a cryptographically secure random value, returned once, and stored only as SHA-256 hashes. The API middleware resolves the associated user for policies and records last use. Shipment status changes and exception events are handled by `ShipmentService` inside database transactions and append audit/tracking records.

## ERD

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : customer
    CARRIERS ||--o{ SHIPMENTS : transports
    LOCATIONS ||--o{ SHIPMENTS : origin
    LOCATIONS ||--o{ SHIPMENTS : destination
    SCENARIO_CONFIGS ||--o{ SHIPMENTS : evaluates
    SHIPMENTS ||--o{ SHIPMENT_ITEMS : contains
    SHIPMENTS ||--o{ TRACKING_EVENTS : records
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : raises
    SHIPMENTS ||--o{ NOTIFICATIONS : informs
    USERS ||--o{ API_TOKENS : authenticates
    USERS ||--o{ AUDIT_LOGS : performs
    USERS ||--o{ TRACKING_EVENTS : creates
    USERS ||--o{ NOTIFICATIONS : receives
```

Core entities are `users`, `carriers`, `locations`, `scenario_configs`, `shipments`, `shipment_items`, `tracking_events`, `shipment_exceptions`, `notifications`, `audit_logs`, and `api_tokens`. Database migrations define foreign keys, indexes and lifecycle enums. `shipments` uses soft deletes; tracking events and audit logs preserve an operational history.

## Deployment shape

Use one Laravel web application, a persistent MySQL database, HTTPS and Laravel's supported PHP runtime. The local SQLite database is for development/testing only; hosted filesystems can be ephemeral. Build Vite assets in the platform build step and apply schema migrations before the new release is served. No queues or scheduled jobs are required for the current demo features.
