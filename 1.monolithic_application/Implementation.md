# Implementation Guide

## Folder Structure

```text
project/
├── index.html
├── register.html
├── db.php
├── login.php
├── register.php
├── home.php
├── logout.php
```

---

## Step 1: Launch Ubuntu EC2 Instance

Create an Ubuntu EC2 instance and configure the Security Group with the following inbound rules:

```text
22  SSH
80  HTTP
```

---

## Step 2: Install Nginx

Update the package repository and install Nginx.

```bash
sudo apt update

sudo apt install nginx -y
```

Verify the service status:

```bash
systemctl status nginx
```

Open the public IP address of the EC2 instance:

```text
http://PUBLIC-IP
```

Expected output:

```text
Welcome to nginx!
```

---

## Step 3: Install PHP and PHP-FPM

Install PHP and the MySQL extension.

```bash
sudo apt install php-fpm php-mysql -y
```

Verify PHP installation:

```bash
php -v
```

Check PHP-FPM status:

```bash
systemctl status php8.5-fpm
```

> Note: The PHP-FPM version may vary depending on the Ubuntu release.

---

## Step 4: Install MySQL

Install MySQL Server.

```bash
sudo apt install mysql-server -y
```

Verify the MySQL service:

```bash
systemctl status mysql
```

Login to MySQL:

```bash
sudo mysql
```

---

## Step 5: Create Database

Create the application database and users table.

```sql
CREATE DATABASE userdb;

USE userdb;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);
```

Verify table creation:

```sql
SHOW TABLES;
```

Exit MySQL:

```sql
exit
```

### Create Database User

Login again:

```bash
sudo mysql
```

Create application user:

```sql
CREATE USER 'appuser'@'localhost'
IDENTIFIED BY 'AppPassword123!';
```

Grant permissions:

```sql
GRANT ALL PRIVILEGES
ON userdb.*
TO 'appuser'@'localhost';
```

Apply privileges:

```sql
FLUSH PRIVILEGES;
```

Verify:

```sql
SELECT user, host FROM mysql.user;
```

Expected output:

```text
+---------+-----------+
| user    | host      |
+---------+-----------+
| appuser | localhost |
| root    | localhost |
+---------+-----------+
```

---

## Step 6: Create Project Directory

Create the application directory:

```bash
sudo mkdir -p /var/www/html/project
```

Move the application files:

```text
db.php
register.php
login.php
logout.php
home.php
index.html
register.html
```

To:

```bash
/var/www/html/project
```

---

## Step 7: Configure Nginx

Edit the default Nginx configuration:

```bash
sudo vi /etc/nginx/sites-available/default
```

Replace the contents with:

```nginx
server {

    listen 80;

    root /var/www/html/project;

    index index.html index.php;

    server_name _;

    location / {
        try_files $uri $uri/ =404;
    }

    location ~ \.php$ {

        include snippets/fastcgi-php.conf;

        fastcgi_pass unix:/run/php/php8.5-fpm.sock;

    }
}
```

Verify the PHP socket:

```bash
ls /run/php/
```

Use the appropriate socket file if the PHP version differs.

---

## Step 8: Test and Reload Nginx

Validate the configuration:

```bash
sudo nginx -t
```

Expected output:

```text
syntax is ok
test is successful
```

Reload Nginx:

```bash
sudo systemctl reload nginx
```

---

## Step 9: Configure File Permissions

Set ownership:

```bash
sudo chown -R www-data:www-data /var/www/html/project
```

Set permissions:

```bash
sudo chmod -R 755 /var/www/html/project
```

---

## Step 10: Access the Application

Open:

```text
http://PUBLIC-IP/index.html
```

Expected page:

```text
Login Page
```

---

## Step 11: End-to-End Validation

### User Registration

Register a user using:

```text
Username: test
Email: test@test.com
Password: password123
```

Click **Register**.

---

### Verify Database Records

Login to MySQL:

```bash
sudo mysql
```

Run:

```sql
USE userdb;

SELECT * FROM users;
```

Expected output:

```text
+----+----------+----------------+
| id | username | email          |
+----+----------+----------------+
| 1  | test     | test@test.com  |
+----+----------+----------------+
```

This confirms successful communication between the PHP application and MySQL database.

```text
PHP
 ↓
MySQL
```

---

### User Login

Login using:

```text
Email: test@test.com
Password: password123
```

Expected behavior:

* Successful authentication
* Redirect to `home.php`

Expected output:

```text
Welcome test

Login Successful
```

---

## Architecture Diagram

```text
User Browser
      │
      ▼
Nginx (Port 80)
      │
      ▼
PHP-FPM
      │
      ▼
PHP Application
      │
      ▼
MySQL Database
```

---

## Validation Checklist

* [x] EC2 instance launched successfully
* [x] Nginx installed and accessible
* [x] PHP-FPM configured correctly
* [x] MySQL database created
* [x] Application files deployed
* [x] User registration working
* [x] User records stored in MySQL
* [x] User authentication working
* [x] End-to-end application validation completed

---

## Screenshots

### Login Page

![Login Page](images/login-page.png)

### Registration Page

![Registration Page](images/register-page.png)

### User Registration data

![Database entry](images/db.png)

### Successful Login

![Login Success](images/login-success.png)
