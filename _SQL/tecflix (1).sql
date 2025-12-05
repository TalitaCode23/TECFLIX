-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/05/2025 às 03:04
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `tecflix`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `cliente`
--

CREATE TABLE `cliente` (
  `idCliente` int(11) NOT NULL,
  `nomeCliente` varchar(200) NOT NULL,
  `emailCliente` varchar(100) NOT NULL,
  `foneCliente` varchar(50) NOT NULL,
  `usuarioCliente` varchar(50) NOT NULL,
  `senhaCliente` varchar(255) NOT NULL,
  `fotoCliente` varchar(255) NOT NULL,
  `dataCadastroCliente` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `cliente`
--

INSERT INTO `cliente` (`idCliente`, `nomeCliente`, `emailCliente`, `foneCliente`, `usuarioCliente`, `senhaCliente`, `fotoCliente`, `dataCadastroCliente`) VALUES
(1, 'João Silva 1', 'joao.silva@example.com', '(11) 98765-4321', 'joao', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto1.png', '2024-01-10'),
(2, 'Maria Souza', 'maria.souza@example.com', '(21) 99876-5432', 'mariasouza', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto2.png', '2024-01-11'),
(3, 'Carlos Pereira', 'carlos.pereira@example.com', '(31) 91234-5678', 'carlospereira', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto3.png', '2024-01-12'),
(4, 'Ana Costa', 'ana.costa@example.com', '(41) 92345-6789', 'anacosta', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto4.png', '2024-01-13'),
(5, 'Lucas Lima', 'lucas.lima@example.com', '(51) 93456-7890', 'lucaslima', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto5.png', '2024-01-14'),
(6, 'Fernanda Oliveira', 'fernanda.oliveira@example.com', '(61) 94567-8901', 'fernandaoliveira', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto6.png', '2024-01-15'),
(7, 'Pedro Martins', 'pedro.martins@example.com', '(71) 95678-9012', 'pedromartins', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto7.png', '2024-01-16'),
(8, 'Juliana Barbosa', 'juliana.barbosa@example.com', '(81) 96789-0123', 'julianabarbosa', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto8.png', '2024-01-17'),
(9, 'Thiago Alves', 'thiago.alves@example.com', '(91) 97890-1234', 'thiagoalves', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto9.png', '2024-01-18'),
(10, 'Patrícia Nunes', 'patricia.nunes@example.com', '(11) 98765-6789', 'patricianunes', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto10.png', '2024-01-19'),
(11, 'Roberto Ferreira', 'roberto.ferreira@example.com', '(21) 99876-1234', 'robertoferreira', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto11.png', '2024-01-20'),
(12, 'Carla Mendes', 'carla.mendes@example.com', '(31) 91234-4321', 'carlamendes', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto12.png', '2024-01-21'),
(13, 'Marcelo Cardoso', 'marcelo.cardoso@example.com', '(41) 92345-5678', 'marcelocardoso', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto13.png', '2024-01-22'),
(14, 'Beatriz Duarte', 'beatriz.duarte@example.com', '(51) 93456-6789', 'beatrizduarte', '$2y$10$Eq/11rtjk3VzCWyouqSEBuy5TbE0VukaKiU0jmY.4sLXYhsiqWh82', 'foto14.png', '2024-01-23');

-- --------------------------------------------------------

--
-- Estrutura para tabela `filmes`
--

CREATE TABLE `filmes` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `sinopse` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `genero` varchar(100) NOT NULL,
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp(),
  `ano` int(11) DEFAULT NULL,
  `atores` text DEFAULT NULL,
  `diretor` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `filmes`
--
ALTER TABLE `filmes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `filmes`
--
ALTER TABLE `filmes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
