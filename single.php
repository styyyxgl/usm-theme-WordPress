<?php get_header(); ?>

<div class="content-wrapper">
    <?php get_sidebar(); ?>
    <main>
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post(); ?>
                <article>
                    <h2><?php the_title(); ?></h2>
                    <p><em><?php the_date(); ?></em></p>
                    <div><?php the_content(); ?></div>
                </article>

                <?php
                // Include comentariile
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
                ?>

            <?php endwhile;
        else : ?>
            <p>Nu există postări.</p>
        <?php endif; ?>
    </main>
</div>

<?php get_footer(); ?>