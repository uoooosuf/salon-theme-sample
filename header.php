<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class('bg-cream text-ink antialiased'); ?>>
<?php wp_body_open(); ?>
<header class="mx-auto flex max-w-5xl items-center justify-between px-5 py-5">
	<a class="font-display text-2xl" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>
	<a class="btn" href="#book">Book</a>
</header>
