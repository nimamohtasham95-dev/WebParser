
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; line-height: 1.55; }
        header { border-bottom: 1px solid #ddd; padding-bottom: 1rem; margin-bottom: 2rem; }
        a.back { font-size: .9rem; }
        .source { color: #666; font-size: .85rem; word-break: break-all; }
        img, video, iframe { max-width: 100%; height: auto; }
        pre, code { background: #f5f5f5; padding: .15rem .35rem; border-radius: 3px; font-size: .9em; }
        pre { padding: 1rem; overflow-x: auto; }
        blockquote { border-left: 3px solid #ccc; margin-left: 0; padding-left: 1rem; color: #555; }
        .extraction-message {
            max-width: 700px;
            margin: 20px auto;
            padding: 20px 24px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);

            display: flex;
            flex-direction: column;
            gap: 10px;

            font-family: Arial, sans-serif;
            color: #166534;
            line-height: 1.6;
        }

        .extraction-message span {
            display: block;
        }

        .extraction-message span:first-child {
            font-size: 18px;
            font-weight: 700;
            color: #15803d;
        }
    </style>
</head>
<body>
<header>


    <div class="extraction-message">
        <span>This webpage has been successfully extracted.</span>

        <span>You can preview some of the extracted content here.</span>

        <span>The main text file has been created and is ready to use. All website text is now available in the file.</span>

        <span>
        You can give the extracted text to your AI to summarize and explain it in detail,
        helping you understand the content better and save time.
    </span>

        <span>
        You can also use the extracted content to create structured data for your database,
        applications, or any other purpose.
    </span>
    </div>




    <a class="back" href="{{ route('page.viewer.form') }}">← Fetch another</a>
    <h1>{{ $title }}</h1>
    <div class="source">{{ $url }}</div>
</header>

<article>
    {!! $bodyHtml !!}
</article>
</body>
</html>
