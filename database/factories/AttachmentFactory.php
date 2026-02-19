<?php

namespace Database\Factories;

use App\Enums\AttachmentStatus;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Attachment>
 */
class AttachmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'submission_id' => Submission::factory(),
            'user_id' => User::factory(),
            'original_name' => fake()->word().'.pdf',
            'mime' => 'application/pdf',
            'size' => fake()->numberBetween(1024, 5 * 1024 * 1024),
            'storage_key' => 'attachments/'.Str::uuid().'.pdf',
            'status' => AttachmentStatus::Pending,
            'rejection_reason' => null,
        ];
    }

    public function scanned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => AttachmentStatus::Scanned,
        ]);
    }
}
