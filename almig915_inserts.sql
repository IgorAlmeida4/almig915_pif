INSERT INTO
    `Role` (`pk_role`, `name`)
VALUES
    (1, 'User'),
    (2, 'Pro'),
    (3, 'Admin');

INSERT INTO
    `Location` (
        `pk_location`,
        `name`,
        `description`,
        `photoPath`,
        `latitude`,
        `longitude`
    )
VALUES
    (
        1,
        'Luxembourg Airport',
        'Airport in Luxembourg',
        'images/locations/lux-airport.jpg',
        49.623300,
        6.204400
    ),
    (
        2,
        'Luxembourg Gare Central',
        'Main railway station of Luxembourg City',
        'images/locations/luxembourg-central-station.jpg',
        49.600400,
        6.133900
    );

INSERT INTO
    `Station` (
        `pk_station`,
        `name`,
        `description`,
        `ipAddress`,
        `fk_location_isInstalledAt`
    )
VALUES
    (
        1,
        'Entrance',
        'Charging station beside the main airport entrance, next to the kiosk',
        '2001:db8:10:1::21',
        1
    ),
    (
        2,
        'Departures Hall',
        'Charging station in the departures hall, opposite check-in row C',
        '2001:db8:10:1::22',
        1
    ),
    (
        3,
        'Arrivals Hall',
        'Charging station in the arrivals hall, next to the information desk',
        '2001:db8:10:1::23',
        2
    );

INSERT INTO
    `Port` (`pk_port`, `portNumber`, `fk_station_belongsTo`)
VALUES
    (1, 1, 1),
    (2, 2, 1),
    (3, 3, 1),
    (4, 1, 2),
    (5, 2, 2),
    (6, 3, 2),
    (7, 1, 3),
    (8, 2, 3),
    (9, 3, 3);

INSERT INTO
    `User` (
        `pk_user`,
        `username`,
        `email`,
        `phoneNumber`,
        `passwordHash`,
        `powercellBalance`,
        `createdAt`,
        `fk_role_holds`
    )
VALUES
    (
        1,
        'admin',
        'admin@pif.lu',
        '+352 661 684 629',
        '$2y$10$tLRbD0.sWjgai9Sk6fxTXO1nDxgKsmTKfzM8zd.kQ6T9weKwjc1RO',
        0,
        '2026-11-22 08:05:00',
        3
    ),
    (
        2,
        'miguueell',
        'miguel.santos94@gmail.com',
        '+352 691 482 913',
        '$2y$10$R.o3mEiZF3rUdmFPLkeeh.pRQgf/Qo/SVq2ZSglSkv7DnUdPgLwwO',
        5,
        '2026-11-22 08:05:00',
        1
    ),
    (
        6,
        'lucasw',
        'lucas.weber@hotmail.com',
        '+352 671 830 296',
        '$2y$10$ol0.opyvUfgfNnUccgrVou7jRAIe0B8aQfppM.KkK7DMadkrCZ6fq',
        10,
        '2026-11-22 08:05:00',
        1
    );

INSERT INTO
    `Purchase` (
        `pk_purchase`,
        `purchaseDateTime`,
        `amountEuro`,
        `powercells`,
        `fk_user_isMadeBy`
    )
VALUES
    (1, '2026-11-22 08:05:00', 10.00, 100, 2),
    (2, '2026-11-22 08:05:00', 10.00, 100, 6);

INSERT INTO
    `Activation` (
        `pk_activation`,
        `startDateTime`,
        `durationMinutes`,
        `powercellsSpent`,
        `fk_user_isStartedBy`,
        `fk_port_runsOn`
    )
VALUES
    (1, '2026-11-22 08:05:00', 20, 20, 2, 4),
    (2, '2026-11-22 08:05:00', 60, 60, 2, 2),
    (3, '2026-11-22 08:05:00', 15, 15, 2, 7),
    (4, '2026-11-22 08:05:00', 45, 45, 6, 5),
    (5, '2026-11-22 08:05:00', 45, 45, 6, 8);