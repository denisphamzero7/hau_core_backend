<?php

namespace App\Modules\Resumes\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Core\Requests\FilterRequest;
use App\Models\Company;
use App\Modules\Resumes\Services\CompaniesService;
use App\Http\Requests\StoreCompaniesRequest;
use App\Http\Requests\UpdateCompaniesRequest;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\Request;

class CompaniesController extends Controller
{
    public function __construct(protected CompaniesService $companiesService) {}

    public function index(Request $request)
    {
        // Sử dụng $request->all() làm filters
        $items = $this->companiesService->index($request->all(), (int) ($request->limit ?? 15));

        // Trả về Resource Collection
        return $this->successCollection(CompanyResource::collection($items));
    }

    public function show(Company $company)
    {  
        $company = $this->companiesService->show($company);

        return $this->successResource(new CompanyResource($company));
    }

    public function store(StoreCompaniesRequest $request)
    {
        $company = $this->companiesService->store($request->validated());

        return $this->successResource(new CompanyResource($company), 'Tạo công ty thành công!', 201);
    }

    public function update(UpdateCompaniesRequest $request, Company $company)
    {
        $company = $this->companiesService->update($company, $request->validated());

        return $this->successResource(new CompanyResource($company), 'Cập nhật công ty thành công!');
    }

    public function destroy(Company $company)
    {
        $this->companiesService->destroy($company);

        return $this->success(null, 'Xóa công ty thành công!');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        
        $this->companiesService->bulkDestroy($request->ids);

        return $this->success(null, 'Xóa hàng loạt công ty thành công!');
    }

    public function export(Request $request)
    {
        $fileName = 'companies_export_' . date('Y_m_d_H_i_s') . '.xlsx';
        
        return $this->companiesService->export($request->all(), $fileName);
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xlsx,csv,xls']);

        $this->companiesService->import($request->file('file'));

        return $this->success(null, 'Import dữ liệu công ty thành công.');
    }
}