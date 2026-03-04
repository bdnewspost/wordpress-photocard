<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_menu', 'pcd_add_admin_menu');

function pcd_add_admin_menu() {
    add_options_page(
        'Photocard Generator Settings',
        'Photocard Generator',
        'manage_options',
        'photocard-downloader',
        'pcd_settings_page'
    );
}

// Register settings
add_action('admin_init', 'pcd_register_settings');

function pcd_register_settings() {
    register_setting('pcd_settings_group', 'pcd_settings', 'pcd_sanitize_settings');
}

add_action('admin_init', 'pcd_handle_reset_to_default');

function pcd_handle_reset_to_default() {
    if (isset($_POST['pcd_reset_to_default']) && check_admin_referer('pcd_reset_settings', 'pcd_reset_nonce')) {
        delete_option('pcd_settings');
        wp_redirect(add_query_arg('settings-reset', 'true', wp_get_referer()));
        exit;
    }
}

// Sanitize settings
function pcd_sanitize_settings($input) {
    $sanitized = array();
    
    $sanitized['button_position'] = isset($input['button_position']) ? sanitize_text_field($input['button_position']) : 'above';
    $sanitized['button_text'] = isset($input['button_text']) ? sanitize_text_field($input['button_text']) : 'ডাউনলোড ফটোকার্ড';
    $sanitized['watermark_text'] = isset($input['watermark_text']) ? sanitize_text_field($input['watermark_text']) : '';
    
    $default_logo = plugins_url('assets/images/logo.png', dirname(__FILE__));
    $sanitized['watermark_logo'] = isset($input['watermark_logo']) && !empty($input['watermark_logo']) ? esc_url_raw($input['watermark_logo']) : $default_logo;
    
    $default_background = plugins_url('assets/images/border.png', dirname(__FILE__));
    $sanitized['background_image'] = isset($input['background_image']) && !empty($input['background_image']) ? esc_url_raw($input['background_image']) : $default_background;
    
    $sanitized['frame_color'] = isset($input['frame_color']) ? sanitize_hex_color($input['frame_color']) : '#c41e3a';
    
    $sanitized['text_color'] = isset($input['text_color']) ? sanitize_hex_color($input['text_color']) : '#000000';
    $sanitized['background_color'] = isset($input['background_color']) ? sanitize_hex_color($input['background_color']) : '#ffffff';
    $sanitized['button_color'] = isset($input['button_color']) ? sanitize_hex_color($input['button_color']) : '#22c55e';
    $sanitized['button_text_color'] = isset($input['button_text_color']) ? sanitize_hex_color($input['button_text_color']) : '#ffffff';
    
    $sanitized['title_text_color'] = isset($input['title_text_color']) ? sanitize_hex_color($input['title_text_color']) : '#000000';
    $sanitized['title_background_color'] = isset($input['title_background_color']) ? sanitize_hex_color($input['title_background_color']) : 'transparent';
    
    $sanitized['title_font_family'] = isset($input['title_font_family']) ? sanitize_text_field($input['title_font_family']) : 'Noto Sans Bengali';
    $sanitized['title_border_radius'] = isset($input['title_border_radius']) ? absint($input['title_border_radius']) : 6;
    
    $sanitized['download_button_bg_color'] = isset($input['download_button_bg_color']) ? sanitize_hex_color($input['download_button_bg_color']) : '#22c55e';
    $sanitized['download_button_text_color'] = isset($input['download_button_text_color']) ? sanitize_hex_color($input['download_button_text_color']) : '#ffffff';
    
    $sanitized['download_permission'] = isset($input['download_permission']) ? sanitize_text_field($input['download_permission']) : 'everyone';
    
    $sanitized['thumbnail_shadow'] = isset($input['thumbnail_shadow']) ? sanitize_text_field($input['thumbnail_shadow']) : 'medium';
    $sanitized['card_padding'] = isset($input['card_padding']) ? absint($input['card_padding']) : 0;
    $sanitized['image_quality'] = isset($input['image_quality']) ? absint($input['image_quality']) : 4;
    
    $sanitized['thumbnail_border_radius_top_left'] = isset($input['thumbnail_border_radius_top_left']) ? absint($input['thumbnail_border_radius_top_left']) : 5;
    $sanitized['thumbnail_border_radius_top_right'] = isset($input['thumbnail_border_radius_top_right']) ? absint($input['thumbnail_border_radius_top_right']) : 5;
    $sanitized['thumbnail_border_radius_bottom_left'] = isset($input['thumbnail_border_radius_bottom_left']) ? absint($input['thumbnail_border_radius_bottom_left']) : 5;
    $sanitized['thumbnail_border_radius_bottom_right'] = isset($input['thumbnail_border_radius_bottom_right']) ? absint($input['thumbnail_border_radius_bottom_right']) : 5;
    
    $sanitized['thumbnail_border_width_top'] = isset($input['thumbnail_border_width_top']) ? absint($input['thumbnail_border_width_top']) : 3;
    $sanitized['thumbnail_border_width_right'] = isset($input['thumbnail_border_width_right']) ? absint($input['thumbnail_border_width_right']) : 3;
    $sanitized['thumbnail_border_width_bottom'] = isset($input['thumbnail_border_width_bottom']) ? absint($input['thumbnail_border_width_bottom']) : 3;
    $sanitized['thumbnail_border_width_left'] = isset($input['thumbnail_border_width_left']) ? absint($input['thumbnail_border_width_left']) : 3;
    $sanitized['thumbnail_border_color'] = isset($input['thumbnail_border_color']) ? sanitize_hex_color($input['thumbnail_border_color']) : '#ffffff';
    
    
    $sanitized['enable_date'] = isset($input['enable_date']) ? true : false;
    $sanitized['enable_logo'] = isset($input['enable_logo']) ? true : false;
    $sanitized['show_details_button'] = isset($input['show_details_button']) ? true : false;
    $sanitized['details_button_text'] = isset($input['details_button_text']) ? sanitize_text_field($input['details_button_text']) : 'বিস্তারিত কমেন্ট';
    
    $sanitized['default_font_size'] = isset($input['default_font_size']) ? absint($input['default_font_size']) : 42;
    $sanitized['default_line_height'] = isset($input['default_line_height']) ? floatval($input['default_line_height']) : 1.5;
    
    $sanitized['show_border'] = isset($input['show_border']) ? true : false;
    
    $sanitized['enable_gradient'] = isset($input['enable_gradient']) ? true : false;
    $sanitized['gradient_color_1'] = isset($input['gradient_color_1']) ? sanitize_hex_color($input['gradient_color_1']) : '#ff6b6b';
    $sanitized['gradient_color_2'] = isset($input['gradient_color_2']) ? sanitize_hex_color($input['gradient_color_2']) : '#4ecdc4';
    $sanitized['gradient_direction'] = isset($input['gradient_direction']) ? sanitize_text_field($input['gradient_direction']) : 'to right';
    
    $sanitized['logo_position'] = isset($input['logo_position']) ? sanitize_text_field($input['logo_position']) : 'left';
    
    $sanitized['photocard_template'] = isset($input['photocard_template']) ? sanitize_text_field($input['photocard_template']) : 'classic';
    
    $sanitized['custom_css'] = isset($input['custom_css']) ? wp_strip_all_tags($input['custom_css']) : '';
    
    $sanitized['facebook_link'] = isset($input['facebook_link']) ? esc_url_raw($input['facebook_link']) : 'https://facebook.com/hostercube';
    $sanitized['facebook_text'] = isset($input['facebook_text']) ? sanitize_text_field($input['facebook_text']) : 'hostercube';
    $sanitized['show_facebook'] = isset($input['show_facebook']) && $input['show_facebook'] === '1' ? true : false;
    
    $sanitized['youtube_link'] = isset($input['youtube_link']) ? esc_url_raw($input['youtube_link']) : '';
    $sanitized['youtube_text'] = isset($input['youtube_text']) ? sanitize_text_field($input['youtube_text']) : '';
    $sanitized['show_youtube'] = isset($input['show_youtube']) && $input['show_youtube'] === '1' ? true : false;
    
    $sanitized['website_link'] = isset($input['website_link']) ? esc_url_raw($input['website_link']) : 'https://hostercube.com';
    $sanitized['website_text'] = isset($input['website_text']) ? sanitize_text_field($input['website_text']) : 'hostercube.com';
    $sanitized['show_website'] = isset($input['show_website']) && $input['show_website'] === '1' ? true : false;
    
    $sanitized['instagram_link'] = isset($input['instagram_link']) ? esc_url_raw($input['instagram_link']) : '';
    $sanitized['instagram_text'] = isset($input['instagram_text']) ? sanitize_text_field($input['instagram_text']) : '';
    $sanitized['show_instagram'] = isset($input['show_instagram']) && $input['show_instagram'] === '1' ? true : false;
    
    $sanitized['linkedin_link'] = isset($input['linkedin_link']) ? esc_url_raw($input['linkedin_link']) : '';
    $sanitized['linkedin_text'] = isset($input['linkedin_text']) ? sanitize_text_field($input['linkedin_text']) : '';
    $sanitized['show_linkedin'] = isset($input['show_linkedin']) && $input['show_linkedin'] === '1' ? true : false;
    
    $sanitized['photocard_language'] = isset($input['photocard_language']) ? sanitize_text_field($input['photocard_language']) : 'bengali';
    
    $sanitized['ad_image_thumbnail_top'] = isset($input['ad_image_thumbnail_top']) ? esc_url_raw($input['ad_image_thumbnail_top']) : '';
    $sanitized['enable_ad_thumbnail_top'] = isset($input['enable_ad_thumbnail_top']) && $input['enable_ad_thumbnail_top'] === '1' ? true : false;
    
    $sanitized['ad_image_thumbnail_bottom'] = isset($input['ad_image_thumbnail_bottom']) ? esc_url_raw($input['ad_image_thumbnail_bottom']) : '';
    $sanitized['enable_ad_thumbnail_bottom'] = isset($input['enable_ad_thumbnail_bottom']) && $input['enable_ad_thumbnail_bottom'] === '1' ? true : false;
    
    $sanitized['ad_image_thumbnail_left'] = isset($input['ad_image_thumbnail_left']) ? esc_url_raw($input['ad_image_thumbnail_left']) : '';
    $sanitized['enable_ad_thumbnail_left'] = isset($input['enable_ad_thumbnail_left']) && $input['enable_ad_thumbnail_left'] === '1' ? true : false;
    
    $sanitized['ad_image_thumbnail_right'] = isset($input['ad_image_thumbnail_right']) ? esc_url_raw($input['ad_image_thumbnail_right']) : '';
    $sanitized['enable_ad_thumbnail_right'] = isset($input['enable_ad_thumbnail_right']) && $input['enable_ad_thumbnail_right'] === '1' ? true : false;
    
    $sanitized['ad_image_social_bottom'] = isset($input['ad_image_social_bottom']) ? esc_url_raw($input['ad_image_social_bottom']) : '';
    $sanitized['enable_ad_social_bottom'] = isset($input['enable_ad_social_bottom']) && $input['enable_ad_social_bottom'] === '1' ? true : false;
    
    return $sanitized;
}

// Settings page HTML
function pcd_settings_page() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $license_manager = PCD_License_Manager::get_instance();
    
    if (!$license_manager->is_license_valid()) {
        ?>
        <div class="wrap">
            <h1>Photocard Generator Settings</h1>
            <div class="notice notice-error" style="padding: 20px; margin-top: 20px;">
                <h2 style="margin-top: 0;">🔒 লাইসেন্স সক্রিয় নেই</h2>
                <p style="font-size: 16px;">এই সেটিংস পেজ ব্যবহার করতে আপনাকে প্রথমে লাইসেন্স সক্রিয় করতে হবে।</p>
                <p>
                    <a href="<?php echo admin_url('admin.php?page=photocard-license'); ?>" class="button button-primary button-large">
                        লাইসেন্স সক্রিয় করুন
                    </a>
                </p>
            </div>
        </div>
        <?php
        return;
    }
    
    if (isset($_GET['settings-reset']) && $_GET['settings-reset'] === 'true') {
        add_settings_error('pcd_settings', 'settings_reset', 'সব সেটিংস ডিফল্ট এ রিসেট করা হয়েছে!', 'success');
    }
    
    settings_errors('pcd_settings');
    
    $options = get_option('pcd_settings');
    
    $defaults = array(
        'button_position' => 'above',
        'button_text' => 'ডাউনলোড ফটোকার্ড',
        'watermark_text' => '',
        'watermark_logo' => '',
        'background_image' => '',
        'frame_color' => '#c41e3a',
        'text_color' => '#000000',
        'background_color' => '#ffffff',
        'button_color' => '#22c55e',
        'button_text_color' => '#ffffff',
        'title_text_color' => '#000000',
        'title_background_color' => 'transparent',
        'title_font_family' => 'Noto Sans Bengali',
        'title_border_radius' => 6,
        'download_button_bg_color' => '#22c55e',
        'download_button_text_color' => '#ffffff',
        'download_permission' => 'everyone',
        'thumbnail_shadow' => 'medium',
        'card_padding' => 0,
        'image_quality' => 4,
        'thumbnail_border_radius_top_left' => 5,
        'thumbnail_border_radius_top_right' => 5,
        'thumbnail_border_radius_bottom_left' => 5,
        'thumbnail_border_radius_bottom_right' => 5,
        'thumbnail_border_width_top' => 3,
        'thumbnail_border_width_right' => 3,
        'thumbnail_border_width_bottom' => 3,
        'thumbnail_border_width_left' => 3,
        'thumbnail_border_color' => '#ffffff',
        'enable_date' => true,
        'enable_logo' => true,
        'show_details_button' => true,
        'details_button_text' => 'বিস্তারিত কমেন্ট',
        'default_font_size' => 42,
        'default_line_height' => 1.5,
        'show_border' => true,
        'enable_gradient' => false,
        'gradient_color_1' => '#ff6b6b',
        'gradient_color_2' => '#4ecdc4',
        'gradient_direction' => 'to right',
        'logo_position' => 'left',
        'photocard_template' => 'classic',
        'custom_css' => '',
        'facebook_link' => 'https://facebook.com/hostercube',
        'facebook_text' => 'hostercube',
        'show_facebook' => false,
        'youtube_link' => '',
        'youtube_text' => '',
        'show_youtube' => false,
        'website_link' => 'https://hostercube.com',
        'website_text' => 'hostercube.com',
        'show_website' => false,
        'instagram_link' => '',
        'instagram_text' => '',
        'show_instagram' => false,
        'linkedin_link' => '',
        'linkedin_text' => '',
        'show_linkedin' => false,
        'photocard_language' => 'bengali',
        'ad_image_thumbnail_top' => '',
        'enable_ad_thumbnail_top' => false,
        'ad_image_thumbnail_bottom' => '',
        'enable_ad_thumbnail_bottom' => false,
        'ad_image_thumbnail_left' => '',
        'enable_ad_thumbnail_left' => false,
        'ad_image_thumbnail_right' => '',
        'enable_ad_thumbnail_right' => false,
        'ad_image_social_bottom' => '',
        'enable_ad_social_bottom' => false,
    );
    
    $options = wp_parse_args($options, $defaults);
    ?>
    <div class="wrap pcd-admin-wrap">
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 12px; margin-bottom: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <h1 style="color: white; margin: 0 0 10px 0; font-size: 32px; font-weight: 700;"><?php echo esc_html(get_admin_page_title()); ?></h1>
            <p style="color: rgba(255,255,255,0.9); margin: 0; font-size: 16px;">ফটোকার্ড জেনারেটর প্লাগইনের সকল সেটিংস এখানে কনফিগার করুন। প্রতিটি অপশন সাবধানে পূরণ করুন।</p>
        </div>
        
        <form method="post" action="options.php" id="pcd-settings-form">
            <?php settings_fields('pcd_settings_group'); ?>
            
            
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">📍 মূল সেটিংস</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="button_position">বাটন পজিশন</label>
                        </th>
                        <td>
                            <select name="pcd_settings[button_position]" id="button_position" class="regular-text">
                                <option value="above" <?php selected($options['button_position'], 'above'); ?>>ইমেজের উপরে</option>
                                <option value="below" <?php selected($options['button_position'], 'below'); ?>>ইমেজের নিচে</option>
                            </select>
                            <p class="description">পোস্টের থাম্বনেইল ইমেজের উপরে বা নিচে "ডাউনলোড ফটোকার্ড" বাটন দেখাবে</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="button_text">বাটন টেক্সট</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[button_text]" id="button_text" value="<?php echo esc_attr($options['button_text']); ?>" class="regular-text">
                            <p class="description">পোস্টে দেখানো ডাউনলোড বাটনের টেক্সট (যেমন: "ডাউনলোড ফটোকার্ড")</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="download_button_bg_color">ডাউনলোড বাটন ব্যাকগ্রাউন্ড কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[download_button_bg_color]" id="download_button_bg_color" value="<?php echo esc_attr($options['download_button_bg_color']); ?>" class="pcd-color-picker">
                            <p class="description">পোস্টে দেখানো "ডাউনলোড ফটোকার্ড" বাটনের ব্যাকগ্রাউন্ড কালার</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="download_button_text_color">ডাউনলোড বাটন টেক্সট কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[download_button_text_color]" id="download_button_text_color" value="<?php echo esc_attr($options['download_button_text_color']); ?>" class="pcd-color-picker">
                            <p class="description">পোস্টে দেখানো "ডাউনলোড ফটোকার্ড" বাটনের টেক্সট কালার</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="download_permission">ডাউনলোড পারমিশন</label>
                        </th>
                        <td>
                            <select name="pcd_settings[download_permission]" id="download_permission" class="regular-text">
                                <option value="everyone" <?php selected($options['download_permission'], 'everyone'); ?>>সবাই ডাউনলোড করতে পারবে</option>
                                <option value="logged_in" <?php selected($options['download_permission'], 'logged_in'); ?>>শুধুমাত্র লগইন ইউজার</option>
                                <option value="editor" <?php selected($options['download_permission'], 'editor'); ?>>শুধুমাত্র এডিটর এবং এডমিন</option>
                                <option value="admin" <?php selected($options['download_permission'], 'admin'); ?>>শুধুমাত্র এডমিনিস্ট্রেটর</option>
                            </select>
                            <p class="description">কে ফটোকার্ড ডাউনলোড করতে পারবে তা নির্ধারণ করুন</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="photocard_template">ফটোকার্ড টেমপ্লেট</label>
                        </th>
                        <td>
                            <select name="pcd_settings[photocard_template]" id="photocard_template" class="regular-text pcd-template-selector">
                                <option value="custom" <?php selected($options['photocard_template'], 'custom'); ?>>কাস্টম - নিজের পছন্দমত কালার এবং ডিজাইন</option>
                                <option value="classic" <?php selected($options['photocard_template'], 'classic'); ?>>ক্লাসিক - ঐতিহ্যবাহী লাল বর্ডার ডিজাইন</option>
                                <option value="modern" <?php selected($options['photocard_template'], 'modern'); ?>>মডার্ন - নীল গ্রেডিয়েন্ট স্টাইল</option>
                                <option value="elegant" <?php selected($options['photocard_template'], 'elegant'); ?>>এলিগ্যান্ট - সোনালী এবং সাদা ডিজাইন</option>
                                <option value="minimal" <?php selected($options['photocard_template'], 'minimal'); ?>>মিনিমাল - সাদা এবং কালো সিম্পল ডিজাইন</option>
                                 Removed Kalbela and DRB template options 
                            </select>
                            <p class="description">
                                <strong>গুরুত্বপূর্ণ:</strong> 
                                <span style="color: #d63384;">কাস্টম</span> নির্বাচন করলে নিচের কালার সেটিংস কাজ করবে। 
                                অন্য টেমপ্লেট নির্বাচন করলে স্বয়ংক্রিয়ভাবে সেই টেমপ্লেটের কালার প্রয়োগ হবে।
                            </p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="photocard_language">ভাষা নির্বাচন</label>
                        </th>
                        <td>
                            <select name="pcd_settings[photocard_language]" id="photocard_language" class="regular-text pcd-language-selector">
                                <option value="bengali" <?php selected($options['photocard_language'], 'bengali'); ?>>বাংলা</option>
                                <option value="english" <?php selected($options['photocard_language'], 'english'); ?>>English</option>
                                <option value="hindi" <?php selected($options['photocard_language'], 'hindi'); ?>>हिन्दी</option>
                            </select>
                            <p class="description"><strong>গুরুত্বপূর্ণ:</strong> ভাষা নির্বাচন করলে তারিখ এবং সংখ্যা সেই ভাষায় দেখাবে। উপযুক্ত ফন্ট স্বয়ংক্রিয়ভাবে প্রয়োগ হবে।</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="card_padding">কার্ড প্যাডিং (ভিতরের স্পেসিং)</label>
                        </th>
                        <td>
                            <input type="number" name="pcd_settings[card_padding]" id="card_padding" value="<?php echo esc_attr($options['card_padding']); ?>" min="0" max="100" class="small-text">
                            <span>px</span>
                            <p class="description">ফটোকার্ডের ভিতরের স্পেসিং - বেশি প্যাডিং = বেশি সাদা স্পেস (০-১০০ পিক্সেল, সুপারিশকৃত: ০px)</p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">🎨 ডিজাইন সেটিংস</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="watermark_logo">লোগো আপলোড</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[watermark_logo]" id="watermark_logo" value="<?php echo esc_url($options['watermark_logo']); ?>" class="regular-text">
                            <button type="button" class="button pcd-upload-logo">লোগো আপলোড করুন</button>
                            <p class="description">ফটোকার্ডের হেডারে দেখানো হবে (PNG ফরম্যাট সুপারিশকৃত)</p>
                            <?php if (!empty($options['watermark_logo'])): ?>
                                <div class="pcd-logo-preview">
                                    <img src="<?php echo esc_url($options['watermark_logo']); ?>" alt="Logo Preview">
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="logo_position">লোগো পজিশন</label>
                        </th>
                        <td>
                            <select name="pcd_settings[logo_position]" id="logo_position" class="regular-text">
                                <option value="left" <?php selected($options['logo_position'], 'left'); ?>>বাম পাশে (তারিখ ডান পাশে)</option>
                                <option value="center" <?php selected($options['logo_position'], 'center'); ?>>মাঝখানে (তারিখ লোগোর নিচে)</option>
                                <option value="right" <?php selected($options['logo_position'], 'right'); ?>>ডান পাশে (তারিখ বাম পাশে)</option>
                            </select>
                            <p class="description">ফটোকার্ডের হেডারে লোগো কোথায় দেখাবে তা নির্বাচন করুন</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="background_image">ব্যাকগ্রাউন্ড ইমেজ আপলোড</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[background_image]" id="background_image" value="<?php echo esc_url($options['background_image']); ?>" class="regular-text">
                            <button type="button" class="button pcd-upload-background">ব্যাকগ্রাউন্ড ইমেজ আপলোড করুন</button>
                            <label class="pcd-toggle-label" style="margin-left: 15px;">
                                <input type="checkbox" name="pcd_settings[show_border]" value="1" <?php checked($options['show_border'], true); ?>>
                                <strong>ব্যাকগ্রাউন্ড দেখান</strong>
                            </label>
                            <p class="description">ফটোকার্ডের চারপাশে সুন্দর ডেকোরেটিভ ব্যাকগ্রাউন্ড ফ্রেম (PNG ফরম্যাট, স্বচ্ছ ব্যাকগ্রাউন্ড সহ)</p>
                            <?php if (!empty($options['background_image'])): ?>
                                <div class="pcd-background-preview">
                                    <img src="<?php echo esc_url($options['background_image']); ?>" alt="Background Preview">
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    
                     
                    <tr>
                        <th scope="row">
                            <label for="watermark_text">ওয়াটারমার্ক টেক্সট</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[watermark_text]" id="watermark_text" value="<?php echo esc_attr($options['watermark_text']); ?>" class="regular-text">
                            <p class="description">পোস্ট ইমেজের উপর দেখানো ওয়াটারমার্ক টেক্সট (ঐচ্ছিক)</p>
                        </td>
                    </tr>
                    
                     Added title font family dropdown 
                    <tr>
                        <th scope="row">
                            <label for="title_font_family">টাইটেল ফন্ট স্টাইল</label>
                        </th>
                        <td>
                            <select name="pcd_settings[title_font_family]" id="title_font_family" class="regular-text">
                                <option value="Noto Sans Bengali" <?php selected($options['title_font_family'], 'Noto Sans Bengali'); ?>>Noto Sans Bengali (ডিফল্ট)</option>
                                <option value="SolaimanLipi" <?php selected($options['title_font_family'], 'SolaimanLipi'); ?>>SolaimanLipi</option>
                                <option value="Kalpurush" <?php selected($options['title_font_family'], 'Kalpurush'); ?>>Kalpurush</option>
                                <option value="Hind Siliguri" <?php selected($options['title_font_family'], 'Hind Siliguri'); ?>>Hind Siliguri</option>
                                <option value="Mukti" <?php selected($options['title_font_family'], 'Mukti'); ?>>Mukti</option>
                                <option value="Arial" <?php selected($options['title_font_family'], 'Arial'); ?>>Arial</option>
                                <option value="Tahoma" <?php selected($options['title_font_family'], 'Tahoma'); ?>>Tahoma</option>
                            </select>
                            <p class="description">পোস্ট টাইটেলের জন্য ফন্ট স্টাইল নির্বাচন করুন (সব টেমপ্লেটে কাজ করবে)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="default_font_size">ডিফল্ট ফন্ট সাইজ</label>
                        </th>
                        <td>
                            <input type="number" name="pcd_settings[default_font_size]" id="default_font_size" value="<?php echo esc_attr($options['default_font_size']); ?>" min="16" max="60" class="small-text">
                            <span>px</span>
                            <p class="description">পোস্ট টাইটেলের ডিফল্ট ফন্ট সাইজ (১৬-৬০ পিক্সেল, সুপারিশকৃত: ৪২px)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="default_line_height">ডিফল্ট লাইন হাইট</label>
                        </th>
                        <td>
                            <input type="number" name="pcd_settings[default_line_height]" id="default_line_height" value="<?php echo esc_attr($options['default_line_height']); ?>" min="1" max="2.5" step="0.1" class="small-text">
                            <p class="description">পোস্ট টাইটেলের ডিফল্ট লাইন হাইট (১.০-২.৫)</p>
                        </td>
                    </tr>
                    
                     Added title border radius control 
                    <tr>
                        <th scope="row">
                            <label for="title_border_radius">টাইটেল বর্ডার রেডিয়াস</label>
                        </th>
                        <td>
                            <input type="number" name="pcd_settings[title_border_radius]" id="title_border_radius" value="<?php echo esc_attr($options['title_border_radius']); ?>" min="0" max="50" class="small-text">
                            <span>px</span>
                            <p class="description">পোস্ট টাইটেলের কোণার বর্ডার রেডিয়াস (০-৫০ পিক্সেল, ০ = সোজা কোণা, সুপারিশকৃত: ৬px)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="thumbnail_shadow">থাম্বনেইল শ্যাডো</label>
                        </th>
                        <td>
                            <select name="pcd_settings[thumbnail_shadow]" id="thumbnail_shadow" class="regular-text">
                                <option value="none" <?php selected($options['thumbnail_shadow'], 'none'); ?>>কোন শ্যাডো নেই</option>
                                <option value="light" <?php selected($options['thumbnail_shadow'], 'light'); ?>>হালকা শ্যাডো</option>
                                <option value="medium" <?php selected($options['thumbnail_shadow'], 'medium'); ?>>মাঝারি শ্যাডো</option>
                                <option value="heavy" <?php selected($options['thumbnail_shadow'], 'heavy'); ?>>গাঢ় শ্যাডো</option>
                            </select>
                            <p class="description">থাম্বনেইল ইমেজের চারপাশে শ্যাডো ইফেক্ট</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="image_quality">ইমেজ কোয়ালিটি (Facebook এর জন্য)</label>
                        </th>
                        <td>
                            <select name="pcd_settings[image_quality]" id="image_quality" class="regular-text">
                                <option value="2" <?php selected($options['image_quality'], 2); ?>>স্ট্যান্ডার্ড (2x - 2160x2160px)</option>
                                <option value="3" <?php selected($options['image_quality'], 3); ?>>হাই কোয়ালিটি (3x - 3240x3240px)</option>
                                <option value="4" <?php selected($options['image_quality'], 4); ?>>আল্ট্রা হাই (4x - 4320x4320px) - সুপারিশকৃত ✨</option>
                                <option value="5" <?php selected($options['image_quality'], 5); ?>>সুপার আল্ট্রা (5x - 5400x5400px)</option>
                            </select>
                            <!-- Updated description with better explanation -->
                            <p class="description">
                                <strong>⚠️ গুরুত্বপূর্ণ:</strong> 
                                Facebook এ ক্রিস্প এবং ঝাপসা-মুক্ত ইমেজের জন্য <strong>"আল্ট্রা হাই (4x)"</strong> বা <strong>"সুপার আল্ট্রা (5x)"</strong> সিলেক্ট করুন। 
                                <br>বেশি কোয়ালিটি = বড় ফাইল সাইজ কিন্তু Facebook এ আপলোড করলে পারফেক্ট রেজুলেশন থাকবে। 
                                <br><span style="color: #10b981;">✅ প্রোডাকশনের জন্য 4x বা 5x ব্যবহার করুন।</span>
                            </p>
                        </td>
                    </tr>
                    
                    <!-- CHANGE> Removed main image border width, radius, and color settings -->
                    
                </table>
            </div>
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">🎨 কালার সেটিংস</h2>
                <p class="description" style="background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin-bottom: 20px; border-radius: 6px;">
                    <strong>নোট:</strong> এই কালার সেটিংস শুধুমাত্র <strong>"কাস্টম"</strong> টেমপ্লেট নির্বাচন করলে কাজ করবে। অন্য টেমপ্লেট নির্বাচন করলে সেই টেমপ্লেটের নির্ধারিত কালার ব্যবহার হবে।
                </p>
                <table class="form-table">
                     <!-- CHANGE> Added title text color and background color options -->
                    <tr>
                        <th scope="row">
                            <label for="title_text_color">টাইটেল টেক্সট কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[title_text_color]" id="title_text_color" value="<?php echo esc_attr($options['title_text_color']); ?>" class="pcd-color-picker">
                            <p class="description">পোস্ট টাইটেলের টেক্সট কালার (সব টেমপ্লেটে কাজ করবে)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="title_background_color">টাইটেল ব্যাকগ্রাউন্ড কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[title_background_color]" id="title_background_color" value="<?php echo esc_attr($options['title_background_color']); ?>" class="pcd-color-picker">
                            <p class="description">পোস্ট টাইটেলের ব্যাকগ্রাউন্ড কালার (transparent = স্বচ্ছ, সব টেমপ্লেটে কাজ করবে)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label>গ্রেডিয়েন্ট কালার সিস্টেম</label>
                        </th>
                        <td>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_gradient]" id="enable_gradient" value="1" <?php checked($options['enable_gradient'], true); ?>>
                                <strong>গ্রেডিয়েন্ট ব্যাকগ্রাউন্ড সক্রিয় করুন</strong>
                            </label>
                            <p class="description">ফটোকার্ডের ব্যাকগ্রাউন্ডে সুন্দর গ্রেডিয়েন্ট কালার ব্যবহার করুন (শুধুমাত্র কাস্টম টেমপ্লেটে)</p>
                            
                            <div id="gradient-options" style="margin-top: 15px; padding: 15px; background: #f5f5f5; border-radius: 5px; <?php echo !$options['enable_gradient'] ? 'display: none;' : ''; ?>">
                                <div style="margin-bottom: 10px;">
                                    <label for="gradient_color_1">গ্রেডিয়েন্ট কালার ১:</label>
                                    <input type="text" name="pcd_settings[gradient_color_1]" id="gradient_color_1" value="<?php echo esc_attr($options['gradient_color_1']); ?>" class="pcd-color-picker">
                                </div>
                                <div style="margin-bottom: 10px;">
                                    <label for="gradient_color_2">গ্রেডিয়েন্ট কালার ২:</label>
                                    <input type="text" name="pcd_settings[gradient_color_2]" id="gradient_color_2" value="<?php echo esc_attr($options['gradient_color_2']); ?>" class="pcd-color-picker">
                                </div>
                                <div>
                                    <label for="gradient_direction">গ্রেডিয়েন্ট দিক:</label>
                                    <select name="pcd_settings[gradient_direction]" id="gradient_direction" class="regular-text">
                                        <option value="to right" <?php selected($options['gradient_direction'], 'to right'); ?>>বাম থেকে ডান</option>
                                        <option value="to bottom" <?php selected($options['gradient_direction'], 'to bottom'); ?>>উপর থেকে নিচে</option>
                                        <option value="to bottom right" <?php selected($options['gradient_direction'], 'to bottom right'); ?>>তির্যক (উপর-বাম থেকে নিচে-ডান)</option>
                                        <option value="135deg" <?php selected($options['gradient_direction'], '135deg'); ?>>তির্যক (নিচে-বাম থেকে উপর-ডান)</option>
                                    </select>
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="frame_color">ফ্রেম কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[frame_color]" id="frame_color" value="<?php echo esc_attr($options['frame_color']); ?>" class="pcd-color-picker">
                            <p class="description">ফটোকার্ডের মূল ফ্রেম/বordারের কালার (শুধুমাত্র কাস্টম টেমপ্লেটে)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="text_color">টেক্সট কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[text_color]" id="text_color" value="<?php echo esc_attr($options['text_color']); ?>" class="pcd-color-picker">
                            <p class="description">পোস্ট টাইটেল এবং অন্যান্য টেক্সটের কালার (শুধুমাত্র কাস্টম টেমপ্লেটে)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="background_color">ব্যাকগ্রাউন্ড কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[background_color]" id="background_color" value="<?php echo esc_attr($options['background_color']); ?>" class="pcd-color-picker">
                            <p class="description">ফটোকার্ডের ভিতরের ব্যাকগ্রাউন্ড কালার (গ্রেডিয়েন্ট বন্ধ থাকলে, শুধুমাত্র কাস্টম টেমপ্লেটে)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="button_color">"বিস্তারিত" বাটন কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[button_color]" id="button_color" value="<?php echo esc_attr($options['button_color']); ?>" class="pcd-color-picker">
                            <p class="description">ফটোকার্ডে দেখানো "বিস্তারিত কমেন্ট" বাটনের ব্যাকগ্রাউন্ড কালার (শুধুমাত্র কাস্টম টেমপ্লেটে)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="button_text_color">বাটন টেক্সট কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[button_text_color]" id="button_text_color" value="<?php echo esc_attr($options['button_text_color']); ?>" class="pcd-color-picker">
                            <p class="description">"বিস্তারিত কমেন্ট" বাটনের টেক্সট কালার (শুধুমাত্র কাস্টম টেমপ্লেটে)</p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">📱 সোশ্যাল মিডিয়া লিংক</h2>
                <p class="description">ফটোকার্ডের নিচে সোশ্যাল মিডিয়া আইকন এবং লিংক দেখানোর জন্য</p>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="facebook_link">Facebook</label>
                        </th>
                        <td>
                            <input type="url" name="pcd_settings[facebook_link]" id="facebook_link" value="<?php echo esc_url($options['facebook_link']); ?>" class="regular-text" placeholder="https://facebook.com/yourpage">
                            <p class="description">Facebook পেজ বা প্রোফাইলের সম্পূর্ণ URL</p>
                            <input type="text" name="pcd_settings[facebook_text]" id="facebook_text" value="<?php echo esc_attr($options['facebook_text']); ?>" class="regular-text" placeholder="YourPageName" style="margin-top: 5px;">
                            <p class="description">Facebook পেজের নাম (যেমন: HosterCube)</p>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[show_facebook]" value="1" <?php checked($options['show_facebook'], true); ?>>
                                <strong>Facebook লিংক ফটোকার্ডে দেখান</strong>
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="instagram_link">Instagram</label>
                        </th>
                        <td>
                            <input type="url" name="pcd_settings[instagram_link]" id="instagram_link" value="<?php echo esc_url($options['instagram_link']); ?>" class="regular-text" placeholder="https://instagram.com/yourprofile">
                            <p class="description">Instagram প্রোফাইলের সম্পূর্ণ URL</p>
                            <input type="text" name="pcd_settings[instagram_text]" id="instagram_text" value="<?php echo esc_attr($options['instagram_text']); ?>" class="regular-text" placeholder="@yourprofile" style="margin-top: 5px;">
                            <p class="description">Instagram প্রোফাইলের নাম (যেমন: @HosterCube)</p>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[show_instagram]" value="1" <?php checked($options['show_instagram'], true); ?>>
                                <strong>Instagram লিংক ফটোকার্ডে দেখান</strong>
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="youtube_link">YouTube</label>
                        </th>
                        <td>
                            <input type="url" name="pcd_settings[youtube_link]" id="youtube_link" value="<?php echo esc_url($options['youtube_link']); ?>" class="regular-text" placeholder="https://youtube.com/@yourchannel">
                            <p class="description">YouTube চ্যানেলের সম্পূর্ণ URL</p>
                            <input type="text" name="pcd_settings[youtube_text]" id="youtube_text" value="<?php echo esc_attr($options['youtube_text']); ?>" class="regular-text" placeholder="YourChannel" style="margin-top: 5px;">
                            <p class="description">YouTube চ্যানেলের নাম (যেমন: HosterCube)</p>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[show_youtube]" value="1" <?php checked($options['show_youtube'], true); ?>>
                                <strong>YouTube লিংক ফটোকার্ডে দেখান</strong>
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="linkedin_link">LinkedIn</label>
                        </th>
                        <td>
                            <input type="url" name="pcd_settings[linkedin_link]" id="linkedin_link" value="<?php echo esc_url($options['linkedin_link']); ?>" class="regular-text" placeholder="https://linkedin.com/company/yourcompany">
                            <p class="description">LinkedIn কোম্পানি বা প্রোফাইলের সম্পূর্ণ URL</p>
                            <input type="text" name="pcd_settings[linkedin_text]" id="linkedin_text" value="<?php echo esc_attr($options['linkedin_text']); ?>" class="regular-text" placeholder="YourCompany" style="margin-top: 5px;">
                            <p class="description">LinkedIn কোম্পানির নাম (যেমন: HosterCube)</p>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[show_linkedin]" value="1" <?php checked($options['show_linkedin'], true); ?>>
                                <strong>LinkedIn লিংক ফটোকার্ডে দেখান</strong>
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="website_link">Website</label>
                        </th>
                        <td>
                            <input type="url" name="pcd_settings[website_link]" id="website_link" value="<?php echo esc_url($options['website_link']); ?>" class="regular-text" placeholder="https://yourwebsite.com">
                            <p class="description">ওয়েবসাইটের সম্পূর্ণ URL</p>
                            <input type="text" name="pcd_settings[website_text]" id="website_text" value="<?php echo esc_attr($options['website_text']); ?>" class="regular-text" placeholder="www.yourwebsite.com" style="margin-top: 5px;">
                            <p class="description">ওয়েবসাইটের নাম (যেমন: www.HosterCube.com)</p>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[show_website]" value="1" <?php checked($options['show_website'], true); ?>>
                                <strong>Website লিংক ফটোকার্ডে দেখান</strong>
                            </label>
                        </td>
                    </tr>
                </table>
            </div>
            
           
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">📢 বিজ্ঞাপন সেটিংস (ইমেজ আপলোড)</h2>
                <p class="description" style="background: #fef3c7; padding: 15px; border-left: 4px solid #f59e0b; margin-bottom: 20px; border-radius: 6px;">
                    <strong>নোট:</strong> ফটোকার্ডের বিভিন্ন পজিশনে বিজ্ঞাপন ইমেজ দেখানোর জন্য। শুধুমাত্র ইমেজ আপলোড করুন, কোন কোড ব্যবহার করার প্রয়োজন নেই। সব পজিশন এডমিন থেকে ম্যানেজ হবে।
                </p>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label>১. থাম্বনেইল ইমেজের উপরে (Thumbnail Top)</label>
                        </th>
                        <td>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_ad_thumbnail_top]" id="enable_ad_thumbnail_top" value="1" <?php checked($options['enable_ad_thumbnail_top'], true); ?>>
                                <strong>থাম্বনেইল ইমেজের ঠিক উপরে বিজ্ঞাপন দেখান</strong>
                            </label>
                            <p class="description">হেডারের পরে এবং থাম্বনেইল ইমেজের আগে বিজ্ঞাপন প্রদর্শন করবে</p>
                            <div style="margin-top: 10px;">
                                <input type="text" name="pcd_settings[ad_image_thumbnail_top]" id="ad_image_thumbnail_top" value="<?php echo esc_url($options['ad_image_thumbnail_top']); ?>" class="regular-text">
                                <button type="button" class="button pcd-upload-ad-image" data-target="ad_image_thumbnail_top">ইমেজ আপলোড করুন</button>
                                <?php if (!empty($options['ad_image_thumbnail_top'])): ?>
                                    <div class="pcd-ad-preview" style="margin-top: 10px;">
                                        <img src="<?php echo esc_url($options['ad_image_thumbnail_top']); ?>" alt="Ad Preview" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label>২. থাম্বনেইল ইমেজের নিচে (Thumbnail Bottom)</label>
                        </th>
                        <td>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_ad_thumbnail_bottom]" id="enable_ad_thumbnail_bottom" value="1" <?php checked($options['enable_ad_thumbnail_bottom'], true); ?>>
                                <strong>থাম্বনেইল ইমেজের ঠিক নিচে বিজ্ঞাপন দেখান</strong>
                            </label>
                            <p class="description">থাম্বনেইল ইমেজের পরে এবং টাইটেলের আগে বিজ্ঞাপন প্রদর্শন করবে</p>
                            <div style="margin-top: 10px;">
                                <input type="text" name="pcd_settings[ad_image_thumbnail_bottom]" id="ad_image_thumbnail_bottom" value="<?php echo esc_url($options['ad_image_thumbnail_bottom']); ?>" class="regular-text">
                                <button type="button" class="button pcd-upload-ad-image" data-target="ad_image_thumbnail_bottom">ইমেজ আপলোড করুন</button>
                                <?php if (!empty($options['ad_image_thumbnail_bottom'])): ?>
                                    <div class="pcd-ad-preview" style="margin-top: 10px;">
                                        <img src="<?php echo esc_url($options['ad_image_thumbnail_bottom']); ?>" alt="Ad Preview" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label>৩. থাম্বনেইল ইমেজের বাম পাশে (Thumbnail Left)</label>
                        </th>
                        <td>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_ad_thumbnail_left]" id="enable_ad_thumbnail_left" value="1" <?php checked($options['enable_ad_thumbnail_left'], true); ?>>
                                <strong>থাম্বনেইল ইমেজের বাম পাশে বিজ্ঞাপন দেখান</strong>
                            </label>
                            <p class="description">থাম্বনেইল ইমেজের বাম পাশে উল্লম্বভাবে বিজ্ঞাপন প্রদর্শন করবে</p>
                            <div style="margin-top: 10px;">
                                <input type="text" name="pcd_settings[ad_image_thumbnail_left]" id="ad_image_thumbnail_left" value="<?php echo esc_url($options['ad_image_thumbnail_left']); ?>" class="regular-text">
                                <button type="button" class="button pcd-upload-ad-image" data-target="ad_image_thumbnail_left">ইমেজ আপলোড করুন</button>
                                <?php if (!empty($options['ad_image_thumbnail_left'])): ?>
                                    <div class="pcd-ad-preview" style="margin-top: 10px;">
                                        <img src="<?php echo esc_url($options['ad_image_thumbnail_left']); ?>" alt="Ad Preview" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label>৪. থাম্বনেইল ইমেজের ডান পাশে (Thumbnail Right)</label>
                        </th>
                        <td>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_ad_thumbnail_right]" id="enable_ad_thumbnail_right" value="1" <?php checked($options['enable_ad_thumbnail_right'], true); ?>>
                                <strong>থাম্বনেইল ইমেজের ডান পাশে বিজ্ঞাপন দেখান</strong>
                            </label>
                            <p class="description">থাম্বনেইল ইমেজের ডান পাশে উল্লম্বভাবে বিজ্ঞাপন প্রদর্শন করবে</p>
                            <div style="margin-top: 10px;">
                                <input type="text" name="pcd_settings[ad_image_thumbnail_right]" id="ad_image_thumbnail_right" value="<?php echo esc_url($options['ad_image_thumbnail_right']); ?>" class="regular-text">
                                <button type="button" class="button pcd-upload-ad-image" data-target="ad_image_thumbnail_right">ইমেজ আপলোড করুন</button>
                                <?php if (!empty($options['ad_image_thumbnail_right'])): ?>
                                    <div class="pcd-ad-preview" style="margin-top: 10px;">
                                        <img src="<?php echo esc_url($options['ad_image_thumbnail_right']); ?>" alt="Ad Preview" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label>৫. সোশ্যাল মিডিয়ার নিচে (Social Media Bottom)</label>
                        </th>
                        <td>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_ad_social_bottom]" id="enable_ad_social_bottom" value="1" <?php checked($options['enable_ad_social_bottom'], true); ?>>
                                <strong>সোশ্যাল মিডিয়া সেকশনের ঠিক নিচে বিজ্ঞাপন দেখান</strong>
                            </label>
                            <p class="description">সোশ্যাল মিডিয়া লিংকের পরে বিজ্ঞাপন প্রদর্শন করবে</p>
                            <div style="margin-top: 10px;">
                                <input type="text" name="pcd_settings[ad_image_social_bottom]" id="ad_image_social_bottom" value="<?php echo esc_url($options['ad_image_social_bottom']); ?>" class="regular-text">
                                <button type="button" class="button pcd-upload-ad-image" data-target="ad_image_social_bottom">ইমেজ আপলোড করুন</button>
                                <?php if (!empty($options['ad_image_social_bottom'])): ?>
                                    <div class="pcd-ad-preview" style="margin-top: 10px;">
                                        <img src="<?php echo esc_url($options['ad_image_social_bottom']); ?>" alt="Ad Preview" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                </table>
                <div style="background: #dcfce7; padding: 15px; border-left: 4px solid #10b981; margin-top: 20px; border-radius: 6px;">
                    <strong style="color: #10b981;">💡 টিপস:</strong>
                    <ul style="margin: 10px 0 0 20px; color: #166534;">
                        <li>শুধুমাত্র ইমেজ আপলোড করুন (PNG/JPG/JPEG)</li>
                        <li>সর্বোত্তম ফলাফলের জন্য উচ্চ রেজুলেশনের ইমেজ ব্যবহার করুন</li>
                        <li>থাম্বনেইল টপ/বটম এর জন্য: প্রস্থে লম্বা ইমেজ (যেমন: 800x100px)</li>
                        <li>থাম্বনেইল লেফট/রাইট এর জন্য: উচ্চতায় লম্বা ইমেজ (যেমন: 100x600px)</li>
                        <li>সোশ্যাল মিডিয়া বটম এর জন্য: প্রস্থে লম্বা ইমেজ (যেমন: 800x100px)</li>
                        <li>প্রতিটি পজিশন আলাদাভাবে চালু/বন্ধ করতে পারবেন</li>
                        
                    </ul>
                </div>
            </div>
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">🖼️ থাম্বনেইল ইমেজ বর্ডার কাস্টমাইজেশন</h2>
                <p class="description" style="background: #e0f2fe; padding: 15px; border-left: 4px solid #0ea5e9; margin-bottom: 20px; border-radius: 6px;">
                    <strong>নোট:</strong> ফটোকার্ডের মেইন থাম্বনেইল ইমেজের বর্ডার এবং কোণা (corner) আলাদাভাবে কাস্টমাইজ করুন। প্রতিটি কোণা এবং প্রতিটি সাইডের বর্ডার আলাদাভাবে সেট করতে পারবেন।
                </p>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label>বর্ডার রেডিয়াস (প্রতিটি কোণা আলাদাভাবে)</label>
                        </th>
                        <td>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; max-width: 600px;">
                                <div>
                                    <label for="thumbnail_border_radius_top_left" style="display: block; margin-bottom: 5px; font-weight: 500;">উপরে বাম (Top Left)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_radius_top_left]" id="thumbnail_border_radius_top_left" value="<?php echo esc_attr($options['thumbnail_border_radius_top_left']); ?>" min="0" max="100" class="small-text">
                                    <span>px</span>
                                </div>
                                <div>
                                    <label for="thumbnail_border_radius_top_right" style="display: block; margin-bottom: 5px; font-weight: 500;">উপরে ডান (Top Right)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_radius_top_right]" id="thumbnail_border_radius_top_right" value="<?php echo esc_attr($options['thumbnail_border_radius_top_right']); ?>" min="0" max="100" class="small-text">
                                    <span>px</span>
                                </div>
                                <div>
                                    <label for="thumbnail_border_radius_bottom_left" style="display: block; margin-bottom: 5px; font-weight: 500;">নিচে বাম (Bottom Left)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_radius_bottom_left]" id="thumbnail_border_radius_bottom_left" value="<?php echo esc_attr($options['thumbnail_border_radius_bottom_left']); ?>" min="0" max="100" class="small-text">
                                    <span>px</span>
                                </div>
                                <div>
                                    <label for="thumbnail_border_radius_bottom_right" style="display: block; margin-bottom: 5px; font-weight: 500;">নিচে ডান (Bottom Right)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_radius_bottom_right]" id="thumbnail_border_radius_bottom_right" value="<?php echo esc_attr($options['thumbnail_border_radius_bottom_right']); ?>" min="0" max="100" class="small-text">
                                    <span>px</span>
                                </div>
                            </div>
                            <p class="description">প্রতিটি কোণার জন্য আলাদা রেডিয়াস সেট করুন (০-১০০ পিক্সেল, সুপারিশকৃত: ২০px)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label>বর্ডার প্রস্থ (প্রতিটি সাইড আলাদাভাবে)</label>
                        </th>
                        <td>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; max-width: 600px;">
                                <div>
                                    <label for="thumbnail_border_width_top" style="display: block; margin-bottom: 5px; font-weight: 500;">উপরে (Top)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_width_top]" id="thumbnail_border_width_top" value="<?php echo esc_attr($options['thumbnail_border_width_top']); ?>" min="0" max="50" class="small-text">
                                    <span>px</span>
                                </div>
                                <div>
                                    <label for="thumbnail_border_width_right" style="display: block; margin-bottom: 5px; font-weight: 500;">ডান (Right)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_width_right]" id="thumbnail_border_width_right" value="<?php echo esc_attr($options['thumbnail_border_width_right']); ?>" min="0" max="50" class="small-text">
                                    <span>px</span>
                                </div>
                                <div>
                                    <label for="thumbnail_border_width_bottom" style="display: block; margin-bottom: 5px; font-weight: 500;">নিচে (Bottom)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_width_bottom]" id="thumbnail_border_width_bottom" value="<?php echo esc_attr($options['thumbnail_border_width_bottom']); ?>" min="0" max="50" class="small-text">
                                    <span>px</span>
                                </div>
                                <div>
                                    <label for="thumbnail_border_width_left" style="display: block; margin-bottom: 5px; font-weight: 500;">বাম (Left)</label>
                                    <input type="number" name="pcd_settings[thumbnail_border_width_left]" id="thumbnail_border_width_left" value="<?php echo esc_attr($options['thumbnail_border_width_left']); ?>" min="0" max="50" class="small-text">
                                    <span>px</span>
                                </div>
                            </div>
                            <p class="description">প্রতিটি সাইডের জন্য আলাদা বর্ডার প্রস্থ সেট করুন (০-৫০ পিক্সেল, ০ = কোন বর্ডার নেই)</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="thumbnail_border_color">থাম্বনেইল বর্ডার কালার</label>
                        </th>
                        <td>
                            <input type="text" name="pcd_settings[thumbnail_border_color]" id="thumbnail_border_color" value="<?php echo esc_attr($options['thumbnail_border_color']); ?>" class="pcd-color-picker">
                            <p class="description">থাম্বনেইল ইমেজের বordারের কালার (শুধুমাত্র বর্ডার প্রস্থ > ০ হলে কাজ করবে)</p>
                        </td>
                    </tr>
                </table>
            </div>
            
            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">⚙️ অন্যান্য সেটিংস</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">প্রদর্শন অপশন</th>
                        <td>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_date]" value="1" <?php checked($options['enable_date'], true); ?>>
                                <strong>তারিখ দেখান</strong> - ফটোকার্ডের উপরে ডান পাশে বর্তমান তারিখ
                            </label>
                            <br><br>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[enable_logo]" value="1" <?php checked($options['enable_logo'], true); ?>>
                                <strong>লোগো দেখান</strong> - ফটোকার্ডের হেডারে আপলোড করা লোগো
                            </label>
                            <br><br>
                            <label class="pcd-toggle-label">
                                <input type="checkbox" name="pcd_settings[show_details_button]" value="1" <?php checked($options['show_details_button'], true); ?>>
                                <strong>"বিস্তারিত" বাটন দেখান</strong> - পোস্ট টাইটেলের নিচে "বিস্তারিত কমেন্ট" বাটন
                            </label>
                            <br><br>
                            <label for="details_button_text">"বিস্তারিত" বাটন টেক্সট:</label>
                            <input type="text" name="pcd_settings[details_button_text]" id="details_button_text" value="<?php echo esc_attr($options['details_button_text']); ?>" class="regular-text">
                            <p class="description">ফটোকার্ডে দেখানো বাটনের টেক্সট (যেমন: "বিস্তারিত কমেন্ট", "আরো পড়ুন")</p>
                        </td>
                    </tr>
                </table>
            </div>

            <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;">
                <h2 class="pcd-section-title" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 10px; margin-bottom: 20px;">💻 কাস্টম CSS</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="custom_css">কাস্টম CSS কোড</label>
                        </th>
                        <td>
                            <textarea name="pcd_settings[custom_css]" id="custom_css" rows="10" class="large-text code"><?php echo esc_textarea($options['custom_css']); ?></textarea>
                            <p class="description">ফটোকার্ডের জন্য কাস্টম CSS কোড লিখুন (শুধুমাত্র advanced users এর জন্য)</p>
                        </td>
                    </tr>
                </table>
            </div>
            
             <!-- Added Reset to Default button next to Save button -->
            <div style="display: flex; gap: 15px; align-items: center;">
                <?php submit_button('সেটিংস সেভ করুন', 'primary large', 'submit', false); ?>
                <button type="button" id="pcd-reset-to-default-btn" class="button button-secondary button-large" style="background: #dc2626; color: white; border-color: #dc2626;">
                    ডিফল্ট এ রিসেট করুন
                </button>
            </div>
        </form>
        
        <!-- Added hidden form for reset to default -->
        <form method="post" id="pcd-reset-form" style="display: none;">
            <?php wp_nonce_field('pcd_reset_settings', 'pcd_reset_nonce'); ?>
            <input type="hidden" name="pcd_reset_to_default" value="1">
        </form>
        
        <div class="pcd-template-preview-section" style="margin-top: 40px; padding: 25px; background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
            <h2 style="color: #667eea; margin-bottom: 15px;">টেমপ্লেট প্রিভিউ</h2>
            <p class="description">বিভিন্ন টেমপ্লেটের ডিফল্ট কালার স্কিম:</p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 20px;">
                <div style="padding: 15px; background: white; border-radius: 8px; border: 2px solid #d63384; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0 0 10px 0; color: #d63384;">কাস্টম</h3>
                    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">আপনার পছন্দমত কালার</p>
                    <div style="display: flex; gap: 10px;">
                        <div style="width: 30px; height: 30px; background: linear-gradient(45deg, #ff6b6b, #4ecdc4); border-radius: 4px;" title="Your Colors"></div>
                        <div style="width: 30px; height: 30px; background: #ffffff; border: 1px solid #ddd; border-radius: 4px;" title="Customizable"></div>
                        <div style="width: 30px; height: 30px; background: #000000; border-radius: 4px;" title="Customizable"></div>
                    </div>
                </div>
                <div style="padding: 15px; background: white; border-radius: 8px; border: 2px solid #c41e3a; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0 0 10px 0; color: #c41e3a;">ক্লাসিক</h3>
                    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">ঐতিহ্যবাহী লাল</p>
                    <div style="display: flex; gap: 10px;">
                        <div style="width: 30px; height: 30px; background: #c41e3a; border-radius: 4px;" title="Frame Color"></div>
                        <div style="width: 30px; height: 30px; background: #ffffff; border: 1px solid #ddd; border-radius: 4px;" title="Background"></div>
                        <div style="width: 30px; height: 30px; background: #000000; border-radius: 4px;" title="Text Color"></div>
                    </div>
                </div>
                <div style="padding: 15px; background: white; border-radius: 8px; border: 2px solid #3b82f6; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0 0 10px 0; color: #3b82f6;">মডার্ন</h3>
                    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">নীল গ্রেডিয়েন্ট</p>
                    <div style="display: flex; gap: 10px;">
                        <div style="width: 30px; height: 30px; background: #3b82f6; border-radius: 4px;" title="Frame Color"></div>
                        <div style="width: 30px; height: 30px; background: #f8fafc; border: 1px solid #ddd; border-radius: 4px;" title="Background"></div>
                        <div style="width: 30px; height: 30px; background: #1e293b; border-radius: 4px;" title="Text Color"></div>
                    </div>
                </div>
                <div style="padding: 15px; background: white; border-radius: 8px; border: 2px solid #d4af37; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0 0 10px 0; color: #d4af37;">এলিগ্যান্ট</h3>
                    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">সোনালী এবং সাদা</p>
                    <div style="display: flex; gap: 10px;">
                        <div style="width: 30px; height: 30px; background: #d4af37; border-radius: 4px;" title="Frame Color"></div>
                        <div style="width: 30px; height: 30px; background: #fefefe; border: 1px solid #ddd; border-radius: 4px;" title="Background"></div>
                        <div style="width: 30px; height: 30px; background: #1a1a1a; border-radius: 4px;" title="Text Color"></div>
                    </div>
                </div>
                <div style="padding: 15px; background: white; border-radius: 8px; border: 2px solid #000000; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <h3 style="margin: 0 0 10px 0; color: #000000;">মিনিমাল</h3>
                    <p style="font-size: 12px; color: #666; margin-bottom: 10px;">সাদা এবং কালো</p>
                    <div style="display: flex; gap: 10px;">
                        <div style="width: 30px; height: 30px; background: #000000; border-radius: 4px;" title="Frame Color"></div>
                        <div style="width: 30px; height: 30px; background: #ffffff; border: 1px solid #ddd; border-radius: 4px;" title="Background"></div>
                        <div style="width: 30px; height: 30px; background: #000000; border-radius: 4px;" title="Text Color"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var formSubmitting = false;
        $('#pcd-settings-form').on('submit', function(e) {
            if (formSubmitting) {
                e.preventDefault();
                return false;
            }
            formSubmitting = true;
            var $btn = $(this).find('input[type="submit"]');
            $btn.prop('disabled', true).val('সেভ হচ্ছে...');
        });
        
        $('#pcd-reset-to-default-btn').on('click', function(e) {
            e.preventDefault();
            if (confirm('আপনি কি নিশ্চিত যে সব সেটিংস ডিফল্ট এ রিসেট করতে চান? এই কাজটি পূর্বাবস্থায় ফেরানো যাবে না।\n\nসব কাস্টম সেটিংস, কালার, লোগো, বিজ্ঞাপন ইত্যাদি মুছে যাবে এবং প্লাগইন ফ্রেশ ইনস্টলের মত হয়ে যাবে।')) {
                $('#pcd-reset-form').submit();
            }
        });
        
        $('#enable_gradient').on('change', function() {
            if ($(this).is(':checked')) {
                $('#gradient-options').slideDown();
            } else {
                $('#gradient-options').slideUp();
            }
        });
        
        $('#photocard_template').on('change', function() {
            var template = $(this).val();
            var templateNames = {
                'custom': 'কাস্টম',
                'classic': 'ক্লাসিক',
                'modern': 'মডার্ন',
                'elegant': 'এলিগ্যান্ট',
                'minimal': 'মিনিমাল'
            };
            
            if (template === 'custom') {
                alert('কাস্টম টেমপ্লেট নির্বাচন করা হয়েছে। এখন আপনি নিচের কালার সেটিংস থেকে আপনার পছন্দমত কালার সিলেক্ট করতে পারবেন।');
            } else {
                if (confirm('আপনি ' + templateNames[template] + ' টেমপ্লেট নির্বাচন করেছেন। এটি নির্ধারিত কালার ব্যবহার করবে। এগিয়ে যেতে চান?')) {
                    // User confirmed
                } else {
                    $(this).val($(this).data('previous-value'));
                }
            }
        }).data('previous-value', $('#photocard_template').val());
        
        $('.pcd-upload-ad-image').on('click', function(e) {
            e.preventDefault();
            var button = $(this);
            var targetInput = button.data('target');
            
            var mediaUploader = wp.media({
                title: 'বিজ্ঞাপন ইমেজ নির্বাচন করুন',
                button: {
                    text: 'এই ইমেজ ব্যবহার করুন'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#' + targetInput).val(attachment.url);
                
                // Show preview
                var previewContainer = button.parent().find('.pcd-ad-preview');
                if (previewContainer.length === 0) {
                    previewContainer = $('<div class="pcd-ad-preview" style="margin-top: 10px;"></div>');
                    button.parent().append(previewContainer);
                }
                previewContainer.html('<img src="' + attachment.url + '" alt="Ad Preview" style="max-width: 300px; height: auto; border: 1px solid #ddd; border-radius: 4px;">');
            });
            
            mediaUploader.open();
        });
        
        
        var backgroundUploader;
        
        $('.pcd-upload-background').on('click', function(e) {
            e.preventDefault();
            
            if (backgroundUploader) {
                backgroundUploader.open();
                return;
            }
            
            backgroundUploader = wp.media({
                title: 'ব্যাকগ্রাউন্ড ইমেজ নির্বাচন করুন',
                button: {
                    text: 'এই ইমেজ ব্যবহার করুন'
                },
                multiple: false
            });
            
            backgroundUploader.on('select', function() {
                var attachment = backgroundUploader.state().get('selection').first().toJSON();
                
                $('#background_image').val(attachment.url);
                
                var $preview = $('.pcd-background-preview');
                if ($preview.length === 0) {
                    $preview = $('<div class="pcd-background-preview"></div>').insertAfter('.pcd-upload-background').next('.pcd-toggle-label');
                }
                
                $preview.html('<img src="' + attachment.url + '" alt="Background Preview">');
            });
            
            backgroundUploader.open();
        });
    });
    </script>
    <?php
}
?>
