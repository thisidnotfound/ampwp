<style>
    .gform_footer {
        display: none !important;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
    }
</style>
<div>
    <div class="row">
        <div class="col-12">
            <h2>Email Signature Form</h2>
            <p class="text-black">Add your Name, Position, Phone, Email and LinkedIn.
                <br>To avoid inconsistencies, capitalization must be entered correctly.
                <br>Name and Title should be first letter capitalized.
                <br>Email should be all lowercase.
                <br>You can continue to make edits and click the "Update Signature" button to see the changes.
                <br>Once the signature looks correct use the copy/paste button to paste into your Outlook signature panel
                <br>
                <br>FOR MOBILE: on iphone, after copy/paste shake your phone to "Undo change attributes", this will restore the coded formatting. You may have to delete space/line right below the address as well.
            </p>
        </div>
    </div>
    <div class="row align-items-center mt-5">
        <div class="col-12 col-md-5 me-md-auto mb-5">
            <?php echo do_shortcode('[gravityform id="2" title="false" description="false"]') ?>
            <div class="text-center"><button id="update-signature-button" class="btn btn-primary mt-3"><span><span>Update Signature</span></span></button></div>
        </div>
        <div class="col-12 col-md-5 border-primary">
            <div>
                <table id="signature" style="font-family: 'Times New Roman', Times, serif; color: #15365e; border:none !important; border-collapse: collapse; border-spacing: 0;" border="0" cellspacing="0" cellpadding="0" width="100%">
                    <tbody>
                        <tr>
                            <td class="contact-info" width="340">
                                <p id="signature-name" style="font-size: 16px; margin: 0; line-height: 16px;">David Upton</p>
                                <p id="signature-title" style="margin: 0; font-size: 14px; line-height: 14px; font-style: italic;">Associate</p>
                                <p id="signature-phone" style="margin: 10px 0 0; font-size: 12px; line-height: 12px;">(728) 900-7088 • (555) 555-5555</p>
                                <p style="margin: 0; font-size: 12px; line-height: 12px;">3825 PGA Blvd, Suite 1005 <br>Palm Beach Gardens, FL 33410</p>
                                <p style="margin: 10px 0 0; font-size: 12px; line-height: 12px;"><a style="color: #15365e; text-decoration: none;" href="https://www.ampwp.com">www.ampwp.com</a></p>
                                <table style="border:none !important; border-collapse: collapse; border-spacing: 0; margin: 10px 0 0" border="0" cellspacing="0" cellpadding="0">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <img width="160" height="30" src="<?php echo get_stylesheet_directory_uri(); ?>/images/email-signature/logo.png" alt="Alvarez & Marsal Private Wealth Partners">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding-top: 10px;"><p style="font-size: 10px; line-height: 12px; margin: 0;">Advisory services offered through A&M Private Wealth Partners, LLC, a registered investment adviser, doing business as Alvarez & Marsal Private Wealth Partners and AMPWP. Registration of an investment adviser does not imply any level of skill or training. A&M Private Wealth Partners does not offer legal or tax advice. Clients should engage a qualified attorney and/or accountant for legal and/or tax needs. Trade orders are not accepted by email, voicemail or through unlicensed personnel. All orders must be communicated personally to your Investment Adviser Representative. This email, and any attachments thereto, is intended for use only by the addressee(s) named herein and may contain confidential information. If you are not the intended recipient of this email, you are hereby notified that any dissemination, distribution or copying of this email, and any attachments thereto, is strictly prohibited. If you have received this email in error, please notify the sender by email or telephone and permanently delete.</p></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="text-start mt-5">
                <button class="copy-button" onclick="copySignature()">Copy Signature</button>
            </div>
        </div>
    </div>
</div>
<script>
    function isValidURL(string) {
        try {
            new URL(string);
            return true;
        } catch (_) {
            return false;
        }
    }

    function stripURLParameters(url) {
        try {
            const parsedURL = new URL(url);
            return `${parsedURL.origin}${parsedURL.pathname}`;
        } catch (_) {
            return url;
        }
    }

    function stripEmailParameters(email) {
        try {
            const parsedEmail = new URL(`mailto:${email}`);
            return parsedEmail.pathname;
        } catch (_) {
            return email;
        }
    }

    function sanitizeInput(input, pattern) {
        return input ? input.replace(pattern, '') : '';
    }

    function updateSignature() {
        const namePattern = /[^a-zA-Z\s'\-,().\/]/g;
        const titlePattern = /[^a-zA-Z\s'\-,().\/]/g;
        const phonePattern = /[^0-9\-\(\)\s]/g;
        // const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        let firstNameElement = document.getElementById('input_2_7'); // Replace with actual field ID for First Name
        let lastNameElement = document.getElementById('input_2_6'); // Replace with actual field ID for Last Name
        let titleElement = document.getElementById('input_2_4'); // Replace with actual field ID
        let phoneElement = document.getElementById('input_2_5'); // Replace with actual field ID
        // let emailElement = document.getElementById('input_1_4'); // Replace with actual field ID
        // let linkedinElement = document.getElementById('input_1_5'); // Replace with actual field ID
        

        if (!firstNameElement || !lastNameElement || !titleElement || !phoneElement) {
            alert('One or more form fields are missing.');
            return;
        }

        let firstName = firstNameElement.value;
        let lastName = lastNameElement.value;
        let name = `${firstName} ${lastName}`;
        let title = titleElement.value;
        let phone = phoneElement.value;
        // let email = emailElement.value;
        // let linkedin = linkedinElement.value;

        name = sanitizeInput(name, namePattern);
        title = sanitizeInput(title, titlePattern);
        phone = sanitizeInput(phone, phonePattern);

        console.log(name);

        // if (!emailPattern.test(email)) {
        //     alert('Invalid email address');
        //     return;
        // }

        // if (isValidURL(linkedin)) {
        //     linkedin = stripURLParameters(linkedin);
        //     document.getElementById('signature-linkedin').href = linkedin;
        // } else {
        //     alert('Invalid LinkedIn URL');
        //     return;
        // }

        // email = stripEmailParameters(email);

        document.getElementById('signature-name').textContent = name;
        document.getElementById('signature-title').innerHTML = title;
        document.getElementById('signature-phone').textContent = phone;
        // document.getElementById('signature-phone').querySelector('span').textContent = phone;
        // document.getElementById('signature-email').href = `mailto:${email}`;
        // document.getElementById('signature-email').querySelector('span').textContent = email;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const updateButton = document.getElementById('update-signature-button');
        updateButton.addEventListener('click', updateSignature);
    });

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