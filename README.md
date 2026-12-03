# SRETMI — Portfolio API & Admin (`api.sretmi.com`)

Backend API, Filament v5 admin panel, Hybrid CV & Gemini ATS Studio, and privacy-first analytics service powered by **Laravel 13**, **PHP 8.5**, **FrankenPHP**, and **SQLite**.

- **Frontend Repo:** [Sretmi/sretmi-frontend](https://github.com/Sretmi/sretmi-frontend)
- **Live Site:** [https://sretmi.com](https://sretmi.com)

## Key Features

- **Filament v5 Admin Panel:** Manage bilingual (`EN` / `TR`) projects, work/education experience, site settings, and contact inbox.
- **Hybrid CV & Gemini ATS Studio (Admin-Only):**
  - Mode 1: Upload and publish the general portfolio PDF CV.
  - Mode 2: Prefill job-tailored drafts from the active PDF via Gemini API and download tailored ATS-friendly PDFs (`dompdf`) without modifying the public site CV.
  - Automatic Gemini fallback chain (`gemini-3.8-flash` -> `gemini-3.7-flash` -> `gemini-3.6-flash` -> `gemini-3.5-flash-lite`) for resilient ATS scoring.
- **Privacy-First Analytics:** Cookie-free visit and CV download tracking with daily salted SHA-256 visitor hashing, bot filtering, and 24-hour hourly Filament dashboard charts.
- **Hardened Contact Endpoint:** Rate limiting, server-side Cloudflare Turnstile verification, SQLite persistence, and Discord Webhook notifications.

## Architecture & Security

```mermaid
flowchart LR
    Client["sretmi.com / Admin Browser"] -->|HTTPS| Tunnel["Cloudflare Tunnel (api.sretmi.com)"]
    Tunnel -->|"Outbound Only"| EC2["AWS EC2 t4g.small (ARM64, Ubuntu 26.04, 0 Inbound Ports)"]
    subgraph EC2["EC2 Host (Zero SSH, AWS SSM Managed)"]
        CFD["cloudflared Container"] -->|"http://app:8000"| APP["FrankenPHP Container (PHP 8.5 + Laravel 13)"]
        APP --> DATA["EBS Persistent /srv/sretmi/data/database.sqlite"]
        APP --> MEDIA["EBS Persistent /srv/sretmi/storage/app/public"]
        TIMER["systemd Daily Backup Timer"] -->|"sqlite3 .backup + tar.gz"| S3["Private S3 Backup Bucket (30d Lifecycle)"]
    end
    GHA["GitHub Actions (OIDC)"] -->|"AWS SSM SendCommand + /up Health Check + Auto Rollback"| EC2
```

## REST API Endpoints

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `GET` | `/up` | Health check endpoint |
| `GET` | `/api/site?lang=en\|tr` | Localized site profile, skills, experiences, and featured projects |
| `GET` | `/api/projects?lang=en\|tr` | Published projects list |
| `GET` | `/api/projects/{slug}?lang=en\|tr` | Full project detail (`Markdown` content) |
| `POST` | `/api/contact` | Rate-limited, Turnstile-verified contact submission |
| `POST` | `/api/events` | Privacy-first page view and CV download event beacon |

## Local Development

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app php artisan migrate
docker compose exec app php artisan make:filament-user
```

## Production Operations

- **Zero Inbound Ports:** EC2 Security Group has `0` inbound rules; SSH (22) is closed.
- **Keyless OIDC CI/CD:** Pushes to `main` assume a scoped IAM role via GitHub OIDC and deploy via AWS SSM with commit-SHA tagged Docker images, `/up` health checks, and automatic rollback to the previous working image on failure.
- **Automated Backups:** Daily `systemd` timer runs `scripts/backup.sh` (`sqlite3 .backup` + `PRAGMA integrity_check` + `storage/app/public` archive) to a private S3 bucket with 30-day lifecycle expiration.
