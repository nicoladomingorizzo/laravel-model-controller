<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel Movie</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>

<body>

    <div class="main-container">

        <!-- AGGIUNTO IL TITOLO CON CLASSE .app-title per testare il CSS -->
        <h1 class="app-title">Catalogo Film</h1>

        <div class="card-grid">

            @foreach ($movies as $movie)
                <div class="movie-card">

                    <div class="card-header">
                        <h5 class="card-title">{{ $movie['title'] }}</h5>
                        <span class="card-subtitle">{{ $movie['original_title'] }}</span>
                    </div>

                    <div class="card-body">
                        <p>
                            <strong>Nazione:</strong> {{ $movie['nationality'] }}
                        </p>
                        <p>
                            <strong>Data Rilascio:</strong> {{ $movie['date'] }}
                        </p>

                        <!-- AGGIUNTO LO SPACER per forzare il footer in fondo -->
                        <div class="spacer"></div>

                    </div>

                    <div class="card-footer">
                        <span class="card-vote">
                            Voto: {{ $movie['vote'] }}
                        </span>
                    </div>

                </div>
            @endforeach

        </div>
    </div>

</body>

</html>
