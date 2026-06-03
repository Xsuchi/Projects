# Monolithic Application Deployment on AWS EC2

## Overview

This project demonstrates the deployment of a simple monolithic web application on an Ubuntu EC2 instance in AWS. The application provides user registration and login functionality using Nginx, PHP, and MySQL, all hosted on a single server.

## Architecture

```text
User Browser
      │
      ▼
   Nginx
      │
      ▼
   PHP-FPM
      │
      ▼
   MySQL
```

### Application Flow

1. Users access the application through the Nginx web server.
2. New users can register by providing a username, email address, and password.
3. Registration details are stored in the MySQL database.
4. Existing users can log in using their credentials.
5. The PHP application validates the credentials against records stored in MySQL.
6. Upon successful authentication, users are redirected to the application home page.

## Components Used

* AWS EC2 (Ubuntu Server)
* Nginx Web Server
* PHP / PHP-FPM
* MySQL Database
* Linux Operating System

## Implementation Details

* Launched and configured an Ubuntu EC2 instance.
* Installed and configured Nginx as the web server.
* Installed PHP and PHP-FPM to handle application requests.
* Installed and configured MySQL as the backend database.
* Developed a simple login and registration application.
* Configured database connectivity between PHP and MySQL.
* Verified end-to-end application functionality.

## Validation Performed

* Verified Nginx service status and website accessibility.
* Verified MySQL service status and database connectivity.
* Successfully registered users and stored records in MySQL.
* Successfully authenticated users using stored credentials.
* Confirmed application-to-database communication.
* Performed end-to-end testing of registration and login workflows.

## Architecture Type

This implementation follows a Monolithic (Single-Tier) Architecture because:

* Web server (Nginx)
* Application layer (PHP)
* Database layer (MySQL)

are all deployed and managed within the same EC2 instance as a single unit.

## Key Learnings

* Linux server administration
* Nginx configuration
* PHP application deployment
* MySQL database management
* Web application troubleshooting
* Basic AWS EC2 operations
* Monolithic application architecture

```

### Interview Explanation

"I deployed an Ubuntu EC2 instance and configured Nginx, PHP-FPM, and MySQL on the same server. I developed a simple login and registration application where user details are stored in MySQL and validated during authentication. Nginx acts as the web server, PHP handles the application logic, and MySQL serves as the backend database. Since all components are hosted on a single EC2 instance and operate together as one unit, the application follows a monolithic single-tier architecture."
```
