<?php
$title = get_the_title();
$link = get_the_permalink();
$publication_label = get_field('publication_label');
?>
<div class="col-12 col-md-6 col-xl-4 mb-5">
    <a class="card card-simple d-flex flex-column h-100" href="<?php echo esc_url($link); ?>">
        <div class="card-header">
            <?php get_template_part('components/post-meta-news-insights'); ?>
        </div>
        <div class="card-body">
            <?php $terms = get_the_terms(get_the_ID(), 'publication'); ?>
            <?php if ('' != $terms) { ?>
                <h4><?php echo $terms[0]->name; ?></h4>
            <?php } ?>
            <h3 class="link-dark-blue card-title"><?php echo wp_kses_post($title); ?></h3>
        </div>
        <div class="card-footer mt-auto">
            <div class="read-more-wrap" href="<?php echo esc_url($link); ?>"><span class="label">Read More</span></div>
        </div>
    </a>
</div>