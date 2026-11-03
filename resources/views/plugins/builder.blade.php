<div class="space-y-5">

    <div>
        <label for="customPluginName" class="mb-2 block text-sm">
            نام پلاگین
        </label>

        <input
            id="customPluginName"
            name="name"
            type="text"
            maxlength="100"
            required
            placeholder="مثلاً مدیریت وظایف"
            class="w-full rounded-lg border border-border bg-primary px-3 py-2 text-white"
        >
    </div>

    <div>
        <label for="customPluginDescription" class="mb-2 block text-sm">
            توضیحات
        </label>

        <textarea
            id="customPluginDescription"
            name="description"
            rows="2"
            maxlength="500"
            placeholder="توضیح کوتاهی درباره پلاگین بنویسید"
            class="w-full rounded-lg border border-border bg-primary px-3 py-2 text-white"
        ></textarea>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>
            <label for="customPluginCategory" class="mb-2 block text-sm">
                دسته‌بندی
            </label>

            <select
                id="customPluginCategory"
                name="category"
                required
                class="w-full rounded-lg border border-border bg-primary px-3 py-2 text-white"
            >
                <option value="utility">ابزارها</option>
                <option value="management">مدیریت</option>
                <option value="analytics">تحلیل و گزارش</option>
                <option value="communication">ارتباطات</option>
                <option value="interface">رابط کاربری</option>
                <option value="other">سایر</option>
            </select>
        </div>

        <div>
            <label for="customPluginKind" class="mb-2 block text-sm">
                نوع پلاگین
            </label>

            <select
                id="customPluginKind"
                name="kind"
                required
                class="w-full rounded-lg border border-border bg-primary px-3 py-2 text-white"
            >
                <option value="tool">ابزار</option>
                <option value="page">صفحه</option>
                <option value="report">گزارش</option>
                <option value="automation">خودکارسازی</option>
                <option value="integration">اتصال به سرویس</option>
            </select>
        </div>

    </div>

    <div>
        <label for="customPluginIcon" class="mb-2 block text-sm">
            نام آیکون
        </label>

        <input
            id="customPluginIcon"
            name="icon"
            type="text"
            maxlength="50"
            value="puzzle"
            placeholder="مثلاً clipboard-list"
            class="w-full rounded-lg border border-border bg-primary px-3 py-2 text-white"
        >

        <p class="mt-1 text-xs text-gray-400">
            فعلاً نام آیکون ذخیره می‌شود؛ نمایش آن به پشتیبانی رابط کاربری وابسته است.
        </p>
    </div>

    <div>
        <div class="mb-3 flex items-center justify-between gap-3">
            <h3 class="font-semibold">فیلدهای پلاگین</h3>

            <button
                type="button"
                id="addCustomPluginField"
                class="btn-secondary px-3 py-2 text-sm"
            >
                + افزودن فیلد
            </button>
        </div>

        <div id="customPluginFields" class="space-y-2"></div>

        <p class="mt-2 text-xs text-gray-400">
            فیلدها مشخصات موردنیاز پلاگین را تعریف می‌کنند.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div>
            <label for="customPluginTrigger" class="mb-2 block text-sm">
                نحوه اجرا
            </label>

            <select
                id="customPluginTrigger"
                name="trigger"
                class="w-full rounded-lg border border-border bg-primary px-3 py-2 text-white"
            >
                <option value="manual">اجرای دستی</option>
                <option value="event">بر اساس رویداد</option>
                <option value="schedule">زمان‌بندی‌شده</option>
            </select>
        </div>

        <div>
            <label for="customPluginVisibility" class="mb-2 block text-sm">
                سطح دسترسی
            </label>

            <select
                id="customPluginVisibility"
                name="visibility"
                class="w-full rounded-lg border border-border bg-primary px-3 py-2 text-white"
            >
                <option value="all">همه کاربران</option>
                <option value="admin">فقط مدیر</option>
                <option value="selected">کاربران انتخاب‌شده</option>
            </select>
        </div>

    </div>

    <p
        id="customPluginMessage"
        class="hidden rounded-lg p-3 text-sm"
        role="status"
        aria-live="polite"
    ></p>

    <div class="flex flex-wrap justify-end gap-2 border-t border-border pt-4">

        <button
            type="button"
            id="cancelCustomPlugin"
            class="btn-secondary px-4 py-2"
        >
            انصراف
        </button>

        <button
            type="submit"
            id="saveCustomPlugin"
            class="btn-primary px-5 py-2"
        >
            ثبت پلاگین
        </button>

    </div>

</div>