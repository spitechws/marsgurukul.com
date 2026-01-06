CREATE TABLE IF NOT EXISTS `current_openings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `post_name` varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `number_of_posts` int NOT NULL DEFAULT '1',
  `status` int NOT NULL DEFAULT '1' COMMENT '0=Inactive,1=Active',
  `sequence_no` int NOT NULL DEFAULT '1',
  `created_date` datetime NOT NULL,
  `created_by` int DEFAULT NULL,
  `edited_date` datetime NOT NULL,
  `edited_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Framework Table';

