CREATE DATABASE IF NOT EXISTS recipes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recipes;

CREATE TABLE admins (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(80) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE posts (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 category_id INT UNSIGNED NOT NULL,
 title VARCHAR(180) NOT NULL,
 description TEXT,
 ingredients TEXT,
 instructions TEXT,
 image VARCHAR(500),
 cooking_time INT UNSIGNED DEFAULT 30,
 status ENUM('published','draft') NOT NULL DEFAULT 'published',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_posts_categories FOREIGN KEY(category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories(name) VALUES ('Breakfast'),('Lunch'),('Desserts'),('Healthy');

INSERT INTO posts(category_id,title,description,ingredients,instructions,image,cooking_time,status) VALUES
(1,'Avocado Toast','A quick and colorful breakfast to start your day.','2 slices bread\n1 ripe avocado\nLemon juice\nSalt and pepper','Toast the bread. Mash avocado with lemon, salt and pepper. Spread over toast and serve.','https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=1000&q=80',10,'published'),
(2,'Fresh Garden Salad','A crisp, refreshing salad packed with flavor.','Lettuce\nCherry tomatoes\nCucumber\nOlive oil\nLemon juice','Wash and chop vegetables. Mix in a bowl. Dress with olive oil and lemon juice.','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1000&q=80',15,'published'),
(3,'Berry Pancakes','Soft pancakes topped with fresh berries.','1 cup flour\n1 egg\n3/4 cup milk\nMixed berries','Whisk flour, egg and milk. Cook small portions in a warm pan until golden. Serve with berries.','https://images.unsplash.com/photo-1528207776546-365bb710ee93?auto=format&fit=crop&w=1000&q=80',20,'published'),
(4,'Colorful Buddha Bowl','A balanced bowl with grains and fresh vegetables.','Cooked rice\nChickpeas\nCarrot\nCucumber\nTahini sauce','Arrange rice, chickpeas and vegetables in a bowl. Drizzle with tahini sauce.','https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1000&q=80',25,'published');


