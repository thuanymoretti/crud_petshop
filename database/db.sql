CREATE DATABASE crud_ptshop;
USE crud_ptshop;

create table clientes(
    id int primary key auto_increment,
    nome_usuario varchar(100) not null,
    email varchar(100) not null,
    telefone varchar(15) not null,
    endereco varchar(255) not null
);

create table animais(
    id int primary key auto_increment,
    nome_animal varchar(100) not null,
    especie text not null,
    raca varchar(100) not null,
    idade int not null,
    usuario_id int,
    FOREIGN KEY (usuario_id) REFERENCES clientes(id)
);