## MONOLITHIC APPLICATION

---
Nginx
   ↓
PHP-FPM
   ↓
MySQL
---

I launched an Ubuntu EC2 instance and configured it as a single-tier monolithic application server.

On the instance, I installed and configured Nginx as the web server, PHP as the application runtime, and MySQL as the backend database. The application consists of user registration and login functionality.

# The application flow is as follows:

1. Users access the application through the Nginx web server.
2. During registration, the application collects the username, email address, and password.
3. The registration details are stored in the MySQL database.
4. During login, the application validates the submitted credentials against the records stored in MySQL.
5. Upon successful authentication, the user is redirected to the application home page.

# Architecture:

User Browser → Nginx Web Server → PHP Application → MySQL Database

Since the web server, application logic, and database are deployed on the same Ubuntu EC2 instance and operate as a single unit, this implementation follows a monolithic (single-tier) architecture.

# Validation performed:

* Verified Nginx service status and web page accessibility.
* Verified MySQL database connectivity.
* Successfully registered users and stored records in the database.
* Successfully authenticated users using data stored in MySQL.
* Confirmed end-to-end communication between the application and database.


# interview point of view

I deployed an Ubuntu EC2 instance and installed Nginx, PHP, and MySQL. I developed a simple monolithic login and registration application where user details are stored in MySQL and validated during authentication. Nginx serves the application, PHP handles the business logic, and MySQL stores the user data. Since all components run on the same EC2 instance, it follows a monolithic single-tier architecture.