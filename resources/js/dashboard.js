const page = document.documentElement;

let translations = {};

try {
    translations = JSON.parse(page.dataset.translations ?? "{}");
} catch (error) {
    translations = {};
}

const readPreference = (key, fallback) => {
    try {
        return localStorage.getItem(key) ?? fallback;
    } catch (error) {
        return fallback;
    }
};

const savePreference = (key, value) => {
    try {
        localStorage.setItem(key, value);
    } catch (error) {
        // The current page still responds when browser storage is disabled.
    }
};

const translationFor = (locale, key) => translations[locale]?.[key] ?? key;

const updateLanguage = (locale) => {
    if (!translations[locale]) {
        return;
    }

    page.lang = locale;
    savePreference("microledger.locale", locale);

    document.querySelectorAll("[data-i18n]").forEach((element) => {
        element.textContent = translationFor(locale, element.dataset.i18n);
    });

    document.querySelectorAll("[data-i18n-placeholder]").forEach((element) => {
        element.placeholder = translationFor(
            locale,
            element.dataset.i18nPlaceholder,
        );
    });

    document.querySelectorAll("[data-i18n-aria-label]").forEach((element) => {
        element.setAttribute(
            "aria-label",
            translationFor(locale, element.dataset.i18nAriaLabel),
        );
    });

    document.querySelectorAll("[data-i18n-title]").forEach((element) => {
        element.title = translationFor(locale, element.dataset.i18nTitle);
    });

    document.querySelectorAll("[data-i18n-tooltip]").forEach((element) => {
        element.dataset.tooltip = translationFor(
            locale,
            element.dataset.i18nTooltip,
        );
    });

    document.querySelectorAll("[data-locale]").forEach((button) => {
        const isSelected = button.dataset.locale === locale;
        button.classList.toggle("is-selected", isSelected);
        button.setAttribute("aria-pressed", String(isSelected));
    });

    const title = document.querySelector("[data-i18n-title]");
    if (title?.tagName === "TITLE") {
        document.title = `${translationFor(locale, title.dataset.i18nTitle)} · ${translationFor(locale, "brand")}`;
    }

    document.querySelectorAll("[data-dashboard-date]").forEach((element) => {
        const date = new Date(`${element.dataset.dashboardDate}T12:00:00`);
        element.textContent = new Intl.DateTimeFormat(
            locale === "bn" ? "bn-BD" : "en-US",
            {
                day: "numeric",
                month: "short",
                year: "numeric",
            },
        ).format(date);
    });
};

const updateTheme = (theme) => {
    const isDark = theme === "dark";

    page.classList.toggle("dark", isDark);
    document
        .querySelector('meta[name="color-scheme"]')
        ?.setAttribute("content", isDark ? "dark" : "light");
    savePreference("microledger.theme", isDark ? "dark" : "light");

    document.querySelectorAll("[data-theme-icon]").forEach((icon) => {
        icon.classList.toggle(
            "hidden",
            icon.dataset.themeIcon !== (isDark ? "light" : "dark"),
        );
    });

    const themeToggle = document.querySelector("[data-theme-toggle]");
    if (themeToggle) {
        const labelKey = isDark
            ? "switch_theme_to_light"
            : "switch_theme_to_dark";
        const label = translationFor(page.lang, labelKey);
        themeToggle.setAttribute("aria-label", label);
        themeToggle.setAttribute("aria-pressed", String(isDark));
        themeToggle.title = label;
        themeToggle.dataset.i18nAriaLabel = labelKey;
        themeToggle.dataset.i18nTitle = labelKey;
    }
};

const updateSidebar = (collapsed) => {
    page.classList.toggle("sidebar-collapsed", collapsed);

    const sidebarToggle = document.querySelector("[data-sidebar-toggle]");
    if (sidebarToggle) {
        const labelKey = collapsed ? "expand_sidebar" : "collapse_sidebar";
        const label = translationFor(page.lang, labelKey);
        sidebarToggle.setAttribute("aria-expanded", String(!collapsed));
        sidebarToggle.setAttribute("aria-label", label);
        sidebarToggle.title = label;
        sidebarToggle.dataset.i18nAriaLabel = labelKey;
        sidebarToggle.dataset.i18nTitle = labelKey;

        const icon = sidebarToggle.querySelector("[data-sidebar-toggle-icon]");
        if (icon) {
            icon.textContent = collapsed ? "»" : "«";
        }
    }
};

const savedLocale = readPreference("microledger.locale", page.lang);
updateLanguage(
    translations[savedLocale]
        ? savedLocale
        : translations[page.lang]
          ? page.lang
          : "bn",
);
updateTheme(
    readPreference(
        "microledger.theme",
        page.classList.contains("dark") ? "dark" : "light",
    ),
);
updateSidebar(
    readPreference("microledger.sidebar-collapsed", "false") === "true",
);

document.querySelectorAll("[data-locale]").forEach((button) => {
    button.addEventListener("click", () =>
        updateLanguage(button.dataset.locale),
    );
});

document.querySelector("[data-theme-toggle]")?.addEventListener("click", () => {
    updateTheme(page.classList.contains("dark") ? "light" : "dark");
});

document
    .querySelector("[data-sidebar-toggle]")
    ?.addEventListener("click", () => {
        const collapsed = !page.classList.contains("sidebar-collapsed");
        savePreference("microledger.sidebar-collapsed", String(collapsed));
        updateSidebar(collapsed);
    });

document.querySelectorAll("[data-dismiss-alert]").forEach((button) => {
    button.addEventListener("click", () =>
        button.closest('[role="status"]')?.remove(),
    );
});

const memberSearchForm = document.querySelector("[data-member-search-form]");

if (memberSearchForm) {
    const memberSearchInput = memberSearchForm.querySelector(
        "[data-member-search-input]",
    );
    const memberSearchSpinner = memberSearchForm.querySelector(
        "[data-member-search-spinner]",
    );
    const memberStatusFilter = memberSearchForm.querySelector(
        "[data-member-status-filter]",
    );
    const memberTableLoading = document.querySelector(
        "[data-member-table-loading]",
    );
    const memberSearchFocusKey = "microledger.member-search-focus";
    let searchDebounce;

    try {
        if (window.sessionStorage.getItem(memberSearchFocusKey) === "true") {
            window.sessionStorage.removeItem(memberSearchFocusKey);
            memberSearchInput?.focus({ preventScroll: true });
            memberSearchInput?.setSelectionRange(
                memberSearchInput.value.length,
                memberSearchInput.value.length,
            );
        }
    } catch (error) {
        // Search still works when browser storage is unavailable.
    }

    const showMemberSearchLoading = () => {
        memberSearchSpinner?.classList.remove("hidden");
        memberSearchInput?.setAttribute("aria-busy", "true");
        memberTableLoading?.classList.replace("hidden", "grid");
    };

    memberSearchInput?.addEventListener("input", () => {
        window.clearTimeout(searchDebounce);
        searchDebounce = window.setTimeout(() => {
            showMemberSearchLoading();
            memberSearchForm.requestSubmit();
        }, 1000);
    });

    memberStatusFilter?.addEventListener("change", () => {
        window.clearTimeout(searchDebounce);
        showMemberSearchLoading();
        memberSearchForm.requestSubmit();
    });

    memberSearchForm.addEventListener("submit", () => {
        window.clearTimeout(searchDebounce);
        showMemberSearchLoading();

        try {
            window.sessionStorage.setItem(memberSearchFocusKey, "true");
        } catch (error) {
            // Search still works when browser storage is unavailable.
        }
    });
}

const confirmationDialog = document.querySelector("[data-confirmation-dialog]");

if (confirmationDialog) {
    const confirmationMessage = confirmationDialog.querySelector(
        "[data-confirmation-message]",
    );
    const cancelButton = confirmationDialog.querySelector(
        "[data-confirmation-cancel]",
    );
    const acceptButton = confirmationDialog.querySelector(
        "[data-confirmation-accept]",
    );
    let pendingForm = null;

    document.querySelectorAll("[data-confirmation-form]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            if (form.dataset.confirmed === "true") {
                delete form.dataset.confirmed;
                return;
            }

            event.preventDefault();
            pendingForm = form;

            const message = translationFor(
                page.lang,
                form.dataset.confirmationMessageKey,
            ).replace(":name", form.dataset.memberName ?? "");

            confirmationMessage.textContent = message;
            confirmationDialog.showModal();
            cancelButton.focus();
        });
    });

    cancelButton.addEventListener("click", () => confirmationDialog.close());
    confirmationDialog.addEventListener("close", () => {
        pendingForm = null;
    });
    acceptButton.addEventListener("click", () => {
        if (!pendingForm) {
            return;
        }

        const form = pendingForm;
        pendingForm = null;
        form.dataset.confirmed = "true";
        confirmationDialog.close();
        form.requestSubmit();
    });
}

const clearValidationError = (field) => {
    if (field.getAttribute("aria-invalid") !== "true") {
        return;
    }

    const errorId = field.getAttribute("aria-describedby");
    if (errorId) {
        document.getElementById(errorId)?.remove();
        field.removeAttribute("aria-describedby");
    }

    field.setAttribute("aria-invalid", "false");
    field.classList.remove(
        "border-red-500",
        "focus:border-red-500",
        "focus:ring-red-500/15",
        "dark:border-red-500",
    );
    field.classList.add(
        "border-slate-200",
        "focus:border-teal-600",
        "focus:ring-teal-600/15",
        "dark:border-slate-700",
    );
};

document.querySelectorAll('form [aria-invalid="true"]').forEach((field) => {
    field.addEventListener("input", () => clearValidationError(field));
    field.addEventListener("change", () => clearValidationError(field));
});
