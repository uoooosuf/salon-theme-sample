<?php
defined('ABSPATH') || exit;

/** Tells Google about the salon and its questions. The text matches what visitors see. */
add_action('wp_head', function () {
	if (!is_front_page()) return;
	$faq = array_map(function ($f) {
		return ['@type' => 'Question', 'name' => wp_strip_all_tags($f['question']), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => wp_strip_all_tags($f['answer'])]];
	}, salon_faqs());
	$data = ['@context' => 'https://schema.org', '@graph' => [
		['@type' => 'BeautySalon', 'name' => get_bloginfo('name'), 'url' => home_url('/'), 'telephone' => salon_field('phone', '+1 555 0100')],
		['@type' => 'FAQPage', 'mainEntity' => array_values($faq)],
	]];
	echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) . "</script>\n";
});
