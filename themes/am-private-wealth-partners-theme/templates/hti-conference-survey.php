<?php /* Template Name: HTI Conference Survey */ ?>

<?php get_header('hti-survey'); ?>

<main>  
    <div class="hero-layout--light">			
        <section class="hero">
            <figure>
                <img src="<?php echo site_url(); ?>/wp-content/themes/am-private-wealth-partners-theme/images/hti-survey/hero.jpg" alt="familty on beach" style="width: 100%; height: 100%; object-fit:cover; object-position: center;">
            </figure>
            <div class="content">
                <div class="pe-5">
                    <div class="hero-body">
                        <span class="eyebrow font-size-18 line-height-24 letter-spacing-400 text-light-blue text-uppercase mb-3">A&M Trust</span>
                        <h1 classs="small">Built For Your Clients</h1> 
                        <p>At A&M Trust, trust administration is more than recordkeeping. It is governance, judgment, and execution delivered with discretion. We combine institutional rigor with the agility required to serve families whose assets, structures, and ambitions do not fit a template. Below is a list of differentiators when it comes to building the right plans for your clients and choosing a professional to execute the plan.</p>                                             
                    </div>
                </div>
            </div>
        </section>
	</div>

    <?php gravity_form( 3, false, false, false, false, false, 0, true); ?>
</main>

<?php get_footer('hti-survey'); ?>

<script>
    function gfWrapGroups(formId) {
    if (formId !== 3) return; // only target form 3
    const form = document.querySelector('#gform_wrapper_3');
    if (!form) return;

    const groups = [
        {
        wrapper: 'upper-fields content-module',
        fields: ['#field_3_9', '#field_3_1']
        },
        {
        wrapper: 'lower-fields content-module',
        fields: ['#field_3_3', '#field_3_10', '#field_3_11', '#field_3_5', '#field_3_13', '#field_3_7', '#field_3_12']
        }
    ];

    groups.forEach(group => {
        // Skip if already wrapped
        if (form.querySelector('.' + group.wrapper)) return;

        // Find the actual field elements in DOM order
        const elements = group.fields.map(sel => form.querySelector(sel)).filter(Boolean);
        if (!elements.length) return;

        // Create the outer + inner + third nested divs
        const outer = document.createElement('div');
        outer.className = group.wrapper;
        const inner = document.createElement('div');
        const third = document.createElement('div');

        // Insert the outer before the first field
        elements[0].parentNode.insertBefore(outer, elements[0]);

        // Add the inner div to the outer, then third div to inner
        outer.appendChild(inner);
        inner.appendChild(third);

        // Move all fields into the third nested div
        elements.forEach(el => third.appendChild(el));

        console.log(`✅ Wrapped ${group.fields.join(', ')} inside .${group.wrapper} > div`);
    });
    }

    // Run after DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => gfWrapGroups(3), 500);
    });

    // Run again after GF AJAX re-renders
    document.addEventListener('gform_post_render', function(event, formId) {
    gfWrapGroups(formId);
    });
</script>