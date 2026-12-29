<?php get_header(); ?>
<main class="mx-auto max-w-3xl px-5 py-12">
	<?php while (have_posts()) : the_post(); ?>
		<article class="mb-12"><h1 class="font-display text-3xl"><?php the_title(); ?></h1><div class="mt-4"><?php the_content(); ?></div></article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
