CREATE DATABASE IF NOT EXISTS mtaa;
USE mtaa;

-- USERS

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('user','owner','admin') DEFAULT 'user',
    status ENUM('active','blocked') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- CATEGORIES

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- BUSINESSES

CREATE TABLE businesses (
    id INT AUTO_INCREMENT PRIMARY KEY,

    owner_id INT NOT NULL,

    business_name VARCHAR(255) NOT NULL,

    category_id INT,

    logo VARCHAR(255),

    description TEXT,

    phone VARCHAR(20),

    whatsapp VARCHAR(20),

    email VARCHAR(100),

    website VARCHAR(255),

    address TEXT,

    city VARCHAR(100),

    area VARCHAR(100),

    latitude DECIMAL(10,8),

    longitude DECIMAL(11,8),

    rating DECIMAL(2,1) DEFAULT 0,

    views INT DEFAULT 0,

    verified TINYINT(1) DEFAULT 0,

    featured TINYINT(1) DEFAULT 0,

    status ENUM(
        'pending',
        'approved',
        'rejected'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(owner_id)
    REFERENCES users(id),

    FOREIGN KEY(category_id)
    REFERENCES categories(id)
);

-- REVIEWS

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT NOT NULL,

    user_id INT NOT NULL,

    rating INT NOT NULL,

    review TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(business_id)
    REFERENCES businesses(id),

    FOREIGN KEY(user_id)
    REFERENCES users(id)
);

-- LEADS

CREATE TABLE leads (
    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT NOT NULL,

    user_id INT,

    name VARCHAR(100),

    phone VARCHAR(20),

    email VARCHAR(100),

    message TEXT,

    status ENUM(
        'new',
        'contacted',
        'closed'
    ) DEFAULT 'new',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(business_id)
    REFERENCES businesses(id)
);

-- GALLERY

CREATE TABLE business_gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT NOT NULL,

    image VARCHAR(255),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY(business_id)
    REFERENCES businesses(id)
);

-- FAVORITES

CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    business_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- BUSINESS HOURS

CREATE TABLE business_hours (
    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT NOT NULL,

    day_name VARCHAR(20),

    open_time TIME,

    close_time TIME,

    FOREIGN KEY(business_id)
    REFERENCES businesses(id)
);

-- PREMIUM SUBSCRIPTIONS

CREATE TABLE subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT NOT NULL,

    plan ENUM(
        'basic',
        'featured',
        'premium'
    ) DEFAULT 'basic',

    amount DECIMAL(10,2),

    start_date DATETIME,

    end_date DATETIME,

    status ENUM(
        'pending',
        'paid',
        'expired'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- PAYMENTS

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,

    business_id INT,

    amount DECIMAL(10,2),

    phone VARCHAR(20),

    mpesa_receipt VARCHAR(100),

    status ENUM(
        'pending',
        'success',
        'failed'
    ) DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);