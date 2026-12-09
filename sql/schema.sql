-- ============================================================================
-- FEMORA - Women Entrepreneurship Platform
-- Database Schema & Sample Data
-- Created by Alishba & Annie
-- ============================================================================

CREATE DATABASE IF NOT EXISTS femora_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE femora_db;

-- Disable foreign key checks temporarily so tables can be recreated cleanly
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS business_stories;
DROP TABLE IF EXISTS opportunities;
DROP TABLE IF EXISTS customer_rewards;
DROP TABLE IF EXISTS marketing_templates;
DROP TABLE IF EXISTS orders_enquiries;
DROP TABLE IF EXISTS funding_interests;
DROP TABLE IF EXISTS funding_goals;
DROP TABLE IF EXISTS request_responses;
DROP TABLE IF EXISTS customer_requests;
DROP TABLE IF EXISTS challenge_progress;
DROP TABLE IF EXISTS challenge_tasks;
DROP TABLE IF EXISTS collaboration_responses;
DROP TABLE IF EXISTS collaborations;
DROP TABLE IF EXISTS business_ideas;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS businesses;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. USERS (Customers/Supporters, Entrepreneurs, and Admin)
-- ----------------------------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer', 'entrepreneur', 'admin') NOT NULL DEFAULT 'customer',
    phone VARCHAR(20) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 2. CATEGORIES (Business categories for Directory & Filters)
-- ----------------------------------------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 3. BUSINESSES (Women-owned businesses linked to a user and a category)
-- ----------------------------------------------------------------------------
CREATE TABLE businesses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    business_name VARCHAR(150) NOT NULL,
    tagline VARCHAR(200) DEFAULT NULL,
    description TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    contact_phone VARCHAR(20) DEFAULT NULL,
    contact_email VARCHAR(150) DEFAULT NULL,
    whatsapp VARCHAR(20) DEFAULT NULL,
    is_home_based TINYINT(1) NOT NULL DEFAULT 0,
    is_mom_entrepreneur TINYINT(1) NOT NULL DEFAULT 0,
    is_supplier TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_businesses_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_businesses_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. PRODUCTS (Items or services sold by each business)
-- ----------------------------------------------------------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    stock_qty INT NOT NULL DEFAULT 0,
    unit VARCHAR(50) DEFAULT 'piece',
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_business FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 5. CONTACT_MESSAGES (Messages submitted from the Contact Us page)
-- ----------------------------------------------------------------------------
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 6. BUSINESS_IDEAS (Feature 1: Rule-based Business Idea Suggester)
-- ----------------------------------------------------------------------------
CREATE TABLE business_ideas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    interest_area VARCHAR(100) NOT NULL,
    required_skill VARCHAR(100) NOT NULL,
    min_budget INT NOT NULL DEFAULT 0,
    max_budget INT NOT NULL DEFAULT 10000,
    home_based_friendly TINYINT(1) NOT NULL DEFAULT 1,
    description TEXT NOT NULL,
    first_steps TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 7. COLLABORATIONS (Feature 2: Collaboration Corner posts)
-- ----------------------------------------------------------------------------
CREATE TABLE collaborations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    business_id INT DEFAULT NULL,
    title VARCHAR(150) NOT NULL,
    looking_for VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    city VARCHAR(100) DEFAULT NULL,
    status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_collab_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_collab_business FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 8. COLLABORATION_RESPONSES (Replies to Collaboration Corner posts)
-- ----------------------------------------------------------------------------
CREATE TABLE collaboration_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    collaboration_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_collab_resp_collab FOREIGN KEY (collaboration_id) REFERENCES collaborations(id) ON DELETE CASCADE,
    CONSTRAINT fk_collab_resp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 9. CHALLENGE_TASKS (Feature 3: 30-Day Business Challenge daily tasks)
-- ----------------------------------------------------------------------------
CREATE TABLE challenge_tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day_number INT NOT NULL UNIQUE,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    tip VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 10. CHALLENGE_PROGRESS (Per-user completion tracking for the 30-Day Challenge)
-- ----------------------------------------------------------------------------
CREATE TABLE challenge_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    task_id INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_progress_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_progress_task FOREIGN KEY (task_id) REFERENCES challenge_tasks(id) ON DELETE CASCADE,
    UNIQUE KEY uq_user_task (user_id, task_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 11. CUSTOMER_REQUESTS (Feature 5: Customer Request Board)
-- ----------------------------------------------------------------------------
CREATE TABLE customer_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT DEFAULT NULL,
    title VARCHAR(150) NOT NULL,
    details TEXT NOT NULL,
    budget VARCHAR(80) DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    status ENUM('open', 'fulfilled') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_req_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_req_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 12. REQUEST_RESPONSES (Entrepreneurs replying to customer requests)
-- ----------------------------------------------------------------------------
CREATE TABLE request_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    entrepreneur_id INT NOT NULL,
    message TEXT NOT NULL,
    quoted_price DECIMAL(10, 2) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_req_resp_request FOREIGN KEY (request_id) REFERENCES customer_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_req_resp_user FOREIGN KEY (entrepreneur_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 13. FUNDING_GOALS (Feature 7: Funding & Support Board)
-- ----------------------------------------------------------------------------
CREATE TABLE funding_goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    purpose TEXT NOT NULL,
    target_amount DECIMAL(10, 2) NOT NULL,
    raised_interest_count INT NOT NULL DEFAULT 0,
    status ENUM('active', 'completed') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_funding_business FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 14. FUNDING_INTERESTS (Supporters expressing interest in funding goals)
-- ----------------------------------------------------------------------------
CREATE TABLE funding_interests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    funding_goal_id INT NOT NULL,
    supporter_name VARCHAR(100) NOT NULL,
    supporter_email VARCHAR(150) NOT NULL,
    support_type VARCHAR(100) NOT NULL,
    message TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_interest_goal FOREIGN KEY (funding_goal_id) REFERENCES funding_goals(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 15. ORDERS_ENQUIRIES (Feature 8: Smart Business Manager - orders & enquiries)
-- ----------------------------------------------------------------------------
CREATE TABLE orders_enquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    business_id INT NOT NULL,
    product_id INT DEFAULT NULL,
    customer_user_id INT DEFAULT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_contact VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    record_type ENUM('enquiry', 'order') NOT NULL DEFAULT 'enquiry',
    status ENUM('new', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'new',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_order_business FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    CONSTRAINT fk_order_customer FOREIGN KEY (customer_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 16. MARKETING_TEMPLATES (Feature 9: Marketing Assistant templates)
-- ----------------------------------------------------------------------------
CREATE TABLE marketing_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(80) NOT NULL,
    title VARCHAR(150) NOT NULL,
    template_text TEXT NOT NULL,
    best_for VARCHAR(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 17. CUSTOMER_REWARDS (Feature 11: Repeat Customer Reward points)
-- ----------------------------------------------------------------------------
CREATE TABLE customer_rewards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_user_id INT NOT NULL,
    business_id INT NOT NULL,
    points INT NOT NULL DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_reward_customer FOREIGN KEY (customer_user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_reward_business FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE CASCADE,
    UNIQUE KEY uq_customer_business (customer_user_id, business_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 18. OPPORTUNITIES (Feature 12: Opportunity Alerts - schemes, events, grants)
-- ----------------------------------------------------------------------------
CREATE TABLE opportunities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    opportunity_type ENUM('scheme', 'event', 'grant', 'workshop') NOT NULL DEFAULT 'scheme',
    organizer VARCHAR(150) DEFAULT NULL,
    deadline DATE DEFAULT NULL,
    description TEXT NOT NULL,
    link_url VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 19. BUSINESS_STORIES (Feature 14: My First Business Story)
-- ----------------------------------------------------------------------------
CREATE TABLE business_stories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    business_id INT DEFAULT NULL,
    title VARCHAR(180) NOT NULL,
    story_text TEXT NOT NULL,
    lesson_learned VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_story_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_story_business FOREIGN KEY (business_id) REFERENCES businesses(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================================
-- SAMPLE DATA
-- Demo Passwords:
--   Admin (admin@femora.local):      admin123
--   All sample users & entrepreneurs: femora123
-- ============================================================================

INSERT INTO users (id, full_name, email, password_hash, role, phone, city) VALUES
(1, 'FEMORA Admin', 'admin@femora.local', '$2y$10$08lJFFvNXIgQi/MrzShky.rdmjHjIvE1gQXedo/T2TCGO66If08vO', 'admin', '9000000001', 'Mumbai'),
(2, 'Meera Sharma', 'meera@femora.local', '$2y$10$05KubvYJG0sv/.LV6umzSuXNQf5zUq0To0NByJv/nSsTefggZBXOm', 'entrepreneur', '9876543210', 'Jaipur'),
(3, 'Zoya Khan', 'zoya@femora.local', '$2y$10$05KubvYJG0sv/.LV6umzSuXNQf5zUq0To0NByJv/nSsTefggZBXOm', 'entrepreneur', '9876543211', 'Lucknow'),
(4, 'Priya Nair', 'priya@femora.local', '$2y$10$05KubvYJG0sv/.LV6umzSuXNQf5zUq0To0NByJv/nSsTefggZBXOm', 'entrepreneur', '9876543212', 'Kochi'),
(5, 'Kavita Joshi', 'kavita@femora.local', '$2y$10$05KubvYJG0sv/.LV6umzSuXNQf5zUq0To0NByJv/nSsTefggZBXOm', 'entrepreneur', '9876543213', 'Pune'),
(6, 'Riya Verma', 'riya@femora.local', '$2y$10$05KubvYJG0sv/.LV6umzSuXNQf5zUq0To0NByJv/nSsTefggZBXOm', 'customer', '9876543214', 'Delhi');

INSERT INTO categories (id, name, slug, description) VALUES
(1, 'Home Bakery & Food', 'home-bakery-food', 'Homemade cakes, snacks, pickles, tiffins, and healthy treats'),
(2, 'Boutique & Tailoring', 'boutique-tailoring', 'Custom ethnic wear, embroidery, and home tailoring'),
(3, 'Handmade Crafts & Jewellery', 'handmade-crafts', 'Artisan jewellery, candles, crochet, and gift hampers'),
(4, 'Beauty & Wellness', 'beauty-wellness', 'Natural skincare, mehendi, and home salon services'),
(5, 'Digital & Creative Services', 'digital-creative', 'Photography, graphic design, social media, and tutoring'),
(6, 'Packaging & Raw Materials', 'packaging-supplies', 'Boxes, eco-bags, ribbons, and craft supplies');

INSERT INTO businesses (id, user_id, category_id, business_name, tagline, description, city, address, contact_phone, contact_email, whatsapp, is_home_based, is_mom_entrepreneur, is_supplier, status) VALUES
(1, 2, 1, 'Meera''s Oven Studio', 'Freshly baked eggless treats from our home kitchen', 'Home-based bakery crafting custom birthday cakes, millet cookies, and festive hampers with zero preservatives.', 'Jaipur', 'Malviya Nagar, Jaipur', '9876543210', 'meera@femora.local', '9876543210', 1, 1, 0, 'approved'),
(2, 3, 2, 'Zoya Chikankari Boutique', 'Hand-embroidered elegance by women artisans', 'Custom kurtis, dupattas, and bridal alterations combining traditional Lucknowi stitches with modern silhouettes.', 'Lucknow', 'Gomti Nagar, Lucknow', '9876543211', 'zoya@femora.local', '9876543211', 0, 0, 1, 'approved'),
(3, 4, 3, 'Bloom & Clay Studio', 'Handmade soy candles and polymer clay earrings', 'Eco-friendly scented candles and lightweight artisan earrings crafted in small batches from home.', 'Kochi', 'Edappally, Kochi', '9876543212', 'priya@femora.local', '9876543212', 1, 1, 1, 'approved'),
(4, 5, 5, 'Kavita Lens & Design', 'Product photography & branding for small businesses', 'Helping women-led brands shine online with affordable product shoots, logos, and Instagram kits.', 'Pune', 'Kothrud, Pune', '9876543213', 'kavita@femora.local', '9876543213', 1, 0, 0, 'approved');

INSERT INTO products (business_id, product_name, description, price, stock_qty, unit, is_available) VALUES
(1, 'Belgian Chocolate Bento Cake', '400g eggless rich chocolate mini celebration cake.', 450.00, 10, 'cake', 1),
(1, 'Ragi & Jaggery Cookies (250g)', 'Healthy home-baked millet cookies sweetened with organic jaggery.', 220.00, 25, 'pack', 1),
(2, 'Pastel Chikankari Kurti', 'Pure cotton kurti with delicate hand embroidery.', 1450.00, 12, 'piece', 1),
(2, 'Custom Blouse Stitching', 'Tailored fitting with lining and piping options.', 650.00, 20, 'service', 1),
(3, 'Lavender Soy Jar Candle', 'Hand-poured 180g soy wax candle with calming lavender essential oil.', 380.00, 18, 'jar', 1),
(3, 'Floral Clay Statement Earrings', 'Feather-light handmade polymer clay earrings.', 299.00, 30, 'pair', 1),
(4, 'Starter Product Shoot (10 Photos)', 'Clean styled product photos ready for WhatsApp & Instagram.', 1500.00, 5, 'package', 1);

INSERT INTO business_ideas (title, interest_area, required_skill, min_budget, max_budget, home_based_friendly, description, first_steps) VALUES
('Home Tiffin & Healthy Lunch Box Service', 'food', 'cooking', 2000, 10000, 1, 'Prepare fresh, hygienic homemade meals for college students and office workers nearby.', '1. Finalize a 5-day rotating menu. 2. Test with 5 neighbours. 3. Share a WhatsApp menu card in local groups.'),
('Custom Eggless Cupcake & Jar Cake Kitchen', 'food', 'cooking', 3000, 15000, 1, 'Start with small-batch jar cakes and cupcakes requiring minimal baking equipment.', '1. Practice 3 bestseller flavours. 2. Take bright daylight photos. 3. Offer tasting boxes on weekends.'),
('Handmade Soy Candles & Gift Hampers', 'crafts', 'crafting', 2500, 12000, 1, 'Create scented jar candles and festive gift boxes from a spare table at home.', '1. Buy a starter soy wax & wick kit. 2. Design simple labels. 3. Partner with local boutiques for festive stalls.'),
('Home Boutique & Alteration Studio', 'fashion', 'stitching', 5000, 25000, 1, 'Offer fast, reliable blouse stitching, kids wear, and dress alterations from home.', '1. Set clear rate cards. 2. Start with neighbourhood flyers. 3. Collect before-and-after fitting photos.'),
('Social Media & Canva Poster Service', 'digital', 'social_media', 0, 3000, 1, 'Design Instagram posts, WhatsApp catalogues, and reels for local women-owned businesses.', '1. Build 5 sample posters in Canva. 2. Offer a starter pack to 3 local shops. 3. Grow through referrals.'),
('Online Hobby & Academic Tuition Classes', 'education', 'teaching', 0, 2000, 1, 'Teach school subjects, spoken English, art, or coding from home via live video or small batches.', '1. Pick one age group. 2. Host a free 45-minute demo class. 3. Create a monthly fee schedule.');

INSERT INTO collaborations (user_id, business_id, title, looking_for, description, city, status) VALUES
(2, 1, 'Need Product Photographer for Diwali Cookie Boxes', 'Product Photographer', 'Launching 4 new festive cookie hampers next week and looking for a women photographer in Jaipur or remote barter.', 'Jaipur', 'open'),
(3, 2, 'Looking for Handmade Jewellery Maker for Festive Pop-Up', 'Handmade Jewellery Maker', 'Hosting a 2-day boutique exhibition and would love to pair ethnic kurtis with matching handmade earrings.', 'Lucknow', 'open');

INSERT INTO collaboration_responses (collaboration_id, user_id, message) VALUES
(1, 5, 'Hi Meera! I would love to shoot your cookie boxes—you can courier one sample box to Pune or we can plan a studio-style flatlay!');

INSERT INTO challenge_tasks (day_number, title, description, tip) VALUES
(1, 'Define Your One-Line Business Pitch', 'Write one simple sentence explaining what you sell, who it helps, and why it is special.', 'Keep it under 20 words so anyone remembers it.'),
(2, 'Pick Your Top 3 Products or Services', 'List the 3 items you can make best and fastest right now without buying extra equipment.', 'Start small; too many options confuse buyers.'),
(3, 'Calculate Your Real Cost & Price', 'Write down raw material, packaging, and delivery costs, then add a fair profit for your time.', 'Never forget to include your own labour hours.'),
(4, 'Choose a Memorable Brand Name', 'Pick a short, easy-to-spell name and check that it feels warm and trustworthy.', 'Say it aloud three times to test how it sounds.'),
(5, 'Create Your Clean Product Rate Card', 'Make a neat 1-page price list on paper or Canva with clear prices and sizes.', 'Clear pricing builds instant trust on WhatsApp.'),
(6, 'Take 5 Bright Daylight Photos', 'Place your product near a window in natural morning light on a plain background and click 5 photos.', 'Wipe your phone lens first—it makes a huge difference!'),
(7, 'Write Your Founder Story', 'Write 4–5 lines about why you started this business and what motivates you.', 'People love supporting real women behind small brands.'),
(8, 'Set Up a WhatsApp Business Profile', 'Add your business name, hours, address/city, and short bio to WhatsApp Business.', 'Turn on an automated friendly greeting message.'),
(9, 'Talk to 3 Potential Customers', 'Ask 3 friends, neighbours, or classmates what they wish was easier to buy locally.', 'Listen more than you pitch.'),
(10, 'Create Your First Sample or Trial Pack', 'Prepare a small low-cost starter pack so new customers can try your quality risk-free.', 'Great for food, skincare, and handmade items.'),
(11, 'Design a Simple Packaging Touch', 'Add a handwritten thank-you note or a printed sticker to every parcel.', 'Small thoughtful touches create repeat buyers.'),
(12, 'Post Your Business on FEMORA Directory', 'Complete your FEMORA entrepreneur profile and add at least 2 products.', 'Use clear keywords in your description.'),
(13, 'Share Your Catalogue in 2 Community Groups', 'Share your best product photo and price politely in two neighbourhood or college groups.', 'Always lead with how it solves a problem.'),
(14, 'Review Week 2 & Celebrate Small Wins', 'List what worked, what felt hard, and one customer compliment you received.', 'Progress beats perfection every single day.'),
(15, 'Track Every Rupee Spent & Earned', 'Start a simple notebook or use FEMORA Smart Business Manager to record orders and costs.', 'Knowing your numbers removes business stress.'),
(16, 'Ask for 2 Honest Customer Reviews', 'Message recent buyers politely and ask for a 2-line feedback message.', 'Screenshot good reviews (with permission) for social proof.'),
(17, 'Plan a Collaboration with Another Woman Founder', 'Browse FEMORA Collaboration Corner and connect with a complementary creator.', 'Example: baker + candle maker = festive gift box!'),
(18, 'Write 3 Short Social Media Captions', 'Use FEMORA Marketing Assistant templates to prepare 3 ready-to-post captions.', 'End every post with how to order.'),
(19, 'List Your Packaging & Raw Material Suppliers', 'Note down 2 reliable local or women suppliers so you never run out of stock last minute.', 'Check FEMORA Women Supplier Finder.'),
(20, 'Create a Repeat Customer Thank-You Offer', 'Offer a small freebie or 10% loyalty discount on a customer''s second order.', 'Keeping an old customer is 5x easier than finding a new one.'),
(21, 'Practice Handling Common Customer Questions', 'Write polite saved replies for price, delivery time, and custom orders.', 'Fast, polite replies close more sales.'),
(22, 'Audit Your Product Descriptions', 'Check that every product lists size/weight, ingredients/material, and care instructions.', 'Clear details reduce back-and-forth messaging.'),
(23, 'Set a Weekly Working Hours Schedule', 'Decide fixed hours for making orders and fixed hours for family/study rest.', 'Boundaries prevent burnout, especially from home.'),
(24, 'Explore One Women Support Scheme or Grant', 'Read FEMORA Opportunity Alerts and bookmark one relevant workshop or government scheme.', 'Stay informed about local exhibitions too.'),
(25, 'Design a Mini Festival or Weekend Combo', 'Bundle 2 items together at a small combo saving for gifting.', 'Bundles raise your average order value.'),
(26, 'Follow Up Gently with Past Enquiries', 'Message 3 people who asked prices earlier with a friendly update on fresh stock.', 'Keep it warm, never pushy.'),
(27, 'Check Your Stock & Reorder Early', 'Count remaining packaging and raw materials for next week''s orders.', 'Never wait until the last box is gone.'),
(28, 'Record a 20-Second Behind-the-Scenes Clip', 'Film yourself packing an order or crafting a product—authentic clips build huge trust.', 'Natural lighting and tidy workspace are enough.'),
(29, 'Set Your Goal for Next Month', 'Choose 1 realistic sales target and 1 new skill to learn next month.', 'Write it down where you see it daily.'),
(30, 'Share Your First Business Story on FEMORA', 'Publish your journey milestone on FEMORA to inspire the next woman starting out!', 'You completed 30 days of consistent action!');

INSERT INTO customer_requests (user_id, category_id, title, details, budget, city, status) VALUES
(6, 1, 'Looking for 15 Custom Cupcake Boxes for College Farewell', 'Need eggless chocolate and vanilla cupcakes packed in boxes of 2 each by next Friday.', 'Rs. 2000 - 3000', 'Jaipur', 'open'),
(6, 3, 'Handmade Return Gifts for Baby Shower (25 pcs)', 'Looking for eco-friendly mini scented candles or cloth pouches.', 'Rs. 150 per piece', 'Kochi', 'open');

INSERT INTO request_responses (request_id, entrepreneur_id, message, quoted_price) VALUES
(1, 2, 'Hi Riya! Meera''s Oven Studio can prepare 15 twin cupcake boxes in eggless Belgian chocolate & vanilla with custom farewell tags.', 2400.00);

INSERT INTO funding_goals (business_id, title, purpose, target_amount, raised_interest_count, status) VALUES
(1, 'Commercial Convection Oven Upgrade', 'To bake 3x more healthy millet cookies per batch and fulfil festive corporate hampers on time.', 28000.00, 2, 'active'),
(3, 'Eco-Friendly Glass Jar Bulk Purchase', 'Buying 500 recyclable glass jars directly lowers candle cost by 25%.', 15000.00, 1, 'active');

INSERT INTO funding_interests (funding_goal_id, supporter_name, supporter_email, support_type, message) VALUES
(1, 'Riya Verma', 'riya@femora.local', 'Pre-order Bulk Cookies', 'Would love to pre-book 10 festive cookie boxes to support your oven upgrade!'),
(1, 'Ananya Rao', 'ananya@example.com', 'Mentorship & Micro-grant Info', 'Happy to share details of a local women artisan micro-loan scheme.');

INSERT INTO orders_enquiries (business_id, product_id, customer_user_id, customer_name, customer_contact, quantity, record_type, status, notes) VALUES
(1, 1, 6, 'Riya Verma', '9876543214', 1, 'order', 'completed', 'Happy Birthday Mom message on cake'),
(1, 2, 6, 'Riya Verma', '9876543214', 3, 'order', 'in_progress', 'Weekend delivery'),
(3, 5, 6, 'Riya Verma', '9876543214', 2, 'enquiry', 'new', 'Asked about gift wrapping');

INSERT INTO marketing_templates (category, title, template_text, best_for) VALUES
('Caption', 'Warm Handmade Introduction Post', 'Made in small batches, packed with care! Every order supports a woman-led dream right from our studio. DM or WhatsApp us today to book yours!', 'Instagram & Facebook'),
('Festival', 'Festive Gift Hamper Launch', 'Celebrate the season with thoughtful, handmade gifts! Limited festive hampers available—pre-book by Friday for custom name tags and priority delivery.', 'Diwali / Eid / Christmas / Rakhi'),
('WhatsApp Promo', 'Weekend Fresh Stock Broadcast', 'Hello! Fresh weekend batch of [Product Name] is now open for pre-orders. Only [Number] slots left! Reply YES to reserve yours today.', 'WhatsApp Status & Groups'),
('Discount Offer', 'Repeat Customer Thank-You Note', 'Thank you for supporting our small business again! As a token of gratitude, enjoy 10% off your next order with code FEMORALOVE.', 'Customer Retention');

INSERT INTO customer_rewards (customer_user_id, business_id, points) VALUES
(6, 1, 40),
(6, 3, 15);

INSERT INTO opportunities (title, opportunity_type, organizer, deadline, description, link_url) VALUES
('Mahila Udyam Nidhi Skill & Micro-Business Workshop', 'workshop', 'State Women Development Cell', '2027-02-15', 'Free 2-day online workshop covering Udyam registration, FSSAI basics for home bakers, and digital payments.', 'https://udyamregistration.gov.in'),
('Stand-Up India Women Entrepreneurship Scheme', 'scheme', 'Government of India', '2027-06-30', 'Bank loan facilitation between Rs. 10 lakh and Rs. 1 crore for greenfield enterprises led by women entrepreneurs.', 'https://www.standupmitra.in'),
('FEMORA Makers Weekend Pop-Up Fair', 'event', 'FEMORA Community Network', '2027-01-25', 'Showcase your handmade crafts, bakery treats, and boutique pieces at zero stall fee for first-time founders.', '#');

INSERT INTO business_stories (user_id, business_id, title, story_text, lesson_learned) VALUES
(2, 1, 'From One Home Oven to 40 Weekend Orders', 'I started baking millet cookies during my daughter''s afternoon nap with just a tiny OTG oven. My first 3 orders came from neighbours. Honest ingredients and clear WhatsApp photos helped word spread across Jaipur!', 'Start with what you already have in your kitchen—consistency builds trust.'),
(4, 3, 'How 10 Sample Candles Turned into a Studio', 'I poured my first 10 soy candles on a rainy Sunday in Kochi. Seeing a stranger smile at the lavender scent gave me courage to open Bloom & Clay Studio.', 'Ask for feedback early and package every order like a gift.');
