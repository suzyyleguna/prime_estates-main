-- Migration to add Real Estate Columns
ALTER TABLE sample_items ADD COLUMN IF NOT EXISTS location VARCHAR(100);
ALTER TABLE sample_items ADD COLUMN IF NOT EXISTS property_type VARCHAR(50);
ALTER TABLE sample_items ADD COLUMN IF NOT EXISTS image_url TEXT;
ALTER TABLE sample_items MODIFY COLUMN price DECIMAL(15,2) DEFAULT 0.00;

-- Clear and Seed Properties
DELETE FROM sample_items;

INSERT INTO `sample_items` (`name`, `description`, `price`, `location`, `property_type`, `image_url`) VALUES
('Modern Coastal Villa', 'A stunning villa with ocean views and modern amenities.', 18500000.00, 'Dar es Salaam', 'House', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&q=80&w=800'),
('Urban Sky Apartment', 'Contemporary living in the heart of Arusha.', 45000000.00, 'Arusha', 'Apartment', 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&q=80&w=800'),
('Lakeside Retreat', 'Serene lakeside living with private dock access.', 62000000.00, 'Mwanza', 'House', 'https://images.unsplash.com/photo-1600585154340-be6199f3e2bf?auto=format&fit=crop&q=80&w=800'),
('Tropical White Villa', 'Exotic white villa surrounded by palm trees.', 75500000.00, 'Zanzibar', 'Villa', 'https://images.unsplash.com/photo-1627140499211-12c8b072b0fc?auto=format&fit=crop&q=80&w=800'),
('Dodoma Family Haven', 'Perfect family home with spacious backyard.', 32000000.00, 'Dodoma', 'House', 'https://images.unsplash.com/photo-1600566753331-52718919639c?auto=format&fit=crop&q=80&w=800'),
('Kilimanjaro Peak View', 'Luxury home with breathtaking views of the mountain.', 58000000.00, 'Kilimanjaro', 'House', 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&q=80&w=800');
