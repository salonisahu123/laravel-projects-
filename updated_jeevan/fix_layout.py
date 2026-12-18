import re

with open('resources/views/report-analytics/reportIndex.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Update CSS
css_updates = {
    r'\.card h3 \{[^\}]*\}': '.card h3 {\n  font-size: 26px;\n  font-weight: 700;\n  color: #0f172a;\n  margin: 0;\n  text-align: left;\n  text-transform: uppercase;\n  line-height: 1.2;\n  flex: 1;\n}',
    r'\.card-header \{[^\}]*\}': '.card-header {\n  display: flex;\n  align-items: center;\n  justify-content: flex-start;\n  gap: 20px;\n  background: none !important;\n  padding: 0px 20px !important;\n  height: 100%;\n  width: 100%;\n}',
    r'\.card-header i \{[^\}]*\}': '.card-header i, .card-header svg {\n  width: 70px;\n  height: 70px;\n  font-size: 60px;\n  line-height: 1;\n  display: flex;\n  align-items: center;\n  justify-content: center;\n  margin: 0;\n  flex-shrink: 0;\n}'
}
for pattern, replacement in css_updates.items():
    content = re.sub(pattern, replacement, content)

# 2. Breakpoints
new_media = '''@media (max-width: 1200px) {
  .card h3 { font-size: 20px; }
}
@media (max-width: 992px) {
  .card-container { grid-template-columns: repeat(2, 1fr); }
  .card-header i, .card-header svg { width: 60px; height: 60px; font-size: 50px; }
  .card h3 { font-size: 18px; }
}'''
content = re.sub(r'@media \(max-width: 992px\) \{.*?(?=@media|$)', new_media + '\n', content, flags=re.DOTALL)

new_mobile = '''@media (max-width: 600px) {
  .card-container { grid-template-columns: 1fr; }
  .card-header i, .card-header svg { width: 50px; height: 50px; font-size: 40px; }
  .card h3 { font-size: 16px; }
}'''
content = re.sub(r'@media \(max-width: 576px\) \{.*?\}(?=\s*/\*\*/)', new_mobile, content, flags=re.DOTALL)

# 3. HTML Cleanups (remove inline styles that break flexbox)
# Strip inline styles from h3
content = re.sub(r'<h3[^>]*>', '<h3>', content)
# Strip inline styles from i inside card-header but keep class
def repl_i(m):
    return f'<i class="{m.group(1)}"></i>'
content = re.sub(r'<i class="([^"]+)"[^>]*>.*?</i>', repl_i, content, flags=re.DOTALL)

# 4. Handle Discard Register specifically because it has a complex svg and wrapper div
content = re.sub(r'<svg width="120" height="120"', '<svg width="70" height="70"', content)
content = re.sub(r'<div class="card-header d-flex align-items-center justify-content-start" style="gap:18px;">', '<div class="card-header">', content)
content = re.sub(r'<div class="card-header d-flex justify-content-center align-items-center">', '<div class="card-header">', content)
content = re.sub(r'<div class="card-header" style="[^"]*">', '<div class="card-header">', content)

# Remove d-flex etc if they were missed
content = re.sub(r'<div class="card-header [^"]*">', '<div class="card-header">', content)

with open('resources/views/report-analytics/reportIndex.blade.php', 'w', encoding='utf-8') as f:
    f.write(content)

print("Done")
