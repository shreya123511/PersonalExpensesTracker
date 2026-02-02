# MeroKhata - My Money Tracker

## Student Information
- **Student ID:** NP03CS4A240076@heraldcollege.edu.np
- **Name:** Shreya Joshi

## Project Description
MeroKhata is a simple, intuitive Personal Expense Tracker for users to track their everyday expenses. It features a clean user interface with no complex menus, allowing users to keep track of their income and expenses, set monthly budgets, and visualize their financial health through simple charts.

## Hosting & Live Demo
The application is successfully deployed and accessible at:
 **[http://103.41.173.36/~np03cs4a240076/public/index.php](http://103.41.173.36/~np03cs4a240076/public/index.php)**

## Login Credentials
Use the following credentials to test the application with pre-loaded data:
- **Email:** `demo@example.com`
- **Password:** `password123`

## Setup Instructions
1. **Database Setup:**
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`).
   - Create a new database named `expense_tracker`.
   - Import the `database_setup.sql` file located in the project root directory.
2. **Configuration:**
   - Ensure `config/db.php` has the correct database credentials (default is `root` with no password).
3. **Run Locally:**
   - Store the project folder on your local server (e.g., `xampp/htdocs`).
   - Access via browser: `http://localhost/personal_expenses_tracker/public/`

## List of Features Implemented

### Core Requirements
- **CRUD Operations:** Full support for Transactions (Add/Edit/Delete) and Savings Goals.
- **Search System:** Search by title or use Advanced Filters (Category/Date/Type).
- **Security:** CSRF-safe sessions, SQL Injection prevention (PDO), and XSS protection.
- **Ajax Integration:** Live suggestions in the search bar.
- **Theme:** Professional **Zinc Pro** minimalist design.

### Extra Features
- **Budget Alerts:** The system checks if an expense exceeds the category budget and alerts the user.
- **Dynamic Charts:** Functional data representation using Chart.js (Income vs Expense bar chart, Category distribution doughnut chart).

## Known Issues
- The chart date range is currently set to the last 6 months.
- Budget limits are currently fixed for demonstration purposes; a full UI for setting limits is planned for the next version.