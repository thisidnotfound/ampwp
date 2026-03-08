<section id="all-insights" class="all-insights vert-padding bg-white">
    <div class="container">
        <?php echo do_shortcode('[ajax_load_more_filters id="newsinsights" target="news-insights-filters"]') ?>
        <?php echo do_shortcode('[ajax_load_more_filters id="sort" target="news-insights-filters"]') ?>
        <?php echo do_shortcode('[ajax_load_more 
        id="news-insights-filters" 
        loading_style="infinite fading-blocks" 
        target="newsinsights" 
        filters="true" 
        filters_scroll="true" 
        filters_scrolltop="80" 
        posts_per_page="15" 
        preloaded="true" 
        preloaded_amount="15" 
        seo="true" 
        theme_repeater="news-insights.php" 
        post_type="news-insights" 
        pause="false" 
        scroll="true" 
        progress_bar="true" 
        progress_bar_color="45A6DC" 
        button_label="More News & Insights" 
        button_loading_label="Loading..." 
        button_done_label="No News & Insights remaining" 
        no_results_text="No articles found."]');  ?>
    </div>
</section>