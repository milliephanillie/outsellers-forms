<?php
/**
 * Template for the change password form shortcode
 * 
 * @package OtslrForms
 */
?>
<div class="change-password-form">
    <form id="otslr-change-password-form" autocomplete="off">
        <div class="form-group">
            <label for="otslr-current-password">Current Password <span class="required"><sup>*</sup></span></label>
            <div class="otslr-password-wrapper">
                <input type="password" name="current_password" id="otslr-current-password" value="" placeholder="Current Password" required autocomplete="new-password" />
                <button class="otslr-plus-password-eye-btn" type="button"><span class="otslr-plus-password-eye dashicons dashicons-hidden"></span></button>
            </div>
        </div>

        <div class="otslr-password-strength">
            <p>Password must be at least 8 characters long and contain at least one capital letter, one lowercase letter, and one number.</p>
            
            <div class="form-group">
                <label for="otslr-new-password">New Password <span class="required"><sup>*</sup></span></label>
                <div class="otslr-password-wrapper">
                    <input type="password" name="new_password" id="otslr-new-password" value="" placeholder="New Password" required autocomplete="new-password"/>
                    <button class="otslr-plus-password-eye-btn" type="button"><span class="otslr-plus-password-eye dashicons dashicons-hidden"></span></button>
                </div>
            </div>
        
            <div class="form-group">
                <label for="otslr-confirm-new-password">Confirm New Password <span class="required"><sup>*</sup></span></label>
                <div class="otslr-password-wrapper">
                    <input type="password" name="confirm_password" id="otslr-confirm-new-password" value="" placeholder="Confirm New Password" required autocomplete="confirm-password" />
                    <button class="otslr-plus-password-eye-btn" type="button"><span class="otslr-plus-password-eye dashicons dashicons-hidden"></span></button>
                </div>
            </div>
        </div>

        <button type="submit" id="otslr-change-pw-button" class="otslr-form-submit-button loader-default loader-default--primary" disabled>
            <div class="button-loader button-loader-absolute"></div> 
            <span class="otslr-subscribe-button-text">Update</span>
        </button>
    </form>
</div>