<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateProductsCollection extends Migration
{
    public function up()
    {
        DB::connection('mongodb')->getMongoDB()->createCollection('products');
        DB::connection('mongodb')->collection('products')->raw(function($collection){
            $collection->createIndex(['sku' => 1], ['unique' => true]);
            $collection->createIndex(['category_id' => 1]);
            $collection->createIndex(['created_at' => 1]);
        });
    }

    public function down()
    {
        DB::connection('mongodb')->getMongoDB()->dropCollection('products');
    }
}
