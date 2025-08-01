<?php
/**
 * Manage Profile
 * 
 * @package Otslr
 */
?>
<div class="edit-username-form">
    <form id="otslr-edit-user-name-form" action="" method="post">
        <div>
            <label for="first_name">First Name</label>
            <input type="text" name="first_name" id="otslr-userForm-firstName" value="<?php echo $first_name; ?>" placeholder="First Name" />
        </div>
        <div>
            <label for="last_name">Last Name</label>
            <input type="text" name="last_name" id="otslr-userForm-lastName" value="<?php echo $last_name; ?>" placeholder="Last Name" />
        </div>
        <div>
            <label for="email">Email <span class="required"><sup>*</sup></span></label>
            <input type="email" name="email" id="otslr-userForm-email" value="<?php echo $email; ?>" placeholder="Enter your email" required />
        </div>
        <div>
            <button id="otslr-edit-user-button" class="otslr-form-submit-button loader-default loader-default--primary"><span class="loader-default--inner"></span> Save</button>
        </div>
    </form>
</div>