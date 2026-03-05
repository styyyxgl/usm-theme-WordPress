<?php get_header(); ?>

<div class="content-wrapper">
    <?php get_sidebar(); ?>
    <main>
        <h2>Ultimele postări</h2>

        <?php
        $args = array(
            'posts_per_page' => 5
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
        ?>

            <article>
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <p><em><?php the_date(); ?></em></p>
                <div>
                    <?php the_excerpt(); ?>
                </div>
            </article>

        <?php
            endwhile;
            wp_reset_postdata();
        else :
        ?>

            <p>Nu există postări.</p>

        <?php endif; ?>

    </main>
</div>

<?php get_footer(); ?>