<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('item_reads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('last_read_message_id')->nullable();
            $table->timestamps();

            $table->unique(['item_id', 'user_id']);
        });

        $this->markExistingItemsAsRead();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_reads');
    }

    /**
     * Every item that already exists starts out read by every member, so only what happens from now on shows as unread.
     */
    private function markExistingItemsAsRead(): void
    {
        $now = now();

        DB::table('item_reads')->insertUsing(
            ['item_id', 'user_id', 'last_read_message_id', 'created_at', 'updated_at'],
            DB::table('items')
                ->crossJoin('users')
                ->select('items.id', 'users.id')
                ->selectSub(
                    DB::table('messages')->selectRaw('max(messages.id)')->whereColumn('messages.item_id', 'items.id'),
                    'last_read_message_id',
                )
                ->selectRaw('?, ?', [$now, $now]),
        );
    }
};
