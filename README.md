# Laravel Map-Based Marker Management

## 📌 Project Overview

This project is a Laravel-based application that allows users to interact with Google Maps to create, view, delete, and filter location markers.

---

## 🚀 Features

### ✅ Map Integration

* Google Maps JavaScript API integrated
* Default location set to London

### ✅ Marker Creation

* Click anywhere on the map
* Modal popup for label input
* Validation: label required
* Marker saved in database
* Marker appears instantly (no reload)

### ✅ Marker Retrieval

* Markers loaded on page refresh
* Data persists in database

### ✅ Marker Deletion

* Click marker → InfoWindow opens
* Shows label, latitude, longitude
* Delete button removes marker
* Cancel button closes popup
* No page reload

### ✅ Search / Filter (Optional)

* Search box to filter markers by label
* Dynamic filtering (no reload)

### ✅ UI/UX Improvements

* Custom modal (no prompt)
* Inline validation messages
* Styled InfoWindow
* Smooth user experience

---

## 🔗 API Endpoints

| Method | Endpoint          | Description     |
| ------ | ----------------- | --------------- |
| GET    | /api/markers      | Get all markers |
| POST   | /api/markers      | Create marker   |
| DELETE | /api/markers/{id} | Delete marker   |

---

## 🗄 Database

Table: `markers`

* id
* latitude
* longitude
* label
* timestamps

---

## ⚙️ Installation

```bash
git clone https://github.com/YOUR_USERNAME/laravel-map-marker.git
cd laravel-map-marker
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

---

## 🌐 Usage

Open in browser:

```
http://127.0.0.1:8000
```

---

## 🧪 Testing Steps

1. Click on map → add marker
2. Try saving empty label → validation error
3. Refresh page → markers persist
4. Click marker → delete/cancel
5. Use search box to filter markers

---

## 💡 Key Highlights

* Clean API structure using Laravel
* No page reload (AJAX-based)
* Dynamic UI updates
* Improved UX with modal and InfoWindow

---

## 👨‍💻 Author

Rajni Kaler
