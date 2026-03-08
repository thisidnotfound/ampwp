<?php get_header(); ?>

<main>
    <?php
    $curauth = (isset($_GET['author_name'])) ? get_user_by('slug', $author_name) : get_userdata(intval($author));
    ?>
	<section class="page-header">
		<h1><?php echo $curauth->nickname; ?></h1>
	</section>

    <h2>About</h2>
    <dl>
        <dt>Website</dt>
        <dd><a href="<?php echo $curauth->user_url; ?>"><?php echo $curauth->user_url; ?></a></dd>
        <dt>Profile</dt>
        <dd><?php echo $curauth->user_description; ?></dd>
    </dl>

    <h2>Posts</h2>

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); 

        $attachment_ID = get_post_thumbnail_id( get_the_ID() );
        $featured_image = wp_get_attachment_image( $attachment_ID, 'post-thumbnail', false, '' ); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <figure>
            <?php if ('' != $featured_image) { ?>
                <a href="<?php echo get_permalink(); ?>"><?php echo $featured_image; ?></a>
            <?php } else { ?>
                <a href="<?php echo get_permalink(); ?>"><img src="<?php echo get_stylesheet_directory_uri(); ?>/img/default-image.png"></a>
            <?php } ?>
            </figure>
            <h2><a href="<?php echo get_permalink(); ?>"><?php echo get_the_title(); ?></a></h2>
            <?php the_excerpt(); ?>
            <?php echo get_the_author_link(); ?>
        </article>

    <?php endwhile; else: ?>
        <p><?php _e('No posts by this author.'); ?></p>

    <?php endif; ?>
</main>
<?php get_footer(); ?>