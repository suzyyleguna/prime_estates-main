-- Fix Broken Images
UPDATE sample_items SET image_url = 'https://images.unsplash.com/photo-1599809275372-e1cb338b2586?auto=format&fit=crop&q=80&w=800' WHERE name LIKE '%Lakeside Retreat%';
UPDATE sample_items SET image_url = 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&q=80&w=800' WHERE name LIKE '%Dodoma Family Haven%';
UPDATE sample_items SET image_url = 'https://images.unsplash.com/photo-1627140499211-12c8b072b0fc?auto=format&fit=crop&q=80&w=800' WHERE name LIKE '%Tropical White Villa%';
