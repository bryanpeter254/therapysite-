USE therapy;
ALTER TABLE articles ADD category VARCHAR(40) NOT NULL DEFAULT 'Inner Child';
ALTER TABLE bookings ADD kind VARCHAR(10) NOT NULL DEFAULT 'session', ADD status VARCHAR(10) NOT NULL DEFAULT 'pending', ADD fee INT NOT NULL DEFAULT 0;
CREATE TABLE testimonials (id INT AUTO_INCREMENT PRIMARY KEY, label VARCHAR(80) NOT NULL, quote TEXT NOT NULL, stars TINYINT NOT NULL);
INSERT INTO articles (category, title, body) VALUES
('Anxiety','When your mind will not rest','Anxiety often tries to protect us by preparing for every danger. Notice the worry, breathe out slowly, and ask what is true right now. If it keeps disturbing your sleep, work or relationships, it is worth talking to a professional.'),
('Relationships','Why small things can feel so big','A late reply or a sharp tone can touch an old fear of being left or not mattering. Before reacting, pause and ask how old you feel in that moment. Then say what you need in simple words.'),
('Trauma','Healing does not have to be rushed','Painful experiences can stay in the body and mind long after they end. You do not need to tell everything at once. Safety and trust come first, and healing can move at your pace.'),
('Self-Love','Speaking to yourself with kindness','Listen to how you talk to yourself after a mistake. Would you say the same to a child? Try one gentler sentence, such as: I am learning, and I can try again.');
