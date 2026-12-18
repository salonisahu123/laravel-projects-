<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ strtoupper(str_replace('_', ' ', $form->form_type)) }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #222;
            line-height: 1.5;
        }

        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 5px;
        }

        h2 {
            font-size: 14px;
            margin-top: 22px;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        td {
            border: 1px solid #777;
            padding: 7px;
            vertical-align: top;
        }

        .label {
            width: 35%;
            font-weight: bold;
            background: #f2f2f2;
        }
    </style>
</head>
<body>

    <h1>
        {{ $form->form_type === 'form_1a' ? 'FORM 1A' : 'FORM 1' }}
    </h1>

    <p style="text-align:center;">
        Heal International – Environmental Compliance Application
    </p>

    <h2>Project Details</h2>

    <table>
        <tr>
            <td class="label">Project Name</td>
            <td>{{ $data['project_name'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Project Type</td>
            <td>{{ $data['project_type'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">EC Classification</td>
            <td>{{ $data['ec_project_classification'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">PARIVESH Application ID</td>
            <td>{{ $data['application_id_parivesh'] ?? '' }}</td>
        </tr>
    </table>

    <h2>Company Details</h2>

    <table>
        <tr>
            <td class="label">Company Name</td>
            <td>{{ $data['company_name'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Address</td>
            <td>{{ $data['company_address'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">District / State</td>
            <td>{{ $data['company_district'] ?? '' }}, {{ $data['company_state'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">CIN / GSTIN</td>
            <td>{{ $data['company_cin'] ?? '' }} / {{ $data['company_gstin'] ?? '' }}</td>
        </tr>
    </table>

    <h2>Client Contact Details</h2>

    <table>
        <tr>
            <td class="label">Client Name</td>
            <td>{{ $data['client_name'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Mobile</td>
            <td>{{ $data['client_mobile'] ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Email</td>
            <td>{{ $data['client_email'] ?? '' }}</td>
        </tr>
    </table>

    @if(!empty($data['notes']))
        <h2>Notes</h2>
        <p>{{ $data['notes'] }}</p>
    @endif

</body>
</html>