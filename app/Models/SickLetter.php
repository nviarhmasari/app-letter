<?php

namespace App\Models;

use Illuminate\Container\Attributes\DB;
use Illuminate\Database\Eloquent\Model;

use function PHPUnit\Framework\matches;

class SickLetter extends Model
{
    //
    protected $fillable = [
        'doctor_id',
        'poli_id',
        'patient_name',
        'start_date',
        'end_date',
        'diagnosis',
        'nomor_surat',
    ];
    protected static function booted()
    {
        static::creating(function ($model) {
            DB::transaction(function () use ($model) {
                $year = data('Y');

                $last = DB::table('sick_letters')
                    ->whereYear('created_at', $year)
                    ->lockForUpdate()
                    ->orderBy('id','desc')
                    ->first();
                $lastNumber = 0;

                if ($last && !empty($last->nomor_surat)) {
                    if (preg_match('/SK-'. $year . '-(\d+)/', last->nomer_surat, matches)) {
                        $lastNumber = (int)matches[1];
                    }
                }
                $nextNumber = str_pad($lastNumber +1, 5, '0', STR_PAD_LEFT);
                $model->nomor_surat = " SK-{$year}--{nextNumber}";
                                });
        });
}    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }
    
