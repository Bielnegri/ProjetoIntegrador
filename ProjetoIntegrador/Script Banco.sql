create database BancoPI;

use BancoPI;

CREATE TABLE `produtos` (
  `codigo` int(10) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(50) NOT NULL,
  `site` varchar(50) NOT NULL,
  `autor` varchar(50) NOT NULL,
  `ano` varchar(50) NOT NULL,
  `produtor` varchar(50) NOT NULL,
  `comentarios` varchar(250) NOT NULL,
  PRIMARY KEY (`codigo`)
) CHARSET=utf8;

CREATE TABLE `categorias` (
  `codigo` int(10) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `id_produto` int(10) NOT NULL,	
  PRIMARY KEY (`codigo`)
) CHARSET=utf8;

CREATE TABLE `usuarios` (
  `codigo` int(10) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) DEFAULT NULL,
  `telefone` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `senha` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`codigo`)
) CHARSET=utf8;

ALTER TABLE `bancopi`.`categorias` 
ADD INDEX `fk_produtoCategoria_idx` (`id_produto`);
ALTER TABLE `bancopi`.`categorias` 
ADD CONSTRAINT `fk_produtoCategoria`
  FOREIGN KEY (`id_produto`)
  REFERENCES `bancopi`.`produtos` (`codigo`)
  ON DELETE NO ACTION
  ON UPDATE NO ACTION;
