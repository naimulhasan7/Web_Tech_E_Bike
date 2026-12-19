# E-Ride Services

A web application for an electric bike and scooter rental service. It has separate areas for **customers**, **station managers** and **admins**, and is built with plain PHP and MySQL in an MVC folder structure.

## Features

**Customer**
- Register, log in and log out
- View and edit the profile, change the password, delete the account
- Search customers live by name or email, and filter by vehicle (Bike / Scooter)
- Dashboard with customer and vehicle counts

**Station manager**
- Register (with a first station) and log in with a username or email
- Add, edit, delete and search stations
- Edit the profile
- Live check for usernames and emails that are already taken

**Admin**
- Dashboard with totals for users, stations, pending requests and revenue
- Manage users: change role, delete, approve or reject manager requests
- Manage stations: add, edit, deactivate, assign a manager
- View payments, update payment status, search transactions
- Edit the profile and change the password

## Built with

- PHP (procedural and class based, `mysqli` with prepared statements)
- MySQL / MariaDB
- HTML, CSS and JavaScript (AJAX with JSON responses)
- PHP sessions and cookies for login and "Remember me"

## Getting started

You need [XAMPP](https://www.apachefriends.org/) with PHP 8.0 or newer.

1. Put the project in the XAMPP web folder as `E-Ride`:

   ```bash
   cd C:/xampp/htdocs
   git clone https://github.com/naimulhasan7/Web_Tech_E_Bike.git E-Ride
   ```

2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, go to **Import**, choose `db/e_ride.sql` and run it once. This creates the `e_ride` database.
4. Open `http://localhost/E-Ride/`.

The project connects to MySQL on `localhost` as `root` with an empty password, which is the XAMPP default. If yours is different, change it in `model/dbConnect.php`, `model/db.php` and `model/dp.php`.

## Creating accounts

The database starts without any users, so register first.

| Role | Register | Log in with |
|---|---|---|
| Customer | Home → Register as Customer | Email and password |
| Station manager | Home → Register as Manager | Username or email, and password |
| Admin | Home → Admin → Register Here, then choose "Admin" under "Create as" | Phone number and password |

## Project structure

```text
E-Ride/
├── controller/    Form handling, validation, sessions and AJAX endpoints
├── model/         Database connections and queries
├── view/          Pages
│   └── admin/     Admin panel pages
├── css/           Stylesheets
├── js/            Client-side validation and AJAX
├── db/
│   └── e_ride.sql Database schema and sample stations
└── index.php      Entry point, opens the home page
```

## Database

Everything is in one database, `e_ride`:

| Used by | Tables |
|---|---|
| Admin | `users`, `station`, `vehicle`, `bike_type`, `booking`, `booking_vehicle`, `ride`, `ride_vehicle`, `payment` |
| Station manager | `manager`, `manager_station` |
| Customer | `customer` |

## Known limitations

- Admin accounts are kept separately from customer and station manager accounts.
- There are no pages for booking a ride yet, so the payments list stays empty until rides and payments are added to the database.
- Maintenance Staff appears on the home page but has no pages yet.
- Anyone can register as an admin, so this project is meant for local and learning use, not for a public server.
