<?php
$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\component-report\tables-daily_stock_register.blade.php';
$content = file_get_contents($file);

$target = '        @foreach(($detailGroups[$status] ?? []) as $component => $bloodGroups)

            <h4 class="component-heading">
                COMPONENT : {{ $component }}';

$replacement = '        @if(empty($detailGroups[$status]))
            <div class="table-responsive-print">
                <table class="table-report">
                    <thead>
                        <tr>
                            <th>Unit ID</th>
                            <th>Collection Date</th>
                            <th>Expiry Date</th>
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
        @foreach(($detailGroups[$status] ?? []) as $component => $bloodGroups)

            <h4 class="component-heading">
                COMPONENT : {{ $component }}';

$content = str_replace($target, $replacement, $content);

$target2 = '            @endforeach

        @endforeach

    @endforeach';

$replacement2 = '            @endforeach

        @endforeach
        @endif

    @endforeach';

$content = str_replace($target2, $replacement2, $content);

file_put_contents($file, $content);
echo "Fixed tables-daily_stock_register.blade.php\n";
?>
