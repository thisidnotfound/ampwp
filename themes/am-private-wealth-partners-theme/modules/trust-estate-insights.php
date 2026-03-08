<?php
// Insights section. Links can be updated once the corresponding assets/pages are published.

$insights_index = site_url('/news-insights/');

$cards = [
    [
        'title' => "Beth's Visionary Piece",
        'text' => 'Exploring the future of fiduciary services and wealth stewardship in an evolving landscape.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2024/12/A-Vision-For-AMPWP@2x-scaled.jpg'),
    ],
    [
        'title' => 'Legacy Book',
        'text' => 'A standard work product approach to documenting and preserving family legacy across generations.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2024/12/AMPWP_TL_Clients-First@2x-scaled.jpg'),
    ],
    [
        'title' => 'Top 10 Differentiators',
        'text' => 'What sets A&M Trust apart in the competitive landscape of fiduciary services.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2025/01/AMPWP_The-Future-of-Wealth-Advisors@2x.jpg'),
    ],
    [
        'title' => 'Naming an Executor – One of the Most Important Decisions You Will Make',
        'text' => 'Understanding the critical role of executor selection and its impact on estate administration.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2025/02/High-Net-Worth-Clients@2x.jpg'),
    ],
    [
        'title' => 'Estate Trust Readiness Survey',
        'text' => 'Assess your preparedness and identify opportunities for optimal trust and estate planning.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2025/03/AMPWPW_Bond-Management@2x.jpg'),
    ],
];
?>

<section id="insights" class="content-module cards-page-links tef-insights-carousel">
    <div>
        <div class="section-header">
            <h2>Insights</h2>
        </div>

        <div class="splide" id="splide-tef-insights" aria-label="Insights">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach ($cards as $card) {
                        $img = esc_url($card['image']);
                        $href = esc_url($card['href']);
                        $title = wp_kses_post($card['title']);
                        $text = wp_kses_post($card['text']);
                    ?>
                        <li class="splide__slide">
                            <div class="card">
                                <a href="<?php echo $href; ?>" style="background: url(<?php echo $img; ?>) no-repeat center center; background-size: cover;">
                                    <div class="content">
                                        <div>
                                            <h2 class="white-text"><?php echo $title; ?></h2>
                                            <p class="white-text"><?php echo $text; ?></p>
                                            <div class="dummy-link"><span>Read More</span></div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.querySelector('#splide-tef-insights');
        if (!el || !window.Splide) return;

        new Splide('#splide-tef-insights', {
            type: 'slide',
            perPage: 3,
            perMove: 1,
            gap: '25px',
            pagination: true,
            arrows: true,
            rewind: true,
            breakpoints: {
                1024: { perPage: 2 },
                767: { perPage: 1 }
            }
        }).mount();
    });
</script>
