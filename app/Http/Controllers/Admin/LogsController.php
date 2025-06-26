<?php

namespace App\Http\Controllers\Admin;

use App\Models\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogsController extends BaseAdminController
{
    protected string $modelClass = Log::class;
    protected string $viewPath = 'admin.pages.logs';
    protected array $displayNameFields = ['type'];
    protected bool $useLogs = false;

    protected function getFilters(Request $request, $query): void
    {
        if ($request->routeIs('admin.logs.load_logins')) {
            $query->whereIn('type', ['try_login', 'login']);
        } else {
            $query->whereNotIn('type', ['try_login', 'login']);
        }

        if ($id = $request->get('id')) {
            $query->where('id', $id);
        }

        if ($userId = $request->get('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($countryId = $request->get('country_id')) {
            $query->where('country_id', $countryId);
        }

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        if ($modelType = $request->get('model_type')) {
            $query->where('model_type', $modelType);
        }

        if ($title = $request->get('title')) {
            // Elasticsearch-based search (uncomment if enabled)
            // $idsArr = Log::query()->search($title)->keys()->toArray();
            // $query->whereIn('id', $idsArr);
            // Fallback to MySQL LIKE search
            $query->where(function ($q) use ($title) {
                $q->whereRaw("CONVERT(data_before USING utf8mb4) like ?", ['%"display_name":"%' . $title . '%'])
                    ->orWhereRaw("CONVERT(data_current USING utf8mb4) like ?", ['%"display_name":"%' . $title . '%']);
            });
        }

        if ($startDate = $request->get('start_date')) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate = $request->get('end_date')) {
            $query->whereDate('created_at', '<=', $endDate);
        }
    }

    protected function getExtraColumns(): array
    {
        return [
            'country_name' => fn($log) => $log->country->name ?? '-',
            'profile_image' => fn($log) => $log->user->profile_image ?? '',
            'title' => fn($log) => json_decode($log->data_current)->display_name ?? (json_decode($log->data_before)->display_name ?? '-'),
            'email' => fn($log) => $log->user->email ?? '-',
            'full_name' => fn($log) => $log->user->full_name ?? '-',
            'full_mobile_number' => fn($log) => $log->user->full_mobile_number ?? '-',
        ];
    }

    public function logins()
    {
        return view("{$this->viewPath}.logins");
    }

    public function view($id)
    {
        $data = Log::query()->findOrFail($id);
        return view("{$this->viewPath}.show", compact('data'));
    }
}
