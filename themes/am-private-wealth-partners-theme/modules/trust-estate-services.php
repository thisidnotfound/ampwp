<?php
// Trust, Estate & Foundation Services - "What We Do" card grid.
// Markup intentionally mirrors the existing `cards-page-links` module so we get
// the same styling and hover behavior.

$services_intro = '"Working with you and your advisors, we help operationalize your wealth transfer plan and administer it in alignment with your intentions and governing documents."';

$cards = [
    [
        'title' => 'Trustee Services',
        'text' => 'Continuity, objectivity, and disciplined trust administration aligned to your governing documents.',
        'href' => '#trustee-services',
        'image' => site_url('/wp-content/uploads/2024/10/Why-choose-AM-Private-Wealth.jpg'),
    ],
    [
        'title' => 'Estate Settlement Services',
        'text' => 'Practical support to keep administration steps, filings, and timelines on track.',
        'href' => '#estate-settlement-services',
        'image' => site_url('/wp-content/uploads/2024/10/Hero-Why-AMPWP.jpg'),
    ],
    [
        'title' => 'Foundation Services',
        'text' => 'Lifecycle support from formation through ongoing governance, compliance, and operations.',
        'href' => '#foundation-services',
        'image' => site_url('/wp-content/uploads/2024/10/your-wealth-your-future-your-way-slider-bg-scaled-e1729361120109.jpg'),
    ],
    [
        'title' => 'Real Estate and Closely Held Businesses',
        'text' => 'Oversight for complex, concentrated assets that do not fit neatly into a custody statement.',
        'href' => '#real-estate-closely-held',
        'image' => site_url('/wp-content/uploads/2024/10/Family-Offices-Background.jpg'),
    ],
    [
        'title' => 'Agency Services & Specialized Fiduciary Roles',
        'text' => 'Professional administration and coordination without appointing a corporate trustee or executor.',
        'href' => '#agency-services',
        'image' => site_url('/wp-content/uploads/2024/10/our-process-background.jpg'),
    ],
    [
        'title' => 'Private Trust Company Services',
        'text' => 'Design, formation coordination, implementation, and sustainable long-term administration.',
        'href' => '#private-trust-company',
        'image' => site_url('/wp-content/uploads/2024/10/Because-Experience-Matters-Background-e1729275647995.jpg'),
    ],
];
?>

<section id="services" class="content-module cards-page-links">
    <div>
        <div class="section-header">
            <h2>What We Do</h2>
            <p><?php echo esc_html($services_intro); ?></p>
        </div>

        <div class="cards">
            <?php foreach ($cards as $card) {
                $img = esc_url($card['image']);
                $href = esc_url($card['href']);
                $title = wp_kses_post($card['title']);
                $text = wp_kses_post($card['text']);
                $target = ltrim($card['href'], '#');
            ?>
                <div class="card">
                    <a class="tef-service-card" href="<?php echo $href; ?>" data-tef-target="<?php echo esc_attr($target); ?>" aria-controls="<?php echo esc_attr($target); ?>" aria-expanded="false" style="background: url(<?php echo $img; ?>) no-repeat center center; background-size: cover;">
                        <div class="content">
                            <div>
                                <h2 class="white-text"><?php echo $title; ?></h2>
                                <p class="white-text"><?php echo $text; ?></p>
                                <div class="dummy-link"><span>Learn More</span></div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
