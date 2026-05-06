<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Editor</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, Segoe UI, Arial, sans-serif;
            background: #f8fafc;
            color: #111827;
        }

        .editor-layout {
            max-width: 1180px;
            margin: 0 auto;
            padding: 26px 22px 32px;
        }

        .page-header {
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            margin: 0;
            font-size: 34px;
        }

        .page-header p {
            margin: 6px 0 0;
            color: #4b5563;
        }

        .form-card {
            background: #fff;
            border: 1px solid #d6dce6;
            border-radius: 8px;
            padding: 34px 44px 40px;
            box-shadow: 0 18px 36px rgba(15, 23, 42, .12);
            max-width: 900px;
            margin: 0 auto;
        }

        .form-card.template {
            background: #fff !important;
            background-image: none !important;
        }

        .form-header {
            margin-bottom: 26px;
            text-align: center;
            border-bottom: 1px solid #dbe2ec;
            padding-bottom: 14px;
        }

        .editor-top-tools {
            display: none;
            align-items: center;
            gap: 8px;
            justify-content: flex-end;
            margin: 0 0 12px;
        }

        .form-card h3 {
            margin: 0 0 6px;
            font-size: 28px;
            letter-spacing: -.3px;
            text-transform: uppercase;
            color: #0f172a;
        }

        .form-subtitle {
            margin: 0;
            color: #475569;
            font-size: 13px;
        }

        .header-save-state {
            display: none;
        }

        .header-save-state .save-state-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #475569;
            font-size: 13px;
            font-weight: 600;
        }

        .save-state-loader {
            width: 14px;
            height: 14px;
            border: 2px solid #cbd5e1;
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: spin-save-state .8s linear infinite;
        }

        @keyframes spin-save-state {
            to {
                transform: rotate(360deg);
            }
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 22px;
        }

        .field-group {
            margin: 0;
        }

        .field-group.full {
            grid-column: span 2;
            padding-top: 8px;
            border-top: 1px solid #dbe2ec;
        }

        .field-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: .35px;
        }

        .form-card input,
        .form-card textarea {
            width: 100%;
            border: 0;
            border-bottom: 1px solid #cbd5e1;
            border-radius: 0;
            padding: 8px 2px;
            font: inherit;
            font-size: 14px;
            background: transparent;
            transition: all .18s ease;
        }

        .form-card textarea {
            min-height: 78px;
            resize: vertical;
            line-height: 1.45;
        }

        .form-card input:focus,
        .form-card textarea:focus {
            border-color: #1d4ed8;
            outline: none;
            box-shadow: 0 1px 0 0 #1d4ed8;
        }

        .form-card button {
            width: auto;
            border: 0;
            border-radius: 999px;
            padding: 11px 24px;
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            margin-top: 24px;
            letter-spacing: .2px;
            transition: transform .15s ease, box-shadow .15s ease;
            box-shadow: 0 8px 18px rgba(30, 64, 175, .25);
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .form-card button:hover {
            transform: translateY(-1px);
            box-shadow: 0 12px 20px rgba(30, 64, 175, .3);
        }

        .form-card button:active {
            transform: translateY(0);
        }

        /* Desktop/tablet template-specific form look */
        @media (min-width: 761px) {
            .header-save-state {
                display: inline-flex;
                align-items: center;
                margin-right: 6px;
                flex-shrink: 0;
            }

            .form-card.template-1 {
                background: linear-gradient(90deg, #e8f3fb 0 28%, #ffffff 28% 100%) !important;
                border-color: #bfd9ef;
                font-family: "Helvetica Neue", Arial, sans-serif;
            }

            .form-card.template-1 .form-header {
                border-bottom-color: #bfd9ef;
            }

            .form-card.template-1 .field-group.full {
                border-top-color: #bfd9ef;
            }

            .form-card.template-1 .field-label {
                color: #0f4c75;
            }

            .form-card.template-1 input,
            .form-card.template-1 textarea {
                border-bottom-color: #93c5fd;
            }

            .form-card.template-2 {
                font-family: "Times New Roman", Georgia, serif;
            }

            .form-card.template-2 .field-label {
                color: #0f172a;
            }

            .form-card.template-3 {
                border-color: #d9d9d9;
                box-shadow: 0 10px 26px rgba(15, 23, 42, .08);
                font-family: Cambria, Georgia, serif;
            }

            .form-card.template-3 .form-header {
                border-bottom: 2px solid #b8b8b8;
            }

            .form-card.template-3 .field-group.full {
                border-top: 1px dashed #b8b8b8;
            }

            .form-card.template-3 .field-label {
                color: #1f2937;
                letter-spacing: .5px;
            }

            .form-card.template-3 input,
            .form-card.template-3 textarea {
                border-bottom-color: #9ca3af;
            }
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .6);
            display: none;
            align-items: stretch;
            justify-content: center;
            z-index: 1000;
            padding: 8px 0;
            box-sizing: border-box;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-content {
            position: relative;
            width: min(100vw, 1180px);
            flex: 1;
            max-width: 1180px;
            height: min(96vh, 900px);
            margin: 0 auto;
            background: #fff;
            border: 1px solid #dbe3ef;
            box-shadow: 0 26px 60px rgba(2, 6, 23, .35);
            overflow: hidden;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
        }

        .close-modal {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 999px;
            background: #6d72f6;
            color: #fff;
            font-size: 22px;
            cursor: pointer;
            z-index: 2;
        }

        .preview-frame {
            flex: 1;
            width: 100%;
            min-height: 0;
            border: 0;
            background: #fff;
            display: block;
        }

        .template-sidebar-overlay {
            position: fixed;
            inset: 0;
            /* background: rgba(15, 23, 42, .35); */
            display: none;
            /* z-index: 1010; */
        }

        .template-sidebar-overlay.show {
            display: block;
        }

        .template-sidebar-panel {
            position: absolute;
            top: var(--header-offset, 0px);
            left: 0;
            width: min(88vw, 360px);
            height: calc(100% - var(--header-offset, 0px));
            background: #fff;
            border-right: 1px solid #e2e8f0;
            box-shadow: 18px 0 40px rgba(15, 23, 42, .25);
            padding: 18px 16px;
            transform: translateX(-100%);
            transition: transform .25s ease;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .template-sidebar-overlay.show .template-sidebar-panel {
            transform: translateX(0);
        }

        .template-sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .template-sidebar-header h4 {
            margin: 0;
            color: #0f172a;
            font-size: 18px;
        }

        .template-sidebar-close {
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 999px;
            background: #e2e8f0;
            color: #0f172a;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .template-sidebar-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .template-sidebar-links>a {
            text-decoration: none;
            color: #1e293b;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-weight: 600;
            text-align: center;
            font-size: 13px;
        }

        .template-sidebar-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px 12px;
            overflow-y: auto;
            min-height: 0;
            flex: 1;
            padding-bottom: 12px;
        }

        .template-sidebar-card {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .template-sidebar-card.is-active {
            border-radius: 10px;
        }

        .template-thumb-wrap {
            position: relative;
            border-radius: 10px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid #dbe4ef;
        }

        .template-thumb-wrap img {
            display: block;
            width: 100%;
            height: 175px;
            object-fit: contain;
            background: #fff;
        }

        .template-thumb-button {
            border: 0;
            width: 100%;
            padding: 0;
            background: transparent;
            cursor: pointer;
            border-radius: 8px;
            overflow: hidden;
            display: block;
        }

        .template-selected-check {
            position: absolute;
            right: 6px;
            bottom: 6px;
            width: 22px;
            height: 22px;
            border-radius: 999px;
            background: #10b981;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            box-shadow: 0 2px 6px rgba(15, 23, 42, .2);
        }

        .template-sidebar-card.is-active .template-thumb-wrap {
            border-color: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, .2);
        }

        .template-sidebar-name {
            margin: 0;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.25;
            text-align: center;
        }

        .template-sidebar-meta {
            margin: 0;
            font-size: 10px;
            font-weight: 600;
            text-align: center;
            color: #64748b;
        }

        .template-sidebar-meta.premium {
            color: #7c3aed;
        }

        .template-sidebar-active-label {
            margin: 0;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            color: #047857;
        }

        .side-tools {
            position: fixed;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 8px;
            z-index: 30;
        }

        .side-tool {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #334155;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all .18s ease;
        }

        .side-tool:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        .side-tool.download {
            border: 0;
            color: #fff;
            background: #f59e0b;
        }

        .side-tool.download:hover {
            filter: brightness(1.05);
        }

        .side-tool svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        @media (max-width: 1300px) {
            .side-tools {
                display: none;
            }

            .editor-top-tools {
                display: flex;
            }
        }

        @media (max-width: 760px) {
            .side-tools {
                display: none;
            }

            .form-card {
                padding: 18px;
                border-radius: 14px;
                border: 1px solid #e5e7eb;
                box-shadow: 0 12px 32px rgba(15, 23, 42, .1);
                max-width: none;
            }

            .form-header {
                margin-bottom: 18px;
                text-align: left;
                border-bottom: 0;
                padding-bottom: 0;
            }

            .form-card h3 {
                font-size: 24px;
                text-transform: none;
            }

            .form-subtitle {
                color: #6b7280;
                font-size: 14px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .field-group.full {
                grid-column: auto;
                padding-top: 0;
                border-top: 0;
            }

            .field-label {
                font-size: 13px;
                margin-bottom: 6px;
                text-transform: none;
                letter-spacing: 0;
            }

            .editor-layout {
                padding: 20px 16px 28px;
            }

            .form-card input,
            .form-card textarea {
                border: 1px solid #d1d5db;
                border-radius: 10px;
                padding: 11px 12px;
                background: #f9fafb;
            }

            .form-card textarea {
                min-height: 96px;
            }

            .form-card input:focus,
            .form-card textarea:focus {
                background: #fff;
                outline: 3px solid rgba(29, 78, 216, .12);
                box-shadow: none;
            }

            .form-card button {
                width: 100%;
                border-radius: 10px;
                padding: 12px;
                margin-top: 8px;
            }
        }
    </style>
</head>

<body>
    <header id="appHeader" style="background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:10;">
        <div
            style="max-width:1180px;margin:0 auto;padding:14px 22px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:22px;">
                <a href="/" style="text-decoration:none;color:#1e3a8a;font-size:24px;font-weight:800;">ResumePro</a>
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

    <script>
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
</body>

</html>
