CREATE DATABASE IF NOT EXISTS tienda;
USE tienda;

CREATE TABLE IF NOT EXISTS Clientes (
    cliente_id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    apellido VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    telefono VARCHAR(20),
    direccion VARCHAR(200),
    password VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS Productos (
    producto_id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    descripcion TEXT,
    precio DECIMAL(10, 2),
    stock INT,
    categoria VARCHAR(50),
    imagen VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS Pedidos (
    pedido_id INT PRIMARY KEY AUTO_INCREMENT,
    cliente_id INT,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(50) DEFAULT 'Pendiente',
    total DECIMAL(10, 2),
    FOREIGN KEY (cliente_id) REFERENCES Clientes(cliente_id)
);

CREATE TABLE IF NOT EXISTS Detalle_Pedido (
    detalle_id INT PRIMARY KEY AUTO_INCREMENT,
    pedido_id INT,
    producto_id INT,
    cantidad INT,
    precio_unitario DECIMAL(10, 2),
    subtotal DECIMAL(10, 2),
    FOREIGN KEY (pedido_id) REFERENCES Pedidos(pedido_id),
    FOREIGN KEY (producto_id) REFERENCES Productos(producto_id)
);

CREATE TABLE IF NOT EXISTS Mensajes (
    mensaje_id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100),
    email VARCHAR(100),
    telefono VARCHAR(20),
    mensaje TEXT,
    fecha_envio DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de prueba
INSERT INTO Productos (nombre, descripcion, precio, stock, categoria, imagen) VALUES
('Pastel de Chocolate', 'Deliciosa torta de chocolate con fudge', 45.00, 10, 'pasteles', 'img/pastel_chocolate.jpg'),
('Cheesecake de Fresa', 'Clásico cheesecake con mermelada de fresa', 55.00, 8, 'pasteles', 'img/cheesecake_fresa.jpg'),
('Pie de Limón', 'Refrescante pie de limón con merengue', 35.00, 12, 'pasteles', 'img/pie_limon.jpg'),
('Tres Leches', 'Suave bizcocho bañado en tres leches', 40.00, 10, 'pasteles', 'img/tres_leches.jpg'),
('Alfajores', 'Caja de 12 alfajores de maicena', 15.00, 20, 'pasteles', 'img/alfajores.jpg');

INSERT INTO productos (nombre, descripcion, precio, stock, categoria, imagen) VALUES

-- 5 PASTELES MAS (Complementos individuales)
('Milhojas de Manjar', 'Crujiente masa hojaldre rellena de dulce de leche', 12.00, 15, 'pasteles', 'img/milhojas_manjar.jpg'),
('Tartaleta de Fresa', 'Base crocante con crema pastelera y fresas frescas', 14.00, 10, 'pasteles', 'img/tartaleta_fresa.jpg'),
('Trufas de Chocolate', 'Caja de 6 trufas artesanales de chocolate amargo', 18.00, 20, 'pasteles', 'img/trufas_chocolate.jpg'),
('Cupcake Red Velvet', 'Cupcake esponjoso con frosting de queso crema', 8.00, 25, 'pasteles', 'img/cupcake_redvelvet.jpg'),
('Mousse de Maracuyá', 'Postre suave y refrescante de maracuyá', 10.00, 12, 'pasteles', 'img/mousse_maracuya.jpg'),

-- 10 TORTAS (Tortas enteras)
('Torta Selva Negra', 'Bizcocho de chocolate, crema chantilly y cerezas', 60.00, 5, 'tortas', 'img/torta_selva_negra.jpg'),
('Torta de Zanahoria', 'Bizcocho húmedo de zanahoria con nueces y especias', 55.00, 6, 'tortas', 'img/torta_zanahoria.jpg'),
('Torta Helada', 'Clásica torta helada con gelatina de fresa', 45.00, 8, 'tortas', 'img/torta_helada.jpg'),
('Torta de Novia', 'Queque tradicional con frutos secos macerados', 70.00, 4, 'tortas', 'img/torta_novia.jpg'),
('Torta Moka', 'Bizcocho sabor a café con crema de mantequilla', 50.00, 7, 'tortas', 'img/torta_moka.jpg'),
('Torta Arcoíris', 'Capas de bizcocho de colores con frosting de vainilla', 58.00, 5, 'tortas', 'img/torta_arcoiris.jpg'),
('Torta de Piña', 'Bizcocho volteado con rodajas de piña y caramelo', 48.00, 6, 'tortas', 'img/torta_pina.jpg'),
('Torta Ópera', 'Elegante pastel de almendras, café y chocolate', 65.00, 4, 'tortas', 'img/torta_opera.jpg'),
('Cheesecake New York', 'Estilo americano horneado, denso y cremoso', 62.00, 5, 'tortas', 'img/cheesecake_newyork.jpg'),
('Torta Chantilly', 'Bizcocho de vainilla relleno de duraznos y crema', 52.00, 8, 'tortas', 'img/torta_chantilly.jpg'),

-- 10 PANES
('Pan Baguette', 'Barra de pan francés de corteza crujiente', 3.50, 30, 'panes', 'img/pan_baguette.jpg'),
('Pan Ciabatta', 'Pan italiano ideal para sándwiches', 2.00, 40, 'panes', 'img/pan_ciabatta.jpg'),
('Pan de Yema', 'Pan suave y dulce, ideal para el desayuno', 1.50, 50, 'panes', 'img/pan_yema.jpg'),
('Pan Integral', 'Pan saludable hecho con harina integral', 4.00, 25, 'panes', 'img/pan_integral.jpg'),
('Croissant', 'Masa hojaldrada con mantequilla', 3.50, 30, 'panes', 'img/croissant.jpg'),
('Pan Campesino', 'Pan rústico de masa madre', 6.00, 15, 'panes', 'img/pan_campesino.jpg'),
('Pan de Maíz', 'Pan dulce y suave de harina de maíz', 2.50, 20, 'panes', 'img/pan_maiz.jpg'),
('Coliza', 'Pan plano y suave con semillas de sésamo', 2.00, 35, 'panes', 'img/coliza.jpg'),
('Pan Francés', 'El clásico pan de mesa para el desayuno', 1.00, 100, 'panes', 'img/pan_frances.jpg'),
('Brioche', 'Pan dulce enriquecido con huevo y mantequilla', 5.00, 20, 'panes', 'img/brioche.jpg');