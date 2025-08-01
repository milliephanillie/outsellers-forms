const initCancelSubscription = () => {
    const cancelButton = getEl(config.otslrCancelSubscription);
    const messageContainer = getEl(config.otslrApiResponse);

    if(cancelButton) {
        cancelButton.addEventListener('click', async (e) => {
            e.preventDefault();
            e.target.appendChild(loaderGif());

            cancelSubscription().then((response) => {
                e.target.innerHTML = 'Cancel Membership';

                if(response.message && true == response.success) {
                    messageContainer.appendChild(successDiv(response.message));
                } else if (response.message && (false == response.success || response.code)) {
                    messageContainer.appendChild(errorDiv("There was an error cancelling your subscription. Please try again later."));
                }
            }).catch((error) => {             
                messageContainer.appendChild(errorDiv("There was an error cancelling your subscription. Please try again later."));
            });
        });
    }
}

const initResumeWithCreateTransactionButton = () => {
    const resumeWithCreateTransactionButton = getEl(config.otslrResumeMembershipWithTransaction);
    const messageContainer = getEl(config.otslrApiResponse);

    if(resumeWithCreateTransactionButton) {
        resumeWithCreateTransactionButton.addEventListener('click', async (e) => {
            e.preventDefault();
            e.target.appendChild(loaderGif());

            updateSubscription('active').then((response) => {
                if(response.message && true == response.success){
                    createTransaction().then((response) => {
                        if (response.message && true == response.success) {
                            messageContainer.appendChild(successDiv(response.message));
                        } else if (response.message && (false == response.success || response.code)) {
                            messageContainer.appendChild(errorDiv("There was an error updating your membership. Please try again later."));
                        }

                        document.querySelector('.' + config.loaders.loadinggif).remove();
                    }).catch((error) => {             
                        messageContainer.appendChild(errorDiv("There was an error updating your membership. Please try again later."));
                        document.querySelector('.' + config.loaders.loadinggif).remove();
                    });
                } else if (response.message && (false == response.success || response.code)) {
                    messageContainer.appendChild(errorDiv("There was an error updating your membership. Please try again later."));
                    document.querySelector('.' + config.loaders.loadinggif).remove();
                }
            }).catch((error) => {             
                messageContainer.appendChild(errorDiv("There was an error updating your membership. Please try again later."));
                document.querySelector('.' + config.loaders.loadinggif).remove();
            });
        });
    }
}

const initUpdateSubscription = () => {
    const otslrResumeMembershipButton = getEl(config.otslrResumeMembershipButton);
    const messageContainer = getEl(config.otslrApiResponse);

    if(otslrResumeMembershipButton) {
        otslrResumeMembershipButton.addEventListener('click', async(e) => {
            e.preventDefault();
            e.target.appendChild(loaderGif());

            updateSubscription('active').then((response) => {
                e.target.innerHTML = 'Resume Membership';

                if(response.message && true == response.success){
                    messageContainer.appendChild(successDiv(response.message));
                    window.location.reload();
                } else if (response.message && (false == response.success || response.code)) {
                    messageContainer.appendChild(errorDiv("There was an error updating your membership. Please try again later."));
                }
            }).catch((error) => {             
                messageContainer.appendChild(errorDiv("There was an error updating your membership. Please try again later."));
            });
        });
    }
}

const cancelSubscription = async () => {
    let data = {
        active_subscription_id: state.activeSubscriptionId
    }
    
    const response = await fetch(state.endpoints.cancelSubscription, {
        method: 'POST',
        body: JSON.stringify(data),
        headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': state.restNonce,
        },
    });

    return await response.json();
}

const updateSubscription = async (status) => {
    if(!status) {
        console.log("missing status");
        return;
    }

    let data = {
        user_id: state.currentUserId,
        subscription_id: state.activeSubscriptionId,
        membership_id: state.membershipId,
        subscription_created_at: state.subscriptionCreatedAt,
        status: status,
    }

    const response = await fetch(state.endpoints.updateSubscription, {
        method: 'POST',
        body: JSON.stringify(data),
        headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': state.restNonce,
        },
    });

    return await response.json();
}

const createTransaction = async () => {
    let data = {
        user_id: state.currentUserId,
        subscription_id: state.activeSubscriptionId,
        membership_id: state.membershipId,
    }

    const response = await fetch(state.endpoints.createTransaction, {
        method: 'POST',
        body: JSON.stringify(data),
        headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': state.restNonce,
        },
    });

    return await response.json();
}

const initChangePlanModal = () => { 
    const changePlanModal = getEl(config.otslrChangePlanModal);
    const changePlanButton = getEl(config.otslrChangePlanButton);
    const changePlanModalButton = getEl(config.otslrModalChangePlanButton);
    const changePlanModalClose = getAll(config.classList.otslrchangePlanModalClose);

    if(changePlanModal) {
        if(changePlanButton) {
            changePlanButton.addEventListener('click', (e) => {
                e.preventDefault();
                changePlanModal.classList.add('is-open');
            });
        }
    
        if(changePlanModalClose) {
            changePlanModalClose.forEach(element => {
                element.addEventListener('click', (e) => {   
                    e.preventDefault();           
                    changePlanModal.classList.remove('is-open');
                })
            });
        }

        const changePlanSelection = getEl(config.otslrChangePlanSelection);
        const changePlanSelectionButton = getEl(config.otslrChangePlanSelectionButton);

        if(changePlanSelection && changePlanSelectionButton) {
            changePlanSelectionButton.addEventListener('click', (e) => {
                e.preventDefault();

                //redirect to url changePlanSelection option value 
                window.location.href = changePlanSelection.value;
            });
        }
    }
}

(function() {
    console.log('otslr initCancelSubscription loaded');
    initCancelSubscription();
    initUpdateSubscription();
    initChangePlanModal();
    initResumeWithCreateTransactionButton();
})();

