<?php /* Template Name: Legal Template */ ?>

<?php get_header(); ?>

<main>
    <?php if (have_posts()) : ?>
        <article>
            <?php while (have_posts()) : the_post(); ?>
                <style>
                    .hero-legal>.container {
                        padding-top: 200px;

                    }
                </style>
                <section class="hero-legal bg-dark-blue" style="background: url('<?php echo get_stylesheet_directory_uri(); ?>/images/legal-background.jpg') no-repeat left 10% center; background-size: cover;">
                    <div class="container container-1140">
                        <div class="container-flex">
                            <div class="hero-content">
                                <h1 class="white-text pb-5"><?php the_title(); ?></h1>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="container container-1140">
                    <div class="container-flex">
                        <div class="post-content py-5">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>

                <?php // tags
                $post_tags = get_the_tags();
                if ($post_tags) { ?>
                    <nav>
                        <h4>Tags</h4>
                        <ul>
                            <?php foreach ($post_tags as $tag) {
                                echo '<li><a href="' . get_term_link($tag->term_id) . '">' . $tag->name . '</a></li>';
                            } ?>
                        </ul>
                    </nav>
                <?php } ?>
        </article>
    <?php endwhile; ?>
<?php endif; ?>
</main>
<?php get_footer(); ?>