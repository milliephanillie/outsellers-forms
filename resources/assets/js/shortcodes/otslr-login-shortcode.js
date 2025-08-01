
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

const initLoginShortcode = () => {
    const mount = document.querySelector('.otslr-login-shortcode-mount');

    mount.appendChild(createLoginFields('', null, null));
}

const login = async (data) => {
    const response = await fetch(state.endpoints.login, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': state.restNonce,
            "Cache-Control": "no-cache, must-revalidate",
        },
        body: JSON.stringify(data),
    });

    return await response.json();
}

const createLoginFields = (email_address = '', checkUser, pwdConfirm) => {
    const loginFormWrapper = document.createElement('div');
    loginFormWrapper.classList.add('otslr-login-form-wrapper');

    const loginForm = document.createElement('form');
    loginForm.id = config.otslrLoginForm;

    const loginFields = document.createElement('div');
    loginFields.classList.add('otslr-plus-login-fields');

    const emailWrapper = document.createElement('div');
    emailWrapper.classList.add('otslr-plus-login__fields-wrapper');
    const emailLabel = document.createElement('label');
    emailLabel.for = 'email';
    emailLabel.textContent = 'Email';

    const pwdWrapper = document.createElement('div');
    pwdWrapper.classList.add('otslr-plus-login__fields-wrapper');
    pwdWrapper.classList.add('otslr-plus-login__fields-wrapper--password');

    if(checkUser) {
        pwdWrapper.classList.add('check-if-has-account');
    }

    const pwdLabel = document.createElement('label');
    pwdLabel.for = 'password';
    pwdLabel.textContent = 'Password';

    const submitWrapper = document.createElement('div');
    submitWrapper.classList.add('otslr-plus-login__fields-wrapper');
    submitWrapper.classList.add('otslr-plus-login__submit-wrapper');

    const forgotPwdWrapper = document.createElement('div');
    forgotPwdWrapper.classList.add('otslr-plus-login__fields-wrapper');

    const email = document.createElement('input');
    email.type = 'email';
    email.name = 'email';
    email.id = 'otslr-plus-login-email';
    email.value = email_address;
    email.placeholder = 'Email';

    if(!email.value || !validateEmail(email.value)) {
        email.classList.add('invalid');
    }

    email.addEventListener('blur', (e) => {
        // if(!validateEmail(e.target.value)) {
        //     e.target.classList.add('invalid');
        // } else {
        //     e.target.classList.remove('invalid');
        // }
    });

    const password = document.createElement('input');
    password.type = 'password';
    password.name = 'password';
    password.id = 'otslr-plus-login-password';
    password.placeholder = 'Password';
    password.classList.add('otslr-plus-login__password');

    if(!password.value) {
        password.classList.add('invalid');
    }
    
    let passwordConfirm = null;

    if(pwdConfirm) {
        passwordConfirm = document.createElement('input');
        passwordConfirm.type = 'password';
        passwordConfirm.name = 'password_confirm';
        passwordConfirm.id = 'otslr-plus-login-password-confirm';
        passwordConfirm.placeholder = 'Confirm Password';
        passwordConfirm.classList.add('otslr-plus-login__password-confirm');
    }

    const passwordEyeBtn = document.createElement('button');
    passwordEyeBtn.classList.add('otslr-plus-password-eye-btn');
    passwordEyeBtn.type = 'button';

    const passwordEye = document.createElement('span');
    passwordEye.classList.add('otslr-plus-password-eye');
    passwordEye.classList.add('dashicons');
    passwordEye.classList.add('dashicons-hidden');

    passwordEyeBtn.appendChild(passwordEye);

    passwordEyeBtn.addEventListener('click', () => {
        //check if password is visible
        if('password' === password.type) {
            password.type = 'text';
            if(passwordConfirm) {
                passwordConfirm.type = 'text';
            }
            passwordEye.classList.add('dashicons-visibility');
            passwordEye.classList.remove('dashicons-hidden');
        }
        else {
            password.type = 'password';
            if(passwordConfirm) {
                passwordConfirm.type = 'password';
            }
            passwordEye.classList.remove('dashicons-visibility');
            passwordEye.classList.add('dashicons-hidden');
        }
    })

    const submit = document.createElement('button');
    submit.type = 'submit';
    submit.id = config.otslrLoginButton;
    submit.classList.add('loader-default');
    submit.classList.add('loader-default--primary');
    submit.classList.add('loader-default--full');
    submit.style.marginTop = '10px';

    if(!password.value) {
        submit.disabled = true;
    }

    const buttonLoader = document.createElement('div');
    buttonLoader.classList.add('loader-default--inner');

    const spanLoader = document.createElement('span');
    spanLoader.classList.add('button-text');
    spanLoader.textContent = 'Login';

    submit.appendChild(buttonLoader);
    submit.appendChild(spanLoader);

    loginForm.addEventListener('input', (e) => {
        e.preventDefault();

        if(validateEmail(email.value) && password.value) {
            submit.disabled = false;
        } else {
            submit.disabled = true;
        }
    });

    loginForm.addEventListener('submit', (e) => {
        let email_value = email.value;
        let password_value = password.value;
        let useAuth0 = window.otslrf_forms_auth0?.active ?? false;

        e.preventDefault();

        if(document.querySelector('#' + e.target.id).querySelector('.loader-default--inner')) {
            document.querySelector('#' + e.target.id).querySelector('.loader-default--inner').innerHTML = `<img src="${state.iconsPath}/${otslrLoaderSVG}.svg" alt="Loading...">`;
        }

        if(email_value && password_value) {
            //if the login function is defined call it
            if('function' === typeof login) {
                if(buttonLoader && spanLoader) {
                    buttonLoader.innerHTML = `<img src="${state.iconsPath}/${otslrLoaderSVG}.svg" alt="Loading...">`;
                    spanLoader.textContent = '';
                }

                clearErrors('#error-message', true);
                login({email: email_value, password: password_value, use_auth_0: useAuth0}).then(response => {
                    if(response.success && response.message) {
                        getEl('otslr-login-shortcode__inner').appendChild(successDiv(response.message));
                        window.location.reload();
                    } else {
                        //refactor getEl('otslr-plus-modal-inner').appendChild(errorDiv(response.message)); to closest form parent
                        getEl('otslr-login-shortcode__inner').appendChild(errorDiv(response.message));

                        
                    }

                    if(buttonLoader && spanLoader) {
                        buttonLoader.innerHTML = '';
                        spanLoader.textContent = 'Login';
                    }
                }).catch(error => {
                    getEl('otslr-login-shortcode__inner').appendChild(errorDiv(error.message));

                    if(document.querySelector('#' + e.target.id).querySelector('.loader-default--inner')) {
                        document.querySelector('#' + e.target.id).querySelector('.loader-default--inner').innerHTML = `<img src="${state.iconsPath}/${otslrLoaderSVG}.svg" alt="Loading...">`;
                    }
                });
            }
        }
    });

    const forgotPassword = document.createElement('a');
    forgotPassword.id = 'forgot-password-link';

    if(checkUser) {
        forgotPassword.classList.add('check-if-has-account');
    }

    forgotPassword.href = state.siteUrl + '/login/?action=forgot_password';
    forgotPassword.textContent = 'Forgot password?';

   // emailWrapper.appendChild(emailLabel);
    emailWrapper.appendChild(email);
   // pwdWrapper.appendChild(pwdLabel);
    pwdWrapper.appendChild(password);
    pwdWrapper.appendChild(passwordEyeBtn);
    submitWrapper.appendChild(submit);
    forgotPwdWrapper.appendChild(forgotPassword);

    const signUpParaWrapper = document.createElement('div');
    signUpParaWrapper.classList.add('otslr-plus-login__fields-wrapper');

    const signUpWrapper = document.createElement('p');
    signUpWrapper.id = 'singup-wrapper';
    signUpWrapper.textContent = 'Don\'t have an account yet? ';

    const signUp = document.createElement('a');
    signUp.id = 'singup-link';

    signUp.href = state.siteUrl + '/sign-up';
    signUp.textContent = 'Sign up now.';

    signUpWrapper.appendChild(signUp);
    signUpParaWrapper.appendChild(signUpWrapper);

    loginFields.appendChild(emailWrapper);
    loginFields.appendChild(pwdWrapper);
    loginFields.appendChild(submitWrapper);
    
    loginForm.appendChild(loginFields);


    loginFormWrapper.appendChild(loginForm)
    loginFormWrapper.appendChild(forgotPwdWrapper);
    loginFormWrapper.appendChild(signUpParaWrapper);


    return loginFormWrapper;
}


(function() {
    initLoginShortcode()
})()