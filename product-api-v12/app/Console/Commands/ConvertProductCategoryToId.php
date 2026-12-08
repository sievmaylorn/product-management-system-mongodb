<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ConvertProductCategoryToId extends Command
{
    protected $signature = 'db:convert-categories';
    protected $description = 'Convert product category string field to category_id relation';

    public function handle()
    {
        $products = Product::whereNotNull('category')->get();

        foreach ($products as $product) {
            $categoryName = strtolower(trim($product->category));

            if (!$categoryName) continue;

            // Find existing category or create a new one
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['slug' => Str::slug($categoryName)]
            );

            // Set new category_id and remove old category string
            $product->category_id = (string) $category->_id;
            $product->unset('category'); // Removes the old 'category' field from MongoDB document
            $product->save();
        }

        $this->info('Successfully converted all product category strings to category_id ObjectIds!');
    }
}