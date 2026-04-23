<x-layout>
    <section class="container mx-auto py-8 h-full ">
        <h1 class="text-3xl font-bold text-center">Posts</h1>
        @if(count($posts) == 100)
            <div class="w-full h-full flex justify-center items-center">
                <span class="text-gray-300 text-8xl font-bold">Post not found</span>
            </div>
        @else

            <div class="grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 p-4">
                @foreach ($posts as $post)
                    <article class="grid gap-y-2 border border-gray-200 p-2 hover:scale-102 transition duration-700 ease-in-out">
                        <img src="{{ $post->image }}" alt="">
                        <h2 class="text-2xl font-bold">{{ $post->name }}</h2>
                        <p class="text-sm">{{ $post->description }}</p>
                        <ul class="flex justify-between">
                            <li>
                                <span class="font-bold">Created at:</span>
                                <span class="text-xl">{{ $post->created_at->format('d.m.Y') }}</span>
                            </li>
                            <li>
                                <a href="" class="text-blue-500">Read more ...</a>
                            </li>
                        </ul>
                    </article>
                    
                @endforeach
            </div>
        @endif    
    </section>
</x-layout>