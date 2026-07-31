# Student Signup System

A simple PHP + MySQL project using XAMPP.

## Features
- Student signup form
- Saves form data into MySQL
- Show Data page
- Fetches database records and displays them in a table
- Prepared statement for safer database insertion
- Password stored as a secure hash

## Requirements
- XAMPP
- Apache
- MySQL
- PHP

## Setup

1. Copy this `student_system` folder into:
   `C:\xampp\htdocs\`

2. Start **Apache** and **MySQL** from XAMPP.

3. Open phpMyAdmin:
   `http://localhost/phpmyadmin`

4. Import `database.sql`, or open the SQL tab and run its contents.

5. Open:
   `http://localhost/student_system/`

## Project Structure

- `index.php` - Signup/Home page
- `db.php` - Database connection
- `signup.php` - Saves signup data
- `show.php` - Fetches and displays database data
- `database.sql` - Database/table creation script
