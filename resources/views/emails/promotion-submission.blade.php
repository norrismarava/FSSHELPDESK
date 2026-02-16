@php
    $productLabels = [
        'pos_device' => 'POS Device',
        'virtual_fiscalisation' => 'Virtual Fiscalisation',
        'escan' => 'eScan Antivirus',
    ];
    $productLabel = $productLabels[$data['product']] ?? $data['product'];
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Promotion Submission</title>
    <style>
        body { font-family: Arial, sans-serif; color: #222; }
        h2 { color: #0f766e; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .panel { background: #f9fafb; border: 1px solid #e5e7eb; padding: 12px; margin-top: 12px; }
    </style>
</head>
<body>
    <h2>New Promotion Submission</h2>
    <table>
        <thead>
            <tr>
                <th>Detail</th>
                <th>Information</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Company</td><td>{{ $data['company_name'] }}</td></tr>
            <tr><td>Product</td><td>{{ $productLabel }}</td></tr>
            @if(!empty($data['accounting_system']))
            <tr><td>Accounting</td><td>{{ $data['accounting_system'] }}</td></tr>
            @endif
            @if(($data['accounting_system'] ?? null) === 'other' && !empty($data['accounting_system_other']))
            <tr><td>Specified System</td><td>{{ $data['accounting_system_other'] }}</td></tr>
            @endif
            <tr><td>Contact Person</td><td>{{ $data['contact_name'] }}</td></tr>
            <tr><td>Phone</td><td>{{ $data['phone'] }}</td></tr>
            <tr><td>Email</td><td>{{ $data['email'] }}</td></tr>
        </tbody>
    </table>

    @if(!empty($data['message']))
    <div class="panel">
        <strong>Notes</strong>
        <div>{!! nl2br(e($data['message'])) !!}</div>
    </div>
    @endif

    <p>Thanks,<br><strong>Fiscal Support Services</strong></p>
</body>
</html>
