<?php
/**
 * Trust, Estate & Foundation Services - Expanded service details.
 *
 * This page is built from hardcoded modules (not ACF-driven) so it can be
 * auto-provisioned and stay consistent with the existing AMPWP visual system.
 */

$sections = [
    [
        'id' => 'trustee-services',
        'title' => 'Trustee Services',
        'copy' => "We can serve as sole or co-trustee, providing continuity, objectivity, and disciplined administration. Where appropriate, we can also serve within directed structures, coordinating closely with designated investment and distribution decision-makers.",
        'bg' => site_url('/wp-content/uploads/2024/10/Why-choose-AM-Private-Wealth.jpg'),
        'image' => site_url('/wp-content/uploads/2025/05/AMP-Image_02@2x.jpg'),
        'row_class' => 'row image-content',
        'theme' => 'dark',
    ],
    [
        'id' => 'estate-settlement-services',
        'title' => 'Estate Settlement Services',
        'copy' => "We support families throughout the administration process, helping ensure assets are identified, valued, and administered in accordance with the estate plan. Our work includes coordinating with counsel and tax advisors to keep key steps, filings, and timelines on track.",
        'bg' => site_url('/wp-content/uploads/2024/10/Hero-Why-AMPWP.jpg'),
        'image' => site_url('/wp-content/uploads/2024/12/AMPWP_TL_Clients-First@2x-scaled.jpg'),
        'row_class' => 'row content-image',
        'theme' => 'dark',
    ],
    [
        'id' => 'foundation-services',
        'title' => 'Foundation Services',
        'copy' => "We help families and advisors manage a foundation's lifecycle, from formation support through ongoing administration. This may include governance support, grantmaking administration, compliance coordination, and day-to-day operational oversight, depending on the structure and needs.",
        'bg' => site_url('/wp-content/uploads/2024/10/your-wealth-your-future-your-way-slider-bg-scaled-e1729361120109.jpg'),
        'image' => site_url('/wp-content/uploads/2024/12/A-Vision-For-AMPWP@2x-scaled.jpg'),
        'row_class' => 'row image-content',
        'theme' => 'dark',
    ],
    [
        'id' => 'real-estate-closely-held',
        'title' => 'Real Estate and Closely Held Businesses',
        'copy' => "Many fiduciary situations involve assets that do not fit neatly into a custody statement. We have experience overseeing complex, concentrated assets, including real estate, operating businesses, private investments, and other unique holdings, in coordination with management teams and outside advisors.",
        'bg' => site_url('/wp-content/uploads/2024/10/Family-Offices-Background.jpg'),
        'image' => site_url('/wp-content/uploads/2025/01/AMPWP_The-Future-of-Wealth-Advisors@2x.jpg'),
        'row_class' => 'row content-image',
        'theme' => 'dark',
    ],
    [
        'id' => 'agency-services',
        'title' => 'Agency Services & Specialized Fiduciary Roles',
        'copy' => "Some families want professional fiduciary support without appointing a corporate trustee or executor. In those cases, we can serve as agent, providing administration, recordkeeping, disbursement support, and coordination with advisors to reduce the operational burden on the named fiduciaries.\n\nWe can also support specialized roles in modern governance frameworks, including trust protector, distribution adviser, investment oversight roles, or board and entity-related fiduciary positions, as permitted and appropriate.",
        'bg' => site_url('/wp-content/uploads/2024/10/our-process-background.jpg'),
        'image' => site_url('/wp-content/uploads/2025/02/High-Net-Worth-Clients@2x.jpg'),
        'row_class' => 'row image-content',
        'theme' => 'dark',
    ],
    [
        'id' => 'private-trust-company',
        'title' => 'Private Trust Company Services',
        'copy' => "For families considering a private trust company, we support planning and design, entity formation coordination, implementation, and ongoing administration. We help families establish clear governance, operating procedures, and a sustainable oversight model that endures across generations.",
        'bg' => site_url('/wp-content/uploads/2024/10/Because-Experience-Matters-Background-e1729275647995.jpg'),
        'image' => site_url('/wp-content/uploads/2025/03/AMPWPW_Bond-Management@2x.jpg'),
        'row_class' => 'row content-image',
        'theme' => 'dark',
    ],
];

foreach ($sections as $s) {
    $id = esc_attr($s['id']);
    $title = wp_kses_post($s['title']);
    $bg = esc_url($s['bg']);
    $image = esc_url($s['image']);
    $row_class = esc_attr($s['row_class']);
    $theme = ($s['theme'] === 'light') ? 'theme-light' : 'theme-dark';
    $copy = wp_kses_post(wpautop($s['copy']));
    ?>
    <section id="<?php echo $id; ?>" class="content-module content-image-single-row tef-panel tef-panel--collapsed <?php echo esc_attr($theme); ?>" data-tef-panel="<?php echo $id; ?>" aria-hidden="true" style="background: url(<?php echo $bg; ?>) no-repeat center top; background-size: cover; max-height: 0;">
        <div>
            <div class="<?php echo $row_class; ?>">
                <figure>
                    <img src="<?php echo $image; ?>" alt="" loading="lazy" decoding="async">
                </figure>
                <div class="content">
                    <div>
                        <div>
                            <h2><?php echo $title; ?></h2>
                            <?php echo $copy; ?>
                            <div class="link hover-animate-up">
                                <a href="#contact"><span class="label">Contact Us</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}
