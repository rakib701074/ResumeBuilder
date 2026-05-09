<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Editor</title>
    <link rel=stylesheet href="{{ asset('frontend/style.css') }}">

    <style>
/* =========================
   PREVIEW MODAL
========================= */

.modal-overlay {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(6px);
    display: none;
    justify-content: center;
    align-items: center;
    padding: 20px;
    z-index: 9999;
    overflow-y: auto;
}

.modal-overlay.show {
    display: flex;
}

.modal-content {
    width: 100%;
    max-width: 1100px;
    height: 92vh;
    background: #ffffff;
    border-radius: 24px;
    overflow: hidden;
    position: relative;
    box-shadow:
        0 20px 45px rgba(0,0,0,0.15),
        0 4px 12px rgba(0,0,0,0.08);

    display: flex;
    flex-direction: column;

    animation: modalFade .25s ease;
}

/* =========================
   HEADER
========================= */

.preview-header {
    padding: 18px 24px;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.preview-header h4 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
}

/* =========================
   CLOSE BUTTON
========================= */

.close-modal {
    position: absolute;
    top: 16px;
    right: 16px;

    width: 42px;
    height: 42px;

    border: 0;
    border-radius: 50%;

    background: #f1f5f9;
    color: #0f172a;

    font-size: 24px;
    cursor: pointer;

    transition: all .2s ease;
}

.close-modal:hover {
    background: #e2e8f0;
    transform: rotate(90deg);
}

/* =========================
   IFRAME
========================= */

.preview-frame {
    flex: 1;
    width: 100%;
    border: 0;
    background: #f8fafc;
}

/* =========================
   ANIMATION
========================= */

@keyframes modalFade {

    from {
        opacity: 0;
        transform: translateY(15px) scale(.98);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* =========================
   MOBILE
========================= */

@media (max-width: 768px) {

    .modal-overlay {
        padding: 0;
    }

    .modal-content {
        width: 100%;
        height: 100vh;
        max-width: 100%;
        border-radius: 0;
    }

    .preview-header {
        padding: 14px 18px;
    }

    .preview-header h4 {
        font-size: 17px;
    }

    .close-modal {
        width: 38px;
        height: 38px;
        top: 12px;
        right: 12px;
    }
}



    </style>

</head>

<body>
    <header id="appHeader" style="background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:10;">
        <div
            style="max-width:1180px;margin:0 auto;padding:14px 22px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:22px;">
                <a href="/"
                    style="text-decoration:none;color:#1e3a8a;font-size:24px;font-weight:800;">ResumePro</a>
            </div>

            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                <button type="button" class="js-open-template-sidebar"
                    style="padding:9px 14px;border:0;border-radius:999px;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;font-weight:700;cursor:pointer;">
                    template
                </button>

                <div class="header-save-state">
                    <div class="save-state-wrap" data-test-id="saved-state" id="headerSaveState">
                        <span class="save-state-loader" id="headerSaveLoader" style="display:none;"></span>
                        <span id="headerSaveText">(Saved)</span>
                    </div>
                </div>

                <a href="{{ route('resume.download') }}"
                    style="text-decoration:none;color:#fff;padding:9px 14px;border-radius:999px;background:linear-gradient(135deg,#2563eb,#7c3aed);font-weight:700;">Download
                    PDF</a>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit"
                        style="padding:9px 14px;border:0;border-radius:999px;background:#0f172a;color:#fff;font-weight:700;cursor:pointer;">Logout</button>
                </form>
            </div>
        </div>
    </header>



    <div class="editor-layout">


        <div class="editor-top-tools" aria-label="Resume quick actions">
            <button type="button" class="side-tool js-open-preview" title="Preview" aria-label="Open preview">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
            <a href="{{ route('resume.download') }}" class="side-tool download" title="Download PDF">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3v11"></path>
                    <path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path>
                    <path d="M4 20h16"></path>
                </svg>
            </a>
        </div>

        <aside class="form-card template" data-active-template="">

            @if (session('success'))
                <p style="color: #166534; max-width: 980px; text-align:center; margin: 10px auto 0; padding: 0 16px;">
                    {{ session('success') }}</p>
            @endif
            <form method="POST" action="{{ route('resume.update') }}" id="resumeUpdateForm">
                @csrf
                <div class="form-header">
                    <div>
                        <h3>Edit / Add Data</h3>
                        <p class="form-subtitle">Fill your details and keep your resume always up to date.</p>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="field-group">
                        <label class="field-label" for="full_name">Full Name</label>
                        <input id="full_name" type="text" name="full_name"
                            value="{{ old('full_name', $resume->full_name) }}" placeholder="Your Name">
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="job_title">Job Title</label>
                        <input id="job_title" type="text" name="job_title"
                            value="{{ old('job_title', $resume->job_title) }}"
                            placeholder="The role you are applying for">
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $resume->email) }}"
                            placeholder="Email">
                    </div>

                    <div class="field-group">
                        <label class="field-label" for="phone">Phone</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $resume->phone) }}"
                            placeholder="Phone">
                    </div>

                    <div class="field-group full">
                        <label class="field-label" for="address">Address</label>
                        <input id="address" type="text" name="address"
                            value="{{ old('address', $resume->address) }}" placeholder="Location">
                    </div>

                    <div class="field-group full">
                        <label class="field-label" for="summary">Summary</label>
                        <textarea id="summary" name="summary" placeholder="Write a short professional summary">{{ old('summary', $resume->summary) }}</textarea>
                    </div>

                    <div class="field-group full">
                        <label class="field-label" for="experience">Experience</label>
                        <textarea id="experience" name="experience" placeholder="Experience (one per line)">{{ old('experience', $resume->experience) }}</textarea>
                    </div>

                    <div class="field-group full">
                        <label class="field-label" for="skills">Skills</label>
                        <textarea id="skills" name="skills" placeholder="Skills">{{ old('skills', $resume->skills) }}</textarea>
                    </div>

                    <div class="field-group full">
                        <label class="field-label" for="education">Training / Courses</label>
                        <textarea id="education" name="education" placeholder="Training / Courses">{{ old('education', $resume->education) }}</textarea>
                    </div>
                </div>

                <div class="field-group full" style="margin-top:8px;">
                    <button type="submit"
                        style="padding:12px 22px;border:0;border-radius:999px;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;font-weight:700;cursor:pointer;font-size:15px;">Save
                        changes</button>
                </div>

            </form>
        </aside>
    </div>

    <div class="side-tools" aria-label="Resume quick actions">
        <button type="button" class="side-tool js-open-preview" title="Preview" aria-label="Open preview">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        </button>
        <a href="{{ route('resume.download') }}" class="side-tool download" title="Download PDF">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 3v11"></path>
                <path d="m7.5 10.5 4.5 4.5 4.5-4.5"></path>
                <path d="M4 20h16"></path>
            </svg>
        </a>
    </div>

    <div class="modal-overlay" id="resumePreviewModal" role="dialog" aria-modal="true">
        <div class="modal-content">

            <div class="preview-header">
                <h4>Resume Prevkiew</h4>

            </div>


            <button type="button" class="close-modal" id="closePreviewModal" aria-label="Close preview">×</button>
            <iframe class="preview-frame" id="resumePreviewFrame" data-preview-url="{{ route('resume.preview') }}"
                src="{{ route('resume.preview') }}?embed=1" title="Resume Preview"></iframe>
        </div>
    </div>

    <div class="template-sidebar-overlay" id="templateSidebarModal" role="dialog" aria-modal="true"
        aria-label="Template sidebar">
        <div class="template-sidebar-panel">
            <div class="template-sidebar-header">
                <h4>Choose Template</h4>
                <button type="button" class="template-sidebar-close" id="closeTemplateSidebar"
                    aria-label="Close template sidebar">×</button>
            </div>

            <div class="template-sidebar-grid">
                @foreach ($templates as $template)
                    @php
                        $isActive = (int) $resume->template_id === (int) $template->id;
                    @endphp
                    <div class="template-sidebar-card {{ $isActive ? 'is-active' : '' }}"
                        data-template-style="{{ $loop->iteration }}">
                        @if ($isActive)
                            <div class="template-thumb-wrap">
                                <span class="template-selected-check" title="Active template"
                                    aria-hidden="true">✓</span>
                                @if ($loop->iteration == 1)
                                    <img src="{{ asset('template/template1.png') }}"
                                        alt="{{ $template->template_name }}">
                                @elseif($loop->iteration == 2)
                                    <img src="{{ asset('template/template2.png') }}"
                                        alt="{{ $template->template_name }}">
                                @elseif($loop->iteration == 3)
                                    <img src="{{ asset('template/template3.png') }}"
                                        alt="{{ $template->template_name }}">
                                @else
                                    <img src="{{ asset('template/default.png') }}"
                                        alt="{{ $template->template_name }}">
                                @endif
                            </div>
                        @else
                            <button type="button" class="template-thumb-button js-template-select-trigger"
                                data-template-url="{{ route('template.select', $template->id) }}">
                                <div class="template-thumb-wrap">
                                    @if ($loop->iteration == 1)
                                        <img src="{{ asset('template/template1.png') }}"
                                            alt="{{ $template->template_name }}">
                                    @elseif($loop->iteration == 2)
                                        <img src="{{ asset('template/template2.png') }}"
                                            alt="{{ $template->template_name }}">
                                    @elseif($loop->iteration == 3)
                                        <img src="{{ asset('template/template3.png') }}"
                                            alt="{{ $template->template_name }}">
                                    @else
                                        <img src="{{ asset('template/default.png') }}"
                                            alt="{{ $template->template_name }}">
                                    @endif
                                </div>
                            </button>
                        @endif
                        <p class="template-sidebar-name">{{ $template->template_name }}</p>
                        @if ($template->is_premium)
                            <p class="template-sidebar-meta premium">Premium</p>
                        @else
                            <p class="template-sidebar-meta">Free</p>
                        @endif
                        @if ($isActive)
                            <p class="template-sidebar-active-label">Active</p>
                        @endif
                    </div>
                @endforeach
            </div>


            <footer style="margin-top:auto;padding-top:12px;background:#fff;border-top:1px solid #e2e8f0;">
                <button type="button" id="continueEditingButton"
                    style="width:100%;background:#10b981;color:#fff;border:0;border-radius:8px;padding:12px 16px;font-size:18px;font-weight:700;cursor:pointer;">
                    Continue Editing
                </button>
            </footer>



        </div>
    </div>


    {{-- <script>
        const openPreviewButtons = document.querySelectorAll('.js-open-preview');
        const closePreviewButton = document.getElementById('closePreviewModal');
        const previewModal = document.getElementById('resumePreviewModal');
        const resumePreviewFrame = document.getElementById('resumePreviewFrame');
        const openTemplateSidebarButtons = document.querySelectorAll('.js-open-template-sidebar');
        const closeTemplateSidebarButton = document.getElementById('closeTemplateSidebar');
        const continueEditingButton = document.getElementById('continueEditingButton');
        const templateSidebarModal = document.getElementById('templateSidebarModal');
        const appHeader = document.getElementById('appHeader');
        const formCard = document.querySelector('.form-card');
        const resumeUpdateForm = document.getElementById('resumeUpdateForm');
        const headerSaveText = document.getElementById('headerSaveText');
        const headerSaveLoader = document.getElementById('headerSaveLoader');
        const isDesktopOrTablet = window.matchMedia('(min-width: 761px)').matches;
        let autoSaveTimer = null;

        const setHeaderSaveState = (state) => {
            if (!isDesktopOrTablet || !headerSaveText || !headerSaveLoader) return;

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

        const autoSaveForm = async () => {
            if (!isDesktopOrTablet || !resumeUpdateForm) return;

            setHeaderSaveState('loading');
            try {
                const response = await fetch(resumeUpdateForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: new FormData(resumeUpdateForm),
                });

                if (!response.ok) {
                    throw new Error('Auto save failed');
                }

                setHeaderSaveState('saved');
            } catch (error) {
                setHeaderSaveState('error');
            }
        };

        const queueAutoSave = () => {
            if (!isDesktopOrTablet || !resumeUpdateForm) return;
            setHeaderSaveState('loading');
            window.clearTimeout(autoSaveTimer);
            autoSaveTimer = window.setTimeout(() => {
                autoSaveForm();
            }, 700);
        };

        if (isDesktopOrTablet && resumeUpdateForm) {
            resumeUpdateForm.querySelectorAll('input, textarea').forEach((field) => {
                field.addEventListener('input', queueAutoSave);
                field.addEventListener('change', queueAutoSave);
            });
        }

        const syncPageScrollLock = () => {
            const isAnyModalOpen =
                (previewModal && previewModal.classList.contains('show')) ||
                (templateSidebarModal && templateSidebarModal.classList.contains('show'));
            document.body.style.overflow = isAnyModalOpen ? 'hidden' : '';
        };

        if (appHeader) {
            const syncHeaderOffset = () => {
                document.documentElement.style.setProperty('--header-offset', `${appHeader.offsetHeight}px`);
            };

            syncHeaderOffset();
            window.addEventListener('resize', syncHeaderOffset);
        }

        const syncFormTemplateFromActiveCard = () => {
            if (!formCard) return;
            formCard.classList.remove('template-1', 'template-2', 'template-3');
            const activeTemplateCard = document.querySelector('.template-sidebar-card.is-active');
            const templateStyle = activeTemplateCard?.dataset.templateStyle || '';
            if (templateStyle && ['1', '2', '3'].includes(templateStyle)) {
                formCard.classList.add(`template-${templateStyle}`);
                formCard.dataset.activeTemplate = templateStyle;
            } else {
                formCard.dataset.activeTemplate = '';
            }
        };
        syncFormTemplateFromActiveCard();

        if (openPreviewButtons.length && closePreviewButton && previewModal) {
            openPreviewButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    if (resumePreviewFrame) {
                        const basePreviewUrl = resumePreviewFrame.dataset.previewUrl ||
                            "{{ route('resume.preview') }}";
                        const activeTemplate = formCard?.dataset.activeTemplate || '1';
                        const previewUrl = new URL(basePreviewUrl, window.location.href);
                        previewUrl.searchParams.set('embed', '1');
                        previewUrl.searchParams.set('template', activeTemplate);
                        previewUrl.searchParams.set('ts', String(Date.now()));
                        resumePreviewFrame.src = previewUrl.toString();
                    }
                    previewModal.classList.add('show');
                    syncPageScrollLock();
                });
            });

            closePreviewButton.addEventListener('click', () => {
                previewModal.classList.remove('show');
                syncPageScrollLock();
            });
        }

        if (openTemplateSidebarButtons.length && closeTemplateSidebarButton && templateSidebarModal) {
            openTemplateSidebarButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    templateSidebarModal.classList.toggle('show');
                    syncPageScrollLock();
                });
            });

            closeTemplateSidebarButton.addEventListener('click', () => {
                templateSidebarModal.classList.remove('show');
                syncPageScrollLock();
            });

            if (continueEditingButton) {
                continueEditingButton.addEventListener('click', () => {
                    templateSidebarModal.classList.remove('show');
                    syncPageScrollLock();
                });
            }

            templateSidebarModal.addEventListener('click', (event) => {
                if (event.target === templateSidebarModal) {
                    templateSidebarModal.classList.remove('show');
                    syncPageScrollLock();
                }
            });
        }

        const csrfToken = '{{ csrf_token() }}';
        let templateSelectionInProgress = false;
        document.querySelectorAll('.js-template-select-trigger').forEach((button) => {
            button.addEventListener('click', async () => {
                if (templateSelectionInProgress) {
                    return;
                }

                const submitUrl = button.dataset.templateUrl;
                if (!submitUrl) {
                    return;
                }

                templateSelectionInProgress = true;
                button.disabled = true;
                setHeaderSaveState('loading');

                try {
                    const response = await fetch(submitUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({}),
                    });

                    const data = await response.json().catch(() => ({}));
                    const nextUrl = data.redirect_url || '{{ route('resume.edit') }}';
                    window.location.href = nextUrl;
                } catch (error) {
                    templateSelectionInProgress = false;
                    button.disabled = false;
                    setHeaderSaveState('error');
                    alert('Template select failed. Please try again.');
                }
            });
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                if (templateSidebarModal && templateSidebarModal.classList.contains('show')) {
                    templateSidebarModal.classList.remove('show');
                }
                if (previewModal && previewModal.classList.contains('show')) {
                    previewModal.classList.remove('show');
                }
                syncPageScrollLock();
            }
        });
    </script> 
     --}}



    <script>
        window.appConfig = {
            csrfToken: "{{ csrf_token() }}",
            previewUrl: "{{ route('resume.preview') }}",
            editUrl: "{{ route('resume.edit') }}"
        };
    </script>

    <script src="{{ asset('frontend/script.js') }}"></script>

</body>

</html>
