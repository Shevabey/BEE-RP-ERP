# BeerP-Magang

## Table of Contents
- [Technologies Used](#technologies-used)
- [Installation](#installation)

## Technologies Used
- **Backend**: PHP
- **Frontend**: HTML, CSS, JavaScript
- **Database**: MySQL
- **Server**: XAMPP (Apache)

## Installation

### Prerequisites
- PHP >= 8.1.10
- XAMPP
- Git (optional)

### Steps
1. Clone the repository into xampp/htdocs/:
   ```bash
   git clone https://github.com/fachrisdakbar/beerp-magang.git
   ```
2. Navigate to the project directory:
   ```bash
   cd beerp-magang
   ```
3. Create new database in mysql:
```
create database perfex_db;
```
4. Import ./prefex-db.sql into prefex_db database:
```
mysqldump -u [mysql-username] -p perfex_db < [path/to/perfex-db.sql]
```
5. Copy app config in ./application/config/app-config-example.php to ./application/config/app-config.php and adjust the configuration.
6. Turn on mysql and apache.
7. Access the application in your browser at `http://localhost/beerp-magang`.
8. Login from `http://localhost/beerp-magang/admin/authentication`.
9. Input this credentials:
```
Email: admin@app.com
Password: P@ssw0rd
```
