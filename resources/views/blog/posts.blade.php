<x-layout title="Blog">
    {{-- @dd($posts); --}}
    <h1 class="text-4xl font-bold mb-8">{{ $title }}</h1>
    <hr>
    @foreach ($posts as $post)
        <article class="py-8 max-w-3xl border-b border-black">
            <a href="/post/{{ $post['slug'] }}" class="hover:underline">
                <h1 class="text-3xl font-bold mb-4">{{ $post['title'] }}</h1>
            </a>
            <div>
                <a href="/authors/{{ $post['author']->name }}"
                    class="text-base text-gray-500 hover:underline">{{ $post['author']->name }}</a> 12 Maret 2024 <br>
                <a href="/categories/{{ $post['category']->slug }}"
                    class="text-base text-gray-500 hover:underline">Category Posts :
                    {{ $post['category']->categories }}</a>
            </div>
            <p class="text-justify my-4 font-light">
                {{ Str::limit($post->bodycontent, 200) }}
            </p>
            <a href="/post/{{ $post->slug }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                Baca Selengkapnya &raquo;
            </a>
        </article>
    @endforeach
</x-layout>
