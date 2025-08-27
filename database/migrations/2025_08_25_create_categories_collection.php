<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateCategoriesTable extends Migration
{
    public function up()
    {
        // create collection if not exists
        DB::connection('mongodb')->getMongoDB()->createCollection('categories');
        // add unique index on slug if needed
        DB::connection('mongodb')->collection('categories')->raw(function($collection){
            $collection->createIndex(['slug' => 1], ['unique' => true]);
        });
    }

    public function down()
    {
        DB::connection('mongodb')->getMongoDB()->dropCollection('categories');
    }
}
