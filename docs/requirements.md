1. Project Requirements and Objectives
Purpose: FinTrack is a personal finance & budget management system that lets a single user record accounts, income, expenses, transfers, budgets, goals, recurring transactions, and reports — with mathematically accurate money handling.

Objectives:

Allow users to register, authenticate, and manage their profile.
Track multiple accounts/wallets and their balances.
Record income and expenses (amount, category, account, date, notes).
Provide dashboard summaries and charts.
(Later phases) budgets, savings goals, recurring transactions, CSV import/export, notifications.
Success Criteria (MVP): A user can register → log in → add an account → add an income/expense → see it reflected correctly on the dashboard.

2. Functional Requirements (Phase 1 scope)
Must-have for MVP:
FR-01: User registration (name, email, password).
FR-02: Login / logout / session handling.
FR-03: Update profile (name, email, password change).
FR-04: Create bank/card/cash wallet account.
FR-05: Add income transaction (amount, source, account, date, notes).
FR-06: Add expense transaction (amount, category, account, date, notes).
FR-07: Dashboard shows totals: total balance, total income, total expenses, net savings.
Out of scope for Phase 1 (to be added later):
Transfers, budgets, savings goals, recurring transactions, CSV, notifications, reports/charts, multi-currency.
3. Non-Functional Requirements
Security: bcrypt/Argon2 password hashing, PDO prepared statements, CSRF tokens, output XSS escaping, login rate-limiting, secure session flags (HttpOnly, Secure, SameSite), HTTPS in production.
Data integrity: DECIMAL(10,2) monetary columns, DB transactions for multi-record ops, foreign keys + constraints + indexes.
Reliability: transactions, soft-delete/void strategies, backup plan.
Performance: indexed queries, pagination for transaction lists.
Usability: Bootstrap 5 UI, responsive.
4. User Stories & Use Cases
User Stories:

US-1: As a user, I want to register with my email and password, so that I can access my private finance data.
US-2: As a user, I want to log in securely, so that only I can see my finances.
US-3: As a user, I want to add an expense, so that I know where my money goes.
US-4: As a user, I want to see my dashboard totals, so that I understand my financial position.
Use Cases (Phase 1):

UC-1: Register a new user.
UC-2: Log in / Log out.
UC-3: Add an income transaction.
UC-4: Add an expense transaction.
UC-5: View dashboard summary.
5. User Roles & Permissions
Phase 1: Single role – Owner (one user per account; no admin/multi-user sharing in MVP).
Future: Admin role possible, but data isolation (user_id foreign key) is designed from day one.
Permission principle: a user may only ever read/write records where user_id = session user id.

6. Financial Business Rules (to be documented before coding)
Money is stored as DECIMAL, never FLOAT/DOUBLE.
Income → adds to account balance. Expense → subtracts from account balance.
Transfers handled separately: move money from account A → account B; not counted as income/expense.
Voided transactions excluded from all calculations.
Currency: PKR initially, extensible design via currency code field later.
Budgets compared against actual spending (later phase).
7. Potential Edge Cases & Security Risks
Negative/zero amounts → reject or handle.
Concurrent balance updates → use transactions + locking.
Session fixation → regenerate ID on login.
CSRF on all state-changing forms.
SQL injection → PDO prepared statements.
XSS → escape output in views.
Brute force → rate limit login.
Personal data → privacy considerations.
8. MVP vs Advanced Features
MVP (Phase 1–3)	Advanced (Phase 4–10)
Auth + profile	Notifications
Accounts	Recurring transactions
Income/expense	CSV import/export
Dashboard totals	Advanced reports/analytics
Transfers, budgets, goals, savings
9. Development Roadmap
Requirements ✅ (now)
Database design & ER diagram
Project setup & architecture
Authentication & user management
Accounts, categories, income & expenses
Transfers & financial calculations
Dashboard & reports
Budgets & savings goals
Recurring & CSV
Testing, security, optimization, deployment
10. Glossary (terms you'll meet)
MVC: Model–View–Controller separation.
Repository: DB access layer (e.g., TransactionRepository).
Service: business logic layer (e.g., TransactionService).
Controller: handles HTTP input → calls service → returns view.
DTO: Data Transfer Object (plain data container).
PDO: PHP Data Objects – DB layer we'll use.
CSRF: Cross-Site Request Forgery token.
bcrypt/Argon2: password hashing algorithms.
Transaction (DB): a logical unit of work (not a money transaction 😉).