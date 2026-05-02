<?php

namespace App\Modules\Companies\Services;

use App\Modules\Companies\Exports\CompaniesExport;
use App\Modules\Companies\Imports\CompaniesImport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CompaniesService
{
    public function index(array $filters, int $limit)
    {
        return Company::query()
            ->with(['user']) // Chỉ load relation user (người tạo/chủ sở hữu)
            ->filter($filters)
            ->paginate($limit);
    }

    public function show(Company $company): Company
    {
        return $company->load(['user']);
    }

    public function store(array $validated): Company
    {
        return Company::create($validated)->load(['user']);
    }

    public function update(Company $company, array $validated): Company
    {
        $company->update($validated);

        return $company->load(['user']);
    }

    public function destroy(Company $company): void
    {
        // Nếu công ty có logo thì có thể thêm logic xóa file ở ổ cứng tại đây trước khi delete
        $company->delete();
    }

    public function bulkDestroy(array $ids): void
    {
        Company::whereIn('id', $ids)->delete();
    }

    public function export(array $filters, string $fileName): BinaryFileResponse
    {
        return Excel::download(new CompaniesExport(Company::class, $filters), $fileName);
    }

    public function import($file): void
    {
        Excel::import(new CompaniesImport(Company::class), $file);
    }
}