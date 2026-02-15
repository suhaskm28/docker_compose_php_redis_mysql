
# Docker Compose Micro-Services

## Overview

Micro-services architecture implemented using Docker Compose with:

* Nginx
* PHP-FPM
* Redis
* MariaDB
* phpMyAdmin

All services are connected through a custom bridge network: `mynet`.

---

## Network

```
mynet (bridge)
```

All containers are attached to this network.

---

## Services Implemented

### mysql

* Image: `mariadb:latest`
* Database: `cloud_computing`
* User: `php`
* Persistent volume: `db_data`

### myredis

* Image: `redis:latest`

### myphp

* Built from: `./src/php/dockerfile`
* Exposes: `9000`
* Mounts: `./src → /var/www/html`
* Depends on: `mysql`, `myredis`
* Required extensions installed: `redis`, `mysqli`, `igbinary`

### mynginx

* Image: `nginx:latest`
* Port mapping: `8080:80`
* Mounts:

  * `./src → /var/www/html`
  * `./src/nginx.ini → /etc/nginx/conf.d/default.conf`
* Depends on: `myphp`

### phpmyadmin

* Image: `phpmyadmin:latest`
* Port mapping: `8082:80`
* Connected to `mysql`

---

## Volume

```
db_data
```

Used for MariaDB data persistence.

---

## Run

```
docker-compose up -d --build
```

---

## Access

* Web: [http://localhost:8080](http://localhost:8080)
* phpMyAdmin: [http://localhost:8082](http://localhost:8082)

---
