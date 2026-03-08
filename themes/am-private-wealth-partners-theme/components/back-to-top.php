<div class="link">
    <!-- Back to Top Button -->
    <a id="back-to-top" class="hover-animate-up" role="button">
        <span class="label" style="text-transform:capitalize;">Back to the Top</span></a>
</div>


<script>
    // scripts.js

    document.addEventListener('DOMContentLoaded', function() {
        var backToTopButton = document.getElementById('back-to-top');

        window.addEventListener('scroll', function() {
            if (window.scrollY > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });
</script>