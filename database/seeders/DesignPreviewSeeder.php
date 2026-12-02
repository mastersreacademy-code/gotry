<?php

namespace Database\Seeders;

use App\Models\{Activity, ActivityEvent, Child, Interest, User};
use App\Services\{NotificationOutbox, ParentInterests, TrialSchedule};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;
use RuntimeException;

class DesignPreviewSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('staging')
            || config('app.url') !== 'https://gotry-preview.missho.com.au') {
            throw new RuntimeException('Run this seeder only on the GoTry design preview.');
        }

        DB::transaction(function (): void {
            $this->call(PayPalSandboxDemoSeeder::class);
            $parent = User::where('email', 'gotry-paypal-parent@example.test')->firstOrFail();
            $provider = User::where('email', 'gotry-paypal-provider@example.test')->firstOrFail();
            $admin = User::where('email', 'gotry-paypal-admin@example.test')->firstOrFail();

            $children = [];
            foreach (['Amelia' => 8, 'Oliver' => 10] as $name => $age) {
                $key = hash('sha256', 'gotry:design-preview:'.$parent->id.':'.$name);
                $children[] = Child::firstOrCreate(
                    ['parent_id' => $parent->id, 'registration_key' => $key],
                    ['first_name' => $name, 'surname' => 'Preview', 'age' => $age],
                );
            }

            if ($this->command->call('gotry:seed-demo-activities', ['provider' => $provider->email]) !== 0) {
                throw new RuntimeException('Could not create the discovery activities.');
            }

            $registrations = app(ParentInterests::class);
            foreach (['soccer', 'piano', 'art'] as $index => $key) {
                $token = Uuid::uuid5(Uuid::NAMESPACE_URL, 'gotry:demo:'.$provider->id.':'.$key)->toString();
                $activity = Activity::where('provider_id', $provider->id)
                    ->where('submission_token', $token)->lockForUpdate()->firstOrFail();

                if ($activity->status === 'pending_approval') {
                    $candidate = clone $activity;
                    $candidate->status = 'pending_registrations';
                    foreach (array_keys(TrialSchedule::sessions($candidate)) ?: [null] as $session) {
                        if (!$registrations->availability($candidate, session: $session)['open']) {
                            throw new RuntimeException('Demo trial is no longer open. Review its dates before approval.');
                        }
                    }
                    $activity->update([
                        'status' => 'pending_registrations',
                        'version' => $activity->version + 1,
                        'reviewed_at' => now(),
                        'review_reason' => null,
                    ]);
                    $event = ActivityEvent::create([
                        'activity_id' => $activity->id, 'actor_id' => $admin->id,
                        'action' => 'approve', 'from_status' => 'pending_approval',
                        'to_status' => 'pending_registrations',
                        'reason' => 'Synthetic design preview activity.',
                    ]);
                    app(NotificationOutbox::class)->activity($event, $activity);
                }

                $child = $children[$index % count($children)];
                // Re-running the seed preserves withdrawals, payment and provider/admin decisions.
                if (!Interest::where('activity_id', $activity->id)
                    ->where('parent_id', $parent->id)->where('child_key', $child->registration_key)->exists()
                    && $activity->status === 'pending_registrations') {
                    $session = array_key_first(TrialSchedule::sessions($activity));
                    if ($registrations->availability($activity, session: $session)['open']) {
                        $registrations->register($parent, $activity->id, [
                            'child_id' => $child->id,
                            'trial_session' => $session,
                            'expected_activity_version' => $activity->version,
                        ]);
                    }
                }
            }
        }, 5);

        $this->command->info('Preview ready: three roles, two named children, three discovery activities and a sandbox payment trial.');
        $this->command->line('Existing account passwords and test decisions are retained on subsequent runs.');
        $this->command->line('Home: '.url('/'));
        $this->command->line('Parent: '.route('parent.dashboard'));
    }
}
