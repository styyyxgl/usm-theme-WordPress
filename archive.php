<?php get_header(); ?>

<main>
    <h2>Arhivă postări</h2>

    <?php if (have_posts()) :
        while (have_posts()) : the_post(); ?>
            <article>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p><em><?php the_date(); ?></em></p>
                <div><?php the_excerpt(); ?></div>
            </article>
        <?php endwhile;

        the_posts_navigation(); // paginare

    else : ?>
        <p>Nu există postări în arhivă.</p>
    <?php endif; ?>
</main>

<?php get_sidebar(); ?>
<?php get_footer(); ?>