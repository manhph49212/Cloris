<x-app-layout>
<div class="container">
    <a href="{{ route('categories.create') }}">+ Thêm danh mục</a>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Danh mục cha</th>
            <th>Hành động</th>
        </tr>

        @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->id }}</td>
            <td>{{ $cat->name }}</td>
            <td>{{ $cat->parent?->name }}</td>
            <td>
                <a href="{{ route('categories.edit', $cat) }}">Sửa</a>
                <form action="{{ route('categories.destroy', $cat) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button>Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
</x-app-layout>