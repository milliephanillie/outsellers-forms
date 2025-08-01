const initLoginModal = () => {
    if(getAll(config.classList.otslrLoginModal)) {
        let loginModalButtons = getAll(config.classList.otslrLoginModal)

        loginModalButtons.forEach((button) => {
            button.addEventListener('click', (e) => {
                e.preventDefault();

                openLoginModal()
            })
        })
    }
}

const openLoginModal = () => {
    const fields = createLoginFields(null, false);
    const message = null;
    createPasswordModal(fields, message);
}



const createLoginFlow = (fields, message, email, mount) => {
    const wrapper = document.createElement('div');
    wrapper.classList.add('otslr-plus-login-flow');

    const wrapperInner = document.createElement('div');
    wrapperInner.classList.add('otslr-plus-login-flow__inner');

    const loginFlowContent = document.createElement('div');
    loginFlowContent.classList.add('otslr-plus-login-flow__content');

    const messageDiv = document.createElement('div');
    if(message && typeof message === 'object') {
        messageDiv.appendChild(message);
    } else {    
        messageDiv.textContent = message ?? '';
    }

    if(fields) {
        loginFlowContent.appendChild(fields);
    }

    wrapper.appendChild(wrapperInner);
    wrapperInner.appendChild(loginFlowContent);

    //we need to check if mount is an actual element
    if(mount && 'object' === typeof mount) {
        console.log('mounting to element');
        mount[0].innerHTML = '';
        mount[0].appendChild(wrapper);
        
    } else {
        document.body.appendChild(wrapper);
    }
}

const createPasswordModal = (fields , message, email) => {
    const modal = document.createElement('div');
    modal.id = 'otslr-plus-password-modal';
    modal.classList.add('otslr-plus-modal');
    modal.classList.add('is-open');

    const modalInner = document.createElement('div');
    modalInner.id = 'otslr-plus-modal-inner';
    modalInner.classList.add('otslr-plus-modal__inner');

    const modalContent = document.createElement('div');
    modalContent.classList.add('otslr-plus-modal__content');

    const close = document.createElement('span');
    close.classList.add('otslr-plus-modal__close');
    close.innerHTML = 'Close';

    const h2 = document.createElement('h2');
    h2.textContent = 'Login';

    const p = document.createElement('div');
    p.classList.add('otslr-plus-modal__message');
    //check if message is a element or string
    if(message && typeof message === 'object') {
        p.appendChild(message);
    } else {    
        p.textContent = message ?? '';
    }

    modalContent.appendChild(close);
    modalContent.appendChild(h2);
    modalContent.appendChild(p);
    
    if(fields) {
        modalContent.appendChild(fields);
    }

    modal.appendChild(modalInner);
    modalInner.appendChild(modalContent);

    document.body.appendChild(modal);

    close.addEventListener('click', () => {
        let is_open = modal.classList.contains('is-open');
        if(is_open) {
            modal.classList.remove('is-open');
        } else {
            modal.classList.add('is-open');
        }
    });

    window.addEventListener('click', (e) => {
        if(e.target === modal) {
            let is_open = modal.classList.contains('is-open');
            if(is_open) {
                modal.classList.remove('is-open');
            } else {
                modal.classList.add('is-open');
            }
        }
    });
}

const createMeprRegistrationFields = (email_address = '', checkUser, pwdConfirm) => {
    const loginFormInner = document.createElement('div');
    loginForm.id = 'otslr-mepr-login-form-inner';

    const emailWrapper = document.createElement('div');
    emailWrapper.classList.add('mp-form-row mepr_email mepr-field-required');
    const emailLabel = document.createElement('label');
    emailLabel.for = 'user_email1';
    emailLabel.textContent = 'Email';

    const pwdWrapper = document.createElement('div');
    pwdWrapper.classList.add('mp-form-row mepr_password mepr-field-required');
    pwdWrapper.classList.add('mepr_password');
    pwdWrapper.classList.add('mepr-field-required');
    if(checkUser) {
        pwdWrapper.classList.add('check-if-has-account');
    }

    const pwdConfirmWrapper = document.createElement('div');
    pwdConfirmWrapper.classList.add('mp-form-row');
    pwdConfirmWrapper.classList.add('mepr_password_confirm');
    pwdConfirmWrapper.classList.add('mepr-field-required');
    if(checkUser) {
        pwdConfirmWrapper.classList.add('check-if-has-account');
    }

    const pwdLabel = document.createElement('label');
    pwdLabel.for = 'mepr_user_password1';
    pwdLabel.textContent = 'Password';

    const submitWrapper = document.createElement('div');
    submitWrapper.classList.add('otslr-plus-login__fields-wrapper');
    submitWrapper.classList.add('otslr-plus-login__submit-wrapper');

    const forgotPwdWrapper = document.createElement('div');
    forgotPwdWrapper.classList.add('otslr-plus-login__fields-wrapper');

    const email = document.createElement('input');
    email.type = 'email';
    email.name = 'mepr_email';
    email.id = 'user_email1';
    email.value = email_address;
    email.placeholder = 'Email';

    if(!email.value || !validateEmail(email.value)) {
        email.classList.add('invalid');
    }

    email.addEventListener('blur', (e) => {
        if(!validateEmail(e.target.value)) {
            e.target.classList.add('invalid');
        } else {
            e.target.classList.remove('invalid');
        }
    });

    const password = document.createElement('input');
    password.type = 'password';
    password.name = 'password';
    password.id = 'otslr-plus-login-password';
    password.placeholder = 'Password';
    password.classList.add('otslr-plus-login__password');
}


const createLoginFields = (email_address = '', checkUser, pwdConfirm) => {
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
        if(!validateEmail(e.target.value)) {
            e.target.classList.add('invalid');
        } else {
            e.target.classList.remove('invalid');
        }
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
            if(typeof login === 'function') {
                if(buttonLoader && spanLoader) {
                    buttonLoader.innerHTML = `<img src="${state.iconsPath}/${otslrLoaderSVG}.svg" alt="Loading...">`;
                    spanLoader.textContent = '';
                }

                clearErrors('#error-message', true);
                login({email: email_value, password: password_value, use_auth_0: useAuth0}).then(response => {
                    if(response.success && response.message) {
                        window.getEl('otslr-plus-modal-inner').appendChild(successDiv(response.message));
                        window.location.reload();
                    } else {
                        //refactor window.getEl('otslr-plus-modal-inner').appendChild(errorDiv(response.message)); to closest form parent
                        window.getEl('otslr-plus-modal-inner').appendChild(errorDiv(response.message));

                        
                    }

                    if(buttonLoader && spanLoader) {
                        buttonLoader.innerHTML = '';
                        spanLoader.textContent = 'Login';
                    }
                }).catch(error => {
                    window.getEl('otslr-plus-modal-inner').appendChild(errorDiv(error.message));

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
    signUpWrapper.textContent = 'Don\'t have an account yet?';

    const signUp = document.createElement('a');
    signUp.id = 'singup-link';

    signUp.href = state.siteUrl + '/sign-up';
    signUp.textContent = 'Sign up now.';

    signUpWrapper.appendChild(signUp);
    signUpParaWrapper.appendChild(signUpWrapper);

    loginFields.appendChild(emailWrapper);
    loginFields.appendChild(pwdWrapper);
    loginFields.appendChild(submitWrapper);
    loginFields.appendChild(forgotPwdWrapper);
    loginFields.appendChild(signUpParaWrapper);

    loginForm.appendChild(loginFields);

    return loginForm;
}