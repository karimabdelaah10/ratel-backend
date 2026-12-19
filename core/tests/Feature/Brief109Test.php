<?php

namespace Tests\Feature;

use App\Enums\BatchStatus;
use App\Models\Halaqa;
use App\Support\Bidi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Tests\Concerns\AcademyHelpers;
use Tests\TestCase;

/** brief 109: Arabic validation wording, no English in the API error message, locked halaqa redirect, dates that do not flip */
class Brief109Test extends TestCase
{
    use AcademyHelpers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedAcademy();
    }

    public function test_feminine_fields_get_feminine_messages_and_masculine_ones_stay(): void
    {
        $msg = fn (array $rules, array $data, array $attrs) => Validator::make($data, $rules, [], $attrs)->errors()->first();

        $this->assertSame('الدولة مطلوبة.', $msg(['country_id' => 'required'], [], ['country_id' => 'الدولة']));
        $this->assertSame('كلمة المرور مطلوبة.', $msg(['password' => 'required'], [], ['password' => 'كلمة المرور']));
        $this->assertSame('الإجازة مطلوبة.', $msg(['has_ijazah' => 'required'], [], ['has_ijazah' => 'الإجازة']));
        $this->assertSame('لازم توافق على الشروط.', $msg(['agree' => 'accepted'], ['agree' => '0'], ['agree' => 'الشروط']));
        $this->assertSame('كلمة المرور لازم تكون ٨ حروف على الأقل.', $msg(['password' => 'string|min:8'], ['password' => 'abc'], ['password' => 'كلمة المرور']));
        // «لما :other موجود»: the part about the other field is not changed
        $this->assertSame('الدولة مطلوبة لما الدور يكون x.', Validator::make(['role' => 'x'], ['country_id' => 'required_if:role,x'], [], ['country_id' => 'الدولة', 'role' => 'الدور'])->errors()->first());
        // masculine field and an inline Request message are untouched
        $this->assertSame('الاسم مطلوب.', $msg(['name' => 'required'], [], ['name' => 'الاسم']));
        $this->assertSame('كلمة المرور فاضية.', Validator::make([], ['password' => 'required'], ['password.required' => 'كلمة المرور فاضية.'], ['password' => 'كلمة المرور'])->errors()->first());
    }

    public function test_the_default_attribute_names_of_the_real_forms_are_feminine_where_they_should_be(): void
    {
        $res = $this->postJson('/api/v1/auth/login', ['role' => 'student', 'phone' => '01011112222']);
        $res->assertStatus(422)->assertJsonPath('errors.password.0', 'كلمة المرور مطلوبة.');
    }

    public function test_an_api_validation_message_has_no_english_in_it(): void
    {
        $one = $this->postJson('/api/v1/auth/login', ['phone' => '01011112222'])->assertStatus(422);
        $this->assertDoesNotMatchRegularExpression('/[A-Za-z]/', $one->json('message'));
        $this->assertStringContainsString('الدور مطلوب', $one->json('message'));
        $this->assertArrayHasKey('role', $one->json('errors'));
        $this->assertArrayHasKey('password', $one->json('errors'));

        $many = $this->postJson('/api/v1/auth/login', [])->assertStatus(422);
        $this->assertDoesNotMatchRegularExpression('/[A-Za-z]/', $many->json('message'));
        $this->assertStringContainsString('أخطاء تانية', $many->json('message'));
        $this->assertCount(3, $many->json('errors'));
    }

    public function test_a_locked_halaqa_record_page_redirects_to_the_halaqa_with_the_reason_not_a_403(): void
    {
        $admin = $this->admin();
        $teacher = $this->teacher($admin);
        $council = $this->council($teacher, [$this->student()]);
        $batch = $council->batches()->create(['sessions_count' => 8, 'status' => BatchStatus::Confirmed]);
        $h = Halaqa::create(['council_id' => $council->id, 'batch_id' => $batch->id, 'scheduled_at' => Carbon::parse('2026-12-19 16:00:00', 'UTC'),
            'duration_minutes' => 60, 'status' => 'held', 'reported_at' => now(), 'approved_at' => now(), 'locked' => true]);
        $reason = 'الحلقة دي مقفولة لأنها دخلت حساب اتعتمد. أي تصحيح يبقى تسوية من حساب المعلم.';

        $this->actingAs($admin)->get("/dashboard/halaqas/{$h->id}/record")
            ->assertRedirect("/dashboard/halaqas/{$h->id}")->assertSessionHasErrors(['halaqa' => $reason]);

        $this->actingAs($admin)->post("/dashboard/halaqas/{$h->id}/record", ['held' => '0', 'not_held_reason' => 'teacher'])
            ->assertRedirect("/dashboard/halaqas/{$h->id}")->assertSessionHasErrors(['halaqa' => $reason]);

        $this->actingAs($admin)->followingRedirects()->get("/dashboard/halaqas/{$h->id}/record")->assertOk()->assertSee($reason);
    }

    public function test_dates_are_isolated_left_to_right_without_changing_the_text(): void
    {
        $this->assertSame('مجلس الفجر · السبت <bdi dir="ltr">2026-12-19 18:00</bdi>', (string) Bidi::ltr('مجلس الفجر · السبت 2026-12-19 18:00'));
        $this->assertSame('<bdi dir="ltr">3 / 8</bdi> (باقي <bdi dir="ltr">5</bdi>)', (string) Bidi::ltr('3 / 8 (باقي 5)'));
        $this->assertSame('&lt;b&gt;', (string) Bidi::ltr('<b>'), 'the text is still escaped');
    }
}
