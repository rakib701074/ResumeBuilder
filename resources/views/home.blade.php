<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Resume Builder</title>
</head>

<body style="font-family: Arial, sans-serif; margin: 0; background: #f8fafc; color: #0f172a;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 24px;">
        <header style="height: 78px; display: flex; justify-content: space-between; align-items: center;">
            <div style="display: flex; align-items: center; gap: 26px;">
                <a href="/"
                    style="text-decoration: none; color: #0f172a; font-size: 24px; font-weight: 700;">Enhancv</a>
                <nav style="display: flex; gap: 16px;">
                    <a href="#" style="text-decoration: none; color: #334155;">Resume</a>
                    <a href="#" style="text-decoration: none; color: #334155;">Cover Letter</a>
                    <a href="#" style="text-decoration: none; color: #334155;">Blog</a>
                    <a href="#" style="text-decoration: none; color: #334155;">Pricing</a>
                </nav>
            </div>

            <div style="display: flex; align-items: center; gap: 10px;">
                @auth
                    <a href="{{ route('templates') }}"
                        style="text-decoration: none; color: #334155; padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit"
                            style="padding: 10px 16px; border: 0; border-radius: 8px; background: #16a34a; color: #fff; font-weight: 700; cursor: pointer;">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" target="_top"
                        style="text-decoration: none; color: #0f172a; padding: 9px 14px; border: 1px solid #cbd5e1; border-radius: 8px;">Sign
                        in</a>
                    <a href="{{ route('register') }}" target="_top"
                        style="text-decoration: none; color: #fff; padding: 10px 16px; border-radius: 8px; background: #16a34a; font-weight: 700;">Get
                        Started</a>
                @endauth
            </div>
        </header>

        <main
            style="display: grid; grid-template-columns: 1.1fr .9fr; align-items: center; gap: 30px; min-height: calc(100vh - 78px);">
            <section>
                <h1 style="font-size: 62px; line-height: 1.1; margin: 0 0 18px;">
                    Land more interviews with<br>
                    Enhancv's <span style="color: #2563eb;">Resume Builder</span>
                </h1>
                <p style="font-size: 20px; color: #475569; margin: 0 0 28px;">
                    ATS Check, AI Writer, and One-Click Job Tailoring make your resume stand out to recruiters.
                </p>

                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="{{ auth()->check() ? route('templates') : route('register') }}"
                        style="text-decoration: none; background: #22c55e; color: #fff; padding: 14px 22px; border-radius: 10px; font-weight: 700;">Build
                        Your Resume</a>
                    <a href="{{ auth()->check() ? route('templates') : route('login') }}"
                        style="text-decoration: none; background: #fff; color: #0f172a; border: 1px solid #cbd5e1; padding: 14px 22px; border-radius: 10px; font-weight: 700;">Get
                        Your Resume Score</a>
                </div>

                <div style="margin-top: 22px; color: #475569; font-size: 15px;">
                    ⭐⭐⭐⭐⭐ &nbsp; 5,183 Reviews &nbsp;&nbsp;|&nbsp;&nbsp; 28,452 users landed interviews last month
                </div>
            </section>

            <section style="position: relative;">
                <div
                    style="background: linear-gradient(135deg, #dbeafe 0%, #e9d5ff 100%); border-radius: 28px; height: 540px; position: relative; overflow: hidden;">
                    <div
                        style="position: absolute; right: 36px; top: 48px; width: 340px; background: #fff; border-radius: 16px; padding: 18px; box-shadow: 0 18px 38px rgba(30,41,59,.18);">
                        <h3 style="margin: 0 0 8px;">ATS Check</h3>
                        <p style="margin: 0 0 14px; color: #64748b;">Your resume is optimized for modern hiring systems.
                        </p>
                        <div
                            style="height: 300px; border: 1px solid #e2e8f0; border-radius: 10px; background: repeating-linear-gradient(to bottom, #f8fafc, #f8fafc 14px, #e2e8f0 14px, #e2e8f0 15px);">
                        </div>
                    </div>
                </div>
            </section>
        </main>
{{-- 
        <section style="padding: 10px 0 40px;">
            <h2 style="margin: 0 0 6px; font-size: 34px;">Resume Templates</h2>
            <p style="margin: 0 0 18px; color: #64748b;">Pick a template and start building instantly.</p>

            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px;">
                @forelse($templates as $template)
                    <div
                        style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 12px; box-shadow: 0 8px 20px rgba(15,23,42,.06);">
                        <img src="{{ asset($template->preview_image) }}" alt="{{ $template->template_name }}"
                            style="width: 100%; height: 170px; object-fit: cover; border-radius: 10px;">
                        <h3 style="margin: 10px 0 6px; font-size: 18px;">{{ $template->template_name }}</h3>
                        @if ($template->is_premium)
                            <p style="margin: 0 0 10px; color: #7c3aed; font-size: 13px;">Premium Design</p>
                        @endif

                        @auth
                            @if ($resume && (int) $resume->template_id === (int) $template->id)
                                <p style="margin: 0 0 8px; color: #0f766e; font-weight: 700;" <img
                                    src="{{ asset($template->preview_image) }}" alt="{{ $template->template_name }}"
                                    style="width:100%;height:170px;object-fit:cover;border-radius:12px;">
                        </div>
                    @empty
                        <div
                            style="background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; color: #64748b;">
                            Templates will appear here after seeding.
                        </div>
                    @endforelse


                </div>
           
            
            
            </section>


        </div> --}}

    </body>

    </html>
