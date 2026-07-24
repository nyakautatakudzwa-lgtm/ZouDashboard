# University Cybersecurity Dashboard — Backend Specification & Architecture

Production-grade backend architecture and data aggregation engine for the **University Cybersecurity Dashboard**.

This system ingests data from **Wazuh (SIEM/Vulnerability Detector)**, **Sophos Central (Endpoint/Firewall)**, and **Microsoft Graph (Azure AD / M365 Defender)**, normalizes it into PostgreSQL, caches aggregated widgets in Redis (1–30 min TTL), and exposes 16 REST API endpoints under `/api/v1/` for consumption by the frontend.

---

## 🏗 System Architecture

```
                                  SOURCE SYSTEMS
        ┌──────────────────┐   ┌───────────────────┐   ┌──────────────────────┐
        │    Wazuh API     │   │  Sophos Central   │   │  MS Graph / Defender │
        │ (Alerts/Agents)  │   │ (Endpoints/FW)    │   │ (Sign-ins/M365/Users)│
        └────────┬─────────┘   └─────────┬─────────┘   └──────────┬───────────┘
                 │                       │                        │
  ───────────────┼───────────────────────┼────────────────────────┼───────────────
                 ▼                       ▼                        ▼
      ┌────────────────────┐  ┌────────────────────┐   ┌────────────────────┐
      │   wazuh-service    │  │   sophos-service   │   │   graph-service    │
      │  FastAPI (8001)    │  │  FastAPI (8002)    │   │  FastAPI (8003)    │
      └──────────┬─────────┘  └──────────┬─────────┘   └──────────┬─────────┘
                 │                       │                        │
  ───────────────┼───────────────────────┼────────────────────────┼───────────────
                 └───────────────────┬───┴────────────────────────┘
                                     ▼
                            ┌────────────────┐
                            │   PostgreSQL   │
                            │ Raw/Norm/Agg   │
                            └───────┬────────┘
                                    │
                                    ▼
                        ┌───────────────────────┐   ┌───────────────┐
                        │    Laravel Backend    │◄─►│  Redis Cache  │
                        │ Aggregation Engine    │   │ (1-30m TTL)   │
                        └───────────┬───────────┘   └───────────────┘
                                    │
                                    ▼
                      16 REST API Endpoints (/api/v1/*)
```

---

## ⚡ Key Features

- **FastAPI Data Ingestors (`ingestion/`)**: Stateless containerized microservices running cron-like schedules for alerts (1-2 min), endpoints/sign-ins (5-30 min), and users (6 hrs). Supports live API clients + mock data mode out of the box.
- **PostgreSQL Database Schema (`database/migrations/`)**:
  - **Raw Tables**: `raw_wazuh_alerts`, `raw_sophos_events`, `raw_graph_logs` (90-day retention).
  - **Normalized Tables**: `alerts`, `endpoints`, `firewall_events`, `signin_logs`, `email_threats`, `vulnerabilities`, `patches`, `assets`, `risk_registers`, `bcdr_tests`, `awareness_trainings`, `framework_mappings`.
  - **Aggregated Tables**: `daily_kpi_snapshots`, `soc_metrics_hourly`.
- **Master Security Aggregator (`app/Services/DashboardService.php`)**: Calculates a weighted **Security Score (0-100)**, Mean Time to Detect/Respond (MTTD/MTTR), posture trendlines, and compliance framework mappings.
- **Redis Caching Layer (`app/Services/CacheService.php`)**: Wraps DB queries with 60s–1800s TTL for sub-second API performance.

---

## 🌐 Complete API Endpoint Catalog (`/api/v1/`)

| # | Endpoint | Description | Cache TTL |
|---|---|---|---|
| 1 | `GET /api/v1/overview` | Overall Security Score (0-100), risk level, active incidents, trend. | 3 mins |
| 2 | `GET /api/v1/threats` | Real-time threat feed (last 100 alerts) & event type breakdown. | 1 min |
| 2b| `GET /api/v1/threats/trend` | Hourly threat trend (24h) & top attacking IP heatmap. | 5 mins |
| 3 | `GET /api/v1/incidents` | Correlated security incidents, MTTR/MTTD, severity breakdown. | 2 mins |
| 4 | `GET /api/v1/vulnerabilities` | Vulnerability inventory by CVSS, aging, and remediation %. | 5 mins |
| 5 | `GET /api/v1/patch-management`| OS patch compliance %, missing updates, EOL software. | 5 mins |
| 6 | `GET /api/v1/endpoints` | Protected vs unprotected endpoints, AV/EDR, Disk Encryption compliance. | 5 mins |
| 7 | `GET /api/v1/network` | Firewall rules, blocked attacks, IDS/IPS actions, VPN usage. | 3 mins |
| 8 | `GET /api/v1/iam` | Azure AD sign-in failures, MFA adoption (Staff vs Student), lockouts. | 5 mins |
| 9 | `GET/POST/PUT/DELETE /api/v1/risk-register` | Risk Register CRUD, overdue treatments, accepted risks. | 2 mins |
| 10| `GET /api/v1/bcdr` | Backup success rate %, RTO/RPO achievement, DR test results. | 5 mins |
| 11| `GET /api/v1/awareness` | Security awareness training completion %, phishing click rate. | 5 mins |
| 12| `GET /api/v1/compliance` | ISO 27001, NIST CSF, CDPA control statuses and coverage %. | 5 mins |
| 13| `GET /api/v1/assets` | Asset inventory by type, critical systems, unsupported OS. | 5 mins |
| 14| `GET /api/v1/email-security` | M365 email security: Spam, Malware attachments, BEC attempts. | 3 mins |
| 15| `GET /api/v1/soc-metrics` | SOC metrics: Events collected, false positive %, alerts investigated. | 3 mins |
| 16| `GET /api/v1/executive-summary` | Executive KPI comparison (Target vs Current values across domains). | 5 mins |

---

## 🚀 Quickstart & Setup Guide

### 1. Ingestion Layer (FastAPI Microservices)

```bash
cd ingestion
docker-compose up -d
```
FastAPI services will run on:
- `wazuh-service`: http://localhost:8001 (`/health`, `/ingest/alerts`, `/ingest/agents`)
- `sophos-service`: http://localhost:8002 (`/health`, `/ingest/alerts`, `/ingest/endpoints`)
- `graph-service`: http://localhost:8003 (`/health`, `/ingest/signins`, `/ingest/email-threats`)

### 2. Laravel Backend Setup

```bash
# Install PHP dependencies
composer install

# Copy environment template & generate key
cp .env.example .env
php artisan key:generate

# Run PostgreSQL Database Migrations & Seeders
php artisan migrate:fresh --seed

# Start Laravel Server
php artisan serve
```

The API will be available at `http://localhost:8000/api/v1/overview`.

---

## 📑 OpenAPI (Swagger) Documentation

The full OpenAPI 3.0 specification is available at `docs/openapi.yaml`. You can import it into Postman or view it using Swagger UI.
