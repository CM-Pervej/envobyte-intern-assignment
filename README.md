# Envobyte Backend Internship Assignment

This repository contains my implementation of the Backend Internship Assignment for **Envobyte Ltd.**

The assignment was completed by extending the backend of **Monica CRM** with the required APIs and features while following the existing project structure and coding conventions.

> **Note:** This repository contains only the files that were modified for the assignment. It is **not** a fork of the Monica repository.

---

## Features Implemented

### Favorite Contacts

* List favorite contacts
* Mark a contact as favorite
* Remove a contact from favorites
* Toggle favorite status

### Personal Notes

* Update a personal note for a contact

### Contact Search & Filtering

Extended the contact listing endpoint to support:

* `?search=keyword`
* `?favorite=1`
* `?favorite=1&search=keyword`

Pagination continues to work with all filters.

### Statistics API

Added a statistics endpoint that returns:

* Total contacts
* Favorite contacts
* Contacts with personal notes

The implementation uses database queries to avoid unnecessary memory usage.

---

## Implementation Notes

While working on the project, I found that Monica already stores favorite information using the `contact_vault_user` pivot table (`is_favorite`).

Instead of adding another `is_favorite` column to the `contacts` table, I reused the existing implementation to keep the solution consistent with Monica's architecture.

The assignment functionality was implemented by extending the existing codebase rather than replacing it.

---

## Setup

1. Clone the original Monica repository.

```bash
git clone https://github.com/monicahq/monica.git
```

2. Install dependencies.

```bash
composer install
npm install
```

3. Configure the environment.

```bash
cp .env.example .env
php artisan key:generate
```

4. Configure your database in `.env`.

5. Run migrations and seeders.

```bash
php artisan migrate
php artisan db:seed
```

6. Copy the files from this repository into the Monica project.

7. Build frontend assets.

```bash
npm run build
```

or

```bash
npm run dev
```

8. Start the application.

```bash
php artisan serve
```

---

## Files Modified

The implementation mainly includes changes in:

```text
app/
database/migrations/
routes/
tests/
```

---

## Assumptions

* Monica's existing authentication and authorization remain unchanged.
* Existing relationships and models are reused whenever possible.
* The existing API response format is preserved.

---

## Limitations

* Only the backend features requested in the assignment were implemented.
* No additional frontend features were developed.
* Existing Monica functionality was preserved without major architectural changes.

---

## Testing

Feature tests were added for:

* Marking a contact as favorite
* Updating a personal note
* Filtering favorite contacts

The APIs were also verified manually using Postman.

---

## Time Spent

Approximately **6 hours**, including project setup, understanding the Monica codebase, implementation, testing, and debugging.

---

## Original Project

Monica CRM: https://github.com/monicahq/monica

---

## Author

**Pervej Chowkider**

B.Sc. in Computer Science & Engineering (JUST)

Backend Developer | PHP | Laravel | MySQL
