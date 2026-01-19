# React + Laravel Auth API Integration

This project exposes a token-based auth API using Laravel Sanctum. The React app stores the token and sends it as a `Bearer` token on every protected request.

## 1) Install Sanctum and migrate

```sh
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\\Sanctum\\SanctumServiceProvider"
php artisan migrate
```

## 2) Run migrations for posts/users

```sh
php artisan migrate
```

## 3) API Endpoints

Base URL: `http://localhost:8000`

### Auth
- `POST /api/auth/register`
  - Body: `{ "name": "", "email": "", "password": "", "password_confirmation": "" }`
  - Response: `{ user, token }`
- `POST /api/auth/login`
  - Body: `{ "email": "", "password": "" }`
  - Response: `{ user, token }`
- `GET /api/auth/me` (protected)
- `POST /api/auth/logout` (protected)

### Posts (protected)
- `GET /api/posts`
- `POST /api/posts`
- `GET /api/posts/{id}`
- `PUT /api/posts/{id}`
- `DELETE /api/posts/{id}`

## 4) React integration (fetch example)

```js
const API_BASE = "http://localhost:8000/api";

export async function login(email, password) {
  const res = await fetch(`${API_BASE}/auth/login`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ email, password }),
  });

  if (!res.ok) throw new Error("Login failed");
  const data = await res.json();
  localStorage.setItem("auth_token", data.token);
  return data.user;
}

export async function fetchPosts() {
  const token = localStorage.getItem("auth_token");
  const res = await fetch(`${API_BASE}/posts`, {
    headers: {
      "Content-Type": "application/json",
      Authorization: `Bearer ${token}`,
    },
  });

  if (!res.ok) throw new Error("Unauthorized or error fetching posts");
  return res.json();
}
```

## 5) React integration (axios example)

```js
import axios from "axios";

const api = axios.create({
  baseURL: "http://localhost:8000/api",
});

api.interceptors.request.use((config) => {
  const token = localStorage.getItem("auth_token");
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

export async function register(payload) {
  const { data } = await api.post("/auth/register", payload);
  localStorage.setItem("auth_token", data.token);
  return data.user;
}

export async function getPosts() {
  const { data } = await api.get("/posts");
  return data;
}
```

## 6) Notes
- Store the token securely. For local development, `localStorage` is fine; for production, prefer HTTP-only cookies or secure storage.
- If you run React on a different origin, enable CORS in Laravel for that origin.
