const form = document.querySelector('[data-trial-form]');
const session = form?.querySelector('#trial_session');
const child = form?.querySelector('#child_id');
const registrationStatus = form?.querySelector('[data-child-registration-status]');
const cta = document.querySelector('[data-registration-cta]');
const primary = cta?.querySelector('[data-primary-registration]');

if (form) {
    const actions = form.querySelectorAll('button[data-intent]');
    const sync = () => {
        const intent = session?.selectedOptions[0]?.dataset.intent;
        const status = child?.selectedOptions[0]?.dataset.registrationStatus;
        const registered = Boolean(status);
        if (registrationStatus) {
            registrationStatus.hidden = !registered;
            registrationStatus.textContent = status === 'waitlisted' ? 'On waitlist — manage this entry in My List.' : 'Registered Interest — manage this entry in My List.';
        }
        if (cta) {
            const link = primary || cta.querySelector('a');
            if (link) {
                link.hidden = registered;
                const label = cta.querySelector('[data-cta-status]');
                if (label) label.hidden = !registered;
            }
        }
        if (primary) {
            const selectedIntent = intent || primary.dataset.intent;
            primary.disabled = registered;
            primary.name = selectedIntent === 'waitlist' ? 'waitlist' : '';
            primary.value = selectedIntent === 'waitlist' ? '1' : '';
            primary.textContent = selectedIntent === 'waitlist' ? 'Join the trial waitlist →' : 'Register interest for the trial →';
        }
        for (const action of actions) {
            action.hidden = registered || (Boolean(intent) && action.dataset.intent !== intent);
            action.disabled = action.hidden;
        }
    };
    session?.addEventListener('change', sync);
    child?.addEventListener('change', sync);
    window.addEventListener('pageshow', sync);
    sync();
}

const countdown = document.querySelector('[data-trial-deadline]');
if (countdown) {
    const deadline = Date.parse(countdown.dataset.trialDeadline);
    const days = countdown.querySelector('[data-days]');
    const hours = countdown.querySelector('[data-hours]');
    const minutes = countdown.querySelector('[data-minutes]');

    const updateCountdown = () => {
        const remaining = Math.ceil((deadline - Date.now()) / 60000);
        countdown.hidden = !(remaining > 0);
        if (countdown.hidden) return;

        days.textContent = Math.floor(remaining / 1440);
        hours.textContent = String(Math.floor(remaining / 60) % 24).padStart(2, '0');
        minutes.textContent = String(remaining % 60).padStart(2, '0');
        window.setTimeout(updateCountdown, 1000);
    };

    updateCountdown();
}
