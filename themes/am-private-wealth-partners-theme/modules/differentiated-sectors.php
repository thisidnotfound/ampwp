<style>
    @media (hover:hover) {
        .bg-wrap {
            background-attachment: fixed !important;
        }
    }
</style>

<div class="bg-wrap" style="background: white url(<?php echo get_template_directory_uri(); ?>/images/differentiated-sectors-bg.jpg) center center no-repeat; background-size: cover;">
    <?php $differentiated_sectors_title = get_sub_field('differentiated_sectors_title'); ?>
    <?php $differentiated_sectors_text = get_sub_field('differentiated_sectors_text'); ?>
    <?php $differentiated_sectors_image = get_sub_field('differentiated_sectors_image'); ?> 
    <section id="aNewWealthManagementModel" class="bio-cards content-module">
        <div class="container-fluid px-2">
            <div class="container-flex align-items-center">
                <div class="col-12 col-lg-6 mb-5 mb-lg-0">
                    <img class="w-100 h-100 object-cover object-center" src="<?php echo $differentiated_sectors_image['url']; ?>" alt="<?php echo $differentiated_sectors_image['alt']; ?>">
                </div>
                <div class="col-12 col-lg-5">
                    <h2 class="dark-blue-text my-0 py-0">
                        <?php echo $differentiated_sectors_title; ?>
                    </h2>
                    <div class="dark-blue-text mb-0"><?php echo $differentiated_sectors_text; ?></div>
                </div>

                <!-- <div class="col-12 col-lg-6 mb-5 mb-lg-0">
                    <img class="w-100 h-100 object-cover object-center" src="<?php // echo get_template_directory_uri(); ?>/images/ampwp-value.jpg" alt="Hands in a business suite crunching numbers with a fine pen.">
                </div>
                <div class="col-12 col-lg-5">
                    <h2 class="dark-blue-text my-0 py-0">
                        Delivering Value<br class="d-inline">
                        Through Excellence
                    </h2>
                    <p class="dark-blue-text mb-0">Our commitment to excellence is reflected in our discerning investment selection process, which seeks to identify both public and private solutions implemented by exceptional external and internal partners. Explore how our approach can help you achieve your financial goals with confidence and clarity.</p>
                </div> -->
            </div>
        </div>
    </section>
    <section id="aNewWealthManagementModel" class="bio-cards content-module">
        <?php 
        
            $sectors_section_title = get_sub_field('sectors_section_title'); 
            $sectors = get_sub_field('sectors');
        ?>
        
        <div class="container-fluid px-2" style="max-width: 926px;">
            
            <div class="container-flex align-items-center">
                <div class="col-12 mb-5">
                    <h2 class="dark-blue-text mt-0 py-0 text-center">
                        <?php echo $sectors_section_title; ?>
                    </h2>
                </div>
            </div>
            <div class="container-flex align-items-center">

                <?php foreach ($sectors as $sector) : ?>
                    <?php $sector_title = $sector['title']; ?>
                    <?php $sector_image = $sector['image']; ?>
                    <div class="col-12 col-md-6 col-lg-4 px-md-4 mb-5">
                        <div style="position: relative;">
                            <img class="w-100 h-100 object-cover object-center" src="<?php echo $sector_image['url']; ?>" alt="<?php echo $sector_image['title']; ?>">

                            <h3 class="white-text w-100 ps-4" style="position:absolute; bottom: 0; left: 0; z-index: 3;">
                                <?php echo $sector_title; ?>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>
</div>