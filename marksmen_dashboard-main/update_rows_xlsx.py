import zipfile
import xml.etree.ElementTree as ET
import os
from marksmen_data import MARKSMEN_ITEMS

ET.register_namespace('', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main')
MAIN_NS = '{http://schemas.openxmlformats.org/spreadsheetml/2006/main}'

with zipfile.ZipFile('Marksmen_Work_Report_Rows.xlsx', 'r') as z_in:
    file_map = {name: z_in.read(name) for name in z_in.namelist()}

strings_list = []
string_to_idx = {}

def get_str_id(s):
    if s in string_to_idx:
        return string_to_idx[s]
    idx = len(strings_list)
    strings_list.append(s)
    string_to_idx[s] = idx
    return idx

ws_tree = ET.fromstring(file_map['xl/worksheets/sheet1.xml'])
sheetData = ws_tree.find(f'{MAIN_NS}sheetData')

new_sheetData = ET.Element(f'{MAIN_NS}sheetData')

# Header
r1 = ET.Element(f'{MAIN_NS}row', {'r': '1', 'spans': '1:6'})
headers = ['S.No.', 'Module', 'Feature / Task', 'Category', 'Work Description / Details', 'Key Changes & Technical Implementation']
for ci, h in enumerate(headers):
    col_letter = chr(ord('A') + ci)
    c = ET.SubElement(r1, f'{MAIN_NS}c', {'r': f'{col_letter}1', 's': '1', 't': 's'})
    ET.SubElement(c, f'{MAIN_NS}v').text = str(get_str_id(h))
new_sheetData.append(r1)

for idx, item in enumerate(MARKSMEN_ITEMS, 1):
    row_num = idx + 1
    row = ET.Element(f'{MAIN_NS}row', {'r': str(row_num), 'spans': '1:6'})
    
    cA = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'A{row_num}', 's': '2', 't': 's'})
    ET.SubElement(cA, f'{MAIN_NS}v').text = str(get_str_id(str(idx)))
    
    cB = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'B{row_num}', 's': '2', 't': 's'})
    ET.SubElement(cB, f'{MAIN_NS}v').text = str(get_str_id(item['module']))
    
    cC = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'C{row_num}', 's': '2', 't': 's'})
    ET.SubElement(cC, f'{MAIN_NS}v').text = str(get_str_id(item['sub_module']))
    
    cD = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'D{row_num}', 's': '2', 't': 's'})
    ET.SubElement(cD, f'{MAIN_NS}v').text = str(get_str_id(item['category']))
    
    cE = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'E{row_num}', 's': '3', 't': 's'})
    ET.SubElement(cE, f'{MAIN_NS}v').text = str(get_str_id(item['description']))
    
    cF = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'F{row_num}', 's': '3', 't': 's'})
    ET.SubElement(cF, f'{MAIN_NS}v').text = str(get_str_id(item['implementation']))
    
    new_sheetData.append(row)

ws_tree.remove(sheetData)
ws_tree.append(new_sheetData)
dim = ws_tree.find(f'{MAIN_NS}dimension')
if dim is not None:
    dim.set('ref', f'A1:F{len(MARKSMEN_ITEMS) + 1}')
file_map['xl/worksheets/sheet1.xml'] = ET.tostring(ws_tree, encoding='utf-8', xml_declaration=True)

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

for out_path in ['Marksmen_Work_Report_Rows.xlsx', 'public/Marksmen_Work_Report_Rows.xlsx']:
    os.makedirs(os.path.dirname(out_path) or '.', exist_ok=True)
    temp_zip = out_path + '.tmp'
    with zipfile.ZipFile(temp_zip, 'w', compression=zipfile.ZIP_DEFLATED) as z_out:
        for fname, data in file_map.items():
            z_out.writestr(fname, data)
    if os.path.exists(out_path):
        os.remove(out_path)
    os.rename(temp_zip, out_path)
    print("Updated ->", out_path, f"({os.path.getsize(out_path)} bytes)")

print("Marksmen_Work_Report_Rows.xlsx updated successfully!")

