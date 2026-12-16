# Hotel Reservation System

A PHP and MySQL hotel booking project with separate views for guests and administrators. Guests can browse rooms, select dates and see the stay total calculated from the nightly rate. The booking form offers separate actions to save a reservation or download a PDF.

## Project guide

| Area | Implementation |
| --- | --- |
| Accounts | [Signup.php](Signup.php) and [Signin.php](Signin.php) handle registration and sign-in for the guest and admin flows. |
| Room selection | [booking.php](booking.php) displays rooms and calculates the total in JavaScript. |
| Booking and PDF | [fpdf.php](fpdf.php) handles the form, writes reservations with PDO and generates PDF summaries using FPDF. |
| Guest dashboard | [dashbord.php](dashbord.php) lists bookings matching a reservation name. |
| Admin dashboard | [dashbordadmin.php](dashbordadmin.php) lists all reservations. |

## Run locally

Use PHP with the PDO MySQL driver, MySQL, Git and the FPDF library. Use fictional guest details for local testing.

```sh
git clone https://github.com/Dian77com/Hotel-Rezervation.git
cd Hotel-Rezervation
```

### 1. Install FPDF

Download [FPDF](https://www.fpdf.org/) and extract the library into a new `fpdf/` directory at the repository root. Keep its `font/` directory alongside the library file.

- `fpdf.php` is the project's booking handler. Keep this file in place.
- `fpdf/fpdf.php` is the external library required by the handler, including when saving a booking.

### 2. Prepare MySQL

Run this starter schema in a local MySQL client. The names match the existing queries, including `Rezervationname`.

```sql
CREATE DATABASE IF NOT EXISTS adminuser CHARACTER SET utf8mb4;
USE adminuser;

CREATE TABLE IF NOT EXISTS tbl1 (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Username VARCHAR(100) UNIQUE,
    Email VARCHAR(255),
    Password VARCHAR(255),
    Type VARCHAR(20) DEFAULT 'User'
);

CREATE TABLE IF NOT EXISTS tbl2 (
    Id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    Rezervationname VARCHAR(150),
    Checkin DATE,
    Checkout DATE,
    Price DECIMAL(12,2),
    Email VARCHAR(255),
    Phonenumber VARCHAR(32),
    Totalprice DECIMAL(12,2)
);
```

Check the connection settings in the PHP files that use `adminuser`. Use the same local MySQL account throughout and keep credentials out of commits.

### 3. Start the app

Some form actions use lowercase filenames. On a case-sensitive filesystem, adjust references to `signup.php` and `signin.php` to match `Signup.php` and `Signin.php` before testing.

From the repository root, run

```sh
php -S 127.0.0.1:8000
```

### 4. Try a booking

1. [Register a guest](http://127.0.0.1:8000/Signup.php) and [sign in](http://127.0.0.1:8000/Signin.php) as **User**.
2. Open [the room list](http://127.0.0.1:8000/booking.php), choose a room and select two nights. Check that the total equals twice the nightly rate.
3. Enter sample guest details and save the booking. Check the guest dashboard for the reservation.
4. To try the PDF separately, fill in the booking form and choose **PDF**. This action downloads a summary without creating another reservation.
