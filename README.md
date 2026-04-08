# 🌐 Tech Horizon - Collaborative Technology Magazine

[![Laravel Version](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

**Tech Horizon** is a modern, collaborative online platform designed for technology enthusiasts, writers, and editors. It serves as a dynamic magazine where members can subscribe to specific technological themes, participate in discussions, and even contribute their own articles for professional review.

---

## ✨ Key Features

### 👤 For Readers & Members
- **Theme-Based Subscriptions**: Tailor your newsfeed by subscribing to specific tech domains (AI, Cybersec, Web Dev, etc.).
- **Interactive Reading**: Rate articles and participate in deep-thematic discussions with other members.
- **Contribution Pipeline**: Submit your own tech articles to be reviewed by theme experts.
- **Reading History**: Keep track of everything you've read and engaged with.

### 🧑‍💼 For Theme Managers
- **Content Curation**: Review, accept, or reject submissions within your managed theme.
- **Community Management**: Manage subscribers and moderate discussions to ensure a healthy environment.
- **Proposal System**: Propose high-quality articles for official publication in magazine issues.

### 👑 For Editors (Administrators)
- **Issue Management**: Create and publish periodic "Numéros" (Issues) of the magazine.
- **Global Validation**: Final review and publication of articles proposed by theme managers.
- **User Governance**: Approve new registrations, manage roles, and enforce platform rules.

---

## 🛠️ Technical Stack

- **Backend**: [Laravel 11](https://laravel.com/) (PHP 8.2+)
- **Frontend**: [Tailwind CSS](https://tailwindcss.com/), [Blade Templates](https://laravel.com/docs/11.x/blade), [Vite](https://vitejs.dev/)
- **Database**: MySQL / PostgreSQL / SQLite
- **Architecture**: MVC with Role-Based Access Control (RBAC)

---

## 🚀 Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- Database (MySQL recommended)

### Step-by-Step Guide

1. **Clone the repository**
   ```bash
   git clone https://github.com/hamzaaityoussef/Tech-Horizon-website-PHP-MYSQL-LARAVEL-Version-2.git
   cd horizons-tech
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Update `.env` with your database credentials.*

4. **Database Migration & Seeding**
   ```bash
   php artisan migrate --seed
   ```

5. **Build Assets & Start Server**
   ```bash
   npm run dev
   # In another terminal:
   php artisan serve
   ```

---

## 📖 How It Works

For a deep dive into the platform's workflows, article lifecycles, and permission sets, please refer to the [**How It Works Guide**](HOW_IT_WORKS.md).

---

## 🤝 Contributing

We welcome contributions! Please feel free to submit a Pull Request.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

---

*Developed by **Groupe 14 Web Horizons** - FSTT S5*
