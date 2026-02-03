# Student Management System

A simple PHP-based educational administration system with **CRUD operations** for students, courses, and departments + attendance tracking and marks management.

Admin credentials are **hardcoded** in the database for initial setup.

---

## Login Credentials

**Admin/Teacher Account**  
Username: `admin`  
Password: `password123`

(Access to the system requires logging in. There is no public guest view for student data.)

---

## Features Implemented

### Dashboard & Statistics
- View total counts of Students, Courses, and Departments.
- See a quick list of recently added students.
- Simple, clean navigation sidebar/header.

### Student Management
- **Students CRUD**
  - Add new student (name, roll no, email, contact, DOB, etc.)
  - Edit student details
  - Delete student (with confirmation)
  - Filter students by department or semester.
- **Search Functionality**
  - Search students by name or roll number.
  - Search by department.

### Academic Management
- **Course Management**
  - Add, edit, and delete courses.
  - Link courses to specific departments.
- **Department Management**
  - Organize the system by adding or removing departments (e.g., Computer Science, IT).
- **Attendance Tracking**
  - Mark daily attendance (Present, Absent, Late, Excused) for students per course.
- **Marks Management**
  - Record exam marks (Midterm, Final, Assignment) for students.

### Technical Features
- PDO with **prepared statements** (protection against SQL injection).
- **XSS protection** using `htmlspecialchars()` via a `clean_input()` helper.
- **CSRF protection** using session tokens for form submissions.
- Session-based authentication and role checks.
- Flash messages for success and error notifications.
- Clean separation of concerns (header, footer, config, assets).


---

## Security Measures

- **PDO Prepared Statements**: Prevents SQL injection attacks.
- **Output Escaping**: All data shown on screen is passed through `htmlspecialchars()`.
- **CSRF Tokens**: Protects forms from unauthorized cross-site submissions.
- **Session Security**: Pages are protected by `require_login()` check.
- **Delete Confirmations**: JavaScript popups prevent accidental deletions.

---

## Validation

**Server-side**
- Required fields check for all forms.
- Valid email format validation.
- Roll number uniqueness check.
- Numeric validation for credits and marks.

---

## User Interface Highlights

- **Modern Dashboard**: Clean cards showing summary statistics.
- **Responsive Tables**: Easy to read lists of students and courses.
- **Alert Messages**: Clear feedback when actions are successful or fail.
- **Simple Navigation**: Easy access to all modules from any page.

---

## Limitations / Possible Improvements

- Basic role system (Admin and Teacher share similar views for now).
- No password reset system (managed via database).
- File uploads (like student photos) not yet implemented.
- No advanced reporting/analytics graphs.

---

## Conclusion

This Student Management System provides a solid foundation for educational record-keeping with secure CRUD operations and an intuitive interface. It demonstrates proper use of:

- PDO + prepared statements for security.
- Comprehensive session-based authentication.
- CSRF protection for sensitive actions.
- Organized file structure for scalability.
