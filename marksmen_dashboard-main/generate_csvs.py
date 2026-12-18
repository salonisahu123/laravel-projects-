import csv
from marksmen_data import MARKSMEN_ITEMS, MARKSMEN_DEPLOYMENTS

# 1. Generate Marksmen_Dashboard_Detailed_Report.csv
with open('Marksmen_Dashboard_Detailed_Report.csv', 'w', newline='', encoding='utf-8-sig') as f:
    writer = csv.writer(f)
    writer.writerow([
        'S.No.',
        'Module',
        'Sub-Module / Functionality',
        'Category',
        'Granular Functionality Description / Details',
        'Technical Architecture & Files Modified',
        'Audit Evidence & Test Verification',
        'Status'
    ])
    for idx, item in enumerate(MARKSMEN_ITEMS, 1):
        writer.writerow([
            idx,
            item['module'],
            item['sub_module'],
            item['category'],
            item['description'],
            item['implementation'],
            item['audit_notes'],
            item['audit_status']
        ])

# 2. Copy to public/Marksmen_Dashboard_Detailed_Report.csv
with open('public/Marksmen_Dashboard_Detailed_Report.csv', 'w', newline='', encoding='utf-8-sig') as f:
    writer = csv.writer(f)
    writer.writerow([
        'S.No.',
        'Module',
        'Sub-Module / Functionality',
        'Category',
        'Granular Functionality Description / Details',
        'Technical Architecture & Files Modified',
        'Audit Evidence & Test Verification',
        'Status'
    ])
    for idx, item in enumerate(MARKSMEN_ITEMS, 1):
        writer.writerow([
            idx,
            item['module'],
            item['sub_module'],
            item['category'],
            item['description'],
            item['implementation'],
            item['audit_notes'],
            item['audit_status']
        ])

# 3. Generate Marksmen_Work_Report_Rows.csv
with open('Marksmen_Work_Report_Rows.csv', 'w', newline='', encoding='utf-8-sig') as f:
    writer = csv.writer(f)
    writer.writerow([
        'S.No.',
        'Module',
        'Feature / Task',
        'Category',
        'Work Description / Details',
        'Key Changes & Technical Implementation'
    ])
    for idx, item in enumerate(MARKSMEN_ITEMS, 1):
        writer.writerow([
            idx,
            item['module'],
            item['sub_module'],
            item['category'],
            item['description'],
            item['implementation']
        ])

with open('public/Marksmen_Work_Report_Rows.csv', 'w', newline='', encoding='utf-8-sig') as f:
    writer = csv.writer(f)
    writer.writerow([
        'S.No.',
        'Module',
        'Feature / Task',
        'Category',
        'Work Description / Details',
        'Key Changes & Technical Implementation'
    ])
    for idx, item in enumerate(MARKSMEN_ITEMS, 1):
        writer.writerow([
            idx,
            item['module'],
            item['sub_module'],
            item['category'],
            item['description'],
            item['implementation']
        ])

print("CSV files generated successfully!")

