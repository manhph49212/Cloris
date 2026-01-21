<x-app-layout>
<form method="POST" action="{{ route('categories.update', $category) }}">
    @csrf @method('PUT')

    <input name="name" value="{{ $category->name }}">

    <select name="parent_id">
        <option value="">-- Không có cha --</option>
        @foreach($parents as $p)
            <option value="{{ $p->id }}" @selected($category->parent_id == $p->id)>
                {{ $p->name }}
            </option>
        @endforeach
    </select>

    <button>Cập nhật</button>
</form>
</x-app-layout>
