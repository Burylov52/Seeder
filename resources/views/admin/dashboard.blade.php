<x-layout>
    <section class="container mx-auto py-8">
        <h2 class="text-2xl font-bold text-center">Categories</h2>
        <div class="grid py-6 gap-y-2">
            <form class="mx-auto grid grid-cols-2 w-full lg:w-1/2 md:w-2/3" action="{{ route('admin.destroy.categories') }}" method="post">
                @method('DELETE')
                @csrf
                <select name="category" class="border p-2 rounded">
                    @if (count($categories) == 0)
                        <option selected disabled>Not Category</option>
                    @else
                        <option selected disabled>Select Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    @endif
                </select>
                <button class="bg-gray-900 text-gray-50 rounded hover:text-orange-400">Delete</button>
            </form>
            <form class="mx-auto grid grid-cols-2 w-full lg:w-1/2 md:w-2/3" action="{{ route('admin.store.categories') }}" method="post">
                @csrf
                <div class="grid relative">
                    <input type="text" name="name" class="border p-2 rounded" placeholder="Insert new category">
                    @error('name')
                        <span class="text-sm text-red-400 absolute -bottom-6">{{ $message }}</span>
                    @enderror
                    
                </div>
                
                <button class="bg-gray-900 text-gray-50 rounded hover:text-orange-400">Add Category</button>
            </form>
        </div>
        
        
    </section>
    
        
    
</x-layout>