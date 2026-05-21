<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('authentication/includes/head.php'); ?>

<head>
    <link href="<?php echo base_url('assets/plugins/font-awesome/css/fontawesome.css'); ?>" rel="stylesheet" id="fontawesome-css">
    <link href="<?php echo base_url('assets/plugins/font-awesome/css/brands.css'); ?>" rel="stylesheet" id="brands-css">
    <link href="<?php echo base_url('assets/plugins/font-awesome/css/solid.css'); ?>" rel="stylesheet" id="solid-css">
    <link href="<?php echo base_url('assets/plugins/font-awesome/css/regular.css'); ?>" rel="stylesheet" id="regular-css">
    <style>
        .password-input-wrapper {
            position: relative;
        }
        input[type="password"] {
            padding-right: 40px;
        }
        #toggle-password {
            position: absolute; 
            right: 5px; 
            top: 50%;
            transform: translateY(-50%); 
            background: none; 
            border: none; 
            cursor: pointer;
        }
        i[class="fa fa-eye"], i[class="fa fa-eye-slash"]  {
            width: 20px;
        }
    </style>
</head>

<body class="tw-bg-neutral-100 login_admin">

    <div class="tw-max-w-md tw-mx-auto authentication-form-wrapper tw-pt-24 tw-relative tw-z-20">
        <div class="text-center company-logo">
            <?php get_dark_company_logo(); ?>
        </div>

        <h1 class="text-center tw-text-2xl tw-text-neutral-800 tw-font-semibold tw-mb-5">
            <?php echo _l('admin_auth_login_heading'); ?>
        </h1>

        <div class="tw-bg-white tw-mx-2 sm:tw-mx-6 tw-py-6 tw-px-6 sm:tw-px-8 tw-shadow tw-rounded-lg">

            <?php $this->load->view('authentication/includes/alerts'); ?>

            <?php echo form_open($this->uri->uri_string()); ?>

            <?php echo validation_errors('<div class="text-center alert alert-danger">', '</div>'); ?>

            <?php hooks()->do_action('after_admin_login_form_start'); ?>

            <div class="form-group">
                <label for="email" class="control-label">
                    <?php echo _l('admin_auth_login_email'); ?>
                </label>
                <input type="email" id="email" name="email" class="form-control" autofocus="1" 
                value="<?php echo $this->session->flashdata('email_input') ? html_escape($this->session->flashdata('email_input')) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password" class="control-label">
                    <?php echo _l('admin_auth_login_password'); ?>
                </label>
                <div class="password-input-wrapper">
                    <input type="password" id="password" name="password" class="form-control"
                    value="<?php echo $this->session->flashdata('password_input') ? html_escape($this->session->flashdata('password_input')) : ''; ?>">
                    <button type="button" id="toggle-password" class="password-toggle" aria-label="Toggle password visibility">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <?php if (show_recaptcha()) { ?>
            <div class="g-recaptcha tw-mb-4" data-sitekey="<?php echo get_option('recaptcha_site_key'); ?>"></div>
            <?php } ?>

            <div class="form-group">
                <div class="checkbox checkbox-inline">
                    <input type="checkbox" value="estimate" id="remember" name="remember">
                    <label for="remember"> <?php echo _l('admin_auth_login_remember_me'); ?></label>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">
                    <?php echo _l('admin_auth_login_button'); ?>
                </button>
            </div>

            <div class="form-group">
                <a href="<?php echo admin_url('authentication/forgot_password'); ?>">
                    <?php echo _l('admin_auth_login_fp'); ?>
                </a>
            </div>

            <?php hooks()->do_action('before_admin_login_form_close'); ?>

            <?php echo form_close(); ?>
        </div>
    </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('toggle-password');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle the eye icon
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
            
            // Update the aria-label for accessibility
            this.setAttribute('aria-label', 
                type === 'password' ? 'Show password' : 'Hide password'
            );
        });
    });
</script>


</body>

</html>