<?php
defined('ABSPATH') || exit;

/** Finds a field's value by its Admin Label, so the code still works if field numbers change. */
function salon_entry_value($form, $entry, $label) {
	foreach ($form['fields'] as $field) {
		if ($field->adminLabel === $label) return trim((string) rgar($entry, (string) $field->id));
	}
	return '';
}

/** Checks the date on the server, because a browser check can be skipped. */
add_filter('gform_field_validation_' . SALON_FORM_ID, function ($result, $value, $form, $field) {
	if ($field->adminLabel !== 'date' || !$result['is_valid'] || !$value) return $result;
	$date = DateTime::createFromFormat('!Y-m-d', is_array($value) ? '' : $value, wp_timezone());
	if (!$date || $date < new DateTime('tomorrow', wp_timezone())) {
		$result['is_valid'] = false;
		$result['message'] = 'Please choose a date from tomorrow onwards.';
	}
	return $result;
}, 10, 4);

/** Sends each booking to the CRM. The entry number stops a retry from creating a second lead. */
add_action('gform_after_submission_' . SALON_FORM_ID, function ($entry, $form) {
	if (!SALON_CRM_WEBHOOK) return;
	$response = wp_remote_post(SALON_CRM_WEBHOOK, [
		'timeout' => 8,
		'headers' => ['Content-Type' => 'application/json', 'Idempotency-Key' => 'gf-' . $entry['id']],
		'body'    => wp_json_encode([
			'name'    => salon_entry_value($form, $entry, 'name'),
			'email'   => salon_entry_value($form, $entry, 'email'),
			'phone'   => salon_entry_value($form, $entry, 'phone'),
			'service' => salon_entry_value($form, $entry, 'service'),
			'date'    => salon_entry_value($form, $entry, 'date'),
			'source'  => $entry['source_url'],
		]),
	]);
	$code = is_wp_error($response) ? 0 : wp_remote_retrieve_response_code($response);
	$ok = $code >= 200 && $code < 300;
	// A note on the entry shows staff whether the CRM received it.
	GFAPI::add_note($entry['id'], 0, 'CRM', $ok ? 'Sent to the CRM.' : 'Not sent to the CRM. Error code: ' . $code);
}, 10, 2);
