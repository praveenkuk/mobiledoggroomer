<?php

namespace Tests\Feature;

use App\Mail\ClaimApproved;
use App\Mail\NewClaimRequest;
use App\Mail\NewEnquiry;
use App\Models\ClaimRequest;
use App\Models\County;
use App\Models\Groomer;
use App\Models\Lead;
use App\Models\Town;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LaunchFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function groomer(array $overrides = []): Groomer
    {
        $county = County::firstOrCreate(['slug' => 'kent'], ['name' => 'Kent', 'listing_count' => 1]);
        $town = Town::firstOrCreate(['county_id' => $county->id, 'slug' => 'medway'], ['name' => 'Medway', 'listing_count' => 1]);

        return Groomer::create(array_merge([
            'county_id' => $county->id,
            'town_id' => $town->id,
            'name' => 'The Bubbly Paw',
            'slug' => 'the-bubbly-paw',
            'lat' => 51.38, 'lng' => 0.52,
            'google_rating' => '4.8', 'google_review_count' => 20,
            'status' => 'unclaimed', 'source' => 'google_places_seed',
            'is_published' => true, 'tier' => 'free',
        ], $overrides));
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_public_and_legal_pages_load(): void
    {
        $g = $this->groomer();

        foreach (['/', '/privacy', '/terms', '/cookies', '/contact', '/login', '/forgot-password', '/claim', '/search?location=medway', '/kent', '/kent/medway', '/kent/medway/the-bubbly-paw'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/kent/medway/the-bubbly-paw')->assertSee('data-map', false);
    }

    public function test_sitemap_lists_directory_urls(): void
    {
        $this->groomer();

        $this->get('/sitemap.xml')->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('/kent/medway/the-bubbly-paw', false)
            ->assertSee('/privacy', false);
    }

    public function test_admin_area_is_hidden_from_everyone_but_admins(): void
    {
        $this->get('/admin')->assertRedirect('/login');

        $groomer = User::factory()->create(['role' => 'groomer']);
        $this->actingAs($groomer)->get('/admin')->assertNotFound();
        $this->actingAs($groomer)->get('/admin/claims')->assertNotFound();

        $this->actingAs($this->admin())->get('/admin')->assertOk();
    }

    public function test_login_redirects_by_role_and_rejects_bad_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'password' => 'correct-horse-battery']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $admin->email, 'password' => 'correct-horse-battery'])->assertRedirect('/admin');
    }

    public function test_claim_submission_emails_the_admin(): void
    {
        Mail::fake();
        $g = $this->groomer();

        $this->post('/claim', [
            'business_name' => 'The Bubbly Paw', 'business_email' => 'owner@example.com', 'phone' => '07123456789',
            'postcode' => 'me4 4aa', 'coverage' => 'Medway', 'groomer_id' => $g->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('claim_requests', ['business_email' => 'owner@example.com', 'postcode' => 'ME4 4AA']);
        Mail::assertSent(NewClaimRequest::class, fn ($m) => $m->hasTo(config('mdg.notify_email')));
    }

    public function test_approving_a_claim_creates_an_owner_and_links_the_listing(): void
    {
        Mail::fake();
        $g = $this->groomer(['phone' => '01634 000000']);
        $claim = ClaimRequest::create([
            'groomer_id' => $g->id, 'business_name' => 'The Bubbly Paw', 'business_email' => 'owner@example.com',
            'phone' => '07123 456789', 'postcode' => 'ME4 4AA', 'coverage' => 'Medway',
        ]);

        $this->actingAs($this->admin())->post("/admin/claims/{$claim->id}/approve")->assertSessionHas('status');

        $owner = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertSame('groomer', $owner->role);
        $g->refresh();
        $this->assertSame($owner->id, $g->user_id);
        $this->assertSame('claimed', $g->status);
        $this->assertSame('07123 456789', $g->phone);
        $this->assertSame('approved', $claim->fresh()->status);
        Mail::assertSent(ClaimApproved::class, fn ($m) => $m->hasTo('owner@example.com') && $m->setPasswordUrl !== null);
    }

    public function test_an_already_claimed_listing_cannot_be_claimed_again(): void
    {
        Mail::fake();
        $owner = User::factory()->create(['role' => 'groomer']);
        $g = $this->groomer(['status' => 'claimed', 'user_id' => $owner->id]);
        $claim = ClaimRequest::create([
            'groomer_id' => $g->id, 'business_name' => 'x', 'business_email' => 'other@example.com',
            'phone' => '07123456789', 'postcode' => 'ME4 4AA', 'coverage' => 'x',
        ]);

        $this->actingAs($this->admin())->post("/admin/claims/{$claim->id}/approve")->assertSessionHas('error');
        $this->assertSame('pending', $claim->fresh()->status);
        $this->assertDatabaseMissing('users', ['email' => 'other@example.com']);
    }

    public function test_enquiry_goes_to_admin_and_to_a_claimed_groomer_only(): void
    {
        Mail::fake();
        $owner = User::factory()->create(['role' => 'groomer']);
        $g = $this->groomer(['status' => 'claimed', 'user_id' => $owner->id, 'email' => 'groomer@example.com']);

        $this->post('/kent/medway/the-bubbly-paw/enquire', [
            'owner_name' => 'Sam', 'contact' => '07111 222333', 'owner_postcode' => 'me4 1aa', 'notes' => 'Poodle',
        ])->assertRedirect();

        $this->assertSame(1, Lead::count());
        Mail::assertSent(NewEnquiry::class, 2);
        Mail::assertSent(NewEnquiry::class, fn ($m) => $m->hasTo('groomer@example.com') && $m->forGroomer);
    }

    public function test_enquiry_for_unclaimed_listing_is_not_sent_to_anyone_but_the_admin(): void
    {
        Mail::fake();
        $this->groomer(['email' => 'scraped@example.com']);

        $this->post('/kent/medway/the-bubbly-paw/enquire', [
            'owner_name' => 'Sam', 'contact' => 'sam@example.com', 'owner_postcode' => 'ME4 1AA',
        ])->assertRedirect();

        Mail::assertSent(NewEnquiry::class, 1);
        Mail::assertNotSent(NewEnquiry::class, fn ($m) => $m->hasTo('scraped@example.com'));
    }

    public function test_owner_can_edit_only_their_own_listing(): void
    {
        $owner = User::factory()->create(['role' => 'groomer']);
        $other = User::factory()->create(['role' => 'groomer']);
        $g = $this->groomer(['status' => 'claimed', 'user_id' => $owner->id]);

        $this->actingAs($other)->get("/account/listing/{$g->slug}")->assertNotFound();
        $this->actingAs($other)->put("/account/listing/{$g->slug}", ['description' => 'hijack'])->assertNotFound();

        $this->actingAs($owner)->get("/account/listing/{$g->slug}")->assertOk();
        $this->actingAs($owner)->put("/account/listing/{$g->slug}", [
            'description' => 'Friendly van groomer.', 'phone' => '07123 456789', 'website' => 'https://example.com',
            'email' => 'me@example.com', 'service_radius_miles' => 15, 'services' => ['Full groom', 'Nail clipping'],
        ])->assertRedirect();

        $g->refresh();
        $this->assertSame('Friendly van groomer.', $g->description);
        $this->assertSame(['Full groom', 'Nail clipping'], $g->services_offered);
        $this->get('/kent/medway/the-bubbly-paw')->assertSee('Friendly van groomer.')->assertSee('Nail clipping');
    }

    public function test_owner_cannot_save_an_unknown_service_or_a_bad_url(): void
    {
        $owner = User::factory()->create(['role' => 'groomer']);
        $g = $this->groomer(['status' => 'claimed', 'user_id' => $owner->id]);

        $this->actingAs($owner)->put("/account/listing/{$g->slug}", [
            'website' => 'javascript:alert(1)', 'services' => ['<script>'],
        ])->assertSessionHasErrors(['website', 'services.0']);
    }

    public function test_contact_form_sends_mail_and_honeypot_blocks_bots(): void
    {
        Mail::fake();

        $this->post('/contact', ['name' => 'A', 'email' => 'a@example.com', 'message' => 'Please remove my listing'])->assertRedirect();
        Mail::assertSent(\App\Mail\ContactMessage::class, 1);

        $this->post('/contact', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => 'buy cheap stuff', 'website_url' => 'x'])->assertRedirect();
        Mail::assertSent(\App\Mail\ContactMessage::class, 1);
    }

    public function test_admin_can_rename_a_listing_and_find_odd_names(): void
    {
        $g = $this->groomer(['name' => '11场Poochies Dog Groomers', 'slug' => '11poochies-dog-groomers']);
        $this->groomer(['name' => 'Normal Name', 'slug' => 'normal-name', 'google_place_id' => 'x2']);
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/listings?filter=odd')->assertOk()->assertSee('Poochies')->assertDontSee('Normal Name');

        $this->actingAs($admin)->put('/admin/listings/11poochies-dog-groomers', [
            'name' => 'Poochies Dog Groomers', 'slug' => 'poochies-dog-groomers', 'is_published' => '1',
        ])->assertRedirect('/admin/listings/poochies-dog-groomers');

        $g->refresh();
        $this->assertSame('Poochies Dog Groomers', $g->name);
        $this->get('/kent/medway/poochies-dog-groomers')->assertOk()->assertSee('Poochies Dog Groomers');
    }

    public function test_admin_rename_rejects_duplicate_or_invalid_slug_and_non_admins(): void
    {
        $a = $this->groomer();
        $this->groomer(['name' => 'Other', 'slug' => 'other', 'google_place_id' => 'x3']);
        $admin = $this->admin();

        $this->actingAs($admin)->put("/admin/listings/{$a->slug}", ['name' => 'X', 'slug' => 'other'])->assertSessionHasErrors('slug');
        $this->actingAs($admin)->put("/admin/listings/{$a->slug}", ['name' => 'X', 'slug' => 'Bad Slug!'])->assertSessionHasErrors('slug');

        $groomerUser = User::factory()->create(['role' => 'groomer']);
        $this->actingAs($groomerUser)->get('/admin/listings')->assertNotFound();
    }

    public function test_google_site_verification_tag_renders_only_when_configured(): void
    {
        $this->get('/privacy')->assertOk()->assertDontSee('google-site-verification', false);

        config(['mdg.google_site_verification' => 'abc123XYZ']);
        $this->get('/privacy')->assertOk()->assertSee('<meta name="google-site-verification" content="abc123XYZ">', false);
    }

    public function test_password_change_requires_current_password(): void
    {
        $owner = User::factory()->create(['role' => 'groomer', 'password' => 'old-password-123']);

        $this->actingAs($owner)->put('/account/password', ['current_password' => 'nope', 'password' => 'new-password-456', 'password_confirmation' => 'new-password-456'])
            ->assertSessionHasErrors('current_password');
        $this->actingAs($owner)->put('/account/password', ['current_password' => 'old-password-123', 'password' => 'new-password-456', 'password_confirmation' => 'new-password-456'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('new-password-456', $owner->fresh()->password));
    }
}
