# folder structure

project/
│
├── frontend/
│   ├── login.html
│   ├── register.html
│   └── home.html
│
├── backend/
│   ├── server.js
│   ├── package.json
│   └── db.js
│
└── mysql
---

# Step 1: Launch Ubuntu EC2

Security Group:

```text
22  SSH
80  HTTP
```

Connect:

```bash
ssh -i key.pem ubuntu@PUBLIC-IP
```

---

# Step 2: Install Nginx

```bash
sudo apt update

sudo apt install nginx -y
```

Check:

```bash
systemctl status nginx
```

Open:

```text
http://PUBLIC-IP
```

You should see:

```text
Welcome to nginx!
```

---

# Step 3: Install PHP

```bash
sudo apt install php-fpm php-mysql -y
```

Verify:

```bash
php -v
```

Check PHP-FPM:

```bash
systemctl status php8.3-fpm
```

(Ubuntu version may show php8.2-fpm)

---

# Step 4: Install MySQL

```bash
sudo apt install mysql-server -y
```

Check:

```bash
systemctl status mysql
```

Login:

```bash
sudo mysql
```

---

# Step 5: Create Database

Inside MySQL:

```sql
CREATE DATABASE userdb;

USE userdb;

CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(100) NOT NULL,
 email VARCHAR(100) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL
);
```

Verify:

```sql
SHOW TABLES;
```

Exit:

```sql
exit
```
# Create DATABASE USER

```sql
sudo mysql
```

```sql
USE userdb;

CREATE USER 'appuser'@'localhost'
IDENTIFIED BY 'AppPassword123!';
```
then

```sql
GRANT ALL PRIVILEGES
ON userdb.*
TO 'appuser'@'localhost';
```

then
```sql
FLUSH PRIVILEGES;
```
verify:
```sql
SELECT user, host FROM mysql.user;
```
you should see:
```text
+---------+-----------+
| user    | host      |
+---------+-----------+
| appuser | localhost |
| root    | localhost |
+---------+-----------+
```

---

# Step 6: Create Project Folder

```bash
sudo mkdir -p /var/www/html/project
```

Move all files:

```text
db.php
register.php
login.php
logout.php
home.php

index.html
register.html
```

to:

```bash
/var/www/html/project
```

You can use:

```bash
sudo nano filename
```

to create each file.

---

# Step 7: Update Database Connection

Edit:

```bash
sudo nano /var/www/html/project/db.php
```

Change:

```php
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "userdb"
);
```

---

# Step 8: Configure Nginx

Edit:

```bash
sudo nano /etc/nginx/sites-available/default
```

Replace everything with:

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

        fastcgi_pass unix:/run/php/php8.3-fpm.sock;

    }
}
```

If Ubuntu installed PHP 8.2:

```bash
ls /run/php/
```

Use:

```text
php8.2-fpm.sock
```

instead.

---

# Step 9: Test Nginx

```bash
sudo nginx -t
```

Expected:

```text
syntax is ok
test is successful
```

Reload:

```bash
sudo systemctl reload nginx
```

---

# Step 10: Set Permissions

```bash
sudo chown -R www-data:www-data /var/www/html/project

sudo chmod -R 755 /var/www/html/project
```

---

# Step 11: Open Application

Visit:

```text
http://PUBLIC-IP/index.html
```

You should see:

```text
Login Page
```

---

# Step 12: Test End-to-End

### Register

```text
Username: test

Email: test@test.com

Password: password123
```

Click Register.

---

### Verify MySQL

```bash
sudo mysql
```

```sql
USE userdb;

SELECT * FROM users;
```

You should see:

```text
+----+----------+----------------+
| id | username | email          |
+----+----------+----------------+
| 1  | test     | test@test.com  |
+----+----------+----------------+
```

This proves:

```text
PHP
 ↓
MySQL
```

integration works.

---

### Login

Use:

```text
test@test.com
password123
```

You should be redirected to:

```text
home.php
```

and see:

```text
Welcome test

Login Successful
```

---

# Architecture Diagram for Submission

```text
User Browser
      |
      v
Nginx (Port 80)
      |
      v
PHP-FPM
      |
      v
PHP Application
      |
      v
MySQL Database
```

Validation:

1. EC2 instance running
2. Nginx welcome page
3. MySQL database created
4. Registration page
5. User record in MySQL
6. Successful login page

![alt text](<Screenshot 2026-06-02 144727.png>) 
![alt text](<Screenshot 2026-06-02 144835.png>) 
![alt text](<Screenshot 2026-06-02 144933.png>) 
![alt text](<Screenshot 2026-06-02 145410.png>)