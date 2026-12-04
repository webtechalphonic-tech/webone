<?php
/**
 * Plugin Name: Hotel CMS Starter
 * Description: Enterprise-grade Luxury WordPress CMS & Design Studio for a hotel React website — Header & Footer Logo Uploaders + Favicon, Full Typography & Granular Color/Size Controls with Live Preview, Dynamic Header & Footer Menu Builders, Grouped Page Feature Cards + Built-in SEO, Dedicated SEO Team Role, Custom Pages (/page/:slug), Gmail/SMTP App Password Mailer, Hero Video, Auto-Seeded Starter Content, and 1-Click Duplicate.
 * Version: 7.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: hotel-cms
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default dynamic menu structures for Header and Footer.
 */
function hotel_cms_default_header_menu() {
	return array(
		array( 'label' => 'Home', 'url' => '/', 'position' => 'left', 'new_tab' => false ),
		array( 'label' => 'Suites & Rooms', 'url' => '/rooms', 'position' => 'left', 'new_tab' => false ),
		array( 'label' => 'Services', 'url' => '/experiences', 'position' => 'left', 'new_tab' => false ),
		array( 'label' => 'Journal', 'url' => '/blog', 'position' => 'right', 'new_tab' => false ),
		array( 'label' => 'Our Story', 'url' => '/about', 'position' => 'right', 'new_tab' => false ),
		array( 'label' => 'Contact', 'url' => '/contact', 'position' => 'right', 'new_tab' => false ),
	);
}

function hotel_cms_default_footer_col_1_links() {
	return array(
		array( 'label' => 'Home', 'url' => '/', 'new_tab' => false ),
		array( 'label' => 'Our Story', 'url' => '/about', 'new_tab' => false ),
		array( 'label' => 'Services & Experiences', 'url' => '/experiences', 'new_tab' => false ),
		array( 'label' => 'Journal', 'url' => '/blog', 'new_tab' => false ),
		array( 'label' => 'Frequently Asked Questions', 'url' => '/#questions', 'new_tab' => false ),
	);
}

function hotel_cms_default_footer_col_2_links() {
	return array(
		array( 'label' => 'View All Suites', 'url' => '/rooms', 'new_tab' => false ),
		array( 'label' => 'Private Reservations', 'url' => '/contact', 'new_tab' => false ),
	);
}

/**
 * Default public website settings (shared 1-to-1 with React frontend).
 * NOTE: Private SMTP credentials are stored separately in hotel_cms_smtp_settings.
 */
function hotel_cms_default_settings() {
	return array(
		// Brand, Logos, Typography & Granular Colors.
		'brand_name'                   => 'AURELIA',
		'brand_subtitle'               => 'HOUSE & RETREAT',
		'site_title_suffix'            => 'Luxury Boutique Sanctuary',
		'site_favicon_url'             => '',
		'header_logo_url'              => '',
		'header_logo_height'           => '40',
		'header_logo_show_text'        => '0',
		'footer_logo_url'              => '',
		'footer_logo_height'           => '46',
		'display_font'                 => 'Cinzel',
		'heading_font'                 => 'Cormorant Garamond',
		'body_font'                    => 'Plus Jakarta Sans',
		'body_font_size'               => '15.5',
		'body_line_height'             => '1.7',
		'hero_title_size'              => '136',
		'page_title_size'              => '88',
		'section_heading_size'         => '68',
		'eyebrow_size'                 => '10.5',
		'heading_font_weight'          => '400',
		'heading_letter_spacing'       => '-0.02',
		'nav_letter_spacing'           => '0.2',
		'brand_wordmark_size'          => '26',
		'paper_color'                  => '#f5f1e8',
		'surface_color'                => '#fcfaf5',
		'ink_color'                    => '#171d1a',
		'muted_color'                  => '#5f635a',
		'accent_color'                 => '#c29b59',
		'dark_color'                   => '#0f231d',
		'button_bg_color'              => '#0f231d',
		'button_text_color'            => '#ffffff',
		'button_gold_bg_color'         => '#c29b59',
		'button_gold_text_color'       => '#091612',
		'button_radius'                => '0',
		'header_topbar_bg_color'       => '#0f231d',
		'header_topbar_text_color'     => '#f5f1e8',
		'header_bg_color'              => '#fcfaf5',
		'header_text_color'            => '#171d1a',
		'header_nav_font_size'         => '10.5',
		'header_cta_bg_color'          => '#0f231d',
		'header_cta_text_color'        => '#ffffff',
		'footer_bg_color'              => '#0b1915',
		'footer_text_color'            => '#f5f1e8',
		'footer_accent_color'          => '#d9bb80',
		'footer_heading_size'          => '10',
		'footer_link_size'             => '13.5',

		// Header & Dynamic Header Menu.
		'header_topbar_text'           => 'Five-Star Private Sanctuary · Personal Concierge Included',
		'header_availability_text'     => 'Private Enquiries Open',
		'header_cta_label'             => 'Reserve',
		'header_cta_url'               => '/contact',
		'header_menu_items'            => hotel_cms_default_header_menu(),

		// Footer & Dynamic Title-Wise Footer Menus.
		'footer_cta_eyebrow'           => 'A Private Invitation',
		'footer_cta_title'             => 'Let your next unforgettable stay begin here.',
		'footer_cta_button'            => 'Make a Private Enquiry',
		'footer_tagline'               => 'An intimate luxury sanctuary of quiet architecture, artisanal dining, and deeply personal hospitality.',
		'footer_booking_note'          => 'Private enquiries only. Every reservation is personally arranged by our concierge with no instant online payment.',
		'footer_explore_label'         => 'Explore',
		'footer_col_1_links'           => hotel_cms_default_footer_col_1_links(),
		'footer_rooms_label'           => 'Suites & Villas',
		'footer_col_2_auto_rooms'      => '1',
		'footer_col_2_links'           => hotel_cms_default_footer_col_2_links(),
		'footer_contact_label'         => 'Concierge Desk',
		'footer_address'               => '42 Cypress Estate, Quiet Valley',
		'footer_phone'                 => '+1 (555) 234-5678',
		'footer_email'                 => 'concierge@aureliahouse.com',
		'footer_hours'                 => 'Check-in 3:00 PM · Check-out 12:00 PM',
		'footer_instagram_url'         => '',
		'footer_facebook_url'          => '',
		'footer_pinterest_url'         => '',
		'footer_copyright_name'        => 'Aurelia House',
		'footer_bottom_middle'         => 'Curated luxury stays, personally arranged.',
		'footer_bottom_right'          => 'Crafted for timeless serenity',

		// Home Page.
		'hero_video_url'               => 'https://videos.pexels.com/video-files/4938477/4938477-hd_1920_1080_25fps.mp4',
		'hero_image_url'               => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=2400&q=90',
		'home_eyebrow'                 => 'Five-Star Private Sanctuary',
		'home_line_one'                => 'Find your',
		'home_line_two'                => 'own kind',
		'home_line_three'              => 'of',
		'home_accent_word'             => 'away.',
		'home_description'             => 'An intimate luxury estate crafted for unhurried mornings, timeless architecture, and deeply personal hospitality.',
		'home_hero_cta'                => 'Explore Suites',
		'home_hero_secondary_cta'      => 'Private Enquiry',
		'home_hero_side_note'          => 'EST. SANCTUARY',
		'home_hero_caption_right'      => 'ARCHITECTURAL SUITES · PERSONAL CONCIERGE',
		'home_bar_eyebrow'             => 'Private Concierge',
		'home_bar_subtitle'            => 'Tailored to your dates',
		'home_bar_step_1_label'        => '01 / ARRIVAL',
		'home_bar_step_1_value'        => 'Select your arrival',
		'home_bar_step_2_label'        => '02 / DEPARTURE',
		'home_bar_step_2_value'        => 'Choose departure',
		'home_bar_cta'                 => 'Check Availability',
		'home_intro_eyebrow'           => 'The Sanctuary',
		'home_intro_index'             => 'NO. 01',
		'home_intro_title'             => 'A little more space to feel entirely like yourself.',
		'home_intro_copy'              => 'Sun-washed limestone, bespoke linen interiors, a warm personal welcome, and the rare luxury of having nowhere else to be. This is time away, elevated to an art form.',
		'home_intro_cta'               => 'Read Our Story',
		'home_intro_image_note'        => 'CRAFTED IN SILENCE & LIGHT',
		'intro_image_url'              => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85',
		'home_stat_1_value'            => '12',
		'home_stat_1_label'            => 'Private Suites & Villas',
		'home_stat_2_value'            => '24/7',
		'home_stat_2_label'            => 'Dedicated Personal Host',
		'home_stat_3_value'            => '100%',
		'home_stat_3_label'            => 'Bespoke Tailored Stays',
		'home_rooms_eyebrow'           => 'Accommodations',
		'home_rooms_title'             => 'Suites designed with room to breathe.',
		'home_rooms_cta'               => 'View All Suites',
		'home_experiences_eyebrow'     => 'Curated Services & Moments',
		'home_experiences_title'       => 'Make time for the in-between.',
		'home_experiences_cta'         => 'All Services & Experiences',
		'home_promises_eyebrow'        => 'Our Philosophy',
		'home_promises_title'          => 'A five-star stay shaped quietly around you.',
		'home_promises_cta'            => 'Discover Our Ethos',
		'home_promise_one_label'       => '01 / ARRIVE',
		'home_promise_one_title'       => 'Feel expected.',
		'home_promise_one_copy'        => 'A warm, unhurried welcome, thoughtful in-suite rituals, and a concierge who anticipates every detail.',
		'home_promise_two_label'       => '02 / UNWIND',
		'home_promise_two_title'       => 'Find your own pace.',
		'home_promise_two_copy'        => 'Quiet architectural spaces and private gardens leave room for deep rest without ever feeling hurried.',
		'home_promise_three_label'     => '03 / REMEMBER',
		'home_promise_three_title'     => 'Take the feeling with you.',
		'home_promise_three_copy'      => 'The most memorable luxury stays are crafted from small sensory moments that linger long after departure.',
		'home_journal_eyebrow'         => 'Slow Luxury',
		'home_journal_title'           => 'No schedule. No particular place to be.',
		'home_journal_copy'            => 'Leave the itinerary open. Follow a candlelit dinner into conversation, linger over single-origin morning coffee, or simply savour stillness.',
		'home_journal_cta'             => 'Explore Services',
		'home_journal_image_caption'   => 'THE ART OF UNHURRIED LIVING',
		'journal_image_url'            => 'https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1500&q=85',
		'home_blog_eyebrow'            => 'The House Journal',
		'home_blog_title'              => 'Stories, seasons & quiet notes.',
		'home_blog_cta'                => 'Read The Journal',
		'home_host_eyebrow'            => 'A Note From Your Hosts',
		'home_host_note'               => 'Come as you are. We will take care of every quiet detail.',
		'home_host_signature'          => 'THE CONCIERGE & HOSTS',
		'home_gallery_eyebrow'         => 'Visual Journal',
		'home_gallery_title'           => 'Glimpses of a quieter luxury.',
		'home_gallery_index'           => 'GALLERY · 01–04',
		'gallery_image_1'              => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1100&q=85',
		'gallery_image_2'              => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85',
		'gallery_image_3'              => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=900&q=85',
		'gallery_image_4'              => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1100&q=85',
		'home_faq_eyebrow'             => 'Before You Arrive',
		'home_faq_title'               => 'Essential details to know.',
		'home_faq_copy'                => 'Have a specific request or question? Reach out directly and our concierge team will personally assist.',
		'home_faq_cta'                 => 'Contact Concierge',
		'home_closing_eyebrow'         => 'Whenever You Are Ready',
		'home_closing_line_one'        => 'Your next',
		'home_closing_line_two'        => 'story starts here.',
		'home_closing_cta'             => 'Begin Your Enquiry',
		'closing_image_url'            => 'https://images.unsplash.com/photo-1511818966892-d7d671e672a2?auto=format&fit=crop&w=1800&q=85',

		// Rooms Page.
		'rooms_banner_eyebrow'         => 'The Collection',
		'rooms_banner_title'           => 'Stay in a sanctuary that feels entirely yours.',
		'rooms_banner_copy'            => 'Each suite carries its own natural light, bespoke craftsmanship, and calm architectural proportion.',
		'rooms_banner_image'           => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=2000&q=85',
		'rooms_collection_eyebrow'     => 'Curated Residences',
		'rooms_collection_title'       => 'Find your private retreat.',
		'rooms_filter_all_label'       => 'All Suites',
		'rooms_collection_note'        => 'Seasonal rates include daily artisanal breakfast and dedicated personal concierge service.',
		'room_detail_eyebrow'          => 'Private Residence',
		'room_detail_cta'              => 'Enquire About This Suite',
		'room_detail_rates_value'      => 'Shared personally on request',
		'room_detail_features_eyebrow' => 'Suite Facilities & Appointments',
		'room_detail_features_title'   => 'Everything in its quiet, considered place.',
		'room_detail_gallery_eyebrow'  => 'Inside The Suite',
		'room_detail_gallery_title'    => 'A closer look at the spaces.',

		// Services Page.
		'experiences_banner_eyebrow'   => 'Bespoke Services & Experiences',
		'experiences_banner_title'     => 'Small moments. Elevated to memories.',
		'experiences_banner_copy'      => 'Unhurried dining, restorative spa rituals, and private hospitality services tailored around your rhythm.',
		'experiences_banner_image'     => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=2000&q=85',
		'experiences_intro_eyebrow'    => 'An Invitation',
		'experiences_intro_copy'       => 'These are never rigid schedules. They are signature services and quiet invitations — choose one, or let the afternoon unfold at its own pace.',
		'experiences_card_eyebrow'     => 'SIGNATURE SERVICE',
		'experiences_card_note'        => 'Arrange with our concierge',
		'experiences_cta_eyebrow'      => 'Bespoke Planning',
		'experiences_cta_title'        => 'Tell us what your ideal stay looks like.',
		'experiences_cta_button'       => 'Speak With Concierge',

		// Blog / Journal Page.
		'blog_banner_eyebrow'          => 'The House Journal',
		'blog_banner_title'            => 'Notes on architecture, travel & slow living.',
		'blog_banner_copy'             => 'Seasonal essays, culinary dispatches, and quiet guides curated by our hosts and craftsmen.',
		'blog_banner_image'            => 'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?auto=format&fit=crop&w=2000&q=85',
		'blog_featured_label'          => 'Featured Dispatch',
		'blog_all_label'               => 'All Stories',
		'blog_read_more_label'         => 'Read Article',
		'blog_cta_eyebrow'             => 'Experience It Personally',
		'blog_cta_title'               => 'Step inside the stories we write about.',
		'blog_cta_button'              => 'Plan Your Stay',

		// About Page.
		'about_banner_eyebrow'         => 'Our Story',
		'about_banner_title'           => 'Hospitality, crafted with timeless grace.',
		'about_banner_image'           => 'https://images.unsplash.com/photo-1511818966892-d7d671e672a2?auto=format&fit=crop&w=2000&q=85',
		'about_story_eyebrow'          => 'Our Point of View',
		'about_story_tag'              => 'EST. WITH INTENTION',
		'about_story_heading'          => 'True luxury is the quiet freedom of feeling at ease.',
		'about_story_copy'             => 'A stay should feel deeply personal, never prescribed. Tactile natural materials, intuitive service, and generous space shape every moment here.',
		'about_story_secondary_copy'   => 'From your first enquiry to your final slow morning, every detail is thoughtfully arranged so you can simply arrive and exhale.',
		'about_band_image'             => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=2200&q=85',
		'about_band_caption'           => 'SPACE TO ARRIVE · SPACE TO BE',
		'about_values_eyebrow'         => 'Our Pillars',
		'about_value_1_title'          => 'Considered, never ostentatious.',
		'about_value_1_copy'           => 'Lasting comfort lives in quiet craftsmanship — the textures you touch and the calm you feel.',
		'about_value_2_title'          => 'Intuitively personal.',
		'about_value_2_copy'           => 'Genuine hospitality begins with listening closely and tailoring every stay to your rhythm.',
		'about_value_3_title'          => 'Time, unhurried.',
		'about_value_3_copy'           => 'We believe the rarest luxury in the modern world is a serene day with nowhere else to be.',
		'about_cta_eyebrow'            => 'We Welcome You',
		'about_cta_title'              => 'Every memorable stay begins with a note.',
		'about_cta_button'             => 'Contact Concierge',

		// Contact Page.
		'contact_banner_image'         => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=2000&q=85',
		'contact_eyebrow'              => 'Private Reservation Desk',
		'contact_title'                => 'Let us craft your stay.',
		'contact_copy'                 => 'Share your preferred dates and wishes, and our concierge team will respond personally with suite availability and curated recommendations.',
		'contact_aside_eyebrow'        => 'Direct Concierge',
		'contact_aside_title'          => 'Good journeys begin with a personal conversation.',
		'contact_aside_copy'           => 'Tell us when you hope to visit and what matters most to your time away.',
		'contact_address'              => '42 Cypress Estate, Quiet Valley',
		'contact_phone'                => '+1 (555) 234-5678',
		'contact_whatsapp'             => '',
		'contact_email'                => 'concierge@aureliahouse.com',
		'contact_hours'                => 'Check-in 3:00 PM · Check-out 12:00 PM',
		'contact_map_embed_url'        => '',
		'contact_note_label'           => 'RESERVATION POLICY',
		'contact_note_copy'            => 'This is a private enquiry only. No payment is collected online and your stay is confirmed personally by our concierge.',
		'contact_consent_text'         => 'By sending an enquiry, you agree that our concierge team may contact you regarding your stay.',
		'contact_submit_label'         => 'Send Private Enquiry',

		// Reservation Popup Modal & Thank You Page.
		'popup_auto_open'              => '1',
		'popup_delay_seconds'          => '2',
		'popup_image_url'              => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1200&q=85',
		'popup_eyebrow'                => 'Private Concierge Desk',
		'popup_title'                  => 'Reserve your private sanctuary.',
		'popup_subtitle'               => 'Share your preferred dates and suite wishes. Our dedicated host will respond personally with bespoke availability and seasonal privileges.',
		'popup_privilege_note'         => 'Complimentary artisanal breakfast & 24/7 personal concierge included',
		'popup_submit_label'           => 'Request Private Reservation',
		'thankyou_eyebrow'             => 'Enquiry Confirmed',
		'thankyou_title'               => 'Thank you. Your stay request is with our concierge.',
		'thankyou_message'             => 'We have received your private reservation enquiry and alerted our concierge desk. A personal host will review your dates and respond with curated suite availability shortly.',
		'thankyou_step_1'              => 'Our concierge checks bespoke suite availability and seasonal privileges for your dates.',
		'thankyou_step_2'              => 'You receive a personal reply via email with tailored rates and suite recommendations.',
		'thankyou_step_3'              => 'Once confirmed, your dedicated host arranges transfers, dining, and spa rituals.',
		'thankyou_cta_primary'         => 'Explore Our Suites',
		'thankyou_cta_secondary'       => 'Return to Sanctuary',

		// Global & Per-Page SEO Manager.
		'seo_site_url'                 => '',
		'seo_default_description'      => 'Discover five-star private suites, bespoke wellness rituals, artisanal dining, and deeply personal hospitality.',
		'seo_default_og_image'         => 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1600&q=85',
		'seo_google_verification'      => '',
		'seo_ga4_id'                   => '',
		'seo_gtm_id'                   => '',
		'seo_price_range'              => '$$$$',
		'seo_home_title'               => 'AURELIA | Five-Star Luxury Boutique Sanctuary',
		'seo_home_description'         => 'An intimate luxury estate of private suites, courtyard villas, curated spa rituals, and bespoke concierge stays.',
		'seo_home_keywords'            => 'luxury boutique hotel, private villas, five star sanctuary, bespoke retreat',
		'seo_home_og_image'            => '',
		'seo_home_robots'              => 'index, follow',
		'seo_rooms_title'              => 'Luxury Suites & Private Villas | AURELIA',
		'seo_rooms_description'        => 'Explore our private suites, heritage rooms, and secluded courtyard villas with nightly rates, facilities, and photo galleries.',
		'seo_rooms_keywords'           => 'luxury suites, private villa, boutique hotel rooms, suite rates',
		'seo_rooms_og_image'           => '',
		'seo_rooms_robots'             => 'index, follow',
		'seo_services_title'           => 'Bespoke Services, Spa & Dining Experiences | AURELIA',
		'seo_services_description'     => 'Discover terrace breakfasts, botanical spa rituals, and candlelit seasonal dining curated personally for your stay.',
		'seo_services_keywords'        => 'luxury hotel spa, fine dining hotel, boutique hotel services, wellness retreat',
		'seo_services_og_image'        => '',
		'seo_services_robots'          => 'index, follow',
		'seo_blog_title'               => 'The House Journal — Architecture, Travel & Slow Living | AURELIA',
		'seo_blog_description'         => 'Read seasonal essays, culinary notes, and architectural reflections from our luxury sanctuary.',
		'seo_blog_keywords'            => 'luxury travel journal, hotel blog, slow living, boutique architecture',
		'seo_blog_og_image'            => '',
		'seo_blog_robots'              => 'index, follow',
		'seo_about_title'              => 'Our Story & Hospitality Philosophy | AURELIA',
		'seo_about_description'        => 'Learn about our timeless architecture, craftsmanship, and deeply personal approach to luxury hospitality.',
		'seo_about_keywords'           => 'about luxury hotel, boutique hospitality philosophy, private estate story',
		'seo_about_og_image'           => '',
		'seo_about_robots'             => 'index, follow',
		'seo_contact_title'            => 'Private Concierge & Suite Reservations | AURELIA',
		'seo_contact_description'      => 'Contact our private reservation desk with your preferred arrival dates, suite choice, and bespoke stay requests.',
		'seo_contact_keywords'         => 'hotel reservations, contact concierge, luxury suite enquiry',
		'seo_contact_og_image'         => '',
		'seo_contact_robots'           => 'index, follow',
	);
}

/**
 * Private Form & SMTP Email Settings (NEVER exposed in public REST API).
 */
function hotel_cms_default_smtp_settings() {
	return array(
		'smtp_enabled'              => '1',
		'smtp_username'             => '',
		'smtp_password'             => '',
		'inquiry_recipient_email'   => '',
		'smtp_from_name'            => 'Aurelia House Concierge',
		'smtp_host'                 => 'smtp.gmail.com',
		'smtp_port'                 => '587',
		'smtp_encryption'           => 'tls',
		'inquiry_email_subject'     => 'New Private Hotel Enquiry from',
		'inquiry_success_message'   => 'Thank you. Your private enquiry has been received and our concierge will reply personally shortly.',
		'inquiry_autoreply_enabled' => '1',
		'inquiry_autoreply_subject' => 'We have received your stay enquiry',
		'inquiry_autoreply_body'    => "Dear Guest,\n\nThank you for reaching out to us. Our private concierge team has received your stay enquiry and will respond personally with suite availability and tailored details shortly.\n\nWarm regards,\nThe Concierge Desk",
	);
}

function hotel_cms_get_settings() {
	$settings = get_option( 'hotel_cms_settings', array() );
	if ( ! is_array( $settings ) ) {
		$settings = array();
	}
	$merged = array_merge( hotel_cms_default_settings(), $settings );

	if ( ! is_array( $merged['header_menu_items'] ) ) {
		$merged['header_menu_items'] = hotel_cms_default_header_menu();
	}
	if ( ! is_array( $merged['footer_col_1_links'] ) ) {
		$merged['footer_col_1_links'] = hotel_cms_default_footer_col_1_links();
	}
	if ( ! is_array( $merged['footer_col_2_links'] ) ) {
		$merged['footer_col_2_links'] = hotel_cms_default_footer_col_2_links();
	}

	return $merged;
}

function hotel_cms_get_smtp_settings() {
	$smtp = get_option( 'hotel_cms_smtp_settings', array() );
	if ( ! is_array( $smtp ) ) {
		$smtp = array();
	}
	return array_merge( hotel_cms_default_smtp_settings(), $smtp );
}

function hotel_cms_font_choices() {
	return array(
		'Cormorant Garamond',
		'Cinzel',
		'Playfair Display',
		'Bodoni Moda',
		'Plus Jakarta Sans',
		'Montserrat',
		'DM Sans',
		'Lato',
		'Georgia',
	);
}

/**
 * Register Dedicated SEO Team Role ("SEO Manager") & grant hotel_manage_seo capability
 * to Administrator, Editor, and SEO Manager so an SEO developer can manage all SEO cleanly.
 */
function hotel_cms_register_seo_role() {
	$seo_cap = 'hotel_manage_seo';

	foreach ( array( 'administrator', 'editor' ) as $role_name ) {
		$role = get_role( $role_name );
		if ( $role && ! $role->has_cap( $seo_cap ) ) {
			$role->add_cap( $seo_cap );
		}
	}

	if ( ! get_role( 'hotel_seo_manager' ) ) {
		add_role(
			'hotel_seo_manager',
			__( 'SEO Manager (Hotel Team)', 'hotel-cms' ),
			array(
				'read'                   => true,
				'upload_files'           => true,
				'edit_posts'             => true,
				'edit_others_posts'      => true,
				'edit_published_posts'   => true,
				'publish_posts'          => true,
				'edit_pages'             => true,
				'edit_others_pages'      => true,
				'edit_published_pages'   => true,
				'publish_pages'          => true,
				'hotel_manage_seo'       => true,
			)
		);
	}
}
add_action( 'init', 'hotel_cms_register_seo_role', 5 );

/**
 * Organized Page Admin Schema: Each page has clearly separated Feature Cards + Built-In Page SEO Card.
 */
function hotel_cms_setting_pages() {
	return array(
		'hotel-cms-settings' => array(
			'menu_title'  => __( 'Design Studio & Brand', 'hotel-cms' ),
			'page_title'  => __( 'Design Studio — Logos, Typography, Colors & Buttons', 'hotel-cms' ),
			'description' => __( 'Control every visual token of your luxury hotel website from one command studio: Brand Logos, Favicon, Font Families, Sizes, Weights, Spacing, Colors, and Buttons.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Brand Identity, Logos & Browser Favicon', 'hotel-cms' ),
					'fields' => array(
						'brand_name'            => array( 'label' => __( 'Brand Name (Wordmark Fallback)', 'hotel-cms' ), 'type' => 'text' ),
						'brand_subtitle'        => array( 'label' => __( 'Brand Subtitle', 'hotel-cms' ), 'type' => 'text' ),
						'site_title_suffix'     => array( 'label' => __( 'Default Browser Tab Tagline', 'hotel-cms' ), 'type' => 'text' ),
						'header_logo_url'       => array( 'label' => __( 'Header Logo Image (PNG / SVG / WebP)', 'hotel-cms' ), 'type' => 'image', 'preview_bg' => 'checker' ),
						'header_logo_height'    => array( 'label' => __( 'Header Logo Height', 'hotel-cms' ), 'type' => 'range', 'min' => 22, 'max' => 90, 'step' => 1, 'unit' => 'px' ),
						'header_logo_show_text' => array( 'label' => __( 'Show Brand Text With Header Logo', 'hotel-cms' ), 'type' => 'checkbox' ),
						'footer_logo_url'       => array( 'label' => __( 'Footer Logo Image (Light / Gold PNG or SVG)', 'hotel-cms' ), 'type' => 'image', 'preview_bg' => 'dark' ),
						'footer_logo_height'    => array( 'label' => __( 'Footer Logo Height', 'hotel-cms' ), 'type' => 'range', 'min' => 24, 'max' => 110, 'step' => 1, 'unit' => 'px' ),
						'site_favicon_url'      => array( 'label' => __( 'Browser Tab Favicon (Square PNG / ICO)', 'hotel-cms' ), 'type' => 'image', 'preview_bg' => 'checker' ),
					),
				),
				array(
					'title'  => __( '2. Complete Typography System (Fonts, Sizes, Weights & Spacing)', 'hotel-cms' ),
					'fields' => array(
						'display_font'           => array( 'label' => __( 'Brand / Logo Display Font', 'hotel-cms' ), 'type' => 'font' ),
						'heading_font'           => array( 'label' => __( 'Headings & Editorial Font (Serif)', 'hotel-cms' ), 'type' => 'font' ),
						'body_font'              => array( 'label' => __( 'Body & Interface Font (Sans)', 'hotel-cms' ), 'type' => 'font' ),
						'heading_font_weight'    => array(
							'label'   => __( 'Heading Font Weight', 'hotel-cms' ),
							'type'    => 'select',
							'options' => array(
								'300' => '300 — Ultra Light (Editorial)',
								'400' => '400 — Regular (Classic Luxury)',
								'500' => '500 — Medium (Refined)',
								'600' => '600 — Semi-Bold (Bold Luxury)',
								'700' => '700 — Bold',
							),
						),
						'brand_wordmark_size'    => array( 'label' => __( 'Header Text Wordmark Size', 'hotel-cms' ), 'type' => 'range', 'min' => 18, 'max' => 42, 'step' => 1, 'unit' => 'px' ),
						'hero_title_size'        => array( 'label' => __( 'Home Hero Headline Max Size (H1)', 'hotel-cms' ), 'type' => 'range', 'min' => 60, 'max' => 160, 'step' => 2, 'unit' => 'px' ),
						'page_title_size'        => array( 'label' => __( 'Inner Page Banner Headline Max Size', 'hotel-cms' ), 'type' => 'range', 'min' => 44, 'max' => 110, 'step' => 2, 'unit' => 'px' ),
						'section_heading_size'   => array( 'label' => __( 'Section Heading Max Size (H2)', 'hotel-cms' ), 'type' => 'range', 'min' => 34, 'max' => 84, 'step' => 2, 'unit' => 'px' ),
						'body_font_size'         => array( 'label' => __( 'Body Text Base Size', 'hotel-cms' ), 'type' => 'range', 'min' => 13, 'max' => 20, 'step' => 0.5, 'unit' => 'px' ),
						'body_line_height'       => array( 'label' => __( 'Body Line Height', 'hotel-cms' ), 'type' => 'range', 'min' => 1.3, 'max' => 2.2, 'step' => 0.05, 'unit' => '' ),
						'eyebrow_size'           => array( 'label' => __( 'Eyebrow / Small Tag Size', 'hotel-cms' ), 'type' => 'range', 'min' => 9, 'max' => 15, 'step' => 0.5, 'unit' => 'px' ),
						'heading_letter_spacing' => array( 'label' => __( 'Heading Letter Spacing', 'hotel-cms' ), 'type' => 'range', 'min' => -0.04, 'max' => 0.1, 'step' => 0.005, 'unit' => 'em' ),
						'nav_letter_spacing'     => array( 'label' => __( 'Navigation & Button Tracking', 'hotel-cms' ), 'type' => 'range', 'min' => 0.04, 'max' => 0.32, 'step' => 0.01, 'unit' => 'em' ),
					),
				),
				array(
					'title'  => __( '3. Global Site & Section Background Colors', 'hotel-cms' ),
					'fields' => array(
						'paper_color'   => array( 'label' => __( 'Main Page Background Color', 'hotel-cms' ), 'type' => 'color' ),
						'surface_color' => array( 'label' => __( 'Cards & Elevated Panel Background', 'hotel-cms' ), 'type' => 'color' ),
						'ink_color'     => array( 'label' => __( 'Primary Heading & Text Color', 'hotel-cms' ), 'type' => 'color' ),
						'muted_color'   => array( 'label' => __( 'Secondary / Paragraph Text Color', 'hotel-cms' ), 'type' => 'color' ),
						'accent_color'  => array( 'label' => __( 'Primary Luxury Gold / Accent Color', 'hotel-cms' ), 'type' => 'color' ),
						'dark_color'    => array( 'label' => __( 'Dark Luxury Band & Hero Tone Color', 'hotel-cms' ), 'type' => 'color' ),
					),
				),
				array(
					'title'  => __( '4. Buttons & Corner Radius Styling', 'hotel-cms' ),
					'fields' => array(
						'button_bg_color'        => array( 'label' => __( 'Primary Dark Button Background', 'hotel-cms' ), 'type' => 'color' ),
						'button_text_color'      => array( 'label' => __( 'Primary Dark Button Text Color', 'hotel-cms' ), 'type' => 'color' ),
						'button_gold_bg_color'   => array( 'label' => __( 'Gold / Accent Button Background', 'hotel-cms' ), 'type' => 'color' ),
						'button_gold_text_color' => array( 'label' => __( 'Gold / Accent Button Text Color', 'hotel-cms' ), 'type' => 'color' ),
						'button_radius'          => array( 'label' => __( 'Button Corner Style (0px Sharp → 32px Pill)', 'hotel-cms' ), 'type' => 'range', 'min' => 0, 'max' => 32, 'step' => 1, 'unit' => 'px' ),
					),
				),
				array(
					'title'  => __( '5. Header & Footer Quick Colors', 'hotel-cms' ),
					'fields' => array(
						'header_topbar_bg_color'   => array( 'label' => __( 'Header Top Strip Background', 'hotel-cms' ), 'type' => 'color' ),
						'header_topbar_text_color' => array( 'label' => __( 'Header Top Strip Text Color', 'hotel-cms' ), 'type' => 'color' ),
						'header_bg_color'          => array( 'label' => __( 'Header Main Background Color', 'hotel-cms' ), 'type' => 'color' ),
						'header_text_color'        => array( 'label' => __( 'Header Text & Links Color', 'hotel-cms' ), 'type' => 'color' ),
						'footer_bg_color'          => array( 'label' => __( 'Footer Background Color', 'hotel-cms' ), 'type' => 'color' ),
						'footer_text_color'        => array( 'label' => __( 'Footer Text & Links Color', 'hotel-cms' ), 'type' => 'color' ),
						'footer_accent_color'      => array( 'label' => __( 'Footer Headings & Accent Color', 'hotel-cms' ), 'type' => 'color' ),
					),
				),
			),
		),
		'hotel-cms-header' => array(
			'menu_title'  => __( 'Header, Logo & Menu', 'hotel-cms' ),
			'page_title'  => __( 'Header Logo, Styling & Dynamic Menu Builder', 'hotel-cms' ),
			'description' => __( 'Upload your Header Logo, adjust logo height & menu font size, customize top strip, button & header colors individually, and add/remove/reorder Header Menu pages.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Header Logo & Brand Wordmark', 'hotel-cms' ),
					'fields' => array(
						'header_logo_url'       => array( 'label' => __( 'Header Logo Image (PNG / SVG / WebP)', 'hotel-cms' ), 'type' => 'image', 'preview_bg' => 'checker' ),
						'header_logo_height'    => array( 'label' => __( 'Header Logo Height', 'hotel-cms' ), 'type' => 'range', 'min' => 22, 'max' => 90, 'step' => 1, 'unit' => 'px' ),
						'header_logo_show_text' => array( 'label' => __( 'Show Brand Text With Uploaded Logo', 'hotel-cms' ), 'type' => 'checkbox' ),
						'brand_name'            => array( 'label' => __( 'Header Brand Name (Text Wordmark)', 'hotel-cms' ), 'type' => 'text' ),
						'brand_subtitle'        => array( 'label' => __( 'Header Brand Subtitle', 'hotel-cms' ), 'type' => 'text' ),
						'brand_wordmark_size'   => array( 'label' => __( 'Text Wordmark Font Size', 'hotel-cms' ), 'type' => 'range', 'min' => 18, 'max' => 42, 'step' => 1, 'unit' => 'px' ),
					),
				),
				array(
					'title'  => __( '2. Header Navigation Menu (Add / Remove / Reorder Pages)', 'hotel-cms' ),
					'fields' => array(
						'header_menu_items' => array( 'label' => __( 'Header Menu Links', 'hotel-cms' ), 'type' => 'menu_builder', 'has_position' => true ),
					),
				),
				array(
					'title'  => __( '3. Top Concierge Strip & Reserve Button Content', 'hotel-cms' ),
					'fields' => array(
						'header_topbar_text'       => array( 'label' => __( 'Top Concierge Strip Text', 'hotel-cms' ), 'type' => 'text' ),
						'header_availability_text' => array( 'label' => __( 'Right-Side Availability Status', 'hotel-cms' ), 'type' => 'text' ),
						'header_cta_label'         => array( 'label' => __( 'Header Button Text', 'hotel-cms' ), 'type' => 'text' ),
						'header_cta_url'           => array( 'label' => __( 'Header Button Link (e.g. /contact)', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '4. Header Individual Colors & Typography Sizes', 'hotel-cms' ),
					'fields' => array(
						'header_topbar_bg_color'   => array( 'label' => __( 'Top Strip Background Color', 'hotel-cms' ), 'type' => 'color' ),
						'header_topbar_text_color' => array( 'label' => __( 'Top Strip Text Color', 'hotel-cms' ), 'type' => 'color' ),
						'header_bg_color'          => array( 'label' => __( 'Header Bar Background Color', 'hotel-cms' ), 'type' => 'color' ),
						'header_text_color'        => array( 'label' => __( 'Header Links & Text Color', 'hotel-cms' ), 'type' => 'color' ),
						'header_nav_font_size'     => array( 'label' => __( 'Header Menu Font Size', 'hotel-cms' ), 'type' => 'range', 'min' => 9, 'max' => 16, 'step' => 0.5, 'unit' => 'px' ),
						'header_cta_bg_color'      => array( 'label' => __( 'Reserve Button Background Color', 'hotel-cms' ), 'type' => 'color' ),
						'header_cta_text_color'    => array( 'label' => __( 'Reserve Button Text Color', 'hotel-cms' ), 'type' => 'color' ),
					),
				),
				array(
					'title'  => __( '5. Luxury Reservation Popup Modal (Reserve Button & Auto-Open on Load)', 'hotel-cms' ),
					'fields' => array(
						'popup_auto_open'      => array( 'label' => __( 'Auto-Open Popup When Website Loads', 'hotel-cms' ), 'type' => 'checkbox' ),
						'popup_delay_seconds'  => array( 'label' => __( 'Auto-Open Delay After Page Load', 'hotel-cms' ), 'type' => 'range', 'min' => 0, 'max' => 15, 'step' => 1, 'unit' => 's' ),
						'popup_image_url'      => array( 'label' => __( 'Popup Left Luxury Photograph', 'hotel-cms' ), 'type' => 'image' ),
						'popup_eyebrow'        => array( 'label' => __( 'Popup Eyebrow Label', 'hotel-cms' ), 'type' => 'text' ),
						'popup_title'          => array( 'label' => __( 'Popup Main Headline', 'hotel-cms' ), 'type' => 'text' ),
						'popup_subtitle'       => array( 'label' => __( 'Popup Description Text', 'hotel-cms' ), 'type' => 'textarea' ),
						'popup_privilege_note' => array( 'label' => __( 'Popup Luxury Privilege Line', 'hotel-cms' ), 'type' => 'text' ),
						'popup_submit_label'   => array( 'label' => __( 'Popup Submit Button Text', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
			),
		),
		'hotel-cms-footer' => array(
			'menu_title'  => __( 'Footer, Logo & Menus', 'hotel-cms' ),
			'page_title'  => __( 'Footer Logo, Styling & Title-Wise Menu Builders', 'hotel-cms' ),
			'description' => __( 'Upload a dedicated Footer Logo, customize Footer colors & font sizes, and manage title-wise Footer Menu Columns, invitation banner, concierge details, and copyright.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Footer Logo, Brand Tagline & Invitation Banner', 'hotel-cms' ),
					'fields' => array(
						'footer_logo_url'     => array( 'label' => __( 'Footer Logo Image (White / Gold PNG or SVG)', 'hotel-cms' ), 'type' => 'image', 'preview_bg' => 'dark' ),
						'footer_logo_height'  => array( 'label' => __( 'Footer Logo Height', 'hotel-cms' ), 'type' => 'range', 'min' => 24, 'max' => 110, 'step' => 1, 'unit' => 'px' ),
						'footer_tagline'      => array( 'label' => __( 'Footer Brand Tagline', 'hotel-cms' ), 'type' => 'textarea' ),
						'footer_booking_note' => array( 'label' => __( 'Reservation Policy Note', 'hotel-cms' ), 'type' => 'textarea' ),
						'footer_cta_eyebrow'  => array( 'label' => __( 'Invitation Banner Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'footer_cta_title'    => array( 'label' => __( 'Invitation Banner Heading', 'hotel-cms' ), 'type' => 'text' ),
						'footer_cta_button'   => array( 'label' => __( 'Invitation Button Text', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '2. Footer Menu Column 1 (Title & Links)', 'hotel-cms' ),
					'fields' => array(
						'footer_explore_label' => array( 'label' => __( 'Column 1 Heading Title', 'hotel-cms' ), 'type' => 'text' ),
						'footer_col_1_links'   => array( 'label' => __( 'Column 1 Menu Links', 'hotel-cms' ), 'type' => 'menu_builder', 'has_position' => false ),
					),
				),
				array(
					'title'  => __( '3. Footer Menu Column 2 (Title, Live Suites & Custom Links)', 'hotel-cms' ),
					'fields' => array(
						'footer_rooms_label'      => array( 'label' => __( 'Column 2 Heading Title', 'hotel-cms' ), 'type' => 'text' ),
						'footer_col_2_auto_rooms' => array( 'label' => __( 'Auto-list Published Hotel Suites in Column 2', 'hotel-cms' ), 'type' => 'checkbox' ),
						'footer_col_2_links'      => array( 'label' => __( 'Column 2 Additional / Custom Menu Links', 'hotel-cms' ), 'type' => 'menu_builder', 'has_position' => false ),
					),
				),
				array(
					'title'  => __( '4. Footer Column 3 — Concierge Contact, Social & Copyright', 'hotel-cms' ),
					'fields' => array(
						'footer_contact_label'  => array( 'label' => __( 'Column 3 Heading Title', 'hotel-cms' ), 'type' => 'text' ),
						'footer_address'        => array( 'label' => __( 'Footer Address', 'hotel-cms' ), 'type' => 'text' ),
						'footer_phone'          => array( 'label' => __( 'Footer Phone Number', 'hotel-cms' ), 'type' => 'text' ),
						'footer_email'          => array( 'label' => __( 'Footer Email Address', 'hotel-cms' ), 'type' => 'email' ),
						'footer_hours'          => array( 'label' => __( 'Check-in / Check-out Hours', 'hotel-cms' ), 'type' => 'text' ),
						'footer_instagram_url'  => array( 'label' => __( 'Instagram Link (optional)', 'hotel-cms' ), 'type' => 'url' ),
						'footer_facebook_url'   => array( 'label' => __( 'Facebook Link (optional)', 'hotel-cms' ), 'type' => 'url' ),
						'footer_pinterest_url'  => array( 'label' => __( 'Pinterest Link (optional)', 'hotel-cms' ), 'type' => 'url' ),
						'footer_copyright_name' => array( 'label' => __( 'Copyright Name', 'hotel-cms' ), 'type' => 'text' ),
						'footer_bottom_middle'  => array( 'label' => __( 'Bottom Bar Center Text', 'hotel-cms' ), 'type' => 'text' ),
						'footer_bottom_right'   => array( 'label' => __( 'Bottom Bar Right Text', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '5. Footer Individual Colors & Typography Sizes', 'hotel-cms' ),
					'fields' => array(
						'footer_bg_color'     => array( 'label' => __( 'Footer Background Color', 'hotel-cms' ), 'type' => 'color' ),
						'footer_text_color'   => array( 'label' => __( 'Footer Body & Link Color', 'hotel-cms' ), 'type' => 'color' ),
						'footer_accent_color' => array( 'label' => __( 'Footer Headings & Gold Accent Color', 'hotel-cms' ), 'type' => 'color' ),
						'footer_heading_size' => array( 'label' => __( 'Footer Column Title Font Size', 'hotel-cms' ), 'type' => 'range', 'min' => 9, 'max' => 18, 'step' => 0.5, 'unit' => 'px' ),
						'footer_link_size'    => array( 'label' => __( 'Footer Links & Text Font Size', 'hotel-cms' ), 'type' => 'range', 'min' => 12, 'max' => 18, 'step' => 0.5, 'unit' => 'px' ),
					),
				),
			),
		),
		'hotel-cms-home' => array(
			'menu_title'  => __( 'Home Page', 'hotel-cms' ),
			'page_title'  => __( 'Home Page — All Sections & Page SEO', 'hotel-cms' ),
			'description' => __( 'Edit every Home section cleanly separated by feature card, including Hero Video, Interactive Booking Bar, Stats, Suites, Services, Journal, Gallery, FAQ, Closing CTA, and Home SEO.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Hero Banner & Ambient Video', 'hotel-cms' ),
					'fields' => array(
						'hero_video_url'          => array( 'label' => __( 'Hero Background Video (MP4)', 'hotel-cms' ), 'type' => 'video' ),
						'hero_image_url'          => array( 'label' => __( 'Hero Fallback / Poster Image', 'hotel-cms' ), 'type' => 'image' ),
						'home_eyebrow'            => array( 'label' => __( 'Hero Small Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_line_one'           => array( 'label' => __( 'Hero Headline — Line 1', 'hotel-cms' ), 'type' => 'text' ),
						'home_line_two'           => array( 'label' => __( 'Hero Headline — Line 2', 'hotel-cms' ), 'type' => 'text' ),
						'home_line_three'         => array( 'label' => __( 'Hero Headline — Line 3', 'hotel-cms' ), 'type' => 'text' ),
						'home_accent_word'        => array( 'label' => __( 'Hero Italic Gold Word', 'hotel-cms' ), 'type' => 'text' ),
						'home_description'        => array( 'label' => __( 'Hero Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'home_hero_cta'           => array( 'label' => __( 'Hero Primary Button', 'hotel-cms' ), 'type' => 'text' ),
						'home_hero_secondary_cta' => array( 'label' => __( 'Hero Secondary Button', 'hotel-cms' ), 'type' => 'text' ),
						'home_hero_side_note'     => array( 'label' => __( 'Hero Side Vertical Note', 'hotel-cms' ), 'type' => 'text' ),
						'home_hero_caption_right' => array( 'label' => __( 'Hero Bottom Right Caption', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '2. Floating Interactive Booking Bar', 'hotel-cms' ),
					'fields' => array(
						'home_bar_eyebrow'      => array( 'label' => __( 'Booking Bar Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_bar_subtitle'     => array( 'label' => __( 'Booking Bar Subtitle', 'hotel-cms' ), 'type' => 'text' ),
						'home_bar_step_1_label' => array( 'label' => __( 'Arrival Label', 'hotel-cms' ), 'type' => 'text' ),
						'home_bar_step_1_value' => array( 'label' => __( 'Arrival Placeholder', 'hotel-cms' ), 'type' => 'text' ),
						'home_bar_step_2_label' => array( 'label' => __( 'Departure Label', 'hotel-cms' ), 'type' => 'text' ),
						'home_bar_step_2_value' => array( 'label' => __( 'Departure Placeholder', 'hotel-cms' ), 'type' => 'text' ),
						'home_bar_cta'          => array( 'label' => __( 'Booking Bar Button', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '3. Sanctuary Introduction & Highlight Stats', 'hotel-cms' ),
					'fields' => array(
						'home_intro_eyebrow'    => array( 'label' => __( 'Intro Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_intro_index'      => array( 'label' => __( 'Intro Index Badge', 'hotel-cms' ), 'type' => 'text' ),
						'home_intro_title'      => array( 'label' => __( 'Intro Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_intro_copy'       => array( 'label' => __( 'Intro Text', 'hotel-cms' ), 'type' => 'textarea' ),
						'home_intro_cta'        => array( 'label' => __( 'Intro Link Text', 'hotel-cms' ), 'type' => 'text' ),
						'home_intro_image_note' => array( 'label' => __( 'Intro Vertical Caption', 'hotel-cms' ), 'type' => 'text' ),
						'intro_image_url'       => array( 'label' => __( 'Intro Photograph', 'hotel-cms' ), 'type' => 'image' ),
						'home_stat_1_value'     => array( 'label' => __( 'Stat 1 Number', 'hotel-cms' ), 'type' => 'text' ),
						'home_stat_1_label'     => array( 'label' => __( 'Stat 1 Label', 'hotel-cms' ), 'type' => 'text' ),
						'home_stat_2_value'     => array( 'label' => __( 'Stat 2 Number', 'hotel-cms' ), 'type' => 'text' ),
						'home_stat_2_label'     => array( 'label' => __( 'Stat 2 Label', 'hotel-cms' ), 'type' => 'text' ),
						'home_stat_3_value'     => array( 'label' => __( 'Stat 3 Number', 'hotel-cms' ), 'type' => 'text' ),
						'home_stat_3_label'     => array( 'label' => __( 'Stat 3 Label', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '4. Suites, Services & Philosophy Sections', 'hotel-cms' ),
					'fields' => array(
						'home_rooms_eyebrow'       => array( 'label' => __( 'Suites Section Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_rooms_title'         => array( 'label' => __( 'Suites Section Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_rooms_cta'           => array( 'label' => __( 'Suites Section Link', 'hotel-cms' ), 'type' => 'text' ),
						'home_experiences_eyebrow' => array( 'label' => __( 'Services Section Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_experiences_title'   => array( 'label' => __( 'Services Section Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_experiences_cta'     => array( 'label' => __( 'Services Section Link', 'hotel-cms' ), 'type' => 'text' ),
						'home_promises_eyebrow'    => array( 'label' => __( 'Philosophy Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_promises_title'      => array( 'label' => __( 'Philosophy Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_promises_cta'        => array( 'label' => __( 'Philosophy Link', 'hotel-cms' ), 'type' => 'text' ),
						'home_promise_one_label'   => array( 'label' => __( 'Philosophy 1 Label', 'hotel-cms' ), 'type' => 'text' ),
						'home_promise_one_title'   => array( 'label' => __( 'Philosophy 1 Title', 'hotel-cms' ), 'type' => 'text' ),
						'home_promise_one_copy'    => array( 'label' => __( 'Philosophy 1 Copy', 'hotel-cms' ), 'type' => 'textarea' ),
						'home_promise_two_label'   => array( 'label' => __( 'Philosophy 2 Label', 'hotel-cms' ), 'type' => 'text' ),
						'home_promise_two_title'   => array( 'label' => __( 'Philosophy 2 Title', 'hotel-cms' ), 'type' => 'text' ),
						'home_promise_two_copy'    => array( 'label' => __( 'Philosophy 2 Copy', 'hotel-cms' ), 'type' => 'textarea' ),
						'home_promise_three_label' => array( 'label' => __( 'Philosophy 3 Label', 'hotel-cms' ), 'type' => 'text' ),
						'home_promise_three_title' => array( 'label' => __( 'Philosophy 3 Title', 'hotel-cms' ), 'type' => 'text' ),
						'home_promise_three_copy'  => array( 'label' => __( 'Philosophy 3 Copy', 'hotel-cms' ), 'type' => 'textarea' ),
					),
				),
				array(
					'title'  => __( '5. Slow Luxury Feature, Host Quote & Journal Preview', 'hotel-cms' ),
					'fields' => array(
						'home_journal_eyebrow'       => array( 'label' => __( 'Slow Luxury Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_journal_title'         => array( 'label' => __( 'Slow Luxury Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_journal_copy'          => array( 'label' => __( 'Slow Luxury Copy', 'hotel-cms' ), 'type' => 'textarea' ),
						'home_journal_cta'           => array( 'label' => __( 'Slow Luxury Link', 'hotel-cms' ), 'type' => 'text' ),
						'home_journal_image_caption' => array( 'label' => __( 'Slow Luxury Image Caption', 'hotel-cms' ), 'type' => 'text' ),
						'journal_image_url'          => array( 'label' => __( 'Slow Luxury Photograph', 'hotel-cms' ), 'type' => 'image' ),
						'home_host_eyebrow'          => array( 'label' => __( 'Host Quote Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_host_note'             => array( 'label' => __( 'Host Quote Text', 'hotel-cms' ), 'type' => 'textarea' ),
						'home_host_signature'        => array( 'label' => __( 'Host Quote Signature', 'hotel-cms' ), 'type' => 'text' ),
						'home_blog_eyebrow'          => array( 'label' => __( 'Journal Preview Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_blog_title'            => array( 'label' => __( 'Journal Preview Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_blog_cta'              => array( 'label' => __( 'Journal Preview Link', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '6. Visual Gallery, FAQ & Closing CTA', 'hotel-cms' ),
					'fields' => array(
						'home_gallery_eyebrow'  => array( 'label' => __( 'Gallery Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_gallery_title'    => array( 'label' => __( 'Gallery Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_gallery_index'    => array( 'label' => __( 'Gallery Right Index', 'hotel-cms' ), 'type' => 'text' ),
						'gallery_image_1'       => array( 'label' => __( 'Gallery Image 1', 'hotel-cms' ), 'type' => 'image' ),
						'gallery_image_2'       => array( 'label' => __( 'Gallery Image 2', 'hotel-cms' ), 'type' => 'image' ),
						'gallery_image_3'       => array( 'label' => __( 'Gallery Image 3', 'hotel-cms' ), 'type' => 'image' ),
						'gallery_image_4'       => array( 'label' => __( 'Gallery Image 4', 'hotel-cms' ), 'type' => 'image' ),
						'home_faq_eyebrow'      => array( 'label' => __( 'FAQ Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_faq_title'        => array( 'label' => __( 'FAQ Heading', 'hotel-cms' ), 'type' => 'text' ),
						'home_faq_copy'         => array( 'label' => __( 'FAQ Intro Copy', 'hotel-cms' ), 'type' => 'textarea' ),
						'home_faq_cta'          => array( 'label' => __( 'FAQ Link Text', 'hotel-cms' ), 'type' => 'text' ),
						'home_closing_eyebrow'  => array( 'label' => __( 'Closing CTA Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'home_closing_line_one' => array( 'label' => __( 'Closing CTA Line 1', 'hotel-cms' ), 'type' => 'text' ),
						'home_closing_line_two' => array( 'label' => __( 'Closing CTA Line 2 (Italic)', 'hotel-cms' ), 'type' => 'text' ),
						'home_closing_cta'      => array( 'label' => __( 'Closing CTA Button', 'hotel-cms' ), 'type' => 'text' ),
						'closing_image_url'     => array( 'label' => __( 'Closing CTA Background Image', 'hotel-cms' ), 'type' => 'image' ),
					),
				),
				array(
					'title'  => __( '7. Home Page SEO (Meta Tags & Search Snippet)', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_home_title'       => array( 'label' => __( 'Home — SEO Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_home_description' => array( 'label' => __( 'Home — SEO Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_home_keywords'    => array( 'label' => __( 'Home — Focus Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_home_og_image'    => array( 'label' => __( 'Home — Social Share (OG) Image', 'hotel-cms' ), 'type' => 'image' ),
						'seo_home_robots'      => array( 'label' => __( 'Home — Robots Indexing', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
			),
		),
		'hotel-cms-rooms' => array(
			'menu_title'  => __( 'Rooms Page', 'hotel-cms' ),
			'page_title'  => __( 'Rooms & Suite Details Page — Sections & SEO', 'hotel-cms' ),
			'description' => __( 'Edit Rooms banner, collection headings, suite gallery/facilities headings, and Rooms Page SEO. Edit individual suites, prices & photos under "Hotel Rooms".', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Rooms Page Hero Banner', 'hotel-cms' ),
					'fields' => array(
						'rooms_banner_eyebrow' => array( 'label' => __( 'Banner Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'rooms_banner_title'   => array( 'label' => __( 'Banner Heading', 'hotel-cms' ), 'type' => 'text' ),
						'rooms_banner_copy'    => array( 'label' => __( 'Banner Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'rooms_banner_image'   => array( 'label' => __( 'Banner Image', 'hotel-cms' ), 'type' => 'image' ),
					),
				),
				array(
					'title'  => __( '2. Collection & Suite Detail Labels', 'hotel-cms' ),
					'fields' => array(
						'rooms_collection_eyebrow'     => array( 'label' => __( 'Collection Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'rooms_collection_title'       => array( 'label' => __( 'Collection Heading', 'hotel-cms' ), 'type' => 'text' ),
						'rooms_filter_all_label'       => array( 'label' => __( '"All Suites" Filter Label', 'hotel-cms' ), 'type' => 'text' ),
						'rooms_collection_note'        => array( 'label' => __( 'Bottom Rates Note', 'hotel-cms' ), 'type' => 'textarea' ),
						'room_detail_eyebrow'          => array( 'label' => __( 'Suite Detail Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'room_detail_cta'              => array( 'label' => __( 'Suite Detail Enquiry Button', 'hotel-cms' ), 'type' => 'text' ),
						'room_detail_rates_value'      => array( 'label' => __( 'Default Rates Text (when price empty)', 'hotel-cms' ), 'type' => 'text' ),
						'room_detail_features_eyebrow' => array( 'label' => __( 'Suite Facilities Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'room_detail_features_title'   => array( 'label' => __( 'Suite Facilities Heading', 'hotel-cms' ), 'type' => 'text' ),
						'room_detail_gallery_eyebrow'  => array( 'label' => __( 'Suite Gallery Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'room_detail_gallery_title'    => array( 'label' => __( 'Suite Gallery Heading', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '3. Rooms Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_rooms_title'       => array( 'label' => __( 'Rooms — SEO Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_rooms_description' => array( 'label' => __( 'Rooms — SEO Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_rooms_keywords'    => array( 'label' => __( 'Rooms — Focus Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_rooms_og_image'    => array( 'label' => __( 'Rooms — Social Share (OG) Image', 'hotel-cms' ), 'type' => 'image' ),
						'seo_rooms_robots'      => array( 'label' => __( 'Rooms — Robots Indexing', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
			),
		),
		'hotel-cms-services' => array(
			'menu_title'  => __( 'Services Page', 'hotel-cms' ),
			'page_title'  => __( 'Services & Experiences Page — Sections & SEO', 'hotel-cms' ),
			'description' => __( 'Edit Services hero banner, intro, card defaults, closing invitation, and Services Page SEO.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Services Hero Banner', 'hotel-cms' ),
					'fields' => array(
						'experiences_banner_eyebrow' => array( 'label' => __( 'Banner Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'experiences_banner_title'   => array( 'label' => __( 'Banner Heading', 'hotel-cms' ), 'type' => 'text' ),
						'experiences_banner_copy'    => array( 'label' => __( 'Banner Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'experiences_banner_image'   => array( 'label' => __( 'Banner Image', 'hotel-cms' ), 'type' => 'image' ),
					),
				),
				array(
					'title'  => __( '2. Introduction, Card Defaults & Closing CTA', 'hotel-cms' ),
					'fields' => array(
						'experiences_intro_eyebrow' => array( 'label' => __( 'Intro Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'experiences_intro_copy'    => array( 'label' => __( 'Intro Text', 'hotel-cms' ), 'type' => 'textarea' ),
						'experiences_card_eyebrow'  => array( 'label' => __( 'Default Service Card Tag', 'hotel-cms' ), 'type' => 'text' ),
						'experiences_card_note'     => array( 'label' => __( 'Service Card CTA Text', 'hotel-cms' ), 'type' => 'text' ),
						'experiences_cta_eyebrow'   => array( 'label' => __( 'Closing CTA Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'experiences_cta_title'     => array( 'label' => __( 'Closing CTA Heading', 'hotel-cms' ), 'type' => 'text' ),
						'experiences_cta_button'    => array( 'label' => __( 'Closing CTA Button', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '3. Services Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_services_title'       => array( 'label' => __( 'Services — SEO Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_services_description' => array( 'label' => __( 'Services — SEO Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_services_keywords'    => array( 'label' => __( 'Services — Focus Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_services_og_image'    => array( 'label' => __( 'Services — Social Share (OG) Image', 'hotel-cms' ), 'type' => 'image' ),
						'seo_services_robots'      => array( 'label' => __( 'Services — Robots Indexing', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
			),
		),
		'hotel-cms-blog' => array(
			'menu_title'  => __( 'Blog Page', 'hotel-cms' ),
			'page_title'  => __( 'Blog / Journal Page — Sections & SEO', 'hotel-cms' ),
			'description' => __( 'Edit the Journal banner, labels, closing CTA, and Blog Page SEO. Publish & optimize individual articles under WordPress → Posts.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Blog Banner & Labels', 'hotel-cms' ),
					'fields' => array(
						'blog_banner_eyebrow'  => array( 'label' => __( 'Banner Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'blog_banner_title'    => array( 'label' => __( 'Banner Heading', 'hotel-cms' ), 'type' => 'text' ),
						'blog_banner_copy'     => array( 'label' => __( 'Banner Intro', 'hotel-cms' ), 'type' => 'textarea' ),
						'blog_banner_image'    => array( 'label' => __( 'Banner Image', 'hotel-cms' ), 'type' => 'image' ),
						'blog_featured_label'  => array( 'label' => __( 'Featured Story Badge', 'hotel-cms' ), 'type' => 'text' ),
						'blog_all_label'       => array( 'label' => __( '"All Stories" Filter Label', 'hotel-cms' ), 'type' => 'text' ),
						'blog_read_more_label' => array( 'label' => __( 'Read Article Link Text', 'hotel-cms' ), 'type' => 'text' ),
						'blog_cta_eyebrow'     => array( 'label' => __( 'Closing CTA Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'blog_cta_title'       => array( 'label' => __( 'Closing CTA Heading', 'hotel-cms' ), 'type' => 'text' ),
						'blog_cta_button'      => array( 'label' => __( 'Closing CTA Button', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '2. Blog Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_blog_title'       => array( 'label' => __( 'Blog — SEO Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_blog_description' => array( 'label' => __( 'Blog — SEO Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_blog_keywords'    => array( 'label' => __( 'Blog — Focus Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_blog_og_image'    => array( 'label' => __( 'Blog — Social Share (OG) Image', 'hotel-cms' ), 'type' => 'image' ),
						'seo_blog_robots'      => array( 'label' => __( 'Blog — Robots Indexing', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
			),
		),
		'hotel-cms-about' => array(
			'menu_title'  => __( 'About Page', 'hotel-cms' ),
			'page_title'  => __( 'About / Our Story Page — Sections & SEO', 'hotel-cms' ),
			'description' => __( 'Edit the About banner, story narrative, full-width image band, 3 core pillars, closing CTA, and About Page SEO.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. About Hero Banner', 'hotel-cms' ),
					'fields' => array(
						'about_banner_eyebrow' => array( 'label' => __( 'Banner Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'about_banner_title'   => array( 'label' => __( 'Banner Heading', 'hotel-cms' ), 'type' => 'text' ),
						'about_banner_image'   => array( 'label' => __( 'Banner Image', 'hotel-cms' ), 'type' => 'image' ),
					),
				),
				array(
					'title'  => __( '2. Story Narrative & Editorial Band', 'hotel-cms' ),
					'fields' => array(
						'about_story_eyebrow'        => array( 'label' => __( 'Story Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'about_story_tag'            => array( 'label' => __( 'Story Side Tag', 'hotel-cms' ), 'type' => 'text' ),
						'about_story_heading'        => array( 'label' => __( 'Story Heading', 'hotel-cms' ), 'type' => 'text' ),
						'about_story_copy'           => array( 'label' => __( 'Primary Paragraph', 'hotel-cms' ), 'type' => 'textarea' ),
						'about_story_secondary_copy' => array( 'label' => __( 'Secondary Paragraph', 'hotel-cms' ), 'type' => 'textarea' ),
						'about_band_image'           => array( 'label' => __( 'Full-Width Image', 'hotel-cms' ), 'type' => 'image' ),
						'about_band_caption'         => array( 'label' => __( 'Image Caption', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '3. Three Core Pillars & Closing CTA', 'hotel-cms' ),
					'fields' => array(
						'about_values_eyebrow' => array( 'label' => __( 'Pillars Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'about_value_1_title'  => array( 'label' => __( 'Pillar 1 Title', 'hotel-cms' ), 'type' => 'text' ),
						'about_value_1_copy'   => array( 'label' => __( 'Pillar 1 Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'about_value_2_title'  => array( 'label' => __( 'Pillar 2 Title', 'hotel-cms' ), 'type' => 'text' ),
						'about_value_2_copy'   => array( 'label' => __( 'Pillar 2 Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'about_value_3_title'  => array( 'label' => __( 'Pillar 3 Title', 'hotel-cms' ), 'type' => 'text' ),
						'about_value_3_copy'   => array( 'label' => __( 'Pillar 3 Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'about_cta_eyebrow'    => array( 'label' => __( 'Closing CTA Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'about_cta_title'      => array( 'label' => __( 'Closing CTA Heading', 'hotel-cms' ), 'type' => 'text' ),
						'about_cta_button'     => array( 'label' => __( 'Closing CTA Button', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '4. About Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_about_title'       => array( 'label' => __( 'About — SEO Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_about_description' => array( 'label' => __( 'About — SEO Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_about_keywords'    => array( 'label' => __( 'About — Focus Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_about_og_image'    => array( 'label' => __( 'About — Social Share (OG) Image', 'hotel-cms' ), 'type' => 'image' ),
						'seo_about_robots'      => array( 'label' => __( 'About — Robots Indexing', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
			),
		),
		'hotel-cms-contact' => array(
			'menu_title'  => __( 'Contact Page', 'hotel-cms' ),
			'page_title'  => __( 'Contact Page — Phone, Email, Address, Map & SEO', 'hotel-cms' ),
			'description' => __( 'Edit Contact hero banner, concierge phone/WhatsApp/email/address/hours, Google Map embed, form copy, and Contact Page SEO.', 'hotel-cms' ),
			'capability'  => 'manage_options',
			'groups'      => array(
				array(
					'title'  => __( '1. Contact Hero Banner', 'hotel-cms' ),
					'fields' => array(
						'contact_banner_image' => array( 'label' => __( 'Hero Banner Image', 'hotel-cms' ), 'type' => 'image' ),
						'contact_eyebrow'      => array( 'label' => __( 'Banner Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'contact_title'        => array( 'label' => __( 'Banner Heading', 'hotel-cms' ), 'type' => 'text' ),
						'contact_copy'         => array( 'label' => __( 'Banner Description', 'hotel-cms' ), 'type' => 'textarea' ),
					),
				),
				array(
					'title'  => __( '2. Concierge Contact Details & Google Map', 'hotel-cms' ),
					'fields' => array(
						'contact_aside_eyebrow' => array( 'label' => __( 'Concierge Card Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'contact_aside_title'   => array( 'label' => __( 'Concierge Card Heading', 'hotel-cms' ), 'type' => 'text' ),
						'contact_aside_copy'    => array( 'label' => __( 'Concierge Card Intro', 'hotel-cms' ), 'type' => 'textarea' ),
						'contact_address'       => array( 'label' => __( 'Hotel Address', 'hotel-cms' ), 'type' => 'text' ),
						'contact_phone'         => array( 'label' => __( 'Phone Number', 'hotel-cms' ), 'type' => 'text' ),
						'contact_whatsapp'      => array( 'label' => __( 'WhatsApp Number (optional)', 'hotel-cms' ), 'type' => 'text' ),
						'contact_email'         => array( 'label' => __( 'Displayed Contact Email', 'hotel-cms' ), 'type' => 'email' ),
						'contact_hours'         => array( 'label' => __( 'Reception / Check-in Hours', 'hotel-cms' ), 'type' => 'text' ),
						'contact_map_embed_url' => array( 'label' => __( 'Google Maps Embed URL (optional iframe src)', 'hotel-cms' ), 'type' => 'url' ),
					),
				),
				array(
					'title'  => __( '3. Enquiry Form Policy & Submit Text', 'hotel-cms' ),
					'fields' => array(
						'contact_note_label'   => array( 'label' => __( 'Policy Box Label', 'hotel-cms' ), 'type' => 'text' ),
						'contact_note_copy'    => array( 'label' => __( 'Policy Box Text', 'hotel-cms' ), 'type' => 'textarea' ),
						'contact_consent_text' => array( 'label' => __( 'Form Consent Text', 'hotel-cms' ), 'type' => 'textarea' ),
						'contact_submit_label' => array( 'label' => __( 'Submit Button Text', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '4. Thank You Page (Shown After Submitting Popup or Contact Form)', 'hotel-cms' ),
					'fields' => array(
						'thankyou_eyebrow'       => array( 'label' => __( 'Thank You Eyebrow', 'hotel-cms' ), 'type' => 'text' ),
						'thankyou_title'         => array( 'label' => __( 'Thank You Main Heading', 'hotel-cms' ), 'type' => 'text' ),
						'thankyou_message'       => array( 'label' => __( 'Thank You Confirmation Paragraph', 'hotel-cms' ), 'type' => 'textarea' ),
						'thankyou_step_1'        => array( 'label' => __( 'Concierge Next Step 1', 'hotel-cms' ), 'type' => 'text' ),
						'thankyou_step_2'        => array( 'label' => __( 'Concierge Next Step 2', 'hotel-cms' ), 'type' => 'text' ),
						'thankyou_step_3'        => array( 'label' => __( 'Concierge Next Step 3', 'hotel-cms' ), 'type' => 'text' ),
						'thankyou_cta_primary'   => array( 'label' => __( 'Primary Button Text', 'hotel-cms' ), 'type' => 'text' ),
						'thankyou_cta_secondary' => array( 'label' => __( 'Secondary Button Text', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( '5. Contact Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_contact_title'       => array( 'label' => __( 'Contact — SEO Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_contact_description' => array( 'label' => __( 'Contact — SEO Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_contact_keywords'    => array( 'label' => __( 'Contact — Focus Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_contact_og_image'    => array( 'label' => __( 'Contact — Social Share (OG) Image', 'hotel-cms' ), 'type' => 'image' ),
						'seo_contact_robots'      => array( 'label' => __( 'Contact — Robots Indexing', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
			),
		),
		'hotel-cms-seo' => array(
			'menu_title'  => __( 'SEO Manager (Team)', 'hotel-cms' ),
			'page_title'  => __( 'SEO Manager — Open Workspace for SEO Team & Developers', 'hotel-cms' ),
			'description' => __( 'Accessible to Administrators, Editors, and the dedicated "SEO Manager (Hotel Team)" user role. Manage Global SEO, GA4/GTM, Search Console, XML Sitemap, and every page’s Meta Tags & OG Images from one place.', 'hotel-cms' ),
			'capability'  => 'hotel_manage_seo',
			'groups'      => array(
				array(
					'title'  => __( 'Global SEO, Analytics (GA4 / GTM) & Schema.org', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_site_url'            => array( 'label' => __( 'Canonical Site URL (e.g. https://yourdomain.com)', 'hotel-cms' ), 'type' => 'url' ),
						'seo_default_description' => array( 'label' => __( 'Default Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_default_og_image'    => array( 'label' => __( 'Default Social Share (OG) Image', 'hotel-cms' ), 'type' => 'image' ),
						'seo_google_verification' => array( 'label' => __( 'Google Search Console Verification Code', 'hotel-cms' ), 'type' => 'text' ),
						'seo_ga4_id'              => array( 'label' => __( 'Google Analytics 4 Measurement ID (e.g. G-XXXXXXXXXX)', 'hotel-cms' ), 'type' => 'text' ),
						'seo_gtm_id'              => array( 'label' => __( 'Google Tag Manager Container ID (e.g. GTM-XXXXXXX)', 'hotel-cms' ), 'type' => 'text' ),
						'seo_price_range'         => array( 'label' => __( 'Schema.org Hotel Price Range (e.g. $$$$)', 'hotel-cms' ), 'type' => 'text' ),
					),
				),
				array(
					'title'  => __( 'Home Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_home_title'       => array( 'label' => __( 'Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_home_description' => array( 'label' => __( 'Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_home_keywords'    => array( 'label' => __( 'Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_home_og_image'    => array( 'label' => __( 'OG Image (optional)', 'hotel-cms' ), 'type' => 'image' ),
						'seo_home_robots'      => array( 'label' => __( 'Robots', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
				array(
					'title'  => __( 'Rooms Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_rooms_title'       => array( 'label' => __( 'Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_rooms_description' => array( 'label' => __( 'Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_rooms_keywords'    => array( 'label' => __( 'Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_rooms_og_image'    => array( 'label' => __( 'OG Image (optional)', 'hotel-cms' ), 'type' => 'image' ),
						'seo_rooms_robots'      => array( 'label' => __( 'Robots', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
				array(
					'title'  => __( 'Services Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_services_title'       => array( 'label' => __( 'Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_services_description' => array( 'label' => __( 'Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_services_keywords'    => array( 'label' => __( 'Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_services_og_image'    => array( 'label' => __( 'OG Image (optional)', 'hotel-cms' ), 'type' => 'image' ),
						'seo_services_robots'      => array( 'label' => __( 'Robots', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
				array(
					'title'  => __( 'Blog Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_blog_title'       => array( 'label' => __( 'Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_blog_description' => array( 'label' => __( 'Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_blog_keywords'    => array( 'label' => __( 'Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_blog_og_image'    => array( 'label' => __( 'OG Image (optional)', 'hotel-cms' ), 'type' => 'image' ),
						'seo_blog_robots'      => array( 'label' => __( 'Robots', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
				array(
					'title'  => __( 'About Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_about_title'       => array( 'label' => __( 'Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_about_description' => array( 'label' => __( 'Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_about_keywords'    => array( 'label' => __( 'Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_about_og_image'    => array( 'label' => __( 'OG Image (optional)', 'hotel-cms' ), 'type' => 'image' ),
						'seo_about_robots'      => array( 'label' => __( 'Robots', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
				array(
					'title'  => __( 'Contact Page SEO', 'hotel-cms' ),
					'is_seo' => true,
					'fields' => array(
						'seo_contact_title'       => array( 'label' => __( 'Meta Title', 'hotel-cms' ), 'type' => 'text' ),
						'seo_contact_description' => array( 'label' => __( 'Meta Description', 'hotel-cms' ), 'type' => 'textarea' ),
						'seo_contact_keywords'    => array( 'label' => __( 'Keywords', 'hotel-cms' ), 'type' => 'text' ),
						'seo_contact_og_image'    => array( 'label' => __( 'OG Image (optional)', 'hotel-cms' ), 'type' => 'image' ),
						'seo_contact_robots'      => array( 'label' => __( 'Robots', 'hotel-cms' ), 'type' => 'robots' ),
					),
				),
			),
		),
	);
}

function hotel_cms_all_setting_fields() {
	$all = array();
	foreach ( hotel_cms_setting_pages() as $page ) {
		foreach ( $page['groups'] as $group ) {
			foreach ( $group['fields'] as $key => $field ) {
				$all[ $key ] = $field;
			}
		}
	}
	return $all;
}

/**
 * Custom Post Types: Hotel Rooms, Services & Experiences, Hotel FAQs, Private Inquiries.
 */
function hotel_cms_register_post_types() {
	register_post_type(
		'hotel_room',
		array(
			'labels' => array(
				'name'          => __( 'Hotel Rooms', 'hotel-cms' ),
				'singular_name' => __( 'Hotel Room', 'hotel-cms' ),
				'add_new_item'  => __( 'Add New Suite / Room', 'hotel-cms' ),
				'edit_item'     => __( 'Edit Suite / Room', 'hotel-cms' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => false,
			'rest_base'     => 'hotel_room',
			'menu_icon'     => 'dashicons-admin-home',
			'menu_position' => 26,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'       => array( 'slug' => 'rooms' ),
		)
	);

	register_post_type(
		'hotel_experience',
		array(
			'labels' => array(
				'name'          => __( 'Services & Experiences', 'hotel-cms' ),
				'singular_name' => __( 'Service / Experience', 'hotel-cms' ),
				'add_new_item'  => __( 'Add New Service / Experience', 'hotel-cms' ),
				'edit_item'     => __( 'Edit Service / Experience', 'hotel-cms' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => false,
			'rest_base'     => 'hotel_experience',
			'menu_icon'     => 'dashicons-palmtree',
			'menu_position' => 27,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
		)
	);

	register_post_type(
		'hotel_faq',
		array(
			'labels' => array(
				'name'          => __( 'Hotel FAQs', 'hotel-cms' ),
				'singular_name' => __( 'Hotel FAQ', 'hotel-cms' ),
				'add_new_item'  => __( 'Add New FAQ', 'hotel-cms' ),
				'edit_item'     => __( 'Edit FAQ', 'hotel-cms' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => false,
			'rest_base'     => 'hotel_faq',
			'menu_icon'     => 'dashicons-editor-help',
			'menu_position' => 28,
			'supports'      => array( 'title', 'editor', 'excerpt' ),
		)
	);

	register_post_type(
		'hotel_inquiry',
		array(
			'labels' => array(
				'name'          => __( 'Inquiries', 'hotel-cms' ),
				'singular_name' => __( 'Inquiry', 'hotel-cms' ),
				'add_new_item'  => __( 'Add New Inquiry', 'hotel-cms' ),
				'edit_item'     => __( 'View Inquiry', 'hotel-cms' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 29,
			'supports'            => array( 'title', 'editor' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
		)
	);
}
add_action( 'init', 'hotel_cms_register_post_types' );

/**
 * Register Meta Fields for Rooms, Services, Blog Posts, and Custom WordPress Pages (including SEO).
 */
function hotel_cms_register_meta_fields() {
	$auth_cb = function () {
		return current_user_can( 'edit_posts' );
	};

	foreach ( array( 'hotel_room_type', 'hotel_room_price', 'hotel_room_price_unit', 'hotel_room_size', 'hotel_room_guests', 'hotel_room_bed', 'hotel_room_view' ) as $field ) {
		register_post_meta(
			'hotel_room',
			$field,
			array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field', 'auth_callback' => $auth_cb )
		);
	}

	register_post_meta( 'hotel_room', 'hotel_room_features', array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_textarea_field', 'auth_callback' => $auth_cb ) );
	register_post_meta( 'hotel_room', 'hotel_room_gallery', array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'hotel_cms_sanitize_gallery_urls', 'auth_callback' => $auth_cb ) );

	foreach ( array( 'hotel_experience_tag', 'hotel_experience_duration', 'hotel_experience_price' ) as $field ) {
		register_post_meta(
			'hotel_experience',
			$field,
			array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_text_field', 'auth_callback' => $auth_cb )
		);
	}

	// Cover image + full SEO meta fields across Rooms, Services, Blog Posts, AND WordPress Pages.
	$seo_fields = array(
		'hotel_seo_title'       => 'sanitize_text_field',
		'hotel_seo_description' => 'sanitize_textarea_field',
		'hotel_seo_keywords'    => 'sanitize_text_field',
		'hotel_seo_canonical'   => 'esc_url_raw',
		'hotel_seo_og_image'    => 'esc_url_raw',
		'hotel_seo_robots'      => 'sanitize_text_field',
		'hotel_cover_image_url' => 'esc_url_raw',
	);

	foreach ( array( 'hotel_room', 'hotel_experience', 'post', 'page' ) as $post_type ) {
		foreach ( $seo_fields as $meta_key => $sanitize_cb ) {
			register_post_meta(
				$post_type,
				$meta_key,
				array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => $sanitize_cb, 'auth_callback' => $auth_cb )
			);
		}
	}
}
add_action( 'init', 'hotel_cms_register_meta_fields' );

function hotel_cms_sanitize_gallery_urls( $value ) {
	if ( ! is_scalar( $value ) ) {
		return '';
	}
	$lines = preg_split( '/[\r\n,]+/', (string) $value );
	$clean = array();
	foreach ( $lines as $line ) {
		$url = esc_url_raw( trim( $line ) );
		if ( $url ) {
			$clean[] = $url;
		}
	}
	return implode( "\n", array_values( array_unique( $clean ) ) );
}

/**
 * Override WordPress default "wordpress@localhost" sender BEFORE PHPMailer validates From.
 */
function hotel_cms_mail_from( $original ) {
	$smtp = hotel_cms_get_smtp_settings();
	if ( '1' === (string) $smtp['smtp_enabled'] && is_email( $smtp['smtp_username'] ) ) {
		return $smtp['smtp_username'];
	}
	return $original;
}
add_filter( 'wp_mail_from', 'hotel_cms_mail_from', 20 );

function hotel_cms_mail_from_name( $original ) {
	$smtp = hotel_cms_get_smtp_settings();
	if ( '1' === (string) $smtp['smtp_enabled'] && ! empty( $smtp['smtp_from_name'] ) ) {
		return $smtp['smtp_from_name'];
	}
	return $original;
}
add_filter( 'wp_mail_from_name', 'hotel_cms_mail_from_name', 20 );

function hotel_cms_configure_phpmailer( $phpmailer ) {
	$smtp = hotel_cms_get_smtp_settings();
	if ( '1' !== (string) $smtp['smtp_enabled'] || empty( $smtp['smtp_username'] ) || empty( $smtp['smtp_password'] ) ) {
		return;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host        = $smtp['smtp_host'] ?: 'smtp.gmail.com';
	$phpmailer->SMTPAuth    = true;
	$phpmailer->Port        = (int) ( $smtp['smtp_port'] ?: 587 );
	$phpmailer->Username    = $smtp['smtp_username'];
	$phpmailer->Password    = $smtp['smtp_password'];
	$phpmailer->SMTPSecure  = in_array( $smtp['smtp_encryption'], array( 'tls', 'ssl' ), true ) ? $smtp['smtp_encryption'] : 'tls';
	$phpmailer->SMTPAutoTLS = true;
	$phpmailer->Timeout     = 20;
	$phpmailer->CharSet     = 'UTF-8';

	$ca_bundle = ABSPATH . WPINC . '/certificates/ca-bundle.crt';
	if ( file_exists( $ca_bundle ) ) {
		$phpmailer->SMTPOptions = array(
			'ssl' => array(
				'verify_peer'      => true,
				'verify_peer_name' => true,
				'cafile'           => $ca_bundle,
			),
		);
	}

	if ( is_email( $smtp['smtp_username'] ) ) {
		$from_name = $smtp['smtp_from_name'] ?: get_bloginfo( 'name' );
		$phpmailer->setFrom( $smtp['smtp_username'], $from_name, false );
	}
}
add_action( 'phpmailer_init', 'hotel_cms_configure_phpmailer' );

/**
 * Starter Content Seeder: 3 Rooms, 3 Services, 3 Blog Posts, and 3 FAQs.
 */
function hotel_cms_seed_starter_content() {
	$starter_rooms = array(
		array(
			'slug'    => 'garden-suite',
			'title'   => 'The Garden Suite',
			'excerpt' => 'A quiet hideaway opening onto a private walled garden, dressed in warm limestone, raw linen, and unhurried morning light.',
			'content' => 'A quiet hideaway opening onto a private walled garden, dressed in warm limestone, raw linen, and unhurried morning light. Designed for restorative stays, the suite features bespoke oak millwork, a walk-in travertine rain shower, and private garden seating for breakfast in the sun.',
			'meta'    => array(
				'hotel_room_type'       => 'Suites',
				'hotel_room_price'      => '$680',
				'hotel_room_price_unit' => '/ night · breakfast included',
				'hotel_room_size'       => '62 m²',
				'hotel_room_guests'     => 'Up to 2 guests',
				'hotel_room_bed'        => 'Bespoke King Bed',
				'hotel_room_view'       => 'Private Walled Garden',
				'hotel_room_features'   => "Private garden terrace\nBespoke king bed\nLimestone rain shower\nHeated travertine floors\nArtisanal in-suite bar\n24-hour personal concierge",
				'hotel_cover_image_url' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=85',
				'hotel_room_gallery'    => "https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1400&q=85\nhttps://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85\nhttps://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1400&q=85",
				'hotel_seo_title'       => 'The Garden Suite — Private Walled Garden Suite | AURELIA',
				'hotel_seo_description' => 'Book The Garden Suite (62 m²) with private garden terrace, bespoke king bed, travertine rain shower, and daily artisanal breakfast.',
			),
		),
		array(
			'slug'    => 'heritage-room',
			'title'   => 'The Heritage Room',
			'excerpt' => 'Natural oak textures, a deep freestanding stone bath, and a restful muted palette make this room an invitation to linger.',
			'content' => 'Natural oak textures, a deep freestanding stone bath, and a restful muted palette make this room an invitation to linger. Tall arched windows overlook the cypress courtyard, flooding the reading corner with soft afternoon light.',
			'meta'    => array(
				'hotel_room_type'       => 'Rooms',
				'hotel_room_price'      => '$520',
				'hotel_room_price_unit' => '/ night · breakfast included',
				'hotel_room_size'       => '48 m²',
				'hotel_room_guests'     => 'Up to 2 guests',
				'hotel_room_bed'        => 'King Bed in Belgian Linen',
				'hotel_room_view'       => 'Cypress Courtyard',
				'hotel_room_features'   => "Freestanding stone bath\nKing bed in Belgian linen\nPrivate reading salon\nBotanical bath amenities\nEspresso & tea ritual bar\nHigh-speed private Wi-Fi",
				'hotel_cover_image_url' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1400&q=85',
				'hotel_room_gallery'    => "https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1400&q=85\nhttps://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1400&q=85\nhttps://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=1400&q=85",
				'hotel_seo_title'       => 'The Heritage Room — Freestanding Stone Bath & Courtyard Views',
				'hotel_seo_description' => 'Stay in The Heritage Room (48 m²) featuring natural oak craftsmanship, Belgian linen king bed, and cypress courtyard views.',
			),
		),
		array(
			'slug'    => 'courtyard-villa',
			'title'   => 'The Courtyard Villa',
			'excerpt' => 'A secluded standalone villa with its own sun-drenched courtyard, generous salon, and a slower rhythm all its own.',
			'content' => 'A secluded standalone villa with its own sun-drenched courtyard, generous salon, and a slower rhythm all its own. Complete with a private plunge courtyard, outdoor rain shower, and dedicated personal host for tailored dining and wellness.',
			'meta'    => array(
				'hotel_room_type'       => 'Villas',
				'hotel_room_price'      => '$1,150',
				'hotel_room_price_unit' => '/ night · private host included',
				'hotel_room_size'       => '95 m²',
				'hotel_room_guests'     => 'Up to 3 guests',
				'hotel_room_bed'        => 'King Bed + Salon Daybed',
				'hotel_room_view'       => 'Private Plunge Pool & Gardens',
				'hotel_room_features'   => "Private plunge courtyard\nSeparate living salon\nOutdoor rain shower\nDedicated personal host\nPrivate terrace dining\nComplimentary airport transfer",
				'hotel_cover_image_url' => 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1400&q=85',
				'hotel_room_gallery'    => "https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1400&q=85\nhttps://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1400&q=85\nhttps://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85",
				'hotel_seo_title'       => 'The Courtyard Villa — Private Plunge Pool & Personal Host',
				'hotel_seo_description' => 'Discover The Courtyard Villa (95 m²), a secluded luxury residence with plunge courtyard, separate salon, and personal host.',
			),
		),
	);

	foreach ( $starter_rooms as $item ) {
		$existing = get_posts( array( 'name' => $item['slug'], 'post_type' => 'hotel_room', 'post_status' => array( 'publish', 'draft', 'pending' ), 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( ! empty( $existing ) ) continue;
		$post_id = wp_insert_post( array( 'post_type' => 'hotel_room', 'post_status' => 'publish', 'post_name' => $item['slug'], 'post_title' => $item['title'], 'post_excerpt' => $item['excerpt'], 'post_content' => $item['content'] ) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			foreach ( $item['meta'] as $m_key => $m_val ) update_post_meta( $post_id, $m_key, $m_val );
		}
	}

	$starter_experiences = array(
		array(
			'slug'    => 'slow-mornings-breakfast',
			'title'   => 'Slow Mornings & Terrace Breakfast',
			'excerpt' => 'A generous seasonal breakfast served on your private terrace, freshly roasted single-origin coffee, and nowhere you need to be.',
			'content' => 'Begin the morning at your own rhythm with warm artisanal pastries, orchard fruit, organic farm eggs, and freshly pressed juices served silently in your garden courtyard.',
			'meta'    => array( 'hotel_experience_tag' => 'MORNING RITUAL', 'hotel_experience_duration' => 'Daily · 7:30 AM – 11:00 AM', 'hotel_experience_price' => 'Complimentary for Guests', 'hotel_cover_image_url' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=85' ),
		),
		array(
			'slug'    => 'botanical-spa-sanctuary',
			'title'   => 'Rest & Restore Botanical Spa Ritual',
			'excerpt' => 'Bespoke botanical bath infusions, private aromatherapy treatments, and hushed thermal suites designed around deep calm.',
			'content' => 'Our wellness therapists craft unhurried, one-to-one treatments using warm herbal compresses, wild cedarwood oils, and quiet sound healing inside our candlelit stone sanctuary.',
			'meta'    => array( 'hotel_experience_tag' => 'WELLNESS & SPA', 'hotel_experience_duration' => '90 Minutes · Private Suite', 'hotel_experience_price' => 'From $180 / guest', 'hotel_cover_image_url' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=85' ),
		),
		array(
			'slug'    => 'candlelit-estate-dining',
			'title'   => 'At The Table — Candlelit Tasting Dinner',
			'excerpt' => 'Estate-grown heirloom produce, wood-fired seasonal courses, and cellar pairings served beneath the evening pergola.',
			'content' => 'Every evening our chef prepares an intimate multi-course tasting menu inspired by the day’s garden harvest, accompanied by rare vintage pairings and private courtyard seating.',
			'meta'    => array( 'hotel_experience_tag' => 'CULINARY ARTS', 'hotel_experience_duration' => 'Evening · From 7:00 PM', 'hotel_experience_price' => 'From $145 / guest', 'hotel_cover_image_url' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=85' ),
		),
	);

	foreach ( $starter_experiences as $item ) {
		$existing = get_posts( array( 'name' => $item['slug'], 'post_type' => 'hotel_experience', 'post_status' => array( 'publish', 'draft', 'pending' ), 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( ! empty( $existing ) ) continue;
		$post_id = wp_insert_post( array( 'post_type' => 'hotel_experience', 'post_status' => 'publish', 'post_name' => $item['slug'], 'post_title' => $item['title'], 'post_excerpt' => $item['excerpt'], 'post_content' => $item['content'] ) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			foreach ( $item['meta'] as $m_key => $m_val ) update_post_meta( $post_id, $m_key, $m_val );
		}
	}

	$starter_posts = array(
		array( 'slug' => 'the-architecture-of-calm', 'title' => 'The Architecture of Calm: Designing Spaces That Let Time Slow', 'category' => 'Architecture', 'excerpt' => 'How natural stone, morning shadow, and unhurried proportion shape the way we rest inside a private sanctuary.', 'content' => "<p>True luxury rarely announces itself loudly. It lives in the coolness of honed travertine beneath bare feet, the hush of heavy linen curtains swaying in a warm breeze, and the quiet alignment of a window toward the morning sun.</p><p>When conceiving the suites at our estate, every material was chosen for how it ages with grace — raw oak, hand-trowelled lime plaster, and brushed antique brass that warms gently over the seasons.</p><p>By removing visual noise and honouring natural light, each residence becomes less of a hotel room and more of a restorative private home.</p>", 'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1400&q=85', 'seo_desc' => 'Explore how natural limestone, soft daylight, and calm architectural proportion shape luxury boutique suites.' ),
		array( 'slug' => 'a-note-from-the-seasonal-table', 'title' => 'From Estate Garden to Candlelit Table: Our Autumn Harvest Menu', 'category' => 'Culinary', 'excerpt' => 'Exploring heirloom produce, wood-fired courses, and the quiet ritual of lingering over an unhurried dinner.', 'content' => "<p>Every evening in our dining room begins hours earlier in the kitchen garden, where figs, wild rosemary, and heirloom greens are gathered at their peak.</p><p>Our menus change gently with the weather rather than the calendar — celebrating bright citrus and cold-pressed olive oils in warmer months, and slow-braised hearth dishes as dusk cools.</p><p>Whether served beneath the courtyard pergola or in the privacy of your own suite terrace, dining here is designed never to be rushed.</p>", 'image' => 'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1400&q=85', 'seo_desc' => 'Inside our estate-to-table tasting menu featuring heirloom harvest produce and intimate candlelit dining.' ),
		array( 'slug' => 'the-quiet-ritual-of-slow-mornings', 'title' => 'The Quiet Ritual of Slow Mornings & Botanical Rest', 'category' => 'Wellbeing', 'excerpt' => 'Why leaving the first two hours of the day completely unscheduled is the most restorative travel habit of all.', 'content' => "<p>Modern travel often trades one calendar for another. Here, we invite guests to leave alarms untouched and wake naturally with the light filtering across the courtyard.</p><p>From warm cedarwood bath infusions drawn on request to quiet morning swims surrounded by cypress trees, restorative luxury begins when there is nowhere else you need to be.</p>", 'image' => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1400&q=85', 'seo_desc' => 'Discover the restorative benefits of slow mornings, cedarwood botanical baths, and unhurried travel.' ),
	);

	foreach ( $starter_posts as $item ) {
		$existing = get_posts( array( 'name' => $item['slug'], 'post_type' => 'post', 'post_status' => array( 'publish', 'draft', 'pending' ), 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( ! empty( $existing ) ) continue;
		$cat_id = 0;
		$term   = term_exists( $item['category'], 'category' );
		if ( $term ) {
			$cat_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
		} else {
			$created_term = wp_insert_term( $item['category'], 'category' );
			if ( ! is_wp_error( $created_term ) && isset( $created_term['term_id'] ) ) $cat_id = (int) $created_term['term_id'];
		}
		$post_id = wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $item['slug'], 'post_title' => $item['title'], 'post_excerpt' => $item['excerpt'], 'post_content' => $item['content'], 'post_category' => $cat_id ? array( $cat_id ) : array() ) );
		if ( $post_id && ! is_wp_error( $post_id ) ) {
			update_post_meta( $post_id, 'hotel_cover_image_url', $item['image'] );
			update_post_meta( $post_id, 'hotel_seo_description', $item['seo_desc'] );
		}
	}

	$starter_faqs = array(
		array( 'slug' => 'how-do-i-enquire-about-a-stay', 'title' => 'How do I enquire about a stay?', 'content' => 'Use our private enquiry form with your preferred dates and suite. Our concierge team will respond personally with live availability and tailored rates.' ),
		array( 'slug' => 'is-my-enquiry-a-confirmed-booking', 'title' => 'Is my enquiry an instant confirmed booking?', 'content' => 'No. Every reservation is arranged personally with no instant online payment. Your stay is confirmed once our concierge replies and finalizes your bespoke details.' ),
		array( 'slug' => 'what-is-included-with-each-suite', 'title' => 'What is included with my suite rate?', 'content' => 'All suite and villa stays include daily artisanal breakfast served on your terrace or in the dining conservatory, dedicated personal concierge service, and full access to the estate gardens and thermal sanctuary.' ),
	);

	foreach ( $starter_faqs as $item ) {
		$existing = get_posts( array( 'name' => $item['slug'], 'post_type' => 'hotel_faq', 'post_status' => array( 'publish', 'draft', 'pending' ), 'posts_per_page' => 1, 'fields' => 'ids' ) );
		if ( ! empty( $existing ) ) continue;
		wp_insert_post( array( 'post_type' => 'hotel_faq', 'post_status' => 'publish', 'post_name' => $item['slug'], 'post_title' => $item['title'], 'post_content' => $item['content'] ) );
	}

	update_option( 'hotel_cms_starter_seeded_v4', '1', false );
}

function hotel_cms_maybe_seed_starter_content() {
	if ( '1' !== get_option( 'hotel_cms_starter_seeded_v4' ) ) {
		hotel_cms_seed_starter_content();
	}
}
add_action( 'init', 'hotel_cms_maybe_seed_starter_content', 30 );

function hotel_cms_activate() {
	hotel_cms_register_seo_role();
	hotel_cms_register_post_types();
	hotel_cms_register_meta_fields();
	hotel_cms_seed_starter_content();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'hotel_cms_activate' );

/**
 * 1-Click "Duplicate" Row Action for Rooms, Services, Blog Posts, Pages & FAQs.
 */
function hotel_cms_duplicate_row_action( $actions, $post ) {
	$supported = array( 'hotel_room', 'hotel_experience', 'post', 'page', 'hotel_faq' );
	if ( ! in_array( $post->post_type, $supported, true ) || ! current_user_can( 'edit_posts' ) ) {
		return $actions;
	}

	$url = wp_nonce_url(
		admin_url( 'admin.php?action=hotel_cms_duplicate_post&post=' . $post->ID ),
		'hotel_cms_duplicate_' . $post->ID
	);

	$actions['hotel_cms_duplicate'] = sprintf(
		'<a href="%1$s" title="%2$s">%3$s</a>',
		esc_url( $url ),
		esc_attr__( 'Duplicate this item with all prices, facilities, SEO, and photos', 'hotel-cms' ),
		esc_html__( 'Duplicate', 'hotel-cms' )
	);

	return $actions;
}
add_filter( 'post_row_actions', 'hotel_cms_duplicate_row_action', 10, 2 );
add_filter( 'page_row_actions', 'hotel_cms_duplicate_row_action', 10, 2 );

function hotel_cms_handle_duplicate_post() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'You do not have permission to duplicate items.', 'hotel-cms' ) );
	}
	$post_id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	if ( ! $post_id || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'hotel_cms_duplicate_' . $post_id ) ) {
		wp_die( esc_html__( 'Invalid duplicate request.', 'hotel-cms' ) );
	}
	$original = get_post( $post_id );
	if ( ! $original ) {
		wp_die( esc_html__( 'Original item not found.', 'hotel-cms' ) );
	}
	$new_post_id = wp_insert_post(
		array(
			'post_author'  => get_current_user_id(),
			'post_content' => $original->post_content,
			'post_excerpt' => $original->post_excerpt,
			'post_status'  => 'draft',
			'post_title'   => $original->post_title . ' (Copy)',
			'post_type'    => $original->post_type,
		)
	);
	if ( is_wp_error( $new_post_id ) || ! $new_post_id ) {
		wp_die( esc_html__( 'Could not duplicate item.', 'hotel-cms' ) );
	}
	foreach ( get_object_taxonomies( $original->post_type ) as $taxonomy ) {
		$terms = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'slugs' ) );
		if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
			wp_set_object_terms( $new_post_id, $terms, $taxonomy );
		}
	}
	$all_meta = get_post_meta( $post_id );
	if ( is_array( $all_meta ) ) {
		foreach ( $all_meta as $meta_key => $values ) {
			if ( in_array( $meta_key, array( '_edit_lock', '_edit_last' ), true ) ) continue;
			foreach ( $values as $meta_val ) add_post_meta( $new_post_id, $meta_key, maybe_unserialize( $meta_val ) );
		}
	}
	wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $new_post_id ) );
	exit;
}
add_action( 'admin_action_hotel_cms_duplicate_post', 'hotel_cms_handle_duplicate_post' );

function hotel_cms_handle_manual_seed() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'Insufficient permissions.', 'hotel-cms' ) );
	}
	check_admin_referer( 'hotel_cms_seed_starter' );
	hotel_cms_seed_starter_content();
	wp_safe_redirect( add_query_arg( 'hotel_seeded', '1', admin_url( 'admin.php?page=hotel-cms-settings' ) ) );
	exit;
}
add_action( 'admin_action_hotel_cms_seed_starter', 'hotel_cms_handle_manual_seed' );

/**
 * Meta Boxes: Rooms, Services, Blog/Page Cover, and Full Per-Item SEO Box.
 */
function hotel_cms_add_meta_boxes() {
	add_meta_box( 'hotel-cms-room-details', __( 'Suite Pricing, Specs, Facilities, Cover Image & Photo Gallery', 'hotel-cms' ), 'hotel_cms_render_room_meta_box', 'hotel_room', 'normal', 'high' );
	add_meta_box( 'hotel-cms-experience-details', __( 'Service / Experience Details & Cover Photo', 'hotel-cms' ), 'hotel_cms_render_experience_meta_box', 'hotel_experience', 'normal', 'high' );
	add_meta_box( 'hotel-cms-post-cover', __( 'Cover Photo URL (Optional Fallback to Featured Image)', 'hotel-cms' ), 'hotel_cms_render_post_cover_meta_box', array( 'post', 'page' ), 'side', 'default' );

	foreach ( array( 'post', 'page', 'hotel_room', 'hotel_experience' ) as $screen ) {
		add_meta_box( 'hotel-cms-seo-box', __( 'SEO Settings & Google Search Preview (Open for SEO Team)', 'hotel-cms' ), 'hotel_cms_render_seo_meta_box', $screen, 'normal', 'default' );
	}
}
add_action( 'add_meta_boxes', 'hotel_cms_add_meta_boxes' );

function hotel_cms_render_seo_meta_box( $post ) {
	wp_nonce_field( 'hotel_cms_save_seo_meta', 'hotel_cms_seo_nonce' );
	$seo_title       = get_post_meta( $post->ID, 'hotel_seo_title', true );
	$seo_description = get_post_meta( $post->ID, 'hotel_seo_description', true );
	$seo_keywords    = get_post_meta( $post->ID, 'hotel_seo_keywords', true );
	$seo_canonical   = get_post_meta( $post->ID, 'hotel_seo_canonical', true );
	$seo_og_image    = get_post_meta( $post->ID, 'hotel_seo_og_image', true );
	$seo_robots      = get_post_meta( $post->ID, 'hotel_seo_robots', true ) ?: 'index, follow';

	$preview_title = $seo_title ?: ( $post->post_title ?: 'Page Title Preview' );
	$preview_desc  = $seo_description ?: ( $post->post_excerpt ?: 'Add a clear 140–160 character SEO meta description for Google search results.' );
	?>
	<div class="hotel-seo-box">
		<div class="hotel-seo-preview">
			<span class="hotel-seo-preview__label"><?php esc_html_e( 'Google Search Snippet Preview', 'hotel-cms' ); ?></span>
			<div class="hotel-seo-preview__title" id="hotel-seo-prev-title"><?php echo esc_html( $preview_title ); ?></div>
			<div class="hotel-seo-preview__desc" id="hotel-seo-prev-desc"><?php echo esc_html( $preview_desc ); ?></div>
		</div>

		<p>
			<label for="hotel_seo_title"><strong><?php esc_html_e( 'SEO Meta Title', 'hotel-cms' ); ?></strong> <span class="description" id="hotel-seo-title-count"></span></label>
			<input class="widefat" id="hotel_seo_title" name="hotel_seo_title" placeholder="Ideal length: 50–60 characters" type="text" value="<?php echo esc_attr( $seo_title ); ?>">
		</p>
		<p>
			<label for="hotel_seo_description"><strong><?php esc_html_e( 'SEO Meta Description', 'hotel-cms' ); ?></strong> <span class="description" id="hotel-seo-desc-count"></span></label>
			<textarea class="widefat" id="hotel_seo_description" name="hotel_seo_description" placeholder="Ideal length: 140–160 characters" rows="3"><?php echo esc_textarea( $seo_description ); ?></textarea>
		</p>
		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px 18px;">
			<p style="margin:0;">
				<label for="hotel_seo_keywords"><strong><?php esc_html_e( 'Focus Keywords (comma separated)', 'hotel-cms' ); ?></strong></label>
				<input class="widefat" id="hotel_seo_keywords" name="hotel_seo_keywords" placeholder="luxury suite, boutique hotel, spa retreat" type="text" value="<?php echo esc_attr( $seo_keywords ); ?>">
			</p>
			<p style="margin:0;">
				<label for="hotel_seo_robots"><strong><?php esc_html_e( 'Search Engine Indexing (Robots)', 'hotel-cms' ); ?></strong></label>
				<select class="widefat" id="hotel_seo_robots" name="hotel_seo_robots">
					<option value="index, follow" <?php selected( $seo_robots, 'index, follow' ); ?>>index, follow (Recommended)</option>
					<option value="noindex, follow" <?php selected( $seo_robots, 'noindex, follow' ); ?>>noindex, follow</option>
					<option value="noindex, nofollow" <?php selected( $seo_robots, 'noindex, nofollow' ); ?>>noindex, nofollow</option>
				</select>
			</p>
			<p style="margin:0;">
				<label for="hotel_seo_canonical"><strong><?php esc_html_e( 'Canonical URL Override (optional)', 'hotel-cms' ); ?></strong></label>
				<input class="widefat" id="hotel_seo_canonical" name="hotel_seo_canonical" placeholder="https://yourdomain.com/..." type="url" value="<?php echo esc_attr( $seo_canonical ); ?>">
			</p>
			<p style="margin:0;">
				<label for="hotel_seo_og_image"><strong><?php esc_html_e( 'Social Share (OG) Image URL (optional)', 'hotel-cms' ); ?></strong></label>
				<input class="widefat" id="hotel_seo_og_image" name="hotel_seo_og_image" placeholder="Defaults to Featured / Cover Image" type="url" value="<?php echo esc_attr( $seo_og_image ); ?>">
			</p>
		</div>
	</div>
	<style>
		.hotel-seo-preview { padding: 14px 16px; margin-bottom: 16px; background: #f8f9fa; border: 1px solid #dfe1e5; border-radius: 4px; }
		.hotel-seo-preview__label { display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; color: #5f6368; margin-bottom: 6px; }
		.hotel-seo-preview__title { color: #1a0dab; font-size: 18px; line-height: 1.3; margin-bottom: 4px; }
		.hotel-seo-preview__desc { color: #4d5156; font-size: 13px; line-height: 1.5; }
	</style>
	<script>
		(function () {
			const t = document.getElementById('hotel_seo_title');
			const d = document.getElementById('hotel_seo_description');
			const pt = document.getElementById('hotel-seo-prev-title');
			const pd = document.getElementById('hotel-seo-prev-desc');
			const tc = document.getElementById('hotel-seo-title-count');
			const dc = document.getElementById('hotel-seo-desc-count');
			function sync() {
				if (t && tc) tc.textContent = '(' + t.value.length + ' / 60 chars)';
				if (d && dc) dc.textContent = '(' + d.value.length + ' / 160 chars)';
				if (t && pt && t.value.trim()) pt.textContent = t.value.trim();
				if (d && pd && d.value.trim()) pd.textContent = d.value.trim();
			}
			if (t) t.addEventListener('input', sync);
			if (d) d.addEventListener('input', sync);
			sync();
		})();
	</script>
	<?php
}

function hotel_cms_save_seo_meta( $post_id ) {
	if ( ! isset( $_POST['hotel_cms_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hotel_cms_seo_nonce'] ) ), 'hotel_cms_save_seo_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$map = array(
		'hotel_seo_title'       => 'sanitize_text_field',
		'hotel_seo_description' => 'sanitize_textarea_field',
		'hotel_seo_keywords'    => 'sanitize_text_field',
		'hotel_seo_canonical'   => 'esc_url_raw',
		'hotel_seo_og_image'    => 'esc_url_raw',
		'hotel_seo_robots'      => 'sanitize_text_field',
	);
	foreach ( $map as $key => $cb ) {
		if ( isset( $_POST[ $key ] ) && is_scalar( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, call_user_func( $cb, wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post', 'hotel_cms_save_seo_meta' );

function hotel_cms_render_room_meta_box( $post ) {
	wp_nonce_field( 'hotel_cms_save_room_details', 'hotel_cms_room_nonce' );
	$type         = get_post_meta( $post->ID, 'hotel_room_type', true );
	$price        = get_post_meta( $post->ID, 'hotel_room_price', true );
	$price_unit   = get_post_meta( $post->ID, 'hotel_room_price_unit', true );
	$size         = get_post_meta( $post->ID, 'hotel_room_size', true );
	$guests       = get_post_meta( $post->ID, 'hotel_room_guests', true );
	$bed          = get_post_meta( $post->ID, 'hotel_room_bed', true );
	$view         = get_post_meta( $post->ID, 'hotel_room_view', true );
	$features     = get_post_meta( $post->ID, 'hotel_room_features', true );
	$cover_url    = get_post_meta( $post->ID, 'hotel_cover_image_url', true );
	$gallery      = get_post_meta( $post->ID, 'hotel_room_gallery', true );
	$gallery_urls = array_filter( array_map( 'trim', preg_split( '/[\r\n]+/', (string) $gallery ) ) );
	?>
	<div class="hotel-room-meta">
		<div class="hotel-room-meta__grid">
			<p><label for="hotel_room_type"><strong><?php esc_html_e( 'Category / Type', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_room_type" name="hotel_room_type" placeholder="e.g. Suites, Villas, Rooms" type="text" value="<?php echo esc_attr( $type ); ?>"></p>
			<p><label for="hotel_room_price"><strong><?php esc_html_e( 'Price / Nightly Rate', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_room_price" name="hotel_room_price" placeholder="e.g. $680 or ₹24,000" type="text" value="<?php echo esc_attr( $price ); ?>"></p>
			<p><label for="hotel_room_price_unit"><strong><?php esc_html_e( 'Price Note / Unit', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_room_price_unit" name="hotel_room_price_unit" placeholder="e.g. / night · breakfast included" type="text" value="<?php echo esc_attr( $price_unit ); ?>"></p>
			<p><label for="hotel_room_size"><strong><?php esc_html_e( 'Suite Size', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_room_size" name="hotel_room_size" placeholder="e.g. 62 m²" type="text" value="<?php echo esc_attr( $size ); ?>"></p>
			<p><label for="hotel_room_guests"><strong><?php esc_html_e( 'Guest Capacity', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_room_guests" name="hotel_room_guests" placeholder="e.g. Up to 2 guests" type="text" value="<?php echo esc_attr( $guests ); ?>"></p>
			<p><label for="hotel_room_bed"><strong><?php esc_html_e( 'Bed Configuration', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_room_bed" name="hotel_room_bed" placeholder="e.g. Bespoke King Bed" type="text" value="<?php echo esc_attr( $bed ); ?>"></p>
			<p><label for="hotel_room_view"><strong><?php esc_html_e( 'View', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_room_view" name="hotel_room_view" placeholder="e.g. Private Garden & Pool" type="text" value="<?php echo esc_attr( $view ); ?>"></p>
		</div>
		<p class="hotel-room-meta__block">
			<label for="hotel_room_features"><strong><?php esc_html_e( 'Facilities & Amenities (comma separated or one per line)', 'hotel-cms' ); ?></strong></label>
			<textarea class="widefat" id="hotel_room_features" name="hotel_room_features" rows="3"><?php echo esc_textarea( $features ); ?></textarea>
		</p>
		<div class="hotel-room-meta__block">
			<label for="hotel_cover_image_url"><strong><?php esc_html_e( 'Main Cover Image URL (or Featured Image on right)', 'hotel-cms' ); ?></strong></label>
			<div class="hotel-room-gallery__actions">
				<input class="widefat" id="hotel_cover_image_url" name="hotel_cover_image_url" placeholder="https://..." type="url" value="<?php echo esc_attr( $cover_url ); ?>">
				<button class="button hotel-single-media-btn" data-target="hotel_cover_image_url" type="button"><?php esc_html_e( 'Choose Photo', 'hotel-cms' ); ?></button>
			</div>
		</div>
		<div class="hotel-room-meta__block">
			<label for="hotel_room_gallery"><strong><?php esc_html_e( 'Suite Photo Gallery (Multiple Photos)', 'hotel-cms' ); ?></strong></label>
			<textarea class="widefat" id="hotel_room_gallery" name="hotel_room_gallery" rows="3"><?php echo esc_textarea( $gallery ); ?></textarea>
			<div class="hotel-room-gallery__actions">
				<button class="button button-primary" id="hotel-room-gallery-add" type="button"><?php esc_html_e( 'Add / Select Gallery Photos', 'hotel-cms' ); ?></button>
				<button class="button" id="hotel-room-gallery-clear" type="button"><?php esc_html_e( 'Clear Gallery', 'hotel-cms' ); ?></button>
			</div>
			<div class="hotel-room-gallery__thumbs" id="hotel-room-gallery-thumbs">
				<?php foreach ( $gallery_urls as $url ) : ?>
					<div class="hotel-room-gallery__thumb" data-url="<?php echo esc_attr( $url ); ?>"><img src="<?php echo esc_url( $url ); ?>" alt=""><button class="hotel-room-gallery__remove" type="button">&times;</button></div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<style>
		.hotel-room-meta__grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px 18px; }
		.hotel-room-meta__grid p { margin: 0; }
		.hotel-room-meta__block { margin-top: 16px; padding-top: 14px; border-top: 1px solid #e2e4e7; }
		.hotel-room-gallery__actions { display: flex; gap: 8px; margin-top: 8px; align-items: center; }
		.hotel-room-gallery__thumbs { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px; }
		.hotel-room-gallery__thumb { position: relative; width: 100px; height: 74px; border: 1px solid #c3c4c7; border-radius: 3px; overflow: hidden; background: #f0f0f1; }
		.hotel-room-gallery__thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }
		.hotel-room-gallery__remove { position: absolute; top: 3px; right: 3px; width: 20px; height: 20px; border: 0; border-radius: 50%; background: rgba(0,0,0,0.75); color: #fff; cursor: pointer; line-height: 18px; font-size: 14px; padding: 0; }
	</style>
	<script>
		(function () {
			document.querySelectorAll('.hotel-single-media-btn').forEach((btn) => {
				btn.addEventListener('click', (e) => {
					e.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) return;
					const input = document.getElementById(btn.dataset.target);
					const frame = wp.media({ title: 'Select Cover Photo', button: { text: 'Use Photo' }, multiple: false });
					frame.on('select', () => { const att = frame.state().get('selection').first().toJSON(); if (att && att.url && input) input.value = att.url; });
					frame.open();
				});
			});
			const textarea = document.getElementById('hotel_room_gallery');
			const thumbs = document.getElementById('hotel-room-gallery-thumbs');
			const addBtn = document.getElementById('hotel-room-gallery-add');
			const clearBtn = document.getElementById('hotel-room-gallery-clear');
			if (!textarea || !thumbs) return;
			function getUrls() { return textarea.value.split(/[\r\n]+/).map((s) => s.trim()).filter(Boolean); }
			function renderThumbs(urls) {
				textarea.value = urls.join('\n');
				thumbs.innerHTML = '';
				urls.forEach((url) => {
					const div = document.createElement('div');
					div.className = 'hotel-room-gallery__thumb';
					div.innerHTML = '<img src="' + url.replace(/"/g, '&quot;') + '" alt=""><button class="hotel-room-gallery__remove" type="button">&times;</button>';
					div.querySelector('button').addEventListener('click', () => renderThumbs(getUrls().filter((u) => u !== url)));
					thumbs.appendChild(div);
				});
			}
			thumbs.querySelectorAll('.hotel-room-gallery__remove').forEach((btn) => btn.addEventListener('click', () => renderThumbs(getUrls().filter((u) => u !== btn.parentElement.dataset.url))));
			textarea.addEventListener('change', () => renderThumbs(getUrls()));
			if (clearBtn) clearBtn.addEventListener('click', () => renderThumbs([]));
			if (addBtn) {
				addBtn.addEventListener('click', (e) => {
					e.preventDefault();
					if (typeof wp === 'undefined' || !wp.media) return;
					const frame = wp.media({ title: 'Select Suite Gallery Photos', button: { text: 'Add to Suite Gallery' }, multiple: true });
					frame.on('select', () => {
						const existing = getUrls();
						frame.state().get('selection').each((attachment) => { const data = attachment.toJSON(); if (data && data.url && existing.indexOf(data.url) === -1) existing.push(data.url); });
						renderThumbs(existing);
					});
					frame.open();
				});
			}
		})();
	</script>
	<?php
}

function hotel_cms_render_experience_meta_box( $post ) {
	wp_nonce_field( 'hotel_cms_save_experience_details', 'hotel_cms_experience_nonce' );
	$tag       = get_post_meta( $post->ID, 'hotel_experience_tag', true );
	$duration  = get_post_meta( $post->ID, 'hotel_experience_duration', true );
	$price     = get_post_meta( $post->ID, 'hotel_experience_price', true );
	$cover_url = get_post_meta( $post->ID, 'hotel_cover_image_url', true );
	?>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px 18px;">
		<p style="margin:0;"><label for="hotel_experience_tag"><strong><?php esc_html_e( 'Service Category / Tag', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_experience_tag" name="hotel_experience_tag" type="text" value="<?php echo esc_attr( $tag ); ?>"></p>
		<p style="margin:0;"><label for="hotel_experience_duration"><strong><?php esc_html_e( 'Timing / Duration', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_experience_duration" name="hotel_experience_duration" type="text" value="<?php echo esc_attr( $duration ); ?>"></p>
		<p style="margin:0;"><label for="hotel_experience_price"><strong><?php esc_html_e( 'Price / Complimentary Note', 'hotel-cms' ); ?></strong></label><input class="widefat" id="hotel_experience_price" name="hotel_experience_price" type="text" value="<?php echo esc_attr( $price ); ?>"></p>
	</div>
	<p style="margin-top:14px;">
		<label for="hotel_cover_image_url"><strong><?php esc_html_e( 'Cover Photo URL (or Featured Image on right)', 'hotel-cms' ); ?></strong></label>
		<span style="display:flex;gap:8px;margin-top:6px;">
			<input class="widefat" id="hotel_cover_image_url" name="hotel_cover_image_url" type="url" value="<?php echo esc_attr( $cover_url ); ?>">
			<button class="button hotel-exp-media-btn" data-target="hotel_cover_image_url" type="button"><?php esc_html_e( 'Choose Photo', 'hotel-cms' ); ?></button>
		</span>
	</p>
	<script>
		(function () {
			document.querySelectorAll('.hotel-exp-media-btn').forEach((btn) => btn.addEventListener('click', (e) => {
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				const input = document.getElementById(btn.dataset.target);
				const frame = wp.media({ title: 'Select Service Photo', button: { text: 'Use Photo' }, multiple: false });
				frame.on('select', () => { const att = frame.state().get('selection').first().toJSON(); if (att && att.url && input) input.value = att.url; });
				frame.open();
			}));
		})();
	</script>
	<?php
}

function hotel_cms_render_post_cover_meta_box( $post ) {
	wp_nonce_field( 'hotel_cms_save_post_cover', 'hotel_cms_post_cover_nonce' );
	$cover_url = get_post_meta( $post->ID, 'hotel_cover_image_url', true );
	?>
	<p><label for="hotel_cover_image_url"><?php esc_html_e( 'Used when no Featured Image is selected:', 'hotel-cms' ); ?></label><input class="widefat" id="hotel_cover_image_url" name="hotel_cover_image_url" placeholder="https://..." type="url" value="<?php echo esc_attr( $cover_url ); ?>"></p>
	<p><button class="button hotel-post-media-btn" data-target="hotel_cover_image_url" type="button"><?php esc_html_e( 'Select from Media', 'hotel-cms' ); ?></button></p>
	<script>
		(function () {
			document.querySelectorAll('.hotel-post-media-btn').forEach((btn) => btn.addEventListener('click', (e) => {
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				const input = document.getElementById(btn.dataset.target);
				const frame = wp.media({ title: 'Select Cover Photo', button: { text: 'Use Photo' }, multiple: false });
				frame.on('select', () => { const att = frame.state().get('selection').first().toJSON(); if (att && att.url && input) input.value = att.url; });
				frame.open();
			}));
		})();
	</script>
	<?php
}

function hotel_cms_save_room_meta( $post_id ) {
	if ( ! isset( $_POST['hotel_cms_room_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hotel_cms_room_nonce'] ) ), 'hotel_cms_save_room_details' ) ) return;
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) return;
	foreach ( array( 'hotel_room_type', 'hotel_room_price', 'hotel_room_price_unit', 'hotel_room_size', 'hotel_room_guests', 'hotel_room_bed', 'hotel_room_view' ) as $field ) {
		if ( isset( $_POST[ $field ] ) && is_scalar( $_POST[ $field ] ) ) update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
	}
	if ( isset( $_POST['hotel_room_features'] ) && is_scalar( $_POST['hotel_room_features'] ) ) update_post_meta( $post_id, 'hotel_room_features', sanitize_textarea_field( wp_unslash( $_POST['hotel_room_features'] ) ) );
	if ( isset( $_POST['hotel_cover_image_url'] ) && is_scalar( $_POST['hotel_cover_image_url'] ) ) update_post_meta( $post_id, 'hotel_cover_image_url', esc_url_raw( wp_unslash( $_POST['hotel_cover_image_url'] ) ) );
	if ( isset( $_POST['hotel_room_gallery'] ) && is_scalar( $_POST['hotel_room_gallery'] ) ) update_post_meta( $post_id, 'hotel_room_gallery', hotel_cms_sanitize_gallery_urls( wp_unslash( $_POST['hotel_room_gallery'] ) ) );
}
add_action( 'save_post_hotel_room', 'hotel_cms_save_room_meta' );

function hotel_cms_save_experience_meta( $post_id ) {
	if ( ! isset( $_POST['hotel_cms_experience_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hotel_cms_experience_nonce'] ) ), 'hotel_cms_save_experience_details' ) ) return;
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) return;
	foreach ( array( 'hotel_experience_tag', 'hotel_experience_duration', 'hotel_experience_price' ) as $field ) {
		if ( isset( $_POST[ $field ] ) && is_scalar( $_POST[ $field ] ) ) update_post_meta( $post_id, $field, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
	}
	if ( isset( $_POST['hotel_cover_image_url'] ) && is_scalar( $_POST['hotel_cover_image_url'] ) ) update_post_meta( $post_id, 'hotel_cover_image_url', esc_url_raw( wp_unslash( $_POST['hotel_cover_image_url'] ) ) );
}
add_action( 'save_post_hotel_experience', 'hotel_cms_save_experience_meta' );

function hotel_cms_save_post_cover_meta( $post_id ) {
	if ( ! isset( $_POST['hotel_cms_post_cover_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['hotel_cms_post_cover_nonce'] ) ), 'hotel_cms_save_post_cover' ) ) return;
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) return;
	if ( isset( $_POST['hotel_cover_image_url'] ) && is_scalar( $_POST['hotel_cover_image_url'] ) ) update_post_meta( $post_id, 'hotel_cover_image_url', esc_url_raw( wp_unslash( $_POST['hotel_cover_image_url'] ) ) );
}
add_action( 'save_post_post', 'hotel_cms_save_post_cover_meta' );
add_action( 'save_post_page', 'hotel_cms_save_post_cover_meta' );

/**
 * Admin List Columns for Rooms & Services.
 */
function hotel_cms_room_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['room_type']   = __( 'Category', 'hotel-cms' );
			$new['room_price']  = __( 'Price', 'hotel-cms' );
			$new['room_size']   = __( 'Size', 'hotel-cms' );
			$new['room_guests'] = __( 'Capacity', 'hotel-cms' );
		}
	}
	return $new;
}
add_filter( 'manage_hotel_room_posts_columns', 'hotel_cms_room_columns' );

function hotel_cms_room_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'room_type': echo esc_html( get_post_meta( $post_id, 'hotel_room_type', true ) ?: '—' ); break;
		case 'room_price':
			$p = get_post_meta( $post_id, 'hotel_room_price', true );
			$u = get_post_meta( $post_id, 'hotel_room_price_unit', true );
			echo esc_html( $p ? trim( $p . ' ' . $u ) : 'On Request' );
			break;
		case 'room_size': echo esc_html( get_post_meta( $post_id, 'hotel_room_size', true ) ?: '—' ); break;
		case 'room_guests': echo esc_html( get_post_meta( $post_id, 'hotel_room_guests', true ) ?: '—' ); break;
	}
}
add_action( 'manage_hotel_room_posts_custom_column', 'hotel_cms_room_column_content', 10, 2 );

function hotel_cms_experience_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['exp_tag']      = __( 'Category', 'hotel-cms' );
			$new['exp_duration'] = __( 'Timing', 'hotel-cms' );
			$new['exp_price']    = __( 'Rate', 'hotel-cms' );
		}
	}
	return $new;
}
add_filter( 'manage_hotel_experience_posts_columns', 'hotel_cms_experience_columns' );

function hotel_cms_experience_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'exp_tag': echo esc_html( get_post_meta( $post_id, 'hotel_experience_tag', true ) ?: '—' ); break;
		case 'exp_duration': echo esc_html( get_post_meta( $post_id, 'hotel_experience_duration', true ) ?: '—' ); break;
		case 'exp_price': echo esc_html( get_post_meta( $post_id, 'hotel_experience_price', true ) ?: 'On Request' ); break;
	}
}
add_action( 'manage_hotel_experience_posts_custom_column', 'hotel_cms_experience_column_content', 10, 2 );

/**
 * Dashboard Quick Control Center Widget.
 */
function hotel_cms_register_dashboard_widget() {
	wp_add_dashboard_widget( 'hotel_cms_overview_widget', __( 'Hotel Website — Quick Control Center', 'hotel-cms' ), 'hotel_cms_render_dashboard_widget' );
}
add_action( 'wp_dashboard_setup', 'hotel_cms_register_dashboard_widget' );

function hotel_cms_render_dashboard_widget() {
	$rooms_count = wp_count_posts( 'hotel_room' )->publish ?? 0;
	$exp_count   = wp_count_posts( 'hotel_experience' )->publish ?? 0;
	$posts_count = wp_count_posts( 'post' )->publish ?? 0;
	$inq_count   = wp_count_posts( 'hotel_inquiry' )->private ?? 0;
	$is_admin    = current_user_can( 'manage_options' );
	?>
	<ul style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin:0 0 14px;">
		<li style="background:#f6f7f7;padding:10px 12px;border-left:3px solid #c29b59;"><strong><?php echo intval( $rooms_count ); ?></strong> <?php esc_html_e( 'Suites', 'hotel-cms' ); ?></li>
		<li style="background:#f6f7f7;padding:10px 12px;border-left:3px solid #0f231d;"><strong><?php echo intval( $exp_count ); ?></strong> <?php esc_html_e( 'Services', 'hotel-cms' ); ?></li>
		<li style="background:#f6f7f7;padding:10px 12px;border-left:3px solid #c29b59;"><strong><?php echo intval( $posts_count ); ?></strong> <?php esc_html_e( 'Blog Posts', 'hotel-cms' ); ?></li>
		<li style="background:#f6f7f7;padding:10px 12px;border-left:3px solid #0f231d;"><strong><?php echo intval( $inq_count ); ?></strong> <?php esc_html_e( 'Inquiries', 'hotel-cms' ); ?></li>
	</ul>
	<p style="display:flex;flex-wrap:wrap;gap:6px;margin:0;">
		<?php if ( $is_admin ) : ?>
			<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-cms-header' ) ); ?>"><?php esc_html_e( 'Header Menu', 'hotel-cms' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-cms-footer' ) ); ?>"><?php esc_html_e( 'Footer Menus', 'hotel-cms' ); ?></a>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-cms-email' ) ); ?>"><?php esc_html_e( 'Email SMTP', 'hotel-cms' ); ?></a>
		<?php endif; ?>
		<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-cms-seo' ) ); ?>"><?php esc_html_e( 'SEO Manager', 'hotel-cms' ); ?></a>
		<a class="button" href="<?php echo esc_url( admin_url( 'edit.php?post_type=hotel_room' ) ); ?>"><?php esc_html_e( 'Rooms', 'hotel-cms' ); ?></a>
		<a class="button" href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><?php esc_html_e( 'Blog', 'hotel-cms' ); ?></a>
	</p>
	<?php
}

/**
 * Sanitize Menu Builder JSON Arrays cleanly.
 */
function hotel_cms_sanitize_menu_items( $raw, $has_position = false ) {
	if ( is_string( $raw ) ) {
		$decoded = json_decode( wp_unslash( $raw ), true );
	} elseif ( is_array( $raw ) ) {
		$decoded = $raw;
	} else {
		return array();
	}

	if ( ! is_array( $decoded ) ) {
		return array();
	}

	$clean = array();
	foreach ( $decoded as $item ) {
		if ( ! is_array( $item ) ) continue;
		$label = isset( $item['label'] ) ? sanitize_text_field( (string) $item['label'] ) : '';
		$url   = isset( $item['url'] ) ? trim( (string) $item['url'] ) : '';
		if ( '' === $label || '' === $url ) continue;

		// Allow internal React paths (/rooms, /page/xyz, /#questions) or full http(s) URLs.
		if ( '/' === substr( $url, 0, 1 ) || '#' === substr( $url, 0, 1 ) ) {
			$url = sanitize_text_field( $url );
		} else {
			$url = esc_url_raw( $url );
		}
		if ( '' === $url ) continue;

		$entry = array(
			'label'   => $label,
			'url'     => $url,
			'new_tab' => ! empty( $item['new_tab'] ),
		);
		if ( $has_position ) {
			$pos               = isset( $item['position'] ) && 'right' === $item['position'] ? 'right' : 'left';
			$entry['position'] = $pos;
		}
		$clean[] = $entry;
	}

	return $clean;
}

/**
 * Sanitize Public Settings (Respects SEO-only users too so SEO Team can save SEO fields safely).
 */
function hotel_cms_sanitize_settings( $input ) {
	$defaults = hotel_cms_default_settings();

	if ( isset( $_POST['hotel_cms_reset_defaults'] ) && current_user_can( 'manage_options' ) ) {
		add_settings_error( 'hotel_cms_settings', 'hotel_cms_reset', __( 'All Hotel Website settings have been restored to luxury defaults.', 'hotel-cms' ), 'updated' );
		return $defaults;
	}

	$input          = is_array( $input ) ? $input : array();
	$output         = hotel_cms_get_settings();
	$all_fields     = hotel_cms_all_setting_fields();
	$font_choices   = hotel_cms_font_choices();
	$robots_choices = array( 'index, follow', 'noindex, follow', 'noindex, nofollow' );
	$is_admin       = current_user_can( 'manage_options' );

	// Handle unchecked checkboxes cleanly for whichever admin page was submitted.
	$pages        = hotel_cms_setting_pages();
	$current_page = isset( $_POST['hotel_cms_current_page'] ) ? sanitize_key( wp_unslash( $_POST['hotel_cms_current_page'] ) ) : '';
	if ( $is_admin && $current_page && isset( $pages[ $current_page ] ) ) {
		foreach ( $pages[ $current_page ]['groups'] as $grp ) {
			foreach ( $grp['fields'] as $fkey => $fmeta ) {
				if ( 'checkbox' === $fmeta['type'] ) {
					$output[ $fkey ] = ! empty( $input[ $fkey ] ) ? '1' : '0';
				}
			}
		}
	}

	foreach ( $all_fields as $key => $field ) {
		if ( ! isset( $input[ $key ] ) ) {
			continue;
		}

		// Non-admin SEO Team members can ONLY modify seo_* fields.
		if ( ! $is_admin && 0 !== strpos( $key, 'seo_' ) ) {
			continue;
		}

		if ( 'menu_builder' === $field['type'] ) {
			$output[ $key ] = hotel_cms_sanitize_menu_items( $input[ $key ], ! empty( $field['has_position'] ) );
			continue;
		}

		if ( 'checkbox' === $field['type'] ) {
			$output[ $key ] = ! empty( $input[ $key ] ) ? '1' : '0';
			continue;
		}

		if ( ! is_scalar( $input[ $key ] ) ) {
			continue;
		}

		$raw = (string) $input[ $key ];
		switch ( $field['type'] ) {
			case 'textarea': $output[ $key ] = sanitize_textarea_field( $raw ); break;
			case 'email':    $output[ $key ] = '' === trim( $raw ) ? '' : sanitize_email( $raw ); break;
			case 'url':
			case 'image':
			case 'video':    $output[ $key ] = '' === trim( $raw ) ? '' : esc_url_raw( $raw ); break;
			case 'color':
				$color = sanitize_hex_color( $raw );
				if ( $color ) $output[ $key ] = $color;
				break;
			case 'font':
				if ( in_array( $raw, $font_choices, true ) ) $output[ $key ] = $raw;
				break;
			case 'robots':
				if ( in_array( $raw, $robots_choices, true ) ) $output[ $key ] = $raw;
				break;
			case 'select':
				if ( isset( $field['options'] ) && array_key_exists( $raw, $field['options'] ) ) {
					$output[ $key ] = $raw;
				}
				break;
			case 'range':
				if ( is_numeric( $raw ) ) {
					$num = (float) $raw;
					if ( isset( $field['min'] ) && $num < (float) $field['min'] ) $num = (float) $field['min'];
					if ( isset( $field['max'] ) && $num > (float) $field['max'] ) $num = (float) $field['max'];
					$output[ $key ] = (string) $num;
				}
				break;
			default:
				$output[ $key ] = sanitize_text_field( $raw );
				break;
		}
	}

	return $output;
}

/**
 * Allow SEO Manager / Editor to save hotel_cms_settings_group options via options.php.
 */
function hotel_cms_option_page_capability( $capability ) {
	return current_user_can( 'hotel_manage_seo' ) ? 'hotel_manage_seo' : $capability;
}
add_filter( 'option_page_capability_hotel_cms_settings_group', 'hotel_cms_option_page_capability' );

function hotel_cms_sanitize_smtp_settings( $input ) {
	$existing = hotel_cms_get_smtp_settings();
	$input    = is_array( $input ) ? $input : array();
	$output   = $existing;

	$output['smtp_enabled']              = ! empty( $input['smtp_enabled'] ) ? '1' : '0';
	$output['inquiry_autoreply_enabled'] = ! empty( $input['inquiry_autoreply_enabled'] ) ? '1' : '0';
	$output['smtp_username']             = isset( $input['smtp_username'] ) ? sanitize_email( (string) $input['smtp_username'] ) : '';
	$output['smtp_host']                 = isset( $input['smtp_host'] ) && '' !== trim( (string) $input['smtp_host'] ) ? sanitize_text_field( (string) $input['smtp_host'] ) : 'smtp.gmail.com';
	$output['smtp_port']                 = isset( $input['smtp_port'] ) && absint( $input['smtp_port'] ) ? (string) absint( $input['smtp_port'] ) : '587';
	$output['smtp_encryption']           = isset( $input['smtp_encryption'] ) && in_array( $input['smtp_encryption'], array( 'tls', 'ssl' ), true ) ? $input['smtp_encryption'] : 'tls';
	$output['smtp_from_name']            = isset( $input['smtp_from_name'] ) ? sanitize_text_field( (string) $input['smtp_from_name'] ) : '';
	$output['inquiry_email_subject']     = isset( $input['inquiry_email_subject'] ) ? sanitize_text_field( (string) $input['inquiry_email_subject'] ) : '';
	$output['inquiry_success_message']   = isset( $input['inquiry_success_message'] ) ? sanitize_textarea_field( (string) $input['inquiry_success_message'] ) : '';
	$output['inquiry_autoreply_subject'] = isset( $input['inquiry_autoreply_subject'] ) ? sanitize_text_field( (string) $input['inquiry_autoreply_subject'] ) : '';
	$output['inquiry_autoreply_body']    = isset( $input['inquiry_autoreply_body'] ) ? sanitize_textarea_field( (string) $input['inquiry_autoreply_body'] ) : '';

	if ( isset( $input['inquiry_recipient_email'] ) ) {
		$raw_list = array_filter( array_map( 'trim', explode( ',', (string) $input['inquiry_recipient_email'] ) ) );
		$clean    = array();
		foreach ( $raw_list as $addr ) {
			$e = sanitize_email( $addr );
			if ( is_email( $e ) ) $clean[] = $e;
		}
		$output['inquiry_recipient_email'] = implode( ', ', $clean );
	}

	if ( isset( $input['smtp_password'] ) && '' !== trim( (string) $input['smtp_password'] ) ) {
		$output['smtp_password'] = preg_replace( '/\s+/', '', trim( (string) $input['smtp_password'] ) );
	}

	return $output;
}

function hotel_cms_register_settings() {
	register_setting( 'hotel_cms_settings_group', 'hotel_cms_settings', array( 'type' => 'array', 'sanitize_callback' => 'hotel_cms_sanitize_settings', 'default' => hotel_cms_default_settings() ) );
	register_setting( 'hotel_cms_smtp_group', 'hotel_cms_smtp_settings', array( 'type' => 'array', 'sanitize_callback' => 'hotel_cms_sanitize_smtp_settings', 'default' => hotel_cms_default_smtp_settings() ) );
}
add_action( 'admin_init', 'hotel_cms_register_settings' );

/**
 * Top-level "Hotel Website" menu + separate submenus (SEO Manager open to SEO Team role too).
 */
function hotel_cms_add_admin_menus() {
	$pages    = hotel_cms_setting_pages();
	$is_admin = current_user_can( 'manage_options' );
	$top_slug = $is_admin ? 'hotel-cms-settings' : 'hotel-cms-seo';
	$top_cap  = $is_admin ? 'manage_options' : 'hotel_manage_seo';

	add_menu_page(
		__( 'Hotel Website', 'hotel-cms' ),
		__( 'Hotel Website', 'hotel-cms' ),
		$top_cap,
		$top_slug,
		'hotel_cms_render_settings_page',
		'dashicons-building',
		25
	);

	if ( $is_admin ) {
		foreach ( $pages as $slug => $config ) {
			if ( 'hotel-cms-seo' === $slug ) continue;
			add_submenu_page( $top_slug, $config['page_title'], $config['menu_title'], 'manage_options', $slug, 'hotel_cms_render_settings_page' );
		}
		add_submenu_page( $top_slug, __( 'Form & Email (SMTP)', 'hotel-cms' ), __( 'Form & Email (SMTP)', 'hotel-cms' ), 'manage_options', 'hotel-cms-email', 'hotel_cms_render_smtp_page' );
	}

	add_submenu_page( $top_slug, $pages['hotel-cms-seo']['page_title'], $pages['hotel-cms-seo']['menu_title'], 'hotel_manage_seo', 'hotel-cms-seo', 'hotel_cms_render_settings_page' );
}
add_action( 'admin_menu', 'hotel_cms_add_admin_menus' );

function hotel_cms_enqueue_admin_assets( $hook ) {
	global $post_type;
	$is_hotel_screen = false !== strpos( (string) $hook, 'hotel-cms-' );
	if ( $is_hotel_screen || in_array( $post_type, array( 'hotel_room', 'hotel_experience', 'post', 'page' ), true ) ) {
		wp_enqueue_media();
	}
	if ( $is_hotel_screen ) {
		wp_enqueue_style(
			'hotel-cms-luxury-fonts',
			'https://fonts.googleapis.com/css2?family=Bodoni+Moda:wght@400;500;600&family=Cinzel:wght@400;500;600&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=DM+Sans:wght@400;500;600&family=Lato:wght@400;700&family=Montserrat:wght@400;500;600&family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
			array(),
			'7.0.0'
		);
	}
}
add_action( 'admin_enqueue_scripts', 'hotel_cms_enqueue_admin_assets' );

function hotel_cms_handle_test_email() {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( esc_html__( 'Insufficient permissions.', 'hotel-cms' ) );
	check_admin_referer( 'hotel_cms_send_test_email' );

	$smtp      = hotel_cms_get_smtp_settings();
	$recipient = $smtp['inquiry_recipient_email'] ?: ( $smtp['smtp_username'] ?: get_option( 'admin_email' ) );
	$mail_err  = '';

	$capture_error = function ( $wp_error ) use ( &$mail_err ) {
		if ( is_wp_error( $wp_error ) ) $mail_err = $wp_error->get_error_message();
	};
	add_action( 'wp_mail_failed', $capture_error );

	$sent = wp_mail( $recipient, __( 'Test Email — Hotel Website SMTP Working', 'hotel-cms' ), "Hello!\n\nYour Hotel Website Form & SMTP Email configuration is working properly." );
	remove_action( 'wp_mail_failed', $capture_error );

	$redirect = admin_url( 'admin.php?page=hotel-cms-email' );
	if ( $sent ) {
		delete_option( 'hotel_cms_last_mail_error' );
		$redirect = add_query_arg( array( 'test_email' => 'sent', 'to' => rawurlencode( $recipient ) ), $redirect );
	} else {
		$redirect = add_query_arg( array( 'test_email' => 'failed', 'err' => rawurlencode( $mail_err ?: 'Check Gmail & App Password.' ) ), $redirect );
	}
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_action_hotel_cms_send_test_email', 'hotel_cms_handle_test_email' );

/**
 * Available Quick-Pick Pages for Menu Builders (React routes + Published WordPress Pages).
 */
function hotel_cms_get_quick_menu_choices() {
	$choices = array(
		array( 'label' => 'Home', 'url' => '/' ),
		array( 'label' => 'Suites & Rooms', 'url' => '/rooms' ),
		array( 'label' => 'Services & Experiences', 'url' => '/experiences' ),
		array( 'label' => 'Journal / Blog', 'url' => '/blog' ),
		array( 'label' => 'Our Story (About)', 'url' => '/about' ),
		array( 'label' => 'Contact / Reserve', 'url' => '/contact' ),
		array( 'label' => 'Frequently Asked Questions', 'url' => '/#questions' ),
	);

	$wp_pages = get_pages( array( 'post_status' => 'publish', 'sort_column' => 'post_title' ) );
	foreach ( $wp_pages as $p ) {
		if ( in_array( $p->post_name, array( 'about', 'contact' ), true ) ) continue;
		$choices[] = array(
			'label' => $p->post_title . ' (WP Page)',
			'url'   => '/page/' . $p->post_name,
			'clean' => $p->post_title,
		);
	}

	return $choices;
}

function hotel_cms_render_admin_header_and_tabs( $active_slug, $title, $description ) {
	$pages        = hotel_cms_setting_pages();
	$settings     = hotel_cms_get_settings();
	$smtp         = hotel_cms_get_smtp_settings();
	$is_admin     = current_user_can( 'manage_options' );
	$frontend_url = defined( 'HOTEL_FRONTEND_ORIGIN' ) ? HOTEL_FRONTEND_ORIGIN : 'http://localhost:3000';
	$smtp_ready   = '1' === (string) $smtp['smtp_enabled'] && ! empty( $smtp['smtp_username'] ) && ! empty( $smtp['smtp_password'] );
	?>
	<div class="hotel-studio-hero">
		<div class="hotel-studio-hero__top">
			<div class="hotel-studio-hero__identity">
				<span class="hotel-studio-badge">◆ <?php esc_html_e( 'LUXURY HOTEL STUDIO · v7.0', 'hotel-cms' ); ?></span>
				<h1><?php echo esc_html( $title ); ?></h1>
				<p><?php echo esc_html( $description ); ?></p>
			</div>
			<div class="hotel-studio-hero__right">
				<div class="hotel-studio-actions">
					<a class="hotel-studio-btn hotel-studio-btn--gold" href="<?php echo esc_url( $frontend_url ); ?>" target="_blank" rel="noreferrer">
						<?php esc_html_e( 'Open Live Website', 'hotel-cms' ); ?> ↗
					</a>
					<?php if ( $is_admin ) : ?>
						<a class="hotel-studio-btn hotel-studio-btn--ghost" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-cms-email' ) ); ?>">
							<span class="hotel-studio-dot <?php echo $smtp_ready ? 'is-ok' : 'is-warn'; ?>"></span>
							<?php echo $smtp_ready ? esc_html__( 'SMTP Active', 'hotel-cms' ) : esc_html__( 'Setup Email', 'hotel-cms' ); ?>
						</a>
					<?php endif; ?>
				</div>
				<div class="hotel-studio-swatches" title="<?php esc_attr_e( 'Current Brand Palette', 'hotel-cms' ); ?>">
					<span style="background: <?php echo esc_attr( $settings['paper_color'] ); ?>;"></span>
					<span style="background: <?php echo esc_attr( $settings['accent_color'] ); ?>;"></span>
					<span style="background: <?php echo esc_attr( $settings['dark_color'] ); ?>;"></span>
					<span style="background: <?php echo esc_attr( $settings['header_bg_color'] ); ?>;"></span>
					<span style="background: <?php echo esc_attr( $settings['footer_bg_color'] ); ?>;"></span>
				</div>
			</div>
		</div>

		<nav class="hotel-studio-nav" aria-label="Hotel CMS Navigation">
			<?php if ( $is_admin ) : ?>
				<?php foreach ( $pages as $slug => $config ) : ?>
					<?php if ( 'hotel-cms-seo' === $slug ) continue; ?>
					<a class="hotel-studio-nav__item <?php echo $slug === $active_slug ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $slug ) ); ?>">
						<?php echo esc_html( $config['menu_title'] ); ?>
					</a>
				<?php endforeach; ?>
				<a class="hotel-studio-nav__item <?php echo 'hotel-cms-email' === $active_slug ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-cms-email' ) ); ?>">
					<?php esc_html_e( 'Form & Email (SMTP)', 'hotel-cms' ); ?>
				</a>
			<?php endif; ?>
			<a class="hotel-studio-nav__item hotel-studio-nav__item--seo <?php echo 'hotel-cms-seo' === $active_slug ? 'is-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=hotel-cms-seo' ) ); ?>">
				<?php esc_html_e( 'SEO Manager (Team)', 'hotel-cms' ); ?>
			</a>
		</nav>
	</div>

	<?php if ( 'hotel-cms-settings' === $active_slug && $is_admin ) : ?>
		<?php
		$rooms_count = wp_count_posts( 'hotel_room' )->publish ?? 0;
		$exp_count   = wp_count_posts( 'hotel_experience' )->publish ?? 0;
		$posts_count = wp_count_posts( 'post' )->publish ?? 0;
		$pages_count = wp_count_posts( 'page' )->publish ?? 0;
		$inq_count   = wp_count_posts( 'hotel_inquiry' )->private ?? 0;
		?>
		<div class="hotel-studio-kpis">
			<a class="hotel-studio-kpi" href="<?php echo esc_url( admin_url( 'edit.php?post_type=hotel_room' ) ); ?>">
				<span class="hotel-studio-kpi__label"><?php esc_html_e( 'Suites & Rooms', 'hotel-cms' ); ?></span>
				<strong class="hotel-studio-kpi__num"><?php echo intval( $rooms_count ); ?></strong>
				<span class="hotel-studio-kpi__cta"><?php esc_html_e( 'Manage Suites →', 'hotel-cms' ); ?></span>
			</a>
			<a class="hotel-studio-kpi" href="<?php echo esc_url( admin_url( 'edit.php?post_type=hotel_experience' ) ); ?>">
				<span class="hotel-studio-kpi__label"><?php esc_html_e( 'Hotel Services', 'hotel-cms' ); ?></span>
				<strong class="hotel-studio-kpi__num"><?php echo intval( $exp_count ); ?></strong>
				<span class="hotel-studio-kpi__cta"><?php esc_html_e( 'Manage Services →', 'hotel-cms' ); ?></span>
			</a>
			<a class="hotel-studio-kpi" href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">
				<span class="hotel-studio-kpi__label"><?php esc_html_e( 'Journal Articles', 'hotel-cms' ); ?></span>
				<strong class="hotel-studio-kpi__num"><?php echo intval( $posts_count ); ?></strong>
				<span class="hotel-studio-kpi__cta"><?php esc_html_e( 'Manage Blog →', 'hotel-cms' ); ?></span>
			</a>
			<a class="hotel-studio-kpi" href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">
				<span class="hotel-studio-kpi__label"><?php esc_html_e( 'Custom WP Pages', 'hotel-cms' ); ?></span>
				<strong class="hotel-studio-kpi__num"><?php echo intval( $pages_count ); ?></strong>
				<span class="hotel-studio-kpi__cta"><?php esc_html_e( 'Add / Edit Pages →', 'hotel-cms' ); ?></span>
			</a>
			<a class="hotel-studio-kpi hotel-studio-kpi--accent" href="<?php echo esc_url( admin_url( 'edit.php?post_type=hotel_inquiry' ) ); ?>">
				<span class="hotel-studio-kpi__label"><?php esc_html_e( 'Guest Inquiries', 'hotel-cms' ); ?></span>
				<strong class="hotel-studio-kpi__num"><?php echo intval( $inq_count ); ?></strong>
				<span class="hotel-studio-kpi__cta"><?php esc_html_e( 'Open Inbox →', 'hotel-cms' ); ?></span>
			</a>
		</div>
	<?php endif; ?>
	<?php
}

function hotel_cms_render_admin_styles() {
	?>
	<style>
		.hotel-cms-admin { max-width: 1260px; font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #18211d; padding-bottom: 90px; }
		.hotel-studio-hero { margin: 18px 0 22px; background: radial-gradient(circle at 88% 12%, rgba(200, 162, 90, 0.2), transparent 42%), linear-gradient(135deg, #0b1915 0%, #142b23 58%, #0e201a 100%); border: 1px solid rgba(200, 162, 90, 0.35); border-radius: 12px; color: #f6f2e9; box-shadow: 0 22px 50px -24px rgba(10, 24, 19, 0.55); overflow: hidden; }
		.hotel-studio-hero__top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 20px; padding: 26px 30px 22px; }
		.hotel-studio-badge { display: inline-block; margin-bottom: 8px; padding: 4px 10px; border-radius: 999px; background: rgba(200, 162, 90, 0.16); border: 1px solid rgba(200, 162, 90, 0.4); color: #e4c788; font-size: 10.5px; font-weight: 700; letter-spacing: 0.18em; }
		.hotel-studio-hero h1 { color: #ffffff; margin: 0 0 8px; font-family: "Cormorant Garamond", Georgia, serif; font-size: 32px; font-weight: 500; line-height: 1.1; padding: 0; }
		.hotel-studio-hero p { color: rgba(246, 242, 233, 0.8); margin: 0; max-width: 680px; font-size: 13.5px; line-height: 1.6; }
		.hotel-studio-hero__right { display: flex; flex-direction: column; align-items: flex-end; gap: 14px; }
		.hotel-studio-actions { display: flex; flex-wrap: wrap; gap: 10px; }
		.hotel-studio-btn { display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px; border-radius: 7px; font-size: 12.5px; font-weight: 600; text-decoration: none; transition: all 0.2s ease; letter-spacing: 0.03em; }
		.hotel-studio-btn--gold { background: linear-gradient(135deg, #c9a45c 0%, #dfc080 100%); color: #0b1915 !important; border: 1px solid #dfc080; }
		.hotel-studio-btn--gold:hover { filter: brightness(1.06); transform: translateY(-1px); }
		.hotel-studio-btn--ghost { background: rgba(255, 255, 255, 0.08); color: #f6f2e9 !important; border: 1px solid rgba(255, 255, 255, 0.2); }
		.hotel-studio-btn--ghost:hover { background: rgba(255, 255, 255, 0.14); }
		.hotel-studio-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
		.hotel-studio-dot.is-ok { background: #34d399; box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.25); }
		.hotel-studio-dot.is-warn { background: #fbbf24; box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.25); }
		.hotel-studio-swatches { display: flex; gap: 7px; padding: 6px 10px; border-radius: 999px; background: rgba(0, 0, 0, 0.28); border: 1px solid rgba(255, 255, 255, 0.12); }
		.hotel-studio-swatches span { width: 22px; height: 22px; border-radius: 50%; border: 2px solid rgba(255, 255, 255, 0.55); display: inline-block; }
		.hotel-studio-nav { display: flex; flex-wrap: wrap; gap: 6px; padding: 12px 22px; background: rgba(0, 0, 0, 0.28); border-top: 1px solid rgba(255, 255, 255, 0.1); }
		.hotel-studio-nav__item { padding: 8px 13px; border-radius: 7px; color: rgba(246, 242, 233, 0.8); text-decoration: none; font-size: 12.5px; font-weight: 500; transition: all 0.18s ease; }
		.hotel-studio-nav__item:hover { background: rgba(255, 255, 255, 0.1); color: #fff; }
		.hotel-studio-nav__item.is-active { background: #fcfaf5; color: #0b1915; font-weight: 700; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18); }
		.hotel-studio-nav__item--seo.is-active { background: #e8f1fb; color: #0f3d75; }

		.hotel-studio-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 22px; }
		.hotel-studio-kpi { display: flex; flex-direction: column; gap: 6px; padding: 18px 20px; background: #ffffff; border: 1px solid #e4e1d8; border-radius: 10px; text-decoration: none; color: #18211d; box-shadow: 0 6px 20px -14px rgba(15, 35, 29, 0.22); transition: all 0.2s ease; }
		.hotel-studio-kpi:hover { transform: translateY(-2px); border-color: #c29b59; box-shadow: 0 12px 28px -16px rgba(15, 35, 29, 0.32); }
		.hotel-studio-kpi--accent { background: linear-gradient(145deg, #fcfaf5 0%, #f5efe0 100%); border-color: rgba(194, 155, 89, 0.55); }
		.hotel-studio-kpi__label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.12em; color: #646b66; }
		.hotel-studio-kpi__num { font-family: "Cormorant Garamond", Georgia, serif; font-size: 36px; line-height: 1; font-weight: 600; color: #0f231d; }
		.hotel-studio-kpi__cta { font-size: 12px; font-weight: 600; color: #9c7938; }

		.hotel-studio-preview { margin-bottom: 24px; border-radius: 12px; overflow: hidden; border: 1px solid #dedad0; box-shadow: 0 16px 36px -22px rgba(15, 35, 29, 0.35); background: #fff; }
		.hotel-studio-preview__bar { display: flex; justify-content: space-between; align-items: center; padding: 11px 18px; background: #14221d; color: #e4c788; font-size: 11px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; }
		.hotel-studio-preview__stage { transition: background 0.2s ease, color 0.2s ease; }
		.hotel-studio-preview__topbar { display: flex; justify-content: space-between; padding: 7px 24px; font-size: 10px; letter-spacing: 0.16em; text-transform: uppercase; }
		.hotel-studio-preview__header { display: flex; justify-content: space-between; align-items: center; gap: 16px; padding: 14px 24px; border-bottom: 1px solid rgba(0, 0, 0, 0.08); }
		.hotel-studio-preview__brand { display: inline-flex; align-items: center; gap: 10px; }
		.hotel-studio-preview__logo { display: block; width: auto; object-fit: contain; }
		.hotel-studio-preview__nav { display: flex; gap: 18px; text-transform: uppercase; font-weight: 600; }
		.hotel-studio-preview__body { padding: 30px 28px; display: grid; grid-template-columns: 1.3fr 0.7fr; gap: 24px; align-items: center; }
		.hotel-studio-preview__eyebrow { text-transform: uppercase; font-weight: 600; margin-bottom: 10px; }
		.hotel-studio-preview__h1 { margin: 0 0 12px; line-height: 1.05; }
		.hotel-studio-preview__p { margin: 0 0 18px; max-width: 520px; }
		.hotel-studio-preview__btns { display: flex; flex-wrap: wrap; gap: 12px; }
		.hotel-studio-preview__btn { padding: 11px 22px; font-size: 10.5px; font-weight: 600; text-transform: uppercase; border: 1px solid transparent; display: inline-block; }
		.hotel-studio-preview__card { padding: 20px; border: 1px solid rgba(0, 0, 0, 0.08); }
		.hotel-studio-preview__footer-bar { display: flex; justify-content: space-between; align-items: center; padding: 14px 24px; font-size: 12px; }

		.hotel-cms-form { background: transparent; border: 0; padding: 0; box-shadow: none; }
		.hotel-cms-card { margin-bottom: 22px; border: 1px solid #e2dfd7; border-radius: 12px; overflow: hidden; background: #ffffff; box-shadow: 0 8px 26px -18px rgba(15, 35, 29, 0.22); }
		.hotel-cms-card--seo { border-left: 4px solid #2271b1; }
		.hotel-cms-card__head { padding: 15px 22px; background: linear-gradient(90deg, #faf8f3 0%, #ffffff 100%); border-bottom: 1px solid #ece8df; font-size: 15px; font-weight: 700; color: #0f231d; display: flex; justify-content: space-between; align-items: center; }
		.hotel-cms-card__body { padding: 10px 22px 18px; }
		.hotel-cms-card__body .form-table { margin-top: 0; }
		.hotel-cms-card__body .form-table th { width: 280px; padding: 15px 16px 15px 0; font-size: 13px; font-weight: 600; color: #24302a; }
		.hotel-cms-card__body .form-table td { padding: 12px 0; }
		.hotel-cms-card__body input[type="text"], .hotel-cms-card__body input[type="url"], .hotel-cms-card__body input[type="email"], .hotel-cms-card__body input[type="password"], .hotel-cms-card__body input[type="number"], .hotel-cms-card__body select, .hotel-cms-card__body textarea { border-color: #d6d2c7; border-radius: 6px; padding: 6px 10px; box-shadow: none; }
		.hotel-cms-card__body input:focus, .hotel-cms-card__body select:focus, .hotel-cms-card__body textarea:focus { border-color: #c29b59; box-shadow: 0 0 0 2px rgba(194, 155, 89, 0.22); }

		.hotel-cms-presets, .hotel-cms-callout { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; padding: 16px 20px; margin-bottom: 20px; background: #ffffff; border: 1px solid #e4e0d5; border-left: 4px solid #c29b59; border-radius: 10px; box-shadow: 0 4px 16px -12px rgba(15, 35, 29, 0.18); }
		.hotel-cms-preset-btn { border-radius: 999px !important; padding: 4px 14px !important; border-color: #d4cbb8 !important; background: #fcfaf5 !important; color: #18211d !important; font-weight: 600 !important; }
		.hotel-cms-preset-btn:hover { background: #0f231d !important; color: #f6f2e9 !important; border-color: #0f231d !important; }

		.hotel-cms-color-field { display: inline-flex; align-items: center; gap: 10px; padding: 4px 8px 4px 4px; border: 1px solid #dcd8cd; border-radius: 8px; background: #fcfaf5; }
		.hotel-cms-color-picker { width: 42px; height: 34px; padding: 0; border: 0; border-radius: 6px; cursor: pointer; background: transparent; }
		.hotel-cms-color-hex { width: 88px; border: 0 !important; background: transparent !important; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-weight: 600; text-transform: uppercase; }

		.hotel-cms-range-field { display: flex; align-items: center; gap: 14px; max-width: 440px; }
		.hotel-cms-range-slider { flex: 1; accent-color: #c29b59; cursor: pointer; height: 6px; }
		.hotel-cms-range-pill { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border: 1px solid #d6d2c7; border-radius: 7px; background: #fcfaf5; }
		.hotel-cms-range-num { width: 62px !important; border: 0 !important; background: transparent !important; padding: 2px 4px !important; text-align: right; font-weight: 700; font-family: ui-monospace, monospace; }
		.hotel-cms-range-unit { font-size: 11px; font-weight: 700; color: #7b776d; text-transform: uppercase; }

		.hotel-cms-image-controls { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
		.hotel-cms-image-preview { margin-top: 10px; display: inline-block; }
		.hotel-cms-image-preview img { max-width: 260px; max-height: 110px; object-fit: contain; border-radius: 6px; border: 1px solid #dcdcde; display: block; padding: 6px; background: #fff; }
		.hotel-cms-image-preview--dark img { background: #0b1915; border-color: #253a32; padding: 12px 18px; }
		.hotel-cms-image-preview--checker img { background-image: linear-gradient(45deg, #eee 25%, transparent 25%), linear-gradient(-45deg, #eee 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #eee 75%), linear-gradient(-45deg, transparent 75%, #eee 75%); background-size: 14px 14px; background-position: 0 0, 0 7px, 7px -7px, -7px 0; padding: 10px 14px; }

		.hotel-cms-form__actions { position: sticky; bottom: 16px; z-index: 40; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-top: 24px; padding: 14px 22px; background: rgba(11, 25, 21, 0.96); backdrop-filter: blur(12px); border: 1px solid rgba(200, 162, 90, 0.45); border-radius: 12px; box-shadow: 0 20px 44px -16px rgba(0, 0, 0, 0.48); color: #f6f2e9; }
		.hotel-cms-form__actions .button-primary { background: linear-gradient(135deg, #c9a45c 0%, #dfc080 100%) !important; border-color: #dfc080 !important; color: #0b1915 !important; font-weight: 700 !important; padding: 4px 22px !important; min-height: 38px; border-radius: 7px; text-shadow: none !important; }
		.hotel-cms-form__actions .button-primary:hover { filter: brightness(1.06); }
		.hotel-cms-form__actions .button-secondary, .hotel-cms-form__actions a.button { background: rgba(255, 255, 255, 0.1) !important; border-color: rgba(255, 255, 255, 0.25) !important; color: #f6f2e9 !important; border-radius: 7px; min-height: 38px; line-height: 36px; }
		.hotel-cms-form__actions .button-secondary:hover, .hotel-cms-form__actions a.button:hover { background: rgba(255, 255, 255, 0.18) !important; }

		.hotel-menu-builder { max-width: 840px; }
		.hotel-menu-builder__toolbar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-bottom: 12px; padding: 12px 14px; background: #faf8f3; border: 1px solid #e2dfd7; border-radius: 8px; }
		.hotel-menu-builder__rows { display: flex; flex-direction: column; gap: 8px; }
		.hotel-menu-row { display: grid; grid-template-columns: 1.1fr 1.3fr auto auto auto; gap: 8px; align-items: center; padding: 10px 12px; background: #fff; border: 1px solid #dcd8cd; border-radius: 8px; }
		.hotel-menu-row--no-pos { grid-template-columns: 1.2fr 1.4fr auto auto; }
		.hotel-menu-row input[type="text"] { width: 100%; }
		.hotel-menu-row__actions { display: inline-flex; gap: 4px; }
		.hotel-menu-row__actions button { min-width: 28px; padding: 0 6px; border-radius: 5px; }
		@media (max-width: 900px) {
			.hotel-studio-preview__body { grid-template-columns: 1fr; }
			.hotel-studio-hero__right { align-items: flex-start; }
		}
	</style>
	<?php
}

function hotel_cms_render_smtp_page() {
	if ( ! current_user_can( 'manage_options' ) ) return;
	$smtp            = hotel_cms_get_smtp_settings();
	$test_url        = wp_nonce_url( admin_url( 'admin.php?action=hotel_cms_send_test_email' ), 'hotel_cms_send_test_email' );
	$last_mail_error = get_option( 'hotel_cms_last_mail_error', '' );
	?>
	<div class="wrap hotel-cms-admin">
		<?php hotel_cms_render_admin_header_and_tabs( 'hotel-cms-email', __( 'Form & Email Delivery (Gmail / SMTP App Password)', 'hotel-cms' ), __( 'Add your Gmail address and Google App Password once. Every website form enquiry will be sent directly to your inbox and saved in Inquiries.', 'hotel-cms' ) ); ?>
		<?php settings_errors(); ?>

		<?php if ( ! empty( $last_mail_error ) && ! isset( $_GET['test_email'] ) ) : ?>
			<div class="notice notice-warning is-dismissible"><p><strong><?php esc_html_e( 'Last form email error:', 'hotel-cms' ); ?></strong> <?php echo esc_html( $last_mail_error ); ?></p></div>
		<?php endif; ?>
		<?php if ( isset( $_GET['test_email'] ) && 'sent' === $_GET['test_email'] ) : ?>
			<div class="notice notice-success is-dismissible"><p><strong><?php esc_html_e( 'Test email sent successfully!', 'hotel-cms' ); ?></strong> <?php echo esc_html( sprintf( __( 'Check inbox: %s', 'hotel-cms' ), isset( $_GET['to'] ) ? sanitize_text_field( wp_unslash( $_GET['to'] ) ) : '' ) ); ?></p></div>
		<?php elseif ( isset( $_GET['test_email'] ) && 'failed' === $_GET['test_email'] ) : ?>
			<div class="notice notice-error is-dismissible"><p><strong><?php esc_html_e( 'Test email failed:', 'hotel-cms' ); ?></strong> <?php echo esc_html( isset( $_GET['err'] ) ? sanitize_text_field( wp_unslash( $_GET['err'] ) ) : '' ); ?></p></div>
		<?php endif; ?>

		<form action="options.php" method="post" class="hotel-cms-form">
			<?php settings_fields( 'hotel_cms_smtp_group' ); ?>
			<div class="hotel-cms-callout"><span><strong><?php esc_html_e( 'Quick Gmail Setup:', 'hotel-cms' ); ?></strong> <?php esc_html_e( 'Turn on 2-Step Verification in Google Account → create an App Password → enter Gmail & App Password below → Save → click "Send Test Email Now".', 'hotel-cms' ); ?></span></div>
			<div class="hotel-cms-card">
				<div class="hotel-cms-card__head"><span><?php esc_html_e( '1. Gmail / SMTP Mail Server Credentials (Private & Encrypted in DB)', 'hotel-cms' ); ?></span></div>
				<div class="hotel-cms-card__body">
					<table class="form-table" role="presentation">
						<tbody>
							<tr><th scope="row"><?php esc_html_e( 'Enable SMTP Email Delivery', 'hotel-cms' ); ?></th><td><label><input name="hotel_cms_smtp_settings[smtp_enabled]" type="checkbox" value="1" <?php checked( $smtp['smtp_enabled'], '1' ); ?>> <?php esc_html_e( 'Send all website form submissions via SMTP', 'hotel-cms' ); ?></label></td></tr>
							<tr><th scope="row"><label for="smtp_username"><?php esc_html_e( 'Your Email Address (Gmail / SMTP)', 'hotel-cms' ); ?></label></th><td><input class="regular-text" id="smtp_username" name="hotel_cms_smtp_settings[smtp_username]" placeholder="yourhotel@gmail.com" type="email" value="<?php echo esc_attr( $smtp['smtp_username'] ); ?>"></td></tr>
							<tr><th scope="row"><label for="smtp_password"><?php esc_html_e( 'App Password', 'hotel-cms' ); ?></label></th><td><input autocomplete="new-password" class="regular-text" id="smtp_password" name="hotel_cms_smtp_settings[smtp_password]" placeholder="<?php echo ! empty( $smtp['smtp_password'] ) ? '•••••••••••••••• (Saved — leave blank to keep)' : 'xxxx xxxx xxxx xxxx'; ?>" type="password" value=""></td></tr>
							<tr><th scope="row"><label for="inquiry_recipient_email"><?php esc_html_e( 'Receive Inquiries At (To Email)', 'hotel-cms' ); ?></label></th><td><input class="regular-text" id="inquiry_recipient_email" name="hotel_cms_smtp_settings[inquiry_recipient_email]" placeholder="Leave blank to use Gmail above (comma separated allowed)" type="text" value="<?php echo esc_attr( $smtp['inquiry_recipient_email'] ); ?>"></td></tr>
							<tr><th scope="row"><label for="smtp_from_name"><?php esc_html_e( 'Sender Display Name', 'hotel-cms' ); ?></label></th><td><input class="regular-text" id="smtp_from_name" name="hotel_cms_smtp_settings[smtp_from_name]" type="text" value="<?php echo esc_attr( $smtp['smtp_from_name'] ); ?>"></td></tr>
							<tr><th scope="row"><label for="smtp_host"><?php esc_html_e( 'SMTP Host & Port', 'hotel-cms' ); ?></label></th><td><input class="regular-text" id="smtp_host" name="hotel_cms_smtp_settings[smtp_host]" type="text" value="<?php echo esc_attr( $smtp['smtp_host'] ); ?>" style="width:220px;"> <input class="small-text" name="hotel_cms_smtp_settings[smtp_port]" type="number" value="<?php echo esc_attr( $smtp['smtp_port'] ); ?>" style="width:76px;"> <select name="hotel_cms_smtp_settings[smtp_encryption]"><option value="tls" <?php selected( $smtp['smtp_encryption'], 'tls' ); ?>>TLS (587 — Gmail)</option><option value="ssl" <?php selected( $smtp['smtp_encryption'], 'ssl' ); ?>>SSL (465)</option></select></td></tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="hotel-cms-card">
				<div class="hotel-cms-card__head"><span><?php esc_html_e( '2. Form Thank-You Message & Guest Auto-Reply', 'hotel-cms' ); ?></span></div>
				<div class="hotel-cms-card__body">
					<table class="form-table" role="presentation">
						<tbody>
							<tr><th scope="row"><label for="inquiry_email_subject"><?php esc_html_e( 'Email Subject Prefix', 'hotel-cms' ); ?></label></th><td><input class="regular-text" id="inquiry_email_subject" name="hotel_cms_smtp_settings[inquiry_email_subject]" type="text" value="<?php echo esc_attr( $smtp['inquiry_email_subject'] ); ?>"></td></tr>
							<tr><th scope="row"><label for="inquiry_success_message"><?php esc_html_e( 'Website Thank-You Message', 'hotel-cms' ); ?></label></th><td><textarea class="large-text" id="inquiry_success_message" name="hotel_cms_smtp_settings[inquiry_success_message]" rows="2"><?php echo esc_textarea( $smtp['inquiry_success_message'] ); ?></textarea></td></tr>
							<tr><th scope="row"><?php esc_html_e( 'Guest Auto-Reply Confirmation', 'hotel-cms' ); ?></th><td><label><input name="hotel_cms_smtp_settings[inquiry_autoreply_enabled]" type="checkbox" value="1" <?php checked( $smtp['inquiry_autoreply_enabled'], '1' ); ?>> <?php esc_html_e( 'Email a confirmation reply back to the guest automatically', 'hotel-cms' ); ?></label></td></tr>
							<tr><th scope="row"><label for="inquiry_autoreply_subject"><?php esc_html_e( 'Guest Auto-Reply Subject', 'hotel-cms' ); ?></label></th><td><input class="regular-text" id="inquiry_autoreply_subject" name="hotel_cms_smtp_settings[inquiry_autoreply_subject]" type="text" value="<?php echo esc_attr( $smtp['inquiry_autoreply_subject'] ); ?>"></td></tr>
							<tr><th scope="row"><label for="inquiry_autoreply_body"><?php esc_html_e( 'Guest Auto-Reply Body', 'hotel-cms' ); ?></label></th><td><textarea class="large-text" id="inquiry_autoreply_body" name="hotel_cms_smtp_settings[inquiry_autoreply_body]" rows="4"><?php echo esc_textarea( $smtp['inquiry_autoreply_body'] ); ?></textarea></td></tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="hotel-cms-form__actions">
				<div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;">
					<?php submit_button( __( 'Save Email & SMTP Settings', 'hotel-cms' ), 'primary', 'submit', false ); ?>
					<a class="button button-secondary" href="<?php echo esc_url( $test_url ); ?>"><?php esc_html_e( 'Send Test Email Now', 'hotel-cms' ); ?></a>
				</div>
				<span style="font-size:12px;opacity:0.8;"><?php esc_html_e( 'SMTP credentials are private and never exposed in any public API.', 'hotel-cms' ); ?></span>
			</div>
		</form>
	</div>
	<?php
	hotel_cms_render_admin_styles();
}

function hotel_cms_render_field_control( $key, $field, $value ) {
	$name = 'hotel_cms_settings[' . $key . ']';

	if ( 'menu_builder' === $field['type'] ) {
		$items        = is_array( $value ) ? $value : array();
		$has_position = ! empty( $field['has_position'] );
		$quick_pages  = hotel_cms_get_quick_menu_choices();
		?>
		<div class="hotel-menu-builder" data-has-position="<?php echo $has_position ? '1' : '0'; ?>" data-key="<?php echo esc_attr( $key ); ?>">
			<input id="<?php echo esc_attr( $key ); ?>" name="<?php echo esc_attr( $name ); ?>" type="hidden" value="<?php echo esc_attr( wp_json_encode( $items ) ); ?>">
			<div class="hotel-menu-builder__toolbar">
				<select class="hotel-menu-quick-select">
					<option value=""><?php esc_html_e( '— Pick a Page to Add —', 'hotel-cms' ); ?></option>
					<?php foreach ( $quick_pages as $choice ) : ?>
						<option data-label="<?php echo esc_attr( isset( $choice['clean'] ) ? $choice['clean'] : $choice['label'] ); ?>" value="<?php echo esc_attr( $choice['url'] ); ?>">
							<?php echo esc_html( $choice['label'] . ' (' . $choice['url'] . ')' ); ?>
						</option>
					<?php endforeach; ?>
				</select>
				<button class="button button-secondary hotel-menu-add-page" type="button"><?php esc_html_e( '+ Add Selected Page', 'hotel-cms' ); ?></button>
				<button class="button hotel-menu-add-custom" type="button"><?php esc_html_e( '+ Add Custom Link', 'hotel-cms' ); ?></button>
			</div>
			<div class="hotel-menu-builder__rows"></div>
			<p class="description"><?php esc_html_e( 'Create new pages under WordPress → Pages → Add New and pick them from the dropdown above (/page/your-slug). Use ↑ / ↓ to reorder or ✕ to remove.', 'hotel-cms' ); ?></p>
		</div>
		<?php
		return;
	}

	if ( 'checkbox' === $field['type'] ) {
		printf( '<label><input id="%1$s" name="%2$s" type="checkbox" value="1" %3$s> %4$s</label>', esc_attr( $key ), esc_attr( $name ), checked( (string) $value, '1', false ), esc_html__( 'Enabled', 'hotel-cms' ) );
		return;
	}

	if ( 'textarea' === $field['type'] ) {
		printf( '<textarea class="large-text" id="%1$s" name="%2$s" rows="3">%3$s</textarea>', esc_attr( $key ), esc_attr( $name ), esc_textarea( (string) $value ) );
		return;
	}

	if ( 'font' === $field['type'] ) {
		echo '<select class="regular-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( hotel_cms_font_choices() as $font ) printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $font ), selected( $value, $font, false ) );
		echo '</select>';
		return;
	}

	if ( 'robots' === $field['type'] ) {
		echo '<select class="regular-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( array( 'index, follow', 'noindex, follow', 'noindex, nofollow' ) as $opt ) printf( '<option value="%1$s" %2$s>%1$s</option>', esc_attr( $opt ), selected( $value, $opt, false ) );
		echo '</select>';
		return;
	}

	if ( 'select' === $field['type'] && ! empty( $field['options'] ) ) {
		echo '<select class="regular-text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( $field['options'] as $opt_val => $opt_label ) {
			printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $opt_val ), selected( (string) $value, (string) $opt_val, false ), esc_html( $opt_label ) );
		}
		echo '</select>';
		return;
	}

	if ( 'range' === $field['type'] ) {
		$min  = isset( $field['min'] ) ? $field['min'] : 0;
		$max  = isset( $field['max'] ) ? $field['max'] : 100;
		$step = isset( $field['step'] ) ? $field['step'] : 1;
		$unit = isset( $field['unit'] ) ? $field['unit'] : '';
		printf(
			'<div class="hotel-cms-range-field"><input class="hotel-cms-range-slider" data-sync="%1$s" max="%3$s" min="%2$s" step="%4$s" type="range" value="%5$s"><span class="hotel-cms-range-pill"><input class="hotel-cms-range-num" id="%1$s" max="%3$s" min="%2$s" name="%6$s" step="%4$s" type="number" value="%5$s"><span class="hotel-cms-range-unit">%7$s</span></span></div>',
			esc_attr( $key ),
			esc_attr( (string) $min ),
			esc_attr( (string) $max ),
			esc_attr( (string) $step ),
			esc_attr( (string) $value ),
			esc_attr( $name ),
			esc_html( $unit )
		);
		return;
	}

	if ( 'color' === $field['type'] ) {
		printf( '<div class="hotel-cms-color-field"><input class="hotel-cms-color-picker" id="%1$s" name="%2$s" type="color" value="%3$s"><input class="small-text hotel-cms-color-hex" data-sync="%1$s" maxlength="7" type="text" value="%3$s"></div>', esc_attr( $key ), esc_attr( $name ), esc_attr( (string) $value ) );
		return;
	}

	if ( 'video' === $field['type'] ) {
		printf(
			'<div class="hotel-cms-image-field"><div class="hotel-cms-image-controls"><input class="regular-text hotel-cms-video-url" id="%1$s" name="%2$s" type="url" value="%3$s" placeholder="https://.../hero.mp4"><button class="button hotel-cms-video-button" data-target="%1$s" type="button">%4$s</button><button class="button hotel-cms-clear-button" data-target="%1$s" type="button">%5$s</button></div><p class="description">%6$s</p></div>',
			esc_attr( $key ), esc_attr( $name ), esc_attr( (string) $value ), esc_html__( 'Select Video from Media', 'hotel-cms' ), esc_html__( 'Clear (Use Image Only)', 'hotel-cms' ), esc_html__( 'Paste any direct MP4 URL or upload an MP4 video into WordPress Media Library.', 'hotel-cms' )
		);
		return;
	}

	if ( 'image' === $field['type'] ) {
		$bg_mod = '';
		if ( ! empty( $field['preview_bg'] ) ) {
			$bg_mod = ' hotel-cms-image-preview--' . sanitize_html_class( $field['preview_bg'] );
		}
		printf(
			'<div class="hotel-cms-image-field"><div class="hotel-cms-image-controls"><input class="regular-text hotel-cms-image-url" id="%1$s" name="%2$s" type="url" value="%3$s" placeholder="https://..."><button class="button hotel-cms-media-button" data-target="%1$s" type="button">%4$s</button><button class="button hotel-cms-clear-button" data-target="%1$s" type="button">%5$s</button></div><div class="hotel-cms-image-preview%7$s" data-preview="%1$s">%6$s</div></div>',
			esc_attr( $key ), esc_attr( $name ), esc_attr( (string) $value ), esc_html__( 'Upload / Select Media', 'hotel-cms' ), esc_html__( 'Clear', 'hotel-cms' ), $value ? '<img src="' . esc_url( (string) $value ) . '" alt="">' : '', esc_attr( $bg_mod )
		);
		return;
	}

	$type = in_array( $field['type'], array( 'url', 'email' ), true ) ? $field['type'] : 'text';
	printf( '<input class="regular-text" id="%1$s" name="%2$s" type="%3$s" value="%4$s">', esc_attr( $key ), esc_attr( $name ), esc_attr( $type ), esc_attr( (string) $value ) );
}

function hotel_cms_render_settings_page() {
	$pages        = hotel_cms_setting_pages();
	$current_slug = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'hotel-cms-settings';
	if ( ! isset( $pages[ $current_slug ] ) ) {
		$current_slug = current_user_can( 'manage_options' ) ? 'hotel-cms-settings' : 'hotel-cms-seo';
	}
	$current_page = $pages[ $current_slug ];
	$req_cap      = isset( $current_page['capability'] ) ? $current_page['capability'] : 'manage_options';
	if ( ! current_user_can( $req_cap ) ) {
		wp_die( esc_html__( 'You do not have permission to access this section.', 'hotel-cms' ) );
	}

	$settings    = hotel_cms_get_settings();
	$is_admin    = current_user_can( 'manage_options' );
	$seed_url    = wp_nonce_url( admin_url( 'admin.php?action=hotel_cms_seed_starter' ), 'hotel_cms_seed_starter' );
	$sitemap_url = rest_url( 'hotel/v1/sitemap.xml' );
	?>
	<div class="wrap hotel-cms-admin">
		<?php hotel_cms_render_admin_header_and_tabs( $current_slug, $current_page['page_title'], $current_page['description'] ); ?>

		<?php if ( isset( $_GET['hotel_seeded'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Starter 3 Rooms, 3 Services, 3 Blog Posts, and 3 FAQs are ready in your WordPress Dashboard!', 'hotel-cms' ); ?></p></div>
		<?php endif; ?>

		<?php settings_errors(); ?>

		<form action="options.php" method="post" class="hotel-cms-form">
			<?php settings_fields( 'hotel_cms_settings_group' ); ?>
			<input name="hotel_cms_current_page" type="hidden" value="<?php echo esc_attr( $current_slug ); ?>">

			<?php if ( 'hotel-cms-settings' === $current_slug ) : ?>
				<div class="hotel-cms-presets">
					<strong><?php esc_html_e( '1-Click Luxury Theme Presets:', 'hotel-cms' ); ?></strong>
					<button class="button hotel-cms-preset-btn" data-preset="emerald" type="button"><?php esc_html_e( 'Emerald & Antique Gold', 'hotel-cms' ); ?></button>
					<button class="button hotel-cms-preset-btn" data-preset="obsidian" type="button"><?php esc_html_e( 'Obsidian & Champagne', 'hotel-cms' ); ?></button>
					<button class="button hotel-cms-preset-btn" data-preset="espresso" type="button"><?php esc_html_e( 'Warm Sand & Espresso', 'hotel-cms' ); ?></button>
					<button class="button hotel-cms-preset-btn" data-preset="sapphire" type="button"><?php esc_html_e( 'Midnight Navy & Pearl', 'hotel-cms' ); ?></button>
				</div>

				<div class="hotel-studio-preview" id="hotel-live-studio-preview">
					<div class="hotel-studio-preview__bar">
						<span>◆ <?php esc_html_e( 'LIVE DESIGN STUDIO PREVIEW — UPDATES INSTANTLY AS YOU EDIT', 'hotel-cms' ); ?></span>
						<span id="hotel-prev-font-badge"><?php echo esc_html( $settings['heading_font'] . ' + ' . $settings['body_font'] ); ?></span>
					</div>
					<div class="hotel-studio-preview__stage" id="hotel-prev-stage">
						<div class="hotel-studio-preview__topbar" id="hotel-prev-topbar">
							<span>◆ <?php echo esc_html( $settings['header_topbar_text'] ); ?></span>
							<span><?php echo esc_html( $settings['header_availability_text'] ); ?></span>
						</div>
						<div class="hotel-studio-preview__header" id="hotel-prev-header">
							<div class="hotel-studio-preview__brand">
								<img alt="Header Logo" class="hotel-studio-preview__logo" id="hotel-prev-header-logo" src="<?php echo esc_url( $settings['header_logo_url'] ); ?>" style="display: <?php echo $settings['header_logo_url'] ? 'block' : 'none'; ?>; height: <?php echo esc_attr( $settings['header_logo_height'] ); ?>px;">
								<span id="hotel-prev-brand-text" style="letter-spacing:0.25em;font-weight:500;"><?php echo esc_html( $settings['brand_name'] ); ?></span>
							</div>
							<div class="hotel-studio-preview__nav" id="hotel-prev-nav">
								<span>Home</span>
								<span>Suites</span>
								<span>Services</span>
								<span>Journal</span>
								<span>Contact</span>
							</div>
							<span class="hotel-studio-preview__btn" id="hotel-prev-header-cta"><?php echo esc_html( $settings['header_cta_label'] ); ?> →</span>
						</div>
						<div class="hotel-studio-preview__body" id="hotel-prev-body">
							<div>
								<div class="hotel-studio-preview__eyebrow" id="hotel-prev-eyebrow">— <?php echo esc_html( $settings['home_eyebrow'] ); ?></div>
								<h2 class="hotel-studio-preview__h1" id="hotel-prev-h1"><?php echo esc_html( $settings['home_intro_title'] ); ?></h2>
								<p class="hotel-studio-preview__p" id="hotel-prev-p"><?php echo esc_html( $settings['home_intro_copy'] ); ?></p>
								<div class="hotel-studio-preview__btns">
									<span class="hotel-studio-preview__btn" id="hotel-prev-btn-dark"><?php echo esc_html( $settings['home_hero_cta'] ); ?> →</span>
									<span class="hotel-studio-preview__btn" id="hotel-prev-btn-gold"><?php echo esc_html( $settings['home_hero_secondary_cta'] ); ?> →</span>
								</div>
							</div>
							<div class="hotel-studio-preview__card" id="hotel-prev-card">
								<div class="hotel-studio-preview__eyebrow" id="hotel-prev-card-eyebrow">SIGNATURE SUITE</div>
								<div id="hotel-prev-card-title" style="font-size:26px;margin-bottom:8px;">The Garden Suite</div>
								<div id="hotel-prev-card-copy" style="font-size:13px;">Limestone walls, bespoke linen, and unhurried morning light.</div>
							</div>
						</div>
						<div class="hotel-studio-preview__footer-bar" id="hotel-prev-footer">
							<div style="display:inline-flex;align-items:center;gap:10px;">
								<img alt="Footer Logo" class="hotel-studio-preview__logo" id="hotel-prev-footer-logo" src="<?php echo esc_url( $settings['footer_logo_url'] ); ?>" style="display: <?php echo $settings['footer_logo_url'] ? 'block' : 'none'; ?>; height: <?php echo esc_attr( min( 42, (int) $settings['footer_logo_height'] ) ); ?>px;">
								<span id="hotel-prev-footer-brand" style="letter-spacing:0.24em;"><?php echo esc_html( $settings['brand_name'] ); ?></span>
							</div>
							<span id="hotel-prev-footer-accent" style="text-transform:uppercase;letter-spacing:0.2em;font-weight:600;"><?php echo esc_html( $settings['footer_explore_label'] . ' · ' . $settings['footer_rooms_label'] ); ?></span>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( 'hotel-cms-seo' === $current_slug ) : ?>
				<div class="hotel-cms-callout">
					<span>
						<strong><?php esc_html_e( 'SEO Team Access:', 'hotel-cms' ); ?></strong>
						<?php esc_html_e( 'Create a user under Users → Add New with Role "SEO Manager (Hotel Team)" so your SEO team can manage all page SEO, Rooms SEO, Services SEO, Blog SEO, and Custom Pages SEO without touching Theme Colors or SMTP Passwords.', 'hotel-cms' ); ?>
						&nbsp;|&nbsp;
						<a href="<?php echo esc_url( $sitemap_url ); ?>" target="_blank" rel="noreferrer"><strong><?php esc_html_e( 'View Live XML Sitemap →', 'hotel-cms' ); ?></strong></a>
					</span>
				</div>
			<?php endif; ?>

			<?php foreach ( $current_page['groups'] as $group ) : ?>
				<div class="hotel-cms-card<?php echo ! empty( $group['is_seo'] ) ? ' hotel-cms-card--seo' : ''; ?>">
					<div class="hotel-cms-card__head">
						<span><?php echo esc_html( $group['title'] ); ?></span>
						<?php if ( ! empty( $group['is_seo'] ) ) : ?>
							<span style="font-size:11px;color:#2271b1;text-transform:uppercase;letter-spacing:0.1em;">SEO</span>
						<?php endif; ?>
					</div>
					<div class="hotel-cms-card__body">
						<table class="form-table" role="presentation">
							<tbody>
								<?php foreach ( $group['fields'] as $key => $field ) : ?>
									<?php $val = isset( $settings[ $key ] ) ? $settings[ $key ] : ''; ?>
									<tr>
										<th scope="row"><label for="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
										<td><?php hotel_cms_render_field_control( $key, $field, $val ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			<?php endforeach; ?>

			<div class="hotel-cms-form__actions">
				<div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;">
					<?php submit_button( __( 'Save All Changes', 'hotel-cms' ), 'primary', 'submit', false ); ?>
					<span style="font-size:12px;opacity:0.8;"><?php esc_html_e( 'Changes sync live to your React website immediately after saving.', 'hotel-cms' ); ?></span>
				</div>
				<?php if ( $is_admin ) : ?>
					<div style="display:flex;flex-wrap:wrap;gap:8px;">
						<a class="button" href="<?php echo esc_url( $seed_url ); ?>"><?php esc_html_e( 'Restore 3 Starter Cards', 'hotel-cms' ); ?></a>
						<button class="button button-secondary" name="hotel_cms_reset_defaults" onclick="return confirm('<?php echo esc_js( __( 'Restore ALL website settings, logos, typography, menus, SEO, and colors back to defaults?', 'hotel-cms' ) ); ?>');" type="submit" value="1"><?php esc_html_e( 'Reset All Defaults', 'hotel-cms' ); ?></button>
					</div>
				<?php endif; ?>
			</div>
		</form>
	</div>

	<?php hotel_cms_render_admin_styles(); ?>

	<script>
		(function () {
			// Dynamic Header & Footer Menu Builders.
			document.querySelectorAll('.hotel-menu-builder').forEach((builder) => {
				const key = builder.dataset.key;
				const hasPosition = builder.dataset.hasPosition === '1';
				const hiddenInput = document.getElementById(key);
				const rowsContainer = builder.querySelector('.hotel-menu-builder__rows');
				const selectEl = builder.querySelector('.hotel-menu-quick-select');
				const addPageBtn = builder.querySelector('.hotel-menu-add-page');
				const addCustomBtn = builder.querySelector('.hotel-menu-add-custom');
				if (!hiddenInput || !rowsContainer) return;

				let items = [];
				try { items = JSON.parse(hiddenInput.value || '[]'); } catch (e) { items = []; }
				if (!Array.isArray(items)) items = [];

				function syncHidden() {
					hiddenInput.value = JSON.stringify(items);
				}

				function render() {
					rowsContainer.innerHTML = '';
					if (items.length === 0) {
						rowsContainer.innerHTML = '<p style="color:#646970;margin:4px 0;">No menu links yet. Pick a page above or click "+ Add Custom Link".</p>';
					}
					items.forEach((item, index) => {
						const row = document.createElement('div');
						row.className = 'hotel-menu-row' + (hasPosition ? '' : ' hotel-menu-row--no-pos');

						const labelInput = document.createElement('input');
						labelInput.type = 'text';
						labelInput.placeholder = 'Menu Label';
						labelInput.value = item.label || '';
						labelInput.addEventListener('input', () => { item.label = labelInput.value; syncHidden(); });

						const urlInput = document.createElement('input');
						urlInput.type = 'text';
						urlInput.placeholder = '/rooms or /page/my-page or https://...';
						urlInput.value = item.url || '';
						urlInput.addEventListener('input', () => { item.url = urlInput.value; syncHidden(); });

						row.appendChild(labelInput);
						row.appendChild(urlInput);

						if (hasPosition) {
							const posSel = document.createElement('select');
							posSel.innerHTML = '<option value="left">Left</option><option value="right">Right</option>';
							posSel.value = item.position === 'right' ? 'right' : 'left';
							posSel.addEventListener('change', () => { item.position = posSel.value; syncHidden(); });
							row.appendChild(posSel);
						}

						const tabLabel = document.createElement('label');
						tabLabel.style.whiteSpace = 'nowrap';
						tabLabel.style.fontSize = '12px';
						const tabChk = document.createElement('input');
						tabChk.type = 'checkbox';
						tabChk.checked = Boolean(item.new_tab);
						tabChk.addEventListener('change', () => { item.new_tab = tabChk.checked; syncHidden(); });
						tabLabel.appendChild(tabChk);
						tabLabel.appendChild(document.createTextNode(' New tab'));
						row.appendChild(tabLabel);

						const actions = document.createElement('div');
						actions.className = 'hotel-menu-row__actions';

						const upBtn = document.createElement('button');
						upBtn.type = 'button';
						upBtn.className = 'button';
						upBtn.textContent = '↑';
						upBtn.disabled = index === 0;
						upBtn.addEventListener('click', () => {
							const temp = items[index - 1];
							items[index - 1] = items[index];
							items[index] = temp;
							render();
						});

						const downBtn = document.createElement('button');
						downBtn.type = 'button';
						downBtn.className = 'button';
						downBtn.textContent = '↓';
						downBtn.disabled = index === items.length - 1;
						downBtn.addEventListener('click', () => {
							const temp = items[index + 1];
							items[index + 1] = items[index];
							items[index] = temp;
							render();
						});

						const delBtn = document.createElement('button');
						delBtn.type = 'button';
						delBtn.className = 'button';
						delBtn.textContent = '✕';
						delBtn.style.color = '#b32d2e';
						delBtn.addEventListener('click', () => {
							items.splice(index, 1);
							render();
						});

						actions.appendChild(upBtn);
						actions.appendChild(downBtn);
						actions.appendChild(delBtn);
						row.appendChild(actions);

						rowsContainer.appendChild(row);
					});
					syncHidden();
				}

				if (addPageBtn && selectEl) {
					addPageBtn.addEventListener('click', () => {
						const url = selectEl.value;
						if (!url) return;
						const opt = selectEl.options[selectEl.selectedIndex];
						const label = opt.dataset.label || opt.textContent;
						const newItem = { label: label, url: url, new_tab: false };
						if (hasPosition) newItem.position = items.length < 3 ? 'left' : 'right';
						items.push(newItem);
						selectEl.value = '';
						render();
					});
				}

				if (addCustomBtn) {
					addCustomBtn.addEventListener('click', () => {
						const newItem = { label: 'New Link', url: '/page/', new_tab: false };
						if (hasPosition) newItem.position = 'right';
						items.push(newItem);
						render();
					});
				}

				render();
			});

			const presets = {
				emerald: { paper_color: '#f5f1e8', surface_color: '#fcfaf5', ink_color: '#171d1a', muted_color: '#5f635a', accent_color: '#c29b59', dark_color: '#0f231d', button_bg_color: '#0f231d', button_text_color: '#ffffff', button_gold_bg_color: '#c29b59', button_gold_text_color: '#091612', header_topbar_bg_color: '#0f231d', header_topbar_text_color: '#f5f1e8', header_bg_color: '#fcfaf5', header_text_color: '#171d1a', header_cta_bg_color: '#0f231d', header_cta_text_color: '#ffffff', footer_bg_color: '#0b1915', footer_text_color: '#f5f1e8', footer_accent_color: '#d9bb80' },
				obsidian: { paper_color: '#f6f4f0', surface_color: '#ffffff', ink_color: '#141414', muted_color: '#63615d', accent_color: '#c8a464', dark_color: '#141414', button_bg_color: '#141414', button_text_color: '#ffffff', button_gold_bg_color: '#c8a464', button_gold_text_color: '#141414', header_topbar_bg_color: '#0b0b0b', header_topbar_text_color: '#f6f4f0', header_bg_color: '#141414', header_text_color: '#f6f4f0', header_cta_bg_color: '#c8a464', header_cta_text_color: '#141414', footer_bg_color: '#0d0d0d', footer_text_color: '#f6f4f0', footer_accent_color: '#e0c084' },
				espresso: { paper_color: '#f7f2ea', surface_color: '#fdfaf5', ink_color: '#241c17', muted_color: '#6f6158', accent_color: '#b88b58', dark_color: '#2a1f19', button_bg_color: '#2a1f19', button_text_color: '#fdfaf5', button_gold_bg_color: '#b88b58', button_gold_text_color: '#1d140f', header_topbar_bg_color: '#2a1f19', header_topbar_text_color: '#f7f2ea', header_bg_color: '#fdfaf5', header_text_color: '#241c17', header_cta_bg_color: '#2a1f19', header_cta_text_color: '#fdfaf5', footer_bg_color: '#1e1612', footer_text_color: '#f7f2ea', footer_accent_color: '#d8b080' },
				sapphire: { paper_color: '#f4f5f7', surface_color: '#ffffff', ink_color: '#141c29', muted_color: '#5a6372', accent_color: '#c4a265', dark_color: '#122036', button_bg_color: '#122036', button_text_color: '#ffffff', button_gold_bg_color: '#c4a265', button_gold_text_color: '#0c1626', header_topbar_bg_color: '#122036', header_topbar_text_color: '#f4f5f7', header_bg_color: '#ffffff', header_text_color: '#141c29', header_cta_bg_color: '#122036', header_cta_text_color: '#ffffff', footer_bg_color: '#0c1626', footer_text_color: '#f4f5f7', footer_accent_color: '#dfc28a' }
			};

			function valOf(id, fallback) {
				const el = document.getElementById(id);
				return el && el.value !== '' ? el.value : fallback;
			}

			function syncLiveStudioPreview() {
				const preview = document.getElementById('hotel-live-studio-preview');
				if (!preview) return;
				const displayFont = '"' + valOf('display_font', 'Cinzel') + '", Georgia, serif';
				const headingFont = '"' + valOf('heading_font', 'Cormorant Garamond') + '", Georgia, serif';
				const bodyFont = '"' + valOf('body_font', 'Plus Jakarta Sans') + '", sans-serif';
				const headingWeight = valOf('heading_font_weight', '400');
				const headingTrack = valOf('heading_letter_spacing', '-0.02') + 'em';
				const navTrack = valOf('nav_letter_spacing', '0.2') + 'em';
				const bodySize = valOf('body_font_size', '15.5') + 'px';
				const bodyLh = valOf('body_line_height', '1.7');
				const eyebrowSize = valOf('eyebrow_size', '10.5') + 'px';
				const sectionH2 = Math.min(54, Math.max(26, parseFloat(valOf('section_heading_size', '68')) * 0.65)) + 'px';
				const wordmarkSize = valOf('brand_wordmark_size', '26') + 'px';
				const btnRadius = valOf('button_radius', '0') + 'px';
				const headerLogoUrl = valOf('header_logo_url', '');
				const headerLogoH = valOf('header_logo_height', '40') + 'px';
				const headerShowText = document.getElementById('header_logo_show_text') ? document.getElementById('header_logo_show_text').checked : false;
				const footerLogoUrl = valOf('footer_logo_url', '');
				const footerLogoH = Math.min(48, parseFloat(valOf('footer_logo_height', '46')) || 46) + 'px';

				const fontBadge = document.getElementById('hotel-prev-font-badge');
				if (fontBadge) fontBadge.textContent = valOf('heading_font', 'Cormorant Garamond') + ' + ' + valOf('body_font', 'Plus Jakarta Sans');

				const topbar = document.getElementById('hotel-prev-topbar');
				if (topbar) { topbar.style.background = valOf('header_topbar_bg_color', '#0f231d'); topbar.style.color = valOf('header_topbar_text_color', '#f5f1e8'); topbar.style.fontFamily = bodyFont; }

				const header = document.getElementById('hotel-prev-header');
				if (header) { header.style.background = valOf('header_bg_color', '#fcfaf5'); header.style.color = valOf('header_text_color', '#171d1a'); }

				const hLogo = document.getElementById('hotel-prev-header-logo');
				const hBrand = document.getElementById('hotel-prev-brand-text');
				if (hLogo) { hLogo.src = headerLogoUrl; hLogo.style.display = headerLogoUrl ? 'block' : 'none'; hLogo.style.height = headerLogoH; }
				if (hBrand) {
					hBrand.textContent = valOf('brand_name', 'AURELIA');
					hBrand.style.fontFamily = displayFont;
					hBrand.style.fontSize = wordmarkSize;
					hBrand.style.display = (!headerLogoUrl || headerShowText) ? 'inline' : 'none';
				}

				const nav = document.getElementById('hotel-prev-nav');
				if (nav) { nav.style.fontFamily = bodyFont; nav.style.letterSpacing = navTrack; nav.style.fontSize = '10.5px'; }

				const hCta = document.getElementById('hotel-prev-header-cta');
				if (hCta) { hCta.style.background = valOf('button_bg_color', '#0f231d'); hCta.style.color = valOf('button_text_color', '#ffffff'); hCta.style.borderRadius = btnRadius; hCta.style.letterSpacing = navTrack; hCta.style.fontFamily = bodyFont; }

				const body = document.getElementById('hotel-prev-body');
				if (body) { body.style.background = valOf('paper_color', '#f5f1e8'); body.style.color = valOf('ink_color', '#171d1a'); body.style.fontFamily = bodyFont; }

				const eye = document.getElementById('hotel-prev-eyebrow');
				if (eye) { eye.style.color = valOf('accent_color', '#c29b59'); eye.style.fontSize = eyebrowSize; eye.style.letterSpacing = navTrack; }

				const h1 = document.getElementById('hotel-prev-h1');
				if (h1) { h1.style.fontFamily = headingFont; h1.style.fontSize = sectionH2; h1.style.fontWeight = headingWeight; h1.style.letterSpacing = headingTrack; h1.style.color = valOf('ink_color', '#171d1a'); }

				const p = document.getElementById('hotel-prev-p');
				if (p) { p.style.color = valOf('muted_color', '#5f635a'); p.style.fontSize = bodySize; p.style.lineHeight = bodyLh; }

				const bDark = document.getElementById('hotel-prev-btn-dark');
				if (bDark) { bDark.style.background = valOf('button_bg_color', '#0f231d'); bDark.style.color = valOf('button_text_color', '#ffffff'); bDark.style.borderRadius = btnRadius; bDark.style.letterSpacing = navTrack; }

				const bGold = document.getElementById('hotel-prev-btn-gold');
				if (bGold) { bGold.style.background = valOf('button_gold_bg_color', '#c29b59'); bGold.style.color = valOf('button_gold_text_color', '#091612'); bGold.style.borderRadius = btnRadius; bGold.style.letterSpacing = navTrack; }

				const card = document.getElementById('hotel-prev-card');
				if (card) { card.style.background = valOf('surface_color', '#fcfaf5'); card.style.borderRadius = btnRadius; }
				const cardEye = document.getElementById('hotel-prev-card-eyebrow');
				if (cardEye) { cardEye.style.color = valOf('accent_color', '#c29b59'); cardEye.style.fontSize = eyebrowSize; }
				const cardT = document.getElementById('hotel-prev-card-title');
				if (cardT) { cardT.style.fontFamily = headingFont; cardT.style.fontWeight = headingWeight; cardT.style.color = valOf('ink_color', '#171d1a'); }
				const cardC = document.getElementById('hotel-prev-card-copy');
				if (cardC) { cardC.style.color = valOf('muted_color', '#5f635a'); }

				const ftr = document.getElementById('hotel-prev-footer');
				if (ftr) { ftr.style.background = valOf('footer_bg_color', '#0b1915'); ftr.style.color = valOf('footer_text_color', '#f5f1e8'); }
				const fLogo = document.getElementById('hotel-prev-footer-logo');
				const fBrand = document.getElementById('hotel-prev-footer-brand');
				if (fLogo) { fLogo.src = footerLogoUrl; fLogo.style.display = footerLogoUrl ? 'block' : 'none'; fLogo.style.height = footerLogoH; }
				if (fBrand) { fBrand.textContent = valOf('brand_name', 'AURELIA'); fBrand.style.fontFamily = displayFont; fBrand.style.display = footerLogoUrl ? 'none' : 'inline'; }
				const fAcc = document.getElementById('hotel-prev-footer-accent');
				if (fAcc) { fAcc.style.color = valOf('footer_accent_color', '#d9bb80'); fAcc.style.fontFamily = bodyFont; }
			}

			document.querySelectorAll('.hotel-cms-preset-btn').forEach((btn) => btn.addEventListener('click', () => {
				const palette = presets[btn.dataset.preset];
				if (!palette) return;
				Object.entries(palette).forEach(([id, color]) => {
					const picker = document.getElementById(id);
					const hex = document.querySelector('.hotel-cms-color-hex[data-sync="' + id + '"]');
					if (picker) picker.value = color;
					if (hex) hex.value = color;
				});
				syncLiveStudioPreview();
			}));

			document.querySelectorAll('.hotel-cms-range-slider').forEach((slider) => {
				const numInput = document.getElementById(slider.dataset.sync);
				if (!numInput) return;
				slider.addEventListener('input', () => { numInput.value = slider.value; syncLiveStudioPreview(); });
				numInput.addEventListener('input', () => { slider.value = numInput.value; syncLiveStudioPreview(); });
			});

			document.querySelectorAll('.hotel-cms-color-picker').forEach((picker) => {
				const hexInput = document.querySelector('.hotel-cms-color-hex[data-sync="' + picker.id + '"]');
				if (!hexInput) return;
				picker.addEventListener('input', () => { hexInput.value = picker.value; syncLiveStudioPreview(); });
				hexInput.addEventListener('input', () => { if (/^#[0-9a-fA-F]{6}$/.test(hexInput.value.trim())) { picker.value = hexInput.value.trim(); syncLiveStudioPreview(); } });
			});

			document.querySelectorAll('.hotel-cms-form select, .hotel-cms-form input[type="text"], .hotel-cms-form input[type="checkbox"]').forEach((el) => {
				el.addEventListener('input', syncLiveStudioPreview);
				el.addEventListener('change', syncLiveStudioPreview);
			});

			function updatePreview(id, url) {
				const preview = document.querySelector('.hotel-cms-image-preview[data-preview="' + id + '"]');
				if (preview) {
					preview.innerHTML = url ? '<img src="' + url.replace(/"/g, '&quot;') + '" alt="">' : '';
				}
				syncLiveStudioPreview();
			}
			document.querySelectorAll('.hotel-cms-image-url').forEach((input) => input.addEventListener('change', () => updatePreview(input.id, input.value.trim())));
			document.querySelectorAll('.hotel-cms-clear-button').forEach((btn) => btn.addEventListener('click', () => { const input = document.getElementById(btn.dataset.target); if (input) { input.value = ''; updatePreview(input.id, ''); } }));
			document.querySelectorAll('.hotel-cms-media-button').forEach((btn) => btn.addEventListener('click', (event) => {
				event.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				const input = document.getElementById(btn.dataset.target);
				const frame = wp.media({ title: 'Select Image / Logo', button: { text: 'Use Selected Media' }, library: { type: 'image' }, multiple: false });
				frame.on('select', () => { const att = frame.state().get('selection').first().toJSON(); if (att && att.url && input) { input.value = att.url; updatePreview(input.id, att.url); } });
				frame.open();
			}));
			document.querySelectorAll('.hotel-cms-video-button').forEach((btn) => btn.addEventListener('click', (event) => {
				event.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				const input = document.getElementById(btn.dataset.target);
				const frame = wp.media({ title: 'Select Hero Background Video (MP4)', button: { text: 'Use Video' }, library: { type: 'video' }, multiple: false });
				frame.on('select', () => { const att = frame.state().get('selection').first().toJSON(); if (att && att.url && input) input.value = att.url; });
				frame.open();
			}));

			syncLiveStudioPreview();
		})();
	</script>
	<?php
}

/**
 * REST API Routes: Settings, Inquiries, and Live XML Sitemap for SEO Team.
 */
function hotel_cms_register_rest_routes() {
	register_rest_route( 'hotel/v1', '/settings', array( 'methods' => WP_REST_Server::READABLE, 'callback' => 'hotel_cms_rest_settings', 'permission_callback' => '__return_true' ) );
	register_rest_route( 'hotel/v1', '/inquiries', array( 'methods' => WP_REST_Server::CREATABLE, 'callback' => 'hotel_cms_create_inquiry', 'permission_callback' => '__return_true' ) );
	register_rest_route( 'hotel/v1', '/sitemap.xml', array( 'methods' => WP_REST_Server::READABLE, 'callback' => 'hotel_cms_rest_sitemap', 'permission_callback' => '__return_true' ) );
}
add_action( 'rest_api_init', 'hotel_cms_register_rest_routes' );

function hotel_cms_rest_settings() {
	return rest_ensure_response( hotel_cms_get_settings() );
}

/**
 * Live Dynamic XML Sitemap covering core routes, Rooms, Blog Posts & Custom WP Pages.
 */
function hotel_cms_rest_sitemap() {
	$settings = hotel_cms_get_settings();
	$base     = untrailingslashit( $settings['seo_site_url'] ?: home_url() );
	$urls     = array(
		$base . '/',
		$base . '/rooms',
		$base . '/experiences',
		$base . '/blog',
		$base . '/about',
		$base . '/contact',
	);

	foreach ( get_posts( array( 'post_type' => 'hotel_room', 'post_status' => 'publish', 'numberposts' => 100 ) ) as $room ) {
		$urls[] = $base . '/rooms/' . $room->post_name;
	}
	foreach ( get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 100 ) ) as $post ) {
		$urls[] = $base . '/blog/' . $post->post_name;
	}
	foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $page ) {
		if ( ! in_array( $page->post_name, array( 'about', 'contact' ), true ) ) {
			$urls[] = $base . '/page/' . $page->post_name;
		}
	}

	$xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
	foreach ( array_unique( $urls ) as $u ) {
		$xml .= '  <url><loc>' . esc_url( $u ) . "</loc></url>\n";
	}
	$xml .= "</urlset>\n";

	header( 'Content-Type: application/xml; charset=UTF-8' );
	echo $xml;
	exit;
}

function hotel_cms_parse_iso_date( $value ) {
	$date   = DateTime::createFromFormat( '!Y-m-d', $value );
	$errors = DateTime::getLastErrors();
	if ( ! $date || ( false !== $errors && ( $errors['warning_count'] > 0 || $errors['error_count'] > 0 ) ) || $date->format( 'Y-m-d' ) !== $value ) {
		return false;
	}
	return $date;
}

function hotel_cms_create_inquiry( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) ) {
		return new WP_Error( 'invalid_request', __( 'Please submit a valid enquiry.', 'hotel-cms' ), array( 'status' => 400 ) );
	}
	if ( isset( $params['website'] ) && is_scalar( $params['website'] ) && '' !== (string) $params['website'] ) {
		return new WP_REST_Response( array( 'message' => __( 'Thank you. Your enquiry has been received.', 'hotel-cms' ) ), 201 );
	}

	$ip         = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key   = 'hotel_inquiry_' . hash( 'sha256', $ip . wp_salt( 'nonce' ) );
	$rate_count = (int) get_transient( $rate_key );
	if ( $rate_count >= 5 ) {
		return new WP_Error( 'rate_limited', __( 'Too many enquiries were sent. Please try again later.', 'hotel-cms' ), array( 'status' => 429 ) );
	}

	$name      = isset( $params['name'] ) && is_scalar( $params['name'] ) ? sanitize_text_field( (string) $params['name'] ) : '';
	$email     = isset( $params['email'] ) && is_scalar( $params['email'] ) ? sanitize_email( (string) $params['email'] ) : '';
	$phone     = isset( $params['phone'] ) && is_scalar( $params['phone'] ) ? sanitize_text_field( (string) $params['phone'] ) : '';
	$arrival   = isset( $params['arrival'] ) && is_scalar( $params['arrival'] ) ? sanitize_text_field( (string) $params['arrival'] ) : '';
	$departure = isset( $params['departure'] ) && is_scalar( $params['departure'] ) ? sanitize_text_field( (string) $params['departure'] ) : '';
	$guests    = isset( $params['guests'] ) && is_scalar( $params['guests'] ) ? sanitize_text_field( (string) $params['guests'] ) : '';
	$room      = isset( $params['room'] ) && is_scalar( $params['room'] ) ? sanitize_text_field( (string) $params['room'] ) : '';
	$message   = isset( $params['message'] ) && is_scalar( $params['message'] ) ? sanitize_textarea_field( (string) $params['message'] ) : '';

	$date_format = '/^\d{4}-\d{2}-\d{2}$/';
	if ( ! $name || ! is_email( $email ) || ! $guests || ! preg_match( $date_format, $arrival ) || ! preg_match( $date_format, $departure ) ) {
		return new WP_Error( 'missing_fields', __( 'Please complete your name, valid email, dates, and guest count.', 'hotel-cms' ), array( 'status' => 400 ) );
	}

	$arrival_date   = hotel_cms_parse_iso_date( $arrival );
	$departure_date = hotel_cms_parse_iso_date( $departure );
	$today_date     = hotel_cms_parse_iso_date( wp_date( 'Y-m-d' ) );
	if ( ! $arrival_date || ! $departure_date || ( $today_date && $arrival_date < $today_date ) ) {
		return new WP_Error( 'past_date', __( 'Arrival date cannot be in the past.', 'hotel-cms' ), array( 'status' => 400 ) );
	}
	if ( $departure_date <= $arrival_date ) {
		return new WP_Error( 'invalid_dates', __( 'Departure must be after arrival.', 'hotel-cms' ), array( 'status' => 400 ) );
	}

	$content = implode(
		"\n",
		array(
			'Name: ' . $name,
			'Email: ' . $email,
			'Phone: ' . ( $phone ? $phone : 'Not provided' ),
			'Arrival: ' . $arrival,
			'Departure: ' . $departure,
			'Guests: ' . $guests,
			'Suite: ' . ( $room ? $room : 'Open to recommendations' ),
			'Message: ' . $message,
		)
	);

	$post_id = wp_insert_post( array( 'post_type' => 'hotel_inquiry', 'post_status' => 'private', 'post_title' => sprintf( '%s - %s', $name, $arrival ), 'post_content' => $content ), true );
	if ( is_wp_error( $post_id ) ) {
		return new WP_Error( 'inquiry_save_failed', __( 'The enquiry could not be saved. Please try again.', 'hotel-cms' ), array( 'status' => 500 ) );
	}

	set_transient( $rate_key, $rate_count + 1, HOUR_IN_SECONDS );

	$smtp           = hotel_cms_get_smtp_settings();
	$raw_recipients = $smtp['inquiry_recipient_email'] ?: ( $smtp['smtp_username'] ?: get_option( 'admin_email' ) );
	$recipients     = array_values( array_filter( array_map( 'trim', explode( ',', (string) $raw_recipients ) ), 'is_email' ) );
	if ( empty( $recipients ) ) $recipients = array( get_option( 'admin_email' ) );

	$subject_prefix = $smtp['inquiry_email_subject'] ?: __( 'New Private Hotel Enquiry from', 'hotel-cms' );
	$headers        = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' );

	$mail_error    = '';
	$capture_error = function ( $wp_error ) use ( &$mail_error ) {
		if ( is_wp_error( $wp_error ) ) $mail_error = $wp_error->get_error_message();
	};
	add_action( 'wp_mail_failed', $capture_error );
	$email_sent = wp_mail( $recipients, trim( $subject_prefix ) . ' ' . $name, $content, $headers );
	remove_action( 'wp_mail_failed', $capture_error );

	if ( $email_sent ) {
		delete_option( 'hotel_cms_last_mail_error' );
	} else {
		update_option( 'hotel_cms_last_mail_error', $mail_error ?: 'Unknown SMTP error. Check Email and App Password.', false );
	}

	if ( $email_sent && '1' === (string) $smtp['inquiry_autoreply_enabled'] ) {
		wp_mail( $email, $smtp['inquiry_autoreply_subject'] ?: __( 'We have received your stay enquiry', 'hotel-cms' ), $smtp['inquiry_autoreply_body'] ?: __( 'Thank you for your enquiry.', 'hotel-cms' ), array( 'Content-Type: text/plain; charset=UTF-8' ) );
	}

	return new WP_REST_Response(
		array(
			'message'      => $smtp['inquiry_success_message'] ?: __( 'Your enquiry has been saved. The hotel team will follow up.', 'hotel-cms' ),
			'email_sent'   => (bool) $email_sent,
			'notification' => $email_sent ? 'sent' : 'not_sent',
		),
		201
	);
}

function hotel_cms_send_frontend_cors_headers( $value ) {
	$allowed_origin = untrailingslashit( HOTEL_FRONTEND_ORIGIN );
	$request_origin = get_http_origin();
	if ( $request_origin && hash_equals( $allowed_origin, $request_origin ) ) {
		header( 'Access-Control-Allow-Origin: ' . esc_url_raw( $allowed_origin ) );
		header( 'Access-Control-Allow-Methods: OPTIONS, GET, POST' );
		header( 'Access-Control-Allow-Headers: Content-Type' );
		header( 'Vary: Origin', false );
	}
	return $value;
}

function hotel_cms_configure_cors() {
	if ( ! defined( 'HOTEL_FRONTEND_ORIGIN' ) ) return;
	remove_filter( 'rest_pre_serve_request', 'rest_send_cors_headers' );
	add_filter( 'rest_pre_serve_request', 'hotel_cms_send_frontend_cors_headers' );
}
add_action( 'rest_api_init', 'hotel_cms_configure_cors', 15 );
