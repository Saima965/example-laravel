<?php

namespace App\Http\Controllers\SystemAdmin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organization;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $organizationContext = session('system_admin.organization_context', 'all');
        $organizationId = is_numeric($organizationContext) ? (int) $organizationContext : null;
        $isUnassignedContext = $organizationContext === 'unassigned';

        $organizationQuery = fn () => Organization::query()
            ->when($organizationId !== null, fn ($query) => $query->whereKey($organizationId))
            ->when($isUnassignedContext, fn ($query) => $query->whereRaw('1 = 0'));
        $eventQuery = fn () => Event::query()
            ->when($organizationId !== null, fn ($query) => $query->where('organization_id', $organizationId))
            ->when($isUnassignedContext, fn ($query) => $query->whereNull('organization_id'));

        $organizationContextName = match (true) {
            $organizationId !== null => Organization::whereKey($organizationId)->value('name') ?? 'Selected organization',
            $isUnassignedContext => 'Users without organization',
            default => 'All organizations',
        };

        $stats = [
            'organizations' => $organizationQuery()->count(),
            'users' => User::query()
                ->when($organizationId !== null, fn ($query) => $query->where('organization_id', $organizationId))
                ->when($isUnassignedContext, fn ($query) => $query->whereNull('organization_id'))
                ->count(),
            'events' => $eventQuery()->count(),
            'upcomingEvents' => $eventQuery()
                ->whereDate('event_date', '>=', today())
                ->count(),
            'pendingRequests' => Organization::where('status', 'pending')->count(),
            'registrations' => DB::table('event_registrations')
                ->whereIn('event_id', $eventQuery()->select('id'))
                ->count(),
        ];

        $firstMonth = CarbonImmutable::now()->startOfMonth()->subMonths(5);
        $lastMonth = CarbonImmutable::now()->endOfMonth();
        $monthExpression = match (DB::connection()->getDriverName()) {
            'sqlite' => "strftime('%Y-%m', created_at)",
            'pgsql' => "to_char(created_at, 'YYYY-MM')",
            default => "DATE_FORMAT(created_at, '%Y-%m')",
        };
        $monthlyEventCounts = $eventQuery()
            ->selectRaw("{$monthExpression} as month, COUNT(*) as total")
            ->whereBetween('created_at', [$firstMonth, $lastMonth])
            ->groupBy('month')
            ->pluck('total', 'month');

        $chartMonths = collect(range(0, 5))
            ->map(fn (int $offset) => $firstMonth->addMonths($offset));
        $eventChart = [
            'labels' => $chartMonths->map(fn (CarbonImmutable $month) => $month->format('M Y'))->all(),
            'values' => $chartMonths->map(fn (CarbonImmutable $month) => (int) $monthlyEventCounts->get($month->format('Y-m'), 0))->all(),
        ];

        $organizationStatuses = $organizationQuery()
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->orderBy('status')
            ->get();
        $statusChart = [
            'labels' => $organizationStatuses->map(fn ($organization) => str($organization->status)->headline()->toString())->all(),
            'values' => $organizationStatuses->map(fn ($organization) => (int) $organization->total)->all(),
        ];

        $pendingRequests = Organization::query()
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get(['id', 'name', 'status', 'created_at']);
        $recentEvents = $eventQuery()
            ->with(['organization:id,name', 'category:id,name'])
            ->latest()
            ->limit(5)
            ->get(['id', 'organization_id', 'category_id', 'title', 'cover_image_path', 'event_date', 'status', 'created_at'])
            ->each(fn (Event $event) => $event->setAttribute(
                'cover_image_url',
                $event->cover_image_path && Storage::disk('public')->exists($event->cover_image_path)
                ? asset('storage/'.$event->cover_image_path)
                : null
            ));
        $organizations = Organization::query()
            ->where('status', 'approved')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('system-admin.dashboard', compact(
            'stats',
            'eventChart',
            'statusChart',
            'pendingRequests',
            'recentEvents',
            'organizations',
            'organizationContext',
            'organizationContextName'
        ));
    }
}
