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

const validateText = (value) => typeof value === 'string' && value.trim().length >= 2;

const validateEmail = (email) => {
    const re = /\S+@\S+\.\S+/;
    return re.test(email);
};

const validatePhone = (phone) => {
    return /^\d{10,15}$/.test(phone.replace(/\D/g, ''));
};

const validateAndMark = (input, validatorFn, message) => {
    const value = input?.value.trim() || '';
    const wrapper = input.closest('.otslr-form-field-wrapper--input');
    const errorMount = wrapper?.querySelector('.otslr-error-mount');

    console.log('inside validateAndMark')

    // Clear previous errors
    errorMount.innerHTML = '';
    wrapper.classList.remove('invalid');

    if (!validatorFn(value)) {
        wrapper.classList.add('invalid');
        errorMount?.appendChild(errorDiv(message));
        return false;
    }

    return true;
};

const formatPhoneNumber = (value) => {
    const digits = value.replace(/\D/g, '').slice(0, 10); // keep only digits, max 10
    const match = digits.match(/^(\d{0,3})(\d{0,3})(\d{0,4})$/);

    if (!match) return value;

    let formatted = '';
    if (match[1]) {
        formatted += `(${match[1]}`;
    }
    if (match[1] && match[1].length === 3) {
        formatted += ') ';
    }
    if (match[2]) {
        formatted += match[2];
    }
    if (match[2] && match[2].length === 3) {
        formatted += '-';
    }
    if (match[3]) {
        formatted += match[3];
    }

    return formatted;
};


const extractUserMeta = (form) => {
    const metas = {};
    const inputs = form.querySelectorAll('[name^="user_meta["]');
    inputs.forEach(input => {
        const keyMatch = input.name.match(/user_meta\[(.*?)\]/);
        if (keyMatch && keyMatch[1]) {
            metas[keyMatch[1]] = input.value.trim();
        }
    });
    return metas;
};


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

const createMemberPhone = async (data) => {
    const response = await fetch(state.endpoints.createMemberPhone, {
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

const loginPhone = async (data) => {
    const response = await fetch(state.endpoints.loginPhone, {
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

(function() {
    initPasswordEye();
})();