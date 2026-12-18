import re

sql_file = r'c:\xampp\htdocs\runtime_hrms-main\u532655452_acttconnect.sql'

with open(sql_file, 'r', encoding='utf-8', errors='ignore') as f:
    lines = f.readlines()

in_blogs_insert = False
for i, line in enumerate(lines):
    if line.startswith('INSERT INTO `blogs`'):
        in_blogs_insert = True
    
    if in_blogs_insert:
        # Check for http or https links
        links = re.findall(r'https?://[^\s\"\'<]+', line)
        if links:
            # extract id if possible
            m = re.match(r'^\s*\((\d+),', line)
            if m:
                print(f"Blog ID: {m.group(1)} has link: {links}")
            else:
                print(f"Line {i+1} has link: {links}")
        
        # also search for general suspicious keywords like script, iframe
        if '<script' in line.lower() or '<iframe' in line.lower() or 'href' in line.lower():
            m = re.match(r'^\s*\((\d+),', line)
            id_val = m.group(1) if m else "Unknown"
            print(f"Blog ID {id_val} has suspicious html tags: script/iframe/href")
            # show a snippet of the line around the suspicious part
            idx = line.lower().find('href')
            if idx == -1:
                idx = line.lower().find('<script')
            if idx == -1:
                idx = line.lower().find('<iframe')
            if idx != -1:
                start = max(0, idx - 30)
                end = min(len(line), idx + 100)
                print(f"  Snippet: {line[start:end]}")

        if line.strip().endswith(';'):
            in_blogs_insert = False
            break

