<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Covers the contact/booking form: happy path, validation rules,
 * and the honeypot spam trap.
 */
class InquiryFormTest extends TestCase
{
    use RefreshDatabase;

    /** A complete, valid form submission to tweak per test. */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'name'    => 'Ali bin Abu',
            'phone'   => '+60 10-977 7289',
            'service' => 'General Car Maintenance',
            'message' => 'Perodua Myvi 2019, needs a routine service this weekend.',
        ], $overrides);
    }

    public function test_valid_submission_is_stored_and_shows_thanks(): void
    {
        $response = $this->post(route('inquiry.store'), $this->validPayload());

        $response->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'name'    => 'Ali bin Abu',
            'service' => 'General Car Maintenance',
        ]);
    }

    public function test_name_phone_and_service_are_required(): void
    {
        $this->post(route('inquiry.store'), [])
            ->assertSessionHasErrors(['name', 'phone', 'service']);
    }

    public function test_message_is_optional(): void
    {
        $this->post(route('inquiry.store'), $this->validPayload(['message' => null]))
            ->assertSessionHasNoErrors();
    }

    public function test_invalid_phone_number_is_rejected(): void
    {
        $this->post(route('inquiry.store'), $this->validPayload(['phone' => 'not-a-phone']))
            ->assertSessionHasErrors('phone');
    }

    public function test_service_must_be_one_of_the_configured_options(): void
    {
        $this->post(route('inquiry.store'), $this->validPayload(['service' => 'Time Travel Repairs']))
            ->assertSessionHasErrors('service');
    }

    public function test_honeypot_blocks_bots_without_revealing_it(): void
    {
        // A bot fills in the hidden "website" field; we respond as if it
        // worked (so the bot learns nothing) but store no inquiry.
        $this->post(route('inquiry.store'), $this->validPayload(['website' => 'https://spam.example']))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(0, Inquiry::count());
    }
}
