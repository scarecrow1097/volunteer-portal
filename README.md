# Volunteer Portal

A Laravel course project for browsing volunteer opportunities, viewing their details,
and submitting a demonstration registration form. This OS Lab adaptation packages
an existing Web Programming project in Docker and documents a Git/GitHub workflow.

**Current behavior:** registration displays the submitted fields with Laravel's
`dd()` helper; it does not save registrations or send email. Opportunity listings
come from a controller array. Database migrations are included and run at startup.

## Stack and requirements

* Laravel 10, PHP 8.3, Composer 2, SQLite, Blade, Bootstrap via CDN.
* Docker Desktop (running with Linux containers), or Docker Engine on Linux.
* Git for repository operations.
* Internet for the first build and for Bootstrap styling in the browser.
* No host PHP, Composer, Node.js, or MySQL is needed for the Docker route.

## Run with Docker

Open a terminal in the repository root (the directory containing `Dockerfile`
and `artisan`). After cloning your GitHub repository, change into that folder.

```sh
docker build -t volunteer-portal:1.0 .
docker run -d --name volunteer-portal -p 127.0.0.1:8000:8000 volunteer-portal:1.0
docker logs volunteer-portal
docker ps
```

Open http://localhost:8000. Wait for migrations and the server to finish starting.
The port mapping makes the application available on this computer only.
If port 8000 is busy, use `-p 127.0.0.1:8080:8000` and open http://localhost:8080.

The image installs dependencies from `composer.lock`. At first startup the script
copies `.env.example`, generates an application key, creates an empty SQLite file,
and applies migrations. `.env`, local databases, dependencies and Git metadata
are excluded from the build context. SQLite data and the generated key remain
when the same container is stopped/restarted, but are lost when it is removed.
This simple classroom setup uses Artisan's development server, not a production
web server. No database volume is configured.

## Check the application

```sh
docker exec volunteer-portal php artisan migrate:status
docker exec volunteer-portal php artisan route:list --path=opportunities
```

1. Open `/`, `/about`, `/contact`, and `/opportunities`.
2. Open `/opportunities/2`; check the Food Parcel Packing details.
3. Open `/opportunities/2/register`, enter a test name and email, and submit.
4. Check the displayed `submitted_fields` and `email_received` values.
5. Confirm migrations show `Ran`. These are manual smoke checks, not proof that
   a full automated test suite has passed.

## Stop, restart, and remove

```sh
docker stop volunteer-portal
docker start volunteer-portal
```

To remove the container after stopping it:

```sh
docker rm volunteer-portal
```

To remove the image once no containers use it:

```sh
docker image rm volunteer-portal:1.0
```

After changing source files, rebuild the image and recreate the container to see
those changes. Container removal deletes its local data.

## Configuration

`.env.example` contains non-secret defaults: `DB_CONNECTION=sqlite`, file-based
sessions/cache, and local debug mode. No external database or email service is
required for the implemented demonstration. Never commit `.env` or real secrets.
The existing UI uses Bootstrap from a CDN, so styling needs an internet connection.
No frontend build is used by the current shared layout.

For the optional non-Docker local setup, see `docs/original-project-readme.md`.
That document describes the original submission; this Docker package intentionally
omits its pre-migrated SQLite file and creates the database from migrations instead.

## Repository layout

The Laravel `app/`, `routes/`, `resources/`, and `database/` directories contain the
source; a separate `src/` wrapper is unnecessary. `docker/start.sh` initializes the
container. `docs/notes.md` records technical notes and `docs/screenshots/` holds
actual assignment evidence.

## Origin and validation status

Adapted from the supplied Volunteer Portal Web Programming coursework, built on
the Laravel application skeleton. Laravel framework and dependency licensing
remain with their respective authors; package metadata is in `composer.lock`.
Docker configuration and documentation were prepared with minor ChatGPT assistance.

Verified on Windows 11 using Docker Desktop with Linux containers:


- Built the image successfully as volunteer-portal:1.0.
- Started the container with port mapping 127.0.0.1:8000:8000.
- Confirmed application key generation and all nine database migrations.
- Loaded the homepage at http://127.0.0.1:8000.
- Submitted the registration form for opportunity 2 and verified the
  received name, email, opportunity ID, and notes.
- Confirmed the container was running using docker ps.
- Stopped and started the same container, then confirmed the homepage
  loaded again.


Registration currently displays submitted data using dd(); it does not
save registrations to the database. These were manual checks, not an
automated test suite.

## VPS Deployment

Provider: iximiuz Labs (Free Plan)

Git and Docker are preinstalled. If missing, install Git and follow the [Docker installation guide](https://docs.docker.com/engine/install/ubuntu/).

```bash
sudo apt install git
```

```bash
git clone https://github.com/scarecrow1097/volunteer-portal.git
cd volunteer-portal
docker build -t volunteer-portal:1.0 .
docker run -d --name volunteer-portal -p 8000:8000 volunteer-portal:1.0
docker ps
```

Expose port 8000 through iximiuz Labs.

### Production URL

https://6b2be36cb3f39bad78bfc9c7-323207.node-eu-10a1.iximiuz.com

The URL expires when the playground session ends.
