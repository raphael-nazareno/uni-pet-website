# PetConnect

A full-stack pet adoption platform where users can register, list pets for adoption, browse and search available pets, and manage their own listings. Built with PHP and MySQL.

## Overview

PetConnect lets registered users post pets available for adoption and lets visitors browse, search, and view details for each pet and its owner. Authenticated users have full control over their own listings (create, edit, delete), while listing details and the gallery are publicly viewable.

## Features

- **User authentication** — registration and login with securely hashed passwords; session-based login state.
- **Pet listings (full CRUD)** — logged-in users can add, edit, and delete their own pet listings, including details such as species, breed, age, size, adoption fee, and health information.
- **Ownership protection** — create, edit, and delete actions are restricted to logged-in users, and users can only modify their own listings.
- **Search** — keyword search across pet name, species, and breed.
- **Browse & detail views** — a gallery of available pets, individual pet detail pages, and owner profile pages.
- **Image handling** — pet listings support uploaded images.

## Tech Stack

- **Backend:** PHP
- **Database:** MySQL (accessed via MySQLi)
- **Frontend:** HTML, CSS, JavaScript, Bootstrap 5

## Security & Data Integrity

This project was built with secure data handling in mind:

- **Prepared statements / parameterised queries** are used for all database access, protecting against SQL injection.
- **Password hashing** is handled with PHP's `password_hash()` and `password_verify()` — passwords are never stored in plain text.
- **Output escaping** with `htmlspecialchars()` guards against cross-site scripting (XSS).
- **Server-side validation** of user input (e.g. email format, required fields, duplicate-email checks on registration).
- **Access control** — protected actions require an authenticated session and verify listing ownership before allowing edits or deletions.

## Database

The application uses two main tables:

- `users` — account details (username, email, hashed password, optional phone and location, join date).
- `pets` — pet listings linked to their owner via a foreign key to `users`, with queries using JOINs to display owner information alongside each pet.

## Running Locally

1. Clone the repository.
2. Set up a MySQL database and import the schema (create `users` and `pets` tables).
3. Copy the sample config and add your own credentials:
   ```
   cp includes/config.sample.inc includes/config.inc
   ```
   Then edit `includes/config.inc` with your local database host, username, password, and database name. This file is gitignored and should never be committed.
4. Serve the project with a PHP-enabled web server (e.g. XAMPP, MAMP, or `php -S localhost:8000`).
5. Visit the site in your browser and register an account to get started.

## Notes

This project was originally developed as a university assignment and has been adapted into a standalone portfolio piece. Database credentials and other environment-specific values have been moved out of version control.
