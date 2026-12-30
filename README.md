# Child Health Appointment Booking and Medical Information System (CHABS)

**CHABS** stands for **Child Health Appointment Booking and Medical Information System**. It is a web-based pediatric clinic project for helping families and clinic staff manage child-health appointments and related information.

## About the project

CHABS is built with PHP, MySQL, HTML, CSS, and JavaScript. It includes:

- A public clinic information page with services and FAQs.
- Patient registration and profile information.
- Appointment booking for in-person visits or telemedicine, with symptom details.
- Patient access to appointment information, medical history, and prescriptions.
- Separate doctor and administrator areas for clinic workflows.

This project is a demonstration and should not be used to store real patient information or run a production clinic without a security and privacy review.

## Requirements

- **XAMPP** — install Apache, PHP, MySQL/MariaDB, and phpMyAdmin together: [Download XAMPP](https://www.apachefriends.org/download.html). CHABS uses PHP's `mysqli` extension, which is included with XAMPP.
- **Git** (optional) — only needed if you want to clone the project from GitHub: [Download Git](https://git-scm.com/downloads). You can also download the repository as a ZIP.
- **A modern web browser** — for example, Chrome, Firefox, or Edge.

PHPMailer is already included in the `phpmailer/` folder, so Composer or a separate PHPMailer download is not required.

## First file to open

Start with [`dashboard.php`](dashboard.php), the public CHABS home page. The project does not currently have an `index.php`, so open the dashboard path directly instead of the folder root. From there, choose **Sign Up / Log In** to reach [`registration.php`](registration.php), the patient, doctor, and administrator entry page.

## Run locally with XAMPP

1. Install and open XAMPP.
2. Put this repository's files in a folder named `clinic_system` inside XAMPP's `htdocs` directory. Keeping this folder name preserves the paths used by the current pages.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Set up the MySQL database:
   - The application currently expects a database named `clinic management system`.
   - The repository does **not** include a database schema or SQL export. Obtain the project's database export from its owner, then import it using phpMyAdmin (usually at `http://localhost/phpmyadmin`).
   - If your database uses a different name or MySQL credentials, update the connection settings in `connection.php`.
5. Open the application at <http://localhost/clinic_system/dashboard.php>.
6. Use the sign-up or login links to explore the patient workflow. Doctor registration is available from the role-selection page; the administrator has a separate login page.

The database must contain the tables used by the application, including patient registrations and information, appointments, complaints, prescriptions, and doctor records. Without the original schema/export, the application cannot complete database-backed workflows.

## Email configuration

Appointment confirmations and some subscription features use PHPMailer and SMTP. Configure a private SMTP account and credentials in the application before expecting email to work. Do not commit email passwords or other secrets to the repository.

## Security note

This codebase is an educational/demo project, not a production-ready health-record system. The current PHP source contains hard-coded SMTP credentials and demo administrator authentication; treat those credentials as exposed, rotate them, and replace them with private configuration. Before deployment, implement secure password handling and review access controls, input validation, and privacy protections. Never use real patient data in an unsecured local or public deployment.
