<?php

namespace Tests\Feature;

use App\Mail\BusinessApproved;
use App\Mail\BusinessRejected;
use App\Mail\NewBusinessSubmission;
use App\Models\BusinessSubmission;
use App\Models\County;
use App\Models\Groomer;
use App\Models\Town;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContentAndSubmissionsTest extends TestCase
{
    use RefreshDatabase;

    private function base(): array
    {
        $county = County::firstOrCreate(['slug' => 'kent'], ['name' => 'Kent', 'listing_count' => 1]);
        $town = Town::firstOrCreate(['county_id' => $county->id, 'slug' => 'medway'], ['name' => 'Medway', 'listing_count' => 1]);

        return [$county, $town];
    }

    private function groomer(array $o = []): Groomer
    {
        [$county, $town] = $this->base();

        return Groomer::create(array_merge([
            'county_id' => $county->id, 'town_id' => $town->id, 'name' => 'The Bubbly Paw', 'slug' => 'the-bubbly-paw',
            'google_place_id' => 'pid1', 'lat' => 51.38, 'lng' => 0.52, 'phone' => '07123 456789',
            'google_rating' => '4.8', 'google_review_count' => 40, 'status' => 'unclaimed',
            'source' => 'google_places_seed', 'is_published' => true, 'tier' => 'free',
        ], $o));
    }

    private function payload(array $o = []): array
    {
        [$county] = $this->base();

        return array_merge([
            'business_name' => 'Waggy Tails Mobile Grooming', 'business_email' => 'owner@waggy.example',
            'phone' => '07700 900123', 'postcode' => 'ME4 4AA', 'county_id' => $county->id, 'area' => 'Chatham',
            'coverage' => 'Chatham, Rochester and Gillingham', 'consent' => '1',
            'services' => ['Full groom'], 'description' => 'Friendly groomer.',
        ], $o);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_county_and_town_pages_show_intro_data_and_faqs(): void
    {
        $this->groomer();

        $this->get('/kent')->assertOk()
            ->assertSee('Mobile dog grooming in Kent')
            ->assertSee('Kent stretches from the Thames estuary')
            ->assertSee('Right now 1 mobile dog groomer is listed across Kent')
            ->assertSee('"@type":"FAQPage"', false);

        $this->get('/kent/medway')->assertOk()
            ->assertSee('Mobile dog grooming in Medway')
            ->assertSee('One mobile dog groomer is listed for Medway in Kent.')
            ->assertSee('What is a mobile dog groomer?')
            ->assertSee('"@type":"FAQPage"', false);
    }

    public function test_every_county_has_copy(): void
    {
        $slugs = array_keys(config('county_content.counties'));
        $this->assertCount(25, $slugs);
        foreach (config('county_content.counties') as $slug => $c) {
            $this->assertNotEmpty($c['intro'], $slug);
            $this->assertCount(2, $c['faqs'], $slug);
        }
        $this->assertSame(
            ['berkshire', 'buckinghamshire', 'cambridgeshire', 'cheshire', 'city-of-bristol', 'devon', 'essex', 'greater-london', 'greater-manchester', 'hampshire', 'hertfordshire', 'kent', 'lancashire', 'leicestershire', 'merseyside', 'norfolk', 'nottinghamshire', 'oxfordshire', 'south-yorkshire', 'suffolk', 'surrey', 'tyne-and-wear', 'warwickshire', 'west-midlands', 'west-yorkshire'],
            collect($slugs)->sort()->values()->all()
        );
    }

    public function test_add_business_form_validates_and_saves_and_emails_admin(): void
    {
        Mail::fake();
        $this->get('/add-business')->assertOk()->assertSee('Add your mobile grooming business');

        $this->post('/add-business', $this->payload(['postcode' => 'nonsense', 'consent' => null]))
            ->assertSessionHasErrors(['postcode', 'consent']);
        $this->assertSame(0, BusinessSubmission::count());

        $this->post('/add-business', $this->payload())->assertRedirect('/add-business');

        $s = BusinessSubmission::first();
        $this->assertSame('pending', $s->status);
        $this->assertSame('ME4 4AA', $s->postcode);
        Mail::assertSent(NewBusinessSubmission::class);
    }

    public function test_add_business_honeypot_and_county_rule(): void
    {
        $this->post('/add-business', $this->payload(['website_url' => 'spam']))->assertRedirect('/add-business');
        $this->assertSame(0, BusinessSubmission::count());

        $this->post('/add-business', $this->payload(['county_id' => null, 'county_other' => null]))
            ->assertSessionHasErrors('county_other');
        $this->post('/add-business', $this->payload(['county_id' => null, 'county_other' => 'Cornwall']))->assertRedirect();
        $this->assertSame('Cornwall', BusinessSubmission::first()->county_other);
    }

    public function test_admin_approval_creates_published_owner_listing_without_exact_location(): void
    {
        Mail::fake();
        Http::fake(['api.postcodes.io/*' => Http::response(['result' => ['latitude' => 51.38412, 'longitude' => 0.52391]])]);
        [$county, $town] = $this->base();
        $this->post('/add-business', $this->payload());
        $s = BusinessSubmission::first();

        $this->actingAs($this->admin())->post("/admin/submissions/{$s->id}/approve", ['county_id' => $county->id, 'town_id' => $town->id])
            ->assertSessionHas('status');

        $g = Groomer::where('name', 'Waggy Tails Mobile Grooming')->first();
        $this->assertNotNull($g);
        $this->assertSame('claimed', $g->status);
        $this->assertSame('self_registered', $g->source);
        $this->assertTrue($g->is_published);
        $this->assertSame('waggy-tails-mobile-grooming', $g->slug);
        $this->assertEquals(51.38, (float) $g->lat); // rounded, never the exact postcode point
        $this->assertSame('approved', $s->fresh()->status);
        $this->assertSame('groomer', User::where('email', 'owner@waggy.example')->first()->role);
        Mail::assertSent(BusinessApproved::class);

        $page = $this->get('/kent/medway/waggy-tails-mobile-grooming');
        $page->assertOk()->assertSee('Added by owner')->assertDontSee('data-map', false)->assertDontSee('Read recent reviews on Google');
    }

    public function test_slug_collision_and_guards(): void
    {
        Mail::fake();
        Http::fake(['api.postcodes.io/*' => Http::response([], 404)]);
        [$county, $town] = $this->base();
        $this->groomer(['name' => 'Waggy Tails Mobile Grooming', 'slug' => 'waggy-tails-mobile-grooming', 'google_place_id' => 'x']);
        $this->post('/add-business', $this->payload());
        $s = BusinessSubmission::first();
        $admin = $this->admin();

        $this->actingAs($admin)->post("/admin/submissions/{$s->id}/approve", [])->assertSessionHasErrors('county_id');

        $this->post("/admin/submissions/{$s->id}/approve", ['county_id' => $county->id, 'town_id' => $town->id]);
        $this->assertDatabaseHas('groomers', ['slug' => 'waggy-tails-mobile-grooming-medway']);

        // Handled once only
        $this->post("/admin/submissions/{$s->id}/approve", ['county_id' => $county->id])->assertSessionHas('error');
        $this->assertSame(1, Groomer::where('source', 'self_registered')->count());
    }

    public function test_reject_and_permissions(): void
    {
        Mail::fake();
        $this->post('/add-business', $this->payload());
        $s = BusinessSubmission::first();

        $this->actingAs(User::factory()->create(['role' => 'groomer']))->get('/admin/submissions')->assertNotFound();

        $this->actingAs($this->admin())->get('/admin/submissions')->assertOk()->assertSee('Waggy Tails Mobile Grooming');
        $this->post("/admin/submissions/{$s->id}/reject")->assertSessionHas('status');
        $this->assertSame('rejected', $s->fresh()->status);
        Mail::assertSent(BusinessRejected::class);
        $this->assertSame(0, Groomer::count());
    }

    public function test_admin_sees_possible_duplicate_by_phone(): void
    {
        $this->groomer(['name' => 'Totally Different Name', 'slug' => 'tdn', 'phone' => '07700 900 123', 'google_place_id' => 'dup']);
        $this->post('/add-business', $this->payload());

        $this->actingAs($this->admin())->get('/admin/submissions')->assertSee('This may already be listed')->assertSee('Totally Different Name');
    }
}
