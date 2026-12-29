<?php get_header(); ?>
<main>
	<section class="mx-auto max-w-5xl px-5 pb-16 pt-10 sm:pt-20">
		<h1 class="max-w-2xl font-display text-4xl leading-tight sm:text-6xl"><?php echo esc_html(salon_field('headline', 'Hair and skin care, without the rush.')); ?></h1>
		<p class="mt-5 max-w-xl text-lg"><?php echo esc_html(salon_field('intro', 'One client at a time, so your appointment starts when we say it will.')); ?></p>
		<a class="btn mt-8" href="#book">Book an appointment</a>
	</section>

	<section class="bg-blush px-5 py-16">
		<div class="mx-auto max-w-5xl">
			<h2 class="font-display text-3xl">Services</h2>
			<ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
				<?php foreach (salon_services() as $s) : ?>
					<li class="rounded-2xl bg-white p-6">
						<h3 class="text-xl font-semibold"><?php echo esc_html($s['name']); ?></h3>
						<p class="mt-2"><?php echo esc_html($s['text']); ?></p>
						<p class="mt-4 font-semibold text-plum"><?php echo esc_html($s['price']); ?> · <?php echo (int) $s['minutes']; ?> min</p>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section id="book" class="mx-auto max-w-3xl px-5 py-16">
		<h2 class="font-display text-3xl">Book an appointment</h2>
		<div class="booking mt-8">
			<?php
			if (function_exists('gravity_form')) gravity_form(SALON_FORM_ID, false, false, false, null, true);
			else echo '<p>Online booking is not available right now. Please call us.</p>';
			?>
		</div>
	</section>

	<section class="mx-auto max-w-3xl px-5 pb-20">
		<h2 class="font-display text-3xl">Questions</h2>
		<?php foreach (salon_faqs() as $f) : ?>
			<details class="border-b border-plum/30 py-4">
				<summary class="cursor-pointer font-semibold"><?php echo esc_html($f['question']); ?></summary>
				<p class="mt-2"><?php echo esc_html($f['answer']); ?></p>
			</details>
		<?php endforeach; ?>
	</section>
</main>
<?php get_footer(); ?>
