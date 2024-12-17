<?php

namespace Database\Seeders;

use App\Models\DiscussionThread;
use App\Models\Message;
use App\Models\Score;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
  public function run(): void
  {
      $users = User::all()->shuffle()->take(10);

      $threads = DiscussionThread::all()->shuffle()->take(10);

      foreach ($users as $user) {
          foreach ($threads as $thread) {
              Message::factory()->count(1)->create([
                  'id_user' => $user->id,
                  'id_thread' => $thread->id,
              ]);
          }
      }
  }
}
