<?php

use App\Filament\App\Resources\Books\Pages\CreateBook;
use App\Filament\App\Resources\Books\Pages\ListBooks;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\RelationManagers\BooksRelationManager;
use App\Models\Book;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('allows every signed-in user into the app panel and restricts the admin panel', function () {
    $member = User::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($member)->get('/app')->assertOk();
    $this->actingAs($member)->get('/admin')->assertForbidden();
    $this->actingAs($admin)->get('/app')->assertOk();
    $this->actingAs($admin)->get('/admin')->assertOk();
});

it('shows only books belonging to the signed-in user', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $ownedBook = Book::factory()->for($owner)->create();
    $otherBook = Book::factory()->for($otherUser)->create();

    Filament::setCurrentPanel('app');
    $this->actingAs($owner);

    Livewire::test(ListBooks::class)
        ->assertCanSeeTableRecords([$ownedBook])
        ->assertCanNotSeeTableRecords([$otherBook]);

    expect($ownedBook->user->is($owner))->toBeTrue();
});

it('assigns a new book to the signed-in user regardless of submitted ownership', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    Filament::setCurrentPanel('app');
    $this->actingAs($owner);

    Livewire::test(CreateBook::class)
        ->fillForm([
            'title' => 'A user-owned book',
            'author' => 'Example Author',
            'price' => 12.50,
            'published_at' => '2025-01-15',
        ])
        ->set('data.user_id', $otherUser->getKey())
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified()
        ->assertRedirect();

    $this->assertDatabaseHas('books', [
        'title' => 'A user-owned book',
        'user_id' => $owner->getKey(),
    ]);
});

it('seeds one administrator and at least three regular users with books', function () {
    $this->seed();

    expect(User::where('is_admin', true)->count())->toBe(1)
        ->and(User::where('is_admin', false)->count())->toBeGreaterThanOrEqual(3)
        ->and(User::has('books', '<', 2)->exists())->toBeFalse();
});

it('allows administrators to search users by name and email', function () {
    $admin = User::factory()->admin()->create();
    $matchingUser = User::factory()->create([
        'name' => 'Mina Example',
        'email' => 'mina@example.test',
    ]);
    $otherUser = User::factory()->create([
        'name' => 'Other Person',
        'email' => 'other@example.test',
    ]);

    Filament::setCurrentPanel('admin');
    $this->actingAs($admin);

    $table = Livewire::test(ListUsers::class);

    $table->searchTable('Mina Example')
        ->assertCanSeeTableRecords([$matchingUser])
        ->assertCanNotSeeTableRecords([$otherUser]);

    $table->searchTable('mina@example.test')
        ->assertCanSeeTableRecords([$matchingUser])
        ->assertCanNotSeeTableRecords([$otherUser]);
});

it('shows the selected user books in the admin relation manager', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()
        ->has(Book::factory()->count(2))
        ->create();

    Filament::setCurrentPanel('admin');
    $this->actingAs($admin);

    Livewire::test(BooksRelationManager::class, [
        'ownerRecord' => $user,
        'pageClass' => EditUser::class,
    ])->assertOk()
        ->assertCanSeeTableRecords($user->books);
});
