# 📚 Inkwell Library

> **Web Development Assignment — Academic Year 2026**  
> **Institution**: Technological University Dublin (TU Dublin)  
> **Tech Stack**: Raw PHP 8.x + MySQL / MariaDB + Vanilla CSS3 & ES6 + Local Rule-Based AI Engine  
> **Design Theme**: Antique Notebook & Oxford Burgundy Retro Aesthetic

---

## 🏛️ Project Overview

**Inkwell Library** is a book reservation and catalogue management web application designed and built for university coursework. It integrates classic literary bookstore aesthetics with modern web engineering best practices: atomic database transactions, robust input validation, CSRF protection, responsive layout, and an offline natural-language processing (NLP) simulation engine.

The project strictly follows the **Web Life Cycle Model**, culminating in **Stage 7: Evaluation & Continuous Improvement**, which algorithmically measures reader satisfaction to determine redesign necessity and tracks ongoing agile enhancements.

---

## 🌟 Key Features

### 1. Library Core Functionality
* **Search the Catalogue (`search.php`)**:
  * Partial substring matching on both **Book Title** and **Author** using SQL prepared statements (`LIKE ?`).
  * Dynamic category filter dropdown populated directly from the `Categories` database table.
  * Strict **5 rows per page pagination** (`PAGE_SIZE = 5`) with `Previous`, numbered links, and `Next`.
  * **Ask AI Search**: Natural-language intent search supporting English and Chinese queries (e.g. `easy cookery`, `a good novel`, `科技书`) with match reasons.
* **Reservation Engine (`reserve.php`)**:
  * Only books with status `Reserved = 'N'` can be reserved.
  * **Concurrency Protection**: Uses atomic conditional updates (`UPDATE Books SET Reserved='Y' WHERE ISBN=? AND Reserved='N'`) inside a database transaction to eliminate double-booking / race conditions.
  * Captures the exact reservation date via `CURDATE()`.
* **My Reservations (`my.php`)**:
  * Displays all books currently reserved by the authenticated member with reservation dates.
  * Paginated at 5 rows per page.
  * **Cancellation**: One-click cancellation with JavaScript confirmation, automatically releasing the book back to `Reserved = 'N'`.

### 2. User Authentication & Security
* **Strict Validation (`register.php`)**:
  * All fields mandatory.
  * **Unique Username** enforced via database primary key.
  * **Mobile Phone**: Strictly validated as numeric and **exactly 10 digits** (`ctype_digit($mobile) && strlen($mobile) === 10`).
  * **Password**: Strictly validated as **exactly 6 characters** (`strlen($pw) === 6`) with confirmation check.
* **Security & Best Practices**:
  * Passwords hashed using industry-standard bcrypt (`password_hash` with `PASSWORD_DEFAULT`).
  * Session fixation protection via `session_regenerate_id(true)` upon login.
  * Complete site access guard: `need()` redirects unauthenticated guests to `login.php`.
  * Anti-CSRF tokens generated and validated on all POST transactions (`csrf()` and `chk()`).
  * XSS prevention through universal output escaping helper `e()`.
  * **Zero Hardcoding**: All database credentials, page limits, password lengths, and constants centralized in `config.php`.

### 3. Web Life Cycle: Stage 7 (Evaluation & Improvement)
* **Feedback Form (`feedback.php`)**: Continuous member evaluation across a 1–5 star rating scale with category and comment inputs.
* **Satisfaction Metrics & Redesign Assessment**:
  * Real-time calculation of member satisfaction percentage.
  * Algorithmic evaluation: If satisfaction $\ge 80\%$, site maintains agile micro-iterations; if $<80\%$, an overhaul redesign alert is triggered.
* **"You said, we improved"**: Public audit changelog tracking actual improvements implemented in response to member feedback.
* **Catalogue Freshness**: Automated timestamp in footer verifying catalogue audit date.

### 4. AI Enhancements (100% Local / Offline)
* **Ask AI Intent Search**: Local keyword and sentiment analyzer scoring books and outputting match rationale.
* **Page the AI Librarian**: On-page conversational drawer widget answering book inquiries, reservation lookups, and Stage 7 queries.
* **Personalized Recommendations**: Dynamic collaborative filtering suggesting unreserved books based on categories the member has previously borrowed.

---

## 🗄️ Database Architecture

The schema matches the 4 required Access tables plus 1 evaluation table:

```
+-----------------------------------------------------------------------------------+
|                                  DATABASE: library                                |
+-----------------------------------------------------------------------------------+

 [Users]
   ├── Username (PK, VARCHAR 20)
   ├── Password (VARCHAR 255, bcrypt)
   ├── FirstName (VARCHAR 40)
   ├── Surname (VARCHAR 40)
   ├── AddressLine1 (VARCHAR 80)
   ├── AddressLine2 (VARCHAR 80)
   ├── City (VARCHAR 40)
   ├── Telephone (VARCHAR 12)
   └── Mobile (CHAR 10)
         │
         │ 1:N
         ▼
 [Reservations] ◀────── (1:1) ────── [Books]
   ├── ISBN (PK / FK, VARCHAR 20)      ├── ISBN (PK, VARCHAR 20)
   ├── Username (FK, VARCHAR 20)       ├── BookTitle (VARCHAR 120)
   └── ReservedDate (DATE)             ├── Author (VARCHAR 80)
                                       ├── Edition (INT)
 [Categories]                          ├── Year (INT)
   ├── CategoryID (PK, CHAR 3) ────────┼── CategoryID (FK, CHAR 3)
   └── CategoryDescription (VARCHAR 40)└── Reserved (CHAR 1, 'Y'/'N')

 [Feedback] (Stage 7 Evaluation)
   ├── FeedbackID (PK, INT AUTO_INCREMENT)
   ├── Username (VARCHAR 20)
   ├── Rating (TINYINT, 1-5)
   ├── Comment (TEXT)
   ├── Response (TEXT)
   └── CreatedAt (TIMESTAMP)
```

---

## 🚀 Installation & Local Setup

1. **Install XAMPP** (PHP 8.2+ recommended).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Place this repository into your XAMPP web root:
   ```text
   C:\xampp\htdocs\library\
   ```
4. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
5. Import `schema.sql` (creates the `library` database and seeds all 24 books and demo users).
6. Open your browser and navigate to:
   ```text
   http://localhost/library/
   ```

---

## 🔑 Pre-Seeded Demonstration Accounts

| Username | Password | Role / Pre-Seeded State |
| :--- | :--- | :--- |
| **`tommy100`** | `123456` | Has 1 active reservation (*How to cook Italian food*) |
| **`joecrotty`** | `kj7899` | Has 1 active reservation (*My ranch in Texas*) |
| **`alanjmckenna`** | `t1234s` | Fresh member with 0 active reservations |

*(A quick-fill helper is provided on `login.php` for grading convenience).*

---

## 📁 Repository Structure

```text
inkwell-library/
├── ai.php                            # Local rule-based AI NLP & recommendation engine
├── chat.js                           # Frontend client script for AI librarian drawer
├── chat.php                          # JSON backend endpoint for conversational chat
├── config.php                        # Central configuration, DB connection, helpers & security
├── feedback.php                      # Stage 7 Evaluation & "You said, we improved" loop
├── footer.php                        # Common footer component with catalogue freshness
├── header.php                        # Common header & navigation component with Stage 7 bar
├── index.php                         # Home dashboard: stats, category spine shelf, recommendations
├── login.php                         # User login with demo auto-fill credentials
├── logout.php                        # Secure session teardown
├── my.php                            # Member dashboard: active reservations & cancellation
├── register.php                      # User registration with strict 10-digit mobile & 6-char password
├── reserve.php                       # Atomic concurrency-safe reservation & cancellation handler
├── schema.sql                        # Database schema & 24 curated seed books
├── search.php                        # Catalogue search with 5-row pagination & Ask AI
├── style.css                         # Antique notebook & Oxford burgundy responsive stylesheet
├── Inkwell_Library_Documentation.pdf # 24-page formal documentation & test report
└── README.md                         # Project documentation
```

---

## 📜 Academic Integrity & Disclosure

This project was developed for the **Web Development** module at **TU Dublin**. In accordance with the assignment guidelines, the AI tool Claude was utilized as an assistive agent to enhance the visual design, usability, responsive styling, and documentation evidence. All business logic, concurrency control, and database operations were verified in a local PHP 8.x environment.
