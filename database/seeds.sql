-- database/seeds.sql
USE alojamientos;

-- Nota: los usuarios demo (admin y user) se crean automáticamente
-- en el bootstrap de public/index.php si la tabla 'users' está vacía.

-- Alojamientos demo
INSERT INTO lodgings (title, description, price_per_night, city, address, image_url) VALUES
('Casa Colonial Centro', 'Casa amplia cerca del centro histórico.', 85.00, 'San Salvador', 'Calle Principal 123', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85'),
('Apartamento Moderno', 'Depto con todas las comodidades.', 65.50, 'Santa Tecla', 'Av. Libertad 456', 'https://images.unsplash.com/photo-1502673530728-f79b4cab31b1'),
('Cabaña en el Bosque', 'Escápate a la naturaleza.', 120.00, 'Chalatenango', 'Ruta a La Palma Km 12', 'https://images.unsplash.com/photo-1505691723518-36a5ac3b2a59'),
('Loft Minimalista', 'Perfecto para nómadas digitales.', 72.00, 'Antiguo Cuscatlán', 'Blvd. Orden de Malta 789', 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267'),
('Hostal Económico', 'Ideal para mochileros.', 22.00, 'San Salvador', '6a Calle Poniente 33', 'https://images.unsplash.com/photo-1499696010180-025ef6e1a8f6'),
('Villa con Piscina', 'Espacio para familias y BBQ.', 180.00, 'La Libertad', 'Carretera al Litoral Km 34', 'https://images.unsplash.com/photo-1505691723491-74f1a4b0f9d7');
