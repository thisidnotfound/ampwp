<?php if (!is_single()) {

	$prev_link = get_previous_posts_link('Newer Entries', $wp_query->max_num_pages);
	$next_link = get_next_posts_link( 'Older Entries', $wp_query->max_num_pages ); 
	
	if ($prev_link || $next_link) { ?>
	<nav class="pagination">
		<ul class="clearfix">
			<li class="older"><?php echo $next_link; ?></li>
			<li class="newer"><?php echo $prev_link; ?></li>
		</ul>
	</nav>
	<?php } ?>
<?php } ?>