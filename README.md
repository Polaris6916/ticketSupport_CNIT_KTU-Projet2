# ticketSupport

ticketSupport is a web-based IT support ticketing system developed as **Project 2** for the **Computer Networks and Internet Technologies** course at **Kaunas University of Technology (KTU)**. Clients submit support requests, IT technicians handle them, and an IT manager administers the platform. Each ticket follows a defined lifecycle from creation to archival.

## Table of Contents

- [ticketSupport](#ticketsupport)
  - [Table of Contents](#table-of-contents)
  - [Features](#features)
  - [User Roles](#user-roles)
    - [Client (requester)](#client-requester)
    - [Technician (support agent)](#technician-support-agent)
    - [IT Manager (administrator)](#it-manager-administrator)
  - [Ticket Lifecycle](#ticket-lifecycle)
  - [Tech Stack](#tech-stack)
  - [Installation](#installation)
    - [Prerequisites](#prerequisites)
    - [1. Clone the repository](#1-clone-the-repository)
    - [2. Create the environment file](#2-create-the-environment-file)
    - [3. Start the containers](#3-start-the-containers)
    - [4. Check that the containers are running](#4-check-that-the-containers-are-running)
  - [First Run (Setup Page)](#first-run-setup-page)
  - [Project Structure](#project-structure)
  - [Configuration](#configuration)
  - [Useful Commands](#useful-commands)
  - [Troubleshooting](#troubleshooting)
  - [License](#license)

## Features

- Authentication and role-based access control
- Ticket creation form with file attachments
- Dashboard adapted to each role
- Ticket statuses: new, assigned, in progress, resolved, closed, reopened
- Comments and communication between client and technician
- Search and filters on tickets
- Ticket history and archive

## User Roles

### Client (requester)

- Creates a ticket describing their problem (title, description, category, priority, attachments)
- Tracks the progress of their tickets
- Adds comments or additional details
- Marks the ticket as resolved, or reopens it if the problem persists

### Technician (support agent)

- Views unassigned tickets and tickets assigned to them
- Analyzes problems, adds notes, and proposes solutions
- Communicates with the client through comments
- Marks tickets as resolved

### IT Manager (administrator)

- Manages user accounts and their roles
- Creates and manages categories and priorities
- Assigns or reassigns tickets to technicians
- Transfers tickets from one technician to another

## Ticket Lifecycle

![Ticket Lifecycle](docs/diagram_ticket_lifecycle_statuses.svg)

1. **Creation**: the client submits a ticket and receives a reference number.
2. **Qualification**: the category and priority are set.
3. **Assignment**: the ticket is assigned to a technician by the IT manager or automatically by the system.
4. **Processing**: the technician analyzes the problem, adds notes, and communicates with the client.
5. **Resolution**: the technician marks the ticket as resolved and proposes a solution.
6. **Validation**: the client confirms the resolution, or the ticket closes automatically after a set period.
7. **Closure**: the ticket is archived and available in the history.

**Special cases:**

- **Reopening**: the client reopens a ticket if the problem comes back.
- **Transfer**: the IT manager moves a ticket from one technician to another.

## Tech Stack

- **Backend**: PHP 8.4 (Apache)
- **Database**: MySQL 8.4
- **Database Admin**: phpMyAdmin 5
- **Containerization**: Docker and Docker Compose

## Installation

### Prerequisites

- Docker 20.10 or newer
- Docker Compose v2 (`docker compose`)
- Git

### 1. Clone the repository

```bash
git clone https://github.com/Polaris6916/ticketSupport_CNIT_KTU-Projet2.git
cd ticketSupport
```

### 2. Create the environment file

```bash
cp .env.exemple .env
```

Edit `.env` if needed. The default values work for a local test.

```env
MYSQL_ROOT_PASSWORD=ChangeMoi_Root_2026!

MYSQL_DATABASE=ma_base
MYSQL_USER=mon_user
MYSQL_PASSWORD=ChangeMoi_User_2026!

APACHE_PORT=8080
PMA_PORT=8081
```

### 3. Start the containers

```bash
docker compose up -d --build
```

This starts three services:

| Service      | Container    | Description                     | Port                        |
|--------------|--------------|---------------------------------|-----------------------------|
| `apache`     | `apache-php` | PHP 8.4 / Apache application    | `${APACHE_PORT}` (default `8080`, bound to `127.0.0.1`) |
| `mysql`      | `mysql-db`   | MySQL 8.4 database              | `3306` (internal)           |
| `phpmyadmin` | `phpmyadmin` | phpMyAdmin database interface   | `${PMA_PORT}` (default `8081`, bound to `127.0.0.1`) |

### 4. Check that the containers are running

```bash
docker compose ps
```

All three services should show `running` or `healthy`.

## First Run (Setup Page)

On first startup, MySQL automatically initializes the database schema and default seed data (roles, categories, priorities, and statuses) from `sql/init/ticket_support.sql`.

Once the containers are running and `mysql` is healthy, open the setup page in your browser:

```
http://localhost:8080/setup.php
```

> **Note:** By default in `docker-compose.yml`, ports are bound to `127.0.0.1`. If you need to access the application from another machine, update the port bindings in `docker-compose.yml` (e.g. `"${APACHE_PORT}:80"`).

The setup page will:

1. Check whether an IT Manager (admin) account already exists in the database.
2. Let you create the first IT Manager (administrator) account.
3. Automatically log you in and redirect to `index.php`.

Once an admin account exists, `setup.php` automatically redirects to `index.php` (you can also delete or rename `website/setup.php` in production). You can then log in at:

```
http://localhost:8080/login.php
```

phpMyAdmin is also available at:

```
http://localhost:8081
```

## Project Structure

```
ticketSupport/
├── docker-compose.yml
├── Dockerfile
├── .env.exemple               # Environment variables template
├── apache/
│   └── 000-default.conf       # Apache virtual host configuration
├── docs/                      # Documentation assets (diagrams)
├── php/
│   └── php.ini                # PHP configuration (timezone, upload limits, etc.)
├── sql/
│   └── init/
│       └── ticket_support.sql # Initial database schema and seed data
└── website/                   # Web root (/var/www/html)
    ├── index.php              # Entry point (redirects by role)
    ├── setup.php              # First-run admin account setup
    ├── login.php              # Login page
    ├── logout.php             # Logout handler
    ├── indexClient.php        # Client dashboard
    ├── indexTechnician.php    # Technician dashboard
    ├── indexAdmin.php         # IT Manager (admin) dashboard
    ├── conversation.php       # Ticket details and comments
    ├── managedUser.php        # User management (admin)
    ├── account.php            # User account settings
    ├── src/
    │   ├── connexion.php      # Database connection
    │   ├── class/             # Domain classes (user, ticket, comment, attachments, etc.)
    │   └── templates/         # Reusable UI templates (navbar, addTicket, addUser)
    ├── assets/
    │   ├── style/             # CSS stylesheets
    │   └── script/            # JavaScript files
    └── uploads/               # Ticket attachments
```

## Configuration

| Variable              | Description                   | Default in `.env.exemple` |
|-----------------------|-------------------------------|---------------------------|
| `MYSQL_ROOT_PASSWORD` | MySQL root password           | `ChangeMoi_Root_2026!`    |
| `MYSQL_DATABASE`      | Database name                 | `ma_base`                 |
| `MYSQL_USER`          | Application database user     | `mon_user`                |
| `MYSQL_PASSWORD`      | Application database password | `ChangeMoi_User_2026!`    |
| `APACHE_PORT`         | Host port for Apache          | `8080`                    |
| `PMA_PORT`            | Host port for phpMyAdmin      | `8081`                    |

PHP settings such as `upload_max_filesize` (`32M`), `post_max_size` (`32M`), and `date.timezone` (`Europe/Vilnius`) are configured in `php/php.ini`.

## Useful Commands

```bash
# View logs
docker compose logs -f apache

# Stop the application
docker compose down

# Stop and delete the database volume (resets all data)
docker compose down -v

# Open a shell in the Apache/PHP container
docker compose exec apache bash
```

## Troubleshooting

**The page `http://localhost:8080/setup.php` does not load**
Check that the containers are running with `docker compose ps`, and that port `8080` (or your configured `APACHE_PORT`) is not used by another program. If you are trying to access it from a remote machine, make sure `docker-compose.yml` does not restrict the port binding to `127.0.0.1` and that the firewall allows incoming traffic.

**"Database connection failed" on the setup page**
The database container may still be starting or initializing `sql/init/ticket_support.sql`. Wait 20 to 30 seconds and reload the page. You can also check the database logs with `docker compose logs mysql`.

**Attachments fail to upload**
Make sure the `website/uploads/` directory is writable by the `apache` container, and that the file size does not exceed `upload_max_filesize` / `post_max_size` (`32M`) in `php/php.ini`.

## License

This project is licensed under the GNU General Public License v2.0 (GPL-2.0). See the [LICENSE](LICENSE) file for details.
