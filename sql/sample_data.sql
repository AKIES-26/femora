-- ============================================================================
-- FEMORA - Extended Sample Data (sql/sample_data.sql)
-- Safe to run on top of an existing femora_db database:
-- DOES NOT drop, truncate, or delete any existing rows!
-- ============================================================================

USE femora_db;

-- ----------------------------------------------------------------------------
-- 1. ADDITIONAL CATEGORIES (IDs 7..17)
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO categories (id, name, slug, description) VALUES
(7,  'Resin Art & Decor',             'resin-art-decor',       'Coasters, trays, clocks, and keepsakes crafted in resin'),
(8,  'Crochet & Knitting',            'crochet-knitting',      'Handmade amigurumi toys, baby blankets, bags, and woolens'),
(9,  'Painting & Fine Art',           'painting-fine-art',     'Canvas paintings, portrait commissions, and hand-painted decor'),
(10, 'Candles & Home Fragrance',      'candles-fragrance',     'Scented soy candles, wax melts, and natural room mists'),
(11, 'Pickles, Spices & Home Food',   'pickles-homemade-food', 'Traditional pickles, papads, masalas, and daily home tiffins'),
(12, 'Mehndi & Bridal Art',           'mehndi-bridal-art',     'Organic bridal henna cones and festive mehndi bookings'),
(13, 'Pottery & Ceramics',            'pottery-ceramics',      'Wheel-thrown mugs, planters, kulhads, and terracotta decor'),
(14, 'Organic Farming & Natural',     'organic-farming',       'Farm-fresh honey, herbal teas, millet flour, and kitchen gardens'),
(15, 'Soap, Skincare & Bath',         'soap-skincare',         'Cold-process herbal soaps, lip balms, and natural ubtans'),
(16, 'Gift Hampers & Events',         'gift-hampers',          'Festive corporate boxes, wedding favours, and custom hampers'),
(17, 'Tuition & Hobby Classes',       'tuition-classes',       'School tuition, phonics, drawing, and craft workshops');

-- ----------------------------------------------------------------------------
-- 2. PLACEHOLDER NON-LOGIN OWNER ACCOUNTS (IDs 101..125)
-- password_hash = '!no-login!' and is_active = 0 so they cannot log in,
-- while displaying authentic Indian women owner names on business pages.
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO users (id, full_name, email, password_hash, role, phone, city, is_active) VALUES
(101, 'Aarohi Kulkarni',     'sample101@femora.invalid', '!no-login!', 'entrepreneur', '9820100101', 'Pune',       0),
(102, 'Nandini Verma',       'sample102@femora.invalid', '!no-login!', 'entrepreneur', '9820100102', 'Jaipur',     0),
(103, 'Ananya Iyer',         'sample103@femora.invalid', '!no-login!', 'entrepreneur', '9820100103', 'Chennai',    0),
(104, 'Shalini Gupta',       'sample104@femora.invalid', '!no-login!', 'entrepreneur', '9820100104', 'Bhopal',     0),
(105, 'Rukhsar Begum',       'sample105@femora.invalid', '!no-login!', 'entrepreneur', '9820100105', 'Hyderabad',  0),
(106, 'Chitra Menon',        'sample106@femora.invalid', '!no-login!', 'entrepreneur', '9820100106', 'Kochi',      0),
(107, 'Diya Patel',          'sample107@femora.invalid', '!no-login!', 'entrepreneur', '9820100107', 'Ahmedabad',  0),
(108, 'Sunita Deshmukh',     'sample108@femora.invalid', '!no-login!', 'entrepreneur', '9820100108', 'Nagpur',     0),
(109, 'Neha Kapoor',         'sample109@femora.invalid', '!no-login!', 'entrepreneur', '9820100109', 'Chandigarh', 0),
(110, 'Farah Siddiqui',      'sample110@femora.invalid', '!no-login!', 'entrepreneur', '9820100110', 'Lucknow',    0),
(111, 'Kiranpreet Kaur',     'sample111@femora.invalid', '!no-login!', 'entrepreneur', '9820100111', 'Amritsar',   0),
(112, 'Vasudha Rao',         'sample112@femora.invalid', '!no-login!', 'entrepreneur', '9820100112', 'Mysuru',     0),
(113, 'Savitri Devi',        'sample113@femora.invalid', '!no-login!', 'entrepreneur', '9820100113', 'Dehradun',   0),
(114, 'Madhuri Bhatt',       'sample114@femora.invalid', '!no-login!', 'entrepreneur', '9820100114', 'Udaipur',    0),
(115, 'Sneha Agrawal',       'sample115@femora.invalid', '!no-login!', 'entrepreneur', '9820100115', 'Indore',     0),
(116, 'Vidya Krishnan',      'sample116@femora.invalid', '!no-login!', 'entrepreneur', '9820100116', 'Bengaluru',  0),
(117, 'Pooja Malhotra',      'sample117@femora.invalid', '!no-login!', 'entrepreneur', '9820100117', 'Delhi',      0),
(118, 'Rekha Tiwari',        'sample118@femora.invalid', '!no-login!', 'entrepreneur', '9820100118', 'Varanasi',   0),
(119, 'Shilpa Chatterjee',   'sample119@femora.invalid', '!no-login!', 'entrepreneur', '9820100119', 'Kolkata',    0),
(120, 'Mehek Bansal',        'sample120@femora.invalid', '!no-login!', 'entrepreneur', '9820100120', 'Surat',      0),
(121, 'Gayatri Deshpande',   'sample121@femora.invalid', '!no-login!', 'entrepreneur', '9820100121', 'Mumbai',     0),
(122, 'Swati Saxena',        'sample122@femora.invalid', '!no-login!', 'entrepreneur', '9820100122', 'Noida',      0),
(123, 'Bhavna Parmar',       'sample123@femora.invalid', '!no-login!', 'entrepreneur', '9820100123', 'Vadodara',   0),
(124, 'Sana Qureshi',        'sample124@femora.invalid', '!no-login!', 'entrepreneur', '9820100124', 'Mumbai',     0),
(125, 'Lakshmi Gogoi',       'sample125@femora.invalid', '!no-login!', 'entrepreneur', '9820100125', 'Guwahati',   0);

-- ----------------------------------------------------------------------------
-- 3. 25 APPROVED WOMEN-OWNED BUSINESSES (IDs 101..125)
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO businesses (id, user_id, category_id, business_name, tagline, description, city, address, contact_phone, contact_email, whatsapp, is_home_based, is_mom_entrepreneur, is_supplier, status) VALUES
(101, 101,  7, 'Aarohi Resin Creations',      'Glossy ocean coasters & wedding keepsakes',        'Custom epoxy resin trays, wall clocks, and preserved flower keepsakes made in small home batches.',                'Pune',       'Kothrud, Pune',            '9820100101', 'aarohi@example.local',   '9820100101', 1, 0, 0, 'approved'),
(102, 102,  3, 'Nandini Bead & Brass',        'Lightweight boho & festive handmade jewellery',    'Hand-beaded earrings, oxidised chokers, and silk thread bangles crafted by women artisans.',                         'Jaipur',     'Vaishali Nagar, Jaipur',   '9820100102', 'nandini@example.local',  '9820100102', 1, 1, 1, 'approved'),
(103, 103,  8, 'Ananya Crochet Nest',         'Soft cotton baby toys & handmade bags',          '100% combed cotton crochet plushies, coasters, and tote bags crocheted lovingly at home.',                        'Chennai',    'Adyar, Chennai',           '9820100103', 'ananya@example.local',   '9820100103', 1, 1, 0, 'approved'),
(104, 104,  2, 'Shalini Stitch Studio',       'Neat blouse tailoring & kids ethnic wear',       'Quick, reliable saree blouse stitching, salwar suits, and custom kids festive outfits from home.',                 'Bhopal',     'Arera Colony, Bhopal',     '9820100104', 'shalini@example.local',  '9820100104', 1, 1, 0, 'approved'),
(105, 105,  2, 'Rukhsar Handloom Boutique',   'Cotton kurtis & handloom dupattas',              'Curated Pochampally and Kalamkari ethnic wear stitched cleanly with breathable cotton linings.',                    'Hyderabad',  'Banjara Hills, Hyderabad', '9820100105', 'rukhsar@example.local',  '9820100105', 0, 0, 1, 'approved'),
(106, 106,  9, 'Chitra Canvas & Murals',      'Custom family portraits & home wall art',          'Acrylic landscapes, Kerala mural frames, and personalized hand-painted nameplates.',                              'Kochi',      'Panampilly Nagar, Kochi',  '9820100106', 'chitra@example.local',   '9820100106', 1, 0, 0, 'approved'),
(107, 107, 10, 'Diya Soy & Beeswax',          'Clean-burning scented candles for gifts',          'Hand-poured soy wax jars, pillar candles, and botanical wax sachets with soothing essential oils.',                 'Ahmedabad',  'Navrangpura, Ahmedabad',   '9820100107', 'diya@example.local',     '9820100107', 1, 1, 1, 'approved'),
(108, 108, 11, 'Sunita Achaar & Papad',       'Grandma-style mango pickle & spices',            'Sun-dried homemade mango pickle, lemon pickle, and roasted spice powders made with cold-pressed oil.',            'Nagpur',     'Dharampeth, Nagpur',       '9820100108', 'sunita@example.local',   '9820100108', 1, 1, 1, 'approved'),
(109, 109,  1, 'Neha Millet & Brownie Oven',  'Wholesome eggless brownies & tea cakes',         'Freshly baked ragi brownies, banana walnut loaves, and sugar-free oat cookies from a clean home kitchen.',         'Chandigarh', 'Sector 15, Chandigarh',    '9820100109', 'neha@example.local',     '9820100109', 1, 1, 0, 'approved'),
(110, 110, 12, 'Farah Bridal Henna Art',      '100% organic dark-stain mehndi & cones',         'Intricate bridal, baby shower, and festival mehndi bookings plus freshly rolled organic henna cones.',             'Lucknow',    'Aliganj, Lucknow',         '9820100110', 'farah@example.local',    '9820100110', 1, 0, 1, 'approved'),
(111, 111,  2, 'Kiran Phulkari & Threadwork', 'Authentic Punjabi hand embroidery',              'Hand-embroidered dupattas, cushion covers, and table runners crafted by rural and home-based women.',               'Amritsar',   'Ranjit Avenue, Amritsar',  '9820100111', 'kiran@example.local',    '9820100111', 1, 1, 1, 'approved'),
(112, 112, 13, 'Mitti & Wheel Studio',        'Handcrafted ceramic mugs & planters',            'Lead-free glazed stoneware tea cups, terracotta water bottles, and cute succulent pots.',                         'Mysuru',     'Vijayanagar, Mysuru',      '9820100112', 'vasudha@example.local',  '9820100112', 0, 0, 1, 'approved'),
(113, 113, 14, 'Prakriti Farm Basket',        'Raw forest honey & organic herbal teas',         'Direct-from-farm Pahadi honey, lemongrass green tea, and stone-ground mandua flour packed hygienically.',           'Dehradun',   'Rajpur Road, Dehradun',    '9820100113', 'savitri@example.local',  '9820100113', 0, 1, 1, 'approved'),
(114, 114, 15, 'Tulsi & Clay Naturals',       'Gentle handmade herbal soaps & scrubs',          'Zero-chemical cold-process soaps made with goat milk, neem, rose clay, and coconut oil.',                         'Udaipur',    'Fatehpura, Udaipur',       '9820100114', 'madhuri@example.local',  '9820100114', 1, 1, 1, 'approved'),
(115, 115, 16, 'Utsav Ribbon & Hampers',      'Thoughtful festive & corporate gift boxes',      'Ready-to-ship Diwali hampers, wedding welcome baskets, and custom birthday boxes curated from women makers.',       'Indore',     'Vijay Nagar, Indore',      '9820100115', 'sneha@example.local',    '9820100115', 1, 0, 0, 'approved'),
(116, 116, 17, 'Vidya Phonics & Math Hub',    'Friendly online & home classes for kids',        'Small-batch phonics, Vedic math, and Class 1–8 tuition classes taught patiently by an experienced mom.',            'Bengaluru',  'Indiranagar, Bengaluru',   '9820100116', 'vidya@example.local',    '9820100116', 1, 1, 0, 'approved'),
(117, 117,  4, 'Roop Home Salon & Care',      'Hygienic beauty parlour & bridal glow',          'Clean, warm women-only salon offering hair spa, facials, waxing, and party makeup.',                               'Delhi',      'Lajpat Nagar, Delhi',      '9820100117', 'pooja@example.local',    '9820100117', 0, 1, 0, 'approved'),
(118, 118, 11, 'Annapurna Home Tiffins',      'Fresh daily homestyle veg lunch boxes',          'Nutritious dal, sabzi, rotis, and salad delivered warm for students and working professionals.',                    'Varanasi',   'Lanka, Varanasi',          '9820100118', 'rekha@example.local',    '9820100118', 1, 1, 0, 'approved'),
(119, 119,  3, 'Shilpa Terracotta Jewels',    'Hand-painted clay necklaces & jhumkas',          'Eco-friendly baked terracotta jewellery sets painted in vibrant festive colours.',                                  'Kolkata',    'Salt Lake, Kolkata',       '9820100119', 'shilpa@example.local',   '9820100119', 1, 0, 1, 'approved'),
(120, 120,  7, 'Mehek Knot & Decor',          'Boho macrame wall hangings & plant hangers',     'Hand-knotted cotton cord wall art, mirror frames, and indoor plant hangers.',                                     'Surat',      'Vesu, Surat',              '9820100120', 'mehek@example.local',    '9820100120', 1, 1, 0, 'approved'),
(121, 121,  6, 'Harit Kraft & Boxes',         'Eco-friendly packaging for small brands',        'Wholesale corrugated mailer boxes, kraft paper bags, thank-you stickers, and shredded filler.',                   'Mumbai',     'Andheri East, Mumbai',     '9820100121', 'gayatri@example.local',  '9820100121', 0, 0, 1, 'approved'),
(122, 122, 17, 'Rangoli Kids Art Studio',     'Weekend drawing & craft hobby batches',          'Fun creative workshops teaching sketching, clay modelling, and origami for ages 5–14.',                             'Noida',      'Sector 50, Noida',         '9820100122', 'swati@example.local',    '9820100122', 1, 1, 0, 'approved'),
(123, 123, 15, 'Amla & Neem Apothecary',      'Slow-infused herbal hair oils & ubtan',          'Traditional wood-pressed sesame hair oil infused with curry leaves, hibiscus, and amla.',                          'Vadodara',   'Alkapuri, Vadodara',       '9820100123', 'bhavna@example.local',   '9820100123', 1, 1, 1, 'approved'),
(124, 124,  1, 'Sana Sweet Crumbs',           'Custom celebration cakes & cupcakes',            'Theme birthday cakes, chocolate truffle jars, and weekend tea-time dessert boxes.',                                'Mumbai',     'Bandra West, Mumbai',      '9820100124', 'sana@example.local',     '9820100124', 1, 0, 0, 'approved'),
(125, 125,  3, 'Lakshmi Cane Weaves',         'Handmade bamboo baskets & trays',                'Lightweight, durable Assam bamboo storage baskets, bread trays, and lampshades.',                                 'Guwahati',   'Zoo Road, Guwahati',       '9820100125', 'lakshmi@example.local',  '9820100125', 1, 1, 1, 'approved');

-- ----------------------------------------------------------------------------
-- 4. PRODUCTS FOR EACH OF THE 25 BUSINESSES (IDs 101..175)
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO products (id, business_id, product_name, description, price, stock_qty, unit, is_available) VALUES
-- 101 Aarohi Resin Creations
(101, 101, 'Ocean Wave Resin Coasters (Set of 4)', 'Gold-rimmed glossy blue resin coasters with heat resistance.', 750.00, 12, 'set', 1),
(102, 101, 'Pressed Flower Resin Keychain', 'Real dried marigold & rose petals preserved in clear resin.', 250.00, 30, 'piece', 1),
(103, 101, 'Custom Resin Pooja Thali', '10-inch pearl-white floral resin tray with 2 diyas.', 1199.00, 6, 'piece', 1),
-- 102 Nandini Bead & Brass
(104, 102, 'Mirror-Work Oxidised Jhumkas', 'Lightweight festive silver-look earrings.', 320.00, 25, 'pair', 1),
(105, 102, 'Hand-Beaded Pastel Bracelet', 'Adjustable glass-bead bracelet for daily wear.', 240.00, 40, 'piece', 1),
(106, 102, 'Silk Thread Bangles (Set of 6)', 'Custom colour matching for sarees and lehengas.', 480.00, 18, 'set', 1),
-- 103 Ananya Crochet Nest
(107, 103, 'Crochet Bunny Baby Rattle', 'Soft washable 100% cotton yarn rattle safe for infants.', 450.00, 14, 'piece', 1),
(108, 103, 'Daisy Granny Square Tote Bag', 'Sturdy handmade shoulder bag with cotton lining.', 899.00, 8, 'bag', 1),
(109, 103, 'Pastel Crochet Coasters (Set of 4)', 'Thick absorbent flower-shaped mug mats.', 350.00, 20, 'set', 1),
-- 104 Shalini Stitch Studio
(110, 104, 'Designer Padded Blouse Stitching', 'Includes cotton lining, neat back-hook finish, and fitting.', 750.00, 15, 'service', 1),
(111, 104, 'Kids Cotton Lehenga Choli', 'Custom stitched festive outfit for girls aged 2–10.', 1350.00, 6, 'set', 1),
(112, 104, 'Kurti Alteration & Fitting', 'Same-week neat resizing and sleeve adjustments.', 180.00, 30, 'service', 1),
-- 105 Rukhsar Handloom Boutique
(113, 105, 'Pochampally Ikat Cotton Kurti', 'Breathable pure handloom kurti with side pockets.', 1250.00, 16, 'piece', 1),
(114, 105, 'Kalamkari Block-Print Dupatta', '2.5-metre natural-dye cotton dupatta.', 690.00, 22, 'piece', 1),
(115, 105, 'Festive Chanderi Two-Piece Set', 'Kurta and pant set with subtle zari border.', 2450.00, 9, 'set', 1),
-- 106 Chitra Canvas & Murals
(116, 106, 'Custom Family Portrait (A4 Canvas)', 'Hand-painted acrylic portrait from your favourite photo.', 1800.00, 5, 'painting', 1),
(117, 106, 'Wooden Hand-Painted Nameplate', 'Weather-sealed entrance nameplate with floral border.', 950.00, 10, 'piece', 1),
(118, 106, 'Kerala Mural Bookmark Set (5 pcs)', 'Hand-illustrated laminated traditional bookmarks.', 299.00, 35, 'set', 1),
-- 107 Diya Soy & Beeswax
(119, 107, 'Vanilla & Cinnamon Soy Jar Candle', 'Warm bakery aroma in a reusable 200g amber jar.', 420.00, 24, 'jar', 1),
(120, 107, 'Lavender Wardrobe Wax Sachet (2 pcs)', 'Natural beeswax hanging fresheners for cupboards.', 280.00, 30, 'pack', 1),
(121, 107, 'Festive Modak & Lotus Candle Box', 'Box of 6 smokeless floating candles for gifting.', 550.00, 20, 'box', 1),
-- 108 Sunita Achaar & Papad
(122, 108, 'Homemade Punjabi Mango Pickle (500g)', 'Mustard-oil sun-cured kairi achaar with zero vinegar.', 340.00, 28, 'jar', 1),
(123, 108, 'Sweet & Tangy Lemon Pickle (400g)', 'Oil-free aged nimbu achaar great for digestion.', 290.00, 20, 'jar', 1),
(124, 108, 'Urad Dal Handmade Papad (500g)', 'Thin, crispy sun-dried papads rolled by hand.', 210.00, 40, 'pack', 1),
-- 109 Neha Millet & Brownie Oven
(125, 109, 'Fudgy Ragi & Almond Brownies (Box of 6)', 'Eggless dark chocolate brownies made with whole ragi.', 480.00, 12, 'box', 1),
(126, 109, 'Whole-Wheat Banana Walnut Loaf', 'Refined-sugar-free healthy tea cake sweetened with dates.', 390.00, 10, 'loaf', 1),
(127, 109, 'Oats & Cranberry Cookie Jar (300g)', 'Crunchy baked cookies perfect for evening tea.', 270.00, 18, 'jar', 1),
-- 110 Farah Bridal Henna Art
(128, 110, 'Fresh Organic Henna Cones (Pack of 6)', 'Triple-sifted Rajasthani mehndi with pure eucalyptus oil.', 240.00, 50, 'pack', 1),
(129, 110, 'Bridal Full-Hand & Feet Mehndi', 'Custom portrait & traditional motif bridal booking.', 4500.00, 4, 'booking', 1),
(130, 110, 'Festive Arabic Hand Mehndi (Per Hand)', 'Neat floral design for Eid, Karva Chauth, or Teej.', 350.00, 20, 'service', 1),
-- 111 Kiran Phulkari & Threadwork
(131, 111, 'Hand-Embroidered Phulkari Dupatta', 'Vibrant silk-thread geometric work on cotton voile.', 1650.00, 11, 'piece', 1),
(132, 111, 'Embroidered Cushion Covers (Pair)', '16x16 inch pure cotton covers with floral threadwork.', 780.00, 14, 'pair', 1),
(133, 111, 'Monogrammed Handkerchief Gift Set', 'Set of 3 soft cotton hankies with custom initials.', 360.00, 25, 'set', 1),
-- 112 Mitti & Wheel Studio
(134, 112, 'Speckled Ceramic Chai Kulhads (Set of 4)', 'Microwave-safe wheel-thrown stoneware mugs.', 680.00, 15, 'set', 1),
(135, 112, 'Terracotta Desk Succulent Planter', 'Breathable clay pot with drainage tray.', 260.00, 30, 'piece', 1),
(136, 112, 'Hand-Glazed Serving Bowl', '8-inch salad and curry bowl in sage green glaze.', 790.00, 8, 'piece', 1),
-- 113 Prakriti Farm Basket
(137, 113, 'Raw Multiflora Forest Honey (500g)', 'Unheated pure honey harvested ethically.', 450.00, 22, 'jar', 1),
(138, 113, 'Lemongrass & Tulsi Herbal Tea (100g)', 'Sun-dried caffeine-free immunity tea leaves.', 220.00, 35, 'pack', 1),
(139, 113, 'Stone-Ground Ragi & Mandua Flour (1kg)', 'Freshly milled mountain millet flour.', 160.00, 40, 'pack', 1),
-- 114 Tulsi & Clay Naturals
(140, 114, 'Goat Milk & Oatmeal Gentle Soap', 'Fragrance-free nourishing bar for sensitive skin.', 160.00, 45, 'bar', 1),
(141, 114, 'Rose & Sandalwood Bridal Ubtan (150g)', 'Traditional glow face and body pack.', 240.00, 30, 'jar', 1),
(142, 114, 'Beetroot & Shea Butter Lip Balm', 'Moisturizing natural tint in a pocket tin.', 140.00, 50, 'tin', 1),
-- 115 Utsav Ribbon & Hampers
(143, 115, 'Self-Care Spa Gift Box', 'Includes 1 soy candle, 1 herbal soap, and greeting card.', 799.00, 20, 'box', 1),
(144, 115, 'Diwali Dry Fruit & Diya Hamper', 'Assorted almonds, cashews, and 2 hand-painted diyas.', 950.00, 25, 'box', 1),
(145, 115, 'Custom Wedding Return Favours (20 pcs)', 'Mini ribboned potli bags with sweet treats.', 2200.00, 10, 'lot', 1),
-- 116 Vidya Phonics & Math Hub
(146, 116, 'Kids Phonics & Reading Batch (Monthly)', '12 interactive small-group sessions for ages 4–8.', 1200.00, 10, 'month', 1),
(147, 116, 'Class 5–8 Math Confidence Tuition', 'Concept-first weekly practice and homework help.', 1500.00, 8, 'month', 1),
(148, 116, 'Vedic Math Speed Workshop (4 Days)', 'Fun mental calculation tricks for school kids.', 499.00, 15, 'course', 1),
-- 117 Roop Home Salon & Care
(149, 117, 'Fruit Cleanup & Herbal Glow Facial', 'Relaxing 45-minute natural skin care session.', 650.00, 20, 'session', 1),
(150, 117, 'Hot Oil Hair Spa & Head Massage', 'Nourishing herbal oil treatment with steam.', 550.00, 20, 'session', 1),
(151, 117, 'Party Makeup & Saree Draping', 'Clean natural look for weddings and college functions.', 1800.00, 8, 'booking', 1),
-- 118 Annapurna Home Tiffins
(152, 118, 'Standard Homestyle Veg Thali', '4 phulkas, dal, seasonal sabzi, rice, and salad.', 110.00, 30, 'meal', 1),
(153, 118, 'Weekly Lunch Tiffin Subscription (6 Days)', 'Fresh morning-cooked lunch delivered on time.', 600.00, 20, 'week', 1),
(154, 118, 'Homemade Besan Ladoo (500g)', 'Prepared in pure cow ghee with roasted almonds.', 420.00, 15, 'box', 1),
-- 119 Shilpa Terracotta Jewels
(155, 119, 'Durga Hand-Painted Choker Set', 'Statement terracotta necklace with matching earrings.', 690.00, 12, 'set', 1),
(156, 119, 'Minimal Clay Stud Earrings', 'Cute colourful studs for college and office.', 180.00, 40, 'pair', 1),
(157, 119, 'Boho Painted Clay Pendant', 'Corded hand-painted earthy pendant.', 310.00, 18, 'piece', 1),
-- 120 Mehek Knot & Decor
(158, 120, 'Macrame Leaf Wall Hanging', '3-leaf pastel woven cotton wall decor.', 650.00, 10, 'piece', 1),
(159, 120, 'Double-Tier Plant Hanger', 'Holds two 6-inch pots near sunny balconies.', 490.00, 16, 'piece', 1),
(160, 120, 'Boho Cotton Table Runner', '60-inch knotted ivory dining runner.', 890.00, 7, 'piece', 1),
-- 121 Harit Kraft & Boxes
(161, 121, 'Brown Kraft Mailer Boxes (Pack of 25)', 'Strong 3-ply 8x6x3 inch shipping boxes.', 625.00, 60, 'pack', 1),
(162, 121, 'Thank You Gold-Foil Stickers (Roll of 100)', '1.5-inch round stickers for small business parcels.', 180.00, 80, 'roll', 1),
(163, 121, 'Eco Cotton Drawstring Pouches (Pack of 20)', 'Reusable jewellery and gift pouches.', 540.00, 40, 'pack', 1),
-- 122 Rangoli Kids Art Studio
(164, 122, 'Weekend Drawing & Colouring Batch', '4 Saturday classes per month including paper kit.', 800.00, 12, 'month', 1),
(165, 122, 'Clay & Origami Craft Camp (5 Days)', 'Hands-on holiday creativity camp for ages 6–12.', 650.00, 15, 'camp', 1),
-- 123 Amla & Neem Apothecary
(166, 123, 'Hibiscus & Curry Leaf Hair Oil (200ml)', 'Slow-cooked herbal oil to reduce hair fall.', 320.00, 30, 'bottle', 1),
(167, 123, 'Neem & Shikakai Herbal Hair Wash Powder', '100% pure botanical cleanser without sulphates.', 210.00, 25, 'pack', 1),
-- 124 Sana Sweet Crumbs
(168, 124, 'Eggless Dutch Truffle Cake (500g)', 'Rich dark chocolate ganache celebration cake.', 650.00, 10, 'cake', 1),
(169, 124, 'Assorted Cupcakes (Box of 6)', 'Vanilla bean, red velvet, and Belgian chocolate.', 420.00, 14, 'box', 1),
(170, 124, 'Lotus Biscoff Dessert Jar', 'Layered chilled cheesecake jar.', 220.00, 20, 'jar', 1),
-- 125 Lakshmi Cane Weaves
(171, 125, 'Woven Bamboo Roti & Fruit Basket', 'Eco-friendly handwoven round kitchen basket.', 340.00, 24, 'piece', 1),
(172, 125, 'Cane Storage Organizer Tray (Set of 2)', 'Neat desk and dresser organizers.', 580.00, 16, 'set', 1);

-- ----------------------------------------------------------------------------
-- 5. 25+ RULE-BASED BUSINESS IDEAS (IDs 101..126)
-- Covers all interests & all 3 budget ranges (<5000, 5000-20000, >20000)
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO business_ideas (id, title, interest_area, required_skill, min_budget, max_budget, home_based_friendly, description, first_steps) VALUES
(101, 'Homemade Pickle & Spice Masala Packs',     'cooking',    'cooking',      1500,  4500,  1, 'Make small-batch mango pickle, chutney powder, and garam masala from your kitchen.', '1. Test 2 family recipes. 2. Pack in clean 250g glass jars. 3. Offer tasting samples to neighbours.'),
(102, 'Weekend Snack & Samosa Pre-Order Box',     'cooking',    'cooking',      2000,  5000,  1, 'Take Friday/Saturday WhatsApp pre-orders for fresh home snacks or dhokla.', '1. Pick 2 evening snacks. 2. Announce orders close Friday 12 PM. 3. Deliver within 3 km.'),
(103, 'Cloud Kitchen & Daily Veg Meal Tiffins',   'cooking',    'cooking',      12000, 35000, 1, 'Run a structured monthly tiffin subscription for students and offices.', '1. Plan a 6-day menu. 2. Buy leak-proof steel/kraft boxes. 3. Partner with nearby hostels.'),
(104, 'Eggless Cupcake & Jar Cake Studio',        'baking',     'cooking',      3000,  8000,  1, 'Bake easy no-fondant jar cakes and cupcakes using a basic OTG oven.', '1. Master chocolate & vanilla bases. 2. Click daylight photos. 3. Sell weekend boxes of 4.'),
(105, 'Healthy Millet Cookies & Granola Jars',    'baking',     'cooking',      4000,  15000, 1, 'Sell ragi, oats, and jaggery cookies to fitness-conscious moms and offices.', '1. Source clean millet flour. 2. Print simple ingredient labels. 3. Offer sample packs at gyms.'),
(106, 'Custom Theme Cake & Dessert Bar',          'baking',     'cooking',      22000, 45000, 1, 'Craft birthday theme cakes, brownies, and event dessert tables.', '1. Invest in a stand mixer & turntable. 2. Build a 6-cake photo portfolio. 3. List on FEMORA.'),
(107, 'Resin Coasters & Flower Keepsake Art',     'art',        'crafting',     3000,  9000,  1, 'Preserve wedding garlands and create glossy resin coasters and keychains.', '1. Buy a beginner 500g resin kit + silicone moulds. 2. Practice in a ventilated corner. 3. Post reels.'),
(108, 'Hand-Painted Wooden Nameplates & Canvas',  'art',        'painting',     2000,  6000,  1, 'Paint custom house nameplates, pet portraits, and colourful fridge magnets.', '1. Paint 3 sample pieces. 2. Varnish for durability. 3. Share in apartment WhatsApp groups.'),
(109, 'Home Art Workshop & Ceramic Studio',       'art',        'painting',     22000, 60000, 0, 'Host weekend paint-and-sip or pottery workshops for kids and adults.', '1. Prepare 10 easel kits. 2. Host a Sunday morning batch. 3. Offer birthday art parties.'),
(110, 'Polymer Clay & Beaded Earrings',           'crafts',     'crafting',     2000,  4500,  1, 'Make feather-light colourful earrings and bracelets from a small table.', '1. Buy basic pliers, hooks, and clay. 2. Make 10 pairs. 3. Sell via college stalls & Instagram.'),
(111, 'Scented Soy Wax Candles & Wax Sachets',    'crafts',     'crafting',     3500,  12000, 1, 'Pour calming lavender and vanilla soy candles in reusable jars.', '1. Order 2kg soy wax & wicks. 2. Test burn time safely. 3. Bundle 2 candles for gifting.'),
(112, 'Festive & Corporate Gift Hamper Business', 'crafts',     'crafting',     15000, 40000, 1, 'Curate Diwali, Rakhi, and wedding hampers combining snacks, candles, and cards.', '1. Partner with FEMORA makers for items. 2. Design 3 budget tiers. 3. Pitch to local offices.'),
(113, 'Blouse Stitching & Home Alteration Desk',  'sewing',     'stitching',    4000,  12000, 1, 'Offer neat saree blouse stitching, fall-pico, and fast dress alterations.', '1. Set a clear rate card. 2. Promise 4-day delivery. 3. Put a small board outside your home.'),
(114, 'Crochet Baby Toys & Cotton Tote Bags',     'sewing',     'stitching',    1500,  4500,  1, 'Crochet soft cotton baby booties, rattles, and stylish tote bags.', '1. Buy 10 skeins of soft cotton yarn. 2. Finish 3 items. 3. Sell as baby shower gifts.'),
(115, 'Custom Ethnic Boutique & Embroidery Unit', 'sewing',     'stitching',    25000, 75000, 0, 'Design tailored kurtis, dupattas, and bridal embroidery outfits.', '1. Hire 1 helper tailor as orders grow. 2. Source handloom fabrics. 3. Host home exhibitions.'),
(116, 'Kids Phonics & Primary Tuition Classes',   'teaching',   'teaching',     500,   3000,  1, 'Teach reading, math, or school homework to small groups from home or Zoom.', '1. Choose one age group (e.g. Grade 1–5). 2. Offer 1 free demo class. 3. Charge monthly fees.'),
(117, 'Spoken English & Interview Prep Coaching', 'teaching',   'teaching',     1000,  5000,  1, 'Coach college students and homemakers in confident spoken English online.', '1. Create a 4-week practice plan. 2. Record a 1-min intro video. 3. Start with 5 learners.'),
(118, 'Skill Academy & Hobby Workshop Centre',    'teaching',   'teaching',     20000, 50000, 0, 'Run structured weekend batches in baking, art, or stitching for women.', '1. Pick a clean sunlit room. 2. Print certificates. 3. Partner with local schools.'),
(119, 'Organic Bridal Mehndi & Henna Cones',      'beauty',     'beauty',       1200,  4000,  1, 'Roll fresh organic henna cones and take festival or bridal mehndi bookings.', '1. Mix pure henna powder + essential oil. 2. Practice 5 neat designs. 3. Share close-up photos.'),
(120, 'Natural Herbal Soaps & Ubtan Jars',        'beauty',     'beauty',       4500,  15000, 1, 'Craft melt-and-pour or cold-process soaps using neem, rose, and sandalwood.', '1. Start with 10-bar batches. 2. Wrap neatly in kraft paper. 3. Sell in 3-bar combo packs.'),
(121, 'Home-Style Women Salon & Makeup Studio',   'beauty',     'beauty',       25000, 80000, 0, 'Provide clean facials, hair spa, and party makeup for neighbourhood women.', '1. Create a hygienic service menu. 2. Offer first-visit packages. 3. Take bookings by phone.'),
(122, 'Balcony Microgreens & Herb Pots',          'farming',    'farming',      1500,  4500,  1, 'Grow pesticide-free mint, basil, wheatgrass, and starter herb pots on your terrace.', '1. Buy cocopeat, trays, and seeds. 2. Harvest in 10–14 days. 3. Sell fresh packs locally.'),
(123, 'Herbal Tea Blends & Dried Flower Packs',   'farming',    'farming',      5000,  18000, 1, 'Dry lemongrass, tulsi, and chamomile into fragrant wellness tea pouches.', '1. Source clean farm herbs. 2. Pack in zip-lock kraft pouches. 3. Offer tasting sachets.'),
(124, 'Direct Farm Honey, Ghee & Millet Store',   'farming',    'farming',      22000, 60000, 0, 'Source pure honey, A2 ghee, and millets directly from rural women farmers.', '1. Verify farm purity. 2. Brand clean glass jars. 3. Offer monthly family subscription boxes.'),
(125, 'Canva Poster & WhatsApp Catalogue Service','technology', 'social_media', 500,   3500,  1, 'Design neat menus, Instagram posts, and flyers for local women-owned shops.', '1. Build 5 sample posters in Canva. 2. Pitch 5 local bakers/boutiques. 3. Charge per pack.'),
(126, 'Small Business Reel Editing & Store Setup','technology', 'social_media', 5000,  18000, 1, 'Help home businesses set up Instagram shops, digital catalogues, and product reels.', '1. Learn simple phone video editing. 2. Offer a starter 4-reel monthly plan. 3. Grow via referrals.');

-- ----------------------------------------------------------------------------
-- 6. EXTRA COMMUNITY SAMPLE DATA (Requests, Collabs, Funding, Alerts, Stories)
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO customer_requests (id, user_id, category_id, title, details, budget, city, status) VALUES
(101, 6,  7, 'Custom Ocean Resin Coasters (Set of 6) for Housewarming', 'Looking for blue and gold coasters packed neatly in a gift box by next month.', 'Rs. 1,000 - 1,400', 'Pune', 'open'),
(102, 6, 11, '2kg Homemade Mango & Lemon Pickle for Hostel', 'Need hygienic homestyle achar without artificial preservatives.', 'Rs. 900 - 1,200', 'Nagpur', 'open'),
(103, 6,  2, '2 Cotton Chikankari or Ikat Kurtis (Size M)', 'Prefer breathable pure cotton with pockets for daily college wear.', 'Rs. 2,500 total', 'Hyderabad', 'open');

INSERT IGNORE INTO collaborations (id, user_id, business_id, title, looking_for, description, city, status) VALUES
(101, 4, 3, 'Candle Maker Looking for Eco Box Supplier', 'Kraft Packaging Supplier', 'Need 200 small kraft boxes every month with custom thank-you stickers for my soy candle studio.', 'Kochi', 'open'),
(102, 5, 4, 'Offering Mini Product Photo Shoots for Bakers & Crafters', 'Bakers / Resin Artists', 'Looking to partner with 3 handmade brands for styled tabletop photography and Instagram reels.', 'Pune', 'open');

INSERT IGNORE INTO funding_goals (id, business_id, title, purpose, target_amount, raised_interest_count, status) VALUES
(101, 108, 'Solar Dehydrator for Hygienic Pickle & Papad Drying', 'Allows year-round dust-free drying during monsoon months and doubles monthly production.', 22000.00, 3, 'active'),
(102, 103, 'Bulk Organic Cotton Yarn Stock for Holiday Orders', 'Buying 100 cones directly from mill lowers toy & tote cost by 20%.', 12000.00, 2, 'active');

INSERT IGNORE INTO opportunities (id, title, opportunity_type, organizer, deadline, description, link_url) VALUES
(101, 'PM MUDRA Yojana — Shishu & Kishore Loans for Women', 'scheme', 'Government of India', '2027-08-31', 'Collateral-free micro-business loans up to Rs. 50,000 (Shishu) and Rs. 5 lakh (Kishore) for small startups.', 'https://www.mudra.org.in'),
(102, 'Women Home-Bakers & Crafters Hygiene & Pricing Bootcamp', 'workshop', 'FEMORA Learning Circle', '2027-03-20', 'Free 90-minute weekend session on food packaging, pricing formulas, and WhatsApp catalogues.', '#'),
(103, 'Seed Grant for Eco-Friendly Women Micro-Enterprises', 'grant', 'Green Makers Foundation', '2027-05-15', 'Micro-grants of Rs. 25,000 for women producing plastic-free packaging, handmade crafts, or organic foods.', '#');

INSERT IGNORE INTO business_stories (id, user_id, business_id, title, story_text, lesson_learned) VALUES
(101, 3, 2, 'My First Boutique Order Came from One Neighbour', 'When I stitched my first chikankari kurta sample at home, I was nervous to tell anyone the price. My neighbour loved the neat finishing and ordered 3 more for her sisters!', 'Do not underprice neat craftsmanship—quality speaks for itself.'),
(102, 5, 4, 'Shooting Product Photos on a Window Sill', 'I started Kavita Lens & Design with just my phone, a white chart paper, and morning sunlight near my balcony. That simple portfolio got me my first 5 women-owned brand clients.', 'You do not need expensive gear to start—good light and patience are enough.');
