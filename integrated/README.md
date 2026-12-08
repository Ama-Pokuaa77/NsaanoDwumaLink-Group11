# Nsaano Dwuma Link — PHP/MySQL

A local marketplace prototype connecting customers with Ghanaian artisans. This integrated build keeps the team's PHP pages and visual theme and uses **MySQL only** (Supabase has been removed from this copy).

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8.1+ with PDO MySQL enabled
- MySQL/MariaDB

## Run locally
1. Extract this folder into `C:\xampp\htdocs\` and ensure the folder is named exactly `NsaanoDwumaLink-Group11`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and create database `nsaanodwumalink` using `utf8mb4`.
4. Select the database, choose **Import**, and import `sql/schema.sql`. This creates all 15 tables and inserts starter neighborhoods/trade categories.
5. Review `config/config.php`. Default XAMPP settings are host `127.0.0.1`, port `3306`, database `nsaanodwumalink`, user `root`, empty password. Change only if your local MySQL credentials differ.
6. Visit `http://localhost/NsaanoDwumaLink-Group11/` and register a customer or artisan account.
7. Artisan profiles start as `pending`; an admin account must verify them before they appear in the public directory. To create a local admin, register an account and run in phpMyAdmin:

   ```sql
   UPDATE users SET role='admin' WHERE email='your-email@example.com';
   ```

   Log out and log in again to refresh the role in the session.

## Database
`sql/schema.sql` defines 15 InnoDB tables: users, neighborhoods, trade_categories, worker_profiles, worker_trades, services, worker_photos, availability, bookings, booking_status_history, reviews, favorites, conversations, messages, notifications.

## Current functional areas
- Customer and artisan registration/login with password hashing and session handling
- Role-based dashboards
- Artisan profile editing, trade selection and service listing
- Admin artisan verification
- Verified artisan directory, search and trade filtering
- Booking request, accept/reject, customer cancellation and completion
- Accepted booking overlap check
- Customer favorites and post-completion reviews
- Notifications for booking and verification updates

## Important notes
- Import `sql/schema.sql` into a **new/empty database**. It drops and recreates the 15 app tables in that database.
- The current prototype uses local PHP/MySQL sessions; it is not connected to Supabase.
- Messaging, portfolio image upload, and weekly availability are implemented in this integrated local MVP.
