<?php
$file = 'C:\xampp\htdocs\Jeevan-setu\resources\views\report-analytics\Counter-report\table-counter-report.blade.php';
$content = file_get_contents($file);

// We need to find:
$find = '        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif

    <!--    <div class="right-sign">';

$replace = '        @else
        <tr><td colspan="100" class="text-center font-weight-bold" style="text-align:center;">No data available for the selected dates.</td></tr>
        @endif
            </tbody>
        </table>
    </div>
</div>
@endforeach
@endif

    <!--<div class="signature-section">-->
    <!--    <div class="left-sign">-->
    <!--        <strong>Sign. of Technician :</strong> ______________________-->
    <!--    </div>-->

    <!--    <div class="right-sign">';

$content = str_replace($find, $replace, $content);
file_put_contents($file, $content);
echo "Fixed missing closing tags!";
