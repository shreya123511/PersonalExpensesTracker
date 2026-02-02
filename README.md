# MeroKhata - My Money Tracker

## Student Information
**Student ID:** [Insert Your ID]
**Name:** [Insert Your Name]

## Project Description
MeroKhata is a simple, intuitive Personal Expense Tracker designed to help users manage their daily finances. It features a clean interface without complex menus, allowing users to track income and expenses, set monthly budgets, and visualize their financial health through simple charts.

## Login Credentials
Use the following credentials to test the application with pre-loaded data:
- **Email:** `demo@example.com`
- **Password:** `password123`

## Setup Instructions
1. **Database Setup:**
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`).
   - Create a new database named `expense_tracker`.
   - Import the `database_setup.sql` file located in the project root directory.
   - This will create the necessary tables (`users`, `transactions`, `budgets`) and insert sample data.
2. **Configuration:**
   - Ensure `config/db.php` has the correct database credentials (default is `root` with no password).
3. **Run:**
   - Host the project folder in your local server (e.g., `xampp/htdocs`).
   - Access via browser: `http://localhost/personal_expenses_tracker/public/`.

## List of Features Implemented
### Core Requirements
- **CRUD Operations:**
  - **Create:** Users can add new income and expenses via `add.php`.
  - **Read:** Dashboard (`index.php`) displays recent transactions and financial summaries.
  - **Update:** Users can edit existing transactions via `edit.php`.
  - **Delete:** Users can remove transactions via `delete.php` (with confirmation).
- **Search Functionality:**
  - **Basic Search:** Search by keywords (title).
  - **Advanced Search:** Filter by Type (Income/Expense), Category, and Date Range.
- **Security Measures:**
  - **SQL Injection:** All database queries use **Prepared Statements** (PDO).
  - **XSS Protection:** Output is escaped using `htmlspecialchars()`.
  - **Password Hashing:** User passwords are secured using `password_hash()` and verified with `password_verify()`.
- **Ajax Integration:**
  - **Autocomplete Search:** As you type in the search bar, the system suggests titles via Ajax (`suggest.php`) without reloading the page.

### Extra Features
- **Budget Alerts:** The system checks if an expense exceeds the set category budget and warns the user.
- **Dynamic Charts:** Visual representation of data using Chart.js (Income vs Expense bar chart, Category distribution doughnut chart).

## Known Issues
- The chart date range is currently fixed to the last 6 months.
- Budget limits must be set manually in the database for now (UI for budget setting is planned for v2).