SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS notifications,
messages,
conversations,
favorites,
reviews,
booking_status_history,
bookings,
availability,
worker_photos,
services,
worker_trades,
worker_profiles,
trade_categories,
neighborhoods,
users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(30),
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'worker', 'admin') NOT NULL DEFAULT 'customer',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE neighborhoods (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    city VARCHAR(100) NOT NULL DEFAULT 'Accra'
) ENGINE = InnoDB;

CREATE TABLE trade_categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(110) NOT NULL UNIQUE,
    description VARCHAR(255)
) ENGINE = InnoDB;

CREATE TABLE worker_profiles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE,
    neighborhood_id INT UNSIGNED NULL,
    bio TEXT,
    years_experience TINYINT UNSIGNED NOT NULL DEFAULT 0,
    verification_status ENUM(
        'pending',
        'verified',
        'rejected'
    ) NOT NULL DEFAULT 'pending',
    business_name VARCHAR(150),
    service_area VARCHAR(180),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (neighborhood_id) REFERENCES neighborhoods (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE worker_trades (
    worker_id BIGINT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (worker_id, category_id),
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES trade_categories (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE services (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    worker_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    price_from DECIMAL(10, 2),
    price_type ENUM('fixed', 'hourly', 'quote') NOT NULL DEFAULT 'quote',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE worker_photos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    worker_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    caption VARCHAR(180),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE availability (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    worker_id BIGINT UNSIGNED NOT NULL,
    weekday TINYINT UNSIGNED NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id) ON DELETE CASCADE,
    UNIQUE KEY uq_worker_day_time (
        worker_id,
        weekday,
        start_time,
        end_time
    )
) ENGINE = InnoDB;

CREATE TABLE bookings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    worker_id BIGINT UNSIGNED NOT NULL,
    service_id BIGINT UNSIGNED NULL,
    scheduled_at DATETIME NOT NULL,
    estimated_duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 60,
    location VARCHAR(255) NOT NULL,
    customer_note TEXT,
    status ENUM(
        'pending',
        'accepted',
        'rejected',
        'cancelled',
        'completed'
    ) NOT NULL DEFAULT 'pending',
    quoted_price DECIMAL(10, 2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users (id),
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id),
    FOREIGN KEY (service_id) REFERENCES services (id) ON DELETE SET NULL,
    INDEX idx_booking_customer (customer_id, status),
    INDEX idx_booking_worker (
        worker_id,
        scheduled_at,
        status
    )
) ENGINE = InnoDB;

CREATE TABLE booking_status_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id BIGINT UNSIGNED NOT NULL,
    changed_by BIGINT UNSIGNED NOT NULL,
    old_status VARCHAR(20),
    new_status VARCHAR(20) NOT NULL,
    note VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users (id)
) ENGINE = InnoDB;

CREATE TABLE reviews (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_id BIGINT UNSIGNED NOT NULL UNIQUE,
    customer_id BIGINT UNSIGNED NOT NULL,
    worker_id BIGINT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings (id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES users (id),
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id),
    CHECK (rating BETWEEN 1 AND 5)
) ENGINE = InnoDB;

CREATE TABLE favorites (
    customer_id BIGINT UNSIGNED NOT NULL,
    worker_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (customer_id, worker_id),
    FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE conversations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    worker_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_conversation (customer_id, worker_id),
    FOREIGN KEY (customer_id) REFERENCES users (id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES worker_profiles (id) ON DELETE CASCADE
) ENGINE = InnoDB;

CREATE TABLE messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    conversation_id BIGINT UNSIGNED NOT NULL,
    sender_id BIGINT UNSIGNED NOT NULL,
    body TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES conversations (id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_message_conversation (conversation_id, created_at)
) ENGINE = InnoDB;

CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    body VARCHAR(500) NOT NULL,
    link_url VARCHAR(255),
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    INDEX idx_notification_user (user_id, is_read, created_at)
) ENGINE = InnoDB;

INSERT INTO
    neighborhoods (name, city)
VALUES ('East Legon', 'Accra'),
    ('Madina', 'Accra'),
    ('Osu', 'Accra'),
    ('Dansoman', 'Accra'),
    ('Adenta', 'Accra'),
    ('Tema', 'Tema');

INSERT INTO
    trade_categories (name, slug, description)
VALUES (
        'Plumbing',
        'plumbing',
        'Water systems, pipes and fittings'
    ),
    (
        'Electrical',
        'electrical',
        'Electrical installation and repairs'
    ),
    (
        'Carpentry',
        'carpentry',
        'Woodwork, furniture and fittings'
    ),
    (
        'Painting',
        'painting',
        'Interior and exterior painting'
    ),
    (
        'Masonry',
        'masonry',
        'Blockwork, tiling and construction'
    ),
    (
        'Cleaning',
        'cleaning',
        'Home and office cleaning'
    ),
    (
        'Appliance Repair',
        'appliance-repair',
        'Repairs for household appliances'
    ),
    (
        'Hair & Beauty',
        'hair-beauty',
        'Personal care and beauty services'
    );