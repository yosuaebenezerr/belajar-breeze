<x-layout>

    <article class="py-8 max-w-3xl border-b border-black">
            <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
        <div>
            <a href="#" class="text-base text-gray-500">{{ $post->author->name }}</a> 12 Maret 2024
        </div>
        <p class="text-justify my-4 font-light">
            {{ $post->bodycontent }}
        </p>
        <a href="/posts/" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            back to blogs &laquo;
        </a>
    </article>
</x-layout>
