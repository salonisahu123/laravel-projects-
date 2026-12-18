import zipfile
import xml.etree.ElementTree as ET
import os
import shutil
from marksmen_data import MARKSMEN_ITEMS, MARKSMEN_DEPLOYMENTS

ET.register_namespace('', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main')
ET.register_namespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships')
ET.register_namespace('xdr', 'http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing')
ET.register_namespace('x14', 'http://schemas.microsoft.com/office/spreadsheetml/2009/9/main')
ET.register_namespace('mc', 'http://schemas.openxmlformats.org/markup-compatibility/2006')

MAIN_NS = '{http://schemas.openxmlformats.org/spreadsheetml/2006/main}'

source_tracker = 'Project_Audit_Manager_Tracker copy.xlsx'
print("Loading pristine base tracker:", source_tracker)

with zipfile.ZipFile(source_tracker, 'r') as z_in:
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

# -------------------------------------------------------------
# 1. Update Sheet 1: Dashboard
# -------------------------------------------------------------
ws1_tree = ET.fromstring(file_map['xl/worksheets/sheet1.xml'])
sheetData1 = ws1_tree.find(f'{MAIN_NS}sheetData')

# Subtitle update in row 2 (A2)
new_sub = 'Unified Delivery Dashboard covering VAC Task, Runtime HRMS & Marksmen Dashboard platforms (Zero dates mentioned per audit mandate)'
sub_id = get_str_id(new_sub)

# Title update in row 16 (now 17)
new_sec_title = 'PROJECT AUDIT & DELIVERY HIGHLIGHTS (ALL THREE PROJECTS COMPARED)'
sec_title_id = get_str_id(new_sec_title)

avg_prog_id = get_str_id('98.8%')

for r in sheetData1.findall(f'{MAIN_NS}row'):
    rid = r.attrib.get('r')
    if rid == '2':
        cA2 = r.find(f'{MAIN_NS}c[@r="A2"]')
        if cA2 is not None:
            v = cA2.find(f'{MAIN_NS}v')
            if v is not None: v.text = str(sub_id)
    elif rid == '5': # numeric counts
        cA5 = r.find(f'{MAIN_NS}c[@r="A5"]')
        if cA5 is not None:
            v = cA5.find(f'{MAIN_NS}v')
            if v is not None: v.text = '3'
        cC5 = r.find(f'{MAIN_NS}c[@r="C5"]')
        if cC5 is not None:
            v = cC5.find(f'{MAIN_NS}v')
            if v is not None: v.text = '1'
        cE5 = r.find(f'{MAIN_NS}c[@r="E5"]')
        if cE5 is not None:
            v = cE5.find(f'{MAIN_NS}v')
            if v is not None: v.text = '2'
    elif rid == '8': # E8 is string id
        cE8 = r.find(f'{MAIN_NS}c[@r="E8"]')
        if cE8 is not None:
            v = cE8.find(f'{MAIN_NS}v')
            if v is not None: v.text = str(avg_prog_id)
    elif rid == '16':
        cA16 = r.find(f'{MAIN_NS}c[@r="A16"]')
        if cA16 is not None:
            v = cA16.find(f'{MAIN_NS}v')
            if v is not None: v.text = str(sec_title_id)

marksmen_t1 = [
    ('A', 'PRJ-MARKSMEN-DASHBOARD', '8'),
    ('B', 'Marksmen Dashboard (Industrial Machinery, Equipment Showcase, Lead Generation & Recruitment Platform)', '7'),
    ('C', 'Corporate Marketing, Heavy Equipment Sales & HR Talent Acquisition', '7'),
    ('D', 'Completed', '9'),
    ('E', 'On Track', '7'),
    ('F', '100.0%', '7'),
    ('G', 'High', '7'),
    ('H', '79 Features Audited', '7')
]

marksmen_t2 = [
    ('A', 'Marksmen Dashboard', '8'),
    ('B', '16 Modules', '7'),
    ('C', '79 Sub-modules', '7'),
    ('D', '79 Completed', '7'),
    ('E', 'Production Live (v1.0.0-prod)', '9'),
    ('F', 'Streamed CSV/Excel export with UTF-8 BOM, dual-role auth guards (admin/user), multi-brand machinery catalogs, async lead capture APIs, legacy storage traversal security', '15'),
    ('G', 'None (100% Delivered)', '7'),
    ('H', 'Accepted & Signed Off', '7')
]

rows1 = list(sheetData1.findall(f'{MAIN_NS}row'))
new_sheetData1 = ET.Element(f'{MAIN_NS}sheetData')

for r in rows1:
    rid = int(r.attrib.get('r'))
    if rid <= 13:
        new_sheetData1.append(r)
        if rid == 13:
            # Immediately append Row 14 (PRJ-MARKSMEN-DASHBOARD in Table 1)
            row14 = ET.Element(f'{MAIN_NS}row', {'r': '14', 'spans': '1:8'})
            for col_letter, val_str, style_id in marksmen_t1:
                cid = f'{col_letter}14'
                c = ET.SubElement(row14, f'{MAIN_NS}c', {'r': cid, 's': style_id, 't': 's'})
                v = ET.SubElement(c, f'{MAIN_NS}v')
                v.text = str(get_str_id(val_str))
            new_sheetData1.append(row14)
    else:
        # Shift rows >= 16 by 1 (16->17, 18->19, 19->20, 20->21)
        new_rid = rid + 1
        r.set('r', str(new_rid))
        for c in r.findall(f'{MAIN_NS}c'):
            col_letter = ''.join(ch for ch in c.attrib['r'] if ch.isalpha())
            c.set('r', f'{col_letter}{new_rid}')
        new_sheetData1.append(r)

# Append Row 22 (Marksmen Dashboard in Table 2)
row22 = ET.Element(f'{MAIN_NS}row', {'r': '22', 'spans': '1:8'})
for col_letter, val_str, style_id in marksmen_t2:
    cid = f'{col_letter}22'
    c = ET.SubElement(row22, f'{MAIN_NS}c', {'r': cid, 's': style_id, 't': 's'})
    v = ET.SubElement(c, f'{MAIN_NS}v')
    v.text = str(get_str_id(val_str))
new_sheetData1.append(row22)

ws1_tree.remove(sheetData1)
ws1_tree.append(new_sheetData1)

dim1 = ws1_tree.find(f'{MAIN_NS}dimension')
if dim1 is not None:
    dim1.set('ref', 'A1:H22')

file_map['xl/worksheets/sheet1.xml'] = ET.tostring(ws1_tree, encoding='utf-8', xml_declaration=True)
print("Sheet 1 (Dashboard) updated successfully.")

# -------------------------------------------------------------
# 2. Update Sheet 2: Project Master
# -------------------------------------------------------------
ws2_tree = ET.fromstring(file_map['xl/worksheets/sheet2.xml'])
sheetData2 = ws2_tree.find(f'{MAIN_NS}sheetData')

row7_vals = [
    ('A', 'PRJ-MARKSMEN-DASHBOARD', '8', 's'),
    ('B', 'Marksmen Dashboard (Industrial Machinery, Equipment Showcase, Lead Generation & Recruitment Platform)', '7', 's'),
    ('C', 'Corporate Marketing, Heavy Equipment Sales & HR Talent Acquisition', '7', 's'),
    ('D', 'Project Audit Manager', '7', 's'),
    ('E', 'Marksmen Commercial & Operations Head', '7', 's'),
    ('F', '', '7', None),
    ('G', '', '7', None),
    ('H', 'Completed', '9', 's'),
    ('I', 'On Track', '7', 's'),
    ('J', '100.0%', '7', 's'),
    ('K', 'High', '7', 's'),
    ('L', 'Laravel 11.x / PHP 8.4 / MySQL / Blade / Tailwind CSS / Streamed CSV & Excel / REST API', '15', 's'),
    ('M', 'Admin Dashboard & KPI Analytics, Product Catalog & Category Taxonomy, Brand Landings (Tata Hitachi, Schwing Stetter, Ascenso Tyres, Eicher Trucks), Media Gallery, Inquiries Management with Streamed CSV/Excel Export, Job Openings & Candidate Portal, Customer Portal & Security', '15', 's'),
    ('N', '', '7', None),
    ('O', 'All core modules, sub-modules, and granular functionalities fully implemented, tested, verified and operational.', '15', 's')
]

row7 = ET.Element(f'{MAIN_NS}row', {'r': '7', 'spans': '1:15'})
for col_letter, val_str, style_id, dtype in row7_vals:
    cid = f'{col_letter}7'
    attribs = {'r': cid, 's': style_id}
    if dtype == 's' and val_str:
        attribs['t'] = 's'
        c = ET.SubElement(row7, f'{MAIN_NS}c', attribs)
        v = ET.SubElement(c, f'{MAIN_NS}v')
        v.text = str(get_str_id(val_str))
    else:
        c = ET.SubElement(row7, f'{MAIN_NS}c', attribs)
sheetData2.append(row7)

dim2 = ws2_tree.find(f'{MAIN_NS}dimension')
if dim2 is not None:
    dim2.set('ref', 'A1:O7')

file_map['xl/worksheets/sheet2.xml'] = ET.tostring(ws2_tree, encoding='utf-8', xml_declaration=True)
print("Sheet 2 (Project Master) updated successfully.")

# -------------------------------------------------------------
# 3. Update Sheet 3: Module & Functionality
# -------------------------------------------------------------
ws3_tree = ET.fromstring(file_map['xl/worksheets/sheet3.xml'])
sheetData3 = ws3_tree.find(f'{MAIN_NS}sheetData')

sub3 = 'Granular audit inventory covering every module, sub-module, technical architecture, and verification status across VAC Task, Runtime HRMS & Marksmen Dashboard (Zero dates mentioned)'
r2_3 = sheetData3.find(f'{MAIN_NS}row[@r="2"]')
if r2_3 is not None:
    cA2_3 = r2_3.find(f'{MAIN_NS}c[@r="A2"]')
    if cA2_3 is not None:
        v = cA2_3.find(f'{MAIN_NS}v')
        if v is not None: v.text = str(get_str_id(sub3))

rows3 = sheetData3.findall(f'{MAIN_NS}row')
last_r3 = rows3[-1]
last_rid_3 = int(last_r3.attrib.get('r'))
last_sno_3 = 283

for i, item in enumerate(MARKSMEN_ITEMS):
    cur_sno = last_sno_3 + 1 + i # 284 onwards
    cur_rid = last_rid_3 + 1 + i # 288 onwards
    
    new_r = ET.Element(f'{MAIN_NS}row', {'r': str(cur_rid), 'spans': '1:8'})
    
    # Col A: S.No. (number)
    cA = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'A{cur_rid}', 's': '10'})
    vA = ET.SubElement(cA, f'{MAIN_NS}v')
    vA.text = str(cur_sno)
    
    # Col B: Module
    cB = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'B{cur_rid}', 's': '6', 't': 's'})
    vB = ET.SubElement(cB, f'{MAIN_NS}v')
    vB.text = str(get_str_id(item['module']))
    
    # Col C: Sub-Module / Functionality
    cC = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'C{cur_rid}', 's': '6', 't': 's'})
    vC = ET.SubElement(cC, f'{MAIN_NS}v')
    vC.text = str(get_str_id(item['sub_module']))
    
    # Col D: Category
    cD = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'D{cur_rid}', 's': '6', 't': 's'})
    vD = ET.SubElement(cD, f'{MAIN_NS}v')
    vD.text = str(get_str_id(item['category']))
    
    # Col E: Granular Functionality Description
    cE = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'E{cur_rid}', 's': '14', 't': 's'})
    vE = ET.SubElement(cE, f'{MAIN_NS}v')
    vE.text = str(get_str_id(item['description']))
    
    # Col F: Key Implementation & Controllers
    cF = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'F{cur_rid}', 's': '14', 't': 's'})
    vF = ET.SubElement(cF, f'{MAIN_NS}v')
    vF.text = str(get_str_id(item['implementation']))
    
    # Col G: Audit Status
    cG = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'G{cur_rid}', 's': '9', 't': 's'})
    vG = ET.SubElement(cG, f'{MAIN_NS}v')
    vG.text = str(get_str_id(item['audit_status']))
    
    # Col H: Audit Verification Notes
    cH = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'H{cur_rid}', 's': '14', 't': 's'})
    vH = ET.SubElement(cH, f'{MAIN_NS}v')
    vH.text = str(get_str_id(item['audit_notes']))
    
    sheetData3.append(new_r)

dim3 = ws3_tree.find(f'{MAIN_NS}dimension')
if dim3 is not None:
    dim3.set('ref', f'A1:H{last_rid_3 + len(MARKSMEN_ITEMS)}')

file_map['xl/worksheets/sheet3.xml'] = ET.tostring(ws3_tree, encoding='utf-8', xml_declaration=True)
print(f"Sheet 3 (Module & Functionality) updated: added {len(MARKSMEN_ITEMS)} items (total rows: {last_rid_3 + len(MARKSMEN_ITEMS)}).")

# -------------------------------------------------------------
# 4. Update Sheet 4: Completed Modules
# -------------------------------------------------------------
ws4_tree = ET.fromstring(file_map['xl/worksheets/sheet4.xml'])
sheetData4 = ws4_tree.find(f'{MAIN_NS}sheetData')

sub4 = 'Tested, verified and accepted functional deliverables across VAC Task, Runtime HRMS & Marksmen Dashboard (Zero dates mentioned)'
r2_4 = sheetData4.find(f'{MAIN_NS}row[@r="2"]')
if r2_4 is not None:
    cA2_4 = r2_4.find(f'{MAIN_NS}c[@r="A2"]')
    if cA2_4 is not None:
        v = cA2_4.find(f'{MAIN_NS}v')
        if v is not None: v.text = str(get_str_id(sub4))

rows4 = sheetData4.findall(f'{MAIN_NS}row')
last_r4 = rows4[-1]
last_rid_4 = int(last_r4.attrib.get('r'))
last_sno_4 = 274

for i, item in enumerate(MARKSMEN_ITEMS):
    cur_sno = last_sno_4 + 1 + i # 275 onwards
    cur_rid = last_rid_4 + 1 + i # 279 onwards
    
    new_r = ET.Element(f'{MAIN_NS}row', {'r': str(cur_rid), 'spans': '1:8'})
    
    # Col A: S.No. (number)
    cA = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'A{cur_rid}', 's': '10'})
    vA = ET.SubElement(cA, f'{MAIN_NS}v')
    vA.text = str(cur_sno)
    
    # Col B: Module
    cB = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'B{cur_rid}', 's': '6', 't': 's'})
    vB = ET.SubElement(cB, f'{MAIN_NS}v')
    vB.text = str(get_str_id(item['module']))
    
    # Col C: Completed Sub-Module / Feature
    cC = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'C{cur_rid}', 's': '6', 't': 's'})
    vC = ET.SubElement(cC, f'{MAIN_NS}v')
    vC.text = str(get_str_id(item['sub_module']))
    
    # Col D: Category
    cD = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'D{cur_rid}', 's': '6', 't': 's'})
    vD = ET.SubElement(cD, f'{MAIN_NS}v')
    vD.text = str(get_str_id(item['category']))
    
    # Col E: Detailed Functional Scope & Business Value
    cE = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'E{cur_rid}', 's': '14', 't': 's'})
    vE = ET.SubElement(cE, f'{MAIN_NS}v')
    vE.text = str(get_str_id(item['description']))
    
    # Col F: Technical Architecture & Files
    cF = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'F{cur_rid}', 's': '14', 't': 's'})
    vF = ET.SubElement(cF, f'{MAIN_NS}v')
    vF.text = str(get_str_id(item['implementation']))
    
    # Col G: Audit Evidence & Test Verification
    cG = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'G{cur_rid}', 's': '14', 't': 's'})
    vG = ET.SubElement(cG, f'{MAIN_NS}v')
    vG.text = str(get_str_id(item['audit_notes']))
    
    # Col H: Status
    cH = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'H{cur_rid}', 's': '9', 't': 's'})
    vH = ET.SubElement(cH, f'{MAIN_NS}v')
    vH.text = str(get_str_id(item['audit_status']))
    
    sheetData4.append(new_r)

dim4 = ws4_tree.find(f'{MAIN_NS}dimension')
if dim4 is not None:
    dim4.set('ref', f'A1:H{last_rid_4 + len(MARKSMEN_ITEMS)}')

file_map['xl/worksheets/sheet4.xml'] = ET.tostring(ws4_tree, encoding='utf-8', xml_declaration=True)
print(f"Sheet 4 (Completed Modules) updated: added {len(MARKSMEN_ITEMS)} items (total rows: {last_rid_4 + len(MARKSMEN_ITEMS)}).")

# -------------------------------------------------------------
# 5. Update Sheet 5: Deployment & Approval
# -------------------------------------------------------------
ws5_tree = ET.fromstring(file_map['xl/worksheets/sheet5.xml'])
sheetData5 = ws5_tree.find(f'{MAIN_NS}sheetData')

sub5 = 'Release versions, environment targets, UAT status, and business sign-offs across VAC Task, Runtime HRMS & Marksmen Dashboard (Zero dates mentioned)'
r2_5 = sheetData5.find(f'{MAIN_NS}row[@r="2"]')
if r2_5 is not None:
    cA2_5 = r2_5.find(f'{MAIN_NS}c[@r="A2"]')
    if cA2_5 is not None:
        v = cA2_5.find(f'{MAIN_NS}v')
        if v is not None: v.text = str(get_str_id(sub5))

rows5 = sheetData5.findall(f'{MAIN_NS}row')
last_r5 = rows5[-1]
last_rid_5 = int(last_r5.attrib.get('r'))
last_sno_5 = 34

for i, dep in enumerate(MARKSMEN_DEPLOYMENTS):
    cur_sno = last_sno_5 + 1 + i # 35 onwards
    cur_rid = last_rid_5 + 1 + i # 39 onwards
    
    new_r = ET.Element(f'{MAIN_NS}row', {'r': str(cur_rid), 'spans': '1:8'})
    
    # Col A: S.No. (number)
    cA = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'A{cur_rid}', 's': '10'})
    vA = ET.SubElement(cA, f'{MAIN_NS}v')
    vA.text = str(cur_sno)
    
    # Col B: Module / Application Area
    cB = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'B{cur_rid}', 's': '6', 't': 's'})
    vB = ET.SubElement(cB, f'{MAIN_NS}v')
    vB.text = str(get_str_id(dep['module']))
    
    # Col C: Deployment Environment
    cC = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'C{cur_rid}', 's': '6', 't': 's'})
    vC = ET.SubElement(cC, f'{MAIN_NS}v')
    vC.text = str(get_str_id(dep['env']))
    
    # Col D: Release Build Version
    cD = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'D{cur_rid}', 's': '6', 't': 's'})
    vD = ET.SubElement(cD, f'{MAIN_NS}v')
    vD.text = str(get_str_id(dep['version']))
    
    # Col E: Configuration Status
    cE = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'E{cur_rid}', 's': '6', 't': 's'})
    vE = ET.SubElement(cE, f'{MAIN_NS}v')
    vE.text = str(get_str_id(dep['config_status']))
    
    # Col F: UAT Status
    cF = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'F{cur_rid}', 's': '6', 't': 's'})
    vF = ET.SubElement(cF, f'{MAIN_NS}v')
    vF.text = str(get_str_id(dep['uat_status']))
    
    # Col G: Business Sign-off
    cG = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'G{cur_rid}', 's': '10', 't': 's'})
    vG = ET.SubElement(cG, f'{MAIN_NS}v')
    vG.text = str(get_str_id(dep['sign_off']))
    
    # Col H: Audit Remarks
    cH = ET.SubElement(new_r, f'{MAIN_NS}c', {'r': f'H{cur_rid}', 's': '14', 't': 's'})
    vH = ET.SubElement(cH, f'{MAIN_NS}v')
    vH.text = str(get_str_id(dep['remarks']))
    
    sheetData5.append(new_r)

dim5 = ws5_tree.find(f'{MAIN_NS}dimension')
if dim5 is not None:
    dim5.set('ref', f'A1:H{last_rid_5 + len(MARKSMEN_DEPLOYMENTS)}')

file_map['xl/worksheets/sheet5.xml'] = ET.tostring(ws5_tree, encoding='utf-8', xml_declaration=True)
print(f"Sheet 5 (Deployment & Approval) updated: added {len(MARKSMEN_DEPLOYMENTS)} items (total rows: {last_rid_5 + len(MARKSMEN_DEPLOYMENTS)}).")

# -------------------------------------------------------------
# 6. Rebuild sharedStrings.xml
# -------------------------------------------------------------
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
print(f"SharedStrings rebuilt: total {len(strings_list)} unique strings.")

# -------------------------------------------------------------
# 7. Write out target files
# -------------------------------------------------------------
target_paths = [
    'Project_Audit_Manager_Tracker.xlsx',
    'marksmen_dashboard-main.xlsx',
    'public/marksmen_dashboard-main.xlsx',
    'public/Project_Audit_Manager_Tracker.xlsx'
]

for out_path in target_paths:
    os.makedirs(os.path.dirname(out_path) or '.', exist_ok=True)
    temp_zip = out_path + '.tmp'
    with zipfile.ZipFile(temp_zip, 'w', compression=zipfile.ZIP_DEFLATED) as z_out:
        for fname, data in file_map.items():
            z_out.writestr(fname, data)
    if os.path.exists(out_path):
        os.remove(out_path)
    os.rename(temp_zip, out_path)
    print("Saved ->", out_path, f"({os.path.getsize(out_path)} bytes)")

print("\n--- ALL TRACKER EXCEL FILES SUCCESSFULLY CREATED & SYNCHRONIZED ---")
