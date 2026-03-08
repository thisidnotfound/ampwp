<?php if (!is_single()) { 

	$total_pages = $wp_query->max_num_pages;
		 
	if ($total_pages > 1) {

	 	$big = 999999999;
		$current_page = max(1, get_query_var('paged'));

		echo '<nav class="pagination clearfix">';

		echo paginate_links(
			array(
			  	'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
			  	'current' => $current_page,
			  	'total' => $total_pages,
			  	'prev_text' => 'Prev',
			  	'next_text' => 'Next',
			  	'mid_size' => 1,
			  	'end_size' => 3
			)
		);

		echo '</nav>';   
	} 
} ?>