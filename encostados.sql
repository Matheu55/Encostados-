-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23/11/2025 às 21:32
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12


CREATE DATABASE IF NOT EXISTS encostados
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE encostados;



SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `FOLGADOS`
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
  `estoque` int(11) NOT NULL DEFAULT 0,
  `informacoes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `produtos`
--

INSERT INTO `produtos` (`id`, `nome`, `descricao`, `preco`, `imagem_url`, `estoque`, `informacoes`) VALUES
(1, 'Boné Preto Encostados', 'Boné preto clássico com ajuste confortável.', 289.99, 'img/Boné1.png', 50, 'O Boné Preto Encostados com logo marrom é a combinação perfeita entre estilo moderno e presença marcante. Seu design totalmente preto cria um visual elegante e robusto, enquanto o bordado marrom do clássico lagarto Encostados adiciona personalidade e contraste na medida certa. Feito com materiais resistentes e acabamento premium, ele entrega conforto, durabilidade e identidade em qualquer ocasião. Ideal para quem gosta de acessórios discretos, mas com forte impacto visual.'),
(2, 'Boné Marron Encostados', 'Cor marrom terrosa, perfeito para um look casual.', 200.00, 'img/Boné2.png', 30, 'Com visual inspirado no estilo urbano e rústico, o Boné Marrom Encostados combina perfeitamente o branco frontal com detalhes marrons nas abas e laterais. O logo Encostados em marrom traz unidade e reforça o estilo clean, moderno e bem estruturado. Confortável e versátil, é ideal para o dia a dia, trilhas, passeios e looks casuais. Um acessório que destaca personalidade e autenticidade sem perder a leveza.'),
(3, 'Boné Begê Encostados', 'Boné bege premium, leve e arejado.', 249.99, 'img/Boné3.png', 45, 'Com um visual rústico e sofisticado, o Boné Begê Encostados com logo marrom traz um toque natural e autêntico ao look. O contraste entre o bege e o marrom cria um estilo único, inspirado em tons terrosos. Ideal para quem curte moda casual, trilhas, urbano ou simplesmente um acessório diferenciado.'),
(4, 'Boné Roxo Encostados', 'Boné roxo vibrante, edição limitada.', 289.99, 'img/Boné4.png', 20, 'Moderno e cheio de personalidade, o Boné Roxo Encostados com logo marrom entrega um visual exclusivo. A combinação das cores cria um destaque único, perfeito para quem quer fugir do básico. Confortável, estiloso e marcante, é o acessório ideal para quem gosta de se expressar com autenticidade.'),
(5, 'Boné Branco Encostados', 'Clássico branco e preto, tamanho único.', 289.99, 'img/BonéBranco.png', 60, 'Refinado, moderno e cheio de presença. O Boné Branco Encostados traz um visual clean que se destaca em qualquer look. Com o logo Encostados bordado em preto, cria um contraste elegante que valoriza o design. Perfeito para quem gosta de estilo, conforto e autenticidade.'),
(6, 'Boné Roxo Encostados', 'Roxo forte, estilo vintage.', 200.00, 'img/BonéRoxo.png', 35, 'O Boné Preto Encostados combina estilo, discrição e personalidade. Produzido em tecido resistente e confortável, ele apresenta o icônico logo Encostados bordado em branco, garantindo contraste elegante e visual moderno. Ideal para o dia a dia, treinos ou compor looks casuais, este modelo é versátil e atemporal. Perfeito para quem busca um acessório estiloso, minimalista e cheio de atitude.'),
(7, 'Boné Preto Encostados', 'Design elegante na cor preta, ideal para qualquer ocasião.', 249.99, 'img/BonéPreto.png', 70, 'O Boné Preto Encostados com logo marrom é a combinação perfeita entre estilo moderno e presença marcante. Seu design totalmente preto cria um visual elegante e robusto, enquanto o bordado marrom do clássico lagarto Encostados adiciona personalidade e contraste na medida certa. Feito com materiais resistentes e acabamento premium, ele entrega conforto, durabilidade e identidade em qualquer ocasião. Ideal para quem gosta de acessórios discretos, mas com forte impacto visual.'),
(8, 'Boné Begê Encostados', 'Lindo, perfeito e maravilhoso boné', 289.99, 'img/BonéBege.png', 25, 'O Boné Preto Encostados combina estilo, discrição e personalidade. Produzido em tecido resistente e confortável, ele apresenta o icônico logo Encostados bordado em branco, garantindo contraste elegante e visual moderno. Ideal para o dia a dia, treinos ou compor looks casuais, este modelo é versátil e atemporal. Perfeito para quem busca um acessório estiloso, minimalista e cheio de atitude.');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `Id` int(11) NOT NULL,
  `nome` varchar(45) NOT NULL,
  `email` varchar(110) NOT NULL,
  `telefone` varchar(11) NOT NULL,
  `sexo` varchar(1) NOT NULL,
  `data_nasc` date NOT NULL,
  `cep` int(9) NOT NULL,
  `numero_casa` varchar(20) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`Id`, `nome`, `email`, `telefone`, `sexo`, `data_nasc`, `cep`, `numero_casa`, `senha`) VALUES
(7, 'MATHEUS', 'matheus.limacab@gmail.com', '456789', 'm', '2007-12-12', 4451, '45', '475869'),
(8, 'João', 'João@gmail.com', '2534013', 'f', '1912-12-12', 878945, '456', '$2y$10$5pfdTtcYH7h06bW2QtvkfeUcMoD2Nuhs30xKQJb2UOur5e3FAQ7iO'),
(9, 'Rafael', 'Rafael@gmail.com', '15', 'm', '2008-02-02', 77485, '78', '475869');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `produtos`
--
ALTER TABLE `produtos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `produtos`
--
ALTER TABLE `produtos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
