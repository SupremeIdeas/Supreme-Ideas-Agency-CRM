<?php

namespace App\Http\Controllers;

use App\Models\AgencyBlogPost;

class AgencyBlogShowController extends Controller
{
    public function __invoke(string $slug)
    {
        $post = AgencyBlogPost::published()->where('slug', $slug)->firstOrFail();

        $ordered = AgencyBlogPost::published()->ordered()->get();
        $index = $ordered->search(fn ($p) => $p->id === $post->id);
        $next = $index !== false ? $ordered->get(($index + 1) % $ordered->count()) : null;
        $prev = $index !== false ? $ordered->get(($index - 1 + $ordered->count()) % $ordered->count()) : null;

        $related = AgencyBlogPost::published()
            ->where('id', '!=', $post->id)
            ->when($post->categories, fn ($q) => $q->where(function ($q2) use ($post) {
                foreach ($post->categories as $slug) {
                    $q2->orWhereJsonContains('categories', $slug);
                }
            }))
            ->ordered()
            ->limit(3)
            ->get();

        return view('agency.blog-show', [
            'post' => $post,
            'next' => $next && $next->id !== $post->id ? $next : null,
            'prev' => $prev && $prev->id !== $post->id ? $prev : null,
            'related' => $related,
        ]);
    }
}
