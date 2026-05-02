<?php

namespace App\Modules\Document\Models;

use App\Modules\Core\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Document extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

  protected $fillable = ['user_id', 'name', 'description', 'logo', 'location'];

   

  // Công ty thuộc về 1 user (nhà tuyển dụng)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Một công ty có nhiều bài đăng tuyển dụng
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

   
    public function scopeFilter($query, array $filters)
{
    // Lấy ID tổ chức hiện tại (nếu có ứng dụng Multi-tenant / RBAC)
    $organizationId = function_exists('getPermissionsTeamId') ? getPermissionsTeamId() : null;

    $query->when($organizationId, function ($q, $organizationId) {
        $q->where('organization_id', (int) $organizationId);
    })
    ->when($filters['search'] ?? null, function ($q, $search) {
        $q->where(function ($sub) use ($search) {
            // Tìm kiếm tương đối theo tên công ty hoặc địa chỉ
            $sub->where('name', 'like', '%' . $search . '%')
                ->orWhere('location', 'like', '%' . $search . '%');
        });
    })
    ->when($filters['from_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '>=', $date))
    ->when($filters['to_date'] ?? null, fn ($q, $date) => $q->whereDate('created_at', '<=', $date))
    ->when($filters['sort_by'] ?? 'created_at', function ($q, $sortBy) use ($filters) {
        // Cập nhật lại danh sách các cột được phép sắp xếp của bảng companies
        $allowed = ['id', 'name', 'location', 'created_at', 'updated_at'];
        
        $column = in_array($sortBy, $allowed) ? $sortBy : 'created_at';
        $q->orderBy($column, $filters['sort_order'] ?? 'desc');
    });
}
   

    

}