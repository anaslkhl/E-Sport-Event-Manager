CREATE TABLE players (

    id INT PRIMARY KEY AUTO_INCREMENT,
    pseudonyme varchar(60) NOT NULL,
    role varchar(50) NOT NULL,
    salaire float NOT NULL,
    team_id INT NOT NULL,

    CONSTRAINT fk_team_id
    FOREIGN KEY (team_id)
    REFERENCES teams(id)
)

CREATE TABLE teams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name varchar(50) NOT NULL,
    game varchar(60),
    club_id INT NOT NULL,
    tournoi_id INT NOT NULL,
    FOREIGN KEY (club_id) REFERENCES clubs(id),
    FOREIGN KEY (tournoi_id) REFERENCES tournoi(id)
)

CREATE TABLE clubs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name varchar(60) NOT NULL,
    ville varchar(60) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)

CREATE TABLE matchs (
    id INT PRIMARY KEY AUTO_INCREMENT,

    score_a INT NOT NULL,
    score_b INT NOT NULL,

    team_a INT NOT NULL,
    team_b INT NOT NULL,

    gagnant_id INT NOT NULL,
    tournoi_id INT NOT NULL,

    CONSTRAINT fk_tournoi_id
    FOREIGN KEY (tournoi_id)
    REFERENCES tournoi(id),

    FOREIGN KEY (team_a) REFERENCES teams(id),
    FOREIGN KEY (team_b) REFERENCES teams(id),
    FOREIGN KEY (gagnant_id) REFERENCES teams(id),
    FOREIGN KEY (tournoi_id) REFERENCES tournoi(id)
)

CREATE TABLE tournoi (
    id INT PRIMARY KEY AUTO_INCREMENT, 
    title varchar(60),
    cashprize DECIMAL(12,2),
    format VARCHAR(100),
    tournoi_date DATETIME DEFAULT CURRENT_TIMESTAMP
)

CREATE TABLE sponsor (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title varchar(60) NOT NULL,
    contributions float,

    tournoi_id INT,

    CONSTRAINT fk_tournoi_id_SP
    FOREIGN KEY (tournoi_id)
    REFERENCES tournoi(id)
)




SELECT t.tournoi_id , t.name
FROM teams t
JOIN tournoi n
ON t.tournoi_id = n.id;



ALTER TABLE matchs
DROP FOREIGN KEY matchs_ibfk_2;

ALTER TABLE matchs
ADD CONSTRAINT matchs_ibfk_2
FOREIGN KEY (team_b)
REFERENCES teams(id)
ON DELETE CASCADE;
