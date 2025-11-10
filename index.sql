CREATE TABLE mes_souhaits (
  id INT(11) NOT NULL AUTO_INCREMENT,
  title VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  status ENUM('En attente', 'Acheté') DEFAULT 'En attente',
  PRIMARY KEY (id)
);
 