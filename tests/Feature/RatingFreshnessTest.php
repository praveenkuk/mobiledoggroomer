<?php

namespace Tests\Feature;

use App\Models\County;
use App\Models\Groomer;
use App\Models\Town;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RatingFreshnessTest extends TestCase
{
    use RefreshDatabase;

    private function make(string $slug, array $o = []): Groomer
    {
        $county = County::firstOrCreate(['slug' => 'kent'], ['name' => 'Kent', 'listing_count' => 1]);
        $town = Town::firstOrCreate(['county_id' => $county->id, 'slug' => 'medway'], ['name' => 'Medway', 'listing_count' => 1]);

        return Groomer::create(array_merge([
            'county_id' => $county->id, 'town_id' => $town->id,
            'name' => ucwords(str_replace('-', ' ', $slug)), 'slug' => $slug,
            'google_place_id' => 'pid-'.$slug, 'lat' => 51.38, 'lng' => 0.52,
            'google_rating' => '4.8', 'google_review_count' => 40,
            'status' => 'unclaimed', 'source' => 'google_places_seed',
            'is_published' => true, 'tier' => 'free',
            'seeded_at' => '2026-12-01 10:00:00',
        ], $o));
    }

    public function test_reliable_rating_shows_score_as_of_date_and_google_link(): void
    {
        $this->make('good-groomer');

        $this->get('/kent/medway/good-groomer')->assertOk()
            ->assertSee('4.8')->assertSee('as of Dec 2026')
            ->assertSee('Read recent reviews on Google')
            ->assertSee('query_place_id=pid-good-groomer', false)
            ->assertDontSee('AggregateRating', false)
            ->assertSee('"@context":"https://schema.org"', false);
    }

    public function test_few_reviews_hide_the_star_score(): void
    {
        $this->make('new-groomer', ['google_rating' => '5.0', 'google_review_count' => 2]);

        $this->get('/kent/medway/new-groomer')->assertOk()
            ->assertSee('2 Google reviews so far')
            ->assertDontSee('>5.0<', false)->assertDontSee('5.0 ', false);
        $this->get('/kent/medway')->assertOk()->assertSee('2 Google reviews so far')->assertDontSee('>5.0<', false);
    }

    public function test_ranking_weights_rating_by_review_count_and_puts_unrated_last(): void
    {
        $this->make('five-from-two', ['google_rating' => '5.0', 'google_review_count' => 2]);
        $this->make('unrated', ['google_rating' => null, 'google_review_count' => null]);
        $this->make('four-eight-from-eighty', ['google_rating' => '4.8', 'google_review_count' => 80]);

        $slugs = Groomer::published()->orderedByQuality()->pluck('slug')->all();

        $this->assertSame(['four-eight-from-eighty', 'five-from-two', 'unrated'], $slugs);
    }

    public function test_owner_edit_stamps_updated_by_owner(): void
    {
        $user = User::factory()->create(['role' => 'groomer']);
        $g = $this->make('owned', ['status' => 'claimed', 'user_id' => $user->id, 'claimed_at' => now()]);

        $this->actingAs($user)->put("/account/listing/{$g->slug}", ['description' => 'Hello'])->assertRedirect();

        $this->assertNotNull($g->fresh()->owner_updated_at);
        $this->get('/kent/medway/owned')->assertSee('Updated by owner');
    }

    public function test_refresh_command_updates_hides_closed_and_supports_dry_run(): void
    {
        $this->make('open-one');
        $this->make('closed-one', ['google_rating' => '4.5', 'google_review_count' => 30]);
        config(['mdg.google_places_key' => 'test-key']);
        Http::fake([
            'places.googleapis.com/v1/places/pid-open-one' => Http::response(['rating' => 4.9, 'userRatingCount' => 55, 'businessStatus' => 'OPERATIONAL']),
            'places.googleapis.com/v1/places/pid-closed-one' => Http::response(['rating' => 4.5, 'userRatingCount' => 30, 'businessStatus' => 'CLOSED_PERMANENTLY']),
        ]);

        $this->artisan('mdg:refresh-google', ['--dry-run' => true, '--sleep-ms' => 0])->assertSuccessful();
        $this->assertSame('4.8', Groomer::where('slug', 'open-one')->first()->google_rating);
        $this->assertTrue(Groomer::where('slug', 'closed-one')->first()->is_published);

        $this->artisan('mdg:refresh-google', ['--sleep-ms' => 0])->assertSuccessful();

        $open = Groomer::where('slug', 'open-one')->first();
        $this->assertSame('4.9', $open->google_rating);
        $this->assertSame(55, $open->google_review_count);
        $this->assertNotNull($open->google_synced_at);
        $this->assertFalse(Groomer::where('slug', 'closed-one')->first()->is_published);
    }

    public function test_refresh_command_needs_a_key(): void
    {
        config(['mdg.google_places_key' => null]);
        $this->artisan('mdg:refresh-google')->assertFailed();
    }

    public function test_admin_claim_prospects_filter(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->make('prospect', ['website' => 'https://www.prospect.example', 'google_review_count' => 50]);
        $this->make('no-site', ['website' => null]);
        $this->make('few', ['website' => 'https://few.example', 'google_review_count' => 3]);

        $this->actingAs($admin)->get('/admin/listings?filter=outreach')->assertOk()
            ->assertSee('Prospect')->assertDontSee('No Site')->assertDontSee('Few');
    }
}
