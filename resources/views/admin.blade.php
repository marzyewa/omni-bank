<h1>Админка</h1>

<h2>Добавить калькулятор</h2>

<form action="/admin" method="POST">

    @csrf

    <input type="text" name="name" placeholder="Название">

    <input type="number" step="0.01" name="rate" placeholder="Ставка">

    <button type="submit">
        Добавить
    </button>

</form>

<hr>

@foreach ($calculators as $calculator)

    <form action="/admin/{{ $calculator->id }}" method="POST">

        @csrf

        @method('PUT')

        <input
            type="text"
            name="name"
            value="{{ $calculator->name }}"
        >

        <input
            type="number"
            step="0.01"
            name="rate"
            value="{{ $calculator->rate }}"
        >

        <button type="submit">
            Сохранить
        </button>

    </form>

    <form action="/admin/{{ $calculator->id }}" method="POST">

        @csrf

        @method('DELETE')

        <button type="submit">
            Удалить
        </button>

    </form>

    <hr>

@endforeach