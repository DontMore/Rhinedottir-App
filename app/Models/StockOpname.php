<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use OwenIt\Auditing\Auditable;

class StockOpname extends Model implements AuditableContract
{
    use HasFactory, Auditable;

    protected $table = 'stock_opnames';
    protected $primaryKey = 'guid';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'guid',
        'reagen_guid',
        'month',
        'year',
        'user_id',
        'status',
        'organization_guid', // ✅ WAJIB ADA
    ];

    protected $auditExclude = ['guid'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->guid)) {
                $model->guid = (string) Str::uuid();
            }
            // ✅ AUTO-FILL organization_guid dari user login
            if (empty($model->organization_guid) && auth()->check()) {
                $model->organization_guid = auth()->user()->organization_guid;
            }
        });
    }

    public function reagen()
    {
        return $this->belongsTo(Reagen::class, 'reagen_guid', 'guid');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'guid');
    }
}