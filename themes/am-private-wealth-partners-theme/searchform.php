<form action="/" method="get">
	<label>Search</label>
    <input type="text" name="s" id="search" value="<?php the_search_query(); ?>" placeholder="<?php echo esc_attr_x( 'Enter keyword', 'placeholder' ) ?>" />
</form>