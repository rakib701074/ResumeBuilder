{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name ?: 'Resume' }}</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; color: #111827;">
    <div style="max-width: 960px; margin: 0 auto; display: grid; grid-template-columns: 260px 1fr; min-height: calc(100vh - 48px); box-shadow: 0 4px 24px rgba(15, 23, 42, 0.12);">
        <aside style="background: #111827; color: #f9fafb; padding: 24px;">
            <h2 style="margin-top: 0;">{{ $resume->full_name ?: 'Your Name' }}</h2>
            <p>{{ $resume->job_title ?: 'Job Title' }}</p>
            <hr style="border-color: #374151;">
            <p><strong>Email:</strong><br>{{ $resume->email ?: '-' }}</p>
            <p><strong>Phone:</strong><br>{{ $resume->phone ?: '-' }}</p>
            <p><strong>Address:</strong><br>{{ $resume->address ?: '-' }}</p>
            <h3>Skills</h3>
            <p>{{ $resume->skills ?: 'No skills added yet.' }}</p>
        </aside>
        <main style="padding: 24px;">
            <h2 style="color: #7c3aed;">Creative Profile</h2>
            <p>{{ $resume->summary ?: 'No summary added yet.' }}</p>

            <h3>Experience</h3>
            <p>{!! nl2br(e($resume->experience ?: 'No experience added yet.')) !!}</p>

            <h3>Education</h3>
            <p>{!! nl2br(e($resume->education ?: 'No education added yet.')) !!}</p>
        </main>
    </div>
</body>
</html> --}}









<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name ?: 'Resume' }}</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --teal-sidebar: #426b69;
            --text-main: #333333;
            --accent-blue: #5da9a4;
            --border-light: #cccccc;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-main);
            background-color: #f3f4f6;
        }

        .resume-wrapper {
            max-width: 900px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: 320px 1fr;
            min-height: 1100px;
            background: #ffffff;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.1);
        }

        /* Sidebar Styling */
        aside {
            background: var(--teal-sidebar);
            color: #ffffff;
            padding: 40px 30px;
        }

        aside h3 {
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.5);
            padding-bottom: 8px;
            margin-top: 40px;
        }

        .sidebar-content {
            font-size: 13px;
            line-height: 1.6;
            margin-top: 15px;
        }

        .skill-item {
            margin-bottom: 15px;
        }

        .skill-title {
            font-weight: bold;
            display: block;
            font-size: 14px;
        }

        /* Main Content Styling */
        main {
            padding: 40px;
        }

        header h1 {
            font-size: 42px;
            font-weight: 500;
            margin: 0;
            color: #333;
        }

        .job-tagline {
            color: var(--accent-blue);
            font-size: 16px;
            margin: 8px 0 20px 0;
            font-weight: 500;
        }

        .contact-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 13px;
            color: #555;
            margin-bottom: 40px;
        }

        .contact-info i {
            color: var(--accent-blue);
            margin-right: 5px;
        }

        h2 {
            font-size: 18px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-top: 30px;
            margin-bottom: 10px;
        }

        .section-divider {
            height: 4px;
            background-color: var(--border-light);
            border: none;
            margin-bottom: 20px;
        }

        .content-body {
            font-size: 14px;
            line-height: 1.6;
            color: #444;
        }

        @media print {
            body { background: none; }
            .resume-wrapper { margin: 0; box-shadow: none; width: 100%; }
        }

        body.embed-preview {
            background-color: #ffffff;
        }

        body.embed-preview .resume-wrapper {
            margin: 0 auto;
            max-width: 100%;
            min-height: auto;
            box-shadow: none;
        }

        body.embed-preview aside {
            padding: 32px 22px;
        }

        body.embed-preview main {
            padding: 28px 24px;
        }
    </style>
</head>
<body @class(['embed-preview' => (bool) ($embed ?? false)])>
    <div class="resume-wrapper">
        <!-- Sidebar -->
        <aside>
            <div style="height: 120px;"></div> <!-- Spacer to align with main content header -->

            <h3>Skills</h3>
            <div class="sidebar-content">
                <!-- If skills are stored as a string, display them; if you later make them a list, you can loop here -->
                <div class="skill-item">
                    <span class="section-text">{{ $resume->skills ?: 'No skills added yet.' }}</span>
                </div>
            </div>

            <h3>Interests</h3>
            <div class="sidebar-content">
                <p>Add interests or additional categories here to match the design.</p>
            </div>
        </aside>

        <!-- Main Content -->
        <main>
            <header>
                <h1>{{ $resume->full_name ?: 'Your Name' }}</h1>
                <p class="job-tagline">{{ $resume->job_title ?: 'Professional Title' }}</p>

                <div class="contact-info">
                    @if($resume->phone)
                        <span><i class="fa-solid fa-phone"></i> {{ $resume->phone }}</span>
                    @endif
                    @if($resume->email)
                        <span><i class="fa-solid fa-envelope"></i> {{ $resume->email }}</span>
                    @endif
                    @if($resume->address)
                        <span><i class="fa-solid fa-location-dot"></i> {{ $resume->address }}</span>
                    @endif
                </div>
            </header>

            <section>
                <h2>Summary</h2>
                <hr class="section-divider">
                <div class="content-body">
                    {{ $resume->summary ?: 'No summary added yet.' }}
                </div>
            </section>

            <section>
                <h2>Experience</h2>
                <hr class="section-divider">
                <div class="content-body">
                    {!! nl2br(e($resume->experience ?: 'No experience added yet.')) !!}
                </div>
            </section>

            <section>
                <h2>Education</h2>
                <hr class="section-divider">
                <div class="content-body">
                    {!! nl2br(e($resume->education ?: 'No education added yet.')) !!}
                </div>
            </section>
        </main>
    </div>
</body>
</html>
