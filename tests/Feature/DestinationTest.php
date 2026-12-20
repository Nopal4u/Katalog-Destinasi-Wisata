<?php

use App\Models\Destination;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('menampilkan seluruh data destinasi mengembalikan 200', function () {
    Destination::factory()->create([
        'name' => 'Pantai Kuta',
        'location' => 'Badung, Bali',
        'ticket_price' => 0,
    ]);
    Destination::factory()->create([
        'name' => 'Candi Borobudur',
        'location' => 'Magelang, Jawa Tengah',
        'ticket_price' => 50000,
    ]);

    $response = $this->getJson('/api/destinations');

    $response->assertOk()
        ->assertJsonPath('message', 'Daftar destinasi berhasil diambil')
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment(['name' => 'Pantai Kuta'])
        ->assertJsonFragment(['name' => 'Candi Borobudur']);
});

test('menampilkan detail destinasi mengembalikan 200', function () {
    $destination = Destination::factory()->create([
        'name' => 'Candi Borobudur',
        'location' => 'Magelang, Jawa Tengah',
        'ticket_price' => 50000,
    ]);

    $response = $this->getJson("/api/destinations/{$destination->id}");

    $response->assertOk()
        ->assertJsonPath('message', 'Detail destinasi berhasil diambil')
        ->assertJsonPath('data.id', $destination->id)
        ->assertJsonPath('data.name', 'Candi Borobudur')
        ->assertJsonPath('data.location', 'Magelang, Jawa Tengah')
        ->assertJsonPath('data.ticket_price', '50000.00');
});

test('menambah destinasi tanpa token ditolak 401 json', function () {
    // Sengaja tanpa header Accept untuk memastikan error API tetap JSON.
    $response = $this->post('/api/destinations', [
        'name' => 'Pantai Kuta',
        'location' => 'Badung, Bali',
        'ticket_price' => 0,
    ]);

    $response->assertUnauthorized()
        ->assertJsonPath('message', 'Unauthenticated.');
    $this->assertDatabaseCount('destinations', 0);
});

test('menambah destinasi dengan token mengembalikan 201', function () {
    $token = User::factory()->create()->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/destinations', [
        'name' => 'Danau Toba',
        'location' => 'Sumatera Utara',
        'ticket_price' => 25000,
    ]);

    $response->assertCreated()
        ->assertJsonPath('message', 'Destinasi berhasil ditambahkan')
        ->assertJsonPath('data.name', 'Danau Toba')
        ->assertJsonPath('data.location', 'Sumatera Utara')
        ->assertJsonPath('data.ticket_price', '25000.00');

    $this->assertDatabaseHas('destinations', [
        'name' => 'Danau Toba',
        'location' => 'Sumatera Utara',
        'ticket_price' => 25000,
    ]);
});

test('menambah destinasi dengan data tidak valid ditolak 422', function () {
    $token = User::factory()->create()->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/destinations', [
        'name' => 'AB',
        'location' => '',
        'ticket_price' => -1000,
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors([
            'name' => 'Nama destinasi minimal 3 karakter.',
            'location' => 'Lokasi wajib diisi.',
            'ticket_price' => 'Harga tiket tidak boleh kurang dari 0.',
        ]);
    $this->assertDatabaseCount('destinations', 0);
});

test('update seluruh data destinasi dengan PUT mengembalikan 200', function () {
    $destination = Destination::factory()->create([
        'name' => 'Gunung Bromo',
        'location' => 'Jawa Timur',
        'ticket_price' => 35000,
    ]);
    $token = User::factory()->create()->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->putJson("/api/destinations/{$destination->id}", [
        'name' => 'Gunung Bromo',
        'location' => 'Probolinggo, Jawa Timur',
        'ticket_price' => 45000,
    ]);

    $response->assertOk()
        ->assertJsonPath('message', 'Destinasi berhasil diperbarui')
        ->assertJsonPath('data.name', 'Gunung Bromo')
        ->assertJsonPath('data.location', 'Probolinggo, Jawa Timur')
        ->assertJsonPath('data.ticket_price', '45000.00');

    $this->assertDatabaseHas('destinations', [
        'id' => $destination->id,
        'name' => 'Gunung Bromo',
        'location' => 'Probolinggo, Jawa Timur',
        'ticket_price' => 45000,
    ]);
});

test('update sebagian data destinasi dengan PATCH mengembalikan 200', function () {
    $destination = Destination::factory()->create([
        'name' => 'Gunung Bromo',
        'location' => 'Jawa Timur',
        'ticket_price' => 35000,
    ]);
    $token = User::factory()->create()->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->patchJson("/api/destinations/{$destination->id}", [
        'ticket_price' => 40000,
    ]);

    $response->assertOk()
        ->assertJsonPath('data.name', 'Gunung Bromo')
        ->assertJsonPath('data.location', 'Jawa Timur')
        ->assertJsonPath('data.ticket_price', '40000.00');

    $this->assertDatabaseHas('destinations', [
        'id' => $destination->id,
        'name' => 'Gunung Bromo',
        'location' => 'Jawa Timur',
        'ticket_price' => 40000,
    ]);
});

test('PUT dengan data tidak lengkap ditolak 422', function () {
    $destination = Destination::factory()->create();
    $token = User::factory()->create()->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->putJson("/api/destinations/{$destination->id}", [
        'name' => 'Nama Baru',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['location', 'ticket_price']);
});

test('PATCH dengan body kosong ditolak 422', function () {
    $destination = Destination::factory()->create();
    $token = User::factory()->create()->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->patchJson("/api/destinations/{$destination->id}", []);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['payload']);
});

test('mengakses ID destinasi yang tidak tersedia mengembalikan 404 json', function () {
    // Sengaja tanpa header Accept untuk memastikan error API tetap JSON.
    $response = $this->get('/api/destinations/999999');

    $response->assertNotFound()
        ->assertJsonPath('message', 'Data tidak ditemukan');
});

test('menghapus destinasi dengan token mengembalikan 204', function () {
    $destination = Destination::factory()->create();
    $token = User::factory()->create()->createToken('auth_token')->plainTextToken;

    $response = $this->withToken($token)->deleteJson("/api/destinations/{$destination->id}");

    $response->assertNoContent();
    $this->assertModelMissing($destination);
});

test('mengakses destinasi yang sudah dihapus mengembalikan 404', function () {
    $destination = Destination::factory()->create();
    $destination->delete();

    $response = $this->getJson("/api/destinations/{$destination->id}");

    $response->assertNotFound()
        ->assertJsonPath('message', 'Data tidak ditemukan');
});
