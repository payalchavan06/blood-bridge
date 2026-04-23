# 🩸 BloodLink — Blood Donor Management System

A full-stack Blood Donor Management Web Application built with PHP, MySQL, and modern CSS (glassmorphism UI).

---

## 📁 Folder Structure

```
blood-donor/
├── config.php              # DB connection + auto table creation
├── index.php               # Landing page
├── sample_data.php         # One-time data seeder (delete after use)
│
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── donor/
│   ├── dashboard.php       # Stats + availability toggle + open requests
│   ├── requests.php        # Browse & filter all open requests
│   ├── accept_request.php  # Accept a request → creates donation record
│   ├── history.php         # Donation history
│   └── inbox.php           # Messages/notifications
│
├── receiver/
│   ├── dashboard.php       # Stats + recent requests
│   ├── search.php          # Search donors by blood group & location
│   ├── create_request.php  # Post a new blood request
│   ├── my_requests.php     # View/cancel own requests
│   ├── send_message.php    # Message a donor directly
│   └── inbox.php           # Messages/notifications
│
├── admin/
│   ├── dashboard.php       # Analytics + recent donations
│   ├── users.php           # Manage users (ban/delete)
│   ├── requests.php        # Manage all requests + update status
│   ├── donations.php       # Manage all donations + update status
│   ├── assign_donor.php    # Manually assign donor to request
│   └── update_donation.php # Quick status update via GET
│
├── includes/
│   ├── header.php          # Navbar + HTML head
│   ├── footer.php          # Footer + closing tags
│   └── auth_check.php      # requireLogin() / requireRole() helpers
│
├── css/
│   └── style.css           # Full UI — gradients, glassmorphism, badges
│
└── database/
    └── schema.sql          # SQL schema (tables + default admin)
```

---

## 🚀 Setup (XAMPP)

1. Copy the `blood-donor/` folder to `C:\xampp\htdocs\`
2. Start **Apache** and **MySQL** in XAMPP Control Panel
3. Open browser: `http://localhost/blood-donor/`
4. Tables are **auto-created** on first visit (no manual import needed)
5. *(Optional)* Run `http://localhost/blood-donor/sample_data.php` to seed test data
6. **Delete `sample_data.php`** after seeding

---

## 🔑 Default Credentials

| Role     | Email                    | Password   |
|----------|--------------------------|------------|
| Admin    | admin@blooddonor.com     | admin123   |
| Donor*   | alice@test.com           | password123|
| Receiver*| grace@test.com           | password123|

*After running sample_data.php

---

## 🗄️ Database Tables

| Table         | Key Fields                                                        |
|---------------|-------------------------------------------------------------------|
| users         | id, name, email, password, role, blood_group, location, is_available |
| requests      | id, receiver_id, blood_group, location, description, status       |
| donations     | id, donor_id, receiver_id, request_id, blood_group, status, date  |
| notifications | id, sender_id, receiver_id, message, is_read                      |

---

## ✨ Features

- **Role-based auth** — Donor / Receiver / Admin with session protection
- **Donor search** — Filter by blood group + location, available only
- **Public requests** — Receivers post, donors accept (auto-creates donation)
- **Messaging** — Receivers message donors; inbox with unread badge
- **Donation tracking** — Full history with Pending/Completed/Cancelled status
- **Admin dashboard** — Analytics, user moderation, manual donor assignment
- **Auto DB setup** — `config.php` creates all tables on first run
- **Security** — Prepared statements, session validation, role guards

---

## 🔒 Security Notes

- All SQL queries use **prepared statements** (no SQL injection)
- Passwords hashed with **bcrypt** (`password_hash`)
- Every page validates session and role before rendering
- Input is validated server-side before any DB operation
