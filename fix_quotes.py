import re
file_path = 'D:/NextStep12-AI/Backend/resources/views/pages/about.blade.php'
with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

content = content.replace(r"\'", "'")

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)
print('Fixed quotes')
