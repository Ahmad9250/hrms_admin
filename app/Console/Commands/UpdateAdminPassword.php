<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UpdateAdminPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:password';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update admin user password to admin123';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $updated = User::where('email', 'admin@hrms.com')
            ->update(['password' => Hash::make('admin123')]);
        
        if ($updated) {
            $this->info('Admin password updated successfully to: admin123');
        } else {
            $this->error('Failed to update admin password or admin user not found');
        }
        
        return 0;
    }
}
