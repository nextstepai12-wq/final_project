import sys

file_path = r'D:\NextStep12-AI\Backend\resources\views\pages\results.blade.php'

with open(file_path, 'r', encoding='utf-8') as f:
    original = f.read()

# Extract content
content_start = original.find("@section('content')") + len("@section('content')")
content_end = original.find("@endsection", content_start)
content_block = original[content_start:content_end].strip()

# Extract script
script_start = original.find("@section('scripts')") + len("@section('scripts')")
script_end = original.find("@endsection", script_start)
if script_end != -1:
    script_block = original[script_start:script_end].strip()
else:
    script_block = original[script_start:].strip()

new_html = f'''<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{{{ csrf_token() }}}}">
<title>نتائج الاستبيان — NextStep AI</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="{{{{ asset('css/app.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/header.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/header-dashboard-account.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/results.css') }}}}" rel="stylesheet">
<link href="{{{{ asset('css/footer.css') }}}}" rel="stylesheet">
</head>
<body style="padding-top: 80px;">

<!-- ======================= HEADER ======================= -->
@include('partials.navbar')

{content_block}

<!-- ======================= FOOTER ======================= -->
@include('partials.footer')

{script_block}
</body>
</html>
'''

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(new_html)

print("Done")
