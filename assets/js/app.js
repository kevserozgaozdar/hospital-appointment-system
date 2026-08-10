document.addEventListener('submit', function (event) {
    const form = event.target;
    const confirmMessage = form.getAttribute('data-confirm');

    if (confirmMessage && !window.confirm(confirmMessage)) {
        event.preventDefault();
    }
});

document.addEventListener('change', function (event) {
    const dateInput = event.target.closest('[data-slot-date]');

    if (!dateInput || !dateInput.value) {
        return;
    }

    const form = dateInput.form;
    const doctorInput = form ? form.querySelector('input[name="doctor_id"]') : null;

    if (!doctorInput) {
        return;
    }

    const url = new URL(window.location.href);
    url.searchParams.set('doctor_id', doctorInput.value);
    url.searchParams.set('appointment_date', dateInput.value);
    window.location.href = url.toString();
});
