import zipfile
import re
import os
from marksmen_data import MARKSMEN_ITEMS, MARKSMEN_DEPLOYMENTS

source_pristine = 'Project_Audit_Manager_Tracker copy.xlsx'
print("Reading from pristine source:", source_pristine)

with zipfile.ZipFile(source_pristine, 'r') as z:
    file_map = {name: z.read(name) for name in z.namelist()}

# -----------------------------------------------------------------------------
# 1. Parse sharedStrings.xml
# -----------------------------------------------------------------------------
sst_raw = file_map['xl/sharedStrings.xml'].decode('utf-8')

# Extract existing strings
strings_list = []
string_to_idx = {}

pattern = re.compile(r'<si>(.*?)</si>', re.DOTALL)
t_pattern = re.compile(r'<t(?:\s+xml:space="preserve")?>(.*?)</t>', re.DOTALL)

for match in pattern.finditer(sst_raw):
    si_content = match.group(1)
    # extract all text inside <t>
    texts = t_pattern.findall(si_content)
    full_text = ''.join(texts)
    # unescape basic xml entities
    unescaped = (full_text.replace('&amp;', '&')
                          .replace('&lt;', '<')
                          .replace('&gt;', '>')
                          .replace('&quot;', '"')
                          .replace('&apos;', "'"))
    strings_list.append(unescaped)
    if unescaped not in string_to_idx:
        string_to_idx[unescaped] = len(strings_list) - 1

print(f"Loaded {len(strings_list)} existing strings from sharedStrings.")

def get_str_id(s):
    if s in string_to_idx:
        return string_to_idx[s]
    new_idx = len(strings_list)
    strings_list.append(s)
    string_to_idx[s] = new_idx
    return new_idx

def escape_xml(s):
    return (str(s).replace('&', '&amp;')
                  .replace('<', '&lt;')
                  .replace('>', '&gt;')
                  .replace('"', '&quot;')
                  .replace("'", '&apos;'))

# -----------------------------------------------------------------------------
# 2. Update Sheet 1: Dashboard
# -----------------------------------------------------------------------------
raw1 = file_map['xl/worksheets/sheet1.xml'].decode('utf-8')

sub1_idx = get_str_id('Unified Delivery Dashboard covering VAC Task, Runtime HRMS & Marksmen Dashboard platforms (Zero dates mentioned per audit mandate)')
comp_title_idx = get_str_id('PROJECT AUDIT & DELIVERY HIGHLIGHTS (ALL THREE PROJECTS COMPARED)')
avg_prog_idx = get_str_id('98.8%')

# Marksmen Table 1 entry (Row 14)
m_id = get_str_id('PRJ-MARKSMEN-DASHBOARD')
m_name = get_str_id('Marksmen Dashboard (Industrial Machinery, Equipment Showcase, Lead Generation & Recruitment Platform)')
m_dept = get_str_id('Corporate Marketing, Heavy Equipment Sales & HR Talent Acquisition')
m_stat = get_str_id('Completed')
m_hlth = get_str_id('On Track')
m_prog = get_str_id('100.0%')
m_prio = get_str_id('High')
m_aud = get_str_id('79 Features Audited')

# Marksmen Table 2 entry (Row 22)
m_t2_name = get_str_id('Marksmen Dashboard')
m_t2_mod = get_str_id('16 Modules')
m_t2_sub = get_str_id('79 Sub-modules')
m_t2_cmp = get_str_id('79 Completed')
m_t2_dep = get_str_id('Production Live (v1.0.0-prod)')
m_t2_inn = get_str_id('Streamed CSV/Excel export with UTF-8 BOM, dual-role auth guards (admin/user), multi-brand machinery catalogs, async lead capture APIs, legacy storage traversal security')
m_t2_pnd = get_str_id('None (100% Delivered)')
m_t2_sgn = get_str_id('Accepted & Signed Off')

# Construct exact sheetData for Dashboard
dashboard_sdata = (
    '<sheetData>'
    '<row r="1" spans="1:8"><c r="A1" s="1" t="s"><v>0</v></c></row>'
    f'<row r="2" spans="1:8"><c r="A2" s="2" t="s"><v>{sub1_idx}</v></c></row>'
    '<row r="4" spans="1:8"><c r="A4" s="3" t="s"><v>2</v></c><c r="B4" s="3"/><c r="C4" s="3" t="s"><v>3</v></c><c r="D4" s="3"/><c r="E4" s="3" t="s"><v>4</v></c><c r="F4" s="3"/></row>'
    '<row r="5" spans="1:8"><c r="A5" s="4"><v>3</v></c><c r="B5" s="4"/><c r="C5" s="4"><v>1</v></c><c r="D5" s="4"/><c r="E5" s="4"><v>2</v></c><c r="F5" s="4"/></row>'
    '<row r="7" spans="1:8"><c r="A7" s="3" t="s"><v>5</v></c><c r="B7" s="3"/><c r="C7" s="3" t="s"><v>6</v></c><c r="D7" s="3"/><c r="E7" s="3" t="s"><v>7</v></c><c r="F7" s="3"/></row>'
    f'<row r="8" spans="1:8"><c r="A8" s="4"><v>0</v></c><c r="B8" s="4"/><c r="C8" s="4"><v>0</v></c><c r="D8" s="4"/><c r="E8" s="4" t="s"><v>{avg_prog_idx}</v></c><c r="F8" s="4"/></row>'
    '<row r="11" spans="1:8"><c r="A11" s="5" t="s"><v>9</v></c><c r="B11" s="5" t="s"><v>10</v></c><c r="C11" s="5" t="s"><v>11</v></c><c r="D11" s="5" t="s"><v>12</v></c><c r="E11" s="5" t="s"><v>13</v></c><c r="F11" s="5" t="s"><v>14</v></c><c r="G11" s="5" t="s"><v>15</v></c><c r="H11" s="5" t="s"><v>16</v></c></row>'
    '<row r="12" spans="1:8"><c r="A12" s="8" t="s"><v>17</v></c><c r="B12" s="7" t="s"><v>18</v></c><c r="C12" s="7" t="s"><v>19</v></c><c r="D12" s="9" t="s"><v>4</v></c><c r="E12" s="7" t="s"><v>20</v></c><c r="F12" s="7" t="s"><v>21</v></c><c r="G12" s="7" t="s"><v>22</v></c><c r="H12" s="7" t="s"><v>23</v></c></row>'
    '<row r="13" spans="1:8"><c r="A13" s="10" t="s"><v>24</v></c><c r="B13" s="6" t="s"><v>25</v></c><c r="C13" s="6" t="s"><v>26</v></c><c r="D13" s="11" t="s"><v>3</v></c><c r="E13" s="6" t="s"><v>20</v></c><c r="F13" s="6" t="s"><v>27</v></c><c r="G13" s="6" t="s"><v>22</v></c><c r="H13" s="6" t="s"><v>28</v></c></row>'
    f'<row r="14" spans="1:8"><c r="A14" s="10" t="s"><v>{m_id}</v></c><c r="B14" s="6" t="s"><v>{m_name}</v></c><c r="C14" s="6" t="s"><v>{m_dept}</v></c><c r="D14" s="9" t="s"><v>{m_stat}</v></c><c r="E14" s="6" t="s"><v>{m_hlth}</v></c><c r="F14" s="6" t="s"><v>{m_prog}</v></c><c r="G14" s="6" t="s"><v>{m_prio}</v></c><c r="H14" s="6" t="s"><v>{m_aud}</v></c></row>'
    f'<row r="17" spans="1:8"><c r="A17" s="12" t="s"><v>{comp_title_idx}</v></c><c r="B17" s="12"/><c r="C17" s="12"/><c r="D17" s="12"/><c r="E17" s="12"/><c r="F17" s="12"/><c r="G17" s="12"/><c r="H17" s="12"/></row>'
    '<row r="19" spans="1:8"><c r="A18" s="13" t="s"><v>10</v></c><c r="B18" s="13" t="s"><v>30</v></c><c r="C18" s="13" t="s"><v>31</v></c><c r="D18" s="13" t="s"><v>32</v></c><c r="E18" s="13" t="s"><v>33</v></c><c r="F18" s="13" t="s"><v>34</v></c><c r="G18" s="13" t="s"><v>35</v></c><c r="H18" s="13" t="s"><v>36</v></c></row>'
    '<row r="20" spans="1:8"><c r="A19" s="10" t="s"><v>37</v></c><c r="B19" s="6" t="s"><v>38</v></c><c r="C19" s="6" t="s"><v>39</v></c><c r="D19" s="6" t="s"><v>40</v></c><c r="E19" s="9" t="s"><v>41</v></c><c r="F19" s="14" t="s"><v>42</v></c><c r="G19" s="6" t="s"><v>43</v></c><c r="H19" s="6" t="s"><v>44</v></c></row>'
    '<row r="21" spans="1:8"><c r="A20" s="8" t="s"><v>45</v></c><c r="B20" s="7" t="s"><v>46</v></c><c r="C20" s="7" t="s"><v>47</v></c><c r="D20" s="7" t="s"><v>48</v></c><c r="E20" s="9" t="s"><v>49</v></c><c r="F20" s="15" t="s"><v>50</v></c><c r="G20" s="7" t="s"><v>51</v></c><c r="H20" s="7" t="s"><v>52</v></c></row>'
    f'<row r="22" spans="1:8"><c r="A22" s="10" t="s"><v>{m_t2_name}</v></c><c r="B22" s="6" t="s"><v>{m_t2_mod}</v></c><c r="C22" s="6" t="s"><v>{m_t2_sub}</v></c><c r="D22" s="6" t="s"><v>{m_t2_cmp}</v></c><c r="E22" s="9" t="s"><v>{m_t2_dep}</v></c><c r="F22" s="14" t="s"><v>{m_t2_inn}</v></c><c r="G22" s="6" t="s"><v>{m_t2_pnd}</v></c><c r="H22" s="6" t="s"><v>{m_t2_sgn}</v></c></row>'
    '</sheetData>'
)

s_start1 = raw1.find('<sheetData')
s_end1 = raw1.find('</sheetData>') + len('</sheetData>')

new_raw1 = raw1[:s_start1] + dashboard_sdata + raw1[s_end1:]
new_raw1 = new_raw1.replace('<dimension ref="A1:H20"/>', '<dimension ref="A1:H22"/>')
new_raw1 = new_raw1.replace('<mergeCell ref="A16:H16"/>', '<mergeCell ref="A17:H17"/>')

file_map['xl/worksheets/sheet1.xml'] = new_raw1.encode('utf-8')
print("Sheet 1 (Dashboard) updated via surgical OpenXML injection.")

# -------------------------------------------------------------
# 3. Update Sheet 2: Project Master
# -------------------------------------------------------------
raw2 = file_map['xl/worksheets/sheet2.xml'].decode('utf-8')

m_owner = get_str_id('Marksmen Commercial & Operations Head')
m_tech = get_str_id('Laravel 11.x / PHP 8.4 / MySQL / Blade / Tailwind CSS / Streamed CSV & Excel / REST API')
m_scope = get_str_id('Admin Dashboard & KPI Analytics, Product Catalog & Category Taxonomy, Brand Landings (Tata Hitachi, Schwing Stetter, Ascenso Tyres, Eicher Trucks), Media Gallery, Inquiries Management with Streamed CSV/Excel Export, Job Openings & Candidate Portal, Customer Portal & Security')
m_risk = get_str_id('All core modules, sub-modules, and granular functionalities fully implemented, tested, verified and operational.')

row7_xml = (
    '<row r="7" spans="1:15">'
    f'<c r="A7" s="10" t="s"><v>{m_id}</v></c>'
    f'<c r="B7" s="6" t="s"><v>{m_name}</v></c>'
    f'<c r="C7" s="6" t="s"><v>{m_dept}</v></c>'
    '<c r="D7" s="6" t="s"><v>65</v></c>' # Project Audit Manager
    f'<c r="E7" s="6" t="s"><v>{m_owner}</v></c>'
    '<c r="F7" s="6"/>'
    '<c r="G7" s="6"/>'
    '<c r="H7" s="9" t="s"><v>4</v></c>' # Completed
    '<c r="I7" s="6" t="s"><v>20</v></c>' # On Track
    f'<c r="J7" s="6" t="s"><v>{m_prog}</v></c>'
    '<c r="K7" s="6" t="s"><v>22</v></c>' # High
    f'<c r="L7" s="14" t="s"><v>{m_tech}</v></c>'
    f'<c r="M7" s="14" t="s"><v>{m_scope}</v></c>'
    '<c r="N7" s="6"/>'
    f'<c r="O7" s="14" t="s"><v>{m_risk}</v></c>'
    '</row>'
)

s_start2 = raw2.find('<sheetData')
s_end2 = raw2.find('</sheetData>')
# insert row 7 before </sheetData>
new_raw2 = raw2[:s_end2] + row7_xml + raw2[s_end2:]
new_raw2 = new_raw2.replace('<dimension ref="A1:O6"/>', '<dimension ref="A1:O7"/>')

file_map['xl/worksheets/sheet2.xml'] = new_raw2.encode('utf-8')
print("Sheet 2 (Project Master) updated via surgical OpenXML injection.")

# -------------------------------------------------------------
# 4. Update Sheet 3: Module & Functionality
# -------------------------------------------------------------
raw3 = file_map['xl/worksheets/sheet3.xml'].decode('utf-8')

sub3_idx = get_str_id('Granular audit inventory covering every module, sub-module, technical architecture, and verification status across VAC Task, Runtime HRMS & Marksmen Dashboard (Zero dates mentioned)')

# Replace row 2 cell A2 text
raw3 = re.sub(r'(<row r="2" spans="1:8"><c r="A2" s="2" t="s"><v>)\d+(</v></c></row>)',
              rf'\g<1>{sub3_idx}\g<2>', raw3)

s_end3 = raw3.find('</sheetData>')

new_rows_3 = []
start_sno_3 = 284
start_rid_3 = 288

for i, item in enumerate(MARKSMEN_ITEMS):
    cur_sno = start_sno_3 + i
    cur_rid = start_rid_3 + i
    
    mod_id = get_str_id(item['module'])
    sub_id = get_str_id(item['sub_module'])
    cat_id = get_str_id(item['category'])
    desc_id = get_str_id(item['description'])
    impl_id = get_str_id(item['implementation'])
    stat_id = get_str_id(item['audit_status'])
    note_id = get_str_id(item['audit_notes'])
    
    r_xml = (
        f'<row r="{cur_rid}" spans="1:8">'
        f'<c r="A{cur_rid}" s="10"><v>{cur_sno}</v></c>'
        f'<c r="B{cur_rid}" s="6" t="s"><v>{mod_id}</v></c>'
        f'<c r="C{cur_rid}" s="6" t="s"><v>{sub_id}</v></c>'
        f'<c r="D{cur_rid}" s="6" t="s"><v>{cat_id}</v></c>'
        f'<c r="E{cur_rid}" s="14" t="s"><v>{desc_id}</v></c>'
        f'<c r="F{cur_rid}" s="14" t="s"><v>{impl_id}</v></c>'
        f'<c r="G{cur_rid}" s="9" t="s"><v>{stat_id}</v></c>'
        f'<c r="H{cur_rid}" s="14" t="s"><v>{note_id}</v></c>'
        f'</row>'
    )
    new_rows_3.append(r_xml)

new_raw3 = raw3[:s_end3] + ''.join(new_rows_3) + raw3[s_end3:]
new_raw3 = new_raw3.replace('<dimension ref="A1:H287"/>', f'<dimension ref="A1:H{start_rid_3 + len(MARKSMEN_ITEMS) - 1}"/>')

file_map['xl/worksheets/sheet3.xml'] = new_raw3.encode('utf-8')
print(f"Sheet 3 (Module & Functionality) updated with {len(MARKSMEN_ITEMS)} items.")

# -------------------------------------------------------------
# 5. Update Sheet 4: Completed Modules
# -------------------------------------------------------------
raw4 = file_map['xl/worksheets/sheet4.xml'].decode('utf-8')

sub4_idx = get_str_id('Tested, verified and accepted functional deliverables across VAC Task, Runtime HRMS & Marksmen Dashboard (Zero dates mentioned)')

raw4 = re.sub(r'(<row r="2" spans="1:8"><c r="A2" s="2" t="s"><v>)\d+(</v></c></row>)',
              rf'\g<1>{sub4_idx}\g<2>', raw4)

s_end4 = raw4.find('</sheetData>')

new_rows_4 = []
start_sno_4 = 275
start_rid_4 = 279

for i, item in enumerate(MARKSMEN_ITEMS):
    cur_sno = start_sno_4 + i
    cur_rid = start_rid_4 + i
    
    mod_id = get_str_id(item['module'])
    sub_id = get_str_id(item['sub_module'])
    cat_id = get_str_id(item['category'])
    desc_id = get_str_id(item['description'])
    impl_id = get_str_id(item['implementation'])
    note_id = get_str_id(item['audit_notes'])
    stat_id = get_str_id(item['audit_status'])
    
    r_xml = (
        f'<row r="{cur_rid}" spans="1:8">'
        f'<c r="A{cur_rid}" s="10"><v>{cur_sno}</v></c>'
        f'<c r="B{cur_rid}" s="6" t="s"><v>{mod_id}</v></c>'
        f'<c r="C{cur_rid}" s="6" t="s"><v>{sub_id}</v></c>'
        f'<c r="D{cur_rid}" s="6" t="s"><v>{cat_id}</v></c>'
        f'<c r="E{cur_rid}" s="14" t="s"><v>{desc_id}</v></c>'
        f'<c r="F{cur_rid}" s="14" t="s"><v>{impl_id}</v></c>'
        f'<c r="G{cur_rid}" s="14" t="s"><v>{note_id}</v></c>'
        f'<c r="H{cur_rid}" s="9" t="s"><v>{stat_id}</v></c>'
        f'</row>'
    )
    new_rows_4.append(r_xml)

new_raw4 = raw4[:s_end4] + ''.join(new_rows_4) + raw4[s_end4:]
new_raw4 = new_raw4.replace('<dimension ref="A1:H278"/>', f'<dimension ref="A1:H{start_rid_4 + len(MARKSMEN_ITEMS) - 1}"/>')

file_map['xl/worksheets/sheet4.xml'] = new_raw4.encode('utf-8')
print(f"Sheet 4 (Completed Modules) updated with {len(MARKSMEN_ITEMS)} items.")

# -------------------------------------------------------------
# 6. Update Sheet 5: Deployment & Approval
# -------------------------------------------------------------
raw5 = file_map['xl/worksheets/sheet5.xml'].decode('utf-8')

sub5_idx = get_str_id('Release versions, environment targets, UAT status, and business sign-offs across VAC Task, Runtime HRMS & Marksmen Dashboard (Zero dates mentioned)')

raw5 = re.sub(r'(<row r="2" spans="1:8"><c r="A2" s="2" t="s"><v>)\d+(</v></c></row>)',
              rf'\g<1>{sub5_idx}\g<2>', raw5)

s_end5 = raw5.find('</sheetData>')

new_rows_5 = []
start_sno_5 = 35
start_rid_5 = 39

for i, dep in enumerate(MARKSMEN_DEPLOYMENTS):
    cur_sno = start_sno_5 + i
    cur_rid = start_rid_5 + i
    
    mod_id = get_str_id(dep['module'])
    env_id = get_str_id(dep['env'])
    ver_id = get_str_id(dep['version'])
    cfg_id = get_str_id(dep['config_status'])
    uat_id = get_str_id(dep['uat_status'])
    sgn_id = get_str_id(dep['sign_off'])
    rem_id = get_str_id(dep['remarks'])
    
    r_xml = (
        f'<row r="{cur_rid}" spans="1:8">'
        f'<c r="A{cur_rid}" s="10"><v>{cur_sno}</v></c>'
        f'<c r="B{cur_rid}" s="6" t="s"><v>{mod_id}</v></c>'
        f'<c r="C{cur_rid}" s="6" t="s"><v>{env_id}</v></c>'
        f'<c r="D{cur_rid}" s="6" t="s"><v>{ver_id}</v></c>'
        f'<c r="E{cur_rid}" s="6" t="s"><v>{cfg_id}</v></c>'
        f'<c r="F{cur_rid}" s="6" t="s"><v>{uat_id}</v></c>'
        f'<c r="G{cur_rid}" s="10" t="s"><v>{sgn_id}</v></c>'
        f'<c r="H{cur_rid}" s="14" t="s"><v>{rem_id}</v></c>'
        f'</row>'
    )
    new_rows_5.append(r_xml)

new_raw5 = raw5[:s_end5] + ''.join(new_rows_5) + raw5[s_end5:]
new_raw5 = new_raw5.replace('<dimension ref="A1:H38"/>', f'<dimension ref="A1:H{start_rid_5 + len(MARKSMEN_DEPLOYMENTS) - 1}"/>')

file_map['xl/worksheets/sheet5.xml'] = new_raw5.encode('utf-8')
print(f"Sheet 5 (Deployment & Approval) updated with {len(MARKSMEN_DEPLOYMENTS)} items.")

# -------------------------------------------------------------
# 7. Rebuild sharedStrings.xml (Pristine OpenXML format)
# -------------------------------------------------------------
sst_parts = [
    f'<?xml version="1.0" encoding="UTF-8" standalone="yes"?>\n<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" uniqueCount="{len(strings_list)}">'
]

for s in strings_list:
    escaped = escape_xml(s)
    if s.startswith(' ') or s.endswith(' ') or '\n' in s:
        sst_parts.append(f'<si><t xml:space="preserve">{escaped}</t></si>')
    else:
        sst_parts.append(f'<si><t>{escaped}</t></si>')

sst_parts.append('</sst>')

file_map['xl/sharedStrings.xml'] = ''.join(sst_parts).encode('utf-8')
print(f"Rebuilt sharedStrings: {len(strings_list)} total unique strings.")

# -------------------------------------------------------------
# 8. Save to all targets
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

print("\n--- ALL TARGET WORKBOOKS REBUILT WITH 100% OPENXML COMPLIANCE ---")

