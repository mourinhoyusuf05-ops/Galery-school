<?php

use App\Models\Album;
use App\Models\Comment;
use App\Models\Location;
use App\Models\Photo;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * Build a guest session for a member.
 *
 * @return array<string, array<string, string>>
 */
function memberSession(string $token = 'guest-token', string $name = 'Tester'): array
{
    return [
        'visitor' => [
            'role' => 'member',
            'name' => $name,
            'token' => $token,
        ],
    ];
}

/**
 * Build a guest session for an admin.
 *
 * @return array<string, array<string, string>>
 */
function adminSession(string $token = 'admin-token'): array
{
    return [
        'visitor' => [
            'role' => 'admin',
            'name' => 'Admin Sekolah',
            'token' => $token,
        ],
    ];
}

it('shows both login options on the entry screen', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Masuk sebagai Member (Guest)')
        ->assertSee('Masuk sebagai Admin');
});

it('lets a member enter as a guest', function () {
    $this->post(route('login.member'), ['name' => 'Nathan'])
        ->assertRedirect(route('gallery.index'))
        ->assertSessionHas('visitor.role', 'member')
        ->assertSessionHas('visitor.name', 'Nathan');

    $this->get(route('gallery.index'))
        ->assertOk()
        ->assertSee('Feed Galeri');
});

it('generates a guest name when no name is provided', function () {
    $this->post(route('login.member'))
        ->assertRedirect(route('gallery.index'));

    expect(session('visitor.name'))->toStartWith('Tamu ');
});

it('shows login fail and a try again button after an incorrect admin password', function () {
    $this->from('/')
        ->post(route('login.admin'), ['password' => 'wrong-password'])
        ->assertRedirect('/')
        ->assertSessionHasErrors('password');

    $this->get('/')
        ->assertOk()
        ->assertSee('Login fail')
        ->assertSee('Try again');
});

it('lets an admin enter with the required password', function () {
    $this->post(route('login.admin'), ['password' => 'admin#123445'])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('visitor.role', 'admin');
});

it('toggles a like for the current guest', function () {
    $photo = Photo::factory()->withoutLocation()->create();

    $this->withSession(memberSession('guest-1'))
        ->post(route('likes.toggle', $photo))
        ->assertRedirect();

    expect($photo->likes()->where('visitor_token', 'guest-1')->exists())->toBeTrue();

    $this->withSession(memberSession('guest-1'))
        ->post(route('likes.toggle', $photo));

    expect($photo->likes()->where('visitor_token', 'guest-1')->exists())->toBeFalse();
});

it('lets a member comment and then edit their own comment', function () {
    $photo = Photo::factory()->withoutLocation()->create();

    $this->withSession(memberSession('guest-1', 'Nathan'))
        ->post(route('comments.store', $photo), ['body' => 'Keren!'])
        ->assertRedirect();

    $comment = $photo->comments()->first();

    expect($comment->author_name)->toBe('Nathan')
        ->and($comment->visitor_token)->toBe('guest-1');

    $this->withSession(memberSession('guest-1', 'Nathan'))
        ->patch(route('comments.update', $comment), ['body' => 'Keren sekali!'])
        ->assertRedirect();

    expect($comment->fresh()->body)->toBe('Keren sekali!');
});

it('lets a member delete their own comment', function () {
    $comment = Comment::factory()->create(['visitor_token' => 'guest-1']);

    $this->withSession(memberSession('guest-1'))
        ->delete(route('comments.destroy', $comment))
        ->assertRedirect();

    expect(Comment::find($comment->id))->toBeNull();
});

it('prevents a member from editing or deleting another guest comment', function () {
    $comment = Comment::factory()->create(['visitor_token' => 'someone-else']);

    $this->withSession(memberSession('guest-1'))
        ->patch(route('comments.update', $comment), ['body' => 'Tidak boleh'])
        ->assertForbidden();

    $this->withSession(memberSession('guest-1'))
        ->delete(route('comments.destroy', $comment))
        ->assertForbidden();

    expect($comment->fresh()->body)->not->toBe('Tidak boleh');
});

it('lets an admin delete any comment', function () {
    $comment = Comment::factory()->create(['visitor_token' => 'someone-else']);

    $this->withSession(adminSession())
        ->delete(route('comments.destroy', $comment))
        ->assertRedirect();

    expect(Comment::find($comment->id))->toBeNull();
});

it('blocks members from the admin dashboard', function () {
    $this->withSession(memberSession())
        ->get(route('admin.index'))
        ->assertForbidden();
});

it('lets an admin add a location and normalizes an iframe embed', function () {
    $this->withSession(adminSession())
        ->post(route('admin.locations.store'), [
            'name' => 'Perpustakaan',
            'address' => 'Lantai 1',
            'maps_embed_url' => '<iframe src="https://maps.google.com/maps?q=test&output=embed"></iframe>',
        ])
        ->assertRedirect(route('admin.index'));

    $location = Location::where('name', 'Perpustakaan')->first();

    expect($location)->not->toBeNull()
        ->and($location->maps_embed_url)->toBe('https://maps.google.com/maps?q=test&output=embed');
});

it('lets an admin upload a photo', function () {
    Storage::fake('public');

    $location = Location::factory()->create();
    $album = Album::factory()->create();

    $this->withSession(adminSession())
        ->post(route('admin.photos.store'), [
            'title' => 'Foto Baru',
            'description' => 'Deskripsi foto',
            'album_id' => $album->id,
            'location_id' => $location->id,
            'image' => UploadedFile::fake()->image('foto.jpg'),
        ])
        ->assertRedirect(route('admin.index'));

    $photo = Photo::where('title', 'Foto Baru')->first();

    expect($photo)->not->toBeNull()
        ->and($photo->album_id)->toBe($album->id)
        ->and($photo->location_id)->toBe($location->id);

    Storage::disk('public')->assertExists($photo->image_path);
});

it('lets an admin update the website profile', function () {
    Storage::fake('public');

    $this->withSession(adminSession())
        ->patch(route('admin.profile.update'), [
            'school_name' => 'SMK TI Dwiguna Baru',
            'tagline' => 'Tagline baru sekolah',
            'address' => 'Jl. Baru No. 1',
            'maps_embed_url' => 'https://maps.google.com/maps?q=baru&output=embed',
            'maps_link' => 'https://www.google.com/maps/search/?api=1&query=baru',
        ])
        ->assertRedirect(route('admin.index'));

    expect(Setting::get('school_name'))->toBe('SMK TI Dwiguna Baru')
        ->and(Setting::get('tagline'))->toBe('Tagline baru sekolah')
        ->and(Setting::get('address'))->toBe('Jl. Baru No. 1');
});

it('shows the updated profile name across the gallery', function () {
    Setting::setMany(['school_name' => 'Sekolah Contoh']);

    $this->withSession(memberSession())
        ->get(route('gallery.index'))
        ->assertOk()
        ->assertSee('Sekolah Contoh');
});

it('shows the album manager on the admin dashboard', function () {
    $this->withSession(adminSession())
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Tambah Album')
        ->assertDontSee('Tambah Video Baru')
        ->assertDontSee('Kelola Video');
});

it('lets an admin create an album', function () {
    $this->withSession(adminSession())
        ->post(route('admin.albums.store'), [
            'name' => 'Album Baru',
            'description' => 'Kegiatan semester ini',
        ])
        ->assertRedirect(route('admin.index'));

    expect(Album::where('name', 'Album Baru')->first())->not->toBeNull();
});

it('keeps media when an admin deletes an album', function () {
    $album = Album::factory()->create();
    $photo = Photo::factory()->create(['album_id' => $album->id]);

    $this->withSession(adminSession())
        ->delete(route('admin.albums.destroy', $album))
        ->assertRedirect(route('admin.index'));

    expect(Album::find($album->id))->toBeNull()
        ->and($photo->fresh()->album_id)->toBeNull();
});

it('forbids members from managing albums', function () {
    $this->withSession(memberSession())
        ->post(route('admin.albums.store'), [])
        ->assertForbidden();
});

it('lets an admin replace and then remove the school logo', function () {
    Storage::fake('public');

    $this->withSession(adminSession())
        ->patch(route('admin.profile.update'), [
            'school_name' => 'SMK TI Dwiguna',
            'logo' => UploadedFile::fake()->image('logo.png'),
        ])
        ->assertRedirect(route('admin.index'));

    $logoPath = Setting::get('logo_path');

    expect($logoPath)->not->toBeNull();

    Storage::disk('public')->assertExists($logoPath);

    $this->withSession(adminSession())
        ->delete(route('admin.profile.logo.destroy'))
        ->assertRedirect(route('admin.index'));

    expect(Setting::get('logo_path'))->toBeNull();

    Storage::disk('public')->assertMissing($logoPath);
});

it('renders albums in the gallery', function () {
    $album = Album::factory()->create(['name' => 'Album Khusus']);
    Photo::factory()->create(['album_id' => $album->id]);

    $this->withSession(memberSession())
        ->get(route('gallery.index'))
        ->assertOk()
        ->assertSee('Album Khusus');
});

it('filters gallery media by the selected album', function () {
    $album = Album::factory()->create(['name' => 'Album Filter']);

    Photo::factory()->create([
        'title' => 'Foto Di Dalam Album',
        'album_id' => $album->id,
    ]);
    Photo::factory()->create(['title' => 'Foto Di Luar Album']);

    $this->withSession(memberSession())
        ->get(route('gallery.index', ['album' => $album->id]))
        ->assertOk()
        ->assertSee('Foto Di Dalam Album')
        ->assertDontSee('Foto Di Luar Album');
});

it('lets an admin add a location by pasting a plain Google Maps link', function () {
    $this->withSession(adminSession())
        ->post(route('admin.locations.store'), [
            'name' => 'Lab Komputer',
            'address' => 'Gedung Utama, Lantai 2',
            'maps_embed_url' => 'https://www.google.com/maps/place/SMK+TI+Dwiguna/@-6.91,107.61,17z/data=!3m1!4b1!4m6!3m5!1s0x0:0x0!8m2!3d-6.91!4d107.61',
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasNoErrors();

    $location = Location::where('name', 'Lab Komputer')->firstOrFail();

    expect($location->maps_embed_url)
        ->toBe('https://www.google.com/maps?q=-6.91%2C107.61&output=embed');
});

it('lets an admin add a location with a short Google Maps link', function () {
    $this->withSession(adminSession())
        ->post(route('admin.locations.store'), [
            'name' => 'Aula',
            'maps_embed_url' => 'https://maps.app.goo.gl/AbCdEfGhIj',
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasNoErrors();

    expect(Location::where('name', 'Aula')->firstOrFail()->maps_embed_url)
        ->not->toBeNull();
});

it('lets an admin add a location using the maps_link field', function () {
    $this->withSession(adminSession())
        ->post(route('admin.locations.store'), [
            'name' => 'Perpustakaan',
            'maps_link' => 'https://www.google.com/maps?q=Perpustakaan',
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasNoErrors();

    expect(Location::where('name', 'Perpustakaan')->firstOrFail()->maps_embed_url)
        ->toBe('https://www.google.com/maps?q=Perpustakaan&output=embed');
});

it('lets an admin add a location without any Google Maps link', function () {
    $this->withSession(adminSession())
        ->post(route('admin.locations.store'), ['name' => 'Tanpa Peta'])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasNoErrors();

    expect(Location::where('name', 'Tanpa Peta')->firstOrFail()->maps_embed_url)
        ->toBeNull();
});

it('lets an admin create an album with release year, comment toggle, and 1-34 photos in one go', function () {
    Storage::fake('public');

    $location = Location::factory()->create();

    $this->withSession(adminSession())
        ->post(route('admin.albums.store'), [
            'name' => 'Kegiatan 2026',
            'description' => 'Sekali jalan',
            'release_year' => 2026,
            'comments_enabled' => '1',
            'location_id' => $location->id,
            'photos' => [
                UploadedFile::fake()->image('foto-1.jpg'),
                UploadedFile::fake()->image('foto-2.jpg'),
                UploadedFile::fake()->image('foto-3.jpg'),
            ],
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasNoErrors();

    $album = Album::where('name', 'Kegiatan 2026')->firstOrFail();

    expect($album->release_year)->toBe(2026)
        ->and($album->comments_enabled)->toBeTrue()
        ->and($album->photos()->count())->toBe(3)
        ->and($album->photos()->first()->location_id)->toBe($location->id);

    Storage::disk('public')->assertExists($album->photos()->first()->image_path);
});

it('lets an admin create an album with a single photo in the combined flow', function () {
    Storage::fake('public');

    $this->withSession(adminSession())
        ->post(route('admin.albums.store'), [
            'name' => 'Album Satu Foto',
            'photos' => [UploadedFile::fake()->image('satu.jpg')],
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasNoErrors();

    $album = Album::where('name', 'Album Satu Foto')->firstOrFail();

    expect($album->photos()->count())->toBe(1);
});

it('lets an admin create an album without photos and with comments closed', function () {
    $this->withSession(adminSession())
        ->post(route('admin.albums.store'), [
            'name' => 'Album Kosong',
            'comments_enabled' => '0',
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasNoErrors();

    $album = Album::where('name', 'Album Kosong')->firstOrFail();

    expect($album->comments_enabled)->toBeFalse()
        ->and($album->photos()->count())->toBe(0);
});

it('lets an admin close and reopen comments for an album', function () {
    $album = Album::factory()->create(['comments_enabled' => true]);

    $this->withSession(adminSession())
        ->patch(route('admin.albums.comments.toggle', $album))
        ->assertRedirect(route('admin.index'));

    expect($album->fresh()->comments_enabled)->toBeFalse();

    $this->withSession(adminSession())
        ->patch(route('admin.albums.comments.toggle', $album))
        ->assertRedirect(route('admin.index'));

    expect($album->fresh()->comments_enabled)->toBeTrue();
});

it('blocks new comments on a photo in a comments-closed album', function () {
    $album = Album::factory()->create(['comments_enabled' => false]);
    $photo = Photo::factory()->create(['album_id' => $album->id]);

    $this->withSession(memberSession('guest-1', 'Nathan'))
        ->post(route('comments.store', $photo), ['body' => 'Halo'])
        ->assertForbidden();

    expect($photo->comments()->count())->toBe(0);
});

it('allows new comments on a photo in a comments-open album', function () {
    $album = Album::factory()->create(['comments_enabled' => true]);
    $photo = Photo::factory()->create(['album_id' => $album->id]);

    $this->withSession(memberSession('guest-1', 'Nathan'))
        ->post(route('comments.store', $photo), ['body' => 'Halo'])
        ->assertRedirect();

    expect($photo->comments()->count())->toBe(1);
});

it('renders the dedicated Tambah Album page for admins', function () {
    $this->withSession(adminSession())
        ->get(route('admin.albums.create'))
        ->assertOk()
        ->assertSee('Tambah Album')
        ->assertSee('name="photos[]"', false);
});

it('forbids members from opening the Tambah Album page', function () {
    $this->withSession(memberSession())
        ->get(route('admin.albums.create'))
        ->assertForbidden();
});

it('renders the Edit Foto page for admins', function () {
    $photo = Photo::factory()->create(['title' => 'Foto Lama']);

    $this->withSession(adminSession())
        ->get(route('admin.photos.edit', $photo))
        ->assertOk()
        ->assertSee('Edit Foto')
        ->assertSee('Foto Lama');
});

it('lets an admin update a photo details, album, and location', function () {
    $album = Album::factory()->create();
    $location = Location::factory()->create();
    $photo = Photo::factory()->create(['title' => 'Lama', 'description' => 'desk lama']);

    $this->withSession(adminSession())
        ->patch(route('admin.photos.update', $photo), [
            'title' => 'Baru',
            'description' => 'desk baru',
            'album_id' => $album->id,
            'location_id' => $location->id,
        ])
        ->assertRedirect(route('admin.photos.edit', $photo))
        ->assertSessionHasNoErrors();

    $photo->refresh();

    expect($photo->title)->toBe('Baru')
        ->and($photo->description)->toBe('desk baru')
        ->and($photo->album_id)->toBe($album->id)
        ->and($photo->location_id)->toBe($location->id);
});

it('lets an admin replace a photo image when editing', function () {
    Storage::fake('public');

    $photo = Photo::factory()->create(['image_path' => 'gallery/lama.jpg']);
    Storage::disk('public')->put($photo->image_path, 'old');

    $this->withSession(adminSession())
        ->patch(route('admin.photos.update', $photo), [
            'title' => $photo->title,
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ])
        ->assertRedirect(route('admin.photos.edit', $photo))
        ->assertSessionHasNoErrors();

    $photo->refresh();

    expect($photo->image_path)->not->toBe('gallery/lama.jpg');

    Storage::disk('public')->assertExists($photo->image_path);
    Storage::disk('public')->assertMissing('gallery/lama.jpg');
});

it('forbids members from editing a photo', function () {
    $photo = Photo::factory()->create();

    $this->withSession(memberSession())
        ->get(route('admin.photos.edit', $photo))
        ->assertForbidden();

    $this->withSession(memberSession())
        ->patch(route('admin.photos.update', $photo), ['title' => 'X'])
        ->assertForbidden();
});

it('shows a Tambah Album action next to Tambah Foto Baru', function () {
    $this->withSession(adminSession())
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Tambah Foto Baru')
        ->assertSee('+ Tambah Album');
});

it('shows a + Tambah Lokasi button on the admin dashboard', function () {
    $this->withSession(adminSession())
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('ADD LOCATION');
});

it('renders the dedicated Tambah Lokasi page for admins', function () {
    $this->withSession(adminSession())
        ->get(route('admin.locations.create'))
        ->assertOk()
        ->assertSee('Tambah Lokasi')
        ->assertSee('Simpan Lokasi');
});

it('forbids members from opening the Tambah Lokasi page', function () {
    $this->withSession(memberSession())
        ->get(route('admin.locations.create'))
        ->assertForbidden();
});

it('shows school location and created-by line in the footer', function () {
    $this->withSession(adminSession())
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('SMK TI Dwiguna')
        ->assertSee('Lihat lokasi di Google Maps')
        ->assertSee('Website created by Nathan');
});

it('shows an ADD LOCATION button under Link Google Maps', function () {
    $this->withSession(adminSession())
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Link Google Maps')
        ->assertSee('ADD LOCATION');
});
