<?php

namespace Tests\Feature;

use App\Enums\ActivityType;
use App\Livewire\DownloadCv;
use App\Models\ActivityLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_cv_download_is_logged_and_counted(): void
    {
        ActivityLog::create(['type' => ActivityType::CV_DOWNLOAD]);

        Livewire::test(DownloadCv::class)
            ->assertSet('count', 1)
            ->dispatch('download-cv')
            ->assertSet('count', 2);

        $this->assertSame(
            ['CV_DOWNLOAD', 'CV_DOWNLOAD'],
            DB::table('activity_logs')->pluck('type')->all(),
        );
    }

    public function test_metadata_is_stored_as_json(): void
    {
        ActivityLog::create([
            'type' => ActivityType::CONTACT_FORM_SUBMISSION,
            'metadata' => ['email' => 'jane@example.com'],
        ]);

        $row = DB::table('activity_logs')->first();

        $this->assertSame('CONTACT_FORM_SUBMISSION', $row->type);
        $this->assertSame('{"email":"jane@example.com"}', $row->metadata);

        $log = ActivityLog::first();

        $this->assertSame(ActivityType::CONTACT_FORM_SUBMISSION, $log->type);
        $this->assertSame(['email' => 'jane@example.com'], $log->metadata);
    }
}
