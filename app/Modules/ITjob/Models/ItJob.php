<?php
namespace App\Modules\ITjob\Models;

use App\Modules\Core\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class ItJob extends Model
{
    protected $table = 'it_jobs';

    protected $fillable = [
        'name',
        'description',
        'status',
        'sort_order',
        'organization_id',
        'created_by',
        'updated_by',
    ];
    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
  

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search']??null,function($query,$search){
            $query->where('name','like','%'.$search.'%');
        })->when($filters['status']??null,function($query,$status){
            $query->where('status',$status);
        })->when($filters['sort_by']??null,function($query,$sortBy) use ($filters){
            $allowed = ['id', 'name', 'status', 'created_at', 'updated_at'];
            $column = in_array($sortBy, $allowed) ? $sortBy : 'created_at';
            $query->orderBy($column, $filters['sort_order']??'desc');
        })->when($filters['from_date']&& $filters['to_date'],function($query) use ($filters){
            $query->whereBetween('created_at',[$filters['from_date'],$filters['to_date']]);
        });
        
        return $query;
    }
}
