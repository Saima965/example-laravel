<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HomepageSection;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function index(): View
    {
        $sections = HomepageSection::ordered();

        $heroSection = $this->section('hero', $sections);
        $eventSearchSection = $this->section('event_search', $sections);
        $upcomingSection = $this->section('upcoming_events', $sections);
        $whyChooseSection = $this->section('why_choose', $sections);
        $organizerSection = $this->section('organizer', $sections);
        $statisticsSection = $this->section('statistics', $sections);
        $ctaSection = $this->section('cta', $sections);
        $footerSection = $this->section('footer', $sections);

        $upcomingEventQuery = Event::query()
            ->with(['organization', 'category'])
            ->where('status', '!=', 'draft')
            ->whereDate('event_date', '>=', today())
            ->orderBy('event_date')
            ->orderByRaw('CASE WHEN COALESCE(event_start_time, event_time) IS NULL THEN 1 ELSE 0 END')
            ->orderByRaw('COALESCE(event_start_time, event_time) ASC')
            ->orderBy('id');

        $featuredEvent = (clone $upcomingEventQuery)->first();

        $configuredFeaturedEventId = $heroSection?->getSetting('featured_event_id');

        if (! empty($configuredFeaturedEventId)) {
            $configuredFeaturedEvent = Event::query()
                ->with(['organization', 'category'])
                ->whereKey($configuredFeaturedEventId)
                ->first();

            if ($configuredFeaturedEvent) {
                $featuredEvent = $configuredFeaturedEvent;
            }
        }

        $carouselQuery = clone $upcomingEventQuery;

        if ($featuredEvent && (clone $upcomingEventQuery)->count() >= 4) {
            $carouselQuery->where('id', '!=', $featuredEvent->id);
        }

        $upcomingEvents = $carouselQuery->limit((int) ($upcomingSection?->getSetting('display_limit', 12) ?? 12))->get();

        $withCoverImageUrl = static function (?Event $event): ?Event {
            if (! $event) {
                return null;
            }

            $event->setAttribute(
                'cover_image_url',
                $event->cover_image_path && Storage::disk('public')->exists($event->cover_image_path)
                ? asset('storage/'.$event->cover_image_path)
                : null
            );

            return $event;
        };

        $featuredEvent = $withCoverImageUrl($featuredEvent);
        $upcomingEvents->each($withCoverImageUrl);

        $stats = [
            'totalEvents' => Event::count(),
            'approvedOrganizations' => Organization::where('status', 'approved')->count(),
            'registeredParticipants' => DB::table('event_registrations')->count(),
            'upcomingEvents' => Event::where('status', '!=', 'draft')->whereDate('event_date', '>=', now()->toDateString())->count(),
        ];

        return view('welcome', compact(
            'sections',
            'heroSection',
            'eventSearchSection',
            'upcomingSection',
            'whyChooseSection',
            'organizerSection',
            'statisticsSection',
            'ctaSection',
            'footerSection',
            'featuredEvent',
            'upcomingEvents',
            'stats',
        ));
    }

    protected function section(string $key, $sections): HomepageSection
    {
        return $sections->get($key) ?? new HomepageSection(HomepageSection::getDefault($key));
    }
}
