-- Linha de comandos para criar o banco de dados no PhPMyAdmin.
-- Como usar : Abra o XAMPP, aperte "start" no MySQL, aperte admin apos o MySQL ficar verde, 
-- aperte new a esquerda da tela, aperte SQL no topo da tela,
-- Copie o codigo que esta aqui dentro da area SQL e aperte executar no canto inferior direito.
CREATE DATABASE IF NOT EXISTS projetofinaldb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_520_ci;
USE projetofinaldb;

CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,     
  user_type ENUM('prof','dire') DEFAULT 'prof',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS equipment (
  equip_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  equip_status ENUM ('disp','ndisp','manu') DEFAULT 'disp',
  image LONGBLOB,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS reservation (
  reservation_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  equip_id INT NOT NULL,
  start_time DATETIME NOT NULL,
  end_time DATETIME NOT NULL,
  reservation_status ENUM ('pendente','ativa','cancelada','completa') DEFAULT 'pendente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (equip_id) REFERENCES equipment(equip_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cria um administrador para o sistema.
-- Login: admin@admin.com | Senha: jk123456
INSERT INTO users (name, email, password, user_type) 
VALUES ('Administrador', 'admin@admin.com', '$2y$10$oTz9VA44owH4Yq2xmlphv.oxlSdr/rVL7pQcK22cGhNUFn9Sy2AQS', 'dire');