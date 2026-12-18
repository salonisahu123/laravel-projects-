import zipfile
import xml.etree.ElementTree as ET
import os
from marksmen_data import MARKSMEN_ITEMS

ET.register_namespace('', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main')
MAIN_NS = '{http://schemas.openxmlformats.org/spreadsheetml/2006/main}'

def rebuild_workbook(src_file, out_files):
    with zipfile.ZipFile(src_file, 'r') as z_in:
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
    
    # ---------------------------------------------------------
    # Sheet 1: Task_Tracker_Import (Zero dates)
    # ---------------------------------------------------------
    ws1_tree = ET.fromstring(file_map['xl/worksheets/sheet1.xml'])
    sheetData1 = ws1_tree.find(f'{MAIN_NS}sheetData')
    
    new_sheetData1 = ET.Element(f'{MAIN_NS}sheetData')
    
    # Header row (Row 1)
    r1 = ET.Element(f'{MAIN_NS}row', {'r': '1', 'spans': '1:6'})
    headers1 = ['Project Name', 'Start Date', 'Completed Date', 'Task', 'Status', 'Remarks']
    for ci, h in enumerate(headers1):
        col_letter = chr(ord('A') + ci)
        c = ET.SubElement(r1, f'{MAIN_NS}c', {'r': f'{col_letter}1', 's': '1', 't': 's'})
        v = ET.SubElement(c, f'{MAIN_NS}v')
        v.text = str(get_str_id(h))
    new_sheetData1.append(r1)
    
    # Data rows (Row 2 onwards) - ZERO DATES per mandate
    for idx, item in enumerate(MARKSMEN_ITEMS, 2):
        row = ET.Element(f'{MAIN_NS}row', {'r': str(idx), 'spans': '1:6'})
        
        # A: Project Name
        cA = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'A{idx}', 's': '2', 't': 's'})
        ET.SubElement(cA, f'{MAIN_NS}v').text = str(get_str_id('Marksmen Dashboard'))
        
        # B: Start Date (Empty string per audit mandate)
        cB = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'B{idx}', 's': '2'})
        
        # C: Completed Date (Empty string per audit mandate)
        cC = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'C{idx}', 's': '2'})
        
        # D: Task
        cD = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'D{idx}', 's': '2', 't': 's'})
        ET.SubElement(cD, f'{MAIN_NS}v').text = str(get_str_id(f"[{item['module']}] {item['sub_module']}"))
        
        # E: Status
        cE = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'E{idx}', 's': '2', 't': 's'})
        ET.SubElement(cE, f'{MAIN_NS}v').text = str(get_str_id('Completed'))
        
        # F: Remarks
        cF = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'F{idx}', 's': '2', 't': 's'})
        ET.SubElement(cF, f'{MAIN_NS}v').text = str(get_str_id(f"{item['description']} Implementation: {item['implementation']}"))
        
        new_sheetData1.append(row)
        
    ws1_tree.remove(sheetData1)
    ws1_tree.append(new_sheetData1)
    dim1 = ws1_tree.find(f'{MAIN_NS}dimension')
    if dim1 is not None:
        dim1.set('ref', f'A1:F{len(MARKSMEN_ITEMS) + 1}')
    file_map['xl/worksheets/sheet1.xml'] = ET.tostring(ws1_tree, encoding='utf-8', xml_declaration=True)
    
    # ---------------------------------------------------------
    # Sheet 2: Detailed_Work_Report
    # ---------------------------------------------------------
    ws2_tree = ET.fromstring(file_map['xl/worksheets/sheet2.xml'])
    sheetData2 = ws2_tree.find(f'{MAIN_NS}sheetData')
    
    new_sheetData2 = ET.Element(f'{MAIN_NS}sheetData')
    
    # Row 1: Title
    r1_2 = ET.Element(f'{MAIN_NS}row', {'r': '1', 'spans': '1:7'})
    c_t = ET.SubElement(r1_2, f'{MAIN_NS}c', {'r': 'A1', 's': '4', 't': 's'})
    ET.SubElement(c_t, f'{MAIN_NS}v').text = str(get_str_id('MARKSMEN ADMIN DASHBOARD - COMPREHENSIVE WORK REPORT'))
    new_sheetData2.append(r1_2)
    
    # Row 2: Subtitle
    r2_2 = ET.Element(f'{MAIN_NS}row', {'r': '2', 'spans': '1:7'})
    c_sub = ET.SubElement(r2_2, f'{MAIN_NS}c', {'r': 'A2', 's': '5', 't': 's'})
    ET.SubElement(c_sub, f'{MAIN_NS}v').text = str(get_str_id('Project: Marksmen Dashboard (Laravel 11) | Scope: Comprehensive Granular Audit Matrix (Zero dates mentioned per audit mandate)'))
    new_sheetData2.append(r2_2)
    
    # Row 3: Blank
    new_sheetData2.append(ET.Element(f'{MAIN_NS}row', {'r': '3', 'spans': '1:7'}))
    
    # Row 4: Headers
    r4_2 = ET.Element(f'{MAIN_NS}row', {'r': '4', 'spans': '1:7'})
    headers2 = ['S.No.', 'Module', 'Sub-Module / Task', 'Category', 'Work Description & Implementation Details', 'Technical Changes & Files Modified', 'Status']
    for ci, h in enumerate(headers2):
        col_letter = chr(ord('A') + ci)
        c = ET.SubElement(r4_2, f'{MAIN_NS}c', {'r': f'{col_letter}4', 's': '1', 't': 's'})
        ET.SubElement(c, f'{MAIN_NS}v').text = str(get_str_id(h))
    new_sheetData2.append(r4_2)
    
    # Data rows (Row 5 onwards)
    for idx, item in enumerate(MARKSMEN_ITEMS, 1):
        row_num = idx + 4
        row = ET.Element(f'{MAIN_NS}row', {'r': str(row_num), 'spans': '1:7'})
        
        # A: S.No.
        cA = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'A{row_num}', 's': '2', 't': 's'})
        ET.SubElement(cA, f'{MAIN_NS}v').text = str(get_str_id(str(idx)))
        
        # B: Module
        cB = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'B{row_num}', 's': '2', 't': 's'})
        ET.SubElement(cB, f'{MAIN_NS}v').text = str(get_str_id(item['module']))
        
        # C: Sub-Module / Task
        cC = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'C{row_num}', 's': '2', 't': 's'})
        ET.SubElement(cC, f'{MAIN_NS}v').text = str(get_str_id(item['sub_module']))
        
        # D: Category
        cD = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'D{row_num}', 's': '2', 't': 's'})
        ET.SubElement(cD, f'{MAIN_NS}v').text = str(get_str_id(item['category']))
        
        # E: Work Description
        cE = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'E{row_num}', 's': '3', 't': 's'})
        ET.SubElement(cE, f'{MAIN_NS}v').text = str(get_str_id(item['description']))
        
        # F: Technical Changes
        cF = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'F{row_num}', 's': '3', 't': 's'})
        ET.SubElement(cF, f'{MAIN_NS}v').text = str(get_str_id(item['implementation']))
        
        # G: Status
        cG = ET.SubElement(row, f'{MAIN_NS}c', {'r': f'G{row_num}', 's': '2', 't': 's'})
        ET.SubElement(cG, f'{MAIN_NS}v').text = str(get_str_id(item['audit_status']))
        
        new_sheetData2.append(row)
        
    ws2_tree.remove(sheetData2)
    ws2_tree.append(new_sheetData2)
    dim2 = ws2_tree.find(f'{MAIN_NS}dimension')
    if dim2 is not None:
        dim2.set('ref', f'A1:G{len(MARKSMEN_ITEMS) + 4}')
    file_map['xl/worksheets/sheet2.xml'] = ET.tostring(ws2_tree, encoding='utf-8', xml_declaration=True)
    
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
    
    # Save target files
    for out_path in out_files:
        os.makedirs(os.path.dirname(out_path) or '.', exist_ok=True)
        temp_zip = out_path + '.tmp'
        with zipfile.ZipFile(temp_zip, 'w', compression=zipfile.ZIP_DEFLATED) as z_out:
            for fname, data in file_map.items():
                z_out.writestr(fname, data)
        if os.path.exists(out_path):
            os.remove(out_path)
        os.rename(temp_zip, out_path)
        print("Updated ->", out_path, f"({os.path.getsize(out_path)} bytes)")

rebuild_workbook('Marksmen_Dashboard_Work_Report.xlsx', [
    'Marksmen_Dashboard_Work_Report.xlsx',
    'public/Marksmen_Dashboard_Work_Report.xlsx'
])

print("Marksmen_Dashboard_Work_Report.xlsx updated successfully!")

