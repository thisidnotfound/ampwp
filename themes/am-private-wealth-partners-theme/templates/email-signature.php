<?php /* Template Name: Email Signature */ ?>

<?php get_header(); ?>

<main>

    <style>
        .hero-legal>.container {
            padding-top: 200px;

        }

        .copy-button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #15365e;
            color: white;
            border: none;
            cursor: pointer;
            transition: .15s linear;
        }

        .copy-button:hover {
            background-color: #45A6DC;
        }
    </style>
    
    <section class="hero-legal bg-dark-blue" style="background: url('<?php echo get_stylesheet_directory_uri(); ?>/images/legal-background.jpg') no-repeat left 10% center; background-size: cover;">
        <div class="container l-wrapper">
            <div class="container-flex">
                <div class="hero-content">
                    <h1 class="white-text pb-5"><?php the_title(); ?></h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content-module email-signature">
        <div>
            <div>
                <table id="signature" style="font-family: 'Times New Roman', Times, serif; color: #15365e;">
                    <tr>
                        <td style="width: 20px;">
                            <img width="20px" height="200px" src="<?php echo get_stylesheet_directory_uri(); ?>/images/email-signature/sidebar.jpg" alt="Sidebar Image">
                        </td>
                        <td class="contact-info" style="padding-left: 20px;">
                            <p style="font-size: 22px; margin: 0; line-height: 22px;">David Upton</p>
                            <p style="margin: 0; font-size: 16px; line-height: 16px; font-style: italic;">Associate</p>
                            <p style="margin: 14px 0 0; font-size: 12px; line-height: 12px;">(728) 900-7088 • (555) 555-5555</p>
                            <p style="margin: 0; font-size: 12px; line-height: 12px;">3825 PGA Blvd, Suite 1005 <br>Palm Beach Gardens, FL 33410</p>
                            <p style="margin: 14px 0 0; font-size: 12px; line-height: 12px;"><a style="color: #15365e; text-decoration: none;" href="https://www.ampwp.com">www.ampwp.com</a></p>
                            <div style="margin: 10px 0 0; verticle-align: middle;">
                                <img width="46px" height="2px" src="<?php echo get_stylesheet_directory_uri(); ?>/images/email-signature/divider.jpg" alt="Divider">
                            </div>
                            <div style="margin: 14px 0 0">
                                <img width="160px" height="30px" src="<?php echo get_stylesheet_directory_uri(); ?>/images/email-signature/logo.png" alt="Alvarez & Marsal Private Wealth Partners">
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <button class="copy-button" onclick="copySignature()">Copy Signature</button>  
        </div>
    </section>
    
    <script>
      function copySignature() {
            const signature = document.getElementById('signature');
            const range = document.createRange();
            range.selectNode(signature);
            window.getSelection().removeAllRanges(); // Clear any existing selections
            window.getSelection().addRange(range);
            try {
                document.execCommand('copy');
                alert('Signature copied to clipboard!');
            } catch (err) {
                alert('Failed to copy signature. Please try again.');
            }
            window.getSelection().removeAllRanges(); // Clear the selection
        }
    </script>
</main>
<?php get_footer(); ?>