<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('ad_id')->index();
            $t->unsignedBigInteger('user_id');
            $t->string('reason', 60);
            $t->string('note')->nullable();
            $t->timestamps();
            $t->unique(['ad_id', 'user_id']);
        });
        Schema::table('users', fn (Blueprint $t) => $t->timestamp('blocked_at')->nullable());
    }
};