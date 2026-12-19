<?php

namespace Tests\Feature;

use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JobDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_deleting_a_job_redirects_to_jobs_and_removes_the_record(): void
    {
        $job = Job::factory()->create();

        $response = $this->delete("/jobs/{$job->id}");

        $response->assertRedirect('/jobs');
        $this->assertDatabaseMissing('job_listings', ['id' => $job->id]);
    }
}
