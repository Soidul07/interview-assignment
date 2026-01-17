<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\ShortUrl;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ShortUrlTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_create_short_url()
    {
        $company = Company::factory()->create();
        $admin = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company->id
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('short-urls.store'), [
            'original_url' => 'https://example.com/test-url'
        ]);

        $response->assertRedirect(route('short-urls.index'));
        $this->assertDatabaseHas('short_urls', [
            'original_url' => 'https://example.com/test-url',
            'company_id' => $company->id,
            'user_id' => $admin->id
        ]);
    }

    /** @test */
    public function member_can_create_short_url()
    {
        $company = Company::factory()->create();
        $member = User::factory()->create([
            'role' => 'member',
            'company_id' => $company->id
        ]);

        $this->actingAs($member);

        $response = $this->post(route('short-urls.store'), [
            'original_url' => 'https://example.com/member-url'
        ]);

        $response->assertRedirect(route('short-urls.index'));
        $this->assertDatabaseHas('short_urls', [
            'original_url' => 'https://example.com/member-url',
            'user_id' => $member->id
        ]);
    }

    /** @test */
    public function superadmin_cannot_create_short_url()
    {
        $superadmin = User::factory()->create(['role' => 'superadmin']);

        $this->actingAs($superadmin);

        $response = $this->get(route('short-urls.create'));
        $response->assertRedirect(route('dashboard'));

        $response = $this->post(route('short-urls.store'), [
            'original_url' => 'https://example.com/test'
        ]);
        $response->assertRedirect(route('dashboard'));
    }

    /** @test */
    public function admin_sees_only_company_urls()
    {
        $company1 = Company::factory()->create();
        $company2 = Company::factory()->create();

        $admin = User::factory()->create([
            'role' => 'admin',
            'company_id' => $company1->id
        ]);

        // Create URLs in company 1
        ShortUrl::factory()->count(3)->create([
            'company_id' => $company1->id,
            'user_id' => User::factory()->create(['company_id' => $company1->id])->id
        ]);

        // Create URLs in company 2
        ShortUrl::factory()->count(2)->create([
            'company_id' => $company2->id,
            'user_id' => User::factory()->create(['company_id' => $company2->id])->id
        ]);

        $this->actingAs($admin);
        $response = $this->get(route('short-urls.index'));

        $response->assertStatus(200);
        $this->assertCount(3, $response->viewData('shortUrls'));
    }

    /** @test */
    public function member_sees_only_own_urls()
    {
        $company = Company::factory()->create();
        
        $member1 = User::factory()->create([
            'role' => 'member',
            'company_id' => $company->id
        ]);
        
        $member2 = User::factory()->create([
            'role' => 'member',
            'company_id' => $company->id
        ]);

        // Create URLs for member1
        ShortUrl::factory()->count(2)->create([
            'user_id' => $member1->id,
            'company_id' => $company->id
        ]);

        // Create URLs for member2
        ShortUrl::factory()->count(3)->create([
            'user_id' => $member2->id,
            'company_id' => $company->id
        ]);

        $this->actingAs($member1);
        $response = $this->get(route('short-urls.index'));

        $response->assertStatus(200);
        $this->assertCount(2, $response->viewData('shortUrls'));
    }

    /** @test */
    public function short_url_redirects_to_original_url()
    {
        $shortUrl = ShortUrl::factory()->create([
            'original_url' => 'https://google.com',
            'short_code' => 'test123'
        ]);

        $response = $this->get(route('short-urls.redirect', 'test123'));

        $response->assertRedirect('https://google.com');
        $this->assertEquals(1, $shortUrl->fresh()->clicks);
    }
}
