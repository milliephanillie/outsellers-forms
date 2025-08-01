const initLoginStatic = () => {
    const forms = document.querySelectorAll('.otslr-login-static');
    if (!forms.length) return;

    forms.forEach(form => {
        const patientNameInput = form.querySelector('#patientName');
        const caregiverNameInput = form.querySelector('#caregiverName');
        const phoneInput = form.querySelector('input[name="phone"], input[type="tel"]');

        phoneInput.addEventListener('input', (e) => {
            const cursorPosition = phoneInput.selectionStart;
            const previousLength = phoneInput.value.length;

            phoneInput.value = formatPhoneNumber(phoneInput.value);

            const newLength = phoneInput.value.length;
            const adjustment = newLength - previousLength;
            phoneInput.setSelectionRange(cursorPosition + adjustment, cursorPosition + adjustment);
        });


        const assignBlurValidation = (input, validatorFn, message) => {
            input?.addEventListener('blur', () => {
                validateAndMark(input, validatorFn, message);
            });
        };

        assignBlurValidation(phoneInput, validatePhone, 'Invalid phone number.');
        assignBlurValidation(patientNameInput, validateText, 'Please enter a valid patient name.');
        assignBlurValidation(caregiverNameInput, validateText, 'Please enter a valid caregiver name.');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const modalContainer = getEl('otslr-plus-modal-inner');
            if (modalContainer) modalContainer.innerHTML = '';

            const patientName = patientNameInput?.value.trim() || '';
            const caregiverName = caregiverNameInput?.value.trim() || '';
            const phone = phoneInput?.value.trim() || '';
            const userMeta = extractUserMeta(form);

            const phoneValid = validateAndMark(phoneInput, validatePhone, 'Invalid phone number.');
            const caregiverValid = validateAndMark(caregiverNameInput, validateText, 'Please enter a valid caregiver name.');

            if (!phoneValid || !caregiverValid) return;

            const buttonLoader = form.querySelector('button[type="submit"]');
            const spanLoader = buttonLoader?.querySelector('span');
            if (spanLoader) spanLoader.textContent = 'Loading...';

            try {
                const response = await loginPhone({
                    phone,
                    patient: patientName,
                    caregiver: caregiverName,
                    user_meta: userMeta,
                });

                if (response.success && response.message) {
                    modalContainer?.appendChild(successDiv(response.message));
                    window.location.href = 'https://partnerforcare.com/account/';
                } else {
                    modalContainer?.appendChild(errorDiv(response.message || 'Login failed.'));
                }
            } catch (error) {
                modalContainer?.appendChild(errorDiv(error.message || 'An error occurred.'));
            } finally {
                if (spanLoader) spanLoader.textContent = 'Login';
            }
        });

        // Floating label logic
        const inputWrappers = form.querySelectorAll('.otslr-form-field-wrapper--input > div.otslr-input-field');
        inputWrappers.forEach(wrapper => {
            const input = wrapper.querySelector('input');
            if (!input) return;

            const updateState = () => {
                if (input.value.trim() !== '') {
                    wrapper.classList.add('filled');
                } else {
                    wrapper.classList.remove('filled');
                }
            };

            wrapper.addEventListener('click', () => input.focus());

            input.addEventListener('focus', () => wrapper.classList.add('focused'));
            input.addEventListener('blur', () => {
                wrapper.classList.remove('focused');
                updateState();
            });

            input.addEventListener('input', updateState);
            updateState(); // initial state check
        });
    });
};

(function () {
    console.log("login static two three");
    initLoginStatic();
})();