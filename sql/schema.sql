CREATE DATABASE IF NOT EXISTS careercampus;
USE careercampus;

-- Ranks Table
CREATE TABLE IF NOT EXISTS ranks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    min_bytes INT NOT NULL,
    icon VARCHAR(100)
);

INSERT INTO ranks (name, min_bytes, icon) VALUES
('Intern', 0, 'lucide-user'),
('Junior Developer', 1000, 'lucide-code'),
('Senior Developer', 5000, 'lucide-terminal'),
('Tech Lead', 15000, 'lucide-cpu'),
('VP of Engineering', 30000, 'lucide-layers'),
('CTO', 50000, 'lucide-shield-check');

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_pic VARCHAR(255) DEFAULT 'default.png',
    total_bytes INT DEFAULT 0,
    bug_bounties INT DEFAULT 0,
    rank_id INT DEFAULT 1,
    current_streak INT DEFAULT 0,
    last_activity DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_admin TINYINT(1) DEFAULT 0,
    FOREIGN KEY (rank_id) REFERENCES ranks(id)
);

-- Skill Trees Table
CREATE TABLE IF NOT EXISTS skill_trees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    description TEXT
);

INSERT INTO skill_trees (name, description) VALUES
('Systems Architect', 'Master the foundations of hardware, OS, and distributed systems.'),
('Frontend Visionary', 'Craft pixel-perfect experiences and advanced UI logic.'),
('Security Sentinel', 'Defend the digital realm through offensive and defensive security.');

-- Skills Table
CREATE TABLE IF NOT EXISTS skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tree_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    learning_content LONGTEXT, -- Detailed educational material
    video_url VARCHAR(255) NULL, -- YouTube URL
    bytes_reward INT DEFAULT 100,
    parent_skill_id INT NULL,
    FOREIGN KEY (tree_id) REFERENCES skill_trees(id),
    FOREIGN KEY (parent_skill_id) REFERENCES skills(id)
);

-- User Progress Table
CREATE TABLE IF NOT EXISTS user_progress (
    user_id INT NOT NULL,
    skill_id INT NOT NULL,
    status ENUM('locked', 'available', 'completed') DEFAULT 'locked',
    completed_at TIMESTAMP NULL,
    PRIMARY KEY (user_id, skill_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (skill_id) REFERENCES skills(id)
);

-- Logs Table
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type VARCHAR(50) NOT NULL, -- 'bytes_earned', 'rank_up', 'streak_hit'
    amount INT DEFAULT 0,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Badges Table
CREATE TABLE IF NOT EXISTS badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(100),
    rarity ENUM('common', 'rare', 'epic', 'legendary') DEFAULT 'common'
);

INSERT INTO badges (name, description, icon, rarity) VALUES
('First Initialization', 'Completed your first learning node.', 'lucide-zap', 'common'),
('Consistent Operator', 'Maintain a 5-day streak.', 'lucide-calendar', 'rare'),
('Bug Crusher', 'Complete 5 Bug Bounties.', 'lucide-bug', 'epic'),
('Architect Emeritus', 'Reach CTO rank.', 'lucide-crown', 'legendary');

-- User Badges
CREATE TABLE IF NOT EXISTS user_badges (
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    unlocked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (badge_id) REFERENCES badges(id)
);

-- Daily Quests
CREATE TABLE IF NOT EXISTS daily_quests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task VARCHAR(255) NOT NULL,
    reward_bytes INT DEFAULT 50,
    expires_at DATE
);

-- Questions Table (for nodes/skills)
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_id INT,
    bounty_id INT, -- if NULL, it's for a skill
    question TEXT NOT NULL,
    options JSON, -- Array of strings for MCQ
    correct_answer VARCHAR(255) NOT NULL,
    type ENUM('mcq', 'text') DEFAULT 'mcq',
    FOREIGN KEY (skill_id) REFERENCES skills(id)
);

-- Insert sample questions for Skills
INSERT INTO questions (skill_id, question, options, correct_answer) VALUES
(1, 'Which HTML tag is used to define the root of an HTML document?', '["<html>", "<body>", "<head>", "<root>"]', '<html>'),
(2, 'Which CSS property is used to change the text color of an element?', '["fgcolor", "color", "text-color", "palette"]', 'color'),
(3, 'Which keyword is used to declare a block-scoped variable in JavaScript?', '["var", "let", "block", "set"]', 'let');

-- Insert sample questions for Bounties (using a dummy skill_id or just bounty_id logic)
-- Let's add a bounty_id column logic or just use skill_id 0 for general bounties
INSERT INTO questions (bounty_id, question, options, correct_answer) VALUES
(1, 'In CVE-2024-X, what type of memory error is most likely caused by an unchecked dangling pointer?', '["Double Free", "Buffer Overflow", "Use After Free", "Segmentation Fault"]', 'Use After Free');
