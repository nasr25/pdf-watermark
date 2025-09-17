<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PDF Upload & View</title>
    <style>
        #pdf-container {
            position: relative;
            width: 100%;
            height: 600px;
            border: 1px solid #ccc;
            overflow: hidden;
        }
        #watermark {
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            pointer-events: none;
            z-index: 10;
        }
        #watermark span {
            position: absolute;
            font-size: 28px;
            color: rgba(255,0,0,0.15);
            transform: rotate(-30deg);
            white-space: nowrap;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body>
    <h2>Upload PDF (Welcome nnnn)</h2>
    <form action="{{ route('pdf.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="pdf_file" accept="application/pdf" required>
        <button type="submit">Upload</button>
    </form>

    @isset($pdfPath)
        <h3>Preview:</h3>
        <div id="pdf-container">
            <iframe src="{{ asset('storage/' . $pdfPath) }}"></iframe>
            <div id="watermark"></div>
        </div>
        <script>
            const watermark = document.getElementById('watermark');
            const user = "Demo User - {{ now()->format('Y-m-d H:i') }}";
            const date = "{{ now()->format('Y-m-d H:i') }}";
            const text = user + " - " + date;

            function addWatermarks() {
                const w = watermark.offsetWidth;
                const h = watermark.offsetHeight;

                for (let y = 50; y < h; y += 200) {
                    for (let x = 50; x < w; x += 400) {
                        const span = document.createElement('span');
                        span.style.left = x + 'px';
                        span.style.top = y + 'px';
                        span.textContent = text;
                        watermark.appendChild(span);
                    }
                }
            }
            window.onload = addWatermarks;
        </script>
    @endisset
</body>
</html>