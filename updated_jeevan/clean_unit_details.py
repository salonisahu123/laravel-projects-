import re

file_path = r'c:\xampp\htdocs\Jeevan-setu\resources\views\search\unit-details.blade.php'
with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Remove inline styles from common elements
content = re.sub(r' style=\"[^\"]*border-left:[^\"]*\"', '', content)
content = re.sub(r' style=\"[^\"]*border-radius:[^\"]*\"', '', content)
content = re.sub(r' style=\"[^\"]*background-color:[^\"]*\"', '', content)
content = re.sub(r' style=\"[^\"]*color: #[^\"]*\"', '', content)
content = re.sub(r' style=\"border: 1px solid #ced4da; overflow: hidden;\"', '', content)

# Clean up table header backgrounds
content = content.replace('style="background-color: #343a40;"', '')
content = content.replace('style="background-color: #475569;"', '')
content = content.replace('class="text-white"', 'class="bg-primary text-white"')

# Clean up font weights
content = content.replace('font-weight-bold text-dark mb-1', 'card-title')
content = content.replace('font-weight-bold text-dark mb-2', 'card-title')
content = content.replace('font-weight-bold text-dark mb-3', 'card-title')
content = content.replace('font-weight-bold mb-0', 'card-title')
content = content.replace('font-weight-bold text-dark', '')
content = content.replace('font-weight-bold text-primary', 'text-primary')
content = content.replace('font-weight-bold text-danger', 'text-danger')
content = content.replace('font-weight-bold text-success', 'text-success')
content = content.replace('font-weight-bold text-info', 'text-info')
content = content.replace('font-weight-bold', '')
content = content.replace('fw-bold', '')
content = content.replace('text-muted  ', 'text-muted ')
content = content.replace('text-muted ', 'text-muted ')

# Clean up card shadows and borders to match theme
content = content.replace('shadow-sm border-0', '')
content = content.replace('border-0 shadow', '')
content = content.replace('shadow-sm', '')
content = content.replace('shadow', '')

# Clean up page-title
content = content.replace('class="page-title text-truncate text-dark  mb-1"', 'class="page-title"')
content = content.replace('class="page-title text-truncate text-dark mb-1"', 'class="page-title"')
content = content.replace('class="page-title text-truncate text-dark card-title"', 'class="page-title"')

# Remove the <style> block at the end
content = re.sub(r'<style>.*?</style>', '', content, flags=re.DOTALL)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print('Cleaned up view')
