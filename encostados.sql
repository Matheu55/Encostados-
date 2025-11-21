-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 21/11/2025 às 21:54
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `encostados`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `produtos`
--

CREATE TABLE `produtos` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `imagem_url` varchar(255) NOT NULL,
  `estoque` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `imagem_url`, `estoque`) VALUES
(1, 'Boné Preto Encostados', 'Boné preto clássico com ajuste confortável.', 289.99, 'img/Boné1.png', 50),
(2, 'Boné Marron Encostados', 'Cor marrom terrosa, perfeito para um look casual.', 200.00, 'img/Boné2.png', 30),
(3, 'Boné Begê Encostados', 'Boné bege premium, leve e arejado.', 249.99, 'img/Boné3.png', 45),
(4, 'Boné Roxo Encostados', 'Boné roxo vibrante, edição limitada.', 289.99, 'img/Boné4.png', 20),
(5, 'Boné Branco Encostados', 'Clássico branco e preto, tamanho único.', 289.99, 'img/BonéBranco.png', 60),
(6, 'Boné Roxo Encostados', 'Roxo forte, estilo vintage.', 200.00, 'img/BonéRoxo.png', 35),
(7, 'Boné Preto Encostados', 'Design elegante na cor preta, ideal para qualquer ocasião.', 249.99, 'img/BonéPreto.png', 70),
(8, 'Boné Begê Encostados', 'Cor roxa vibrante com acabamento de alta qualidade.', 289.99, 'img/BonéBege.png', 25);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
