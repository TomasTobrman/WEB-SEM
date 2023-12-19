SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema ttobrman_web
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `ttobrman_web` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_czech_ci ;
USE `ttobrman_web` ;

-- -----------------------------------------------------
-- Table `ttobrman_web`.`role`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `ttobrman_web`.`role` ;

CREATE TABLE IF NOT EXISTS `ttobrman_web`.`role` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `label` VARCHAR(16) NOT NULL,
  `description` TEXT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `ttobrman_web`.`user`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `ttobrman_web`.`user` ;

CREATE TABLE IF NOT EXISTS `ttobrman_web`.`user` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(45) NOT NULL,
  `surname` VARCHAR(45) NOT NULL,
  `phone` VARCHAR(11) NULL,
  `photo` VARCHAR(255) NULL,
  `role_id` INT UNSIGNED NOT NULL DEFAULT 5,
  PRIMARY KEY (`id`),
  INDEX `fk_User_Role_idx` (`role_id` ASC),
  CONSTRAINT `fk_User_Role`
    FOREIGN KEY (`role_id`)
    REFERENCES `ttobrman_web`.`role` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION);


-- -----------------------------------------------------
-- Table `ttobrman_web`.`shift`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `ttobrman_web`.`shift` ;

CREATE TABLE IF NOT EXISTS `ttobrman_web`.`shift` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `start` DATETIME NOT NULL,
  `end` DATETIME NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_Shift_User1_idx` (`user_id` ASC),
  CONSTRAINT `fk_Shift_User1`
    FOREIGN KEY (`user_id`)
    REFERENCES `ttobrman_web`.`user` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `ttobrman_web`.`pet`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `ttobrman_web`.`pet` ;

CREATE TABLE IF NOT EXISTS `ttobrman_web`.`pet` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(45) NOT NULL,
  `date_in` DATE NOT NULL,
  `date_out` DATE NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_Pet_User1_idx` (`user_id` ASC),
  CONSTRAINT `fk_Pet_User1`
    FOREIGN KEY (`user_id`)
    REFERENCES `ttobrman_web`.`user` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `ttobrman_web`.`service`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `ttobrman_web`.`service` ;

CREATE TABLE IF NOT EXISTS `ttobrman_web`.`service` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `label` VARCHAR(45) NOT NULL,
  `description` TEXT NULL,
  `price` DECIMAL(10,2) UNSIGNED NULL,
  `capacity` INT UNSIGNED NULL,
  `availability` TINYINT(1) NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB;


-- -----------------------------------------------------
-- Table `ttobrman_web`.`client_order`
-- -----------------------------------------------------
DROP TABLE IF EXISTS `ttobrman_web`.`client_order` ;

CREATE TABLE IF NOT EXISTS `ttobrman_web`.`client_order` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `time` TIMESTAMP NOT NULL,
  `pet_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NULL,
  `service_id` INT UNSIGNED NULL,
  PRIMARY KEY (`id`),
  INDEX `fk_Order_Pet1_idx` (`pet_id` ASC),
  INDEX `fk_Order_User1_idx` (`user_id` ASC),
  INDEX `fk_Order_Service1_idx` (`service_id` ASC),
  CONSTRAINT `fk_Order_Pet1`
    FOREIGN KEY (`pet_id`)
    REFERENCES `ttobrman_web`.`pet` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Order_User1`
    FOREIGN KEY (`user_id`)
    REFERENCES `ttobrman_web`.`user` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION,
  CONSTRAINT `fk_Order_Service1`
    FOREIGN KEY (`service_id`)
    REFERENCES `ttobrman_web`.`service` (`id`)
    ON DELETE NO ACTION
    ON UPDATE NO ACTION)
ENGINE = InnoDB;

SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;

-- -----------------------------------------------------
-- Data for table `ttobrman_web`.`role`
-- -----------------------------------------------------
START TRANSACTION;
USE `ttobrman_web`;
INSERT INTO `ttobrman_web`.`role` (`id`, `label`, `description`) VALUES (1, 'owner', 'the owner of the web service');
INSERT INTO `ttobrman_web`.`role` (`id`, `label`, `description`) VALUES (2, 'admin', 'a web admin supervising web data');
INSERT INTO `ttobrman_web`.`role` (`id`, `label`, `description`) VALUES (3, 'manager', 'a manager overseeing employees');
INSERT INTO `ttobrman_web`.`role` (`id`, `label`, `description`) VALUES (4, 'employee', 'an employee account');
INSERT INTO `ttobrman_web`.`role` (`id`, `label`, `description`) VALUES (5, 'user', 'a registered user');

COMMIT;


-- -----------------------------------------------------
-- Data for table `ttobrman_web`.`user`
-- -----------------------------------------------------
START TRANSACTION;
USE `ttobrman_web`;
INSERT INTO `ttobrman_web`.`user` (`id`, `email`, `password`, `name`, `surname`, `phone`, `photo`, `role_id`) VALUES (1, 'ttobrman@students.zcu.cz', '$2a$12$GBn1lh88CZJDAVmYUEOvputnO7eryAxxeQ8AuBufgBMVdANSAw9dW', 'Tomáš', 'Tobrman', '732911230', NULL, 1);
INSERT INTO `ttobrman_web`.`user` (`id`, `email`, `password`, `name`, `surname`, `phone`, `photo`, `role_id`) VALUES (2, 'admin@petcare.com', '$2a$12$DvAMdXzQ5BD.Are2lqFkO.TJLMUXKWyXscerUKAGewE/R8MdRCqIC', 'Admin', 'PetCare', NULL, NULL, 2);
INSERT INTO `ttobrman_web`.`user` (`id`, `email`, `password`, `name`, `surname`, `phone`, `photo`, `role_id`) VALUES (3, 'johndoe@email.com', '$2a$12$ROYQzVbEx8K1Ac7Lj6UENuGXqBkta8SNzNk2rTpTKaQAHWd8QGiFu', 'John', 'Doe', NULL, NULL, 3);
INSERT INTO `ttobrman_web`.`user` (`id`, `email`, `password`, `name`, `surname`, `phone`, `photo`, `role_id`) VALUES (4, 'janedoe@email.com', '$2a$12$N8w7PKCCmANsZ3R/tOW2zOpLs3j9k4APo0UDXs/yufK2Db5UH/Gku', 'Jane', 'Doe', NULL, NULL, 4);

COMMIT;


-- -----------------------------------------------------
-- Data for table `ttobrman_web`.`shift`
-- -----------------------------------------------------
START TRANSACTION;
USE `ttobrman_web`;
INSERT INTO `ttobrman_web`.`shift` (`id`, `start`, `end`, `user_id`) VALUES (1, '2023-12-12 8:00:00', '2023-12-12 16:00:00', 4);
INSERT INTO `ttobrman_web`.`shift` (`id`, `start`, `end`, `user_id`) VALUES (2, '2023-12-13 8:00:00', '2023-12-13 16:00:00', 4);

COMMIT;


-- -----------------------------------------------------
-- Data for table `ttobrman_web`.`pet`
-- -----------------------------------------------------
START TRANSACTION;
USE `ttobrman_web`;
INSERT INTO `ttobrman_web`.`pet` (`id`, `name`, `date_in`, `date_out`, `user_id`) VALUES (1, 'čikita', '2023-12-12', '2023-12-17', 1);
INSERT INTO `ttobrman_web`.`pet` (`id`, `name`, `date_in`, `date_out`, `user_id`) VALUES (2, 'lilina', '2023-12-13', '2023-12-15', 1);

COMMIT;


-- -----------------------------------------------------
-- Data for table `ttobrman_web`.`service`
-- -----------------------------------------------------
START TRANSACTION;
USE `ttobrman_web`;
INSERT INTO `ttobrman_web`.`service` (`id`, `label`, `description`, `price`, `capacity`, `availability`) VALUES (1, 'walk', 'we will take your pet for a little walk outside', 3.50, 10, 1);
INSERT INTO `ttobrman_web`.`service` (`id`, `label`, `description`, `price`, `capacity`, `availability`) VALUES (2, 'bath', 'let your pet to take a nice and relaxing bath', 4.90, 4, 1);
INSERT INTO `ttobrman_web`.`service` (`id`, `label`, `description`, `price`, `capacity`, `availability`) VALUES (3, 'play', 'your pet can play with our selection of toys', 3.90, 10, 0);

COMMIT;


-- -----------------------------------------------------
-- Data for table `ttobrman_web`.`client_order`
-- -----------------------------------------------------
START TRANSACTION;
USE `ttobrman_web`;
INSERT INTO `ttobrman_web`.`client_order` (`id`, `time`, `pet_id`, `user_id`, `service_id`) VALUES (1, '2023-12-12 9:12:53', 1, 4, 3);
INSERT INTO `ttobrman_web`.`client_order` (`id`, `time`, `pet_id`, `user_id`, `service_id`) VALUES (2, '2023-12-12 9:13:18', 2, 4, 1);
INSERT INTO `ttobrman_web`.`client_order` (`id`, `time`, `pet_id`, `user_id`, `service_id`) VALUES (3, '2023-12-12 9:13:18', 2, 4, 2);

COMMIT;

