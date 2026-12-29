<?php
defined('ABSPATH') || exit;

/** Reads an ACF field, or the default when ACF is off or the field is empty. */
function salon_field($name, $default = '') {
	$value = function_exists('get_field') ? get_field($name) : null;
	return $value ? $value : $default;
}

/** Services come from an ACF Pro repeater, so the owner can add, remove and reorder them. */
function salon_services() {
	return salon_field('services', [
		['name' => 'Cut and finish', 'minutes' => 60, 'price' => '$65', 'text' => 'A consultation, wash, cut and blow-dry.'],
		['name' => 'Colour refresh', 'minutes' => 120, 'price' => '$140', 'text' => 'Root colour and gloss, with a patch test first.'],
		['name' => 'Deep-care facial', 'minutes' => 75, 'price' => '$95', 'text' => 'Cleanse, mask and massage for tired skin.'],
	]);
}

/** Frequently asked questions, also from a repeater. Used on the page and in the schema. */
function salon_faqs() {
	return salon_field('faqs', [
		['question' => 'Can I change my booking?', 'answer' => 'Yes. Call us at least 24 hours before your appointment.'],
		['question' => 'Do I need a patch test?', 'answer' => 'Yes, for all colour services. It takes five minutes, 48 hours before.'],
	]);
}
