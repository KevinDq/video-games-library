-- Active: 1777879801527@@127.0.0.1@3306@video_games_library
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE item_category (
    item_id INT,
    category_id INT,
    PRIMARY KEY (item_id, category_id),
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

INSERT INTO items (title, slug, description) VALUES
('The Witcher 3', 'the-witcher-3', 'RPG open world'),
('Cyberpunk 2077', 'cyberpunk-2077', 'Futur dystopique'),
('Elden Ring', 'elden-ring', 'Souls-like en monde ouvert');

INSERT INTO users (username, password)
VALUES ('admin', '$2y$10$wH8K5vRZl8Z0Q9u1u8k9VuWQz8X6jXGQ0r6kXz5sPjvPzXk1Yw1yG');

UPDATE users 
SET password = '$2y$12$4To1vafC32D3ffcB5ruXZ..Ch7A6WT.8ePwjdAdZD71sEgz6sv6MG'
WHERE username = 'admin';

INSERT INTO categories (name, slug) VALUES
('RPG', 'rpg'),
('Open World', 'open-world'),
('Action', 'action'),
('Souls-like', 'souls-like');