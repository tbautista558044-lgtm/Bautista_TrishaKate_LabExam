# Mochi Notes: Login & Registration System

**Lab Exam · UI/UX Design + PHP Web Scripting**
**Student:** Trisha Kate B. Bautista

A cute and simple Login and Registration system for a pretend study-notes app called **Mochi Notes**. The interface was designed in Figma first and then built with HTML, CSS, JavaScript and PHP.

## 🎨 Figma design

**Figma link:** https://www.figma.com/design/s76VZwgKBSGrbMOadRys7T

**Clickable prototype:** https://www.figma.com/proto/s76VZwgKBSGrbMOadRys7T?node-id=2-2&starting-point-node-id=2%3A2

The file has a **Login Page** and a **Registration Page** frame, plus a small Dashboard frame shown after logging in. In the prototype you can click "Create an account" and "Log in" to move between the pages, just like the real system.

## 🎬 Screen recording

[`docs/demo.mp4`](docs/demo.mp4) shows the working system:

1. Opening the Login page
2. Going from Login to Registration, and back to Login
3. Submitting an empty form (required-field messages)
4. Typing an invalid email, a weak password and a mismatched confirm password (validation messages)
5. Registering successfully (success message on the Login page)
6. A wrong password (error message), then a successful login to the dashboard, then logging out

| Login | Registration (with validation) |
|---|---|
| ![Login page](docs/screenshot-login.png) | ![Registration page](docs/screenshot-register.png) |

## ✨ Features

- **Login page** and **Registration page** that link to each other
- **Validation on both sides**: JavaScript gives instant feedback, and PHP checks everything again on the server
  - Required fields
  - Valid email format
  - Full name: 2 to 50 letters (spaces, dots, apostrophes and hyphens allowed)
  - Password: at least 8 characters with an uppercase letter, a lowercase letter, a number and a special character (with a live checklist)
  - Confirm password must match
  - Email must not already be registered
- **Clear messages**: red error messages under each field, plus green success messages after registering, logging in and logging out
- **Safe input handling**
  - Inputs are trimmed and stripped of tags, and all output is escaped with `htmlspecialchars`
  - Passwords are stored with `password_hash()` and checked with `password_verify()`
  - CSRF token on every form
  - Session ID is regenerated on login
  - Login shows one message for a wrong email or a wrong password, so accounts can't be guessed
- **Sessions**: the dashboard can only be opened when logged in
- Show/Hide password button, responsive layout for phones

## 📁 Project structure

```
├── index.php            → redirects to login or dashboard
├── login.php            → Login page
├── register.php         → Registration page
├── dashboard.php        → page shown after a successful login
├── logout.php           → ends the session
├── includes/
│   ├── functions.php    → sessions, validation, sanitizing, storage helpers
│   ├── header.php / footer.php / side_panel.php
├── assets/
│   ├── css/style.css
│   ├── js/validation.js
│   └── img/logo.svg, illustration.svg
├── data/                → registered users are saved here (data/users.php)
└── docs/                → screen recording and screenshots
```

Users are saved as JSON in `data/users.php`. The file starts with a PHP line that blocks it from being opened in a browser, so no database setup is needed.

## ▶️ How to run

**Option A: XAMPP**
1. Copy this folder into `C:\xampp\htdocs\` (for example `C:\xampp\htdocs\Bautista_TrishaKate_LabExam`).
2. Start **Apache** in the XAMPP Control Panel.
3. Open http://localhost/Bautista_TrishaKate_LabExam/

**Option B: PHP built-in server** (PHP 7.4 or newer)
```bash
php -S localhost:8000
```
Then open http://localhost:8000

Make sure the `data/` folder is writable so new accounts can be saved.

**Test account idea:** register with any name, an email like `student@example.com`, and a password like `Mochi@2026`.

## 🛠️ Tools used

Figma · HTML · CSS · JavaScript · PHP · Google Fonts (Fredoka, Nunito)
