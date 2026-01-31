<div>
    <form action="{{ route('zayavka.store') }}" method="post">
        @csrf

        <div>
            <label for="name">Наименование курса</label>
            <select name="name" id="name" required>
                <option value="">Выберите курс</option>
                @foreach($courses as $course)
                    <option value="{{ $course }}">
                        {{ $course }}
                    </option>
                @endforeach
            </select>
            @error('name')
            <div style="color: red; font-size: 12px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label for="date">Дата начала обучения</label>
            <input type="date" name="date" id="date" placeholder="дд.мм.гггг"
                   value="" required>
            @error('date')
            <div style="color: red; font-size: 12px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom: 15px;">
            <label>Способ оплаты:</label><br>
            <label>
                <input type="radio" name="payment_method" value="cash"
                       required>
                Наличными
            </label><br>
            <label>
                <input type="radio" name="payment_method" value="transfer">
                Переводом по номеру телефона
            </label>
            @error('payment_method')
            <div style="color: red; font-size: 12px;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Отправить</button>

        @if(session('success'))
            <div style="color: green; margin-top: 10px;">
                {{ session('success') }}
            </div>
        @endif
    </form>
</div>


<style></style>
