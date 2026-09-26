import sys

def main():
    with open(r'D:\NextStep12-AI\Frontend\fronted\nextstep-scholarships-html-css-js\index.html', 'r', encoding='utf-8') as f:
        lines = f.readlines()

    html_content = ''.join(lines[31:611]) # Lines 32 to 611

    blade_content = f'''@extends('layouts.app')

@section('title', 'NextStep AI — بوابة المنح الدراسية')

@section('css')
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&family=IBM+Plex+Mono:wght@500;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="{{{{ asset('css/scholarships.css') }}}}" />
@endsection

@section('content')
{html_content}
@endsection

@section('scripts')
<script src="{{{{ asset('js/scholarships.js') }}}}"></script>
@endsection
'''

    with open(r'D:\NextStep12-AI\Backend\resources\views\pages\scholarships.blade.php', 'w', encoding='utf-8') as f:
        f.write(blade_content)

if __name__ == '__main__':
    main()
