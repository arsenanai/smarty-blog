# Smarty Blog

Blog built using PHP v8.3, Smarty, MySQL and Nginx + PHP-FPM.

## Installation & Startup

**Production**
```bash
docker compose up -d --build
```

**Local Development**
```bash
docker compose -f docker-compose.local.yml up -d --build
```

**Database seeding**
```bash
docker compose exec app php seed.php
```

**Clear Caches**
```bash
docker compose exec app sh -c "rm -rf /var/www/html/cache/* /var/www/html/templates_c/*"
```

**Building assets:**
```bash
docker compose exec app npm run build
```

**Development Mode**
```bash
docker compose exec app npm run dev
```


**Testing on the browser**

open http://localhost:8080
