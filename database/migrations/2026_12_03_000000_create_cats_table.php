<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('client_id')->nullable()->index();
            $table->string('name');
            $table->string('pattern');
            $table->string('color');
            $table->string('area')->nullable();
            $table->longText('image');
            $table->float('fat')->default(3);
            $table->float('gangster')->default(3);
            $table->unsignedTinyInteger('rating_scale')->default(5);
            $table->text('note')->nullable();
            $table->string('moment')->nullable();
            $table->string('place_type')->nullable();
            $table->string('place_moniker')->nullable();
            $table->boolean('new_face')->default(true);
            $table->timestamp('captured_at')->nullable();
            $table->string('location_source')->nullable();
            $table->float('location_accuracy')->nullable();
            $table->string('time_label')->nullable();
            $table->float('lat')->nullable();
            $table->float('lng')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cats');
    }
};
