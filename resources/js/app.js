
const get = (id) => document.getElementById(id);

document.addEventListener('DOMContentLoaded', () => {

    const calculateBtn = get('calculate');
    const addBtn = get('add');
    const yearSlider = get('year');
    const yearValue = get('yearValue');
    const staticsBox = get('staticsBox');
    const calculateEndpoint = '/calculate';
    const moneyFormatter = new Intl.NumberFormat('fa-IR');

    const toPersianNumber = (value) => {
        return Number(value || 0).toLocaleString('fa-IR');
    };

    const formatToman = (value) => {

        if (
            value === null ||
            value === undefined ||
            value === ''
        ) {
            return '—';
        }

        return `${moneyFormatter.format(
            Math.round(Number(value))
        )} تومان`;
    };

    if (yearSlider && yearValue) {
        yearValue.textContent = toPersianNumber(
            yearSlider.value
        );

        yearSlider.addEventListener('input', () => {
            yearValue.textContent = toPersianNumber(
                yearSlider.value
            );

        });
    }

    [
        'fullRent',
        'estimatedDeposit',
        'estimatedRent'
    ].forEach((id) => {

        const field = get(id);

        if (field) {
            field.readOnly = true;
        }

    });


    const loginModal = get('loginModal');
    const closeLoginButton = get('closeLoginModal');
    function openLoginModal() {
        if (!loginModal) return;
        loginModal.classList.remove('hidden');
        loginModal.classList.add('flex');
        get('username')?.focus();
    }

    function closeLoginModal() {
        if (!loginModal) return;
        loginModal.classList.add('hidden');
        loginModal.classList.remove('flex');
    }

    closeLoginButton?.addEventListener(
        'click',
        closeLoginModal
    );

    loginModal?.addEventListener('click', (event) => {

        if (event.target === loginModal) {
            closeLoginModal();
        }

    });

    document.addEventListener('keydown', (event) => {

        if (event.key === 'Escape') {
            closeLoginModal();
        }

    });

    if (loginModal?.dataset.show === 'true') {
        openLoginModal();
    }


    addBtn?.addEventListener('click', () => {
        const addModal = get('addPropertyModal');
        if (addModal) {
            addModal.classList.remove('hidden');
            addModal.classList.add('flex');

        } else {

            console.warn(
                'پنجره افزودن ملک پیدا نشد.'
            );

        }

    });

    function showChartMessage(message, isError = false) {
        if (!staticsBox) return;
        staticsBox.innerHTML = '';
        const paragraph = document.createElement('p');

        paragraph.textContent = message;
        paragraph.className =
            'py-4 text-center';
        if (isError) {
            paragraph.style.color = '#fca5a5';
        }

        staticsBox.appendChild(paragraph);
    }

    function clearResults() {
        [
            'fullRent',
            'estimatedDeposit',
            'estimatedRent'
        ].forEach((id) => {

            const field = get(id);

            if (field) {
                field.value = '';
            }

        });

    }

    function getFormData() {

        return {

            city: get('city').value,

            neighborhood: get('neighborhood').value,

            price: Number(get('price').value),

            propertyType: get('propertyType').value,

            area: Number(get('area').value),

            usage: get('usage').value,

            rooms: Number(get('rooms').value),

            floor: get('floor')?.value || '0',

            year: Number(get('year').value),

            amenities: {

                metro: !!get('metro')?.checked,

                school: !!get('school')?.checked,

                malls: !!get('malls')?.checked,

                parking: !!get('parking')?.checked,

                storage: !!get('storage')?.checked,

                elevator: !!get('elevator')?.checked,

                hospital: !!get('hospital')?.checked

            }

        };
    }

    function validateForm(data) {
        const requiredFields = [
            'city',
            'neighborhood',
            'price',
            'propertyType',
            'area',
            'usage',
            'rooms',
            'year'

        ];

        const missingField = requiredFields.find((id) => {

            const field = get(id);

            return !field || field.value.trim() === '';

        });

        if (missingField) {

            showChartMessage(
                'لطفاً تمام مشخصات ضروری ملک را وارد کنید.',
                true
            );

            return false;
        }

        if (
            !Number.isFinite(data.price) ||
            data.price <= 0
        ) {

            showChartMessage(
                'لطفاً قیمت معتبر ملک را وارد کنید.',
                true
            );

            return false;
        }

        if (
            !Number.isFinite(data.area) ||
            data.area <= 0 ||
            data.area > 10000
        ) {

            showChartMessage(
                'متراژ وارد شده معتبر نیست.',
                true
            );

            return false;
        }

        if (
            !Number.isInteger(data.rooms) ||
            data.rooms < 0 ||
            data.rooms > 30
        ) {

            showChartMessage(
                'تعداد اتاق وارد شده معتبر نیست.',
                true
            );

            return false;
        }

        if (
            !Number.isInteger(data.year) ||
            data.year < 1300 ||
            data.year > 1405
        ) {

            showChartMessage(
                'سال ساخت وارد شده معتبر نیست.',
                true
            );

            return false;
        }

        const floor = Number(data.floor);

        if (
            !Number.isInteger(floor) ||
            floor < 0 ||
            floor > 200
        ) {

            showChartMessage(
                'شماره طبقه وارد شده معتبر نیست.',
                true
            );

            return false;
        }

        return true;
    }

    function renderComparisonChart(
        properties,
        estimatedPrice
    ) {

        if (!staticsBox) return;

        staticsBox.innerHTML = '';

        if (
            !Array.isArray(properties) ||
            properties.length === 0
        ) {

            showChartMessage(
                'برای این ملک، خانه مشابهی در محله پیدا نشد.'
            );

            return;
        }

        const validProperties = properties.filter(
            (property) => {

                return Number(property.full_deposit) > 0;

            }
        );

        if (validProperties.length === 0) {

            showChartMessage(
                'اطلاعات قیمت خانه‌های مشابه برای رسم نمودار کافی نیست.'
            );

            return;
        }

        const estimated = Number(estimatedPrice) || 0;

        const maxPrice = Math.max(

            estimated,

            ...validProperties.map((property) => {

                return Number(property.full_deposit);

            })

        );

        const chart = document.createElement('div');

        chart.className =
            'w-full space-y-4 py-3';
        const legend = document.createElement('div');

        legend.className =
            'flex flex-wrap gap-4 text-sm';

        const similarLegend = document.createElement('span');

        similarLegend.textContent = '■ خانه مشابه';

        similarLegend.style.color = '#60a5fa';

        const estimateLegend = document.createElement('span');

        estimateLegend.textContent = '■ قیمت تخمینی';

        estimateLegend.style.color = '#34d399';

        legend.append(
            similarLegend,
            estimateLegend
        );

        chart.appendChild(legend);

        validProperties.forEach((property, index) => {
            const price = Number(property.full_deposit);
            const width = maxPrice > 0
                ? Math.max(
                    2,
                    (price / maxPrice) * 100
                )

                : 0;

            const row = document.createElement('div');

            row.className = 'space-y-1';
            const label = document.createElement('div');
            label.className =
                'flex justify-between gap-2 text-xs';
            const propertyName = document.createElement('span');
            propertyName.textContent =
                `خانه ${toPersianNumber(index + 1)} ` +
                `(${toPersianNumber(property.area)} متر، ` +
                `${toPersianNumber(property.number_of_rooms)} اتاق)`;
            const priceLabel = document.createElement('span');
            priceLabel.textContent = formatToman(price);
            label.append(
                propertyName,
                priceLabel
            );

            const track = document.createElement('div');

            track.className =
                'h-4 w-full overflow-hidden rounded-full';

            track.style.backgroundColor =
                'rgba(255,255,255,0.10)';
            const bar = document.createElement('div');

            bar.className =
                'h-full rounded-full';

            bar.style.width = `${width}%`;

            bar.style.backgroundColor = '#60a5fa';

            track.appendChild(bar);

            row.append(
                label,
                track
            );

            chart.appendChild(row);

        });

        if (estimated > 0) {

            const estimateWidth = maxPrice > 0

                ? Math.max(
                    2,
                    (estimated / maxPrice) * 100
                )

                : 0;

            const estimateRow =
                document.createElement('div');

            estimateRow.className =
                'space-y-1 border-t border-border pt-3';

            const estimateLabel =
                document.createElement('div');

            estimateLabel.className =
                'flex justify-between gap-2 text-xs font-bold';

            const estimateTitle =
                document.createElement('span');

            estimateTitle.textContent =
                'قیمت تخمینی این ملک';

            const estimateValue =
                document.createElement('span');

            estimateValue.textContent =
                formatToman(estimated);

            estimateLabel.append(
                estimateTitle,
                estimateValue
            );
            const estimateTrack =
                document.createElement('div');
            estimateTrack.className =
                'h-4 w-full overflow-hidden rounded-full';
            estimateTrack.style.backgroundColor =
                'rgba(255,255,255,0.10)';
            const estimateBar =
                document.createElement('div');
            estimateBar.className =
                'h-full rounded-full';
            estimateBar.style.width =
                `${estimateWidth}%`;
            estimateBar.style.backgroundColor =
                '#34d399';
            estimateTrack.appendChild(estimateBar);
            estimateRow.append(
                estimateLabel,
                estimateTrack
            );
            chart.appendChild(estimateRow);

        }
        const count = document.createElement('p');
        count.className =
            'pt-2 text-xs opacity-70';
        count.textContent =
            `تعداد خانه‌های مشابه: ` +
            `${toPersianNumber(validProperties.length)}`;
        chart.appendChild(count);
        staticsBox.appendChild(chart);
    }


    function renderResults(result) {
        console.log('Calculate response:', result);
    
        const fullRent = document.getElementById('fullRent');
        const estimatedDeposit = document.getElementById('estimatedDeposit');
        const estimatedRent = document.getElementById('estimatedRent');
    
        if (fullRent) {
            fullRent.value = formatToman(result.estimated_full_deposit);
        }
    
        if (estimatedDeposit) {
            estimatedDeposit.value = formatToman(result.estimated_deposit);
        }
    
        if (estimatedRent) {
            estimatedRent.value = formatToman(result.estimated_rent);
        }
    
        renderComparisonChart(
            result.similar_properties || [],
            result.estimated_full_deposit || 0
        );
    }
    
    let calculationTimer = null;
    let activeCalculation = null;
    let lastSubmittedPayload = '';

    async function calculate({ automatic = false } = {}) {
        if (!calculateBtn || calculateBtn.disabled) return;

        const data = getFormData();
        if (!validateForm(data)) {
            if (!automatic) clearResults();
            return;
        }

        const payloadKey = JSON.stringify(data);
        if (automatic && payloadKey === lastSubmittedPayload) return;

        if (activeCalculation) activeCalculation.abort();
        const requestController = new AbortController();
        activeCalculation = requestController;
        clearResults();

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        const originalText = calculateBtn.textContent;
        calculateBtn.disabled = true;
        calculateBtn.textContent = automatic ? 'در حال به‌روزرسانی...' : 'در حال محاسبه...';
        showChartMessage('در حال بررسی خانه‌های مشابه...');

        try {
            const response = await fetch(calculateEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken || ''
                },
                body: JSON.stringify(data),
                signal: requestController.signal
            });
            const result = await response.json();
            if (!response.ok) {
                let errorMessage = result.message || 'محاسبه قیمت انجام نشد.';
                if (result.errors) errorMessage = Object.values(result.errors).flat().join(' ');
                throw new Error(errorMessage);
            }
            if (result.success !== true) throw new Error(result.message || 'پاسخ سرور معتبر نیست.');

            // Ignore a response if the user changed the form while it was in flight.
            if (JSON.stringify(getFormData()) !== payloadKey) return;
            lastSubmittedPayload = payloadKey;
            renderResults(result);
        } catch (error) {
            if (error.name === 'AbortError') return;
            console.error('Calculation error:', error);
            clearResults();
            showChartMessage(error.message || 'در دریافت اطلاعات خطایی رخ داد.', true);
        } finally {
            if (activeCalculation === requestController) {
                calculateBtn.disabled = false;
                calculateBtn.textContent = originalText;
            }
        }
    }

    calculateBtn?.addEventListener('click', (event) => {
        event.preventDefault();
        calculate();
    });

    // Recalculate automatically whenever the user changes a field.
    const formFieldIds = [
        'city', 'neighborhood', 'price', 'propertyType', 'area',
        'usage', 'rooms', 'floor', 'year', 'metro', 'school',
        'malls', 'parking', 'storage', 'elevator', 'hospital'
    ];

    const scheduleAutomaticCalculation = () => {
        clearTimeout(calculationTimer);
        lastSubmittedPayload = '';
        clearResults();
        const data = getFormData();
        // Wait until required values are valid; do not show validation errors while typing.
        if (!data.price || data.price <= 0 || !data.area || data.area <= 0) {
            showChartMessage('با تکمیل قیمت و متراژ، نتیجه به‌صورت خودکار نمایش داده می‌شود.');
            return;
        }
        calculationTimer = setTimeout(() => calculate({ automatic: true }), 500);
    };

    formFieldIds.forEach((id) => {
        const field = get(id);
        if (!field) return;
        field.addEventListener('input', scheduleAutomaticCalculation);
        field.addEventListener('change', scheduleAutomaticCalculation);
    });

});
