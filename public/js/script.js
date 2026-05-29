document.addEventListener('DOMContentLoaded', () => {

    /*
    -----------------------------------
    ELEMENTS
    -----------------------------------
    */

    const serviceCheckboxes =
        document.querySelectorAll('input[name="services[]"]');

    const staffSelect =
        document.getElementById('staffSelect');

    const appointmentDate =
        document.getElementById('appointmentDate');

    const dateError =
        document.getElementById('dateError');

    const timeslotGrid =
        document.getElementById('timeslotGrid');

    const csrfToken =
        document.querySelector('meta[name="csrf-token"]')?.content;

    /*
    -----------------------------------
    STATE
    -----------------------------------
    */

    let isLoadingStaff = false;
    let isLoadingSlots = false;

    /*
    -----------------------------------
    HELPERS
    -----------------------------------
    */

    function getSelectedServices() {
        return [...serviceCheckboxes]
            .filter(cb => cb.checked)
            .map(cb => cb.value);
    }

    function resetStaff() {
        staffSelect.innerHTML = `<option value="">Select Nail Artist</option>`;
    }

    function resetSlots(message = '') {
        timeslotGrid.innerHTML = message
            ? `<p>${message}</p>`
            : '';
    }

    function safeFetch(url, options) {
        return fetch(url, {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                ...(options.headers || {})
            }
        });
    }

    /*
    ===================================
    STAFF FETCH
    ===================================
    */

    async function loadStaff() {

        if (isLoadingStaff) return;

        const services = getSelectedServices();

        if (!services.length) {
            resetStaff();
            resetSlots();
            return;
        }

        isLoadingStaff = true;

        staffSelect.innerHTML =
            `<option value="">Loading artists...</option>`;

        try {

            const res = await safeFetch(
                window.bookingRoutes.getStaff,
                {
                    method: 'POST',
                    body: JSON.stringify({ services })
                }
            );

            if (!res.ok) throw new Error('Staff fetch failed');

            const staff = await res.json();

            resetStaff();

            if (!staff.length) {
                staffSelect.innerHTML +=
                    `<option disabled>No artists available</option>`;
                return;
            }

            staff.forEach(s => {
                const opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.full_name;
                staffSelect.appendChild(opt);
            });

        } catch (err) {

            console.error('Staff error:', err);
            staffSelect.innerHTML =
                `<option value="">Failed to load artists</option>`;

        } finally {
            isLoadingStaff = false;
        }
    }

    /*
    ===================================
    DATE CHECK
    ===================================
    */

    async function validateDate() {

        const date = appointmentDate.value;

        if (!date) return;

        try {

            const res = await safeFetch(
                window.bookingRoutes.checkDate,
                {
                    method: 'POST',
                    body: JSON.stringify({
                        appointment_date: date
                    })
                }
            );

            if (!res.ok) throw new Error('Date check failed');

            const data = await res.json();

            if (data.status === 'closed') {

                dateError.textContent = data.message;
                appointmentDate.value = '';

                resetSlots('Salon is closed on this day');

                return;
            }

            dateError.textContent = '';

            loadSlots();

        } catch (err) {
            console.error('Date error:', err);
        }
    }

    /*
    ===================================
    TIMESLOTS
    ===================================
    */

    async function loadSlots() {

        if (isLoadingSlots) return;

        const services = getSelectedServices();
        const staffId = staffSelect.value;
        const date = appointmentDate.value;

        if (!services.length || !staffId || !date) {
            resetSlots();
            return;
        }

        isLoadingSlots = true;

        resetSlots('Loading slots...');

        try {

            const res = await safeFetch(
                window.bookingRoutes.getTimeslots,
                {
                    method: 'POST',
                    body: JSON.stringify({
                        appointment_date: date,
                        staff_id: staffId,
                        services
                    })
                }
            );

            if (!res.ok) throw new Error('Slot fetch failed');

            const slots = await res.json();

            resetSlots();

            if (!Array.isArray(slots) || !slots.length) {
                resetSlots('No available slots');
                return;
            }

            slots.forEach(slot => {

                const label = document.createElement('label');
                label.className = 'timeslot-card';

                const input = document.createElement('input');
                input.type = 'radio';
                input.name = 'appointment_time';
                input.value = slot.start;
                input.required = true;

                const span = document.createElement('span');
                span.textContent = slot.start;

                label.appendChild(input);
                label.appendChild(span);

                timeslotGrid.appendChild(label);
            });

        } catch (err) {

            console.error('Slot error:', err);
            resetSlots('Failed to load slots');

        } finally {
            isLoadingSlots = false;
        }
    }

    /*
    ===================================
    EVENTS (CLEAN FLOW)
    ===================================
    */

    serviceCheckboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            loadStaff();
            loadSlots();
        });
    });

    appointmentDate.addEventListener('change', validateDate);

    staffSelect.addEventListener('change', loadSlots);

});