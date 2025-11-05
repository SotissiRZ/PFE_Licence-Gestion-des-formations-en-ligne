<?php

namespace App\Console\Commands;

use App\Models\Cours;
use App\Models\User;
use Illuminate\Console\Command;

class UpdateCoursUserId extends Command
{ /**
    * The name and signature of the console command.
    *
    * @var string
    */
   protected $signature = 'update:cours-user-id';

   /**
    * The console command description.
    *
    * @var string
    */
   protected $description = 'Update user_id in cours table based on Mail_Instituteur';

   /**
    * Create a new command instance.
    *
    * @return void
    */
   public function __construct()
   {
       parent::__construct();
   }

   /**
    * Execute the console command.
    *
    * @return int
    */
   public function handle()
   {
       $cours = Cours::all();
       foreach ($cours as $cour) {
           $user = User::where('email', $cour->Mail_Instituteur)->first();
           if ($user) {
               $cour->user_id = $user->id;
               $cour->save();
           }
       }

       $this->info('User IDs updated successfully.');
       return 0;
   }
}
