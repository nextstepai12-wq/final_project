import re
import os

html_path = 'D:/NextStep12-AI/Frontend/fronted/about.html'
blade_path = 'D:/NextStep12-AI/Backend/resources/views/pages/about.blade.php'

with open(html_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace css/js references
content = re.sub(r'href=\"\.\./css/([^\"]+)\"', r'href="{{ asset(\'css/\1\') }}"', content)
content = re.sub(r'src=\"\.\./js/([^\"]+)\"', r'src="{{ asset(\'js/\1\') }}"', content)
content = re.sub(r'src=\"\.\./assets/([^\"]+)\"', r'src="{{ asset(\'assets/\1\') }}"', content)

# Replace auth and chatbot links
content = re.sub(r'href=\"auth/login\.html\"', r'href="{{ route(\'login\') }}"', content)
content = re.sub(r'href=\"\.\./chatbot\.html\"', r'href="{{ url(\'chatbot\') }}"', content)

# Replace navbar and footer JS inclusion with blade directives
content = re.sub(r'<script src=\"\{\{ asset\(\'js/header-index\.js\'\) \}\}\"></script>', r'@include(\'partials.navbar\')', content)
content = re.sub(r'<script src=\"\{\{ asset\(\'js/footer-student\.js\'\) \}\}\"></script>', r'@include(\'partials.footer\')', content)

# Make sure the directory exists
os.makedirs(os.path.dirname(blade_path), exist_ok=True)

with open(blade_path, 'w', encoding='utf-8') as f:
    f.write(content)

print('Done converting about.html to about.blade.php')
