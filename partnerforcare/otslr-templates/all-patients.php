<style>
:root {
  --prime: #363C33;
  --alt_new: #74806D;

  --black_aa: #101010;
  --black_alt: #1a1a1a;
  --black_text: #121212;

  --white: #ffffff;
  --grey_light: #e5e5e5;

  --vertical_rythm: 7px;
  --container: 1728px;
  --container_padding: 20px;

  --header_font: 'TT Commons Pro', sans-serif;
  --body_font: 'TT Commons Pro', sans-serif;

  --h1_font_size: 35px;
  --h1_line_height: 42px;

  --h2_font_size: 42px;
  --h2_line_height: 49px;

  --h3_font_size: 24px;
  --h3_line_height: 28px;

  --h4_font_size: 20px;
  --h4_line_height: 28px;

  --h5_font_size: 18px;
  --h5_line_height: 21px;

  --h6_font_size: 16px;
  --h6_line_height: 21px;

  --p_font_size: 18px;
  --p_line_height: 28px;

  --button_font_size: 18px;
  --button_line_height: 18px;

  --button_sm_font_size: 12px;
  --button_sm_line_height: 22px;

  --psmall_font_size: 16px;
  --psmall_line_height: 21px;

  --ptiny_font_size: 14px;
  --ptiny_line_height: 21px;

  --border_color: #222222;

        --otslr_alt_dark: #003330;
    }
    .otslr-top-bar.otslr-top-bar--login {
        height: 140px;
        background: transparent !important;
    }

    .otslr-top-bar.otslr-top-bar--login .otslr-top-bar__inner{
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
    }

    .otslr-hero--login {
        position: relative;
    }
    .otslr-bg-overlay {
        position: absolute;
        height: 100%;
        width: 100%;
        background: rgba(255,255,255, .25);
        top: 0;
    }
    .admin-bar.otslr-bg-overlay {
        top: 32px;
    }
    .otslr-hero--login {
        background: url('<?php echo trailingslashit(get_stylesheet_directory_uri()) . 'static/hero-login.png'; ?>') no-repeat;
        background-size: cover;
        padding: 4rem 1rem;
        min-height: 973px;
        display: flex;
        justify-content: center;
        font-family: var(--body_font);
        color: var(--black_text);
        padding-top: 70px;
    }

    .otslr-hero--login  #real-checkboxes input[type="checkbox"], .real-checkboxes input[type="checkbox"] {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        width: 21px;
        height: 21px;
        min-width: 21px;
        border: 1px solid rgba(26,26,26,.7);
        border-radius: 7px;
        background-color: var(--grey_light);
        cursor: pointer;
        vertical-align: middle;
        margin-right: 5px;
        position: relative;
        padding: 0;
        }

    .otslr-hero--login  #real-checkboxes input[type="checkbox"]:checked, .real-checkboxes input[type="checkbox"]:checked {
        background-color: var(--grey_light);
        width: 21px !important;
        height: 21px !important;
        color: var(--black_text);
        border-radius: 7px;
    }

    .otslr-hero--login  #real-checkboxes input[type="checkbox"]:checked::after, .real-checkboxes input[type="checkbox"]:checked::after {
        content: '✔';
        color: var(--black_text) !important;
        font-size: 21px;
        position: absolute;
        top: 25%;
        transform: translate(-50%, -50%);
        font-family: Arial, sans-serif;
        left: 60%;
        width: 21px !important;
        height: 21px !important;
        border-radius: 7px;
    }

    .otslr-hero--login  p {
        margin-top: 0px;
        margin-bottom:0px;
    }

    #otslr-sign-in,
    .otslr-sign-in {
        background-color: rgba(54, 60, 51, 0.91);
        padding: 2rem;
        max-width: 472px;
        width: 472px;
        border-radius: 7px;
    }

    .otslr-step-of {
        font-size: 14px;
        line-height: 21px;
        font-family: var(--body_font);
        color: var(--grey_light);
        font-weight: 100;
        margin-bottom: 3.5px;
    }

    .otslr-step-of span {
       font-weight: bold;
       font-size: 14px;
        line-height: 21px;
        font-family: var(--body_font);
        color: var(--grey_light);
    }
    .otslr-sign-in h2 {
        font-size: 35px;
        line-height: 42px;
        color: var(--white);
        margin-bottom: 35px;
        font-family: var(--header_font);
        font-weight: 900;
        margin-top: 0;
    }

    .otslr-form-field-wrapper--input {
        margin-bottom: 14px;
    }

    .otslr-form-field-wrapper--input > div.otslr-input-field {
        background-color: var(--otslr_alt_dark);
        border: .7px solid #1a1a1a;
        border-radius: 7px;
        height: 63px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding-left: 10px;
        padding-right: 10px;
        position: relative;
    }

    .otslr-form-field-wrapper--input div.otslr-input-field--full-width {
        width: 100%;
    }

    .otslr-form-field-wrapper--input.register-template__input-group--names {
        padding-bottom: 0;
    }


    .otslr-form-field-wrapper--input > div.otslr-input-field input {
        position: absolute;
        top: 28px; /* Adjust for spacing below the label */
        left: 10px;
        right: 10px;
        width: calc(100% - 20px);
        font-size: 14px;
        font-weight: bold;
        font-family: var(--header_font);
        color: var(--white);
        background: transparent;
        border: none;
        outline: none;
        padding: 0 !important;
    }

    .otslr-form-field-wrapper--input > div:hover {
        cursor: text;
    }

    .otslr-form-field-wrapper--input > div.otslr-input-field {
        position: relative;
        z-index: 1;
    }

    /* When input is focused or filled, show fake outline */
    .otslr-form-field-wrapper--input > div:has(input:focus)::after,
    .otslr-form-field-wrapper--input > div.focused::after,
    .otslr-form-field-wrapper--input > div.filled::after {
        content: "";
        position: absolute;
        top: -3.5px;
        left: -3.5px;
        right: -3.5px;
        bottom: -3.5px;
        border: 3.5px solid var(--grey_light);
        border-radius: 9px; /* slightly larger than the wrapper */
        pointer-events: none;
        z-index: -1;
    }

    .otslr-form-field-wrapper--input input {
        caret-color: var(--white);
    }


    /* Initial label state (input not focused) */
    .otslr-form-field-wrapper--input > div label {
        position: absolute;
        top: 20px;
        left: 10px;
        font-size: 18px;
        line-height: 21px;
        color: rgba(255, 255, 255, 0.77);
        font-family: var(--header_font);
        transition: 0.2s all ease;
        pointer-events: none;
    }

    .otslr-form-field-wrapper--input > div.focused label,
    .otslr-form-field-wrapper--input > div.filled label,
    .otslr-form-field-wrapper--input > div:has(input:focus) label {
        top: 10.5px;
        font-size: 12px;
        line-height: 14px;
        color: rgba(255, 255, 255, 0.77);
    }

    .otslr-form-field-wrapper--input input:-webkit-autofill,
    .otslr-form-field-wrapper--input input:-webkit-autofill:hover,
    .otslr-form-field-wrapper--input input:-webkit-autofill:focus,
    .otslr-form-field-wrapper--input input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px var(--otslr_alt_dark) inset !important;
        -webkit-text-fill-color: var(--white) !important;
        transition: background-color 5000s ease-in-out 0s;
    }

    

    .otslr-sign-in__form button,
    .otslr-sign-in__form--stripe button,
    .otslr-sign-in__form--stripe #otslr-purchase-description-button,
    .otslr-sign-in__form--stripe #otslr-plus-subscribe-button-text {
        height: 42px;
        display: flex;
        align-items: center;
        background-color: var(--alt_new);
        color: var(--grey_light);
        font-size: var(--button_font_size);
        font-family: var(--header_font);
        font-weight: bold;
        width: 100%;
        line-height: var(--button_line_height);
        border: none;
        border-radius: 4px;
        cursor: pointer;
        text-align: center;
        justify-content: center;
    }

    .otslr-sign-in__form--stripe #otslr-plus-subscribe-button-text,
    .otslr-sign-in__form--stripe #otslr-purchase-description-button {
        margin-top: 14px;
    }

    .otslr-sign-in__form--stripe .Input {
        height: 63px;
    }

    .otslr-sign-in__form--stripe #otslr-plus-subscribe-button-text svg {
        fill: var(--grey_light);
        width: 18px !important;
        height: 18px !important;
    }

    .otslr-sign-in__form-footer {
        margin-top: 2rem;
        font-size: var(--ptiny_font_size);
        line-height: var(--ptiny_line_height);
    }

    .otslr-sign-in__form-footer a {
        color: var(--alt_new);
        text-decoration: underline;
        font-size: 14px !important;
        line-height: 21px !important;
    }

    .otslr-sign-in__create,
    .otslr-sign-in__forgot-pass,
    .otslr-sign-in__remember,
    .otslr-sign-in__no-cap {
        margin-top: 35px;
    }

    .otslr-sign-in__forgot-pass {
        text-align:center;
    }

    .otslr-sign-in__no-cap p {
        color: var(--grey_light);
        font-size: 12px !important;
        line-height: 14px !important;
        font-weight: 500;
        margin-bottom: 14px !important;
    }

    .otslr-sign-in__forgot-pass,
    .otslr-sign-in__forgot-pass a,
    .otslr-sign-in__remember a {
        color: var(--white);
        font-size: 14px !important;
        line-height: 21px !important;
        font-family: var(--body_font);
        font-weight: bold;
    }

    .otslr-sign-in__remember {
        margin-bottom: calc(var(--vertical_rythm) * 1);
        font-size: 14px !important;
        line-height: 14px !important;
        color: var(--white);
        font-weight: 500;
        font-family: var(--body_font);
        margin-bottom: 7px;
    }

    .checkbox-wrapper {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .otslr-sign-in__form,
    .otslr-login-title {
        width: 352px;
        margin: auto;
    }

    .otslr-sign-in__create p,
    .otslr-sign-in__create a {
        margin-bottom: calc(var(--vertical_rythm) * 1);
        font-size: 14px !important;
        line-height: 21px !important;
        color: var(--white);
    }

    .otslr-sign-in__create p {
        margin-bottom: calc(var(--vertical_rythm) * 1);
        font-size: 14px !important;
        line-height: 21px !important;
        color: var(--grey_light);
        font-weight: 500;
    }

    .otslr-sign-in__create a {
        margin-bottom: calc(var(--vertical_rythm) * 1);
        font-size: 14px !important;
        line-height: 14px !important;
        color: var(--white);
        font-weight: 900;
        text-decoration: none;
    }

    .otslr_aa_login_remember_label {
        cursor: pointer;
    }

    .otslr-sign-in__form input[type="checkbox"] {
        transform: scale(1.2);
    }

    .otslr-sign-in__form button.otslr-file-trigger {
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        line-height: 18px;
        font-family: var(--header_font);
        height: 63px;
        width: 100%;
        border: 3.5px dotted var(--otslr_alt_dark);
        border-radius: 7px;
        background: transparent;
        color: var(--grey_light);
    }
    .otslr-sign-in__form button.otslr-file-trigger:hover {
        color: var(--grey_light);
    }

    .otslr-dashboard__inner {
        max-width: 1440px;
        width: 100%;
        margin: auto;
    }
    
</style>

<div class="otslr-dashboard" role="main">
<div class="otslr-dashboard__inner">
   <?php echo do_shortcode('[otlsr_posts_table]'); ?>
</div>
</div>
