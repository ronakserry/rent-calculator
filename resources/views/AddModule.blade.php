@php
    $installedPlugins = app(\App\Core\PluginManager::class)->all();
@endphp

<div id="pluginManagerModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true" aria-labelledby="pluginManagerTitle">
    <section class="w-full max-w-2xl rounded-2xl border border-border bg-secondary p-5 shadow-2xl sm:p-7">
        <header class="mb-6 flex items-center justify-between gap-4">
            <div>
                <h2 id="pluginManagerTitle" class="text-xl font-bold">مدیریت پلاگین‌ها</h2>
                <p class="mt-1 text-sm text-gray-300">افزودن و مدیریت پلاگین‌های برنامه</p>
            </div>
            <button type="button" id="closePluginManager" class="rounded-lg px-3 py-2 text-xl text-gray-300 hover:bg-white/10" aria-label="بستن">&times;</button>
        </header>

        <div class="mb-5 flex justify-end">
            <button type="button" id="openAddPluginModal" class="btn-primary px-4 py-2">+ افزودن پلاگین</button>
        </div>

        <div id="pluginList" class="max-h-[55vh] space-y-3 overflow-y-auto">
            @forelse ($installedPlugins as $plugin)
                <article class="rounded-xl border border-border bg-primary/40 p-4" data-plugin-card="{{ $plugin['name'] }}">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="font-semibold">
                                @switch($plugin['name'])
                                    @case('rental-calculator') ماشین حساب اجاره @break
                                    @case('location') ضرایب مکانی @break
                                    @default {{ $plugin['name'] }}
                                @endswitch
                            </h3>
                            <p class="mt-1 text-xs text-gray-300" dir="ltr">{{ $plugin['name'] }}</p>
                        </div>
                        <span data-plugin-status class="rounded-full px-3 py-1 text-xs {{ $plugin['enabled'] ? 'bg-emerald-500/15 text-emerald-300' : 'bg-gray-500/20 text-gray-300' }}">
                            {{ $plugin['enabled'] ? 'فعال' : 'غیرفعال' }}
                        </span>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-gray-300">دستورها: {{ implode('، ', $plugin['commands']) ?: 'بدون دستور' }}</p>
                        <div class="flex flex-wrap gap-2">
                            @if ($plugin['name'] === 'location')
                                <button type="button" class="btn-secondary px-4 py-2 text-sm" id="openLocationSettings">تنظیم ضرایب</button>
                            @endif
                            <button type="button" class="btn-secondary px-4 py-2 text-sm" data-plugin-toggle="{{ $plugin['name'] }}" data-enabled="{{ $plugin['enabled'] ? '1' : '0' }}">
                                {{ $plugin['enabled'] ? 'غیرفعال کردن' : 'فعال کردن' }}
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <p class="rounded-xl border border-dashed border-border p-6 text-center text-gray-300">هنوز پلاگینی در هسته برنامه ثبت نشده است.</p>
            @endforelse
        </div>
        <p id="pluginManagerMessage" class="mt-3 hidden text-sm" role="status"></p>
        <footer class="mt-6 flex justify-end"><button type="button" id="closePluginManagerFooter" class="btn-primary px-6">بستن</button></footer>
    </section>
</div>

<div id="addPluginModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/80 p-4" role="dialog" aria-modal="true" aria-labelledby="addPluginTitle">
    <section class="w-full max-w-lg rounded-2xl border border-border bg-secondary p-5 shadow-2xl">
        <header class="mb-5 flex items-center justify-between gap-3">
            <h2 id="addPluginTitle" class="text-lg font-bold">افزودن پلاگین</h2>
            <button type="button" id="closeAddPluginModal" class="rounded-lg px-3 py-2 text-xl text-gray-300" aria-label="بستن">&times;</button>
        </header>
        <div class="rounded-xl border border-border bg-primary/40 p-4">
            <h3 class="font-semibold">پلاگین ضرایب مکانی</h3>
            <p class="mt-2 text-sm text-gray-300">این پلاگین اکنون در هسته ثبت شده است و از فهرست پلاگین‌ها می‌توانید آن را فعال یا غیرفعال کنید.</p>
            <p class="mt-2 text-xs text-gray-400">برای اعمال ضریب، شهر و محله را در تنظیمات پلاگین ثبت کنید. ضریب پیش‌فرض در صورت نبودن تطبیق استفاده می‌شود.</p>
        </div>
        <footer class="mt-6 flex justify-end"><button type="button" id="closeAddPluginFooter" class="btn-primary px-5">بستن</button></footer>
    </section>
</div>

<div id="locationSettingsModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/80 p-4" role="dialog" aria-modal="true" aria-labelledby="locationSettingsTitle">
    <section class="w-full max-w-2xl rounded-2xl border border-border bg-secondary p-5 shadow-2xl">
        <header class="mb-5 flex items-center justify-between gap-3">
            <div>
                <h2 id="locationSettingsTitle" class="text-lg font-bold">تنظیم ضرایب مکانی</h2>
                <p class="mt-1 text-xs text-gray-300">ضریب ۱ بدون تغییر قیمت است؛ بیشتر از ۱ افزایش و کمتر از ۱ کاهش ایجاد می‌کند.</p>
            </div>
            <button type="button" id="closeLocationSettings" class="rounded-lg px-3 py-2 text-xl text-gray-300" aria-label="بستن">&times;</button>
        </header>
        <form id="locationSettingsForm" class="space-y-4">
            <label class="block text-sm">ضریب پیش‌فرض
                <input id="locationDefaultFactor" type="number" min="0.1" max="5" step="0.01" value="1" required class="mt-1 w-full rounded-lg border border-border bg-primary px-3 py-2 text-white">
            </label>
            <div class="flex items-center justify-between gap-3">
                <h3 class="font-semibold">ضرایب شهر و محله</h3>
                <button type="button" id="addLocationFactorRow" class="btn-secondary px-3 py-2 text-sm">+ افزودن محله</button>
            </div>
            <div id="locationFactorRows" class="max-h-[42vh] space-y-2 overflow-y-auto"></div>
            <p id="locationSettingsMessage" class="hidden text-sm" role="status"></p>
            <footer class="flex justify-end gap-2">
                <button type="button" id="cancelLocationSettings" class="btn-secondary px-4 py-2">انصراف</button>
                <button type="submit" id="saveLocationSettings" class="btn-primary px-5 py-2">ذخیره ضرایب</button>
            </footer>
        </form>
    </section>
</div>
