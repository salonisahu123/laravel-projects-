import zipfile
import xml.etree.ElementTree as ET
import os
from marksmen_data import MARKSMEN_ITEMS

ET.register_namespace('', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main')
MAIN_NS = '{http://schemas.openxmlformats.org/spreadsheetml/2006/main}'

with zipfile.ZipFile('Project_Work_Report_Merged.xlsx', 'r') as z_in:
    file_map = {name: z_in.read(name) for name in z_in.namelist()}

# Parse sharedStrings
sst_xml = file_map['xl/sharedStrings.xml']
sst_tree = ET.fromstring(sst_xml)

strings_list = []
string_to_idx = {}

for idx, si in enumerate(sst_tree.findall(f'{MAIN_NS}si')):
    txt = ''.join(t.text for t in si.iter(f'{MAIN_NS}t') if t.text)
    strings_list.append(txt)
    if txt not in string_to_idx:
        string_to_idx[txt] = idx

def get_str_id(s):
    if s in string_to_idx:
        return string_to_idx[s]
    new_idx = len(strings_list)
    strings_list.append(s)
    string_to_idx[s] = new_idx
    return new_idx

ws_tree = ET.fromstring(file_map['xl/worksheets/sheet1.xml'])
sheetData = ws_tree.find(f'{MAIN_NS}sheetData')
rows = sheetData.findall(f'{MAIN_NS}row')

# Find row indices:
# Section 1: vac-barcode-task (rows up to the row before Project: Marksmen)
# Section 2: Marksmen (from Project: Marksmen header up to the row before Project 3: Runtime)
# Section 3: Runtime (from Project 3: Runtime to the end)

vac_rows = []
marksmen_header_row = None
runtime_rows = []

state = 'vac'
for r in rows:
    # check text in cells
    vals = []
    for c in r.findall(f'{MAIN_NS}c'):
        t = c.attrib.get('t')
        v = c.find(f'{MAIN_NS}v')
        val = v.text if v is not None else ''
        if t == 's' and val:
            val = strings_list[int(val)]
        vals.append(val)
    
    first_cell = vals[0] if vals else ''
    if 'Project: Marksmen' in first_cell or 'Marksmen' in first_cell and 'Scope:' in first_cell:
        state = 'marksmen'
        marksmen_header_row = r
        continue
    elif 'Project 3: Runtime' in first_cell or 'Runtime' in first_cell and 'Scope:' in first_cell:
        state = 'runtime'
        runtime_rows.append(r)
        continue
    
    if state == 'vac':
        vac_rows.append(r)
    elif state == 'runtime':
        runtime_rows.append(r)

print(f"Extracted: {len(vac_rows)} VAC rows, {len(runtime_rows)} Runtime rows.")

new_sheetData = ET.Element(f'{MAIN_NS}sheetData')

# 1. Append VAC rows
current_row_idx = 1
for r in vac_rows:
    r.set('r', str(current_row_idx))
    for c in r.findall(f'{MAIN_NS}c'):
        col_letter = ''.join(ch for ch in c.attrib['r'] if ch.isalpha())
        c.set('r', f'{col_letter}{current_row_idx}')
    new_sheetData.append(r)
    current_row_idx += 1

# 2. Append Marksmen section header
# Header row for Marksmen section (Zero dates per mandate)
marksmen_sub = 'Project: Marksmen Dashboard (Laravel 11) | Scope: Full Working Module Audit (16 Modules, 79 Sub-Modules, Zero dates mentioned)'
r_m_hdr = ET.Element(f'{MAIN_NS}row', {'r': str(current_row_idx), 'spans': '1:8'})
cA = ET.SubElement(r_m_hdr, f'{MAIN_NS}c', {'r': f'A{current_row_idx}', 's': '1', 't': 's'})
ET.SubElement(cA, f'{MAIN_NS}v').text = str(get_str_id(marksmen_sub))
new_sheetData.append(r_m_hdr)
current_row_idx += 1

# Table header row for Marksmen
r_m_tbl_hdr = ET.Element(f'{MAIN_NS}row', {'r': str(current_row_idx), 'spans': '1:8'})
m_headers = ['S.No.', 'Module', 'Feature / Task', 'Category', 'Work Description / Details', 'Key Changes & Technical Implementation', 'Files Modified / Created', 'Status']
for ci, h in enumerate(m_headers):
    col_letter = chr(ord('A') + ci)
    c = ET.SubElement(r_m_tbl_hdr, f'{MAIN_NS}c', {'r': f'{col_letter}{current_row_idx}', 's': '1', 't': 's'})
    ET.SubElement(c, f'{MAIN_NS}v').text = str(get_str_id(h))
new_sheetData.append(r_m_tbl_hdr)
current_row_idx += 1

# Append 79 Marksmen items
for idx, item in enumerate(MARKSMEN_ITEMS, 1):
    row = ET.Element(f'{MAIN_NS}row', {'r': str(current_row_idx), 'spans': '1:8'})
    
    # A: S.No.
    cA = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'A{current_row_idx}', 's': '2', 't': 's'})
    ET.SubElement(cA, f'{MAIN_NS}v').text = str(get_str_id(str(idx)))
    
    # B: Module
    cB = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'B{current_row_idx}', 's': '2', 't': 's'})
    ET.SubElement(cB, f'{MAIN_NS}v').text = str(get_str_id(item['module']))
    
    # C: Feature / Task
    cC = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'C{current_row_idx}', 's': '2', 't': 's'})
    ET.SubElement(cC, f'{MAIN_NS}v').text = str(get_str_id(item['sub_module']))
    
    # D: Category
    cD = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'D{current_row_idx}', 's': '2', 't': 's'})
    ET.SubElement(cD, f'{MAIN_NS}v').text = str(get_str_id(item['category']))
    
    # E: Work Description / Details
    cE = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'E{current_row_idx}', 's': '3', 't': 's'})
    ET.SubElement(cE, f'{MAIN_NS}v').text = str(get_str_id(item['description']))
    
    # F: Key Changes & Technical Implementation
    cF = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'F{current_row_idx}', 's': '3', 't': 's'})
    ET.SubElement(cF, f'{MAIN_NS}v').text = str(get_str_id(item['implementation']))
    
    # G: Files Modified / Created
    cG = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'G{current_row_idx}', 's': '3', 't': 's'})
    ET.SubElement(cG, f'{MAIN_NS}v').text = str(get_str_id(item['implementation']))
    
    # H: Status
    cH = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'H{current_row_idx}', 's': '2', 't': 's'})
    ET.SubElement(cH, f'{MAIN_NS}v').text = str(get_str_id(item['audit_status']))
    
    new_sheetData.append(row)
    current_row_idx += 1

# 3. Append Runtime rows
for r in runtime_rows:
    r.set('r', str(current_row_idx))
    for c in r.findall(f'{MAIN_NS}c'):
        col_letter = ''.join(ch for ch in c.attrib['r'] if ch.isalpha())
        c.set('r', f'{col_letter}{current_row_idx}')
    new_sheetData.append(r)
    current_row_idx += 1

ws_tree.remove(sheetData)
ws_tree.append(new_sheetData)

dim = ws_tree.find(f'{MAIN_NS}dimension')
if dim is not None:
    dim.set('ref', f'A1:H{current_row_idx - 1}')

file_map['xl/worksheets/sheet1.xml'] = ET.tostring(ws_tree, encoding='utf-8', xml_declaration=True)

# Rebuild sharedStrings
new_sst = ET.Element(f'{MAIN_NS}sst', {
    'uniqueCount': str(len(strings_list)),
    'count': str(len(strings_list))
})
for s in strings_list:
    si = ET.SubElement(new_sst, f'{MAIN_NS}si')
    t = ET.SubElement(si, f'{MAIN_NS}t')
    if s.startswith(' ') or s.endswith(' ') or '\n' in s:
        t.set('{http://www.w3.org/XML/1998/namespace}space', 'preserve')
    t.text = s
file_map['xl/sharedStrings.xml'] = ET.tostring(new_sst, encoding='utf-8', xml_declaration=True)

for out_path in ['Project_Work_Report_Merged.xlsx', 'public/Project_Work_Report_Merged.xlsx']:
    os.makedirs(os.path.dirname(out_path) or '.', exist_ok=True)
    temp_zip = out_path + '.tmp'
    with zipfile.ZipFile(temp_zip, 'w', compression=zipfile.ZIP_DEFLATED) as z_out:
        for fname, data in file_map.items():
            z_out.writestr(fname, data)
    if os.path.exists(out_path):
        os.remove(out_path)
    os.rename(temp_zip, out_path)
    print("Updated ->", out_path, f"({os.path.getsize(out_path)} bytes)")

print("Project_Work_Report_Merged.xlsx successfully updated with 79 items!")

