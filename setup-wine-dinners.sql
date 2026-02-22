-- Wine Dinners Sample Data for Elegant Kaya
-- Run this SQL in phpMyAdmin to add sample wine dinners

INSERT INTO `wine_dinners` (`title`, `slug`, `description`, `event_date`, `price_per_person`, `deposit_percentage`, `max_guests`, `menu`, `wine_pairings`, `images`, `status`, `sort_order`) VALUES

('Italian Wine Journey', 'italian-wine-journey', 'Embark on a culinary voyage through the vineyards of Italy. This exclusive dinner features five courses paired with premium Italian wines, from crisp Prosecco to bold Barolo. Our sommelier guides you through each pairing, sharing stories of Italian winemaking traditions.', NULL, 185.00, 30.00, 12, 
'Antipasto: Burrata with heirloom tomatoes and aged balsamic
Primo: Fresh pappardelle with wild mushroom ragù
Secondo: Osso buco alla Milanese with saffron risotto
Formaggio: Selection of Italian cheeses with honey and walnuts
Dolce: Tiramisu with espresso gelato', 
'Prosecco di Valdobbiadene DOCG
Gavi di Gavi, Piedmont
Chianti Classico Riserva, Tuscany
Barolo DOCG, Piedmont
Moscato d''Asti, Piedmont', 
'uploads/dinners/italian-dinner.jpg', 'active', 1),

('French Elegance Evening', 'french-elegance-evening', 'Experience the sophistication of French cuisine paired with exceptional wines from Bordeaux, Burgundy, and Champagne. This intimate dinner celebrates the art of French gastronomy with dishes prepared using traditional techniques and the finest ingredients.', NULL, 225.00, 30.00, 10, 
'Amuse-bouche: Gougères with Gruyère
Entrée: Seared foie gras with fig compote
Poisson: Pan-roasted sea bass with beurre blanc
Viande: Beef bourguignon with pommes purée
Fromage: French cheese selection with quince paste
Dessert: Tarte Tatin with crème fraîche', 
'Champagne Brut, Reims
Chablis Premier Cru, Burgundy
Sancerre, Loire Valley
Châteauneuf-du-Pape, Rhône
Sauternes, Bordeaux', 
'uploads/dinners/french-dinner.jpg', 'active', 2),

('South African Wine Safari', 'south-african-wine-safari', 'Discover the bold flavors of South African wines paired with locally-inspired cuisine. From the renowned Stellenbosch Pinotage to elegant Constantia Sauvignon Blanc, this dinner showcases the diversity and quality of the Cape Winelands.', NULL, 150.00, 30.00, 16, 
'Starter: Kingklip ceviche with avocado mousse
Soup: Butternut and coconut soup with bobotie spring roll
Main: Karoo lamb shank with chakalaka and pap
Palate cleanser: Cape gooseberry sorbet
Dessert: Malva pudding with Amarula custard', 
'Méthode Cap Classique, Franschhoek
Sauvignon Blanc, Constantia
Chenin Blanc, Swartland
Pinotage, Stellenbosch
Noble Late Harvest, Elgin', 
'uploads/dinners/sa-dinner.jpg', 'active', 3),

('Coastal Sunset Dinner', 'coastal-sunset-dinner', 'An unforgettable dining experience set against the backdrop of the Indian Ocean sunset. This special dinner combines fresh seafood with carefully selected wines, creating the perfect romantic evening on the Kenyan coast.', NULL, 165.00, 30.00, 8, 
'Welcome: Oysters on ice with mignonette
First Course: Lobster bisque with cognac cream
Second Course: Grilled prawns with garlic butter
Main Course: Catch of the day with tropical salsa
Dessert: Coconut panna cotta with passion fruit', 
'Champagne Rosé, France
Albariño, Rías Baixas, Spain
Vermentino, Sardinia, Italy
Grüner Veltliner, Austria
Moscato Rosa, Alto Adige', 
'uploads/dinners/coastal-dinner.jpg', 'active', 4)

ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

