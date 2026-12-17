<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class StockHistory extends Model implements AuditableContract
{
    use HasFactory, Auditable;

    protected $table = 'stock_histories';
    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'noCatalog',
        'month',
        'year',
        'reagen_guid',
        'quantity',
        'quantity_in',
        'quantity_out',
        'quantity_actual',
        'status',
        'stock_opname',
        'catatan',
        'user_id',
        'organization_guid', // ✅ TAMBAHKAN INI
    ];

    protected $auditExclude = ['guid'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->guid)) {
                $model->guid = (string) Str::uuid();
            }

            // ✅ AUTO-FILL organization_guid dari user yang login
            if (empty($model->organization_guid) && auth()->check()) {
                $model->organization_guid = auth()->user()->organization_guid;
            }
        });
    }

    public function reagen()
    {
        return $this->belongsTo(Reagen::class, 'reagen_guid', 'guid');
    }
}