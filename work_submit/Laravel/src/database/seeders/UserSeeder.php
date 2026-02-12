<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ApparelUser;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
   ApparelUser::firstOrCreate(
      ['email' => 'user123@sample.com'],
      [
        'email' => 'user123@sample.com',
        'password' =>Hash::make('user123'),
        'role' => 0,
        'email_verified_at' => now(),
      ]
    );
  }

}
