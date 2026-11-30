# Data Dictionary

| Table | Important fields | Purpose |
| --- | --- | --- |
| `users` | `name`, `email`, `role`, `company_name` | Admin, operator and customer accounts. |
| `api_tokens` | `user_id`, `name`, `token_hash`, `last_used_at`, `expires_at` | Revocable API bearer credentials; plaintext tokens are never persisted. |
| `carriers` | `code`, `name`, `mode`, `tracking_url_template`, `is_active` | Logistics providers and supported transport modes. |
| `locations` | `code`, `city`, `country_code`, `latitude`, `longitude`, `timezone` | Origin/destination hubs and map coordinates. |
| `scenario_configs` | `scenario_key`, `route_code`, `delay_threshold_hours`, `primary_exception`, `target_kpi` | Route-specific operating rules; seeded thresholds are 12, 18 and 24 hours. |
| `shipments` | `shipment_number`, foreign keys, `status`, `expected_arrival`, `current_eta`, `is_delayed`, `delay_hours`, `delay_severity` | Current consignment state, ETA and delay indicators. |
| `shipment_items` | `shipment_id`, `item_description`, `quantity`, `weight_kg`, `volume_cbm`, `hs_code` | Cargo manifest lines. |
| `tracking_events` | `shipment_id`, `event_type`, `status_applied`, `event_time`, coordinates, `source` | Append-only shipment timeline and position observations. |
| `shipment_exceptions` | `shipment_id`, `exception_type`, `severity`, `status`, `root_cause`, resolution fields | Operational exceptions and resolution trail. |
| `notifications` | `user_id`, `shipment_id`, `title`, `message`, `is_read` | In-app shipment and exception updates. |
| `audit_logs` | `user_id`, `action`, auditable reference, old/new values, request metadata | Administrative and operational activity history. |
| `sessions`, `cache`, `jobs` | Framework-managed records | Laravel session, cache and queue infrastructure tables. |

## Enumerations

- Shipment status: `CREATED`, `BOOKED`, `PICKED_UP`, `IN_TRANSIT`, `DELIVERED`.
- Delay severity: `NONE`, `LOW`, `MEDIUM`, `HIGH`.
- Exception type: `CUSTOMS_HOLD`, `WEATHER_DELAY`, `PORT_CONGESTION`, `DAMAGED`, `MISROUTED`, `DOCUMENTATION_ISSUE`.
- Exception status: `OPEN`, `INVESTIGATING`, `RESOLVED`.
- Roles: `admin`, `operator`, `customer`.
