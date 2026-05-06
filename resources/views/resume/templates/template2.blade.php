{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name ?: 'Resume' }}</title>
</head>
<body style="font-family: Georgia, serif; margin: 0; padding: 0; color: #111827;">
    <div style="max-width: 900px; margin: 0 auto; padding: 30px;">
        <h1 style="margin-bottom: 4px;">{{ $resume->full_name ?: 'Your Name' }}</h1>
        <p style="margin-top: 0; font-size: 18px;">{{ $resume->job_title ?: 'Job Title' }}</p>
        <hr>

        <p><strong>Email:</strong> {{ $resume->email ?: '-' }}</p>
        <p><strong>Phone:</strong> {{ $resume->phone ?: '-' }}</p>
        <p><strong>Address:</strong> {{ $resume->address ?: '-' }}</p>

        <h2>Professional Summary</h2>
        <p>{{ $resume->summary ?: 'No summary added yet.' }}</p>

        <h2>Work Experience</h2>
        <p>{!! nl2br(e($resume->experience ?: 'No experience added yet.')) !!}</p>

        <h2>Education</h2>
        <p>{!! nl2br(e($resume->education ?: 'No education added yet.')) !!}</p>

        <h2>Skills</h2>
        <p>{{ $resume->skills ?: 'No skills added yet.' }}</p>
    </div>
</body>
</html> --}}




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name ?: 'Resume' }}</title>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-pink: #e91e63;
            --text-dark: #111827;
            --text-gray: #4b5563;
            --border-black: #000000;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            color: var(--text-dark);
        }

        .resume-page {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 1.7fr 1.3fr; /* Professional split layout */
            gap: 40px;
            position: relative;
        }

        /* Header spans both columns */
        header {
            grid-column: span 2;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #eee;
            padding-bottom: 25px;
        }

        .header-info h1 {
            font-size: 38px;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
        }

        .header-info h2 {
            font-size: 18px;
            color: var(--primary-pink);
            margin: 5px 0 15px 0;
            font-weight: 600;
        }

        .contact-bar {
            display: flex;
            gap: 15px;
            font-size: 13px;
            color: var(--text-gray);
        }

        .contact-bar i {
            color: var(--primary-pink);
            margin-right: 4px;
        }

        /* Section Headings */
        h3 {
            font-size: 16px;
            text-transform: uppercase;
            border-bottom: 2px solid var(--border-black);
            padding-bottom: 4px;
            margin: 30px 0 15px 0;
            letter-spacing: 1px;
        }

        /* Content Styling */
        .content-group {
            margin-bottom: 20px;
        }

        .content-title {
            font-weight: 700;
            font-size: 15px;
            display: block;
        }

        .content-subtitle {
            color: var(--primary-pink);
            font-weight: 600;
            font-size: 14px;
        }

        .section-text {
            font-size: 13.5px;
            line-height: 1.6;
            color: var(--text-gray);
        }

        /* Right Column Icons */
        .sidebar-item {
            margin-bottom: 15px;
        }

        .icon-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .icon-label i {
            color: var(--primary-pink);
            font-size: 14px;
        }

        @media print {
            body { background: none; }
            .resume-page { margin: 0; box-shadow: none; width: 100%; }
        }

        body.embed-preview {
            background-color: #ffffff;
        }

        body.embed-preview .resume-page {
            margin: 0 auto;
            max-width: 100%;
            padding: 28px 20px;
            box-shadow: none;
        }
    </style>
</head>
<body @class(['embed-preview' => (bool) ($embed ?? false)])>

    <div class="resume-page">
        <header>
            <div class="header-info">
                <h1>{{ $resume->full_name ?: 'Your Name' }}</h1>
                <h2>{{ $resume->job_title ?: 'Professional Title' }}</h2>

                <div class="contact-bar">
                    @if($resume->email)
                        <span><i class="fa-solid fa-envelope"></i> {{ $resume->email }}</span>
                    @endif
                    @if($resume->phone)
                        <span><i class="fa-solid fa-phone"></i> {{ $resume->phone }}</span>
                    @endif
                    @if($resume->address)
                        <span><i class="fa-solid fa-location-dot"></i> {{ $resume->address }}</span>
                    @endif
                </div>
            </div>
            <!-- Dynamic profile image slot based on tem4.png -->
            <div style="width: 120px; height: 120px; border-radius: 50%; background: #eee; overflow: hidden;">
                <img src="https://via.placeholder.com/120" alt="Profile" style="width:100%; height:100%; object-fit:cover;">
            </div>
        </header>

        <!-- Left Column: Primary Content -->
        <div class="main-column">
            <section>
                <h3>Objective</h3>
                <p class="section-text">{{ $resume->summary ?: 'No summary added yet.' }}</p>
            </section>

            <section>
                <h3>Work Experience</h3>
                <div class="section-text">
                    {!! nl2br(e($resume->experience ?: 'No experience added yet.')) !!}
                </div>
            </section>

            <section>
                <h3>Education</h3>
                <div class="section-text">
                    {!! nl2br(e($resume->education ?: 'No education added yet.')) !!}
                </div>
            </section>
        </div>

        <!-- Right Column: Skills & Strengths -->
        <div class="sidebar-column">
            <section>
                <h3>Skills</h3>
                <p class="section-text">{{ $resume->skills ?: 'No skills added yet.' }}</p>
            </section>

            <section>
                <h3>Strengths</h3>
                <div class="sidebar-item">
                    <div class="icon-label"><i class="fa-solid fa-bolt"></i> Adaptability</div>
                    <p class="section-text">Quickly adjusting to new environments and tech stacks.</p>
                </div>
                <div class="sidebar-item">
                    <div class="icon-label"><i class="fa-solid fa-comments"></i> Communication</div>
                    <p class="section-text">Clear professional interaction across teams.</p>
                </div>
            </section>

            <section>
                <h3>Languages</h3>
                <div class="section-text">
                    <strong>English</strong> - Native<br>
                    <strong>Spanish</strong> - Professional
                </div>
            </section>
        </div>
    </div>

</body>
</html>
