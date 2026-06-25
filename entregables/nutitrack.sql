SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `nutitrack` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `nutitrack`;

CREATE TABLE `alimento` (
  `id_alimento` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `nombre_alimento` varchar(100) NOT NULL,
  `porcion_gramos` decimal(6,2) NOT NULL,
  `calorias` decimal(8,2) NOT NULL,
  `proteinas` decimal(8,2) NOT NULL,
  `carbohidratos` decimal(8,2) NOT NULL,
  `grasas` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `alimento` (`id_alimento`, `id_categoria`, `nombre_alimento`, `porcion_gramos`, `calorias`, `proteinas`, `carbohidratos`, `grasas`) VALUES
(1, 1, 'Arroz blanco cocido', 100.00, 130.00, 2.70, 28.00, 0.30),
(2, 1, 'Avena', 100.00, 389.00, 16.90, 66.30, 6.90),
(3, 1, 'Pan integral', 100.00, 247.00, 13.00, 41.00, 4.20),
(4, 2, 'Pechuga de pollo', 100.00, 165.00, 31.00, 0.00, 3.60),
(5, 2, 'Huevo', 100.00, 155.00, 13.00, 1.10, 11.00),
(6, 2, 'Carne de res', 100.00, 250.00, 26.00, 0.00, 15.00),
(7, 3, 'Manzana', 100.00, 52.00, 0.30, 14.00, 0.20),
(8, 3, 'Plátano', 100.00, 89.00, 1.10, 23.00, 0.30),
(9, 3, 'Naranja', 100.00, 47.00, 0.90, 12.00, 0.10),
(10, 4, 'Lechuga', 100.00, 15.00, 1.40, 2.90, 0.20),
(11, 4, 'Tomate', 100.00, 18.00, 0.90, 3.90, 0.20),
(12, 4, 'Zanahoria', 100.00, 41.00, 0.90, 10.00, 0.20),
(13, 5, 'Leche entera', 100.00, 61.00, 3.20, 4.80, 3.30),
(14, 5, 'Yogurt natural', 100.00, 59.00, 10.00, 3.60, 0.40),
(15, 5, 'Queso fresco', 100.00, 264.00, 18.00, 3.00, 20.00);

CREATE TABLE `categoria_alimento` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categoria_alimento` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(1, 'Cereales y granos', 'Alimentos ricos en carbohidratos como arroz, avena y pan'),
(2, 'Carnes y proteínas', 'Fuentes principales de proteínas'),
(3, 'Frutas', 'Alimentos naturales ricos en vitaminas y fibra'),
(4, 'Verduras', 'Alimentos bajos en calorías y ricos en micronutrientes'),
(5, 'Lácteos', 'Productos derivados de la leche');

CREATE TABLE `perfil_nutricional` (
  `id_perfil` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `edad` int(11) NOT NULL,
  `sexo` varchar(20) NOT NULL,
  `peso_kg` decimal(5,2) NOT NULL,
  `altura_cm` decimal(5,2) NOT NULL,
  `nivel_actividad` varchar(50) NOT NULL,
  `objetivo` varchar(100) NOT NULL,
  `calorias_objetivo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `perfil_nutricional` (`id_perfil`, `id_usuario`, `edad`, `sexo`, `peso_kg`, `altura_cm`, `nivel_actividad`, `objetivo`, `calorias_objetivo`) VALUES
(1, 1, 22, 'Masculino', 72.50, 175.00, 'Moderado', 'Mantener peso', 2500),
(2, 2, 25, 'Femenino', 60.20, 162.00, 'Ligero', 'Bajar grasa corporal', 1800),
(3, 3, 30, 'Masculino', 85.00, 180.00, 'Alto', 'Ganar masa muscular', 3000),
(4, 4, 21, 'Femenino', 55.00, 160.00, 'Moderado', 'Mejorar alimentación', 2000),
(5, 5, 28, 'Masculino', 78.30, 172.00, 'Sedentario', 'Controlar calorías', 2200);

CREATE TABLE `registro_consumo` (
  `id_registro` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_alimento` int(11) NOT NULL,
  `fecha_consumo` date NOT NULL,
  `tipo_comida` varchar(50) NOT NULL,
  `cantidad_gramos` decimal(8,2) NOT NULL,
  `observacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `registro_consumo` (`id_registro`, `id_usuario`, `id_alimento`, `fecha_consumo`, `tipo_comida`, `cantidad_gramos`, `observacion`) VALUES
(1, 1, 2, '2026-06-05', 'Desayuno', 80.00, 'Avena con leche'),
(2, 1, 4, '2026-06-05', 'Almuerzo', 150.00, 'Pollo con arroz'),
(3, 1, 7, '2026-06-05', 'Merienda', 120.00, 'Manzana'),
(4, 2, 13, '2026-06-05', 'Desayuno', 200.00, 'Leche con pan integral'),
(5, 2, 10, '2026-06-05', 'Almuerzo', 100.00, 'Ensalada'),
(6, 2, 8, '2026-06-05', 'Merienda', 100.00, 'Plátano'),
(7, 3, 4, '2026-06-06', 'Almuerzo', 200.00, 'Pechuga de pollo'),
(8, 3, 1, '2026-06-06', 'Almuerzo', 180.00, 'Arroz blanco'),
(9, 3, 5, '2026-06-06', 'Cena', 120.00, 'Huevos cocidos'),
(10, 4, 14, '2026-06-06', 'Desayuno', 150.00, 'Yogurt natural'),
(11, 4, 11, '2026-06-06', 'Almuerzo', 100.00, 'Tomate en ensalada'),
(12, 4, 12, '2026-06-06', 'Cena', 80.00, 'Zanahoria'),
(13, 5, 3, '2026-06-07', 'Desayuno', 100.00, 'Pan integral'),
(14, 5, 6, '2026-06-07', 'Almuerzo', 150.00, 'Carne de res'),
(15, 5, 9, '2026-06-07', 'Merienda', 120.00, 'Naranja');

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(100) NOT NULL,
  `fecha_registro` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuario` (`id_usuario`, `nombre`, `correo`, `contrasena`, `fecha_registro`) VALUES
(1, 'Juan Pérez', 'juan@gmail.com', '123456', '2026-06-01'),
(2, 'María López', 'maria@gmail.com', '123456', '2026-06-01'),
(3, 'Carlos Rojas', 'carlos@gmail.com', '123456', '2026-06-02'),
(4, 'Ana Vargas', 'ana@gmail.com', '123456', '2026-06-02'),
(5, 'Luis Fernández', 'luis@gmail.com', '123456', '2026-06-03'),
(6, 'Administrador Ejecutivo', 'admin@nutritrack.com', '123456', '2026-06-08');


ALTER TABLE `alimento`
  ADD PRIMARY KEY (`id_alimento`),
  ADD KEY `id_categoria` (`id_categoria`);

ALTER TABLE `categoria_alimento`
  ADD PRIMARY KEY (`id_categoria`);

ALTER TABLE `perfil_nutricional`
  ADD PRIMARY KEY (`id_perfil`),
  ADD KEY `id_usuario` (`id_usuario`);

ALTER TABLE `registro_consumo`
  ADD PRIMARY KEY (`id_registro`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_alimento` (`id_alimento`);

ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`);


ALTER TABLE `alimento`
  MODIFY `id_alimento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `categoria_alimento`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `perfil_nutricional`
  MODIFY `id_perfil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `registro_consumo`
  MODIFY `id_registro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;


ALTER TABLE `alimento`
  ADD CONSTRAINT `alimento_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria_alimento` (`id_categoria`);

ALTER TABLE `perfil_nutricional`
  ADD CONSTRAINT `perfil_nutricional_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`);

ALTER TABLE `registro_consumo`
  ADD CONSTRAINT `registro_consumo_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`),
  ADD CONSTRAINT `registro_consumo_ibfk_2` FOREIGN KEY (`id_alimento`) REFERENCES `alimento` (`id_alimento`);
SET FOREIGN_KEY_CHECKS=1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
