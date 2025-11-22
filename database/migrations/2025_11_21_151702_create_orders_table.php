<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // vincula ao cliente
            $table->string('client_name');
            $table->string('address')->nullable();
            $table->json('services'); // serviços escolhidos
            $table->string('dry_type')->nullable();
            $table->string('iron_type')->nullable();
            $table->integer('estimated_time')->nullable();
            $table->integer('quantity')->default(1);
            $table->boolean('pickup')->default(false);
            $table->boolean('delivery')->default(false);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->enum('status', ['pending', 'accepted', 'rejected', 'edited', 'completed'])->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};
