-- =========================================================
-- MTAA V1 DATABASE
-- Version: 1.0
-- Database: mtaa
-- =========================================================

CREATE DATABASE IF NOT EXISTS mtaa
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE mtaa;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS business_analytics;
DROP TABLE IF EXISTS favorites;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS leads;
DROP TABLE IF EXISTS business_gallery;
DROP TABLE IF EXISTS businesses;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- =========================================================
-- USERS
-- =========================================================

CREATE TABLE users (

    id INT AUTO_INCREMENT PRIMARY KEY,

    fullname VARCHAR(150) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    phone VARCHAR(30),

    password VARCHAR(255) NOT NULL,

    role ENUM('admin','owner','user')
    DEFAULT 'user',

    status ENUM('active','inactive')
    DEFAULT 'active',

    created_at TIMESTAMP
    DEFAULT CURRENT_TIMESTAMP

);

-- =========================================================
-- DEFAULT ADMIN ACCOUNT
-- Password: admin123
-- Change immediately after login
-- =========================================================

INSERT INTO users
(
fullname,
email,
phone,
password,
role
)
VALUES
(
'Administrator',
'admin@mtaa.co.ke',
'0700000000',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
'admin'
);
-- =========================================================
-- CATEGORIES
-- =========================================================

CREATE TABLE categories (

    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    slug VARCHAR(120) NOT NULL UNIQUE,

    icon VARCHAR(100) DEFAULT 'fa-solid fa-store',

    description TEXT,

    status ENUM('active','inactive')
    DEFAULT 'active',

    created_at TIMESTAMP
    DEFAULT CURRENT_TIMESTAMP

);

-- =========================================================
-- DEFAULT CATEGORIES
-- =========================================================

INSERT INTO categories
(name, slug, icon) VALUES

('Restaurants','restaurants','fa-solid fa-utensils'),
('Hotels','hotels','fa-solid fa-hotel'),
('Cafes','cafes','fa-solid fa-mug-hot'),
('Bars & Clubs','bars-clubs','fa-solid fa-martini-glass'),
('Juice Shops','juice-shops','fa-solid fa-glass-water'),
('Bakeries','bakeries','fa-solid fa-bread-slice'),

('Hospitals','hospitals','fa-solid fa-hospital'),
('Clinics','clinics','fa-solid fa-user-doctor'),
('Pharmacies','pharmacies','fa-solid fa-prescription-bottle-medical'),
('Laboratories','laboratories','fa-solid fa-flask'),

('Schools','schools','fa-solid fa-school'),
('Colleges','colleges','fa-solid fa-graduation-cap'),
('Universities','universities','fa-solid fa-building-columns'),

('Hardware','hardware','fa-solid fa-screwdriver-wrench'),
('Electronics','electronics','fa-solid fa-tv'),
('Furniture','furniture','fa-solid fa-couch'),
('Supermarkets','supermarkets','fa-solid fa-cart-shopping'),

('Car Dealers','car-dealers','fa-solid fa-car'),
('Garages','garages','fa-solid fa-wrench'),
('Car Wash','car-wash','fa-solid fa-soap'),
('Tyre Shops','tyre-shops','fa-solid fa-circle'),

('Banks','banks','fa-solid fa-building'),
('Insurance','insurance','fa-solid fa-shield-halved'),
('SACCOs','saccos','fa-solid fa-piggy-bank'),

('Law Firms','law-firms','fa-solid fa-scale-balanced'),
('Accountants','accountants','fa-solid fa-calculator'),

('Real Estate','real-estate','fa-solid fa-house'),
('Construction','construction','fa-solid fa-helmet-safety'),
('Architects','architects','fa-solid fa-drafting-compass'),

('Electricians','electricians','fa-solid fa-bolt'),
('Plumbers','plumbers','fa-solid fa-faucet'),
('Painters','painters','fa-solid fa-paint-roller'),

('Beauty Salons','beauty-salons','fa-solid fa-scissors'),
('Barber Shops','barber-shops','fa-solid fa-cut'),
('Spas','spas','fa-solid fa-spa'),
('Gyms','gyms','fa-solid fa-dumbbell'),

('Cyber Cafes','cyber-cafes','fa-solid fa-computer'),
('Printing','printing','fa-solid fa-print'),
('Photography','photography','fa-solid fa-camera'),

('Travel Agencies','travel-agencies','fa-solid fa-plane'),
('Courier Services','courier-services','fa-solid fa-truck-fast'),
('Security Services','security-services','fa-solid fa-user-shield'),

('Cleaning Services','cleaning-services','fa-solid fa-broom'),
('Event Planners','event-planners','fa-solid fa-calendar-check'),
('Florists','florists','fa-solid fa-seedling'),
('Pet Shops','pet-shops','fa-solid fa-paw'),

('Churches','churches','fa-solid fa-church'),
('Mosques','mosques','fa-solid fa-mosque'),

('Government Offices','government-offices','fa-solid fa-landmark'),
('NGOs','ngos','fa-solid fa-handshake');
-- =========================================================
-- BUSINESSES
-- =========================================================

CREATE TABLE businesses (

    id INT AUTO_INCREMENT PRIMARY KEY,

    owner_id INT NOT NULL,

    category_id INT NOT NULL,

    business_name VARCHAR(200) NOT NULL,

    slug VARCHAR(220) NOT NULL UNIQUE,

    description TEXT,

    logo VARCHAR(255) DEFAULT NULL,

    cover_image VARCHAR(255) DEFAULT NULL,

    phone VARCHAR(30),

    whatsapp VARCHAR(30),

    email VARCHAR(150),

    website VARCHAR(255),

    address VARCHAR(255),

    city VARCHAR(100),

    area VARCHAR(100),

    latitude DECIMAL(10,8) DEFAULT NULL,

    longitude DECIMAL(11,8) DEFAULT NULL,

    rating DECIMAL(2,1) DEFAULT 0.0,

    total_reviews INT DEFAULT 0,

    views INT DEFAULT 0,

    verified TINYINT(1) DEFAULT 0,

    featured TINYINT(1) DEFAULT 0,

    status ENUM(
        'pending',
        'approved',
        'rejected',
        'suspended'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_business_owner
        FOREIGN KEY (owner_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_business_category
        FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT

);

-- =========================================================
-- INDEXES
-- =========================================================

CREATE INDEX idx_business_slug
ON businesses(slug);

CREATE INDEX idx_business_city
ON businesses(city);

CREATE INDEX idx_business_area
ON businesses(area);

CREATE INDEX idx_business_category
ON businesses(category_id);

CREATE INDEX idx_business_status
ON businesses(status);

CREATE INDEX idx_business_featured
ON businesses(featured);

CREATE INDEX idx_business_verified
ON businesses(verified);
-- =========================================================
-- BUSINESS GALLERY
-- =========================================================

CREATE TABLE business_gallery (

    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT NOT NULL,

    image VARCHAR(255) NOT NULL,

    caption VARCHAR(255) DEFAULT NULL,

    sort_order INT DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_gallery_business
        FOREIGN KEY (business_id)
        REFERENCES businesses(id)
        ON DELETE CASCADE

);

CREATE INDEX idx_gallery_business
ON business_gallery(business_id);
-- =========================================================
-- REVIEWS
-- =========================================================

CREATE TABLE reviews (

    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT NOT NULL,

    user_id INT NOT NULL,

    rating TINYINT NOT NULL,

    review TEXT NOT NULL,

    status ENUM(
        'pending',
        'approved',
        'rejected'
    ) DEFAULT 'approved',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_review_business
        FOREIGN KEY (business_id)
        REFERENCES businesses(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_review_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE

);

CREATE INDEX idx_review_business
ON reviews(business_id);

CREATE INDEX idx_review_user
ON reviews(user_id);
-- =========================================================
-- FAVORITES
-- =========================================================

CREATE TABLE favorites (

    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    business_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_favorite_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_favorite_business
        FOREIGN KEY (business_id)
        REFERENCES businesses(id)
        ON DELETE CASCADE,

    CONSTRAINT uq_favorite
        UNIQUE(user_id, business_id)

);

CREATE INDEX idx_favorite_user
ON favorites(user_id);

CREATE INDEX idx_favorite_business
ON favorites(business_id);