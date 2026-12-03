# CampusPrint
## School Printing and Photocopy Center Job Tracking System

CampusPrint is a web-based system designed to help manage printing and photocopying requests in a school environment.

It allows students to submit printing requests, upload documents, track request statuses, and view their payment information. Administrators can manage student accounts, process requests, update job statuses, and record cash payments.

## Features

### Student Module
- Student registration and login
- Student dashboard
- Submit printing requests
- Submit photocopying requests
- Upload documents
- Track request status
- View payment status and outstanding balance

### Admin Module
- Admin login
- Admin dashboard with statistics
- Manage student accounts
- View and search printing requests
- Filter requests by status and service type
- View request details and uploaded documents
- Update request statuses
- Manage cash payments
- Mark payments as paid

## Pricing

| Printing Type | Price per Page |
|---|---:|
| Black & White | ₱2.00 |
| Colored | ₱5.00 |

The total amount is calculated using the number of pages, copies, and price per page.

## Technologies Used
- PHP
- MySQL
- HTML
- CSS
- Bootstrap 5
- JavaScript
- XAMPP
- Visual Studio Code
- Git and GitHub

## Installation and Setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the project folder into:
   `C:\xampp\htdocs\`
4. Open phpMyAdmin:
   `http://localhost/phpmyadmin`
5. Create a database named `school_printing_db`.
6. Import the provided database SQL backup.
7. Create your local `config/database.php` file using the database connection settings for your computer.
8. Open the system in your browser:

   `http://localhost/school_printing_system/`

## Database Configuration

Each user must configure their own local database connection.

The database connection file is excluded from this repository for security.

## User Roles

- Student – submits and tracks printing and photocopying requests.
- Admin – manages students, requests, job statuses, and payments.

## Project Purpose

This project was developed as an academic system project to demonstrate basic web development, database management, authentication, and information management.

## Developers

CampusPrint Development Team

## Project Status

Core system development and functional testing completed.
