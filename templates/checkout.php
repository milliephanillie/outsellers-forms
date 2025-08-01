<?php
$is_logged_in = is_user_logged_in();
$email = wp_get_current_user()->user_email;
?>

<div class="mp_wrapper mp_wrapper--all">
<div class="register-template">
        <div class="register-template__order-summary mobile-stack-on">
            <div class="register-temlate__order-summary-header">
                <div><span>Order Summary</span></div>
            </div>
            <div class="register-template__order-summary-product">
                <h3><?php echo $product_title; ?></h3>
            </div>
            <div class="register-template__terms">
                <div class="otslr-invoice-group register-template__terms-header">
                    <div class="otslr-invoice-html" style="font-weight: 400;">
                        <?php $this->render_invoice_html(); ?>
                    </div>
                </div>
            </div>
            <div class="register-template__order-summary-footer" style="display: flex; justify-content: center;">
                <span>Need help?&nbsp;</span> <a href="https://www.partnerforcare.com/help/">Contact Support</a></p>
            </div>
        </div>

        <div class="otslr-payment-template-container">
            <div class="register-checkout">
            <form method="post" id="mepr-stripe-payment-form" class="otslr-sign-in__form--stripe" action="https://partnerforcare.com/add-patient/">
                <input type="hidden" name="mepr_process_signup_form" value="<?php echo isset( $_GET['mepr_process_signup_form'] ) ? esc_attr( $_GET['mepr_process_signup_form'] ) : 1; ?>" />
                <input type="hidden" name="mepr_product_id" value="<?php echo esc_attr( $membership_id ); ?>" />
                <input type="hidden" class="mepr-txn" name="mepr_transaction_id" value="<?php echo esc_attr( $txn_id ); ?>" />
                <input id="otslr-mepr-stripe-txn-amount" class="otslr-mepr-stripe-txn-amount" type="hidden" name="mepr_stripe_txn_amount" value="<?php echo isset( $price ) ? ($price * 100)  : ''; ?>" />

                <?php if ( \MeprUtils::is_user_logged_in() ) : ?>
                <input type="hidden" name="logged_in_purchase" value="19" />
                <input type="hidden" name="mepr_checkout_nonce" value="<?php echo esc_attr( wp_create_nonce( 'logged_in_purchase' ) ); ?>">
                <?php wp_referer_field(); ?>

                <script>
                    var inline_payment_methods = <?php echo json_encode($payment_methods); ?>;
                </script>

                <div class="mepr-payment-methods-radios<?php echo sizeof( $payment_methods ) === 1 ? ' mepr-hidden' : ''; ?>">
                    <?php echo \MeprOptionsHelper::payment_methods_radios( $payment_methods ); ?>
                </div>

                <?php endif; ?>  

                <div class="otslr-step otslr-step--payment <?php echo $is_logged_in ? 'otslr-step--open' : ''; ?>">
                    <div class="otslr-step--when-open otslr-step__pms">
                        
                        <div>
                                <div class="otslr-register-template__payment-methods">
                                    <div class="otslr-step__mini-description"></div>
                                <div class="register-template__payment-methods-header">
                                    <div class="otslr-form-field-wrapper--input register-template__input-group register-template__input-group--names">
                                        <div class="otslr-input-field register-template__input-item">
                                            <label>First Name</label>
                                            <div><input type="text" name="user_first_name" id="user_first_name1" ></div>
                                        </div>
                                        
                                        <div class="otslr-input-field register-template__input-item">    
                                            <label>Last Name</label>
                                            <div><input type="text" name="user_last_name" id="user_last_name1" ></div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                    if(class_exists('MeprProduct')) {
                                        $order_bump_product_ids = isset($_GET['obs']) && is_array($_GET['obs']) ? array_map('intval', $_GET['obs']) : [];
                                        $order_bump_products = \MeprCheckoutCtrl::get_order_bump_products($product->ID, $order_bump_product_ids);

                                        $elements_options = $gateway->get_elements_options($product, $txn, $sub, $coupon_code, $order_bump_products);
                                    }
                                    /**
                                     * The following HTML is where stripe javascript will be injected
                                     */
                                ?>
                                <input type="hidden" name="mepr_payment_method" value="<?php echo esc_attr($gateway->settings->id); ?>" />
                                <input type="hidden" name="mepr_coupon_code" value="<?php echo $coupon_code; ?>" />
                                <div class="mepr-payment-method">
                                    <div class="mepr-stripe-elements">
                                        <div class="mepr-stripe-card-element" data-stripe-public-key="<?php echo esc_attr($gateway->get_public_key()); ?>" data-payment-method-id="<?php echo esc_attr($gateway->settings->id); ?>" data-locale-code="<?php echo esc_attr($gateway::get_locale_code()); ?>" data-elements-options="<?php echo isset($elements_options) ? esc_attr(wp_json_encode($elements_options)) : ''; ?>" data-user-email="<?php echo esc_attr($user->user_email); ?>"></div>   
                                        <div role="alert" class="mepr-stripe-card-errors"></div>
                                        <div role="alert" class="mepr-errors"></div>
                                    </div>
                                </div>

                                <div>
                                    <div role="alert" class="mepr-stripe-card-errors"></div> 
                                    <div role="alert" class="mepr-errors"></div> 
                                    <button id="otslr-purchase-description-button" type="submit">
                                        <div class="otslr-purchase button-loader button-loader-absolute"></div> <span id="otslr-plus-subscribe-button-text" class="otslr-purchase button-text" style="visibility: visible;">Purchase Subscription</span> 
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div> 
                </div>
            </form>

            <div id="otslr-plus-modal-inner"></div>

                    <div class="otslr-sign-in__form-footer" id="loginHelpText">
                        <div class="otslr-sign-in__no-cap">
                            <p>
                                This page is protected by Google <br />
                                reCAPTCHA to ensure you're not a bot.
                            </p>
                            <p class="otslr-toggle-visiblity-when-link-clicked">
                                <a 
                                    href="#" 
                                    class="otslr-toggle-visiblity-when-clicked-link" 
                                    aria-expanded="false" 
                                    aria-controls="otslrRecaptchaInfo" 
                                    role="button"
                                >Learn More</a>
                            </p>
                            <div 
                                class="otslr-hidden-until-learn-more-clicked" 
                                id="otslrRecaptchaInfo" 
                                hidden
                                aria-hidden="true"
                            >
                                <p>
                                    The information collected by Google reCAPTCHA is subject to the Google 
                                    <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Privacy Policy</a> 
                                    and 
                                    <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer">Terms of Service</a>. 
                                    It is used for providing, maintaining, and improving the reCAPTCHA service and for general security purposes 
                                    (not for personalized advertising).
                                </p>
                            </div>
                        </div>
                    </div>
        </div>
        </div>
</div><!-- register-template -->
</div><!-- mp_wrapper -->
<div class="mobile-footer">
    <div class="register-template__order-summary-footer mobile">
        <span>Need help?</span> <a href="https://www.thewellnessway.com/help/">Contact Support</a></p>
    </div>
</div><!-- mobile-footer -->
