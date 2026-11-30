# UAS Delivery Checklist

## Feature coverage

- [x] Shipment lifecycle and terminal delivery state.
- [x] Tracking timeline, route map, ETA and scenario-based delay thresholds.
- [x] Role checks and customer shipment isolation.
- [x] JSON API for auth, shipments, tracking, carriers, locations and exceptions.
- [x] External geocoding through OpenStreetMap Nominatim.
- [x] Data-driven dashboard, filterable/sortable server-paginated shipments.
- [x] Admin can create, edit, deactivate and safely delete route scenario configuration.
- [x] Leaflet with OpenStreetMap, Esri and CARTO tile attribution.
- [x] Automated feature tests and Postman collection.
- [x] README, architecture/ERD and data dictionary.

## Test evidence

- PHPUnit: 26 tests passed, 75 assertions passed (SQLite in-memory, on 30 Nov 2026).
- Vite production asset build completed successfully.
- Laravel API and scenario management routes resolve; Postman collection parses as valid JSON.

## Deployment checklist

- [x] Connect the GitHub `main` branch to the Railway service and deploy the application.
- [x] Publish the application at <https://cargotrace-production-72c5216d.up.railway.app/login> and verify that the HTTPS sign-in page loads.
- [x] Seed synthetic academic demo accounts and shipment data for the role-based demonstration.
- [ ] Verify GitHub repository visibility is public for the lecturer.
- [ ] Verify the Railway production database is persistent and records survive a redeploy.
- [ ] Smoke-test each role's dashboard and permissions, map tiles, and API authentication against the deployed URL; save evidence for submission.
- [ ] Before using real operational data, replace public demo accounts, remove shared credentials, and configure a persistent production database.

## Known operational limits

- Map vessel paths/telemetry are seeded simulation data; they are not physical GPS feeds.
- Nominatim is a community service with usage limits; use its attribution and keep lookup volume low.
- The application does not process payments, use machine learning, or use microservices; those are outside the assigned scope.
- The Railway demo is online, but database persistence and complete production smoke checks still need verification.
- Demo accounts and seeded shipment records are public synthetic academic data, not production credentials or operational records.
