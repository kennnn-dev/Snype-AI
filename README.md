# Synapse AI

A full-stack AI chatbot UI with a Laravel backend, Vue 3 frontend, and Dockerized local development.

## Tech Stack

- Frontend: Vue 3 + Vite
- Backend: Laravel (PHP)
- Database: MySQL 8
- Web server / proxy: Nginx
- Containers: Docker + Docker Compose

## Services (Docker)

- `backend` (Laravel PHP-FPM) on port `8091:9000`
- `frontend` (Vite dev server) on port `5175:5175`
- `nginx` (reverse proxy) on port `8090:80`
- `mysql` on port `3306:3306`

## Local Development

```bash
# build and run containers

docker compose up -d --build
```

## Notes

- Laravel config lives in `backend/`
- Vue app lives in `frontend/`
- Nginx config lives in `nginx/`
