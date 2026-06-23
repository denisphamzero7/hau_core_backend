<?php
namespace App\Modules\ITjob\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Requests\FilterRequest;
use App\Modules\ITjob\Models\ItJob;
use App\Modules\ITjob\Requests\BulkDestroyItjobRequest;
use App\Modules\ITjob\Requests\BulkUpdateStatusItJobRequest;
use App\Modules\ITjob\Requests\ChangeStatusItJobRequest;
use App\Modules\ITjob\Requests\ImportItJobRequest;
use App\Modules\ITjob\Requests\StoreItJobRequets;
use App\Modules\ITjob\Requests\UpdateItJobRequest;
use App\Modules\ITjob\Resources\ItJobCollection;
use App\Modules\ITjob\Resources\ItJobResource;
use App\Modules\ITjob\Services\ItJobService;

/**
 * @group ITJob - IT Job
 * @header X-Organization-Id ID tổ chức cần làm việc (bắt buộc với endpoint yêu cầu auth). Example: 1
 *
 * Quản lý công việc IT: danh sách, chi tiết, tạo, cập nhật, xóa, thao tác hàng loạt, import/export
 */
class ItJobController extends Controller
{
    public function __construct(private ItJobService $itJobService) {}

    /**
     * Thống kê công việc IT
     *
     * Tổng số, đang xuất bản (published), không xuất bản (draft, archived). Áp dụng cùng bộ lọc với index.
     *
     * @queryParam search string Từ khóa tìm kiếm (tên). Example: Java
     * @queryParam status string Lọc theo trạng thái: draft, published, archived.
     * @queryParam sort_by string Sắp xếp theo: id, name, created_at. Example: created_at
     * @queryParam sort_order string Thứ tự: asc, desc. Example: desc
     * @queryParam limit integer Số bản ghi mỗi trang (1-100). Example: 10
     *
     * @response 200 {"success": true, "data": {"total": 10, "active": 5, "inactive": 5}}
     */
    public function stats(FilterRequest $request)
    {
        return $this->success($this->itJobService->stats($request->all()));
    }

    /**
     * Danh sách công việc IT
     *
     * Lấy danh sách có phân trang, lọc và sắp xếp.
     *
     * @queryParam search string Từ khóa tìm kiếm (tên). Example: Java
     * @queryParam status string Lọc theo trạng thái: draft, published, archived.
     * @queryParam sort_by string Sắp xếp theo: id, name, created_at. Example: created_at
     * @queryParam sort_order string Thứ tự: asc, desc. Example: desc
     * @queryParam limit integer Số bản ghi mỗi trang (1-100). Example: 10
     *
     * @apiResourceCollection App\Modules\ITjob\Resources\ItJobCollection
     *
     * @apiResourceModel App\Modules\ITjob\Models\ItJob paginate=10
     *
     * @apiResourceAdditional success=true
     */
    public function index(FilterRequest $request)
    {
        $itJobs = $this->itJobService->index($request->all(), (int) ($request->limit ?? 10));

        return $this->successCollection(new ItJobCollection($itJobs));
    }

    /**
     * Chi tiết công việc IT
     *
     * @urlParam itJob integer required ID công việc. Example: 1
     *
     * @apiResource App\Modules\ITjob\Resources\ItJobResource
     *
     * @apiResourceModel App\Modules\ITjob\Models\ItJob
     *
     * @apiResourceAdditional success=true
     */
    public function show(ItJob $itJob)
    {
        $itJob = $this->itJobService->show($itJob);

        return $this->successResource(new ItJobResource($itJob));
    }

    /**
     * Tạo công việc IT mới
     *
     * @bodyParam name string required Tên công việc. Example: Java Developer
     * @bodyParam description string Mô tả công việc. Example: Tìm kiếm Java developer...
     * @bodyParam status string required Trạng thái: draft, published, archived. Example: draft
     * @bodyParam sort_order integer Thứ tự sắp xếp. Example: 1
     *
     * @apiResource App\Modules\ITjob\Resources\ItJobResource status=201
     *
     * @apiResourceModel App\Modules\ITjob\Models\ItJob
     *
     * @apiResourceAdditional success=true message="Công việc IT đã được tạo thành công!"
     */
    public function store(StoreItJobRequets $request)
    {
        $itJob = $this->itJobService->store($request->validated());

        return $this->successResource(new ItJobResource($itJob), 'Công việc IT đã được tạo thành công!', 201);
    }

    /**
     * Cập nhật công việc IT
     *
     * @urlParam itJob integer required ID công việc. Example: 1
     *
     * @bodyParam name string Tên công việc.
     * @bodyParam description string Mô tả công việc.
     * @bodyParam status string Trạng thái: draft, published, archived.
     * @bodyParam sort_order integer Thứ tự sắp xếp.
     *
     * @apiResource App\Modules\ITjob\Resources\ItJobResource
     *
     * @apiResourceModel App\Modules\ITjob\Models\ItJob
     *
     * @apiResourceAdditional success=true message="Công việc IT đã được cập nhật!"
     */
    public function update(UpdateItJobRequest $request, ItJob $itJob)
    {
        $itJob = $this->itJobService->update($itJob, $request->validated());

        return $this->successResource(new ItJobResource($itJob), 'Công việc IT đã được cập nhật!');
    }

    /**
     * Xóa công việc IT
     *
     * @urlParam itJob integer required ID công việc. Example: 1
     *
     * @response 200 {"success": true, "message": "Công việc IT đã được xóa thành công!"}
     */
    public function destroy(ItJob $itJob)
    {
        $this->itJobService->destroy($itJob);

        return $this->success(null, 'Công việc IT đã được xóa thành công!');
    }

    /**
     * Xóa hàng loạt công việc IT
     *
     * @bodyParam ids array required Danh sách ID. Example: [1, 2, 3]
     *
     * @response 200 {"success": true, "message": "Đã xóa thành công các công việc IT được chọn!"}
     */
    public function bulkDestroy(BulkDestroyItjobRequest $request)
    {
        $this->itJobService->bulkDestroy($request->ids);

        return $this->success(null, 'Đã xóa thành công các công việc IT được chọn!');
    }

    /**
     * Cập nhật trạng thái hàng loạt công việc IT
     *
     * @bodyParam ids array required Danh sách ID. Example: [1, 2, 3]
     * @bodyParam status string required Trạng thái: draft, published, archived. Example: published
     *
     * @response 200 {"success": true, "message": "Cập nhật trạng thái thành công các công việc IT được chọn!"}
     */
    public function bulkUpdateStatus(BulkUpdateStatusItJobRequest $request)
    {
        $this->itJobService->bulkUpdateStatus($request->ids, $request->status);

        return $this->success(null, 'Cập nhật trạng thái thành công các công việc IT được chọn!');
    }

    /**
     * Xuất danh sách công việc IT
     *
     * Áp dụng cùng bộ lọc với index. Xuất ra các trường: id, name, description, status, sort_order, created_by, updated_by, created_at, updated_at.
     *
     * @queryParam search string Từ khóa tìm kiếm (tên).
     * @queryParam status string Lọc theo trạng thái: draft, published, archived.
     * @queryParam sort_by string Sắp xếp theo: id, name, created_at.
     * @queryParam sort_order string Thứ tự: asc, desc.
     */
    public function export(FilterRequest $request)
    {
        return $this->itJobService->export($request->all());
    }

    /**
     * Nhập danh sách công việc IT
     *
     * Cột bắt buộc: name. Cột không bắt buộc: description, status (mặc định "published"), sort_order.
     *
     * @bodyParam file file required File Excel (xlsx, xls, csv). Cột theo chuẩn export.
     *
     * @response 200 {"success": true, "message": "Import công việc IT thành công."}
     */
    public function import(ImportItJobRequest $request)
    {
        $this->itJobService->import($request->file('file'));

        return $this->success(null, 'Import công việc IT thành công.');
    }

    /**
     * Thay đổi trạng thái công việc IT
     *
     * @urlParam itJob integer required ID công việc. Example: 1
     *
     * @bodyParam status string required Trạng thái mới: draft, published, archived. Example: published
     *
     * @apiResource App\Modules\ITjob\Resources\ItJobResource
     *
     * @apiResourceModel App\Modules\ITjob\Models\ItJob
     *
     * @apiResourceAdditional success=true message="Cập nhật trạng thái thành công!"
     */
    public function changeStatus(ChangeStatusItJobRequest $request, ItJob $itJob)
    {
        $itJob = $this->itJobService->changeStatus($itJob, $request->status);

        return $this->successResource(new ItJobResource($itJob), 'Cập nhật trạng thái thành công!');
    }
}
