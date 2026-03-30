CREATE DATABASE IF NOT EXISTS travel_db;
USE travel_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS popular_destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    trips_count INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS deals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    country VARCHAR(100) NOT NULL,
    title VARCHAR(255) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    rating DECIMAL(2,1) NOT NULL,
    original_price INT NOT NULL,
    sale_price INT NOT NULL,
    is_flash_sale BOOLEAN DEFAULT FALSE,
    image_url VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_id INT NOT NULL,
    trip_title VARCHAR(255) NOT NULL,
    trip_price INT NOT NULL,
    passenger_name VARCHAR(100) NOT NULL,
    passenger_email VARCHAR(100) NOT NULL,
    passenger_phone VARCHAR(20) NOT NULL,
    booking_date DATE NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO popular_destinations (name, image_url, trips_count) VALUES
('Goa', 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=800&auto=format&fit=crop', 24),
('Kerala', 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=800&auto=format&fit=crop', 18),
('Rajasthan', 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=800&auto=format&fit=crop', 21),
('Ladakh', 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800', 15);

INSERT INTO deals (country, title, duration, rating, original_price, sale_price, is_flash_sale, image_url) VALUES
('Goa', 'Goa Beach Retreat & Historic Churches', '5 days', 4.8, 55000, 38500, TRUE, 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=800&auto=format&fit=crop'),
('Kerala', 'Kerala Backwaters & Munnar Hills', '7 days', 4.9, 65000, 45000, TRUE, 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=800&auto=format&fit=crop'),
('Rajasthan', 'Rajasthan Royal Forts & Desert Safari', '9 days', 4.7, 75000, 52500, TRUE, 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=800&auto=format&fit=crop'),
('Ladakh', 'Ladakh Monasteries & Pangong Lake', '8 days', 4.6, 85000, 59500, FALSE, 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800'),
('Himachal Pradesh', 'Himachal Snow Peaks & Valley Tour', '10 days', 4.9, 82000, 59500, FALSE, 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?q=80&w=800&auto=format&fit=crop'),
('India', 'Golden Triangle: Delhi, Agra & Jaipur', '8 days', 4.7, 68000, 45000, TRUE, 'https://images.pexels.com/photos/1603650/pexels-photo-1603650.jpeg?auto=compress&cs=tinysrgb&w=1000');
