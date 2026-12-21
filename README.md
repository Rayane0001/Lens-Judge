# 🏆 Lens Judge

> **A modern Laravel-based competitive programming platform with real-time rankings, team management, and automated code evaluation.**

[![PHP](https://img.shields.io/badge/PHP-8.0%2B-777BB4?logo=php&logoColor=white)](https://php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?logo=laravel&logoColor=white)](https://laravel.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

![Competition page with the live leaderboard](images/leaderboard.png)

## ✨ Features

🎯 **Competition Management** - Create and manage programming contests  
👥 **Team System** - Form teams with role-based permissions  
💻 **Code Submission** - Multi-language support with automated testing  
📊 **Real-time Rankings** - Dynamic leaderboards with live updates  
💬 **Discussion Forums** - Team communication and problem discussions  
🔐 **Role-based Access** - Admin, Coach, and Contestant permissions

## 🚀 Quick Start

### Prerequisites
- **PHP** >= 8.0
- **Composer**
- **Node.js** & NPM
- **MySQL** or **PostgreSQL**

### Installation & Setup

```bash
# Clone and navigate
git clone https://github.com/Rayane0001/Lens-Judge.git
cd Lens-Judge

# Install dependencies
composer install && npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup (configure .env first)
php artisan migrate:fresh --seed

# Create examples directory
mkdir public/Examples
# Add your test cases here
composer install
# Compile assets and serve
npm run dev
php artisan serve
```

**🎉 Ready!** Visit `http://127.0.0.1:8000`

### 🔑 Default Accounts

| Role | Email | Password |
|------|-------|----------|
| **Admin** | rayane.god@example.com | password |
| **Coach** | rayane.dob@example.com | password |
| **Contestant** | rayane.lol@example.com | password |

## 📸 Competition list

![List of available competitions](images/competitions.png)

## 🏗️ Architecture

<div align="center">

### Database Design
![Database Model](images/MCD.png)
*Conceptual Data Model*

![Logical Model](images/MLD.png)
*Logical Data Model*

### Project Structure
![Project Structure](images/Project.png)
*Laravel Application Architecture*

</div>

## 🛠️ Tech Stack

**Backend**
- **Laravel 10.x** - PHP Framework
- **Laravel Fortify** - Authentication
- **Eloquent ORM** - Database Management
- **MySQL/PostgreSQL** - Database

**Frontend**
- **Blade Templates** - Server-side Rendering
- **Bootstrap** - Responsive Design
- **JavaScript** - Interactive Features

**Development**
- **Repository Pattern** - Clean Architecture
- **Policy-based Authorization** - Security
- **Factory & Seeder** - Testing Data
- **MVC Architecture** - Code Organization

## 👨‍💻 Team

| Role | Contributor | Responsibilities |
|------|-------------|-----------------|
| 🚀 | **Rayane** | Team Lead, Backend Architecture |
| 🎨 | **Théo** | Frontend Development, UI/UX |
| 🏗️ | **Romain** | Backend Development, Database |
| 🔒 | **Clément** | Security, Authentication |

## 📈 Project Highlights

✅ **Complex Relational Database** - Multi-table relationships with integrity constraints  
✅ **Advanced Authentication** - Role-based permissions with Laravel Policies  
✅ **Real-time Features** - Live rankings and discussion updates  
✅ **Scalable Architecture** - Repository pattern and service layers  
✅ **Automated Testing** - Code submission evaluation system  
✅ **Security Implementation** - Input validation and authorization

---

<div align="center">

**Built with ❤️ using Laravel**

[⭐ Star this repository](https://github.com/Rayane0001/Lens-Judge) if you found it helpful!

</div>
