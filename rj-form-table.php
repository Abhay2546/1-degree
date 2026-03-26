<?php
//$P$B1A9zEqsoEbJ6SNe2z/KQYWEHgYx0/0
use Kunnu\Dropbox\Dropbox;
use Kunnu\Dropbox\DropboxApp;
use Kunnu\Dropbox\DropboxFile;

/**
 * Plugin Name: RJ Form Table
 * Description: A plugin to create a custom database table and store form submissions with steps.
 * Version: 1.3
 * Author: Rajendra Bargaiya
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Create the table on plugin activation
function custom_form_table_create()
{
    global $wpdb;

    $table_name = $wpdb->prefix . 'custom_form_table';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(255) NOT NULL,
        company_name VARCHAR(255) NOT NULL,
        company_address VARCHAR(255) NOT NULL,
        phone_number VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        project_name VARCHAR(255) NOT NULL,
        location VARCHAR(255) NOT NULL,
        additional_info TEXT NOT NULL,
        job_due_date VARCHAR(255) NOT NULL,
        file TEXT DEFAULT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

register_activation_hook(__FILE__, 'custom_form_table_create');

// Display the form with steps
// Display the form with steps
function custom_form_table_form()
{
    $site_key = '6Lf0d98qAAAAABnB7BCGzuUOlJf6svqUu7qBx826'; 
    ob_start(); 
    // If we’ve just been redirected here with ?submission=success, show a quick alert
    if ( isset( $_GET['submission'] ) && $_GET['submission'] === 'success' ) {
        echo '<script>alert("Your form has been submitted successfully!");</script>';
    }
    ?>
    <form action="" method="post" enctype="multipart/form-data" id="custom-form">
        <?php wp_nonce_field('custom_form_nonce_action', 'custom_form_nonce'); ?>
        <!-- Step 1 -->
        <div id="step-1" class="form-step">
            <p style="position: absolute; left: -9999px; top: -9999px; opacity: 0; pointer-events: none;">
                <label for="contact_details">Please leave this field empty</label>
                <input type="text" name="contact_details" id="contact_details" tabindex="-1" autocomplete="off">
            </p>
            <p>
                <label for="name">Client Name*</label>
                <input type="text" name="name" id="name" required>
            </p>
            <p>
                <label for="company-name">Company Name*</label>
                <input type="text" name="company-name" id="company-name" required>
            </p>
            <p>
                <label for="address">Company Address*</label>
                <input type="text" name="address" id="address" required>
            </p>
            <p>
                <label for="phone-number">Phone Number*</label>
                <input type="tel" name="phone-number" id="phone-number" required>
            </p>
            <p>
                <label for="email">Email*</label>
                <input type="email" name="email" id="email" required>
            </p>
            <p>
                <label for="project-name">Project Name*</label>
                <input type="text" name="project-name" id="project-name" required>
            </p>
            <p>
                <label for="job-due-date">Job Due Date*</label>
                <input type="date" name="job-due-date" id="job-due-date" required>
            </p>
            <p>
                <label for="location">Location*</label>
                <input type="text" name="location" id="location" required>
            </p>
            <p>
                <label for="additional-information">Additional Information</label>
                <textarea name="additional-information" id="additional-information" rows="5"></textarea>
            </p>
                
            <!-- <div class="g-recaptcha" style="grid-column: 1/-1;" data-sitekey="<?php echo $site_key; ?>"></div> -->
            
            <p class="form-note">
                <em>Note: Please include any links to the files you wish to share with your submission in the "Additional Information" section above. Ensure that the links are publicly accessible to avoid any access issues.</em>
            </p>
                <em>
                    You can submit the form without adding any documents by clicking the <strong>"Submit Without Documents"</strong> button. If you want to upload files, click <strong>"Next Step"</strong> to proceed to the file upload page.
                </em>
                <button type="button" id="next-step-1" style="margin-right: 10px;">Next Step</button><button type="submit" id="submit-without-documents" name="custom_form_submit" value="1">Submit Without Documents</button>
            <p class="form-note"> After pressing Next Step you will be taken to the Project File Uploader Page where you can upload your project docs. <br> If you have already provided a link to the files, there will be no need to upload files. Look out for a confirmation email. If you don’t get one, we did not receive your project. </p>
        </div>
        <input type="hidden" name="file-name" id="file_name">
        <input type="hidden" name="custom_form_submit" value="1">
    </form>
    <!--<form action="javascript:;">-->
    <!-- Step 2 (hidden initially) -->
    <div id="step-2" class="form-step" style="display: none;">
        <p>
            <label for="file-upload">Files</label>
            <input type="file" name="files[]" id="file-upload" accept="*/*" multiple style="padding: 10px 10px 10px 0; background-color: #efefef;">
            <!--<span id="file_required" style="display:none">Please Select File</span>-->
        </p>
        <div id="loader" class="loader" style="display: none"></div>
        <div id="submit" class="submit" style="display: none"></div>
        <p style="display: flex;">
            <button type="button" id="back-step" style="margin-right: 10px;">Back</button>
            <button id="btn_submit" type="button" onclick="uploadFile()">Submit</button>
        </p>
    </div>
    <!--</form>-->
    <style>
        .loader {
            width: fit-content;
            font-weight: bold;
            font-family: sans-serif;
            font-size: 30px;
            padding-bottom: 8px;
            background: linear-gradient(currentColor 0 0) 0 100%/0% 3px no-repeat;
            animation: l2 2s linear infinite;
        }
        .loader:before {
            content:"Uploading..."
        } 
        .submit {
            width: fit-content;
            font-weight: bold;
            font-family: sans-serif;
            font-size: 30px;
            padding-bottom: 8px;
            background: linear-gradient(currentColor 0 0) 0 100%/0% 3px no-repeat;
            animation: l2 2s linear infinite;
        }
        .submit:before {
            content:"Submitting..."
        }
        @keyframes l2 {to{background-size: 100% 3px}}
    </style>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
        const $step1 = $('#step-1');
        const $step2 = $('#step-2');
        const $nextStepButton = $('#next-step-1');
        const $backStepButton = $('#back-step');
        $nextStepButton.on('click', function () {
            const requiredFieldIds = [
                'name', 
                'company-name', 
                'phone-number', 
                'email', 
                'project-name', 
                'job-due-date', 
                'location'
            ];
            let isValid = true;
            // Remove error class from all fields
            requiredFieldIds.forEach(id => {
                $('#' + id).removeClass('error-field');
            });
            // Validate fields
            requiredFieldIds.forEach(id => {
                const $field = $('#' + id);
                const value = $field.val().trim();
                if (value === '') {
                    isValid = false;
                    $field.addClass('error-field');
                }
                if (id === 'email' && value !== '') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(value)) {
                        isValid = false;
                        $field.addClass('error-field');
                    }
                }
            });
            // Check reCAPTCHA
            // var recaptchaResponse = grecaptcha.getResponse();
            // if (recaptchaResponse.length === 0) {
            //     alert('Please complete the CAPTCHA.');
            //     return false;
            // }
            if (!isValid) {
                event.preventDefault();
                alert('Please fill out all required fields correctly.');
                return;
            }
             var formData = {
            'name': $('#name').val(),
            'company-name': $('#company-name').val(),
            'company-address': $('#company-address').val(),
            'phone-number': $('#phone-number').val(),
            'email': $('#email').val(),
            'project-name': $('#project-name').val(),
            'location': $('#location').val(),
            'additional-info': $('#additional-info').val(),
            'job-due-date': $('#job-due-date').val(),
            // 'g-recaptcha-response': grecaptcha.getResponse(),
            'security': '<?php echo wp_create_nonce("send_email_nonce"); ?>'
        };
        $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'POST',
                data: {
                    action: 'send_email',
                    ...formData
                },
                success: function(response) {
                if (response.success) {
                    console.log(response.data);
                    // MODIFICATION: Create a hidden field for the security token
                        if (response.data.security_token) {
                            let tokenInput = document.createElement('input');
                            tokenInput.type = 'hidden';
                            tokenInput.name = 'form_security_token';
                            tokenInput.value = response.data.security_token;
                            document.getElementById('custom-form').appendChild(tokenInput);
                        }
                    $step1.hide();
                    $step2.show();
                } else {
                // MODIFICATION: Alert the user if the AJAX call fails (e.g., CAPTCHA fail)
                    alert(response.data || 'An error occurred during validation. Please try again.');
                    console.log(response.data);
                }
                },
                error: function() {
                    console.log('An error occurred.');
                    // $('#email-response').html('An error occurred.');
                }
            });
        });
        $backStepButton.on('click', function () {
            $step1.show();
            $step2.hide();
        });
    });
</script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://unpkg.com/dropbox/dist/Dropbox-sdk.min.js"></script>
    <script>
          document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('custom-form');
            form.addEventListener('submit', function(e) {
                if (form.querySelector('input[name="skip_captcha"]')) return;
              // if CAPTCHA not solved, block submission
            //   if (grecaptcha.getResponse().length === 0) {
            //     e.preventDefault();
            //     alert('Please complete the CAPTCHA before continuing.');
            //   }
            });
          });
    </script>
    <script>
        async function refreshAccessToken() {
            const clientId = 'vtrwa2ex0n9266g'; // Replace with your Dropbox App Key
            const clientSecret = 'a27tscec1h6v1zr'; // Replace with your Dropbox App Secret
            const refreshToken = 'D_A9IDMgUr4AAAAAAAAAAYygY1cNFM95zMdsgDH7DTMGM7fGowDJx2WfUrGRMcBC'; // Replace with your Dropbox Refresh Token
            const response = await fetch('https://api.dropboxapi.com/oauth2/token', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    grant_type: 'refresh_token',
                    refresh_token: refreshToken,
                    client_id: clientId,
                    client_secret: clientSecret,
                }),
            });
            const data = await response.json();
            if (response.ok) {
                return data.access_token;
            } else {
                console.error('Failed to refresh access token:', data);
                throw new Error(data.error_description || 'Failed to refresh access token');
            }
        }
        function toggleLoader(show=true) {
            if(show){
                document.getElementById('btn_submit').style.display = "none";
                document.getElementById('loader').style.display = "block";
            } else {
                document.getElementById('btn_submit').style.display = "block";
                document.getElementById('loader').style.display = "none";
            }
        }      
        function toggleSubmit(show=true) {
            if(show){
                document.getElementById('btn_submit').style.display = "none";
                document.getElementById('submit').style.display = "block";
            } else {
                document.getElementById('btn_submit').style.display = "block";
                document.getElementById('submit').style.display = "none";
            }
        }
        async function uploadFile() {
            const UPLOAD_FILE_SIZE_LIMIT = 150 * 1024 * 1024;
             toggleLoader();
            let ACCESS_TOKEN = await refreshAccessToken();
            let dbx = new Dropbox.Dropbox({ accessToken: ACCESS_TOKEN });
            let fileInput = document.getElementById('file-upload');
            let files = fileInput.files;
            if(files.length === 0){
                toggleSubmit();
                document.getElementById('custom-form').submit();
                return;
            }
            for (let file of files) {
                if (file.size < UPLOAD_FILE_SIZE_LIMIT) { // File is smaller than 150 MB - use filesUpload API
                    await dbx.filesUpload({path: '/' + file.name, contents: file})
                        .then(async function(response) {
                            // Get shared link for the uploaded file
                    const linkResponse = await dbx.sharingCreateSharedLinkWithSettings({
                        path: response.result.path_display,
                    });
                    document.getElementById('file_name').value +=
                        (document.getElementById('file_name').value ? ',' : '') + linkResponse.result.url;
                            // document.getElementById('file_name').value = response.result.name;
                        })
                        .catch(function(error) {
                            console.error(error.error || error);
                        });
                } else { // File is bigger than 150 MB - use filesUploadSession* API
                    const maxBlob = 12 * 1024 * 1024; // 8MB - Dropbox JavaScript API suggested chunk size
                    let workItems = [];
                    let offset = 0;
                    while (offset < file.size) {
                        let chunkSize = Math.min(maxBlob, file.size - offset);
                        workItems.push(file.slice(offset, offset + chunkSize));
                        offset += chunkSize;
                    }
                    const task = workItems.reduce(async (acc, blob, idx, items) => {
                        const sessionId = await acc;
                        if (idx == 0) {
                            // Starting multipart upload of file
                            // return acc.then(function() {
                            //     return dbx.filesUploadSessionStart({ close: false, contents: blob})
                            //         .then(response => response.result.session_id)
                            // });
                             try {
                                    const response = await dbx.filesUploadSessionStart({
                                        close: false,
                                        contents: blob,
                                    });
                                    return response.result.session_id;
                                } catch (error) {
                                    console.error('Error starting upload session:', error);
                                    throw error;
                                }
                        } else if (idx < items.length-1) {
                            // Append part to the upload session
                            // return acc.then(function(sessionId) {
                            //     let cursor = { session_id: sessionId, offset: idx * maxBlob };
                            //     return dbx.filesUploadSessionAppendV2({ cursor: cursor, close: false, contents: blob }).then(() => sessionId);
                            // });
                            try {
                                    let cursor = { session_id: sessionId, offset: idx * maxBlob };
                                    await dbx.filesUploadSessionAppendV2({
                                        cursor: cursor,
                                        close: false,
                                        contents: blob,
                                    });
                                    return sessionId;
                                } catch (error) {
                                    console.error('Error appending to session:', error);
                                    throw error;
                                }
                        } else {
                            // Last chunk of data, close session
                            // return acc.then(function(sessionId) {
                            //     let cursor = { session_id: sessionId, offset: file.size - blob.size };
                            //     let commit = { path: '/' + (Math.floor(Math.random() * 999) + 1)+file.name, mode: 'add', autorename: true, mute: false };
                            //     return dbx.filesUploadSessionFinish({ cursor: cursor, commit: commit, contents: blob });
                            // });
                            try {
                                    let cursor = { session_id: sessionId, offset: file.size - blob.size };
                                    let commit = {
                                        path: '/' + file.name,
                                        mode: 'add',
                                        autorename: true,
                                        mute: false,
                                    };
                                    const response = await dbx.filesUploadSessionFinish({
                                        cursor: cursor,
                                        commit: commit,
                                        contents: blob,
                                    });
                                    return response.result;
                                } catch (error) {
                                    console.error('Error finishing session:', error);
                                    throw error;
                                }
                        }
                    }, Promise.resolve());
                    // task.then(function(result) {
                    //     console.log('upload result',result);
                    //     document.getElementById('file_name').value = result.result.name
                    //     // document.getElementById('custom-form').submit();
                    // }).catch(function(error) {
                    //     console.error(error);
                    //     toggleLoader(false);
                    // });
                    try {
                        const result = await task;
                        console.log('Upload result:', result);
                        // document.getElementById('file_name').value = result.name;
                        // document.getElementById('file_name').value +=
                        // (document.getElementById('file_name').value ? ',' : '') + response.result.name;
                    const linkResp = await dbx.sharingCreateSharedLinkWithSettings({
                              path: result.path_display
                            });
                            document.getElementById('file_name').value +=
                              (document.getElementById('file_name').value ? ',' : '') +
                              linkResp.result.url;
                    } catch (error) {
                        console.error('Error during large file upload:', error);
                    }
                }
            }
            toggleLoader(false);
            alert('All files uploaded successfully — submitting form now.');
            // 1) Add a hidden “skip_captcha” field so PHP knows to skip the check
            // let skip = document.createElement('input');
            // skip.type  = 'hidden';
            // skip.name  = 'skip_captcha';
            // skip.value = '1';
            // document.getElementById('custom-form').appendChild(skip);
            document.getElementById('custom-form').submit()
            return false;
        }
    </script>
    <?php
    return ob_get_clean();
}

add_shortcode('custom_form_table_form', 'custom_form_table_form');


function handle_send_email() {
     check_ajax_referer('send_email_nonce', 'security');
     
     // ─── reCAPTCHA v2 server-side check ───────────────────────────────────
    // $recaptcha_secret   = '6Lf0d98qAAAAAPG9erx0y5ISYY_ls08-ltzspDaR';
    // $recaptcha_response = sanitize_text_field( $_POST['g-recaptcha-response'] ?? '' );

    // if ( empty( $recaptcha_response ) ) {
    //     wp_send_json_error( 'Please complete the CAPTCHA.' );
    // }

    // $verify = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', [
    //     'body' => [
    //         'secret'   => $recaptcha_secret,
    //         'response' => $recaptcha_response,
    //         'remoteip' => $_SERVER['REMOTE_ADDR'],
    //     ]
    // ] );

    // if ( is_wp_error( $verify ) ) {
    //     wp_send_json_error( 'CAPTCHA verification error. Please try again.' );
    // }

    // $result = json_decode( wp_remote_retrieve_body( $verify ), true );
    // if ( empty( $result['success'] ) || $result['success'] !== true ) {
    //     wp_send_json_error( 'CAPTCHA verification failed. Please try again.' );
    // }
     
    // Collect form data from POST request
    $form_data = array(
        'name' => sanitize_text_field($_POST['name']),
        'company_name' => sanitize_text_field($_POST['company-name']),
        'company_address' => sanitize_text_field($_POST['company-address']),
        'phone_number' => sanitize_text_field($_POST['phone-number']),
        'email' => sanitize_email($_POST['email']),
        'project_name' => sanitize_text_field($_POST['project-name']),
        'location' => sanitize_text_field($_POST['location']),
        'additional_info' => sanitize_textarea_field($_POST['additional-info']),
        'job_due_date' => sanitize_text_field($_POST['job-due-date']),
    );

    // Prepare email details
    $admin_email = "abhay.zingre@dhaninfo.biz";
    $subject = 'New Form Submission: ' . $form_data['project_name'] . ' (Due: ' . $form_data['job_due_date'] . ')';
    $message = "You have received a new form submission. Here are the details:\n\n";
    $message .= "Name: " . $form_data['name'] . "\n";
    $message .= "Company Name: " . $form_data['company_name'] . "\n";
    $message .= "Company Address: " . $form_data['company_address'] . "\n";
    $message .= "Phone Number: " . $form_data['phone_number'] . "\n";
    $message .= "Email: " . $form_data['email'] . "\n";
    $message .= "Project Name: " . $form_data['project_name'] . "\n";
    $message .= "Location: " . $form_data['location'] . "\n";
    $message .= "Additional Information: " . $form_data['additional_info'] . "\n";
    $message .= "Job Due Date: " . $form_data['job_due_date'] . "\n";
    $message .= "\n\nThanks,\nhttps://1-degree.com";

    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $form_data['email']
    );

    // Use wp_mail() to send the email
    if (!wp_mail($admin_email, $subject, $message, $headers)) {
        // wp_send_json_success('Email sent successfully!');
         wp_send_json_error('Failed to send email. Please try again later.');
    } 
    
    
    // MODIFICATION: Generate and store the security token
    // This token proves that the user passed the CAPTCHA.
    $security_token = wp_generate_password(64, false);
    $transient_key = 'form_token_' . md5($security_token);

    // Store the token in a transient that expires in 1 hour.
    set_transient($transient_key, $security_token, HOUR_IN_SECONDS);

    // MODIFICATION: Send the token back to the JavaScript
    // We send back the security token itself, which will be submitted with the form.
    wp_send_json_success([
        'message' => 'Email sent and validation successful!',
        'security_token' => $security_token,
    ]);

    wp_die();
}
add_action('wp_ajax_send_email', 'handle_send_email');
add_action('wp_ajax_nopriv_send_email', 'handle_send_email');

// Send email notification after form submission
function send_form_submission_email($form_data)
{
    // $admin_email = get_option('admin_email');
    $admin_email = "abhay.zingre@dhaninfo.biz";
    $subject = 'New Form Submission: ' . $form_data['project_name'] . ' (Due: ' . $form_data['job_due_date'] . ')';
    $message = "You have received a new form submission. Here are the details:\n\n";
    $message .= "Name: " . $form_data['name'] . "\n";
    $message .= "Company Name: " . $form_data['company_name'] . "\n";
    $message .= "Company Address: " . $form_data['company_address'] . "\n";
    $message .= "Phone Number: " . $form_data['phone_number'] . "\n";
    $message .= "Email: " . $form_data['email'] . "\n";
    $message .= "Project Name: " . $form_data['project_name'] . "\n";
    $message .= "Location: " . $form_data['location'] . "\n";
    $message .= "Additional Information: " . $form_data['additional_info'] . "\n";
    $message .= "Job Due Date: " . $form_data['job_due_date'] . "\n";
    $message .= "File URL: " . $form_data['file'] . "\n";
    $message .= "\n\nThanks,\nhttps://1-degree.com";


    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $form_data['email']
    );

    // Use wp_mail() to send the email
    wp_mail($admin_email, $subject, $message, $headers);

    $customer_email = $form_data['email'];
    $customer_subject = 'Project Submission: ' . $form_data['project_name'] . ' (Due: ' . $form_data['job_due_date'] . ')';
    $customer_message = "
        <html>
            <body>
                <p>Welcome to the World of 1-Degree,</p>
                <p>Your project has been received and is under review. We will reach out with questions. For additional info, contact us at <a href='mailto:Estimating@1-Degree.com'>Estimating@1-Degree.com</a>.</p>
                <p>Keep an eye out for our estimate email and respond promptly to secure your spot, as our schedule is in high demand.</p>
        <div style='font-family:Verdana, Arial, Helvetica, sans-serif; font-size:13px; color:#222;'>
    <p style='margin:0; padding:0; color:#222;'>Thank you,</p>
    <br>
    
    
    
    <table style='border-collapse:collapse;' cellpadding='0' cellspacing='0' border='0'>
<tbody><tr style='height:0.75pt;'>
<td style='width:48.75pt;height:0.75pt;padding:0 0.75pt;' valign='top'><table style='border-collapse:collapse;' cellpadding='0' cellspacing='0' border='0'>
<tbody><tr>
<td style='width:48.75pt;padding:0 0.75pt 0 0;' valign='top'>
<p style='font-size:12pt;font-family:Aptos,sans-serif;text-align:center;margin:0;' align='center'><span style='color: rgb(5, 68, 111) !important;'>
 <img src='https://1-degree.com/wp-content/uploads/2025/02/gmail-logo.png' alt='photo' id='m_-5358074636849248355Picture_x0020_1687296350' width='64' height='64' style='width: 0.677in; height: 0.677in; margin-top: 0px; margin-bottom: 0px;' data-image-whitelisted='' class='CToWUd' data-bit='iit'>
</span></p></td></tr></tbody></table></td>
<td style='height:0.75pt;padding:0 0 0 10.5pt;' valign='top'><table style='border-collapse:collapse;' cellpadding='0' cellspacing='0' border='0'>
<tbody><tr>
<td style='padding:0 0 10.5pt 0;border-style:none none solid none;border-bottom-width:1.5pt;border-bottom-color:#BDBDBD;' nowrap=''>
<p style='font-size:12pt;font-family:Aptos,sans-serif;margin:0.1pt;line-height:120%;'><b><span style='color: rgb(69, 102, 142) !important; font-family: Arial, sans-serif;'>Estimating Division</span></b><span style='color: rgb(5, 68, 111) !important;'> <br>
</span><b><span style='color: rgb(100, 100, 100) !important; font-size: 10pt; font-family: Arial, sans-serif; line-height: 120%;'>RFQ,&nbsp;1-Degree Estimating Service</span></b><span style='color: rgb(5, 68, 111) !important;'></span></p></td></tr>
<tr>
<td style='width:300pt;padding:10.5pt 0 0 0;' nowrap=''>
<p style='font-size:12pt;font-family:Aptos,sans-serif;margin:0.75pt;line-height:95%;'><span style='color: rgb(33, 33, 33) !important; font-size: 9pt; font-family: Arial, sans-serif; line-height: 95%;'>239-707-4306</span><span style='color: rgb(5, 68, 111) !important; font-size: 9pt; font-family: Arial, sans-serif; line-height: 95%;'>&nbsp;| <a data-auth='NotApplicable' rel='noopener noreferrer' target='_blank' href='http://www.1-degree.com/' title='http://www.1-degree.com/' data-linkindex='0'>www.1-degree.com</a>&nbsp;|&nbsp;</span><u><span style='color: rgb(33, 33, 33) !important; font-size: 9pt; font-family: Arial, sans-serif; line-height: 95%;'><a href='mailto:Estimating@1-degree.com' title='mailto:Estimating@1-degree.com' data-linkindex='1'>Estimating@1-degree.com</a></span></u><span style='color: rgb(5, 68, 111) !important; font-size: 9pt; font-family: Arial, sans-serif; line-height: 95%;'></span></p></td></tr>
<tr>
<td style='width:191.25pt;padding:6pt 0 0 0;' nowrap=''>
<p style='font-size:12pt;font-family:Aptos,sans-serif;margin:0.75pt;line-height:95%;'><span style='color: rgb(5, 68, 111) !important; font-size: 9pt; font-family: Arial, sans-serif; line-height: 95%;'><a data-auth='NotApplicable' rel='noopener noreferrer' target='_blank' href='https://maps.google.com/?q=' title='https://maps.google.com/?q=' data-linkindex='2'><span style='color: rgb(33, 33, 33) !important;'>'Welcome to the World of 1-Degree'</span></a></span></p></td></tr>
<tr>
<td style='padding:10.5pt 0 0 0;'><table cellpadding='0' cellspacing='0' border='0'>
<tbody><tr>
<td style='padding:0 4.5pt 0 0;'>
<p style='font-size:12pt;font-family:Aptos,sans-serif;text-align:center;margin:0.75pt;' align='center'>
<a data-auth='NotApplicable' rel='noopener noreferrer' target='_blank' href='https://www.facebook.com/profile.php?id=61573028546861' title='https://www.facebook.com/profile.php?id=61573028546861' data-linkindex='3'><span style='text-decoration:none;'>
<img src='https://1-degree.com/wp-content/uploads/2025/02/facebook.png' alt='facebook' id='m_-5358074636849248355Picture_x0020_27835187' width='24' height='24' style='width: 0.25in; height: 0.25in; margin-top: 0px; margin-bottom: 0px;' data-image-whitelisted='' class='CToWUd' data-bit='iit'>
</span>
</a><span style='color: rgb(5, 68, 111) !important;'>
</span></p></td></tr></tbody></table></td></tr></tbody></table></td></tr></tbody></table>
    
</div>

                
            </body>
        </html>
    ";

    $headers = array('Content-Type: text/html; charset=UTF-8');

    wp_mail($customer_email, $customer_subject, $customer_message, $headers);

}

// Include email sending in form submission handler
function custom_form_table_handle_submission()
{
    if (isset($_POST['custom_form_submit'])) {
        // Verify nonce
        if (!isset($_POST['custom_form_nonce']) || !wp_verify_nonce($_POST['custom_form_nonce'], 'custom_form_nonce_action')) {
            wp_die('Nonce verification failed.');
        }
         // MODIFICATION: Add Honeypot check
        if (!empty($_POST['contact_details'])) {
            wp_die('Bot detected.');
        }
        // MODIFICATION: New validation logic
        $is_submission_with_files = isset($_POST['form_security_token']);
        // $is_submission_without_files = isset($_POST['g-recaptcha-response']);
        // if ( empty( $_POST['skip_captcha'] ) && ! empty( $_POST['g-recaptcha-response'] ) ) {
        //     $recaptcha_secret   = '6Lf0d98qAAAAAPG9erx0y5ISYY_ls08-ltzspDaR';
        //     $recaptcha_response = sanitize_text_field( $_POST['g-recaptcha-response'] );
    
        //     // Double-check it’s not empty
        //     if ( empty( $recaptcha_response ) ) {
        //         wp_die( 'Please complete the CAPTCHA.' );
        //     }
    
        //     // Verify with Google
        //     $verify = wp_remote_post( 'https://www.google.com/recaptcha/api/siteverify', [
        //         'body' => [
        //             'secret'   => $recaptcha_secret,
        //             'response' => $recaptcha_response,
        //             'remoteip' => $_SERVER['REMOTE_ADDR']
        //         ]
        //     ] );
    
        //     if ( is_wp_error( $verify ) ) {
        //         wp_die( 'Error verifying CAPTCHA. Please try again later.' );
        //     }
    
        //     $result = json_decode( wp_remote_retrieve_body( $verify ), true );
        //     if ( empty( $result['success'] ) || $result['success'] !== true ) {
        //         wp_die( 'reCAPTCHA verification failed. Please try again.' );
        //     }
        // }
         if ($is_submission_with_files) {
            // This is the submission from Step 2 after file uploads.
            // Validate using our security token.
            $submitted_token = sanitize_text_field($_POST['form_security_token']);
            $transient_key = 'form_token_' . md5($submitted_token);
            $stored_token = get_transient($transient_key);
            // Immediately delete the transient so it can't be used again.
            delete_transient($transient_key);
            if (false === $stored_token || !hash_equals($stored_token, $submitted_token)) {
                // hash_equals is crucial for preventing timing attacks.
                wp_die('Invalid or expired submission token. Please try again.');
            }
            // If we get here, the token was valid. Proceed with submission.
        } 
        // elseif ($is_submission_without_files) {
        //     // This is the submission from the "Submit Without Documents" button
        //     // Validate using the original reCAPTCHA response.
        //     $recaptcha_secret   = '6Lf0d98qAAAAAPG9erx0y5ISYY_ls08-ltzspDaR';
        //     $recaptcha_response = sanitize_text_field($_POST['g-recaptcha-response']);
        //     if (empty($recaptcha_response)) {
        //         wp_die('Please complete the CAPTCHA.');
        //     }
        //     $verify = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', [
        //         'body' => [
        //             'secret'   => $recaptcha_secret,
        //             'response' => $recaptcha_response,
        //             'remoteip' => $_SERVER['REMOTE_ADDR']
        //         ]
        //     ]);
        //     if (is_wp_error($verify)) {
        //         wp_die('Error verifying CAPTCHA. Please try again later.');
        //     }
        //     $result = json_decode(wp_remote_retrieve_body($verify), true);
        //     if (empty($result['success']) || $result['success'] !== true) {
        //         wp_die('reCAPTCHA verification failed. Please try again.');
        //     }
        //     // CAPTCHA is valid. Proceed with submission.
        // } 
        else {
            // Neither a token nor a CAPTCHA response was found. Invalid request
            wp_die('Invalid form submission.');
        }
        // // reCAPTCHA verification
        // $recaptcha_secret = '6Lf0d98qAAAAAPG9erx0y5ISYY_ls08-ltzspDaR';
        // $recaptcha_response = $_POST['g-recaptcha-response'];

        // if (empty($recaptcha_response)) {
        //     wp_die('Please complete the CAPTCHA.');
        // }

        // $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
        // $response = wp_remote_post($verify_url, array(
        //     'method'    => 'POST',
        //     'body'      => array(
        //         'secret'   => $recaptcha_secret,
        //         'response' => $recaptcha_response
        //     )
        // ));

        // // Handle response and check for errors
        // if (is_wp_error($response)) {
        //     wp_die('There was an error verifying the CAPTCHA. Please try again later.');
        // }

        // $body = wp_remote_retrieve_body($response);
        // $result = json_decode($body);

        // if (!$result->success) {
        //     wp_die('reCAPTCHA verification failed. Please try again.');
        // }

        global $wpdb;

        // Sanitize input
        $name = sanitize_text_field($_POST['name']);
        $company_name = sanitize_text_field($_POST['company-name']);
        $company_address = sanitize_text_field($_POST['address']);
        $phone_number = sanitize_text_field($_POST['phone-number']);
        $email = sanitize_email($_POST['email']);
        $project_name = sanitize_text_field($_POST['project-name']);
        $job_due_date = sanitize_text_field($_POST['job-due-date']);
        $location = sanitize_text_field($_POST['location']);
        $additional_info = sanitize_textarea_field($_POST['additional-information']);

        // Handle file upload
        $file_url = $_POST['file-name'];

        // Insert data into the database
        $table_name = $wpdb->prefix . 'custom_form_table';
        $wpdb->insert(
            $table_name,
            [
                'name' => $name,
                'company_name' => $company_name,
                'company_address' => $company_address,
                'phone_number' => $phone_number,
                'email' => $email,
                'project_name' => $project_name,
                'location' => $location,
                'additional_info' => $additional_info,
                'job_due_date' => $job_due_date,
                'file' => $file_url,
            ]
        );

        // Send email notification
        send_form_submission_email([
            'name' => $name,
            'company_name' => $company_name,
            'company_address' => $company_address,
            'phone_number' => $phone_number,
            'email' => $email,
            'project_name' => $project_name,
            'location' => $location,
            'additional_info' => $additional_info,
            'job_due_date' => $job_due_date,
            'file' => $file_url,
        ]);

        // Redirect to avoid resubmission
        wp_redirect(add_query_arg('submission', 'success', wp_get_referer()));
        exit;
    }
}

add_action('init', 'custom_form_table_handle_submission');

// Admin menu for viewing submissions
function custom_form_table_admin_menu()
{
    add_menu_page(
        'Form Submissions',
        'Form Submissions',
        'manage_options',
        'custom-form-table',
        'custom_form_table_admin_page',
        'dashicons-email-alt',
        25
    );
}

add_action('admin_menu', 'custom_form_table_admin_menu');

// Admin page content
// Admin page content with delete functionality
function custom_form_table_admin_page()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'custom_form_table';

    // Delete a submission if requested
    if (isset($_GET['delete_submission']) && is_numeric($_GET['delete_submission'])) {
        $delete_id = intval($_GET['delete_submission']);
        $wpdb->delete($table_name, ['id' => $delete_id]);
        echo '<div class="updated"><p>Submission deleted successfully.</p></div>';
    }

    // Fetch submissions
    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
    echo '<div class="wrap">';
    echo '<h1>Form Submissions</h1>';
    echo '<table class="wp-list-table widefat fixed striped">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>ID</th>';
    echo '<th>Name</th>';
    echo '<th>Company</th>';
    echo '<th>Address</th>';
    echo '<th>Phone Number</th>';
    echo '<th>Email</th>';
    echo '<th>Project Name</th>';
    echo '<th>Job due date</th>';
    echo '<th>Location</th>';
    echo '<th>File</th>';
    echo '<th>Additional Info</th>';
    echo '<th>Submitted At</th>';
    echo '<th>Actions</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    if (!empty($results)) {
        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->name) . '</td>';
            echo '<td>' . esc_html($row->company_name) . '</td>';
            echo '<td>' . esc_html($row->company_address) . '</td>';
            echo '<td>' . esc_html($row->phone_number) . '</td>';
            echo '<td>' . esc_html($row->email) . '</td>';
            echo '<td>' . esc_html($row->project_name) . '</td>';
            echo '<td>' . esc_html($row->job_due_date) . '</td>';
            echo '<td>' . esc_html($row->location) . '</td>';
            echo '<td><a href="'. $row->file.'" target="_blank">' . $row->file. '</a></td>';
            echo '<td>' . esc_html($row->additional_info) . '</td>';
            echo '<td>' . esc_html($row->created_at) . '</td>';
            echo '<td><a href="' . add_query_arg('delete_submission', $row->id) . '" class="button" onclick="return confirm(\'Are you sure you want to delete this submission?\');">Delete</a></td>';
            echo '</tr>';
        }
    } else {
        echo '<tr><td colspan="12">No submissions found.</td></tr>';
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}
