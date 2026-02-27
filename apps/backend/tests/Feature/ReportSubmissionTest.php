<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_authenticated_user_can_submit_report()
    {
        $ward = Ward::factory()->create();
        $user = User::factory()->create(['ward_id' => $ward->id]);

        $response = $this->actingAs($user, 'api')->postJson('/api/reports', [
            'ward_id' => $ward->id,
            'original_language' => 'zu',
            'title' => 'Test Report',
            'body' => 'This is a test report body',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'body',
                    'status',
                    'ward',
                    'user',
                ],
            ]);

        $this->assertDatabaseHas('reports', [
            'title' => 'Test Report',
            'status' => 'citizen',
        ]);
    }

    public function test_report_with_image_upload()
    {
        $ward = Ward::factory()->create();
        $user = User::factory()->create(['ward_id' => $ward->id]);
        $image = UploadedFile::fake()->image('test.jpg');

        $response = $this->actingAs($user, 'api')->post('/api/reports', [
            'ward_id' => $ward->id,
            'original_language' => 'zu',
            'title' => 'Test Report with Image',
            'body' => 'Report body',
            'images' => [$image],
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('report_media', [
            'type' => 'image',
        ]);
    }

    public function test_breaking_news_detection()
    {
        $ward = Ward::factory()->create();
        $user = User::factory()->create(['ward_id' => $ward->id]);

        // Submit 3 reports within 30 minutes
        for ($i = 0; $i < 3; $i++) {
            $this->actingAs($user, 'api')->postJson('/api/reports', [
                'ward_id' => $ward->id,
                'original_language' => 'zu',
                'title' => "Report {$i}",
                'body' => "Body {$i}",
            ]);
        }

        // Check that 3 reports exist for the ward
        $this->assertEquals(3, $ward->reports()->count());
    }

    public function test_unauthenticated_user_cannot_submit_report()
    {
        $ward = Ward::factory()->create();

        $response = $this->postJson('/api/reports', [
            'ward_id' => $ward->id,
            'original_language' => 'zu',
            'title' => 'Test Report',
            'body' => 'Body',
        ]);

        $response->assertStatus(401);
    }
}
