
document.addEventListener('DOMContentLoaded', () => {

    const openPreviewButtons = document.querySelectorAll('.js-open-preview');
    const closePreviewButton = document.getElementById('closePreviewModal');

    const previewModal = document.getElementById('resumePreviewModal');
    const resumePreviewFrame = document.getElementById('resumePreviewFrame');

    const openTemplateSidebarButtons = document.querySelectorAll('.js-open-template-sidebar');

    const closeTemplateSidebarButton =
        document.getElementById('closeTemplateSidebar');

    const continueEditingButton =
        document.getElementById('continueEditingButton');

    const templateSidebarModal =
        document.getElementById('templateSidebarModal');

    const appHeader = document.getElementById('appHeader');

    const formCard = document.querySelector('.form-card');

    const resumeUpdateForm =
        document.getElementById('resumeUpdateForm');

    const headerSaveText =
        document.getElementById('headerSaveText');

    const headerSaveLoader =
        document.getElementById('headerSaveLoader');

    const isDesktopOrTablet =
        window.matchMedia('(min-width: 761px)').matches;

    const csrfToken = window.appConfig?.csrfToken || '';

    let autoSaveTimer = null;

    let templateSelectionInProgress = false;

    // ===============================
    // SAVE STATE
    // ===============================

    const setHeaderSaveState = (state) => {

        if (!isDesktopOrTablet) return;

        if (!headerSaveText || !headerSaveLoader) return;

        if (state === 'loading') {

            headerSaveLoader.style.display = 'inline-block';

            headerSaveText.textContent = '(Saving...)';

            return;
        }

        headerSaveLoader.style.display = 'none';

        if (state === 'saved') {

            headerSaveText.textContent = '(Saved)';

        } else if (state === 'error') {

            headerSaveText.textContent = '(Save failed)';
        }
    };

    // ===============================
    // AUTO SAVE
    // ===============================

    const autoSaveForm = async () => {

        if (!isDesktopOrTablet || !resumeUpdateForm) return;

        setHeaderSaveState('loading');

        try {

            const response = await fetch(
                resumeUpdateForm.action,
                {
                    method: 'POST',

                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },

                    body: new FormData(resumeUpdateForm),
                }
            );

            if (!response.ok) {
                throw new Error('Auto save failed');
            }

            setHeaderSaveState('saved');

        } catch (error) {

            console.error(error);

            setHeaderSaveState('error');
        }
    };

    const queueAutoSave = () => {

        if (!isDesktopOrTablet || !resumeUpdateForm) return;

        setHeaderSaveState('loading');

        clearTimeout(autoSaveTimer);

        autoSaveTimer = setTimeout(() => {

            autoSaveForm();

        }, 700);
    };

    if (isDesktopOrTablet && resumeUpdateForm) {

        resumeUpdateForm
            .querySelectorAll('input, textarea')
            .forEach((field) => {

                field.addEventListener('input', queueAutoSave);

                field.addEventListener('change', queueAutoSave);
            });
    }

    // ===============================
    // BODY SCROLL LOCK
    // ===============================

    const syncPageScrollLock = () => {

        const isAnyModalOpen =

            (previewModal &&
                previewModal.classList.contains('show'))

            ||

            (templateSidebarModal &&
                templateSidebarModal.classList.contains('show'));

        document.body.style.overflow =
            isAnyModalOpen ? 'hidden' : '';
    };

    const isAnyModalOpen =
    (previewModal && previewModal.classList.contains('show')) ||
    (templateSidebarModal && templateSidebarModal.classList.contains('show'));




    // ===============================
    // HEADER HEIGHT
    // ===============================

    if (appHeader) {

        const syncHeaderOffset = () => {

            document.documentElement.style.setProperty(
                '--header-offset',
                `${appHeader.offsetHeight}px`
            );
        };

        syncHeaderOffset();

        window.addEventListener(
            'resize',
            syncHeaderOffset
        );
    }

    // ===============================
    // TEMPLATE STYLE
    // ===============================

    const syncFormTemplateFromActiveCard = () => {

        if (!formCard) return;

        formCard.classList.remove(
            'template-1',
            'template-2',
            'template-3'
        );

        const activeTemplateCard =
            document.querySelector(
                '.template-sidebar-card.is-active'
            );

        const templateStyle =
            activeTemplateCard?.dataset.templateStyle || '';

        if (
            templateStyle &&
            ['1', '2', '3'].includes(templateStyle)
        ) {

            formCard.classList.add(
                `template-${templateStyle}`
            );

            formCard.dataset.activeTemplate =
                templateStyle;

        } else {

            formCard.dataset.activeTemplate = '';
        }
    };

    syncFormTemplateFromActiveCard();

    // ===============================
    // PREVIEW MODAL
    // ===============================

    if (
        openPreviewButtons.length &&
        closePreviewButton &&
        previewModal
    ) {

        openPreviewButtons.forEach((button) => {

            button.addEventListener('click', () => {

                if (resumePreviewFrame) {

                    const basePreviewUrl =

                        resumePreviewFrame.dataset.previewUrl ||

                        window.appConfig?.previewUrl ||

                        '';

                    const activeTemplate =
                        formCard?.dataset.activeTemplate || '1';

                    const previewUrl =
                        new URL(basePreviewUrl, window.location.href);

                    previewUrl.searchParams.set(
                        'embed',
                        '1'
                    );

                    previewUrl.searchParams.set(
                        'template',
                        activeTemplate
                    );

                    previewUrl.searchParams.set(
                        'ts',
                        String(Date.now())
                    );

                    resumePreviewFrame.src =
                        previewUrl.toString();
                }

                previewModal.classList.add('show');

                syncPageScrollLock();
            });
        });

        closePreviewButton.addEventListener(
            'click',
            () => {

                previewModal.classList.remove('show');

                syncPageScrollLock();
            }
        );
    }

    // ===============================
    // TEMPLATE SIDEBAR
    // ===============================

    if (
        openTemplateSidebarButtons.length &&
        closeTemplateSidebarButton &&
        templateSidebarModal
    ) {

        openTemplateSidebarButtons.forEach((button) => {

            button.addEventListener('click', () => {

                templateSidebarModal.classList.toggle('show');

                syncPageScrollLock();
            });
        });

        closeTemplateSidebarButton.addEventListener(
            'click',
            () => {

                templateSidebarModal.classList.remove('show');

                syncPageScrollLock();
            }
        );

        if (continueEditingButton) {

            continueEditingButton.addEventListener(
                'click',
                () => {

                    templateSidebarModal.classList.remove('show');

                    syncPageScrollLock();
                }
            );
        }

        templateSidebarModal.addEventListener(
            'click',
            (event) => {

                if (event.target === templateSidebarModal) {

                    templateSidebarModal.classList.remove('show');

                    syncPageScrollLock();
                }
            }
        );
    }

    // ===============================
    // TEMPLATE SELECT
    // ===============================

    document
        .querySelectorAll('.js-template-select-trigger')
        .forEach((button) => {

            button.addEventListener(
                'click',
                async () => {

                    if (templateSelectionInProgress) {
                        return;
                    }

                    const submitUrl =
                        button.dataset.templateUrl;

                    if (!submitUrl) {
                        return;
                    }

                    templateSelectionInProgress = true;

                    button.disabled = true;

                    setHeaderSaveState('loading');

                    try {

                        const response = await fetch(
                            submitUrl,
                            {
                                method: 'POST',

                                headers: {
                                    'Content-Type':
                                        'application/json',

                                    'X-CSRF-TOKEN':
                                        csrfToken,

                                    'X-Requested-With':
                                        'XMLHttpRequest',

                                    'Accept':
                                        'application/json',
                                },

                                body: JSON.stringify({}),
                            }
                        );

                        const data =
                            await response
                                .json()
                                .catch(() => ({}));

                        const nextUrl =

                            data.redirect_url ||

                            window.appConfig?.editUrl ||

                            '/';

                        window.location.href = nextUrl;

                    } catch (error) {

                        console.error(error);

                        templateSelectionInProgress = false;

                        button.disabled = false;

                        setHeaderSaveState('error');

                        alert(
                            'Template select failed. Please try again.'
                        );
                    }
                }
            );
        });

    // ===============================
    // ESC KEY CLOSE
    // ===============================


    

    document.addEventListener(
        'keydown',
        (event) => {

            if (event.key === 'Escape') {

                if (
                    templateSidebarModal &&
                    templateSidebarModal.classList.contains('show')
                ) {
                    templateSidebarModal.classList.remove('show');
                }

                if (
                    previewModal &&
                    previewModal.classList.contains('show')
                ) {
                    previewModal.classList.remove('show');
                }

                syncPageScrollLock();
            }
        }
    );
});

