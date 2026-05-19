<x-app-layout>

    <div class="p-6">

        <form action="{{ route('product.create') }}" method="POST">
            @csrf

            <input type="text"
                   name="name"
                   placeholder="Name"
                   class="border p-2 w-full mt-2">

            <input type="number"
                   name="price"
                   placeholder="Price"
                   class="border p-2 w-full">

            <button class="bg-blue-500 text-white px-4 py-2 mt-3 rounded">
                Save
            </button>

        </form>

    </div>

</x-app-layout>