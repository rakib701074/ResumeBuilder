{{-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name ?: 'Resume' }}</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0; color: #1f2937;">
    <div style="max-width: 900px; margin: 0 auto; padding: 28px;">
        <div style="background: #1d4ed8; color: white; padding: 20px; border-radius: 10px;">
            <h1 style="margin: 0;">{{ $resume->full_name ?: 'Your Name' }}</h1>
            <p style="margin: 6px 0 0;">{{ $resume->job_title ?: 'Job Title' }}</p>
        </div>

        <div style="margin-top: 18px;">
            <p><strong>Email:</strong> {{ $resume->email ?: '-' }} | <strong>Phone:</strong> {{ $resume->phone ?: '-' }}</p>
            <p><strong>Address:</strong> {{ $resume->address ?: '-' }}</p>
        </div>

        @php
            $sections = [
                'summary' => [
                    'title' => 'Summary',
                    'content' => $resume->summary ?: 'No summary added yet.',
                    'multiline' => false,
                ],
                'experience' => [
                    'title' => 'Experience',
                    'content' => $resume->experience ?: 'No experience added yet.',
                    'multiline' => true,
                ],
                'education' => [
                    'title' => 'Education',
                    'content' => $resume->education ?: 'No education added yet.',
                    'multiline' => true,
                ],
                'skills' => [
                    'title' => 'Skills',
                    'content' => $resume->skills ?: 'No skills added yet.',
                    'multiline' => false,
                ],
            ];
            $renderOrder = $sectionOrder ?? ['summary', 'experience', 'education', 'skills'];
        @endphp

        @foreach ($renderOrder as $sectionKey)
            @if (isset($sections[$sectionKey]))
                <h2 style="color: #1d4ed8;">{{ $sections[$sectionKey]['title'] }}</h2>
                @if ($sections[$sectionKey]['multiline'])
                    <p>{!! nl2br(e($sections[$sectionKey]['content'])) !!}</p>
                @else
                    <p>{{ $sections[$sectionKey]['content'] }}</p>
                @endif
            @endif
        @endforeach
    </div>
</body>
</html> --}}


{{--
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name ?: 'Resume' }}</title>

</head>
@php
    $fontFamily = $resume->font_family ?: "'Helvetica Neue', Helvetica, Arial, sans-serif";
    $primaryColor = $resume->primary_color ?: '#0891b2';
    $secondaryColor = $resume->secondary_color ?: '#374151';
    $lineSpacing = $resume->line_spacing ?: 1.5;
    $sectionSpacing = $resume->section_spacing ?: 25;
    $headingTransform = $resume->heading_style === 'uppercase' ? 'uppercase' : 'none';
    $headingWeight = $resume->heading_style === 'minimal' ? '500' : ($resume->heading_style === 'semibold' ? '600' : '700');
@endphp
<body style="width:100;font-family: {{ $fontFamily }}; margin: 0; padding: 0; color: {{ $secondaryColor }}; line-height: {{ $lineSpacing }};">
    <div style="max-width: 850px; margin: 0 auto; padding: 40px; background: #fff;">

        <!-- Header Section -->
        <div style="text-align: center; margin-bottom: 25px;">
            <h1 style="margin: 0; text-transform: uppercase; letter-spacing: 2px; color: #111827; font-size: 28px;">
                {{ $resume->full_name ?: 'Alexandra R. Mitchell' }}
            </h1>
            <p style="margin: 5px 0 15px; color: {{ $primaryColor }}; font-weight: bold; font-size: 16px;">
                {{ $resume->job_title ?: 'Operations Manager' }}
            </p>

            <!-- Contact Bar -->
            <div style="font-size: 12px; color: #4b5563; display: flex; justify-content: center; gap: 15px; border-top: 1px solid #e5e7eb; padding-top: 15px;">
                @if ($resume->profile_photo)
                    <span><img src="{{ asset($resume->profile_photo) }}" alt="Profile" style="width:36px;height:36px;object-fit:cover;border-radius:999px;border:1px solid #e5e7eb;vertical-align:middle;"></span>
                @endif
                <span>📍 {{ $resume->address ?: 'City, State' }}</span>
                <span>✉️ {{ $resume->email ?: 'email@example.com' }}</span>
                <span>📞 {{ $resume->phone ?: '+000-000-0000' }}</span>
            </div>
        </div>

        @php
            $sections = [
                'summary' => [
                    'title' => '', // Summary usually has no header in this style
                    'content' => $resume->summary ?: 'Data-driven professional with experience in process optimization...',
                    'multiline' => false,
                ],
                'experience' => [
                    'title' => 'PROFESSIONAL EXPERIENCE',
                    'content' => $resume->experience ?: 'Job details go here...',
                    'multiline' => true,
                ],
                'education' => [
                    'title' => 'EDUCATION',
                    'content' => $resume->education ?: 'Degree details go here...',
                    'multiline' => true,
                ],
                'skills' => [
                    'title' => 'SKILLS',
                    'content' => $resume->skills ?: 'Skill details go here...',
                    'multiline' => true,
                ],
                'certifications' => [
                    'title' => 'CERTIFICATIONS',
                    'content' => $resume->certifications ?: 'Certification details...',
                    'multiline' => true,
                ],
            ];
            $renderOrder = $sectionOrder ?? ['summary', 'experience', 'education', 'skills', 'certifications'];
        @endphp

        @foreach ($renderOrder as $sectionKey)
            @if (isset($sections[$sectionKey]) && $sections[$sectionKey]['content'])
                <div style="margin-bottom: {{ $sectionSpacing }}px;">
                    @if (!empty($sections[$sectionKey]['title']))
                        <h2 style="font-size: 14px; color: #111827; border-bottom: 1px solid #9ca3af; padding-bottom: 4px; margin-bottom: 12px; letter-spacing: 1px; text-transform: {{ $headingTransform }}; font-weight: {{ $headingWeight }};">
                            {{ $sections[$sectionKey]['title'] }}
                        </h2>
                    @endif

                    <div style="font-size: 13px; color: #374151;">
                        @if ($sections[$sectionKey]['multiline'])
                            <div style="padding-left: 5px;">
                                {!! nl2br(e($sections[$sectionKey]['content'])) !!}
                            </div>
                        @else
                            <p style="margin: 0; text-align: justify;">{{ $sections[$sectionKey]['content'] }}</p>
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</body>
</html>

 --}}









<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $resume->full_name ?: 'Resume' }}</title>
</head>
@php
    $fontFamily = $resume->font_family ?: "'Helvetica Neue', Helvetica, Arial, sans-serif";
    $primaryColor = $resume->primary_color ?: '#B2D7F5'; // Matches the light blue in tem.jpg
    $secondaryColor = $resume->secondary_color ?: '#374151';
    $lineSpacing = $resume->line_spacing ?: 1.4;
    $sectionSpacing = $resume->section_spacing ?: 25;
    $headingTransform = $resume->heading_style === 'uppercase' ? 'uppercase' : 'none';
    $headingWeight =
        $resume->heading_style === 'minimal' ? '500' : ($resume->heading_style === 'semibold' ? '600' : '700');
    $isEmbed = (bool) ($embed ?? false);
@endphp

<body
    style="margin: 0; padding: 0; font-family: {{ $fontFamily }}; color: {{ $secondaryColor }}; line-height: {{ $lineSpacing }}; background-color: {{ $isEmbed ? '#ffffff' : '#f3f4f6' }};">

    <div
        style="display: flex; max-width: {{ $isEmbed ? '100%' : '850px' }}; min-height: {{ $isEmbed ? '1100px' : 'auto' }}; margin: {{ $isEmbed ? '0' : '20px auto' }}; background: #fff; box-shadow: {{ $isEmbed ? 'none' : '0 0 20px rgba(0,0,0,0.1)' }};">
        <aside
            style="width: 33%; background-color: {{ $primaryColor }}; padding: {{ $isEmbed ? '28px 18px' : '40px 25px' }}; color: #2c3e50;">

            <!-- Contact Section -->
            <section style="margin-bottom: 30px;">
                <h2 style="font-size: 16px; margin-bottom: 15px; letter-spacing: 1px; font-weight: bold;">CONTACT</h2>
                <div style="font-size: 13px; margin-bottom: 12px;">
                    <strong style="display: block;">Phone:</strong>
                    {{ $resume->phone ?: '(206) 555-8XXX' }}
                </div>
                <div style="font-size: 13px; margin-bottom: 12px;">
                    <strong style="display: block;">Email:</strong>
                    {{ $resume->email ?: 'help@enhancv.com' }}
                </div>
                <div style="font-size: 13px; margin-bottom: 12px;">
                    <strong style="display: block;">Linkedin:</strong>
                    {{ $resume->linkedin ?: 'linkedin.com/in/user' }}
                </div>
                <div style="font-size: 13px;">
                    <strong style="display: block;">Address:</strong>
                    {{ $resume->address ?: 'Seattle, WA' }}
                </div>
            </section>

            <!-- Sidebar Dynamic Sections (Skills/Tools) -->
            @php
                $sidebarSections = [
                    'skills' => 'SKILLS',
                    'tools' => 'TOOLS',
                    'education' => 'EDUCATION',
                ];
            @endphp

            @foreach (['skills', 'education'] as $sideKey)
                @if ($resume->$sideKey)
                    <section style="margin-bottom: 30px;">
                        <h2
                            style="font-size: 16px; margin-bottom: 12px; letter-spacing: 1px; font-weight: bold; text-transform: uppercase;">
                            {{ $sidebarSections[$sideKey] }}
                        </h2>
                        <div style="font-size: 13px;">
                            {!! nl2br(e($resume->$sideKey)) !!}
                        </div>
                    </section>
                @endif
            @endforeach
        </aside>

        <!-- MAIN CONTENT (White Column) -->
        <main style="width: 67%; padding: {{ $isEmbed ? '28px 22px' : '40px' }};">

            <!-- Name & Title Header -->
            <header style="margin-bottom: 35px;">
                <h1
                    style="margin: 0; font-size: 32px; color: #111827; letter-spacing: 1px; font-weight: 800; text-transform: uppercase;">
                    {{ $resume->full_name ?: 'MICHAEL ANDERSON' }}
                </h1>
                <p style="margin: 5px 0 0; font-size: 18px; color: #4b5563; font-weight: 500;">
                    {{ $resume->job_title ?: 'BUSINESS ANALYST' }}
                </p>
            </header>

            @php
                $sections = [
                    'summary' => [
                        'title' => 'SUMMARY',
                        'content' => $resume->summary,
                        'multiline' => false,
                    ],
                    'experience' => [
                        'title' => 'EXPERIENCE',
                        'content' => $resume->experience,
                        'multiline' => true,
                    ],
                    'certifications' => [
                        'title' => 'PROFESSIONAL ACHIEVEMENTS',
                        'content' => $resume->certifications,
                        'multiline' => true,
                    ],
                ];
                $mainOrder = $sectionOrder ?? ['summary', 'experience', 'certifications'];
            @endphp

            @foreach ($mainOrder as $key)
                @if (isset($sections[$key]) && $sections[$key]['content'] && !in_array($key, ['skills', 'education']))
                    <section style="margin-bottom: {{ $sectionSpacing }}px;">
                        <h2
                            style="font-size: 16px; color: #111827; margin-bottom: 5px; letter-spacing: 1px; font-weight: {{ $headingWeight }}; text-transform: uppercase;">
                            {{ $sections[$key]['title'] }}
                        </h2>
                        <!-- Blue Divider Line -->
                        <div
                            style="height: 2px; width: 100%; background-color: {{ $primaryColor }}; margin-bottom: 12px;">
                        </div>

                        <div style="font-size: 13px; color: #374151;">
                            @if ($sections[$key]['multiline'])
                                {!! nl2br(e($sections[$key]['content'])) !!}
                            @else
                                {{ $sections[$key]['content'] }}
                            @endif
                        </div>
                    </section>
                @endif
            @endforeach
        </main>
    </div>
</body>

</html>
