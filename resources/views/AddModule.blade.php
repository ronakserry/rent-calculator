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
                                    @case('shiraz-location') ضرایب مکانی شیراز @break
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
                        <button type="button" class="btn-secondary px-4 py-2 text-sm" data-plugin-toggle="{{ $plugin['name'] }}" data-enabled="{{ $plugin['enabled'] ? '1' : '0' }}">
                            {{ $plugin['enabled'] ? 'غیرفعال کردن' : 'فعال کردن' }}
                        </button>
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
            <h3 class="font-semibold">پلاگین ضرایب مکانی شیراز</h3>
            <p class="mt-2 text-sm text-gray-300">این پلاگین هنوز در پروژه پیاده‌سازی نشده و پس از آماده شدن، از این بخش قابل نصب خواهد بود.</p>
            <span class="mt-3 inline-block rounded-full bg-amber-500/15 px-3 py-1 text-xs text-amber-300">به‌زودی</span>
        </div>
        <p class="mt-4 text-xs text-gray-400">برای اضافه شدن پلاگین جدید، ابتدا باید کلاس پلاگین و دستورهای آن در پروژه توسعه داده شوند.</p>
        <footer class="mt-6 flex justify-end"><button type="button" id="closeAddPluginFooter" class="btn-primary px-5">متوجه شدم</button></footer>
    </section>
</div>
