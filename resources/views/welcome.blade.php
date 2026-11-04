<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Rent Calculater') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-primary text-white">
    <section class="centre mx-auto mt-8 h-auto w-3/4 rounded-xl bg-secondary p-6 shadow-xl">
        <h6 class="Title mb-6 text-center text-2xl font-bold">
            تعیین رهن و اجاره
        </h6>
        <div class="centreDiv mx-auto flex w-full flex-col items-stretch justify-center gap-6 lg:flex-row">
            <div class="rightInput w-full space-y-4 lg:w-1/2">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label for="city" class="mb-2 block">
                            شهر<span class="text-accent">*</span>:
                        </label>

                        <select
                            id="city"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                            <option value="shiraz">شیراز</option>
                        </select>
                    </div>

                    <div>
                        <label for="neighborhood" class="mb-2 block">
                            محله<span class="text-accent">*</span>:
                        </label>

                        <select
                            id="neighborhood"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                            <option value="astaneh">آستانه</option>
                            <option value="abivardi">ابیوردی</option>
                            <option value="esahagh-beyg">اسحاق بیگ</option>
                            <option value="anjire">انجیره</option>
                            <option value="balakaft">بالاکفت</option>
                            <option value="shah">شاه داعی الله</option>
                            <option value="pasdaran">پاسداران</option>
                            <option value="poodenak">پودنک</option>
                            <option value="joomhoori">جمهوری</option>
                            <option value="javad">جوادیه</option>
                            <option value="dshah">درب شاهزاده</option>
                            <option value="masjed">درب مسجد</option>
                            <option value="isf">دروازده اصفهان</option>
                            <option value="sarebaq">سرباغ</option>
                            <option value="saredezak">سردزک</option>
                            <option value="sang">سنگ سیاه</option>
                            <option value="setad">ستاد</option>
                            <option value="namazi">نمازی</option>
                            <option value="est">شهرک استقلال</option>
                            <option value="hafez">گلدشت حافظ</option>
                            <option value="bahonar">شهید باهنر</option>
                            <option value="afif">عفیف آباد</option>
                            <option value="sattar">ستارخان</option>
                            <option value="farhang">فرهنگشهر</option>
                            <option value="qasr">قصرالدشت</option>
                            <option value="koshkak">کوشکک</option>
                            <option value="golestan">شهرک گلستان</option>
                            <option value="golshan">گلشن</option>
                            <option value="god">گودرعبان</option>
                            <option value="goyum">گویم</option>
                            <option value="labeab">لب آب</option>
                            <option value="meydan">میدان شاه</option>
                            <option value="maa">معالی آباد</option>
                            <option value="mollasadra">ملاصدرا</option>
                            <option value="mansourabad">منصورآباد</option>
                            <option value="nasrabad">نصرآباد</option>
                            <option value="vazirabad">وزیرآباد</option>
                        </select>
                    </div>

                    <div>
                        <label for="price" class="mb-2 block">
                            قیمت ملک<span class="text-accent">*</span>:
                        </label>

                        <input
                            id="price"
                            type="number"
                            min="1"
                            step="1"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                    </div>

                    <div>
                        <label for="propertyType" class="mb-2 block">
                            نوع خانه<span class="text-accent">*</span>:
                        </label>

                        <select
                            id="propertyType"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                            <option value="villa">ویلایی</option>
                            <option value="apartment">آپارتمانی</option>
                            <option value="mall">مجتمع تجاری</option>
                            <option value="dormitory">خوابگاه</option>
                        </select>
                    </div>

                    <div>
                        <label for="area" class="mb-2 block">
                            متراژ<span class="text-accent">*</span>:
                        </label>

                        <input
                            id="area"
                            type="number"
                            min="1"
                            max="10000"
                            value="300"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                    </div>

                    <!-- کاربری -->
                    <div>
                        <label for="usage" class="mb-2 block">
                            کاربری<span class="text-accent">*</span>:
                        </label>

                        <select
                            id="usage"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                            <option value="residential">مسکونی</option>
                            <option value="office">دفتر</option>
                            <option value="doc">مطب</option>
                            <option value="commercial">تجاری</option>
                        </select>
                    </div>

                    <!-- تعداد اتاق -->
                    <div>
                        <label for="rooms" class="mb-2 block">
                            تعداد اتاق:
                        </label>

                        <select
                            id="rooms"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                            <option value="3">سه</option>
                            <option value="2">دو</option>
                            <option value="1">یک</option>
                            <option value="0">سوئیت</option>
                        </select>
                    </div>

                    <!-- طبقه -->
                    <div>
                        <label for="floor" class="mb-2 block">
                            طبقه:
                        </label>

                        <input
                            id="floor"
                            type="number"
                            min="0"
                            max="200"
                            step="1"
                            class="w-full rounded-md border border-border bg-transparent p-2 text-white outline-none focus:ring-0 focus:border-border"
                        >
                    </div>

                </div>

                <div>
                    <label for="year" class="mb-2 block">
                        سال ساخت<span class="text-accent">*</span>:
                    </label>

                    <input
                        id="year"
                        type="range"
                        min="1300"
                        max="1405"
                        value="1310"
                        class="w-full accent-accent"
                    >

                    <span id="yearValue">۱۳۱۰</span>
                </div>

                <div>
                    <label class="mb-2 block">
                        دسترسی‌ها و امکانات:
                    </label>

                    <div class="grid grid-cols-4 gap-3">

                        <label>
                            <input type="checkbox" id="metro">
                            مترو
                        </label>

                        <label>
                            <input type="checkbox" id="school">
                            مدرسه
                        </label>

                        <label>
                            <input type="checkbox" id="malls">
                            مراکز خرید
                        </label>

                        <label>
                            <input type="checkbox" id="parking">
                            پارکینگ
                        </label>

                        <label>
                            <input type="checkbox" id="storage">
                            انباری
                        </label>

                        <label>
                            <input type="checkbox" id="elevator">
                            آسانسور
                        </label>

                        <label>
                            <input type="checkbox" id="hospital">
                            بیمارستان
                        </label>

                    </div>
                </div>

                <div class="mx-auto flex w-3/4 gap-4 pt-3">

                    <button
                        type="button"
                        class="btn-secondary flex-1"
                        id="add"
                    >
                        اضافه کردن
                    </button>

                    <button
                        type="button"
                        class="btn-primary flex-1"
                        id="calculate"
                    >
                        محاسبه
                    </button>
                </div>
            </div>
            <div class="hidden w-px shrink-0 bg-border lg:block"></div>
            <div class="leftInput w-full space-y-4 lg:w-1/2">

                <div>
                    <label for="fullRent" class="mb-2 block">
                        مبلغ رهن کامل:
                    </label>

                    <p>اعداد نمایش داده شده کاملا آزمایشی هستند!</p>

                    <input
                        id="fullRent"
                        type="text"
                        readonly
                        class="mt-6 w-full rounded-xl border border-border bg-transparent p-6 text-white outline-none focus:ring-0 focus:border-border"
                    >
                </div>

                <div>
                    <label class="mb-2 block">
                        مبلغ رهن و اجاره:
                    </label>
                    <div class="grid grid-cols-2 gap-6">
                        <input
                            id="estimatedDeposit"
                            type="text"
                            readonly
                            class="w-full rounded-xl border border-border bg-transparent p-6 text-white outline-none focus:ring-0 focus:border-border"
                        >
                        <input
                            id="estimatedRent"
                            type="text"
                            readonly
                            class="w-full rounded-xl border border-border bg-transparent p-6 text-white outline-none focus:ring-0 focus:border-border"
                        >
                    </div>
                </div>


                <section class="statics">
                    <label class="mb-2 block">
                        مقایسه با خانه‌های مشابه در محله:
                    </label>
                    <div
                        class="staticsBox mt-4 space-y-3"
                        id="staticsBox"
                    >
                        <p class="text-center text-gray-300">
                            برای مشاهده خانه‌های مشابه، ابتدا محاسبه را انجام دهید.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </section>
    @php
    $customPlugins = collect(
        app(\App\Core\PluginManager::class)->all()
    )->filter(fn ($plugin) =>
        ($plugin['custom'] ?? false) &&
        ($plugin['enabled'] ?? false)
    );
    @endphp

    @if ($customPlugins->isNotEmpty())
        <section class="mx-auto mt-8 mb-8 w-3/4 rounded-xl bg-secondary p-6 shadow-xl">
            <h2 class="mb-6 text-center text-2xl font-bold">
                پلاگین‌های اضافه‌شده
            </h2>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($customPlugins as $plugin)
                    <article
                        class="rounded-xl border border-border bg-primary/40 p-5"
                        data-custom-plugin="{{ $plugin['id'] }}"
                    >
                        <div class="flex items-center gap-3">
                            <span class="text-2xl">🧩</span>

                            <h3 class="font-bold">
                                {{ $plugin['title'] }}
                            </h3>
                        </div>

                        <p class="mt-3 text-sm text-gray-300">
                            {{ $plugin['description'] }}
                        </p>

                        <p class="mt-3 text-xs text-gray-400">
                            دسته‌بندی:
                            {{ $plugin['category'] ?? 'سایر' }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
    @include('AddModule')

</body>
</html>


