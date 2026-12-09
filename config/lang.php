<?php
/**
 * FEMORA - Multi-Language Dictionary & Helpers (config/lang.php)
 *
 * Currently supports English ('en') and Hindi ('hi').
 * To add a new language later, add its code to $FEMORA_LANGUAGES
 * and add a matching key inside $FEMORA_TRANSLATIONS.
 */

$FEMORA_LANGUAGES = [
    'en' => 'English',
    'hi' => 'हिन्दी',
];

$FEMORA_TRANSLATIONS = [
    'en' => [
        'nav_home'          => 'Home',
        'nav_directory'     => 'Directory',
        'nav_tools'         => 'Growth Tools',
        'nav_community'     => 'Community',
        'nav_about'         => 'About',
        'nav_contact'       => 'Contact',
        'nav_login'         => 'Login',
        'nav_join'          => 'Join FEMORA',
        'info_title'        => 'FEMORA Platform Guide (English & Hindi)',
        'info_subtitle'     => 'Simple step-by-step information for women entrepreneurs, home-based founders, and supporters.',
        'info_what_title'   => 'What is FEMORA?',
        'info_what_body'    => 'FEMORA is an open-source platform designed for women entrepreneurs—especially home-based creators and moms—to showcase products, find business ideas, collaborate with peers, and grow step by step.',
        'info_start_title'  => 'How to List Your Business in 3 Easy Steps',
        'info_start_1'      => '1. Click "Join FEMORA" and choose the Entrepreneur account type.',
        'info_start_2'      => '2. Open your Entrepreneur Dashboard, fill out your business profile, and add your products.',
        'info_start_3'      => '3. Once approved by Admin, your business appears in the public Directory and gets its own Digital Catalogue link!',
        'info_tools_title'  => 'Free Tools Available Inside FEMORA',
        'info_tools_1'      => 'Business Idea Suggester: Enter your skills, interests, and budget to discover practical ideas.',
        'info_tools_2'      => '30-Day Business Challenge: Complete one small daily action and track your progress.',
        'info_tools_3'      => 'Collaboration Corner & Customer Requests: Partner with other women founders and answer buyer needs.',
        'info_safety_title' => 'Safety & Trust Tips',
        'info_safety_body'  => 'Always verify order details clearly on WhatsApp or phone, keep polite written records in Smart Business Manager, and never share your account password with anyone.',
    ],
    'hi' => [
        'nav_home'          => 'होम',
        'nav_directory'     => 'डायरेक्टरी',
        'nav_tools'         => 'बिज़नेस टूल्स',
        'nav_community'     => 'कम्युनिटी',
        'nav_about'         => 'हमारे बारे में',
        'nav_contact'       => 'संपर्क',
        'nav_login'         => 'लॉगिन',
        'nav_join'          => 'FEMORA से जुड़ें',
        'info_title'        => 'FEMORA प्लेटफॉर्म गाइड (अंग्रेज़ी और हिन्दी)',
        'info_subtitle'     => 'महिला उद्यमियों, घर से काम करने वाली महिलाओं और ग्राहकों के लिए सरल जानकारी।',
        'info_what_title'   => 'FEMORA क्या है?',
        'info_what_body'    => 'FEMORA महिला उद्यमियों—खासकर घर से व्यवसाय करने वाली महिलाओं और माताओं—के लिए बनाया गया एक मंच है, जहाँ वे अपने उत्पाद दिखा सकती हैं, नए बिज़नेस आइडिया खोज सकती हैं और साथ मिलकर आगे बढ़ सकती हैं।',
        'info_start_title'  => 'अपने बिज़नेस को 3 आसान चरणों में जोड़ें',
        'info_start_1'      => '1. "Join FEMORA" पर क्लिक करें और Entrepreneur (उद्यमी) खाता चुनें।',
        'info_start_2'      => '2. अपने Dashboard में जाकर बिज़नेस की जानकारी और अपने उत्पाद (Products) जोड़ें।',
        'info_start_3'      => '3. एडमिन द्वारा स्वीकृत होने के बाद आपका बिज़नेस डायरेक्टरी में दिखेगा और आपको अपना Digital Catalogue लिंक मिलेगा।',
        'info_tools_title'  => 'FEMORA पर उपलब्ध उपयोगी सुविधाएँ',
        'info_tools_1'      => 'Business Idea Suggester: अपनी रुचि, कौशल और बजट के अनुसार सही बिज़नेस आइडिया जानें।',
        'info_tools_2'      => '30-Day Business Challenge: रोज़ एक छोटा कदम पूरा करें और अपनी प्रगति ट्रैक करें।',
        'info_tools_3'      => 'Collaboration Corner और Customer Requests: अन्य महिला संस्थापकों के साथ जुड़ें और ग्राहकों की मांग पूरी करें।',
        'info_safety_title' => 'सुरक्षा और भरोसे के सुझाव',
        'info_safety_body'  => 'ऑर्डर की जानकारी हमेशा WhatsApp या फोन पर स्पष्ट रखें, Smart Business Manager में रिकॉर्ड रखें और अपना पासवर्ड कभी किसी के साथ साझा न करें।',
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
