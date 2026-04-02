<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $role = $this->faker->randomElement(['tenant', 'owner', 'admin', 'super_admin']);
        $status = $this->faker->randomElement(['active', 'inactive', 'banned']);
        
        // Distribution adjustments
        $roleProb = rand(1, 100);
        if ($roleProb <= 70) $role = 'tenant';
        elseif ($roleProb <= 95) $role = 'owner';
        elseif ($roleProb <= 99) $role = 'admin';
        else $role = 'super_admin';

        $statusProb = rand(1, 100);
        if ($statusProb <= 90) $status = 'active';
        elseif ($statusProb <= 98) $status = 'inactive';
        else $status = 'banned';

        return [
            'name' => $this->faker->name('id_ID'),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => rand(1, 100) <= 95 ? now() : null,
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'phone' => '+628' . $this->faker->numerify('##########'),
            'avatar' => 'https://i.pravatar.cc/150?u=' . Str::random(10),
            'address' => $this->faker->address(),
            'status' => $status,
        ];
    }
}
