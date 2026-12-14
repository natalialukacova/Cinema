USE cinema_project;

-- 1) Demo cinema/company
INSERT INTO Company (name, description, email, phone)
SELECT
    'NordFrame Cinema',
    'Welcome to NordFrame Cinema, where great stories come to life on the big screen. Located in Esbjerg, Denmark, our cinema offers a wide selection of films, from thrilling adventures and captivating dramas to exciting science fiction and family-friendly entertainment.

With a comfortable screening hall, a diverse movie programme and an easy online booking system, we aim to make every cinema visit enjoyable and memorable. Whether you''re planning a relaxing evening, a date night or a movie outing with friends, NordFrame Cinema is the perfect place to sit back, unwind and enjoy the magic of film.',
    'info@nordframecinema.dk',
    '+45 12345678'
WHERE NOT EXISTS (
    SELECT 1
    FROM Company
    WHERE email = 'info@nordframecinema.dk'
);

-- Add the demo company address
INSERT INTO Address (
    street,
    houseNumber,
    postalCode,
    city,
    country
)
SELECT
    'Demo Street',
    '1',
    '6700',
    'Esbjerg',
    'Denmark'
WHERE NOT EXISTS (
    SELECT 1
    FROM Address
    WHERE street = 'Demo Street'
      AND houseNumber = '1'
      AND postalCode = '6700'
      AND city = 'Esbjerg'
      AND country = 'Denmark'
);

-- Link the company to its address
UPDATE Company c
SET c.addressID = (
    SELECT a.addressID
    FROM Address a
    WHERE a.street = 'Demo Street'
      AND a.houseNumber = '1'
      AND a.postalCode = '6700'
      AND a.city = 'Esbjerg'
      AND a.country = 'Denmark'
    ORDER BY a.addressID
    LIMIT 1
)
WHERE c.email = 'info@nordframecinema.dk'
  AND c.addressID IS NULL;


-- 2) One active screening room for the demo company
INSERT INTO Venue (companyID, name, description, isActive)
SELECT
    c.companyID,
    'Main Hall',
    'Main cinema screening room',
    1
FROM Company AS c
WHERE c.email = 'info@nordframecinema.dk'
  AND NOT EXISTS (
      SELECT 1 FROM Venue AS v
      WHERE v.companyID = c.companyID
        AND v.name = 'Main Hall'
  );

-- 3) Demo movie, only if it has not already been added manually
-- Existing movies remain unchanged
INSERT INTO Movie (
    title, releaseDate, durationMinutes,
    description, ageRating, imageURL
)
SELECT
    'The Last Signal',
    '2026-05-15',
    138,
    'When a mysterious transmission reaches a remote coastal research station, a team of scientists sets out to discover its origin. What begins as a routine investigation soon reveals secrets buried beneath the ocean. As the signal grows stronger, the team must decide how far they are willing to go to uncover the truth.',
    '12A',
    NULL
WHERE NOT EXISTS (
    SELECT 1 FROM Movie WHERE title = 'The Last Signal'
);

-- 4) 30 seats in Main Hall: rows A, B, C; numbers 1 through 10
INSERT INTO Seat (venueID, rowLabel, seatNumber)
SELECT
    v.venueID,
    r.rowLabel,
    n.seatNumber
FROM Venue AS v
JOIN Company AS c ON c.companyID = v.companyID
CROSS JOIN (
    SELECT 'A' AS rowLabel
    UNION ALL SELECT 'B'
    UNION ALL SELECT 'C'
) AS r
CROSS JOIN (
    SELECT 1 AS seatNumber
    UNION ALL SELECT 2
    UNION ALL SELECT 3
    UNION ALL SELECT 4
    UNION ALL SELECT 5
    UNION ALL SELECT 6
    UNION ALL SELECT 7
    UNION ALL SELECT 8
    UNION ALL SELECT 9
    UNION ALL SELECT 10
) AS n
WHERE c.email = 'info@nordframecinema.dk'
  AND v.name = 'Main Hall'
  AND NOT EXISTS (
      SELECT 1 FROM Seat AS existing
      WHERE existing.venueID = v.venueID
        AND existing.rowLabel = r.rowLabel
        AND existing.seatNumber = n.seatNumber
  );

-- 5) Add a demo showing scheduled for 18:00, three days from today
-- Skip if a future showing already exists to prevent duplicates
INSERT INTO Showing (
    movieID, venueID, startDateTime, basePrice, isPremiere, status
)
SELECT
    m.movieID,
    v.venueID,
    DATE_ADD(DATE_ADD(CURDATE(), INTERVAL 3 DAY), INTERVAL 18 HOUR),
    95.00,
    0,
    'scheduled'
FROM Movie AS m
JOIN Venue AS v ON v.name = 'Main Hall' AND v.isActive = 1
JOIN Company AS c ON c.companyID = v.companyID
WHERE c.email = 'info@nordframecinema.dk'
  AND m.title = 'The Last Signal'
  AND NOT EXISTS (
      SELECT 1 FROM Showing AS s
      WHERE s.movieID = m.movieID
        AND s.venueID = v.venueID
        AND s.status = 'scheduled'
        AND s.startDateTime > NOW()
  )
  AND NOT EXISTS (
      SELECT 1 FROM Showing AS occupied
      WHERE occupied.venueID = v.venueID
        AND occupied.startDateTime =
            DATE_ADD(DATE_ADD(CURDATE(), INTERVAL 3 DAY), INTERVAL 18 HOUR)
  )
ORDER BY m.movieID, v.venueID
LIMIT 1;


-- 6) Additional future showings for testing
-- Skip showings that already exist at the same venue and time
INSERT INTO Showing (
    movieID, venueID, startDateTime, basePrice, isPremiere, status
)
SELECT
    m.movieID,
    v.venueID,
    dates.startDateTime,
    dates.basePrice,
    0,
    'scheduled'
FROM (
    SELECT '2026-11-14 18:00:00' AS startDateTime, 95.00 AS basePrice
    UNION ALL SELECT '2026-11-28 19:00:00', 95.00
    UNION ALL SELECT '2026-12-12 18:00:00', 110.00
    UNION ALL SELECT '2026-12-26 19:00:00', 110.00
    UNION ALL SELECT '2027-01-16 18:00:00', 100.00
    UNION ALL SELECT '2027-02-13 19:00:00', 100.00
    UNION ALL SELECT '2027-03-13 18:00:00', 105.00
    UNION ALL SELECT '2027-04-10 19:00:00', 105.00
) AS dates
JOIN Movie AS m ON m.movieID = (
    SELECT MIN(movieID)
    FROM Movie
    WHERE title = 'The Last Signal'
)
JOIN Venue AS v ON v.venueID = (
    SELECT MIN(v2.venueID)
    FROM Venue AS v2
    JOIN Company AS c2 ON c2.companyID = v2.companyID
    WHERE v2.name = 'Main Hall'
      AND v2.isActive = 1
      AND c2.email = 'info@nordframecinema.dk'
)
WHERE dates.startDateTime > NOW()
  AND NOT EXISTS (
      SELECT 1
      FROM Showing AS s
      WHERE s.venueID = v.venueID
        AND s.startDateTime = dates.startDateTime
  );


-- 7) Opening hours for the demo cinema: Monday-Sunday, 12:00-22:00
INSERT INTO OpeningHour (companyID, dayOfWeek, opensAt, closesAt, isClosed)
SELECT
    c.companyID,
    d.dayOfWeek,
    '12:00:00',
    '22:00:00',
    0
FROM Company AS c
CROSS JOIN (
    SELECT 1 AS dayOfWeek
    UNION ALL SELECT 2
    UNION ALL SELECT 3
    UNION ALL SELECT 4
    UNION ALL SELECT 5
    UNION ALL SELECT 6
    UNION ALL SELECT 7
) AS d
WHERE c.email = 'info@nordframecinema.dk'
  AND NOT EXISTS (
      SELECT 1 FROM OpeningHour AS h
      WHERE h.companyID = c.companyID
        AND h.dayOfWeek = d.dayOfWeek
  );

-- 8) One published news article for the homepage/news page
INSERT INTO News (companyID, title, content, publishedAt, imageURL, isPublished)
SELECT
    c.companyID,
    'Welcome to NordFrame Cinema',
    'Welcome to NordFrame Cinema, where unforgettable stories come to life on the big screen. Our cinema brings together exciting adventures, emotional dramas, thrilling mysteries and entertaining films for the whole family. With a welcoming screening hall and a regularly updated movie program, there is always something new to discover. Explore our collection of films, find a convenient showing and reserve your tickets online.',
    NOW(),
    NULL,
    1
FROM Company AS c
WHERE c.email = 'info@nordframecinema.dk'
  AND NOT EXISTS (
      SELECT 1 FROM News AS n
      WHERE n.companyID = c.companyID
        AND n.title = 'Welcome to NordFrame Cinema'
  );

-- 9) Quick verification queries
-- These SELECT queries show the inserted / existing demo records
SELECT c.companyID, c.name, c.email
FROM Company AS c
WHERE c.email = 'info@nordframecinema.dk';

SELECT v.venueID, v.name, COUNT(s.seatID) AS seatCount
FROM Venue AS v
JOIN Company AS c ON c.companyID = v.companyID
LEFT JOIN Seat AS s ON s.venueID = v.venueID
WHERE c.email = 'info@nordframecinema.dk'
  AND v.name = 'Main Hall'
GROUP BY v.venueID, v.name;

SELECT s.showingID, m.title, v.name AS venueName,
       s.startDateTime, s.basePrice, s.status
FROM Showing AS s
JOIN Movie AS m ON m.movieID = s.movieID
JOIN Venue AS v ON v.venueID = s.venueID
JOIN Company AS c ON c.companyID = v.companyID
WHERE c.email = 'info@nordframecinema.dk'
  AND m.title = 'The Last Signal'
ORDER BY s.startDateTime;