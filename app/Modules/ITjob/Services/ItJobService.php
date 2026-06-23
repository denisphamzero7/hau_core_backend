<?php
namespace App\Modules\ITjob\Services;

use App\Modules\ITjob\Models\ItJob;
use App\Modules\ITjob\Exports\ItJobExport;
use App\Modules\ITjob\Imports\ItJobImport;
use App\Modules\Core\Services\MediaService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ItJobService
{
    public function __construct(private MediaService $mediaService) {}

    public function stats(array $filters): array
    {
        $base = ItJob::filter($filters);

        return [
            'total' => (clone $base)->count(),
            'active' => (clone $base)->where('status', 'published')->count(),
            'inactive' => (clone $base)->where('status', '!=', 'published')->count(),
        ];
    }

    public function index(array $filters, int $limit)
    {
        return ItJob::filter($filters)->paginate($limit);
    }

    public function show(ItJob $itJob): ItJob
    {
        return $itJob->load(['creator', 'editor']);
    }

    public function store(array $data): ItJob
    {
        try {
            return DB::transaction(function () use ($data) {
                $data['organization_id'] = $this->resolveCurrentOrganizationId();
                return ItJob::create($data);
            });
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function update(ItJob $itJob, array $data): ItJob
    {
        try {
            return DB::transaction(function () use ($itJob, $data) {
                $itJob->update($data);
                return $itJob;
            });
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function destroy(ItJob $itJob): void
    {
        try {
            DB::transaction(function () use ($itJob) {
                $itJob->delete();
            });
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function bulkDestroy(array $ids): void
    {
        try {
            DB::transaction(function () use ($ids) {
                ItJob::query()
                    ->where('organization_id', $this->resolveCurrentOrganizationId())
                    ->whereIn('id', $ids)
                    ->delete();
            });
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function bulkUpdateStatus(array $ids, string $status): void
    {
        try {
            DB::transaction(function () use ($ids, $status) {
                ItJob::query()
                    ->where('organization_id', $this->resolveCurrentOrganizationId())
                    ->whereIn('id', $ids)
                    ->update(['status' => $status]);
            });
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function changeStatus(ItJob $itJob, string $status): ItJob
    {
        try {
            return DB::transaction(function () use ($itJob, $status) {
                $itJob->update(['status' => $status]);
                return $itJob->load(['creator', 'editor']);
            });
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function export(array $filters): BinaryFileResponse
    {
        return Excel::download(new ItJobExport($filters), 'it_jobs.xlsx');
    }

    public function import($file): void
    {
        try {
            Excel::import(new ItJobImport($this->resolveCurrentOrganizationId()), $file);
        } catch (\Throwable $e) {
            report($e);
            throw $e;
        }
    }

    public function getById(int $id): ?ItJob
    {
        return ItJob::findOrFail($id);
    }

    private function resolveCurrentOrganizationId(): int
    {
        $organizationId = function_exists('getPermissionsTeamId') ? getPermissionsTeamId() : null;

        if (! is_numeric($organizationId) || (int) $organizationId <= 0) {
            throw new ModelNotFoundException('Không xác định được tổ chức làm việc hiện tại.');
        }

        return (int) $organizationId;
    }
}
