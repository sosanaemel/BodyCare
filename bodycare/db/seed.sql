-- Seed initial products and options

INSERT INTO products (name, slug, description, image_path, category, active)
VALUES
('Body Wash', 'body-wash', 'A renewing and regenerating body wash.', '/assets/images/bodycare.jpg', 'body_wash', 1),
('Cream', 'cream', 'A cream that stimulates collagen and improves skin elasticity.', '/assets/images/bodycare.jpg', 'cream', 1),
('Perfume Mist', 'perfume-mist', 'A perfume mist in the \'Cheirosa 68\' fragrance.', '/assets/images/bodycare.jpg', 'perfume_mist', 1),
('Body Oil', 'body-oil', 'A firming body oil with rose and vanilla scents.', '/assets/images/bodycare.jpg', 'body_oil', 1);

-- Options: size=small, intensity=strong, scent=cheesecake for each product
INSERT INTO product_options (product_id, option_type, value, active)
SELECT p.id, 'size', 'small', 1 FROM products p;
INSERT INTO product_options (product_id, option_type, value, active)
SELECT p.id, 'intensity', 'strong', 1 FROM products p;
INSERT INTO product_options (product_id, option_type, value, active)
SELECT p.id, 'scent', 'cheesecake', 1 FROM products p;