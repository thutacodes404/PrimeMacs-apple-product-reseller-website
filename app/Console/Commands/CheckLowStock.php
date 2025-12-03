<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\LowStockNotification;

class CheckLowStock extends Command
{
    protected $signature = 'stock:check-low';
    protected $description = 'Check for products with low stock and send notifications';

    public function handle()
    {
        $lowStockProducts = Product::lowStock()->get();

        if ($lowStockProducts->count() > 0) {
            // Send email notification (you'll need to create this mail class)
            Mail::to('admin@example.com')->send(new LowStockNotification($lowStockProducts));
            
            $this->info('Low stock notification sent for ' . $lowStockProducts->count() . ' products.');
        } else {
            $this->info('No products with low stock found.');
        }

        return 0;
    }
}