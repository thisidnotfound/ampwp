<?php if (class_exists('acf')) {
    if (have_rows('content_modules')):
        while (have_rows('content_modules')) : the_row();

            if (get_row_layout() == 'content_row_single_row') {
                get_template_part('modules/content-row-single-row');
            }

            if (get_row_layout() == 'content_row_multi_row') {
                get_template_part('modules/content-row-multi-row');
            }

            if (get_row_layout() == 'cards_page_links') {
                get_template_part('modules/cards-page-links');
            }
            if (get_row_layout() == 'section_featured_insights_query') {
                get_template_part('modules/featured-insights-query');
            }
            if (get_row_layout() == 'carousel_featured_insights_query') {
                get_template_part('modules/carousel-featured-insights-query');
            }
            if (get_row_layout() == 'section_insights_grid') {
                get_template_part('modules/insights-grid');
            }

            if (get_row_layout() == 'content_row_bios') {
                get_template_part('modules/content-row-bios');
            }

            if (get_row_layout() == 'bio_cards') {
                get_template_part('modules/bio-cards');
            }
            if (get_row_layout() == 'fp_why_ampwp') {
                get_template_part('modules/founding-partners-why-ampwp');
            }
            if (get_row_layout() == 'differentiated_sectors') {
                get_template_part('modules/differentiated-sectors');
            }
            if (get_row_layout() == 'intricasies_family_wealth_management') {
                get_template_part('modules/intricasies-family-wealth-management');
            }
            if (get_row_layout() == 'wwa_animation') {
                get_template_part('modules/wwa-animation');
            }
            if (get_row_layout() == 'am_diff_animation') {
                get_template_part('modules/am-diff-animation');
            }
            if (get_row_layout() == 'our_processs_animation') {
                get_template_part('modules/our-process-animation');
            }
            if (get_row_layout() == 'individuals_and_familes_pie_chart') {
                get_template_part('modules/individuals-and-familes-pie-chart');
            }
            if (get_row_layout() == 'why_ampwp_animation') {
                get_template_part('modules/why-ampwp-animation');
            }
            if (get_row_layout() == 'our_history_innovation') {
                get_template_part('modules/our-history-innovation');
            }

        endwhile;
    endif;
} else { ?>
    <section class="content-module editor">
        <p>To enable the content modules, please activate ACF</p>
    </section>
<?php } ?>