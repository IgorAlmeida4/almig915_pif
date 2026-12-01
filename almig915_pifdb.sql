CREATE DATABASE IF NOT EXISTS almig915_pifdb;

USE almig915_pifdb;

CREATE TABLE
    `Role` (
        `pk_role` INT NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(20) NOT NULL,
        PRIMARY KEY (`pk_role`),
        UNIQUE INDEX `idx_unique_name` (`name`)
    );

CREATE TABLE
    `User` (
        `pk_user` INT NOT NULL AUTO_INCREMENT,
        `username` VARCHAR(13) NOT NULL,
        `email` VARCHAR(254) NOT NULL,
        `phoneNumber` VARCHAR(20) NOT NULL,
        `passwordHash` VARCHAR(255) NOT NULL,
        `powercellBalance` INT NOT NULL DEFAULT 0,
        `createdAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `fk_role_holds` INT NOT NULL,
        PRIMARY KEY (`pk_user`),
        UNIQUE INDEX `idx_unique_username` (`username`),
        UNIQUE INDEX `idx_unique_email` (`email`),
        CONSTRAINT `chc_user_powercellBalance_nonnegative` CHECK (`powercellBalance` >= 0),
        CONSTRAINT `fkc_User_holds_Role` FOREIGN KEY (`fk_role_holds`) REFERENCES `Role` (`pk_role`) ON UPDATE CASCADE ON DELETE RESTRICT
    );

CREATE TABLE
    `Location` (
        `pk_location` INT NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(100) NOT NULL,
        `description` VARCHAR(255) NOT NULL,
        `photoPath` VARCHAR(255) NOT NULL,
        `latitude` DECIMAL(8, 6) NULL,
        `longitude` DECIMAL(9, 6) NULL,
        PRIMARY KEY (`pk_location`),
        CONSTRAINT `chc_location_latitude_range` CHECK (
            `latitude` IS NULL
            OR (
                `latitude` >= -90
                AND `latitude` <= 90
            )
        ),
        CONSTRAINT `chc_location_longitude_range` CHECK (
            `longitude` IS NULL
            OR (
                `longitude` >= -180
                AND `longitude` <= 180
            )
        )
    );

CREATE TABLE
    `Station` (
        `pk_station` INT NOT NULL AUTO_INCREMENT,
        `name` VARCHAR(100) NOT NULL,
        `description` VARCHAR(255) NOT NULL,
        `ipAddress` VARCHAR(45) NOT NULL,
        `fk_location_isInstalledAt` INT NOT NULL,
        PRIMARY KEY (`pk_station`),
        UNIQUE INDEX `idx_unique_ipAddress` (`ipAddress`),
        CONSTRAINT `fkc_Station_isInstalledAt_Location` FOREIGN KEY (`fk_location_isInstalledAt`) REFERENCES `Location` (`pk_location`) ON UPDATE CASCADE ON DELETE RESTRICT
    );

CREATE TABLE
    `Port` (
        `pk_port` INT NOT NULL AUTO_INCREMENT,
        `portNumber` INT NOT NULL,
        `fk_station_belongsTo` INT NOT NULL,
        PRIMARY KEY (`pk_port`),
        UNIQUE INDEX `idx_unique_fk_station_belongsTo_portNumber` (`fk_station_belongsTo`, `portNumber`),
        CONSTRAINT `chc_port_portNumber_positive` CHECK (`portNumber` > 0),
        CONSTRAINT `fkc_Port_belongsTo_Station` FOREIGN KEY (`fk_station_belongsTo`) REFERENCES `Station` (`pk_station`) ON UPDATE CASCADE ON DELETE RESTRICT
    );

CREATE TABLE
    `Activation` (
        `pk_activation` INT NOT NULL AUTO_INCREMENT,
        `startDateTime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `durationMinutes` INT NOT NULL,
        `powercellsSpent` INT NOT NULL,
        `fk_user_isStartedBy` INT NOT NULL,
        `fk_port_runsOn` INT NOT NULL,
        PRIMARY KEY (`pk_activation`),
        CONSTRAINT `chc_activation_durationMinutes_positive` CHECK (`durationMinutes` > 0),
        CONSTRAINT `chc_activation_powercellsSpent_nonnegative` CHECK (`powercellsSpent` >= 0),
        CONSTRAINT `fkc_Activation_isStartedBy_User` FOREIGN KEY (`fk_user_isStartedBy`) REFERENCES `User` (`pk_user`) ON UPDATE CASCADE ON DELETE RESTRICT,
        CONSTRAINT `fkc_Activation_runsOn_Port` FOREIGN KEY (`fk_port_runsOn`) REFERENCES `Port` (`pk_port`) ON UPDATE CASCADE ON DELETE RESTRICT
    );

CREATE TABLE
    `Purchase` (
        `pk_purchase` INT NOT NULL AUTO_INCREMENT,
        `purchaseDateTime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `amountEuro` DECIMAL(7, 2) NOT NULL,
        `powercells` INT NOT NULL,
        `fk_user_isMadeBy` INT NOT NULL,
        PRIMARY KEY (`pk_purchase`),
        CONSTRAINT `chc_purchase_amountEuro_positive` CHECK (`amountEuro` > 0),
        CONSTRAINT `chc_purchase_powercells_positive` CHECK (`powercells` > 0),
        CONSTRAINT `fkc_Purchase_isMadeBy_User` FOREIGN KEY (`fk_user_isMadeBy`) REFERENCES `User` (`pk_user`) ON UPDATE CASCADE ON DELETE RESTRICT
    );