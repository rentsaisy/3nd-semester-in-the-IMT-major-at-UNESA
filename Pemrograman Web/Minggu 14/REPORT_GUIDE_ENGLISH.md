# Practicum Report Guide (English)

Use the following structure for your report. Replace all bracketed instructions with your own information and actual screenshots/results.

## 1. Title
**Authentication, Authorization, Session, and Role-Based Access Control (RBAC) Using PHP and MySQL**

Include your name, student ID, class, course, lecturer, and submission date.

## 2. Objectives
The objectives of this practicum are:
1. To develop a user registration and login system using PHP and MySQL.
2. To implement user authentication using PHP sessions.
3. To protect user passwords through password hashing.
4. To apply role-based authorization for Admin, Lecturer, and Student accounts.
5. To restrict page access using a simple authentication and authorization middleware.
6. To implement logout and session management.
7. To test the authentication, authorization, and security features of the application.

## 3. Tools and Materials
- XAMPP or Laragon as the local web and database server.
- PHP 8.x as the server-side programming language.
- MySQL as the database management system.
- Visual Studio Code as the code editor.
- Google Chrome or another web browser for application testing.

## 4. Brief Theoretical Background
Explain these concepts briefly in your own words:
- **Authentication:** the process of verifying a user's identity.
- **Authorization:** the process of determining which resources or actions a user is allowed to access.
- **Session:** a server-side mechanism used to maintain a user's state across requests.
- **Password hashing:** transforming a password into a one-way hash before storing it.
- **RBAC:** assigning permissions based on a user's role.

## 5. Practicum Implementation and Working Procedures
Describe the implementation in the same order as the module:
1. **Database and Users Table:** Explain the creation of `db_akademik` and the `users` table.
2. **Project Directory Structure:** Show the `praktikum_auth` directory and explain its main folders.
3. **Database Connection:** Explain the PDO connection configured in `config/database.php`.
4. **User Registration:** Explain form submission, input validation, duplicate email checking, `password_hash()`, and prepared statements.
5. **User Login:** Explain how the application retrieves a user by email, verifies the password using `password_verify()`, regenerates the session ID, and stores the user ID, name, and role in the session.
6. **Authentication and Authorization Middleware:** Explain `requireLogin()` and `requireRole()`, including the HTTP 403 response for unauthorized roles.
7. **Role-Based Dashboards:** Describe the separate Admin, Lecturer, and Student dashboards.
8. **Dashboard Redirection:** Explain how `index.php` redirects authenticated users based on their roles.
9. **Logout:** Explain how the session data and session cookie are cleared and the session is destroyed.

For each step, include the relevant code snippet and a screenshot of the result. Do not paste every project file in full; include the important parts and explain what they do.

## 6. Application Screenshots
Insert your own screenshots with captions:
- Figure 1. User registration page.
- Figure 2. Successful registration message or the registered account in the database.
- Figure 3. User login page.
- Figure 4. Admin dashboard.
- Figure 5. Lecturer dashboard.
- Figure 6. Student dashboard.
- Figure 7. Unauthorized access response (HTTP 403).
- Figure 8. Logout result or redirection to the login page.

## 7. Testing and Results
Create a table with the expected result and the actual result observed on your computer. Suggested test cases:

| No. | Test scenario | Expected result | Actual result |
|---|---|---|---|
| 1 | Register a new account | Registration succeeds | [Fill in] |
| 2 | Register using an existing email | Registration is rejected | [Fill in] |
| 3 | Log in with the correct password | Login succeeds | [Fill in] |
| 4 | Log in with an incorrect password | Login is rejected | [Fill in] |
| 5 | Open a protected dashboard without logging in | User is redirected to login | [Fill in] |
| 6 | Admin opens the Admin dashboard | Access is allowed | [Fill in] |
| 7 | Student opens the Admin dashboard | Access is denied (HTTP 403) | [Fill in] |
| 8 | Lecturer opens the Student dashboard | Access is denied (HTTP 403) | [Fill in] |
| 9 | Log out | Session is destroyed | [Fill in] |
| 10 | Open a protected dashboard after logout | Access is denied | [Fill in] |

Only report results that you actually tested. Attach screenshots for important successful and failed test cases.

## 8. Development Assignment (if required)
If you also submit the development task, add a separate section describing:
- Admin user management (view, add, edit, delete users, and change roles).
- Lecturer grade management.
- Student profile and personal grade access.
- Additional database tables: `mahasiswa` and `nilai`.
- Security improvements: CSRF tokens, prepared statements, validation, output escaping, login attempt limiting, and ownership checks.

Include screenshots of the added features and explain how access is restricted by role and student identity.

## 9. Discussion
Discuss whether the application met the objectives. Explain what happened during valid and invalid login attempts, what happened when a user accessed a page with the wrong role, and how the session behaved after logout. Mention any errors encountered and how you solved them.

## 10. Conclusion
Write a short conclusion based on your actual test results. State what you learned about authentication, authorization, sessions, password hashing, and RBAC.

## 11. References
- Web Programming Practicum Module: *Authentication, Authorization, Session, and RBAC*, pages 1–11.
- Add any other references actually used.
