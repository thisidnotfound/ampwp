jQuery(document).ready(function ($) {
    $('#post-filter').change(function () {
        var selectedAuthor = $(this).val();

        // Update the Ajax Load More query
        almFilterData.selectedAuthor = selectedAuthor;

        // Trigger the Ajax Load More reload
        if (typeof alm !== 'undefined') {
            alm.trigger('filter', almFilterData);
        }
    });
});