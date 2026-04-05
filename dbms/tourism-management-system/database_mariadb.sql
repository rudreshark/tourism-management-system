CREATE TABLE Packages (
    package_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    distance_km INT NOT NULL,
    base_price DECIMAL(10, 2) NOT NULL
);

CREATE TABLE Bookings (
    booking_id INT PRIMARY KEY AUTO_INCREMENT,
    package_id INT,
    people_count INT NOT NULL,
    transport_type VARCHAR(50) NOT NULL,
    total_cost DECIMAL(10, 2) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    mobile VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    travel_date DATE NOT NULL,
    booking_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (package_id) REFERENCES Packages(package_id)
);

INSERT INTO Packages (name, location, description, distance_km, base_price) VALUES
('Beach Getaway', 'Goa', 'Enjoy a relaxing beach vacation with sun and sand.', 250, 2000),
('Mountain Adventure', 'Himachal Pradesh', 'Experience the thrill of mountain trekking.', 150, 3000),
('Cultural Tour', 'Jaipur', 'Explore the rich heritage and culture of Rajasthan.', 200, 2500),
('Wildlife Safari', 'Ranthambore', 'Get up close with wildlife in their natural habitat.', 300, 4000),
('City Exploration', 'Mumbai', 'Discover the vibrant life of India\'s financial capital.', 100, 1500);
