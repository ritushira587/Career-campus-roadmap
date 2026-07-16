-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 09, 2026 at 06:39 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `careercampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `amount` int(11) DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'maneetreehal', '$2y$12$MrOMGde4oaQ2/I2IMTKI4.6Kuy3dhxXqN2N.sfqvmrq5leDAU2j.q', '2026-03-09 17:12:31');

-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

CREATE TABLE `badges` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `rarity` enum('common','rare','epic','legendary') DEFAULT 'common'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `badges`
--

INSERT INTO `badges` (`id`, `name`, `description`, `icon`, `rarity`) VALUES
(1, 'First Initialization', 'Completed your first learning node.', 'lucide-zap', 'common'),
(2, 'Consistent Operator', 'Maintain a 5-day streak.', 'lucide-calendar', 'rare'),
(3, 'Bug Crusher', 'Complete 5 Bug Bounties.', 'lucide-bug', 'epic'),
(4, 'Architect Emeritus', 'Reach CTO rank.', 'lucide-crown', 'legendary');

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `requirements` varchar(255) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `color` varchar(20) DEFAULT NULL,
  `management_name` varchar(100) DEFAULT NULL,
  `management_role` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`id`, `name`, `description`, `requirements`, `tags`, `color`, `management_name`, `management_role`, `created_at`) VALUES
(1, 'CyberDyne Systems', 'Leading producer of advanced distributed systems and AI infrastructure.', '1500+ Bytes, Rank: Senior Operative', 'Cloud,Scalability', '#3b82f6', 'Dr. Miles Bennett', 'CTO & AI Lead', '2026-03-09 16:54:41'),
(2, 'Anandhish Tech', 'Innovation hub focused on next-gen ERP and custom software solutions.', '1200+ Bytes, Rank: Operative', 'Fullstack,ERP', '#10b981', 'Anishanand', 'MD & CEO', '2026-03-09 16:54:41'),
(3, 'Sentinel Defense', 'Elite cybersecurity firm specializing in binary exploitation and defensive architecture.', '2000+ Bytes, Rank: Elite Operative', 'Security,Binary', '#ef4444', 'Marcus Thorne', 'Security Director', '2026-03-09 16:54:41'),
(4, 'Visionary Labs', 'Frontend focused laboratory creating immersive 60FPS web experiences.', '1000+ Bytes, Rank: Operative', 'UI/UX,Performance', '#8b5cf6', 'Elena Vane', 'Creative Director', '2026-03-09 16:54:41');

-- --------------------------------------------------------

--
-- Table structure for table `daily_quests`
--

CREATE TABLE `daily_quests` (
  `id` int(11) NOT NULL,
  `task` varchar(255) NOT NULL,
  `reward_bytes` int(11) DEFAULT 50,
  `expires_at` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guilds`
--

CREATE TABLE `guilds` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `banner_color` varchar(20) DEFAULT '#38bdf8',
  `tagline` varchar(100) DEFAULT NULL,
  `member_count` int(11) DEFAULT 1,
  `total_bytes` bigint(20) DEFAULT 0,
  `creator_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guilds`
--

INSERT INTO `guilds` (`id`, `name`, `description`, `banner_color`, `tagline`, `member_count`, `total_bytes`, `creator_id`, `created_at`) VALUES
(1, 'Null Pointers', 'Elite backend engineers mastering low-level protocols.', '#ef4444', 'Segfaults are our breakfast.', 1, 0, 1, '2026-03-09 16:54:41'),
(2, 'Pixel Wizards', 'Frontend architects creating immersive UI experiences.', '#8b5cf6', '60FPS or nothing.', 1, 0, 1, '2026-03-09 16:54:41'),
(3, 'Kernel Panic', 'Cybersecurity specialists focused on kernel exploits.', '#10b981', 'Rooting the planet.', 1, 0, 1, '2026-03-09 16:54:41');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `sender_role` enum('user','management') NOT NULL,
  `content` text NOT NULL,
  `is_read` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `skill_id` int(11) DEFAULT NULL,
  `bounty_id` int(11) DEFAULT NULL,
  `question` text NOT NULL,
  `options` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`options`)),
  `correct_answer` varchar(255) NOT NULL,
  `type` enum('mcq','text') DEFAULT 'mcq'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `skill_id`, `bounty_id`, `question`, `options`, `correct_answer`, `type`) VALUES
(1, 1, NULL, 'What does MMU stand for?', '[\"Memory Management Unit\",\"Main Memory Unit\",\"Multi Memory Utility\",\"Mapping Management Unit\"]', 'Memory Management Unit', 'mcq'),
(2, 1, NULL, 'Which component handles address translation?', '[\"ALU\",\"MMU\",\"Control Unit\",\"Register\"]', 'MMU', 'mcq'),
(3, 1, NULL, 'Fragmentation within a page is called?', '[\"Internal Fragmentation\",\"External Fragmentation\",\"Segmented Fragmentation\",\"Logical Fragmentation\"]', 'Internal Fragmentation', 'mcq'),
(4, 1, NULL, 'What is a TLB?', '[\"Translation Lookaside Buffer\",\"Total Logical Base\",\"Target Link Block\",\"Transfer Load Byte\"]', 'Translation Lookaside Buffer', 'mcq'),
(5, 1, NULL, 'The size of a page is usually a power of?', '[\"2\",\"10\",\"8\",\"16\"]', '2', 'mcq'),
(6, 2, NULL, 'What is the process of syncing Virtual DOM to Real DOM?', '[\"Reconciliation\",\"Optimization\",\"Hydration\",\"Rendering\"]', 'Reconciliation', 'mcq'),
(7, 2, NULL, 'One benefit of Virtual DOM is?', '[\"Minimized DOM mutations\",\"Direct hardware access\",\"Faster CSS loading\",\"Better SEO\"]', 'Minimized DOM mutations', 'mcq'),
(8, 2, NULL, 'Which algorithm React uses for Virtual DOM diffing?', '[\"Heuristic O(n)\",\"Binary Search\",\"Quick Sort\",\"Greedy Algorithm\"]', 'Heuristic O(n)', 'mcq'),
(9, 2, NULL, 'What is \"JSX\"?', '[\"JavaScript XML\",\"JSON Syntax X\",\"Java Standard Extension\",\"JavaScript Extra\"]', 'JavaScript XML', 'mcq'),
(10, 2, NULL, 'React re-renders a component when?', '[\"State or Props change\",\"A variable is declared\",\"CSS is updated\",\"User scrolls\"]', 'State or Props change', 'mcq');

-- --------------------------------------------------------

--
-- Table structure for table `ranks`
--

CREATE TABLE `ranks` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `min_bytes` int(11) NOT NULL,
  `icon` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ranks`
--

INSERT INTO `ranks` (`id`, `name`, `min_bytes`, `icon`) VALUES
(1, 'Intern', 0, 'lucide-user'),
(2, 'Junior Developer', 1000, 'lucide-code'),
(3, 'Senior Developer', 5000, 'lucide-terminal'),
(4, 'Tech Lead', 15000, 'lucide-cpu'),
(5, 'VP of Engineering', 30000, 'lucide-layers'),
(6, 'CTO', 50000, 'lucide-shield-check');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `tree_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `learning_content` longtext DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `bytes_reward` int(11) DEFAULT 100,
  `parent_skill_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `tree_id`, `name`, `description`, `learning_content`, `video_url`, `bytes_reward`, `parent_skill_id`) VALUES
(1, 1, 'Kernel Memory Management', 'Systems Architecture & Low Level Paging', '<h3>Deep Dive: Memory Paging</h3><p>Paging is a memory management scheme that eliminates the need for contiguous allocation of physical memory. This scheme permits the physical address space of a process to be non-contiguous.</p><ul><li><b>Pages</b>: Logical memory blocks.</li><li><b>Frames</b>: Physical memory blocks.</li><li><b>Page Table</b>: Map between pages and frames.</li></ul>', 'https://www.youtube.com/embed/nBNpUoF7vMA', 100, NULL),
(2, 2, 'React Virtual DOM', 'Frontend Orchestration & Optimization', '<h3>Virtual DOM Mechanics</h3><p>The Virtual DOM is a programming concept where an ideal, or \"virtual\", representation of a UI is kept in memory and synced with the \"real\" DOM by a library such as ReactDOM. This process is called reconciliation.</p>', 'https://www.youtube.com/embed/7YhdqIR2Yzo', 100, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `skill_trees`
--

CREATE TABLE `skill_trees` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skill_trees`
--

INSERT INTO `skill_trees` (`id`, `name`, `description`) VALUES
(1, 'Systems Architect', 'Master the foundations of hardware, OS, and distributed systems.'),
(2, 'Frontend Visionary', 'Craft pixel-perfect experiences and advanced UI logic.'),
(3, 'Security Sentinel', 'Defend the digital realm through offensive and defensive security.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT 'default.png',
  `total_bytes` int(11) DEFAULT 0,
  `bug_bounties` int(11) DEFAULT 0,
  `rank_id` int(11) DEFAULT 1,
  `current_streak` int(11) DEFAULT 0,
  `last_activity` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_admin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_pic`, `total_bytes`, `bug_bounties`, `rank_id`, `current_streak`, `last_activity`, `created_at`, `is_admin`) VALUES
(1, 'Ainsh anand', 'anand.anish12102006@gmail.com', '$2y$10$vn/.JYOkqLAvEDL6Pcw/lOk6ypxvLpHHxJD/UJ8SE5F9VLfXFzQd2', 'default.png', 0, 0, 1, 0, NULL, '2026-03-09 16:51:36', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_badges`
--

CREATE TABLE `user_badges` (
  `user_id` int(11) NOT NULL,
  `badge_id` int(11) NOT NULL,
  `unlocked_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_guilds`
--

CREATE TABLE `user_guilds` (
  `user_id` int(11) NOT NULL,
  `guild_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_progress`
--

CREATE TABLE `user_progress` (
  `user_id` int(11) NOT NULL,
  `skill_id` int(11) NOT NULL,
  `status` enum('locked','available','completed') DEFAULT 'locked',
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `badges`
--
ALTER TABLE `badges`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `daily_quests`
--
ALTER TABLE `daily_quests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guilds`
--
ALTER TABLE `guilds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- Indexes for table `ranks`
--
ALTER TABLE `ranks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tree_id` (`tree_id`),
  ADD KEY `parent_skill_id` (`parent_skill_id`);

--
-- Indexes for table `skill_trees`
--
ALTER TABLE `skill_trees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `rank_id` (`rank_id`);

--
-- Indexes for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD PRIMARY KEY (`user_id`,`badge_id`),
  ADD KEY `badge_id` (`badge_id`);

--
-- Indexes for table `user_guilds`
--
ALTER TABLE `user_guilds`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `guild_id` (`guild_id`);

--
-- Indexes for table `user_progress`
--
ALTER TABLE `user_progress`
  ADD PRIMARY KEY (`user_id`,`skill_id`),
  ADD KEY `skill_id` (`skill_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `badges`
--
ALTER TABLE `badges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `daily_quests`
--
ALTER TABLE `daily_quests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guilds`
--
ALTER TABLE `guilds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `ranks`
--
ALTER TABLE `ranks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `skill_trees`
--
ALTER TABLE `skill_trees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`);

--
-- Constraints for table `skills`
--
ALTER TABLE `skills`
  ADD CONSTRAINT `skills_ibfk_1` FOREIGN KEY (`tree_id`) REFERENCES `skill_trees` (`id`),
  ADD CONSTRAINT `skills_ibfk_2` FOREIGN KEY (`parent_skill_id`) REFERENCES `skills` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`rank_id`) REFERENCES `ranks` (`id`);

--
-- Constraints for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `user_badges_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_badges_ibfk_2` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`);

--
-- Constraints for table `user_guilds`
--
ALTER TABLE `user_guilds`
  ADD CONSTRAINT `user_guilds_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_guilds_ibfk_2` FOREIGN KEY (`guild_id`) REFERENCES `guilds` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_progress`
--
ALTER TABLE `user_progress`
  ADD CONSTRAINT `user_progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_progress_ibfk_2` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
