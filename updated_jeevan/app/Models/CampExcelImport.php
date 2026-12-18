<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampExcelImport extends Model
{
    protected $table = 'camp_excel_imports';

    protected $fillable = [
        'camp_id',
        'auth_id',
        'file_name',
        'file_url',
        'total_rows',
        'success_rows',
        'failed_rows',
        'status',
        'imported_at'
    ];
    
    public function camp()
{
    return $this->belongsTo(Camp::class, 'camp_id');
}
}