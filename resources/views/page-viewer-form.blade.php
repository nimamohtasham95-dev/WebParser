{{-- resources/views/page-viewer/form.blade.php --}}
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Page Viewer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; max-width: 720px; margin: 4rem auto; padding: 0 1rem; }
        input[type=url] { width: 100%; padding: .6rem; font-size: 1rem; }
        button { margin-top: .75rem; padding: .6rem 1.2rem; font-size: 1rem; cursor: pointer; }
        .error { background: #fee; border: 1px solid #f99; padding: .75rem; margin-bottom: 1rem; border-radius: 4px; }

        .extract-message {
            max-width: 700px;
            margin: 20px auto;
            padding: 20px;

            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;

            display: flex;
            flex-direction: column;
            gap: 10px;

            font-family: Arial, sans-serif;
            color: #334155;
            line-height: 1.6;
        }

        .extract-message span {
            display: block;
        }

        .extract-message span:first-child {
            font-size: 18px;
            font-weight: bold;
            color: #0f172a;
        }
    </style>
</head>
<body>
<h1>View Any Page</h1>

@if (session('error'))
    <div class="error">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('page.viewer.fetch') }}">
    @csrf
    <label for="url">Page URL</label>
    <input type="url" id="url" name="url"
           placeholder="https:something.com"
           value="{{ old('url') }}" required>
    @error('url')
    <div class="error">{{ $message }}</div>
    @enderror
    <button type="submit">Fetch Page</button>
</form>


<div class="extract-message">
    <span>Extract text from any webpage in seconds.</span>
    <span>the file is save in storage/app/private.</span>

    <span>
        Enter a website URL below and get the main text content
        without manually copying and pasting.
    </span>

    <span>
        Preview the extracted content and save the complete website text
        as a text file.
    </span>

    <span>
        You can use the extracted text with AI to summarize, explain,
        analyze, and understand the content faster.
    </span>

    <span>
        You can also use the extracted content to create structured data
        for your database, applications, or any other purpose.
    </span>
</div>
</body>
</html>
