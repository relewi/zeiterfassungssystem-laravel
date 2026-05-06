# Zeiterfassungssystem (Laravel)

Webanwendung zur Erfassung und Verwaltung von Arbeitszeiten.

## Technologien
- Laravel
- PHP
- MySQL
- Tailwind CSS

## Funktionen
- Benutzerregistrierung und Login
- Arbeitszeiten erfassen
- CRUD-System (Create, Read, Update, Delete)
- Urlaubsanträge verwalten
- Adminbereich

## Beschreibung
Dieses Projekt wurde im Rahmen meiner Umschulung zum Fachinformatiker für Anwendungsentwicklung entwickelt.

## Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve