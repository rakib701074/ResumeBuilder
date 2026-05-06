<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Templates</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; background: #f3f4f6; color: #111827;">
    <div style="max-width: 1100px; margin: 0 auto; padding: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin: 0;">Admin: Add Template</h1>
            <a href="{{ route('templates') }}">Back to Gallery</a>
        </div>

        @if(session('success'))
            <p style="color: #166534;">{{ session('success') }}</p>
        @endif
        @if(session('error'))
            <p style="color: #b91c1c;">{{ session('error') }}</p>
        @endif
        @if($errors->any())
            <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px; padding: 10px;">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px; margin-top: 14px;">
            <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="display: grid; gap: 10px;">
                    <input type="text" name="template_name" placeholder="Template title (e.g. Modern Blue)" required>
                    <input type="file" name="preview_image" accept=".jpg,.jpeg,.png,.webp" required>
                    <label><input type="checkbox" name="is_premium" value="1"> Premium Template</label>
                    <label><input type="checkbox" name="status" value="1" checked> Active/Visible</label>
                    <button type="submit" style="width: fit-content;">Save Template</button>
                </div>
            </form>
        </div>

        <h2 style="margin-top: 24px;">Current Templates</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 14px;">
            @foreach($templates as $template)
                <div style="background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 10px;">
                    <img src="{{ $template->preview_image_url }}" alt="{{ $template->template_name }}" style="width: 100%; height: 140px; object-fit: cover; border-radius: 8px;">
                    <h3 style="margin: 8px 0 4px; font-size: 16px;">{{ $template->template_name }}</h3>
                    <p style="margin: 0; color: #64748b; font-size: 13px;">
                        {{ $template->is_premium ? 'Premium' : 'Free' }} | {{ $template->status ? 'Visible' : 'Hidden' }}
                    </p>

                    <form action="{{ route('admin.templates.update', $template) }}" method="POST" enctype="multipart/form-data" style="margin-top: 10px; display: grid; gap: 8px;">
                        @csrf
                        @method('PUT')
                        <input type="text" name="template_name" value="{{ $template->template_name }}" required>
                        <input type="file" name="preview_image" accept=".jpg,.jpeg,.png,.webp">
                        <label><input type="checkbox" name="is_premium" value="1" {{ $template->is_premium ? 'checked' : '' }}> Premium</label>
                        <label><input type="checkbox" name="status" value="1" {{ $template->status ? 'checked' : '' }}> Visible</label>
                        <button type="submit" style="width: fit-content;">Update</button>
                    </form>

                    <form action="{{ route('admin.templates.destroy', $template) }}" method="POST" style="margin-top: 8px;" onsubmit="return confirm('Delete this template?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #b91c1c; color: #fff; border: none; padding: 6px 10px; border-radius: 6px; cursor: pointer;">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>
