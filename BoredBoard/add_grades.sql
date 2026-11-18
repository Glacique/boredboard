
ALTER TABLE `classes` ADD COLUMN `grade` varchar(3) DEFAULT NULL;

UPDATE `classes` SET `grade` = 'B+' WHERE `id` = 1;
UPDATE `classes` SET `grade` = 'A'  WHERE `id` = 2;
UPDATE `classes` SET `grade` = 'A-' WHERE `id` = 3;
UPDATE `classes` SET `grade` = 'A'  WHERE `id` = 4;
UPDATE `classes` SET `grade` = 'A-' WHERE `id` = 5;
UPDATE `classes` SET `grade` = 'B'  WHERE `id` = 6;
UPDATE `classes` SET `grade` = 'A'  WHERE `id` = 7;
UPDATE `classes` SET `grade` = 'B+' WHERE `id` = 8;
