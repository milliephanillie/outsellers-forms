const initCreatePhoneMember = () => {
   const form = document.querySelector('.otslr-register-static');
	if (!form) return;

	const hospiceInput = form.querySelector('#hospiceName');
	const address1Input = form.querySelector('#addressLine1');
	const address2Input = form.querySelector('#addressLine2');
	const zipInput = form.querySelector('#zipCode');
	const phoneInput = form.querySelector('input[name="phone"]');
	const submitBtn = form.querySelector('button[type="submit"]');
	const modalContainer = document.getElementById('otslr-plus-modal-inner');

	const resetAndValidateAll = () => {
		let valid = true;

		if (!validateAndMark(phoneInput, validatePhone, 'Invalid phone number')) valid = false;
		if (!validateAndMark(hospiceInput, validateText, 'Please enter hospice name')) valid = false;

		return valid;
	};

	// Format phone input live
	phoneInput.addEventListener('input', () => {
		const cursor = phoneInput.selectionStart;
		const prevLength = phoneInput.value.length;
		phoneInput.value = formatPhoneNumber(phoneInput.value);
		const diff = phoneInput.value.length - prevLength;
		phoneInput.setSelectionRange(cursor + diff, cursor + diff);
	});

	// Blur validation
	[phoneInput, hospiceInput].forEach(input => {
		const validator = input.name === 'phone' ? validatePhone : validateText;
		const label = input.getAttribute('aria-label') || input.name;
		const message = input.name === 'phone' ? 'Invalid phone number' : `Please enter ${label}`;
		input.addEventListener('blur', () => validateAndMark(input, validator, message));
	});

	form.addEventListener('submit', async e => {
		e.preventDefault();

		if (modalContainer) modalContainer.innerHTML = '';
		if (!resetAndValidateAll()) return;

		const phone = phoneInput.value.replace(/\D/g, '');
		const hospiceName = hospiceInput.value.trim();
		const address1 = address1Input?.value.trim() || '';
		const address2 = address2Input?.value.trim() || '';
		const zip = zipInput?.value.trim() || '';

		if (submitBtn) submitBtn.innerHTML = 'Creating...';

		const meta_data = {
			hospiceName,
			address_line1: address1,
			address_line2: address2,
			zip: zip,
		};

		const data = {
			username: hospiceName,
			first_name: hospiceName,
			do_login: true,
			send_password_reset: false,
			data: {
				phone: phone,
				use_phone_pass: true,
				otslr_user_meta: meta_data,
			}
		};

        const response = await createMemberPhone(data);

        if (response?.status === 'success') {
            modalContainer?.appendChild(successDiv(response.message || 'Member created.'));
            window.location.href = 'https://partnerforcare.com/pay';
            return;
        }


        // Handle errors
        const errorMsg = response?.message || 'An error occurred. Please try again.';
        const code = response?.code || '';

        let displayMessage = errorMsg;

        if (code === 'member_exists') {
            displayMessage = `You are already subscribed. <a href="/login">Login</a>.`;
        } else if (code === 'missing_phone') {
            displayMessage = 'Phone number is required.';
        } else if (code === 'rest_cookie_invalid_nonce') {
            displayMessage = `There was a timeout error. Please refresh the page and try again, or <a href="https://www.thewellnessway.com/help/">contact support</a>.`;
        }

        modalContainer?.appendChild(errorDiv(displayMessage));
        if (submitBtn) submitBtn.innerHTML = 'Continue';
    });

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
}

(function() {
    initCreatePhoneMember();
})();
