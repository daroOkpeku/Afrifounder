<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Ramsey\Uuid\Uuid;

class Task extends Model
{
    use SoftDeletes;
    protected $hidden = [
        'id',
    ];
    //  (title, description, status: pending/in-progress/completed, user_id)
    protected $fillable = [
        "title",
        "description",
        "status",
        "user_id",
        'reference',
    ];


    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->reference)) {
                $model->reference = Uuid::uuid4()->toString();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
