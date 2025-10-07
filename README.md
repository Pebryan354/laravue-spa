# 🧩 Laravue SPA — Laravel + Vue 3

A single-page application (SPA) built using **Laravel 10+** and **Vue 3**.  
This project demonstrates a modern modular architecture where Laravel serves as a REST API backend, and Vue 3 (via Vite) handles all frontend rendering inside a single-page layout.

---

## 🚀 Features

-   🔐 **SPA Architecture** — Vue Router handles all client-side navigation.
-   ⚡ **Vite + Vue 3 Composition API** for fast and modern frontend builds.
-   🧠 **RESTful API (Laravel)** — Backend delivers pure JSON responses.
-   🎨 **Integrated Frest Admin Template v5** — responsive layout, and modern UI.
-   🧱 **Modular Components** — Navbar, Sidebar, Dashboard, Users Page.
-   🧩 **Scalable structure** — Easy to extend with Auth (JWT), Charts, and more modules.

---

## 📁 Project Structure

```
laravue-adminlte-spa/
├── app/
│   └── Http/
│       └── Controllers/
│           └── Api/
│               └── DashboardController.php
├── public/
│   ├── frestadmin/          # Frest Admin template assets
│   └── ...
├── resources/
│   ├── js/
│   │   ├── app.js           # Vue entry point
│   │   ├── router.js        # Vue Router setup
│   │   ├── App.vue          # Main layout (Navbar + Sidebar + RouterView)
│   │   ├── pages/           # SPA pages
│   │   │   ├── Dashboard.vue
│   │   │   └── Users.vue
│   │   └── components/      # Reusable layout components
│   │       ├── Navbar.vue
│   │       └── Sidebar.vue
│   ├── css/
│   │   └── app.css          # Global custom styles (sidebar transition fixes)
│   └── views/
│       └── spa.blade.php    # Single entry point (Vue mounts here)
├── routes/
│   ├── web.php              # Route to load SPA
│   └── api.php              # API endpoints (JSON only)
└── vite.config.js
```

---

## ⚙️ Installation

### 1️⃣ Clone & Install Dependencies

```bash
git clone https://github.com/Pebryan354/laravue-spa.git
cd laravue-spa
composer install
npm install
cp .env.example .env
php artisan key:generate
```

---

### 3️⃣ Run the Project

#### 🧩 Start Laravel Backend

```bash
php artisan serve
```

#### ⚡ Start Vue Frontend (Vite)

```bash
npm run dev
```

Visit: [http://localhost:8000](http://localhost:8000)

---

## 🧠 Available API Endpoints

| Method | Endpoint         | Description                |
| ------ | ---------------- | -------------------------- |
| GET    | `/api/dashboard` | Get dashboard stats (mock) |

---

## 🧱 SPA Navigation (Vue Router)

| Path         | Component     | Description       |
| ------------ | ------------- | ----------------- |
| `/dashboard` | Dashboard.vue | Dashboard content |
| `/users`     | Users.vue     | User list page    |

---

## 🔮 Future Enhancements

-   🔑 Add JWT Authentication (Laravel Sanctum or Passport)
-   📊 Integrate Chart.js / ApexCharts in dashboard
-   🧾 Add CRUD features with Axios

---

## 📜 License

This project is licensed under the **MIT License**.  
You may use, modify, and distribute it freely as long as attribution is maintained.
