<?php
$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\component-report\tables-daily-stock-details.blade.php';
$content = file_get_contents($file);

// Find the string to keep up to
$split = '            @endif';
$parts = explode($split, $content);
$safe_content = $parts[0] . $split;

$append = '

        </div>

        {{-- =========================================================
        | COMPONENT LOOP
        ========================================================= --}}
        @if($groupedData->isEmpty())
            <div class="table-responsive-print">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th width="40%">Unit ID</th>
                            <th width="30%">Collection Date</th>
                            <th width="30%">Expiry Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" style="text-align:center; font-weight:bold;">No data available for the selected dates.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
        @foreach($groupedData as $component => $componentRows)

            <div class="component-section">

                {{-- COMPONENT HEADER --}}
                <div class="component-header">
                    <div>
                        COMPONENT :
                        {{ $component }}
                    </div>
                    <div>
                        TOTAL :
                        {{ $componentRows->count() }}
                    </div>
                </div>

                {{-- =========================================================
                | BLOOD GROUP LOOP
                ========================================================= --}}
                @foreach($componentRows->groupBy(\'blood_group\') as $bloodGroup => $rows)

                    {{-- BLOOD GROUP TITLE --}}
                    <div class="blood-group-title">
                        {{ $bloodGroup }}
                        ({{ $rows->count() }})
                    </div>

                    {{-- TABLE --}}
                    <div class="table-responsive-print">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th width="40%">Unit ID</th>
                                    <th width="30%">Collection Date</th>
                                    <th width="30%">Expiry Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rows as $row)
                                    <tr>
                                        <td>{{ $row->unit_id }}</td>
                                        <td>{{ Carbon\Carbon::parse($row->collection_date)->format(\'d/M/Y\') }}</td>
                                        <td>{{ Carbon\Carbon::parse($row->expired_date)->format(\'d/M/Y\') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach
            </div>
        @endforeach
        @endif

    </div>
</div>

{{-- =========================================================
| PRINT SCRIPT
========================================================= --}}
<script>
function printReport(){
    window.print();
}
</script>

</body>
</html>
';

file_put_contents($file, $safe_content . $append);
echo "File restored and fixed successfully!\n";
?>
