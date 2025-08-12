# 📝 Blog API with Laravel

A simple and powerful **Blog API** built using **Laravel**, supporting **authentication**, **likes**, and **comments** 🚀

## ✨ Features

-   🔐 **User Authentication** – Login & logout securely
-   📝 **Posts Management** – CRUD operations for blog posts
-   ❤️ **Like Posts** – Users can like/unlike posts
-   💬 **Comments** – Users can comment on posts
-   📡 **RESTful API** – Ready for integration with frontend or mobile apps

## 🛠️ Tech Stack

-   **Laravel** ⚡ (Backend framework)
-   **SQLite** 🗄️ (Database)
-   **Sanctum** 🔑 (API Authentication)

## 🚀 Installation

```bash
# 1️⃣ Clone the repository
git clone https://github.com/DsGe/blogApi-with-Laravel.git

# 2️⃣ Navigate into the project folder
cd blogApi-with-Laravel

# 3️⃣ Install dependencies
composer install

# 4️⃣ Set up environment file
cp .env.example .env

# 5️⃣ Generate application key
php artisan key:generate

# 6️⃣ Configure your database in .env

# 7️⃣ Run migrations
php artisan migrate

# 8️⃣ Serve the application
php artisan serve
```

Authorization: Bearer YOUR_TOKEN
📌 API Endpoints

## 📌 API Endpoints

### 🔐 Auth Routes

POST `/api/login` – Login user  
POST `/api/logout` – Logout user

---

### 📝 Post Routes

GET `/api/posts` – List all posts  
GET `/api/posts/{id}` – Show a single post  
POST `/api/posts` – Create a post _(auth required)_  
PUT `/api/posts/{id}` – Update a post _(auth required)_  
DELETE `/api/posts/{id}` – Delete a post _(auth required)_

---

### ❤️ Like Routes

GET `/api/posts/{id}/likes` – List likes on a post  
POST `/api/posts/{id}/likes` – Like a post _(auth required)_  
PUT `/api/posts/{id}/likes/{like}` – Update a like _(auth required)_  
DELETE `/api/posts/{id}/likes/{like}` – Unlike a post _(auth required)_

---

### 💬 Comment Routes

GET `/api/posts/{id}/comments` – List comments on a post  
POST `/api/posts/{id}/comments` – Add comment to a post _(auth required)_  
GET `/api/posts/{id}/comments/{comment}` – View a single comment  
PUT `/api/posts/{id}/comments/{comment}` – Update a comment _(auth required)_  
DELETE `/api/posts/{id}/comments/{comment}` – Delete a comment _(auth required)_

---

### 👤 User Route

GET `/api/user` – Get authenticated user info _(auth required)_
