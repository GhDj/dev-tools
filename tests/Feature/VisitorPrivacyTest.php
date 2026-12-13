<?php

namespace Tests\Feature;

use Ghdj\VisitorTracker\Models\Visit;
use Ghdj\VisitorTracker\Models\Visitor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class VisitorPrivacyTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36';

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        config([
            'visitor-tracker.enabled' => true,
            'visitor-tracker.geolocation.enabled' => false,
            'visitor-tracker.privacy.gdpr_safe_mode' => true,
            'visitor-tracker.retention.days' => 90,
        ]);
    }

    private function visitorFrom(int $daysAgo, array $visitsDaysAgo): Visitor
    {
        $visitor = Visitor::create(['session_id' => fake()->uuid()]);
        $visitor->forceFill(['created_at' => now()->subDays($daysAgo)])->save();

        foreach ($visitsDaysAgo as $days) {
            $visit = $visitor->visits()->create(['url' => 'https://example.com', 'path' => '/', 'method' => 'GET']);
            $visit->forceFill(['created_at' => now()->subDays($days)])->save();
        }

        return $visitor;
    }

    public function test_safe_mode_is_the_default(): void
    {
        $this->assertStringContainsString("env('VISITOR_TRACKER_GDPR_SAFE', true)", file_get_contents(config_path('visitor-tracker.php')));
    }

    public function test_visit_is_stored_without_personal_data(): void
    {
        $this->withHeader('User-Agent', self::BROWSER)->get('/privacy')->assertOk()->assertCookieMissing('visitor_tracker');

        $visitor = Visitor::sole();
        $this->assertNull($visitor->ip);
        $this->assertNull($visitor->user_agent);
        $this->assertSame(1, $visitor->visits()->count());
    }

    public function test_old_tracking_cookie_is_removed(): void
    {
        $this->withCookie('visitor_tracker', 'old-id')->get('/privacy')->assertCookieExpired('visitor_tracker');
    }

    public function test_tracking_cookie_is_kept_outside_safe_mode(): void
    {
        config(['visitor-tracker.privacy.gdpr_safe_mode' => false]);
        $response = $this->withCookie('visitor_tracker', 'old-id')->get('/privacy');
        $this->assertNull($response->getCookie('visitor_tracker', false));
    }

    public function test_old_records_are_deleted_once_a_day(): void
    {
        $gone = $this->visitorFrom(120, [120, 91]);
        $returning = $this->visitorFrom(120, [120, 10]);
        $recent = $this->visitorFrom(89, [89]);

        $this->get('/privacy');

        $this->assertNull(Visitor::find($gone->id));
        $this->assertSame(1, $returning->visits()->count());
        $this->assertSame(1, $recent->visits()->count());

        $later = $this->visitorFrom(120, [120]);
        $this->get('/privacy');
        $this->assertNotNull(Visitor::find($later->id));

        $this->travel(25)->hours();
        $this->get('/privacy');
        $this->assertNull(Visitor::find($later->id));
    }

    public function test_records_are_kept_without_a_retention_period(): void
    {
        config(['visitor-tracker.retention.days' => 0]);
        $this->visitorFrom(400, [400]);

        $this->get('/privacy');

        $this->assertSame(1, Visit::count());
    }

    public function test_google_analytics_waits_for_consent(): void
    {
        foreach (['/', '/tools/json', '/tools/code-editor'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();

            $this->assertDoesNotMatchRegularExpression('/<script[^>]+googletagmanager/', $html, $url);
            $this->assertStringContainsString('id="analytics-consent"', $html, $url);
        }
    }
}
