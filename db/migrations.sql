ALTER TABLE marsgurukul.contact CHANGE category title varchar(300) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL;
ALTER TABLE marsgurukul.contact ADD message TEXT NULL;