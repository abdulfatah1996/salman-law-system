<h1 align="center">⚖️ Welcome to Salman Law System</h1>

<p align="center">
  <img src="public/github/welcome.png" alt="Welcome Banner" width="80%">
</p>

## 🌆 Screenshots

<p align="center">
  <img src="public/github/dashboard.png" width="70%">
  <br><small>⚡ Dashboard View</small>
</p>

<p align="center">
  <img src="public/github/cases.png" width="70%">
  <br><small>📂 Case List Page</small>
</p>

## ✨ Features

- 👤 Manage clients (name, ID, phone, address)  
- ⚖️ Register and track legal cases  
- 🕘 Schedule court sessions (08:00 – 16:00 slots)  
- 📊 Generate reports & analytics  
- 🌐 Full Arabic support with RTL layout  
- 📱 Responsive design for mobile, tablet & desktop  
- 🔒 Secure authentication with Laravel Breeze  
- ⚡ Real-time interactions powered by Livewire  


## ⚙️ Tech Stack

| Tool / Technology | Description                                   |
|-------------------|-----------------------------------------------|
| Laravel 11        | Modern PHP backend framework                  |
| Livewire 3        | Reactive components without writing JS        |
| MySQL / MariaDB   | Relational database                           |
| Bootstrap 5       | Responsive and mobile-first CSS framework     |
| Alpine.js         | Lightweight frontend interactions             |
| Blade             | Laravel’s template engine                     |
| Vite              | Build tool for modern web projects            |
| Maatwebsite Excel | Excel export/import for reports and data      |

````markdown
## 🚀 Installation / Run Locally

### ✅ Prerequisites
- PHP **8.2+** (required by Laravel 11)
- Composer **2+**
- Node.js **18+** & NPM
- MySQL / MariaDB
- Git
````
---

### 1) Clone the repository

```bash
git clone git@github.com:abdulfatah1996/salman-law-system.git
cd salman-law-system
````

### 2) Install backend dependencies (Composer)

```bash
composer install
```

### 3) Install frontend + Bootstrap 5 (NPM)

```bash
npm install
npm i bootstrap @popperjs/core
```

### 4) Environment & App Key

```bash
cp .env.example .env
php artisan key:generate
```

### 5) Configure the database (.env)

Update these lines in your `.env`:

```env
APP_URL=http://127.0.0.1:8000
APP_LOCALE=ar
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=salman_law
DB_USERNAME=root
DB_PASSWORD=
```

### 6) Run migrations (and seeders if available)

```bash
php artisan migrate --seed
```

### 7) Storage symlink (public/uploads, etc.)

```bash
php artisan storage:link
```

> On some shared hosts where `exec()` is disabled, create the symlink via your panel or ask hosting support.

---

## 📦 Excel Import/Export (Maatwebsite/Excel)

### 1) Install the package

```bash
composer require maatwebsite/excel
```

(Optional) Publish config:

```bash
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider" --tag=config
```



## ▶️ Run the app

```bash
php artisan serve
# Visit http://127.0.0.1:8000
```

