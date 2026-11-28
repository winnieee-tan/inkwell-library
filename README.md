# 📚 Inkwell Library

> **Web Development Assignment — Academic Year 2026**  
> **Institution**: Technological University Dublin (TU Dublin)  
> **Student Name**: Winnie Tan  
> **Student ID**: A00048023  
> **Submission Deadline**: 4 December 2026, 9:00 AM  
> **Tech Stack**: Raw PHP 8.x + MySQL / MariaDB + Vanilla CSS3 & ES6 + Local Rule-Based AI Engine  

---

## 🏛️ Two-Version Submission Overview

In strict compliance with the coursework assessment requirements, this repository contains **two complete versions** of the web application along with comprehensive 43-page formal documentation:

1. **`library_v1_basic/` (Version 1 — Baseline Functional Website)**:
   * Built strictly according to the initial assignment specifications.
   * Simple, unadorned HTML tables and forms with vanilla styling.
   * Full implementation of all core requirements: user registration, login, partial search by title/author with category dropdown, 5-row pagination, concurrency-safe reservations, cancellation, and basic feedback.
2. **`library_v2_ai_improved/` (Version 2 — Final AI-Improved Website)**:
   * Upgraded using AI-assisted software engineering practices (Claude by Anthropic).
   * Refined visual design inspired by an **antique notebook and Oxford burgundy** bookshop aesthetic with bundled offline fonts.
   * Integrated local offline AI capabilities: **bilingual natural-language search** (`"a good novel"`, `"科技书"`), conversational librarian drawer widget (**Page**), and dynamic collaborative filtering recommendations (**"Picked for you"**).
   * Web Life Cycle **Stage 7 (Evaluation & Continuous Improvement)**: dynamic rating analytics, automated redesign necessity assessment (80% benchmark), and a public *"You said, we improved"* feedback loop.
   * Enhanced security: anti-CSRF protection tokens, universal output escaping, bcrypt password hashing, and atomic transaction locking.
3. **`Inkwell_Library_Documentation.pdf`**:
   * Complete 43-page formal report containing the design document, page interaction maps, 18 application screenshots across both versions, full testing evidence matrix, and complete source code listings for both versions.

---

## 🌐 Quick Access URLs (Local Environment)

When running Apache on port 80 via XAMPP:

| Version / Resource | URL | Description |
| :--- | :--- | :--- |
| **Submission Portal** | [`http://localhost/library/`](http://localhost/library/) | Interactive landing portal with one-click launchers for both versions |
| **Version 1 (Basic)** | [`http://localhost/library_v1_basic/`](http://localhost/library_v1_basic/) | Plain PHP/HTML functional baseline |
| **Version 2 (AI Improved)** | [`http://localhost/library_v2_ai_improved/`](http://localhost/library_v2_ai_improved/) | Polished, AI-enhanced final application |
| **Documentation PDF** | [`Inkwell_Library_Documentation.pdf`](Inkwell_Library_Documentation.pdf) | 43-page formal documentation & test report |

---

## 📊 Side-by-Side Version Comparison Matrix

| Feature / Criteria | Version 1: `library_v1_basic` | Version 2: `library_v2_ai_improved` | Assignment Weighting |
| :--- | :--- | :--- | :--- |
| **Visual Design** | Plain HTML tables, standard browser inputs, single minimal stylesheet (`style.css` ~400 bytes). | Antique notebook & Oxford burgundy (`#631720`), lined paper cards, cloth-bound 3D book covers, bookshelf spine navigation, rubber-stamp status badges. | Design & Presentation |
| **Typography & Fonts** | System fallback sans-serif (`Arial, sans-serif`). | Bundled WOFF2 fonts (*Fraunces* serif & *Karla* sans-serif) running 100% offline without external CDN dependencies. | Usability & Aesthetics |
| **Catalogue Search** | Partial match on Title & Author (`LIKE ?`), dynamic category dropdown from DB, 5 rows per page. | Same prepared statement SQL + **Ask AI Natural-Language Search** (English & Chinese intent recognition with match reasons). | Core Functionality (30%) + AI (15%) |
| **AI Features** | None (pure deterministic rules). | **1. Ask AI search**; **2. "Page" conversational librarian drawer**; **3. "Picked for you"** collaborative recommendation engine. | AI Improvement (15%) |
| **Reservation Engine** | Concurrency-safe atomic transaction (`UPDATE Books SET Reserved='Y' WHERE ISBN=? AND Reserved='N'`). | Concurrency-safe atomic transaction + instant feedback flash banners + visual state updates. | Technical Implementation (20%) |
| **Security & Quality** | Prepared statements, bcrypt password hashing, input validation. | Adds **Anti-CSRF tokens** on all POST forms, universal output escaping `e()`, accessible labels, skip-to-content link, session fixation protection. | Technical Implementation (20%) |
| **Web Life Cycle Stage 7** | Basic feedback form and table listing recent comments. | Feedback submission, real-time 1–5 star distribution bar chart, **automatic redesign assessment algorithm** ($\ge 80\%$ benchmark), content freshness stamp, *"You said, we improved"* changelog. | Life Cycle Stage 7 (Evaluation) |
| **Mobile & Responsiveness** | Basic desktop layout. | Fully responsive CSS grid/flexbox with collapsible mobile navigation and stacked book cards. | Usability & Design |

---

## 🔑 Pre-Seeded Demonstration Accounts

Both Version 1 and Version 2 connect to the **same unified `library` database**. You can log into either version using these accounts:

| Username | Password | Full Name | Pre-seeded Reservation State |
| :--- | :--- | :--- | :--- |
| **`tommy100`** | `123456` | Tom Behan | 1 active reservation (*How to cook Italian food*) |
| **`joecrotty`** | `kj7899` | Joseph Crotty | 1 active reservation (*My ranch in Texas*) |
| **`alanjmckenna`** | `t1234s` | Alan McKenna | Fresh account (0 active reservations) |

*(Note: Version 2 includes one-click demo chips on `login.php` to instantly populate credentials for testing).*

---

## 🛠️ Installation & Setup Instructions

1. **Start XAMPP**:
   * Open the **XAMPP Control Panel**.
   * Start both **Apache** and **MySQL**.
2. **Database Setup**:
   * Open phpMyAdmin at [`http://localhost/phpmyadmin/`](http://localhost/phpmyadmin/).
   * Click the **Import** tab.
   * Choose `schema.sql` (located inside either version folder) and execute.
   * This creates the `library` database and seeds all 24 books across 8 categories, 3 user accounts, 2 reservations, and sample feedback.
3. **Deploy Code**:
   * Ensure the project folders reside in your XAMPP web root:
     ```text
     C:\xampp\htdocs\
     ├── library/                  (Submission portal & combined repo)
     ├── library_v1_basic/         (Version 1)
     └── library_v2_ai_improved/   (Version 2)
     ```
4. **Launch**:
   * Open your web browser and navigate to:
     * Portal: [`http://localhost/library/`](http://localhost/library/)
     * Version 1: [`http://localhost/library_v1_basic/`](http://localhost/library_v1_basic/)
     * Version 2: [`http://localhost/library_v2_ai_improved/`](http://localhost/library_v2_ai_improved/)

---

## 🗄️ Database Architecture

The schema strictly matches the assignment's relational specifications:

```text
+-----------------------------------------------------------------------------------+
|                                  DATABASE: library                                |
+-----------------------------------------------------------------------------------+

 [Users]
   ├── Username (PK, VARCHAR 20)
   ├── Password (VARCHAR 255, bcrypt hash)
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
   ├── CategoryID (PK, CHAR 3) ────────┴── CategoryID (FK, CHAR 3)
   └── CategoryDescription (VARCHAR 40)    Reserved (CHAR 1, 'Y'/'N')

 [Feedback] (Stage 7 Evaluation & Improvement)
   ├── FeedbackID (PK, INT AUTO_INCREMENT)
   ├── Username (VARCHAR 20, NULL)
   ├── Rating (TINYINT, 1-5)
   ├── Comment (TEXT)
   ├── Response (TEXT, NULL)
   └── CreatedAt (TIMESTAMP)
```

---

## 🤖 Local Rule-Based AI Engine (Version 2)

To satisfy the **15% AI enhancement** requirement without requiring expensive, external, or rate-limited API keys, Version 2 implements a sophisticated, offline rule-based natural language processing engine (`ai.php` and `chat.php`):

1. **Bilingual Intent Matching**:
   * Parses English and Chinese keywords across multiple thematic clusters (e.g. `Health`, `Technology`, `Cookery`, `Fiction`).
   * Computes relevance scores based on category tags, book titles, and authors.
   * Displays transparent **AI match reasons** on the search cards (e.g., *"AI match: Fiction, 'novel'"*).
2. **Conversational Librarian Widget ("Page")**:
   * Accessible on every page via the floating bottom-right drawer button.
   * Answers queries in real time (`"easy cookery"`, `"推荐一本科技书"`, `"my reservations"`) with live status badges.
3. **Collaborative Recommendations ("Picked for you")**:
   * Dynamically tracks categories the logged-in member has previously reserved.
   * Recommends unreserved books matching those interests on the home dashboard.

---

## 🔄 Web Life Cycle Stage 7 (Evaluation & Improvement)

Stage 7 of the Web Development Life Cycle focuses on **evaluating website performance, measuring reader satisfaction, and determining whether a major redesign is warranted**:

* **Automated Redesign Decision Algorithm**:
  $$\text{Satisfaction Rate} = \frac{\text{Ratings of 4 or 5 Stars}}{\text{Total Ratings}} \times 100\%$$
  * If $\text{Satisfaction Rate} \ge 80\%$, the site reports: **"No full redesign needed"** and continues with agile micro-iterations.
  * If $\text{Satisfaction Rate} < 80\%$, the system flags: **"Redesign review needed"** to schedule an overhaul.
* **Continuous Feedback Loop ("You said, we improved")**:
  * An audit changelog publicly logs member suggestions and developer resolutions (e.g., mobile form stacking, live available badges).
* **Content Freshness Verification**:
  * Live timestamp displayed on the footer and feedback page proving catalogue auditing.

---

## 📁 Repository Directory Structure

```text
inkwell-library/
├── Inkwell_Library_Documentation.pdf   # 43-page complete formal documentation
├── README.md                           # Master repository documentation (this file)
├── index.php                           # Interactive coursework submission portal
├── login.php                           # Portal redirect / quick login helper
│
├── library_v1_basic/                   # === VERSION 1: BASELINE FUNCTIONAL ===
│   ├── config.php                      # Core constants, PDO connection & helpers
│   ├── feedback.php                    # Basic Stage 7 feedback form & listing
│   ├── footer.php                      # Plain common footer
│   ├── header.php                      # Common navigation bar & session notice
│   ├── index.php                       # Welcome dashboard with navigation links
│   ├── login.php                       # Simple login form
│   ├── logout.php                      # Session destroy handler
│   ├── my.php                          # My reservations table with cancel button
│   ├── register.php                    # Registration with 10-digit mobile check
│   ├── reserve.php                     # Concurrency-safe reservation handler
│   ├── schema.sql                      # Database schema & sample seed data
│   ├── search.php                      # Partial title/author & category search
│   └── style.css                       # Minimal functional stylesheet (~400 bytes)
│
└── library_v2_ai_improved/             # === VERSION 2: AI-IMPROVED FINAL ===
    ├── ai.php                          # Local bilingual NLP & recommendation engine
    ├── chat.js                         # Asynchronous frontend client for AI librarian
    ├── chat.php                        # JSON API endpoint for chat interactions
    ├── config.php                      # Central settings, CSRF engine & UI helpers
    ├── feedback.php                    # Stage 7 redesign assessment & satisfaction metrics
    ├── footer.php                      # Footer with catalogue freshness audit stamp
    ├── header.php                      # Navigation with Stage 7 banner & active state
    ├── index.php                       # Home with shelf spine browsing & AI search
    ├── login.php                       # Form with quick-fill demo chips
    ├── logout.php                      # Secure session teardown
    ├── my.php                          # Card-based reservations with cancellation modal
    ├── register.php                    # Comprehensive validation with multi-error display
    ├── reserve.php                     # Concurrency-safe atomic transaction handler
    ├── schema.sql                      # Database schema & 24 sample books
    ├── search.php                      # Dual search: SQL prepared statements + Ask AI
    ├── style.css                       # Vintage notebook & Oxford burgundy stylesheet
    └── fonts/                          # Bundled offline web fonts (Fraunces & Karla)
        ├── fraunces-400.woff2
        ├── fraunces-600.woff2
        ├── fraunces-700.woff2
        ├── fraunces-800.woff2
        ├── karla-400.woff2
        ├── karla-600.woff2
        └── karla-700.woff2
```

---

## 📜 Academic Integrity Statement

This coursework submission represents the original work of **Winnie Tan (Student ID: A00048023)** for the Web Development module at Technological University Dublin. In accordance with university AI usage policies, the AI tool Claude (Anthropic) was employed transparently as an assistive agent to enhance CSS styling, responsive layout, and documentation. All business logic, concurrency control, and database interactions were thoroughly verified and tested locally.
