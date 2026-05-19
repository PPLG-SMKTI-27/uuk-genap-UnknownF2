<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Products
        </h2>
    </x-slot>

    <div class="p-6">

        <a href="{{ route('product.create') }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            Add Product
        </a>

        <table class="w-full mt-4 border">
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>

            @foreach ($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->price }}</td>
                <td>
                    <a href="{{ route('product.edit', $product->id) }}">
                        Edit
                    </a>

                    <form action="{{ route('product.destroy', $product->id) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')

                        <button>
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach

        </table>

    </div>
</x-app-layout>