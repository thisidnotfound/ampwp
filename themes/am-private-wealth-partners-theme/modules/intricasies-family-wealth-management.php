<style>
    .border-inset-light-blue {
        border-bottom: 4px solid #45A6DC;
    }
</style>

<div class="bg-wrap" style="background: white url(<?php echo site_url(); ?>/wp-content/uploads/2024/10/intricasies-family-wealth-management-bg.jpg) center center no-repeat; background-size: cover;">
    <?php 
    $section_copy = get_sub_field('section_copy'); 
    $cards = get_sub_field('cards');
    ?>
    <section id="intricasiesFamilyWealth" class="content-module">
        <div class="container-fluid px-2">
            <div class="container-flex">
                <div class="col-12 pb-5">
                    <h2 class="white-text text-center mx-auto">
                        <?php echo $section_copy; ?>
                    </h2>
                </div>
            </div>
            <div class="container-flex align-items-center">
                <?php foreach ($cards as $card) : ?>
                    <?php $card_title = $card['title']; ?>
                    <?php $card_image = $card['image']; ?>
                    <div class="col-12 col-md-6 col-lg-3 px-xl-4 mb-5" style="position: relative;">
                        <div style="position: relative;">

                            <img class="w-100 h-100 object-cover object-center border-inset-light-blue" src="<?php echo $card_image['url']; ?>" alt="<?php echo $card_image['title']; ?>">

                            <h3 class="white-text w-100 ps-4 mb-5" style="position:absolute; bottom: 0; left: 0;z-index: 3;">
                                <?php echo $card_title; ?>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>