<?php

namespace Tests\Feature;

use App\Livewire\ContactForm;
use App\Mail\ContactFormConfirmation;
use App\Notifications\ContactFormSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Notification::fake();
    }

    public function test_valid_submission_logs_notifies_and_confirms(): void
    {
        $this->fillForm()
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('firstName', '');

        $row = DB::table('activity_logs')->sole();

        $this->assertSame('CONTACT_FORM_SUBMISSION', $row->type);
        $this->assertSame('jane@example.com', json_decode($row->metadata, true)['email']);

        Notification::assertSentOnDemand(ContactFormSubmitted::class);
        Mail::assertQueued(
            ContactFormConfirmation::class,
            fn (ContactFormConfirmation $mail) => $mail->hasTo('jane@example.com') && $mail->name === 'Jane Doe',
        );
    }

    public function test_invalid_submission_is_rejected(): void
    {
        Livewire::test(ContactForm::class)
            ->set('email', 'not-an-email')
            ->set('phone', 'abc')
            ->call('submit')
            ->assertHasErrors([
                'firstName' => 'required',
                'lastName' => 'required',
                'email' => 'email',
                'phone' => 'regex',
                'message' => 'required',
            ]);

        $this->assertDatabaseCount('activity_logs', 0);
        Notification::assertNothingSent();
    }

    public function test_submissions_are_rate_limited_per_ip(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->fillForm()->call('submit')->assertHasNoErrors();
        }

        $this->fillForm()->call('submit')->assertHasErrors('email');

        $this->assertDatabaseCount('activity_logs', 5);
    }

    private function fillForm(): Testable
    {
        return Livewire::test(ContactForm::class)
            ->set('firstName', 'Jane')
            ->set('lastName', 'Doe')
            ->set('email', 'jane@example.com')
            ->set('phone', '+44 20 7946 0000')
            ->set('message', 'Hello, I would like to talk about a project.');
    }
}
