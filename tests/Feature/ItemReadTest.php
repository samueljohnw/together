<?php

use App\Models\Item;
use App\Models\ItemRead;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Bus;

test('an item the viewer has never opened is unread', function () {
    Item::factory()->create();

    $this->actingAs(User::factory()->create())
        ->getJson(route('items.index'))
        ->assertOk()
        ->assertJsonPath('data.0.is_unread', true);
});

test('opening an item marks it as read for the viewer', function () {
    $item = Item::factory()->create();
    Message::factory()->for($item)->create();

    $this->actingAs(User::factory()->create())
        ->getJson(route('items.show', $item))
        ->assertOk();

    $this->getJson(route('items.index'))->assertJsonPath('data.0.is_unread', false);
});

test('opening an item leaves it unread for the other members', function () {
    $partner = User::factory()->create();
    $item = Item::factory()->create();

    $this->actingAs(User::factory()->create())
        ->getJson(route('items.show', $item))
        ->assertOk();

    $this->actingAs($partner)
        ->getJson(route('items.index'))
        ->assertJsonPath('data.0.is_unread', true);
});

test('a message posted after the viewer last opened an item makes it unread again', function () {
    $viewer = User::factory()->create();
    $lastSeen = Message::factory()->create();
    ItemRead::factory()->upTo($lastSeen)->for($viewer, 'reader')->create();
    Message::factory()->for($lastSeen->item)->create();

    $this->actingAs($viewer)
        ->getJson(route('items.index'))
        ->assertOk()
        ->assertJsonPath('data.0.is_unread', true);
});

test('replying keeps the item read for the member who replied', function () {
    Bus::fake();
    $item = Item::factory()->create();

    $this->actingAs(User::factory()->create())
        ->postJson(route('items.messages.store', $item), ['body' => 'Booked for Friday'])
        ->assertCreated();

    $this->getJson(route('items.index'))->assertJsonPath('data.0.is_unread', false);
});

test('a new item is read for its creator and unread for the other members', function () {
    Bus::fake();
    $partner = User::factory()->create();

    $this->actingAs(User::factory()->create())
        ->postJson(route('items.store'), ['kind' => 'todo', 'title' => 'Call the plumber'])
        ->assertCreated()
        ->assertJsonPath('data.is_unread', false);

    $this->actingAs($partner)
        ->getJson(route('items.index'))
        ->assertJsonPath('data.0.is_unread', true);
});
