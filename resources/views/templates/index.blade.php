<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Resume Template</title>
</head>

<body style="font-family: Inter, Segoe UI, Arial, sans-serif; margin: 0; background: #f8fafc; color: #111827;">
    <header style="background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:10;">
        <div
            style="max-width:1180px;margin:0 auto;padding:14px 22px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:22px;">
                <a href="/" style="text-decoration:none;color:#1e3a8a;font-size:24px;font-weight:800;">ResumePro</a>
                <nav style="display:flex;gap:14px;flex-wrap:wrap;">
                    <a href="{{ route('templates') }}" style="text-decoration:none;color:#334155;">Templates</a>
                    <a href="{{ route('resume.edit') }}" style="text-decoration:none;color:#334155;">Builder</a>
                    <a href="{{ route('payments.index') }}" style="text-decoration:none;color:#334155;">Billing</a>
                </nav>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                @if (auth()->user()->is_premium)
                    <span
                        style="display:inline-block;background:#ede9fe;color:#6d28d9;padding:7px 12px;border-radius:999px;font-weight:700;">Premium</span>
                @else
                    <a href="{{ route('upgrade') }}" style="text-decoration:none;color:#4f46e5;">Upgrade</a>
                @endif
                <a href="{{ route('profile.edit') }}"
                    style="text-decoration:none;color:#334155;padding:8px 12px;border:1px solid #cbd5e1;border-radius:999px;">Profile</a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">@csrf
                    <button type="submit"
                        style="padding:9px 14px;border:0;border-radius:999px;background:#0f172a;color:#fff;font-weight:700;cursor:pointer;">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <div style="max-width: 1180px; margin: 0 auto; padding: 26px 22px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;">
            <div>
                <h1 style="margin: 0; font-size: 34px;">Template Gallery</h1>
                <p style="margin: 6px 0 0; color: #4b5563;">Switch templates instantly with your data preserved.</p>
            </div>
            <div>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.payments.index') }}"
                        style="margin-left: 10px; text-decoration: none; color: #7c3aed;">Admin Payments</a>
                    <a href="{{ route('admin.templates.index') }}"
                        style="margin-left: 10px; text-decoration: none; color: #7c3aed;">Admin Templates</a>
                @endif
            </div>
        </div>

        @if (session('success'))
            <p style="color: #166534;">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p style="color: #b91c1c;">{{ session('error') }}</p>
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:18px;margin-top:20px;">
            @foreach ($templates as $template)
                <div
                    style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:12px;box-shadow:0 10px 24px rgba(15,23,42,.08);">
                    {{-- <img src="{{ $template->preview_image_url }}" width="100%" style="height:190px;object-fit:cover;border-radius:10px;" alt="{{ $template->template_name }}"> --}}


                    @if ($loop->iteration == 1)
                        <img src="{{ asset('template/template1.png') }}" alt="Template 1"
                            style="width:100%; height:clamp(220px, 35vw, 300px); object-fit:contain; background:#f8fafc; border-radius:12px;">
                    @elseif($loop->iteration == 2)
                        <img src="{{ asset('template/template2.png') }}" alt="Template 2"
                            style="width:100%; height:clamp(220px, 35vw, 300px); object-fit:contain; background:#f8fafc; border-radius:12px;">
                    @elseif($loop->iteration == 3)
                        <img src="{{ asset('template/template3.png') }}" alt="Template 3"
                            style="width:100%; height:clamp(220px, 35vw, 300px); object-fit:contain; background:#f8fafc; border-radius:12px;">
                    @else
                        <img src="{{ asset('template/default.png') }}" alt="Default Template"
                            style="width:100%; height:clamp(220px, 35vw, 300px); object-fit:contain; background:#f8fafc; border-radius:12px;">
                    @endif




                    <h2 style="margin: 10px 0 4px; font-size: 22px;">{{ $template->template_name }}</h2>
                    @if ($template->is_premium)
                        <p style="margin:0 0 10px;color:#7c3aed;font-weight:600;">Premium Design</p>
                    @else
                        <p style="margin:0 0 10px;color:#64748b;font-weight:600;">Free Design</p>
                    @endif

                    @if ((int) $resume->template_id === (int) $template->id)
                        <p style="color:#0f766e;font-weight:700;margin:0 0 6px;">Active Template</p>
                        <a href="{{ route('resume.edit') }}" style="text-decoration:none;color:#2563eb;">Edit
                            Resume</a> |
                        <a href="{{ route('resume.preview') }}" target="_blank"
                            style="text-decoration:none;color:#2563eb;">Preview</a> |
                        <a href="{{ route('resume.download') }}" style="text-decoration:none;color:#2563eb;">Download
                            PDF</a>
                    @else
                        <button type="button" class="js-template-select"
                            data-template-url="{{ route('template.select', $template->id) }}"
                            style="border:0;padding:10px 14px;border-radius:10px;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;font-weight:700;cursor:pointer;">
                            Select Template
                        </button>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    <script>
        const csrfToken = '{{ csrf_token() }}';
        let templateSelectionInProgress = false;

        document.querySelectorAll('.js-template-select').forEach((button) => {
            button.addEventListener('click', async () => {
                if (templateSelectionInProgress) return;

                const submitUrl = button.dataset.templateUrl;
                if (!submitUrl) return;

                templateSelectionInProgress = true;
                button.disabled = true;
                button.textContent = 'Selecting...';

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
                    button.textContent = 'Select Template';
                    alert('Template select failed. Please try again.');
                }
            });
        });
    </script>
</body>

</html>
