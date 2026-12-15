<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace Tests\Controllers\Forum;

use App\Models\Forum\Forum;
use App\Models\Forum\Topic;
use App\Models\Forum\TopicCover;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TopicCoversControllerTest extends TestCase
{
    public function testDestroy(): void
    {
        $user = User::factory()->create();
        $cover = $this->createCover($user);

        $this->expectCountChange(fn () => TopicCover::count(), -1);

        $this
            ->actingAsVerified($user)
            ->delete(route('forum.topic-covers.destroy', $cover))
            ->assertSuccessful();

        $this->assertNull($cover->fresh());
    }

    public function testDestroyAsDifferentUser(): void
    {
        $cover = $this->createCover(User::factory()->create());

        $this->expectCountChange(fn () => TopicCover::count(), 0);

        $this
            ->actingAsVerified(User::factory()->create())
            ->delete(route('forum.topic-covers.destroy', $cover))
            ->assertStatus(403);

        $this->assertNotNull($cover->fresh());
    }

    public function testStore(): void
    {
        $user = User::factory()->create();
        $forum = Forum::factory()->create();

        $this->expectCountChange(fn () => TopicCover::count(), 1);

        $this
            ->actingAsVerified($user)
            ->post(route('forum.topic-covers.store'), [
                'cover_file' => UploadedFile::fake()->image('cover.png'),
                'forum_id' => $forum->getKey(),
            ])
            ->assertSuccessful();
    }

    public function testStoreTopic(): void
    {
        $user = User::factory()->create();
        $forum = Forum::factory()->withAuthorize('reply')->create();
        $topic = Topic::factory()
            ->for($forum)
            ->withPost()
            ->create(['topic_poster' => $user]);

        $this->expectCountChange(fn () => TopicCover::count(), 1);

        $this
            ->actingAsVerified($user)
            ->post(route('forum.topic-covers.store'), [
                'cover_file' => UploadedFile::fake()->image('cover.png'),
                'topic_id' => $topic->getKey(),
            ])
            ->assertSuccessful();

        $this->assertNotNull($topic->fresh()->cover);
    }

    public function testStoreTopicDifferentUser(): void
    {
        $users = User::factory(2)->create();
        $forum = Forum::factory()->withAuthorize('reply')->create();
        $topic = Topic::factory()
            ->for($forum)
            ->withPost()
            ->create(['topic_poster' => $users[0]]);

        $this->expectCountChange(fn () => TopicCover::count(), 0);

        $this
            ->actingAsVerified($users[1])
            ->post(route('forum.topic-covers.store'), [
                'cover_file' => UploadedFile::fake()->image('cover.png'),
                'topic_id' => $topic->getKey(),
            ])
            ->assertStatus(403);

        $this->assertNull($topic->fresh()->cover);
    }

    public function testStoreTopicExistingCover(): void
    {
        $user = User::factory()->create();
        $forum = Forum::factory()->withAuthorize('reply')->create();
        $topic = Topic::factory()
            ->for($forum)
            ->withPost()
            ->create(['topic_poster' => $user]);
        $this->createCover($user, $topic);

        $this
            ->actingAsVerified($user)
            ->post(route('forum.topic-covers.store'), [
                'cover_file' => UploadedFile::fake()->image('cover.png'),
                'topic_id' => $topic->getKey(),
            ])
            ->assertStatus(422);
    }

    public function testStoreRequiresCoverFile(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAsVerified($user)
            ->post(route('forum.topic-covers.store'))
            ->assertStatus(422);
    }

    public function testStoreRequiresExistingForum(): void
    {
        $user = User::factory()->create();

        $this
            ->actingAsVerified($user)
            ->post(route('forum.topic-covers.store'), [
                'cover_file' => UploadedFile::fake()->image('cover.png'),
                'forum_id' => 1,
            ])
            ->assertStatus(404);
    }

    public function testUpdate(): void
    {
        $user = User::factory()->create();
        $cover = $this->createCover($user);
        $oldHash = $cover->hash;

        $this->expectCountChange(fn () => TopicCover::count(), 0);

        $this
            ->actingAsVerified($user)
            ->put(route('forum.topic-covers.update', $cover), [
                'cover_file' => UploadedFile::fake()->image('new_cover.png', 11, 11),
            ])
            ->assertSuccessful()
            ->assertJsonPath('id', $cover->getKey());

        $this->assertNotSame($cover->fresh()->hash, $oldHash);
    }

    public function testUpdateAsDifferentUser(): void
    {
        $cover = $this->createCover(User::factory()->create());

        $this
            ->actingAsVerified(User::factory()->create())
            ->put(route('forum.topic-covers.update', $cover), [
                'cover_file' => UploadedFile::fake()->image('new_cover.png', 11, 11),
            ])
            ->assertStatus(403);
    }

    public function testUpdateMissingCover(): void
    {
        $this
            ->actingAsVerified(User::factory()->create())
            ->put(route('forum.topic-covers.update', 1))
            ->assertStatus(404);
    }

    public function testUpdateWithoutFile(): void
    {
        $user = User::factory()->create();
        $cover = $this->createCover($user);

        $this
            ->actingAsVerified($user)
            ->put(route('forum.topic-covers.update', $cover))
            ->assertStatus(422);
    }

    protected function setUp(): void
    {
        parent::setUp();
        \Storage::fake('local');
    }

    private function createCover(User $user, ?Topic $topic = null): TopicCover
    {
        $file = UploadedFile::fake()->image('cover.png');
        return TopicCover::upload($file->getRealPath(), $user, $topic);
    }
}
