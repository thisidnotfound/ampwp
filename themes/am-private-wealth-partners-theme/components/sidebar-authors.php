<?php

//this needs to be reworked. in the future it's likely that Insights authors will also have their headshot, title, etc.
//the default needs to be the relationship field, but if that's not set, then we need to fall back to the taxonomy

$terms = get_the_terms(get_the_ID(), 'insight-author'); ?>

<?php if ('' != $terms) { ?>
    <ul class="list-style-none">
        <li class="author">
            <span class="name d-block"><?php echo $terms[0]->name; ?></span>
        </li>
    </ul>
<?php } else { ?>
    <?php $authors = get_field('authors');

    if ($authors) { ?>
        <ul class="list-style-none">
            <?php foreach ($authors as $post) {
                setup_postdata($post);
                $name = get_the_title();
                $position_titles = get_the_terms($post->ID, 'position_title');
                $title = '';

                if ($position_titles && !is_wp_error($position_titles)) {
                    $titles = array();
                    foreach ($position_titles as $position_title) {
                        $titles[] = $position_title->name;
                    }
                    $title = join(', ', $titles);
                } ?>

                <li class="author">
                    <a href="<?php the_permalink(); ?>">
                        <span class="name d-block"><?php echo wp_kses_post($name); ?></span>
                        <span class="title d-block"><?php echo wp_kses_post($title); ?></span>
                    </a>
                </li>
            <?php }
            wp_reset_postdata(); ?>
        </ul>
    <?php } ?>
<?php } ?>