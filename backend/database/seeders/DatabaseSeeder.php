<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
	use WithoutModelEvents;

	/**
	 * Seed the application's database.
	 */
	public function run(): void {
		$user = \App\Models\User::factory()->create([
			'name' => 'Demo',
			'email' => 'demo@email.com',
			'password' => '123456', // já hasheia pelo cast
		]);

		\App\Models\Transaction::factory()->count(50)->create([
			'user_id' => $user->id,
		]);
	}
}
