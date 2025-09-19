<?php
get_header(); ?>

<main id="site-content">

    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

                <h1><?php the_title(); ?></h1>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="facility-image">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <p><strong>Address:</strong> <?php the_field('address'); ?>, <?php the_field('postcode'); ?></p>
                <p><strong>Price:</strong> $<?php the_field('price_min'); ?> - $<?php the_field('price_max'); ?></p>
                <p><strong>Rooms:</strong> <?php the_field('rooms'); ?></p>
                <p><strong>Nurse Ratio:</strong> <?php the_field('nurse_ratio'); ?></p>
                <p><strong>24/7 Care:</strong> <?php echo get_field('care_24_7') ? 'Yes' : 'No'; ?></p>

                <?php 
                $languages = get_field('multilingual_staff');
                if( $languages ) {
                    echo '<p><strong>Languages Supported:</strong> ' . implode(', ', $languages) . '</p>';
                }
                ?>

                <?php 
                $services = get_the_terms( get_the_ID(), 'services' );
                if( $services && !is_wp_error($services) ) {
                    $service_list = wp_list_pluck($services, 'name');
                    echo '<p><strong>Services:</strong> ' . implode(', ', $service_list) . '</p>';
                }
                ?>

                <div class="facility-content">
                    <?php the_content(); ?>
                </div>

                <div class="facility-comments">
                    <?php comments_template(); ?>
                </div>

            </article>

        <?php endwhile;
    endif; ?>

</main>

<?php
get_footer();
?>
