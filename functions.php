<?php
defined('ABSPATH') || exit;

/** Which Gravity Form to show, and where to send leads. Both are set in wp-config.php. */
defined('SALON_FORM_ID') || define('SALON_FORM_ID', 1);
defined('SALON_CRM_WEBHOOK') || define('SALON_CRM_WEBHOOK', '');

require __DIR__ . '/inc/content.php';
require __DIR__ . '/inc/forms.php';
require __DIR__ . '/inc/schema.php';

add_action('after_setup_theme', function () {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
});

add_action('wp_enqueue_scripts', function () {
	foreach (['tailwind', 'booking'] as $file) {
		$path = '/assets/' . $file . '.css';
		wp_enqueue_style('salon-' . $file, get_theme_file_uri($path), [], filemtime(get_theme_file_path($path)));
	}
});
