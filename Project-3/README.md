# Student Management System - Database Integration (CRUD)

A full-stack, secure, and fully responsive Student Management System built as part of the **DecodeLabs Industrial Training Kit (Project 3)**. This project demonstrates state persistence, relational database schema design, full CRUD operations, and security best practices against common vulnerabilities like SQL Injection.

---

## 📌 Project Overview

The primary objective of this project is to establish a bridge between application logic and permanent storage[cite: 1]. It features full database integration using **PHP (PDO)** and **MySQL**, adhering to RESTful standard mappings and database integrity rules[cite: 1].

---

## ✨ Features & PDF Requirements Implemented

- **Pillar 1: Schema Design & Integrity Constraints**[cite: 1]
  - Relational database structure utilizing `PRIMARY KEY`, `NOT NULL`, and `UNIQUE` constraints to enforce data longevity and prevent duplicates[cite: 1].
- **Pillar 2: Database Connection & Architecture**[cite: 1]
  - Secure connection via PHP Data Objects (PDO) with error handling enabled (`ERRMODE_EXCEPTION`)[cite: 1].
- **Pillar 3: Full CRUD Functionality**[cite: 1]
  - **Create (`HTTP POST`):** Add new student records using SQL `INSERT` queries[cite: 1].
  - **Read (`HTTP GET`):** Fetch and display existing records dynamically with SQL `SELECT`[cite: 1].
  - **Update (`HTTP POST`):** Modify existing records using SQL `UPDATE` queries[cite: 1].
  - **Delete (`HTTP GET`):** Remove obsolete records safely using SQL `DELETE`[cite: 1].
- **Pillar 4: Security & Injection Prevention**[cite: 1]
  - Uses **Parameterized Queries (Prepared Statements)** across all user inputs to neutralize SQL Injection attacks[cite: 1].
  - Prevents Cross-Site Scripting (XSS) using `htmlspecialchars()` during data rendering.
- **Mobile Responsive UI:**
  - Styled with CSS Flexbox, Grid, and Media Queries to ensure smooth functionality across mobile devices and desktop views.

---

## 🛠️ Tech Stack

- **Frontend:** HTML5, CSS3 (Custom Responsive Styling)
- **Backend:** PHP (PDO Extension)
- **Database:** MySQL / MariaDB
- **Environment:** XAMPP / WAMP / Local Server

---

## 📁 Repository Structure

```text
├── db.php          # Database connection using PHP PDO
├── schema.sql      # Database schema and table creation scripts
├── index.php       # Main dashboard (Create form, Read table, Delete action)
├── edit.php        # Dedicated update view for editing records
└── README.md       # Project documentation