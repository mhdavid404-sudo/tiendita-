create database tiendita_damboy;

use tiendita_damboy

create table usuarios (
	id int auto_increment primary key,
		usuario varchar(50) not null,
		password varchar (255) not null

);


INSERT INTO usuarios (usuario, password)
VALUES ("dam", MD5("12345"));
	
create table productos(
	id int auto_increment primary key,
	nombre varchar(100) not null,
	descripcion varchar(255) not null,
	precio decimal(10,2)not null,
	cantidad int not null
);
INSERT INTO productos (nombre, descripcion, precio, cantidad)
VALUES ('Coca-Cola 1L', 'Bebida gaseosa', 18.50, 10);






