<?php
/**
 * FEMORA - Multi-Language Dictionary & Helpers (config/lang.php)
 *
 * Supports English ('en') and Hindi ('hi') across every page.
 * Add more languages later by adding one new code in $FEMORA_LANGUAGES
 * and one matching array in $FEMORA_TRANSLATIONS.
 */

$FEMORA_LANGUAGES = [
    'en' => 'English',
    'hi' => 'हिन्दी',
];

$FEMORA_TRANSLATIONS = [
    'en' => [
        // Top navigation
        'nav_home'           => 'Home',
        'nav_idea'           => 'Find a Business Idea',
        'nav_businesses'     => 'Businesses',
        'nav_community'      => 'Community',
        'nav_about'          => 'About',
        'nav_contact'        => 'Contact',
        'nav_dashboard'      => 'My Dashboard',
        'nav_growth_tools'   => 'Growth Tools',
        'nav_admin'          => 'Admin Panel',
        'nav_login'          => 'Login',
        'nav_join'           => 'Join',
        'nav_logout'         => 'Logout',

        // Home page
        'home_welcome_badge' => 'FEMORA • Women Entrepreneurship Platform',
        'home_title'         => 'Simple support to start, grow, and shop from women-owned businesses.',
        'home_subtitle'      => 'Search local makers, find a business idea that fits your skills and budget, or ask the community for what you need.',
        'home_search_ph'     => 'Search cakes, jewellery, tailoring, pottery, city...',
        'home_search_btn'    => 'Search',
        'tile_idea_title'    => 'Find a business idea for me',
        'tile_idea_sub'      => 'Pick your interests & budget',
        'tile_biz_title'     => 'Find a business',
        'tile_biz_sub'       => 'Browse verified women founders',
        'tile_ask_title'     => 'Ask for something',
        'tile_ask_sub'       => 'Post a custom customer request',
        'tile_start_title'   => 'Start my business',
        'tile_start_sub'     => 'Join free as an entrepreneur',
        'tile_dash_title'    => 'My Dashboard',
        'tile_dash_sub'      => 'Manage my business & products',
        'tile_tools_title'   => '30-Day Challenge',
        'tile_tools_sub'     => 'One easy step every day',
        'tile_rewards_title' => 'My Reward Points',
        'tile_rewards_sub'   => 'Check points earned from shops',
        'home_cats_title'    => 'Browse by Category',
        'home_cats_sub'      => 'Tap any category to see women-owned businesses',
        'home_feat_title'    => 'Featured Women-Owned Businesses',
        'home_feat_sub'      => 'Trusted founders across India',
        'home_view_all'      => 'See All Businesses',

        // Common page headers & help lines
        'dir_title'          => 'Women-Owned Businesses',
        'dir_help'           => 'Search by product, city, or category to support local women entrepreneurs.',
        'idea_title'         => 'Find a Business Idea for Me',
        'idea_help'          => 'Tick what you enjoy, pick your budget, and get simple ideas you can start from home.',
        'about_title'        => 'About FEMORA',
        'about_help'         => 'Learn why Alishba & Annie built FEMORA and how it supports women entrepreneurs.',
        'contact_title'      => 'Contact FEMORA',
        'contact_help'       => 'Send us a question, suggestion, or feedback using the simple form below.',
        'footer_tagline'     => 'Empowering women entrepreneurs, home-based creators, and mom-led businesses across India.',

        // Info hub (English & Hindi guide)
        'info_title'         => 'FEMORA Platform Guide (English & Hindi)',
        'info_subtitle'      => 'Simple step-by-step information for women entrepreneurs, home-based founders, and supporters.',
        'info_what_title'    => 'What is FEMORA?',
        'info_what_body'     => 'FEMORA is an open-source platform designed for women entrepreneurs—especially home-based creators and moms—to showcase products, find business ideas, collaborate with peers, and grow step by step.',
        'info_start_title'   => 'How to List Your Business in 3 Easy Steps',
        'info_start_1'       => '1. Click "Join" and choose the Entrepreneur account type.',
        'info_start_2'       => '2. Open "My Dashboard", fill out your business profile, and add your products.',
        'info_start_3'       => '3. Once approved by Admin, your business appears in Businesses and gets its own Digital Catalogue link!',
        'info_tools_title'   => 'Helpful Tools Inside FEMORA',
        'info_tools_1'       => 'Find a Business Idea: Tick your interests and budget to discover practical ideas.',
        'info_tools_2'       => '30-Day Business Challenge: Complete one small daily action and track your progress.',
        'info_tools_3'       => 'Collaboration Corner & Customer Requests: Partner with women founders and answer buyer needs.',
        'info_safety_title'  => 'Safety & Trust Tips',
        'info_safety_body'   => 'Always confirm order details clearly on WhatsApp or phone, keep records in Smart Business Manager, and never share your password.',
    ],
    'hi' => [
        // Top navigation
        'nav_home'           => 'होम',
        'nav_idea'           => 'बिज़नेस आइडिया खोजें',
        'nav_businesses'     => 'व्यवसाय (Businesses)',
        'nav_community'      => 'कम्युनिटी',
        'nav_about'          => 'हमारे बारे में',
        'nav_contact'        => 'संपर्क',
        'nav_dashboard'      => 'मेरा डैशबोर्ड',
        'nav_growth_tools'   => 'ग्रोथ टूल्स',
        'nav_admin'          => 'एडमिन पैनल',
        'nav_login'          => 'लॉगिन',
        'nav_join'           => 'जुड़ें',
        'nav_logout'         => 'लॉगआउट',

        // Home page
        'home_welcome_badge' => 'FEMORA • महिला उद्यमिता मंच',
        'home_title'         => 'महिलाओं के बिज़नेस शुरू करने, बढ़ाने और उनसे जुड़ने का आसान मंच।',
        'home_subtitle'      => 'अपने शहर के महिला उद्यमियों को खोजें, अपने बजट के अनुसार बिज़नेस आइडिया पाएं, या अपनी ज़रूरत पोस्ट करें।',
        'home_search_ph'     => 'केक, गहने, सिलाई, मिट्टी के बर्तन या शहर खोजें...',
        'home_search_btn'    => 'खोजें',
        'tile_idea_title'    => 'मेरे लिए बिज़नेस आइडिया खोजें',
        'tile_idea_sub'      => 'अपनी रुचि और बजट चुनें',
        'tile_biz_title'     => 'बिज़नेस खोजें',
        'tile_biz_sub'       => 'महिला उद्यमियों की सूची देखें',
        'tile_ask_title'     => 'कुछ बनवाएं / पूछें',
        'tile_ask_sub'       => 'अपनी ज़रूरत बोर्ड पर पोस्ट करें',
        'tile_start_title'   => 'मेरा बिज़नेस शुरू करें',
        'tile_start_sub'     => 'उद्यमी के रूप में मुफ़्त जुड़ें',
        'tile_dash_title'    => 'मेरा डैशबोर्ड',
        'tile_dash_sub'      => 'अपना बिज़नेस और उत्पाद संभालें',
        'tile_tools_title'   => '30-दिन बिज़नेस चैलेंज',
        'tile_tools_sub'     => 'हर दिन एक आसान कदम',
        'tile_rewards_title' => 'मेरे रिवॉर्ड पॉइंट्स',
        'tile_rewards_sub'   => 'दुकानों से मिले पॉइंट्स देखें',
        'home_cats_title'    => 'श्रेणी के अनुसार देखें',
        'home_cats_sub'      => 'किसी भी श्रेणी पर क्लिक करके महिला उद्यमियों को देखें',
        'home_feat_title'    => 'प्रमुख महिला व्यवसाय',
        'home_feat_sub'      => 'भारत भर की भरोसेमंद महिला संस्थापक',
        'home_view_all'      => 'सभी व्यवसाय देखें',

        // Common page headers & help lines
        'dir_title'          => 'महिला व्यवसाय डायरेक्टरी',
        'dir_help'           => 'स्थानीय महिला उद्यमियों को खोजने के लिए नाम, शहर या श्रेणी से खोजें।',
        'idea_title'         => 'मेरे लिए बिज़नेस आइडिया खोजें',
        'idea_help'          => 'अपनी रुचियां और बजट चुनें और घर से शुरू करने के लिए आसान आइडिया पाएं।',
        'about_title'        => 'FEMORA के बारे में',
        'about_help'         => 'जानें कि अलीशबा और एनी ने FEMORA क्यों बनाया और यह महिलाओं की कैसे मदद करता है।',
        'contact_title'      => 'FEMORA से संपर्क करें',
        'contact_help'       => 'नीचे दिए गए आसान फॉर्म से अपना सवाल या सुझाव भेजें।',
        'footer_tagline'     => 'घर से काम करने वाली महिलाओं, माताओं और महिला उद्यमियों को आगे बढ़ाने का सरल मंच।',

        // Info hub
        'info_title'         => 'FEMORA प्लेटफॉर्म गाइड (अंग्रेज़ी और हिन्दी)',
        'info_subtitle'      => 'महिला उद्यमियों, घर से काम करने वाली महिलाओं और ग्राहकों के लिए सरल जानकारी।',
        'info_what_title'    => 'FEMORA क्या है?',
        'info_what_body'     => 'FEMORA महिला उद्यमियों—खासकर घर से व्यवसाय करने वाली महिलाओं और माताओं—के लिए बनाया गया मंच है, जहाँ वे अपने उत्पाद दिखा सकती हैं, नए बिज़नेस आइडिया खोज सकती हैं और साथ मिलकर आगे बढ़ सकती हैं।',
        'info_start_title'   => 'अपने बिज़नेस को 3 आसान चरणों में जोड़ें',
        'info_start_1'       => '1. "जुड़ें (Join)" पर क्लिक करें और Entrepreneur (उद्यमी) खाता चुनें।',
        'info_start_2'       => '2. "मेरा डैशबोर्ड" खोलें, बिज़नेस की जानकारी भरें और उत्पाद जोड़ें।',
        'info_start_3'       => '3. एडमिन द्वारा स्वीकृत होने के बाद आपका बिज़नेस दिखेगा और आपको डिजिटल कैटलॉग लिंक मिलेगा।',
        'info_tools_title'   => 'FEMORA पर उपलब्ध उपयोगी सुविधाएँ',
        'info_tools_1'       => 'बिज़नेस आइडिया खोजें: अपनी रुचि, कौशल और बजट के अनुसार सही बिज़नेस आइडिया जानें।',
        'info_tools_2'       => '30-दिन का बिज़नेस चैलेंज: रोज़ एक छोटा कदम पूरा करें और अपनी प्रगति देखें।',
        'info_tools_3'       => 'सहयोग कॉर्नर और ग्राहक अनुरोध: अन्य महिला संस्थापकों के साथ जुड़ें और ग्राहकों की मांग पूरी करें।',
        'info_safety_title'  => 'सुरक्षा और भरोसे के सुझाव',
        'info_safety_body'   => 'ऑर्डर की जानकारी हमेशा WhatsApp या फोन पर स्पष्ट रखें, Smart Business Manager में रिकॉर्ड रखें और अपना पासवर्ड कभी साझा न करें।',
    ],
];

function current_lang(): string
{
    global $FEMORA_LANGUAGES;
    $lang = $_SESSION['lang'] ?? 'en';
    return array_key_exists($lang, $FEMORA_LANGUAGES) ? $lang : 'en';
}

function set_lang(string $lang): void
{
    global $FEMORA_LANGUAGES;
    if (array_key_exists($lang, $FEMORA_LANGUAGES)) {
        $_SESSION['lang'] = $lang;
    }
}

/**
 * Translate a key using the active language, falling back to English.
 */
function t(string $key): string
{
    global $FEMORA_TRANSLATIONS;
    $lang = current_lang();
    return $FEMORA_TRANSLATIONS[$lang][$key]
        ?? $FEMORA_TRANSLATIONS['en'][$key]
        ?? $key;
}
