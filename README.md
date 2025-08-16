# Blood Bank Management System

## Overview
The Blood Bank Management System is a web application designed to streamline the management of blood samples, hospitals, donation requests, and users. Built using Laravel (PHP framework), it provides a robust backend for handling blood bank operations, including sample tracking, hospital management, and user authentication.

## Features
- **User Management:** Registration, login, and authentication for users (donors, hospitals, admins).
- **Hospital Management:** Add, update, and view hospital details.
- **Blood Sample Tracking:** Manage blood samples, including type, quantity, and availability.
- **Request Handling:** Users and hospitals can request blood samples; requests are tracked and managed.
- **API Endpoints:** RESTful APIs for integration and frontend communication.
- **Database Migrations & Seeders:** Structured database setup for users, hospitals, blood samples, and requests.
- **Middleware & Security:** Authentication, authorization, and request validation.
- **Modern Frontend:** Vite-powered asset bundling, with resources for custom CSS and JS.

## Project Structure
```
├── app/
│   ├── Console/
│   ├── Exceptions/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   ├── Models/
│   └── Providers/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   ├── seeders/
├── public/
│   ├── css/
│   └── hospital/image/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
│   ├── api.php
│   ├── web.php
│   └── ...
├── storage/
├── tests/
├── vendor/
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

## Installation
1. **Clone the repository:**
	```powershell
	git clone <repo-url>
	cd bloodbank
	```
2. **Install dependencies:**
	```powershell
	composer install
	npm install
	```
3. **Environment setup:**
	- Copy `.env.example` to `.env` and configure database credentials.
	- Generate application key:
	  ```powershell
	  php artisan key:generate
	  ```
4. **Database setup:**
	- Create a database and import `blood_bank.sql` if provided.
	- Run migrations and seeders:
	  ```powershell
	  php artisan migrate --seed
	  ```
5. **Run the application:**
	```powershell
	php artisan serve
	```
	The app will be available at `http://localhost:8000`.

## Usage
- **Web Interface:**
  - Access via browser for user registration, login, hospital management, blood sample tracking, and request handling.
- **API Endpoints:**
  - Use `routes/api.php` for RESTful API access.
- **Admin Panel:**
  - Manage hospitals, users, and blood samples.

## Key Files & Directories
- `app/Models/`: Eloquent models for `User`, `Hospital`, `BloodSample`, `Request`.
- `app/Http/Controllers/`: Controllers for handling requests and business logic.
- `database/migrations/`: Migration files for database schema.
- `database/seeders/`: Seeders for populating initial data.
- `routes/web.php`: Web routes for browser-based access.
- `routes/api.php`: API routes for RESTful endpoints.
- `resources/views/`: Blade templates for frontend UI.
- `public/`: Public assets (CSS, images, JS).

## Technologies Used
- **Backend:** Laravel (PHP)
- **Frontend:** Blade, Vite, CSS, JS
- **Database:** MySQL
- **Testing:** PHPUnit
- **Package Management:** Composer, npm

## Database Schema
- **Users:** Stores user information and authentication data.
- **Hospitals:** Details of registered hospitals.
- **BloodSamples:** Tracks blood sample types, quantities, and hospital associations.
- **Requests:** Manages blood sample requests from users/hospitals.

## Development & Contribution
1. Fork the repository and create your feature branch:
	```powershell
	git checkout -b feature/YourFeature
	```
2. Commit your changes and push:
	```powershell
	git commit -m "Add new feature"
	git push origin feature/YourFeature
	```
3. Create a pull request.

## Testing
- Run unit and feature tests:
  ```powershell
  php artisan test
  ```

## Troubleshooting
- Ensure correct database credentials in `.env`.
- Run `composer install` and `npm install` after cloning.
- Check permissions for `storage/` and `bootstrap/cache/` directories.

## License
This project is licensed under the MIT License.

## Contact
For support or inquiries, contact the project maintainer.
