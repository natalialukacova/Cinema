-- Cinema database setup

SET default_storage_engine = 'InnoDB';

DROP DATABASE IF EXISTS cinema_project;
CREATE DATABASE cinema_project;
USE cinema_project;


-- Store company addresses in separate fields
CREATE TABLE Address
(
    addressID INT NOT NULL AUTO_INCREMENT,
    street VARCHAR(150) NOT NULL,
    houseNumber VARCHAR(20),
    postalCode VARCHAR(20) NOT NULL,
    city VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,

    PRIMARY KEY (addressID)
);


-- Store the company information displayed on the website

CREATE TABLE Company
(
    companyID INT NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(30),
    addressID INT NULL,

    PRIMARY KEY (companyID),

    FOREIGN KEY (addressID)
        REFERENCES Address (addressID)
);


-- Store the movies offered by the cinema

CREATE TABLE Movie
(
    movieID INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    releaseDate DATE NOT NULL,
    durationMinutes INT NOT NULL,
    description TEXT,
    ageRating VARCHAR(10) NOT NULL,
    imageURL VARCHAR(500),

    PRIMARY KEY (movieID),

    CHECK (durationMinutes > 0)
);


-- Store customer and administrator accounts

CREATE TABLE UserAccount
(
    userID INT NOT NULL AUTO_INCREMENT,
    firstName VARCHAR(100) NOT NULL,
    lastName VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NOT NULL,
    userRank INT NOT NULL DEFAULT 1,

    PRIMARY KEY (userID)
);


-- Store the different cinema venues

CREATE TABLE Venue
(
    venueID INT NOT NULL AUTO_INCREMENT,
    companyID INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    description TEXT,
    isActive BOOLEAN NOT NULL DEFAULT TRUE,

    PRIMARY KEY (venueID),

    FOREIGN KEY (companyID)
        REFERENCES Company (companyID)
);


-- Store the opening hours for each day

CREATE TABLE OpeningHour
(
    openingHourID INT NOT NULL AUTO_INCREMENT,
    companyID INT NOT NULL,
    dayOfWeek INT NOT NULL,
    opensAt TIME,
    closesAt TIME,
    isClosed BOOLEAN NOT NULL DEFAULT FALSE,

    PRIMARY KEY (openingHourID),

    UNIQUE (companyID, dayOfWeek),

    FOREIGN KEY (companyID)
        REFERENCES Company (companyID),

    CHECK (dayOfWeek BETWEEN 1 AND 7)
);


-- Store news articles shown on the website

CREATE TABLE News
(
    newsID INT NOT NULL AUTO_INCREMENT,
    companyID INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    publishedAt DATETIME,
    imageURL VARCHAR(500),
    isPublished BOOLEAN NOT NULL DEFAULT FALSE,

    PRIMARY KEY (newsID),

    FOREIGN KEY (companyID)
        REFERENCES Company (companyID)
);


-- Store the seats belonging to each venue

CREATE TABLE Seat
(
    seatID INT NOT NULL AUTO_INCREMENT,
    venueID INT NOT NULL,
    rowLabel VARCHAR(10) NOT NULL,
    seatNumber INT NOT NULL,
    seatType VARCHAR(30) NOT NULL DEFAULT 'standard',
    isAccessible BOOLEAN NOT NULL DEFAULT FALSE,

    PRIMARY KEY (seatID),

    UNIQUE (venueID, rowLabel, seatNumber),

    FOREIGN KEY (venueID)
        REFERENCES Venue (venueID),

    CHECK (seatNumber > 0)
);


-- Store the scheduled movie showings

CREATE TABLE Showing
(
    showingID INT NOT NULL AUTO_INCREMENT,
    movieID INT NOT NULL,
    venueID INT NOT NULL,
    startDateTime DATETIME NOT NULL,
    basePrice DECIMAL(10, 2) NOT NULL,
    isPremiere BOOLEAN NOT NULL DEFAULT FALSE,
    status VARCHAR(30) NOT NULL DEFAULT 'scheduled',

    PRIMARY KEY (showingID),

    UNIQUE (venueID, startDateTime),

    FOREIGN KEY (movieID)
        REFERENCES Movie (movieID),

    FOREIGN KEY (venueID)
        REFERENCES Venue (venueID),

    CHECK (basePrice >= 0),

    CHECK (
        status IN ('scheduled', 'cancelled', 'completed')
    )
);


-- Store bookings made by users

CREATE TABLE Booking
(
    bookingID INT NOT NULL AUTO_INCREMENT,
    userID INT NOT NULL,
    showingID INT NOT NULL,
    bookedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',
    totalPrice DECIMAL(10, 2) NOT NULL DEFAULT 0.00,

    PRIMARY KEY (bookingID),

    FOREIGN KEY (userID)
        REFERENCES UserAccount (userID),

    FOREIGN KEY (showingID)
        REFERENCES Showing (showingID),

    CHECK (totalPrice >= 0),

    CHECK (
        status IN ('pending', 'confirmed', 'cancelled', 'completed')
    )
);


-- Connect each booking with its selected seats

CREATE TABLE BookingSeat
(
    bookingID INT NOT NULL,
    seatID INT NOT NULL,

    PRIMARY KEY (bookingID, seatID),

    FOREIGN KEY (bookingID)
        REFERENCES Booking (bookingID),

    FOREIGN KEY (seatID)
        REFERENCES Seat (seatID)
);


-- Store payment information for a booking

CREATE TABLE Payment
(
    paymentID INT NOT NULL AUTO_INCREMENT,
    bookingID INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    paidAt DATETIME,
    method VARCHAR(30) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'pending',

    PRIMARY KEY (paymentID),

    UNIQUE (bookingID),

    FOREIGN KEY (bookingID)
        REFERENCES Booking (bookingID),

    CHECK (amount >= 0),

    CHECK (
        status IN ('pending', 'paid', 'failed', 'refunded')
    )
);


-- Store invoices created for bookings

CREATE TABLE Invoice
(
    invoiceNumber INT NOT NULL AUTO_INCREMENT,
    bookingID INT NOT NULL,
    issuedAt DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    totalAmount DECIMAL(10, 2) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'issued',

    PRIMARY KEY (invoiceNumber),

    UNIQUE (bookingID),

    FOREIGN KEY (bookingID)
        REFERENCES Booking (bookingID),

    CHECK (totalAmount >= 0),

    CHECK (
        status IN ('issued', 'paid', 'cancelled')
    )
);


-- Automatically create an invoice for a confirmed booking

CREATE TRIGGER create_invoice_after_booking
AFTER INSERT ON Booking
FOR EACH ROW
INSERT INTO Invoice (
    bookingID,
    totalAmount,
    status
)
SELECT
    NEW.bookingID,
    NEW.totalPrice,
    'issued'
WHERE NEW.status = 'confirmed';


-- Ensure booked seats belong to the showing venue

DELIMITER $$

CREATE TRIGGER validate_booking_seat_venue
BEFORE INSERT ON BookingSeat
FOR EACH ROW
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM Booking b
        JOIN Showing s
            ON b.showingID = s.showingID
        JOIN Seat se
            ON se.seatID = NEW.seatID
        WHERE b.bookingID = NEW.bookingID
          AND s.venueID = se.venueID
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Seat does not belong to the showing venue.';
    END IF;
END$$

DELIMITER ;


-- Provide booking details for the admin overview
CREATE VIEW BookingOverviewView AS
SELECT
    b.bookingID,
    b.bookedAt,
    b.status,
    b.totalPrice,

    u.firstName,
    u.lastName,
    u.email,

    m.title AS movieTitle,
    s.startDateTime,
    v.name AS venueName,

    i.invoiceNumber,

    (
        SELECT COUNT(*)
        FROM BookingSeat bs
        WHERE bs.bookingID = b.bookingID
    ) AS ticketCount

FROM Booking b
JOIN UserAccount u
    ON b.userID = u.userID
JOIN Showing s
    ON b.showingID = s.showingID
JOIN Movie m
    ON s.movieID = m.movieID
JOIN Venue v
    ON s.venueID = v.venueID
LEFT JOIN Invoice i
    ON i.bookingID = b.bookingID;


-- Calculate seat availability for each showing
CREATE VIEW ShowingAvailabilityView AS
SELECT
    availability.*,
    availability.totalSeats - availability.bookedSeats AS availableSeats

FROM (
    SELECT
        s.showingID,
        s.movieID,
        s.venueID,
        s.startDateTime,
        s.basePrice,
        s.isPremiere,
        s.status,

        m.title AS movieTitle,
        v.name AS venueName,
        v.isActive AS venueIsActive,

        (
            SELECT COUNT(*)
            FROM Seat se
            WHERE se.venueID = s.venueID
        ) AS totalSeats,

        (
            SELECT COUNT(*)
            FROM Booking b
            JOIN BookingSeat bs
                ON bs.bookingID = b.bookingID
            WHERE b.showingID = s.showingID
              AND b.status IN ('confirmed', 'completed')
        ) AS bookedSeats

    FROM Showing s
    JOIN Movie m ON m.movieID = s.movieID
    JOIN Venue v ON v.venueID = s.venueID
) AS availability;


-- Speed up searches for upcoming showings
CREATE INDEX idx_showing_status_start
ON Showing (status, startDateTime);

-- Speed up searches for published news
CREATE INDEX idx_news_published_date
ON News (isPublished, publishedAt);
