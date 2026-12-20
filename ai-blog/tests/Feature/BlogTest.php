<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_search_and_filter_together(): void
    {
        $post = Post::factory()->create(['title' => 'Mountain journal']);
        Post::factory()->create(['title' => 'Unrelated']);
        $this->get(route('posts.index', ['search' => 'Mountain', 'category' => $post->category_id]))->assertOk()->assertSee('Mountain journal')->assertDontSee('Unrelated');
    }

    public function test_guests_cannot_write(): void
    {
        $this->get(route('posts.create'))->assertRedirect(route('login'));
        $this->post(route('posts.store'), [])->assertRedirect(route('login'));
    }

    public function test_author_can_create_update_and_delete_without_assigning_another_owner(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $data = ['title' => 'First story', 'body' => 'My story', 'category_id' => Category::factory()->create()->id, 'feature_image' => 'https://picsum.photos/seed/story/1200/800', 'user_id' => $other->id];
        $this->actingAs($user)->post(route('posts.store'), $data)->assertRedirect();
        $post = Post::firstOrFail();
        $this->assertSame($user->id, $post->user_id);
        $data['title'] = 'Updated story';
        $this->put(route('posts.update', $post), $data)->assertRedirect(route('posts.show', $post));
        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Updated story']);
        $comment = Comment::factory()->for($post)->create();
        $this->delete(route('posts.destroy', $post))->assertRedirect(route('posts.index'));
        $this->assertModelMissing($post);
        $this->assertModelMissing($comment);
    }

    public function test_other_users_cannot_modify_posts(): void
    {
        $post = Post::factory()->create();
        $this->actingAs(User::factory()->create());
        $this->get(route('posts.edit', $post))->assertForbidden();
        $this->put(route('posts.update', $post), ['title' => 'Hacked'])->assertForbidden();
        $this->delete(route('posts.destroy', $post))->assertForbidden();
        $this->assertModelExists($post);
    }

    public function test_invalid_posts_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())->post(route('posts.store'), [
            'feature_image' => 'https://example.com/image.jpg', 'category_id' => 999,
        ])->assertSessionHasErrors(['title', 'body', 'category_id', 'feature_image']);
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_comments_use_authenticated_owner_and_enforce_delete_permissions(): void
    {
        $post = Post::factory()->create();
        $author = User::factory()->create();
        $this->actingAs($author)->post(route('comments.store', $post), ['content' => 'A thoughtful note', 'user_id' => $post->user_id])->assertRedirect(route('posts.show', $post));
        $comment = Comment::firstOrFail();
        $this->assertSame($author->id, $comment->user_id);
        $this->actingAs(User::factory()->create())->delete(route('comments.destroy', $comment))->assertForbidden();
        $this->assertModelExists($comment);
        $this->actingAs($author)->delete(route('comments.destroy', $comment))->assertRedirect();
        $this->assertModelMissing($comment);
        $comment = Comment::factory()->for($post)->create();
        $this->actingAs($post->user)->delete(route('comments.destroy', $comment))->assertRedirect();
        $this->assertModelMissing($comment);
    }

    public function test_comments_require_login_and_valid_content(): void
    {
        $post = Post::factory()->create();
        $this->post(route('comments.store', $post), ['content' => 'Hello'])->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->post(route('comments.store', $post), ['content' => ''])->assertSessionHasErrors('content');
        $this->post(route('comments.store', $post), ['content' => str_repeat('a', 2001)])->assertSessionHasErrors('content');
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_post_and_comment_html_is_escaped(): void
    {
        $post = Post::factory()->create(['body' => '<script>alert(1)</script>']);
        Comment::factory()->for($post)->create(['content' => '<script>alert(2)</script>']);
        $this->get(route('posts.show', $post))->assertOk()->assertSee('<script>alert(1)</script>')->assertSee('<script>alert(2)</script>')->assertDontSee('<script>alert(1)</script>',false)->assertDontSee('<script>alert(2)</script>',false);
    }
}
