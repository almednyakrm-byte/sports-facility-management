CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE accommodations (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE services (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE schedules (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE user_accommodations (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  accommodation_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (accommodation_id),
  CONSTRAINT fk_user_accommodations_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_accommodations_accommodation FOREIGN KEY (accommodation_id) REFERENCES accommodations (id)
);

CREATE TABLE user_services (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (service_id),
  CONSTRAINT fk_user_services_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_services_service FOREIGN KEY (service_id) REFERENCES services (id)
);

CREATE TABLE user_schedules (
  id INT AUTO_INCREMENT,
  user_id INT NOT NULL,
  schedule_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY (user_id),
  KEY (schedule_id),
  CONSTRAINT fk_user_schedules_user FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT fk_user_schedules_schedule FOREIGN KEY (schedule_id) REFERENCES schedules (id)
);

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO accommodations (name, description)
VALUES ('Room 1', 'A comfortable room with a bed and a desk'),
       ('Room 2', 'A cozy room with a bed and a TV'),
       ('Room 3', 'A spacious room with a bed and a balcony');

INSERT INTO services (name, description)
VALUES ('Food Service', 'A service that provides food to customers'),
       ('Cleaning Service', 'A service that provides cleaning to customers'),
       ('Security Service', 'A service that provides security to customers');

INSERT INTO schedules (name, description)
VALUES ('Schedule 1', 'A schedule for customers to book'),
       ('Schedule 2', 'A schedule for customers to book'),
       ('Schedule 3', 'A schedule for customers to book');