<?php
get_header(); ?>

<main id="site-content">

    <h1>Search Care Homes</h1>

    <?php if ( have_posts() ) : ?>
        <div class="facility-grid">

            <?php while ( have_posts() ) : the_post(); ?>
                <div class="facility-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    <?php endif; ?>

                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>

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

                    <a href="<?php the_permalink(); ?>" class="button">View Details</a>
                </div>
            <?php endwhile; ?>

        </div>

        <?php the_posts_pagination(); ?>

    <?php else : ?>
        <p>No facilities found.</p>
    <?php endif; ?>

</main>

<?php
get_footer();
?>
