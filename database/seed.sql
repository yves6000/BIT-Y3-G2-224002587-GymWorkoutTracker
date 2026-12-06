-- Gym Workout Tracker Seed Data
-- Run after database/schema.sql
-- Demo Credentials:
--   Admin:  admin@gmail.com  / Admin123!
--   Member: yves@gmail.com   / Member123!
--   Member: didier@gmail.com   / Member123!
--   Member: jordan@gmail.com / Member123! (new member with 0 workouts)

USE `gym_workout_tracker`;

SET FOREIGN_KEY_CHECKS = 0;
DELETE FROM `workout_sets`;
DELETE FROM `workouts`;
DELETE FROM `exercises`;
DELETE FROM `users`;
ALTER TABLE `workout_sets` AUTO_INCREMENT = 1;
ALTER TABLE `workouts` AUTO_INCREMENT = 1;
ALTER TABLE `exercises` AUTO_INCREMENT = 1;
ALTER TABLE `users` AUTO_INCREMENT = 1;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- 1. Seed Users (bcrypt hashes generated via PHP password_hash)
-- --------------------------------------------------------
INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', '$2y$10$N0/Jcsz8qMnMetohSIsoS.ssBX/JNBhlRPRVcKP7R9ZblhOP503te', 'admin', '2026-08-01 09:00:00'),
(2, 'yves250', 'yves@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-09-10 10:15:00'),
(3, 'didier250', 'didier@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-10-03 14:30:00'),
(4, 'jordan250', 'jordan@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-20 11:45:00'),
(5, 'ella250', 'ella@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-21 08:20:00'),
(6, 'noah250', 'noah@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-21 09:35:00'),
(7, 'maya250', 'maya@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-22 10:10:00'),
(8, 'liam250', 'liam@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-22 12:25:00'),
(9, 'sara250', 'sara@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-23 07:50:00'),
(10, 'ethan250', 'ethan@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-23 11:40:00'),
(11, 'amina250', 'amina@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-24 08:15:00'),
(12, 'leo250', 'leo@gmail.com', '$2y$10$aLsu2.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-24 13:05:00'),
(13, 'zoe250', 'zoe@gmail.com', '.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-25 09:30:00'),
(14, 'sam250', 'sam@gmail.com', '.TLUJldLsDLfKnfNOIeP6IexhgnuqHYCcO3RX.gd5vJ33TKO', 'member', '2026-11-26 10:45:00');

-- --------------------------------------------------------
-- 2. Seed Exercises (16 core exercises across muscle groups)
-- --------------------------------------------------------
INSERT INTO `exercises` (`exercise_id`, `name`, `muscle_group`, `description`) VALUES
(1, 'Barbell Bench Press', 'Chest', 'Compound horizontal pressing movement targeting the pectoralis major, anterior deltoids, and triceps.'),
(2, 'Incline Dumbbell Press', 'Chest', 'Upper-chest focused pressing movement performed on a 30-to-45 degree incline bench for balanced chest development.'),
(3, 'Cable Chest Fly', 'Chest', 'Isolation exercise using cable pulleys to stretch and contract the pectoral muscles through a controlled arc.'),
(4, 'Barbell Deadlift', 'Back', 'Full-body posterior chain compound lift strengthening the erector spinae, lats, glutes, and hamstrings.'),
(5, 'Pull-Ups', 'Back', 'Bodyweight vertical pulling exercise targeting the latissimus dorsi, rhomboids, and biceps.'),
(6, 'Seated Cable Row', 'Back', 'Horizontal rowing movement building mid-back thickness, trapezius strength, and scapular stability.'),
(7, 'Barbell Back Squat', 'Legs', 'Primary lower-body compound lift targeting quadriceps, glutes, hamstrings, and core stability.'),
(8, 'Romanian Deadlift', 'Legs', 'Hip-hinge strength exercise emphasizing the hamstrings and gluteus maximus with controlled eccentric tension.'),
(9, 'Leg Press', 'Legs', 'Machine-based lower-body pressing movement allowing heavy progressive overload on the quads and glutes.'),
(10, 'Overhead Barbell Press', 'Shoulders', 'Standing vertical press building strength and mass across the anterior and lateral deltoids and triceps.'),
(11, 'Dumbbell Lateral Raise', 'Shoulders', 'Targeted isolation exercise focusing on the lateral deltoid head to improve shoulder width.'),
(12, 'Barbell Bicep Curl', 'Arms', 'Classic elbow flexion exercise isolating the biceps brachii with strict torso control.'),
(13, 'Tricep Rope Pushdown', 'Arms', 'Cable isolation movement targeting all three heads of the triceps brachii with full lockout.'),
(14, 'Plank Hold', 'Core', 'Isometric core stabilization exercise engaging the transverse abdominis, obliques, and lower back.'),
(15, 'Hanging Leg Raise', 'Core', 'Dynamic abdominal exercise targeting the lower rectus abdominis and hip flexors.'),
(16, 'Treadmill Interval Run', 'Cardio', 'High-intensity interval conditioning alternating fast running bouts with active recovery walks.');

-- --------------------------------------------------------
-- 3. Seed Workouts (Realistic history for alex_fit and maya_lift)
-- --------------------------------------------------------
INSERT INTO `workouts` (`workout_id`, `user_id`, `workout_date`, `notes`, `duration_minutes`) VALUES
(1, 2, '2026-09-15', 'First baseline push session. Focused on form and tempo.', 50),
(2, 2, '2026-09-22', 'Lower body strength day. Squats felt strong.', 55),
(3, 2, '2026-10-05', 'Upper pull and core accessories.', 60),
(4, 2, '2026-10-14', 'Push day progression — increased bench press load.', 55),
(5, 2, '2026-10-24', 'Leg hypertrophy and Romanian deadlifts.', 65),
(6, 2, '2026-11-04', 'Chest and shoulders strength focus.', 58),
(7, 2, '2026-11-11', 'Back and arms volume session.', 62),
(8, 2, '2026-11-18', 'Heavy squat day plus core finisher.', 60),
(9, 2, '2026-11-23', 'Monday upper push — felt energetic.', 52),
(10, 2, '2026-11-25', 'Mid-week pull & conditioning.', 48),
(11, 3, '2026-10-18', 'Full body intro workout with compound lifts.', 45),
(12, 3, '2026-11-08', 'Glutes, quads, and core training.', 55),
(13, 3, '2026-11-21', 'Upper body push/pull supersets.', 50);

-- --------------------------------------------------------
-- 4. Seed Workout Sets
-- --------------------------------------------------------
INSERT INTO `workout_sets` (`set_id`, `workout_id`, `exercise_id`, `reps`, `weight_kg`, `sets`) VALUES
-- Workout 1 (alex250)
(1, 1, 1, 8, 60.00, 4),
(2, 1, 10, 8, 40.00, 3),
(3, 1, 13, 12, 22.50, 3),
-- Workout 2 (alex250)
(4, 2, 7, 8, 80.00, 4),
(5, 2, 8, 10, 70.00, 3),
(6, 2, 14, 60, 0.00, 3),
-- Workout 3 (alex250)
(7, 3, 4, 5, 110.00, 3),
(8, 3, 5, 8, 0.00, 4),
(9, 3, 12, 10, 30.00, 3),
-- Workout 4 (alex250)
(10, 4, 1, 8, 65.00, 4),
(11, 4, 2, 10, 24.00, 3),
(12, 4, 11, 15, 10.00, 3),
-- Workout 5 (alex250)
(13, 5, 7, 6, 90.00, 4),
(14, 5, 9, 12, 140.00, 3),
(15, 5, 8, 10, 75.00, 3),
-- Workout 6 (alex250)
(16, 6, 1, 6, 70.00, 4),
(17, 6, 3, 12, 17.50, 3),
(18, 6, 10, 8, 42.50, 3),
(19, 6, 11, 15, 12.00, 3),
-- Workout 7 (alex250)
(20, 7, 4, 5, 120.00, 3),
(21, 7, 6, 10, 55.00, 4),
(22, 7, 12, 10, 32.50, 3),
-- Workout 8 (alex250)
(23, 8, 7, 5, 100.00, 4),
(24, 8, 8, 8, 80.00, 3),
(25, 8, 15, 12, 0.00, 3),
-- Workout 9 (alex250)
(26, 9, 1, 8, 72.50, 4),
(27, 9, 2, 10, 26.00, 3),
(28, 9, 13, 12, 25.00, 3),
-- Workout 10 (alex250)
(29, 10, 5, 10, 0.00, 4),
(30, 10, 6, 10, 60.00, 3),
(31, 10, 16, 1, 0.00, 5),
-- Workout 11 (didier250)
(32, 11, 7, 10, 50.00, 3),
(33, 11, 1, 10, 35.00, 3),
(34, 11, 14, 45, 0.00, 3),
-- Workout 12 (didier250)
(35, 12, 7, 8, 60.00, 4),
(36, 12, 8, 10, 50.00, 3),
(37, 12, 9, 12, 100.00, 3),
-- Workout 13 (didier250)
(38, 13, 2, 10, 14.00, 3),
(39, 13, 6, 10, 40.00, 3),
(40, 13, 11, 12, 7.50, 3);
