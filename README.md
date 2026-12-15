# NordFrame Cinema

A cinema website developed for the Web Programming Backend and Databases semester project in the Professional Bachelor in Web Development programme.

**Live website:** https://nordframecinema.dk

## About the Project

NordFrame Cinema is a PHP and MySQL application where visitors can explore movies, showings, venues and cinema news. Registered customers can reserve tickets and access their booking history and invoices. A separate administration area is available for managing cinema content and reviewing bookings.

## Features

- **Public website:** Movie listings and details, showtimes, venues, news and a contact form.
- **Customer accounts:** Registration, login, profile and booking history.
- **Bookings:** Reserve 1–5 tickets for a showing, with automatic seat allocation, booking confirmation and invoice access.
- **Administration:** Manage movies, showings, news, company information and opening hours; review bookings and invoices.
- **Email:** Contact form messages are sent using PHPMailer and SMTP.

The checkout confirms a reservation but does not process online payments. Customers pay at the cinema.

## Technologies

- PHP with object-oriented classes and a layered, MVC-inspired structure
- MySQL and PDO prepared statements
- Composer and PHPMailer
- HTML, CSS and JavaScript

## Project Structure

```text
public/            Web entry point and public assets
routes/            Application routes
src/Controllers/   Request handling
src/Services/      Application rules
src/Repositories/  Database access
src/Models/        Data models
src/Interfaces/    Repository interfaces
views/             PHP page templates
config/            Example configuration files
sql/               Database setup and sample data
```