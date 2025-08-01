const config = {
    otslrLoginButton: 'otslr-login-button',
    otslrRegistrationFree: 'otslr-registration-free',
    otslrPlusEmail: 'otslr-plus-email',
    otslrPlusEmailError: 'otslr-plus-email-error',
    otslrPlusSuccess: 'otslr-plus-success',
    otslrPlusButtonLoader: 'otslr-plus-button-loader',
    otslrButtonLoader: 'otslr-plus-button-loader',
    otslrSubscribeButtonText: 'otslr-plus-subscribe-button-text',
    otslrCancelSubscription: 'otslr-cancel-subscription',
    otslrCurrentMembershipShortcode: 'otslr-current-membership-shortcode',
    otslrChangePlanModal: 'otslr-change-plan-modal',
    otslrChangePlanButton: 'otslr-change-plan-button',
    otslrModalChangePlanButton: 'otslr-modal-change-plan-button',
    otslrChangePlanSelection: 'otslr-change-plan-selection',
    otslrChangePlanSelectionButton: 'otslr-change-plan-selection-button',
    otslrResumeMembershipButton: 'otslr-resume-membership',
    otslrResumeMembershipWithTransaction: 'otslr-resume-membership-with-transaction',
    otslrApiResponse: 'otslr-api-response',
    otslrEditUserName: 'otslr-edit-user-name',
    otslrEditUserNameForm: 'otslr-edit-user-name-form',
    otslrEditUserButton: 'otslr-edit-user-button',
    otslrChangePasswordForm: 'otslr-change-password-form',
    otslrUserForm: {
        firstName: 'otslr-userForm-firstName',
        lastName: 'otslr-userForm-lastName',
        email: 'otslr-userForm-email',
    },
    classList: {
        otslrPlusSuccess: 'otslr-plus-success',
        otslrPlusError: 'otslr-plus-error',
        otslrchangePlanModalClose: 'otslr-change-plan-modal-close',
        otslrLoginModal: 'otslr-modal-link',
        grams2Ounces: 'grams2ounces__form'
    },
    loaders: {
        default: 'loader-rings-white',
        defaultGif: 'loading',
        loadinggif: 'loadinggif'
    },
    otslrLoginForm: 'otslr-login-form',
    otslrChangePasswordForm: 'otslr-change-password-form',
    restUrl: window.otslrForms.siteUrl + '/wp-json/otslr/v1',
}

/**
 * 
 * STATE 
 */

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
        login: config.restUrl + '/login',
        changePassword: config.restUrl + '/change-password',
    }
}

const setState = (key, value) => {
    state[key] = value;
}

/**
 * 
 * HELPERS 
 */


const getEl = (el) =>  document.getElementById(el);
const getAll = (className) => document.querySelectorAll('.'  + className);

const errorDiv = (message) => {
    message = message ?? 'An error occurred. Please try again later.';

    const div = document.createElement('div');
    div.id = 'error-message';
    div.classList.add('error-message');
    div.style.color = 'red';

    const p = document.createElement('p');
    p.innerHTML = message;

    div.appendChild(p);

    return div;
}

const successDiv = (message) => {
    message = message ?? 'Success!';

    const div = document.createElement('div');
    div.id = 'success-message';
    div.classList.add('success-message');
    div.style.color = 'rgb(128, 183, 65)';

    const p = document.createElement('p');
    p.innerHTML = message;

    div.appendChild(p);

    return div;
}

const clearErrors = (selectorAll = null, remove = false) => {  
    selectorAll = selectorAll ?? '.otslr-form-error';

    if (document.querySelectorAll(selectorAll)) {
        if(remove) {
            document.querySelectorAll(selectorAll).forEach(function(element) {
                element.remove();
            });
        } else {
            document.querySelectorAll(selectorAll).forEach(function(element) {
                element.innerHTML = '';
            });
        }
    }
}

const clearSuccess = (selectorAll = null) => {    
    selectorAll = selectorAll ?? '.otslr-plus-success';
    if(document.querySelectorAll(selectorAll)) {
        document.querySelectorAll(selectorAll).forEach(function(element) {
            element.innerHTML = '';
        });
    }
}

const validateEmail = (email) => {
    const re = /\S+@\S+\.\S+/;
    return re.test(email);
}

const initPasswordEye = () => {
    const passwordFields = document.querySelectorAll('.otslr-password-wrapper input[type="password"]');

    passwordFields.forEach((field) => {
        const eye = field.closest('.otslr-password-wrapper').querySelector('.otslr-plus-password-eye');

        eye.addEventListener('click', () => {
            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.add('dashicons-visibility');
                eye.classList.remove('dashicons-hidden');
            } else {
                field.type = 'password';
                eye.classList.add('dashicons-hidden');
                eye.classList.remove('dashicons-visibility');
            }
        });
    });
}

(function() {
    initPasswordEye();
})();


/**
 * 
 * LOADERS 
 */

const otslrLoaderSVG = 'loader-rings-white';

const loaderDefault = () => {  
    return createLoaderImage();
}

const loaderGif = () => {
    return createGifLoader();
}

const createLoaderImage = (pathname) => {
    pathname = pathname ?? config.loaders.default;

    const img = document.createElement('img');
    img.src = `${state.iconsPath}${pathname}.svg`;
    img.alt = 'Loading...';

    return img;
}

const createGifLoader = (pathname) => {
    pathname = pathname ?? config.loaders.defaultGif;

    const img = document.createElement('img');
    img.src = `${state.iconsPath}${pathname}.gif`;
    img.alt = 'Loading...';
    img.width = 20;
    img.height = 20;
    img.classList.add('loadinggif');

    return img;
}


/**
 * 
 * 
 * Functions
 */

const createMember = async (data) => {
    const response = await fetch(state.endpoints.createMember, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': state.restNonce,
        },
        body: JSON.stringify(data),
    });

    return await response.json();
}


const changePasswordRequest = async (data) => {
    const response = await fetch(state.endpoints.changePassword, {
        method: 'POST',
        body: JSON.stringify(data),
        headers: {
            'Content-Type': 'application/json',
        },
    });

    return await response.json();
}