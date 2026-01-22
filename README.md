# Job Portal Website

A web-based job portal developed to connect employers with trained candidates. Employers can register, log in, and post job vacancies, while job seekers can view available job opportunities. The project is built using PHP and MySQL with deployment exposure on AWS.

---

## 📁 Project Structure

```text
job-portal/
│
├── config/
│   └── db.php
│      # Database connection configuration
│
├── public/
│   ├── index.php
│   │   # Homepage of the job portal
│   └── jobs.php
│       # Displays all posted job listings
│
├── employer/
│   ├── register.php
│   │   # Employer registration page
│   └── login.php
│       # Employer login page
│
├── assets/
│   └── style.css
│       # Common stylesheet for the website
│

🚀 Features

Employer registration and login functionality

Job posting and job listing module

Dynamic job display using PHP and MySQL

Simple and responsive UI using HTML and CSS

🛠️ Tech Stack

Frontend: HTML, CSS

Backend: PHP

Database: MySQL

Cloud & Hosting: AWS EC2, AWS RDS

Tools: WinSCP

⚙️ Setup Instructions

Upload the project to a local server or AWS EC2 instance.

Configure database credentials in config/db.php.

Create and import required MySQL tables.

Start Apache and ensure PHP is enabled.

Access the application via browser using localhost or server IP.

📌 Project Status

Phase 1: Job listing and job menu – ✅ Completed

Phase 2: Employer dashboard and vacancy posting – 🚧 In Progress

