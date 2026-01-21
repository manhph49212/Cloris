<x-app-layout>
<form method="POST" action="{{ route('categories.store') }}">
    @csrf
    <input name="name" placeholder="Tên danh mục">

    <select name="parent_id">
        <option value="">-- Không có cha --</option>
        @foreach($parents as $p)
            <option value="{{ $p->id }}">{{ $p->name }}</option>
        @endforeach
    </select>

    <button>Thêm</button>
</form>
</x-app-layout>
