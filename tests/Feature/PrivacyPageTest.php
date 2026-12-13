<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrivacyPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Do not depend on the .env in use. The page is exempt from tracking
        // here so that rendering it needs no database.
        config([
            'visitor-tracker.enabled' => true,
            'visitor-tracker.exclude.paths' => ['*'],
            'visitor-tracker.geolocation.enabled' => true,
            'visitor-tracker.geolocation.provider' => 'ip-api',
            'visitor-tracker.retention.days' => 90,
            'visitor-tracker.privacy.gdpr_safe_mode' => false,
            'visitor-tracker.privacy.anonymize_ip' => false,
            'visitor-tracker.privacy.respect_dnt' => true,
        ]);
    }

    public function test_discloses_default_tracking(): void
    {
        $this->get('/privacy')->assertOk()
            ->assertSee('<li>Your IP address</li>', false)
            ->assertSee('<strong>visitor_tracker</strong>', false)
            ->assertSee('ip-api.com')
            ->assertSee('Google Analytics')
            ->assertSee('more than 90 days old')
            ->assertDontSee('use tracking cookies')
            ->assertDontSee('store your IP address');
    }

    public function test_anonymized_ip(): void
    {
        config(['visitor-tracker.privacy.anonymize_ip' => true]);

        $this->get('/privacy')
            ->assertSee('A shortened IP address')
            ->assertDontSee('<li>Your IP address</li>', false)
            ->assertSee('sends your full IP address');
    }

    public function test_gdpr_safe_mode(): void
    {
        config(['visitor-tracker.privacy.gdpr_safe_mode' => true]);

        $this->get('/privacy')
            ->assertSee('country only')
            ->assertDontSee('<li>Your IP address</li>', false)
            ->assertDontSee('A shortened IP address')
            ->assertDontSee('<strong>visitor_tracker</strong>', false);
    }

    public function test_geolocation_disabled(): void
    {
        config(['visitor-tracker.geolocation.enabled' => false]);

        $this->get('/privacy')->assertDontSee('ip-api.com')->assertDontSee('approximate coordinates');
    }

    public function test_tracking_disabled(): void
    {
        config(['visitor-tracker.enabled' => false]);

        $this->get('/privacy')
            ->assertSee('currently turned off')
            ->assertDontSee('ip-api.com')
            ->assertDontSee('<strong>visitor_tracker</strong>', false);
    }
}
