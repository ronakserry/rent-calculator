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


    const pluginManagerModal = get('pluginManagerModal');
    const addPluginModal = get('addPluginModal');
    const pluginMessage = get('pluginManagerMessage');

    function openPluginManager() {
        if (!pluginManagerModal) return;
        pluginManagerModal.classList.remove('hidden');
        pluginManagerModal.classList.add('flex');
        get('closePluginManager')?.focus();
    }

    function closePluginManager() {
        if (!pluginManagerModal) return;
        pluginManagerModal.classList.add('hidden');
        pluginManagerModal.classList.remove('flex');
        addBtn?.focus();
    }

    function openAddPluginModal() {
        if (!addPluginModal) return;
        addPluginModal.classList.remove('hidden');
        addPluginModal.classList.add('flex');
        get('closeAddPluginModal')?.focus();
    }

    function closeAddPluginModal() {
        if (!addPluginModal) return;
        addPluginModal.classList.add('hidden');
        addPluginModal.classList.remove('flex');
        get('openAddPluginModal')?.focus();
    }

    addBtn?.addEventListener('click', openPluginManager);
    get('closePluginManager')?.addEventListener('click', closePluginManager);
    get('closePluginManagerFooter')?.addEventListener('click', closePluginManager);
    get('openAddPluginModal')?.addEventListener('click', openAddPluginModal);
    get('closeAddPluginModal')?.addEventListener('click', closeAddPluginModal);
    get('closeAddPluginFooter')?.addEventListener('click', closeAddPluginModal);

    pluginManagerModal?.addEventListener('click', (event) => {
        if (event.target === pluginManagerModal) closePluginManager();
    });
    addPluginModal?.addEventListener('click', (event) => {
        if (event.target === addPluginModal) closeAddPluginModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            if (addPluginModal && !addPluginModal.classList.contains('hidden')) {
                closeAddPluginModal();
            } else {
                closePluginManager();
            }
        }
    });

    pluginManagerModal?.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-plugin-toggle]');
        if (!button || button.disabled) return;

        const pluginName = button.dataset.pluginToggle;
        const enabled = button.dataset.enabled !== '1';
        button.disabled = true;
        button.textContent = 'در حال ذخیره...';
        if (pluginMessage) {
            pluginMessage.classList.add('hidden');
            pluginMessage.textContent = '';
        }

        try {
            const response = await fetch(`/plugins/${encodeURIComponent(pluginName)}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({ enabled })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'ذخیره وضعیت پلاگین ناموفق بود.');

            button.dataset.enabled = enabled ? '1' : '0';
            button.textContent = enabled ? 'غیرفعال کردن' : 'فعال کردن';
            const card = button.closest('[data-plugin-card]');
            const status = card?.querySelector('[data-plugin-status]');
            if (status) {
                status.textContent = enabled ? 'فعال' : 'غیرفعال';
                status.className = enabled
                    ? 'rounded-full px-3 py-1 text-xs bg-emerald-500/15 text-emerald-300'
                    : 'rounded-full px-3 py-1 text-xs bg-gray-500/20 text-gray-300';
            }
            if (pluginMessage) {
                pluginMessage.textContent = enabled ? 'پلاگین با موفقیت فعال شد.' : 'پلاگین با موفقیت غیرفعال شد.';
                pluginMessage.className = 'mt-3 text-sm text-emerald-300';
            }
        } catch (error) {
            button.textContent = enabled ? 'فعال کردن' : 'غیرفعال کردن';
            if (pluginMessage) {
                pluginMessage.textContent = error.message;
                pluginMessage.className = 'mt-3 text-sm text-red-300';
            }
        } finally {
            button.disabled = false;
        }
    });

    const locationSettingsModal = get('locationSettingsModal');
    const locationRows = get('locationFactorRows');
    const locationSettingsMessage = get('locationSettingsMessage');

    function closeLocationSettings() {
        locationSettingsModal?.classList.add('hidden');
        locationSettingsModal?.classList.remove('flex');
    }

    function addLocationRow(item = {}) {
        if (!locationRows) return;
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 sm:grid-cols-[1fr_1fr_110px_auto] gap-2 rounded-lg border border-border p-2';
        row.innerHTML = `
            <input type="text" maxlength="100" placeholder="شهر" aria-label="شهر" class="location-city min-w-0 rounded-lg border border-border bg-primary px-3 py-2 text-sm text-white">
            <input type="text" maxlength="100" placeholder="محله" aria-label="محله" class="location-neighborhood min-w-0 rounded-lg border border-border bg-primary px-3 py-2 text-sm text-white">
            <input type="number" min="0.1" max="5" step="0.01" placeholder="ضریب" aria-label="ضریب" class="location-factor min-w-0 rounded-lg border border-border bg-primary px-3 py-2 text-sm text-white">
            <button type="button" class="remove-location-row btn-secondary px-3 py-2 text-sm">حذف</button>`;
        row.querySelector('.location-city').value = item.city || '';
        row.querySelector('.location-neighborhood').value = item.neighborhood || '';
        row.querySelector('.location-factor').value = item.factor ?? 1;
        row.querySelector('.remove-location-row').addEventListener('click', () => row.remove());
        locationRows.appendChild(row);
    }

    async function openLocationSettings() {
        if (!locationSettingsModal) return;
        locationSettingsModal.classList.remove('hidden');
        locationSettingsModal.classList.add('flex');
        if (locationSettingsMessage) locationSettingsMessage.classList.add('hidden');
        if (locationRows) locationRows.innerHTML = '<p class="text-sm text-gray-300">در حال بارگذاری...</p>';
        try {
            const response = await fetch('/plugins/location/settings', {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'بارگذاری تنظیمات ناموفق بود.');
            get('locationDefaultFactor').value = data.default_factor ?? 1;
            if (locationRows) locationRows.innerHTML = '';
            Object.values(data.locations || {}).forEach(addLocationRow);
            if (!Object.keys(data.locations || {}).length) addLocationRow();
        } catch (error) {
            if (locationRows) locationRows.innerHTML = '';
            if (locationSettingsMessage) {
                locationSettingsMessage.textContent = error.message;
                locationSettingsMessage.className = 'text-sm text-red-300';
            }
        }
    }

    get('openLocationSettings')?.addEventListener('click', openLocationSettings);
    get('closeLocationSettings')?.addEventListener('click', closeLocationSettings);
    get('cancelLocationSettings')?.addEventListener('click', closeLocationSettings);
    get('addLocationFactorRow')?.addEventListener('click', () => addLocationRow());
    locationSettingsModal?.addEventListener('click', (event) => {
        if (event.target === locationSettingsModal) closeLocationSettings();
    });

    get('locationSettingsForm')?.addEventListener('submit', async (event) => {
        event.preventDefault();
        const saveButton = get('saveLocationSettings');
        const locations = [...(locationRows?.querySelectorAll('.grid') || [])].map((row) => ({
            city: row.querySelector('.location-city')?.value.trim(),
            neighborhood: row.querySelector('.location-neighborhood')?.value.trim(),
            factor: row.querySelector('.location-factor')?.value,
        })).filter((row) => row.city && row.neighborhood);

        saveButton.disabled = true;
        saveButton.textContent = 'در حال ذخیره...';
        try {
            const response = await fetch('/plugins/location/settings', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify({
                    default_factor: get('locationDefaultFactor').value,
                    locations
                })
            });
            const result = await response.json();
            if (!response.ok) {
                const validation = result.errors ? Object.values(result.errors).flat().join(' ') : '';
                throw new Error(validation || result.message || 'ذخیره ضرایب ناموفق بود.');
            }
            if (locationSettingsMessage) {
                locationSettingsMessage.textContent = result.message || 'ذخیره شد.';
                locationSettingsMessage.className = 'text-sm text-emerald-300';
            }
        } catch (error) {
            if (locationSettingsMessage) {
                locationSettingsMessage.textContent = error.message;
                locationSettingsMessage.className = 'text-sm text-red-300';
            }
        } finally {
            saveButton.disabled = false;
            saveButton.textContent = 'ذخیره ضرایب';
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
    
    calculateBtn?.addEventListener(
        'click',
        async (event) => {
            event.preventDefault();
            if (calculateBtn.disabled) return;
            clearResults();
            const data = getFormData();
            if (!validateForm(data)) {
                return;
            }
            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;
            const originalText =
                calculateBtn.textContent;
            calculateBtn.disabled = true;
            calculateBtn.textContent =
                'در حال محاسبه...';
            showChartMessage(
                'در حال بررسی خانه‌های مشابه...'
            );

            try {
                const response = await fetch(
                    calculateEndpoint,
                    {
                        method: 'POST',
                        headers: {
                            'Content-Type':
                                'application/json',
                            'Accept':
                                'application/json',
                            'X-CSRF-TOKEN':
                                csrfToken || ''
                        },
                        body: JSON.stringify(data)
                    }
                );
                const result = await response.json();
                if (!response.ok) {
                    let errorMessage =
                        result.message ||
                        'محاسبه قیمت انجام نشد.';
                    if (result.errors) {
                        errorMessage = Object.values(
                            result.errors
                        )
                            .flat()
                            .join(' ');
                    }
                    throw new Error(errorMessage);
                }
                if (result.success !== true) {
                    throw new Error(
                        result.message ||
                        'پاسخ سرور معتبر نیست.'
                    );
                }
                renderResults(result);
                console.log(
                    'Calculation result:',
                    result
                );

            } catch (error) {
                console.error(
                    'Calculation error:',
                    error
                );
                clearResults();
                showChartMessage(
                    error.message ||
                    'در دریافت اطلاعات خطایی رخ داد.',
                    true
                );

            } finally {

                calculateBtn.disabled = false;
                calculateBtn.textContent =
                    originalText;

            }

        }
    );

});


document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('pluginModal');
    const openButton = document.getElementById('add');
    const closeButton = document.getElementById('closePluginModal');
    const list = document.getElementById('pluginList');
    const message = document.getElementById('pluginMessage');

    if (!modal || !openButton || !closeButton || !list) {
        return;
    }

    async function loadPlugins() {
        list.textContent = 'در حال دریافت اطلاعات از سرور...';
        message.textContent = '';

        try {
            const response = await fetch('/plugins', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'دریافت پلاگین‌ها ناموفق بود.'
                );
            }

            list.replaceChildren();

            if (!Array.isArray(result.plugins) || result.plugins.length === 0) {
                list.textContent = 'هیچ پلاگینی ثبت نشده است.';
                return;
            }

            result.plugins.forEach(function (plugin) {

                const row = document.createElement('div');

                row.className =
                    'rounded-lg border border-border p-4';

                const title = document.createElement('h3');
                title.className = 'font-bold';
                title.textContent = plugin.name;

                const description = document.createElement('p');
                description.className = 'mt-1 text-sm text-gray-300';
                description.textContent = plugin.description;

                const module = document.createElement('p');
                module.className = 'mt-2 text-xs text-gray-400';
                module.textContent = 'ماژول: ' + plugin.module;

                const status = document.createElement('p');
                status.className = 'mt-2 text-xs';

                status.textContent = plugin.enabled
                    ? 'وضعیت: فعال'
                    : 'وضعیت: غیرفعال';

                row.append(title, description, module, status);
                list.appendChild(row);
            });

        } catch (error) {
            list.textContent = error.message;
            message.textContent = 'خطا در ارتباط با سرور';
        }
    }

    openButton.addEventListener('click', function () {
        modal.classList.remove('hidden');
        modal.classList.add('flex');

        loadPlugins();
    });

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });

});


// Custom Plugin Builder
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('customPluginForm');

    if (!form) return;

    const fieldsContainer = document.getElementById('customPluginFields');
    const addFieldButton = document.getElementById('addCustomPluginField');
    const message = document.getElementById('customPluginMessage');
    const saveButton = document.getElementById('saveCustomPlugin');
    const modal = document.getElementById('addPluginModal');

    let fieldCounter = 0;

    function showMessage(text, isError = false) {
        if (!message) return;

        message.textContent = text;
        message.classList.remove('hidden');

        message.classList.toggle('text-red-400', isError);
        message.classList.toggle('text-green-400', !isError);
    }

    function addField() {
        if (!fieldsContainer) return;

        fieldCounter++;

        const field = document.createElement('div');
        field.className =
            'rounded-lg border border-border bg-primary p-3 space-y-3';

        const heading = document.createElement('div');
        heading.className = 'flex items-center justify-between';

        const title = document.createElement('span');
        title.className = 'text-sm font-semibold';
        title.textContent = 'فیلد ' + fieldCounter;

        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'text-sm text-red-400';
        removeButton.textContent = 'حذف فیلد';

        removeButton.addEventListener('click', function () {
            field.remove();
        });

        heading.append(title, removeButton);

        const nameLabel = document.createElement('label');
        nameLabel.className = 'block text-sm';
        nameLabel.textContent = 'عنوان فیلد';

        const nameInput = document.createElement('input');
        nameInput.type = 'text';
        nameInput.name = `fields[${fieldCounter}][name]`;
        nameInput.required = true;
        nameInput.maxLength = 60;
        nameInput.placeholder = 'مثلاً مبلغ اجاره';
        nameInput.className =
            'w-full rounded-lg border border-border bg-secondary px-3 py-2 text-white';

        nameLabel.appendChild(nameInput);

        const typeLabel = document.createElement('label');
        typeLabel.className = 'block text-sm';
        typeLabel.textContent = 'نوع ورودی';

        const typeSelect = document.createElement('select');
        typeSelect.name = `fields[${fieldCounter}][type]`;
        typeSelect.required = true;
        typeSelect.className =
            'w-full rounded-lg border border-border bg-secondary px-3 py-2 text-white';

        const types = [
            ['number', 'عدد'],
            ['text', 'متن کوتاه'],
            ['textarea', 'متن بلند'],
            ['date', 'تاریخ'],
            ['select', 'فهرست انتخاب'],
            ['toggle', 'روشن / خاموش']
        ];

        types.forEach(([value, label]) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = label;
            typeSelect.appendChild(option);
        });

        typeLabel.appendChild(typeSelect);

        const requiredLabel = document.createElement('label');
        requiredLabel.className = 'flex items-center gap-2 text-sm';

        const requiredInput = document.createElement('input');
        requiredInput.type = 'checkbox';
        requiredInput.name = `fields[${fieldCounter}][required]`;
        requiredInput.value = '1';

        const requiredText = document.createElement('span');
        requiredText.textContent = 'این فیلد اجباری باشد';

        requiredLabel.append(requiredInput, requiredText);

        field.append(
            heading,
            nameLabel,
            typeLabel,
            requiredLabel
        );

        fieldsContainer.appendChild(field);
    }

    addFieldButton?.addEventListener('click', addField);

    // فرم حداقل یک ورودی عددی داشته باشد.
    if (fieldsContainer.children.length === 0) {
        addField();
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (!form.reportValidity()) return;

        const originalText = saveButton?.textContent;

        if (saveButton) {
            saveButton.disabled = true;
            saveButton.textContent = 'در حال ثبت...';
        }

        if (message) {
            message.classList.add('hidden');
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(form)
            });

            const result = await response.json();

            if (!response.ok || result.success !== true) {
                let errorMessage =
                    result.message || 'ثبت پلاگین انجام نشد.';

                if (result.errors) {
                    errorMessage = Object.values(result.errors)
                        .flat()
                        .join(' ');
                }

                throw new Error(errorMessage);
            }

            showMessage(
                result.message || 'پلاگین با موفقیت ساخته شد.'
            );

            form.reset();
            fieldsContainer.replaceChildren();
            fieldCounter = 0;
            addField();

            // پنجره پس از نمایش پیام موفقیت بسته می‌شود.
            setTimeout(function () {
                if (modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }

                message?.classList.add('hidden');
            }, 1200);

        } catch (error) {
            showMessage(
                error.message || 'خطا در ثبت پلاگین',
                true
            );
        } finally {
            if (saveButton) {
                saveButton.disabled = false;
                saveButton.textContent =
                    originalText || 'ثبت پلاگین';
            }
        }
    });
});
