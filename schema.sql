CREATE DATABASE IF NOT EXISTS therapy CHARACTER SET utf8mb4;
USE therapy;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL, role ENUM('client','admin') NOT NULL DEFAULT 'client');
CREATE TABLE slots (id INT AUTO_INCREMENT PRIMARY KEY, starts_at DATETIME NOT NULL UNIQUE, is_open TINYINT NOT NULL DEFAULT 1);
CREATE TABLE bookings (id INT AUTO_INCREMENT PRIMARY KEY, slot_id INT NOT NULL UNIQUE, user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (slot_id) REFERENCES slots(id), FOREIGN KEY (user_id) REFERENCES users(id));
CREATE TABLE articles (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL, body TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
INSERT INTO articles (title, body) VALUES ('What is inner child healing?',
'Many of the ways we react as adults were learned when we were young. Inner child work gently explores those early experiences and unmet needs, so that you can respond to yourself with more care today.');
ALTER TABLE articles ADD category VARCHAR(40) NOT NULL DEFAULT 'Inner Child';
ALTER TABLE bookings ADD kind VARCHAR(10) NOT NULL DEFAULT 'session', ADD status VARCHAR(10) NOT NULL DEFAULT 'pending', ADD fee INT NOT NULL DEFAULT 0;
CREATE TABLE testimonials (id INT AUTO_INCREMENT PRIMARY KEY, label VARCHAR(80) NOT NULL, quote TEXT NOT NULL, stars TINYINT NOT NULL);
INSERT INTO articles (category, title, body) VALUES
('Anxiety','When your mind will not rest','Anxiety often tries to protect us by preparing for every danger. Notice the worry, breathe out slowly, and ask what is true right now. If it keeps disturbing your sleep, work or relationships, it is worth talking to a professional.'),
('Relationships','Why small things can feel so big','A late reply or a sharp tone can touch an old fear of being left or not mattering. Before reacting, pause and ask how old you feel in that moment. Then say what you need in simple words.'),
('Trauma','Healing does not have to be rushed','Painful experiences can stay in the body and mind long after they end. You do not need to tell everything at once. Safety and trust come first, and healing can move at your pace.'),
('Self-Love','Speaking to yourself with kindness','Listen to how you talk to yourself after a mistake. Would you say the same to a child? Try one gentler sentence, such as: I am learning, and I can try again.');
