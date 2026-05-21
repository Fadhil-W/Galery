<?php

namespace Tests\Feature;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PhotoGalleryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        File::ensureDirectoryExists(public_path('uploads'));
        File::cleanDirectory(public_path('uploads'));
    }

    protected function tearDown(): void
    {
        if (File::exists(public_path('uploads'))) {
            File::cleanDirectory(public_path('uploads'));
        }

        parent::tearDown();
    }

    public function test_authenticated_user_can_upload_photo(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('foto.store'), [
                'judul_foto' => 'Senja di Pantai',
                'foto' => UploadedFile::fake()->create('senja.jpg', 150, 'image/jpeg'),
            ]);

        $response->assertRedirect(route('galeri.index'));
        $this->assertDatabaseHas('photos', [
            'judul_foto' => 'Senja di Pantai',
            'user_id' => $user->id,
        ]);

        $photo = Photo::first();

        $this->assertNotNull($photo);
        $this->assertFileExists(public_path('uploads/'.$photo->nama_file));
    }

    public function test_user_can_delete_only_their_own_photo(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        File::put(public_path('uploads/contoh.jpg'), 'dummy-image-content');

        $photo = Photo::create([
            'judul_foto' => 'Contoh Foto',
            'nama_file' => 'contoh.jpg',
            'tanggal_upload' => now(),
            'user_id' => $owner->id,
        ]);

        $forbiddenResponse = $this
            ->actingAs($otherUser)
            ->delete(route('foto.destroy', $photo));

        $forbiddenResponse->assertRedirect(route('galeri.index'));
        $this->assertDatabaseHas('photos', ['id' => $photo->id]);

        $deleteResponse = $this
            ->actingAs($owner)
            ->delete(route('foto.destroy', $photo));

        $deleteResponse->assertRedirect();
        $this->assertDatabaseMissing('photos', ['id' => $photo->id]);
    }
}
