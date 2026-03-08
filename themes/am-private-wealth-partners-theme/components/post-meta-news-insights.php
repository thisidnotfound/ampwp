<?php $future_date = get_field('future_date');
if ($future_date) {
    $post_date = $future_date;
} else {
    $post_date = get_the_date();
} ?>

<div class="post-meta d-flex align-items-center">
    <time class="post-meta__date font-size-19 letter-spacing-150" datetime="<?php echo esc_html(date('c', strtotime($post_date))); ?>"><?php echo esc_html($post_date); ?></time>
    <span class="separator" style="margin: 0 1rem;">|</span>
    <?php
    $categories = get_the_terms(get_the_ID(), 'category');
    if ($categories && !is_wp_error($categories)) {
        echo '<ul class="post-meta__categories list-style-none">';
        foreach ($categories as $category) {
            if ($category->slug !== 'featured-insight') {
                echo '<li class="text-uppercase">' . esc_html($category->name) . '</li>';
            }
        }
        echo '</ul>';
    }
    ?>
</div>