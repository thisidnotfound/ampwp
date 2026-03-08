<?php /* Template Name: Contact */ ?>

<?php get_header(); ?>

<main>
    <section class="content-module location-contact-form">
        <div>
            <div class="location">
                <h2>Contact Us</h2>
                <?php if( have_rows('locations_&_form') ): while ( have_rows('locations_&_form') ) : the_row(); 
                $primary_location_ID = get_sub_field('primary_location');
                $thumbnail_ID = get_post_thumbnail_id($primary_location_ID);
                $thumbnail_image = wp_get_attachment_image($thumbnail_ID, 'full'); 
                $title = get_the_title($primary_location_ID);
                $address = get_field('address', $primary_location_ID); ?>
                <div>
                    <div>
                        <?php echo $thumbnail_image; ?>
                        <h4><?php echo wp_kses_post($title); ?></h4>
                        <?php if ($address) { ?><address><?php echo wp_kses_post($address); ?></address><?php } ?>
                    </div>
                </div>
                <?php endwhile; endif; ?>
            </div>
            <?php gravity_form( '1', false, false, false, false, true, 0, true ); ?>
        </div>
    </section>

    <?php if( have_rows('locations_&_form') ): while ( have_rows('locations_&_form') ) : the_row(); 
    $other_locations = get_sub_field('other_locations'); ?>
    <section class="content-module locations">
        <div>
            <h2>Our Locations</h2>
            <div>
                <?php foreach ($other_locations as $location ) { 
                    $location_ID = $location;
                    $thumbnail_ID = get_post_thumbnail_id($location_ID);
                    $thumbnail_image = wp_get_attachment_image($thumbnail_ID, 'full'); 
                    $title = get_the_title($location_ID);
                    $address = get_field('address', $location_ID); ?>
                    <div class="location">
                        <div>
                            <?php echo $thumbnail_image; ?>
                            <h4><?php echo wp_kses_post($title); ?></h4>
                            <?php if ($address) { ?><address><?php echo wp_kses_post($address); ?></address><?php } ?>
                        </div>
                    </div>               
                <?php } ?>
            </div>
        </div>
    </section>
    <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>