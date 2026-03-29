<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Soal 3</title>
</head>

<body>
    <h1>Soal 3</h1>

    <form action="/soal3" method="GET">
        <label for="type">Type: </label>
        <select name="type" id="type">
            <option value="">PILIH</option>
            <option value="A" {{ ($type ?? '') == 'A' ? 'selected' : '' }}>Option A</option>
            <option value="B" {{ ($type ?? '') == 'B' ? 'selected' : '' }}>Option B</option>
        </select>
        <br><br>

        <label for="qty">Jumlah Barang: </label>
        <input type="number" name="qty" id="qty" value="{{ $qty ?? '' }}">
        <br><br>

        <label for="day">Hari: </label>
        <select name="day" id="day">
            <option value="">PILIH</option>
            <option value="Senin" {{ ($day ?? '') == 'Senin' ? 'selected' : '' }}>Senin</option>
            <option value="Kamis" {{ ($day ?? '') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
            <option value="Jumat" {{ ($day ?? '') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
        </select>
        <br><br>

        <button type="submit">Submit</button>
    </form>

    @if (isset($total))
        <h2>Total Harga: {{ $total }}</h2>
    @endif
</body>

</html>
