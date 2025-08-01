const state = {
    restNonce: window.otslrForms.restNonce,
    couponNonce: window.otslrForms.coupon_nonce,
    restUrl: window.otslrForms.siteUrl + '/wp-json/otslr/v1',
    siteUrl: window.otslrForms.siteUrl,
    assetsPath: window.otslrForms.assetsPath,
    iconsPath: window.otslrForms.iconsPath,
    activeSubscriptionId: window.otslrForms.active_subscription_id,
    subscriptionCreatedAt: window.otslrForms.subscription_created_at,
    subscriptionStatus: window.otslrForms.subscription_status,
    membershipId: window.otslrForms.membership_id,
    isValidUser: window.otslrForms.isValidUser,
    subscriptionExpired: window.otslrForms.subscriptionExpired,
    currentUserId: window.otslrForms.current_user_id,
    currentUserEmail: window.otslrForms.current_user_email,
    forgotPasswordUrl: window.otslrForms.forgotPasswordUrl,
    ajaxUrl: window.otslrForms.ajaxUrl,
    endpoints: {
        createTransaction: config.restUrl + '/create-transaction',
        updateSubscription: config.restUrl + '/update-subscription',
        cancelSubscription: config.restUrl + '/cancel-subscription',
        resumeSubscription: config.restUrl + '/update-subscription',
        createTransaction: config.restUrl + '/create-transaction',
        updateUser: config.restUrl + '/update-user',
        createMember: config.restUrl + '/create-member',
        createMemberPhone: config.restUrl + '/create-member-phone',
        login: config.restUrl + '/login',
        loginPhone: config.restUrl + '/login-phone',
        changePassword: config.restUrl + '/change-password',
    }
}

const setState = (key, value) => {
    state[key] = value;
}
