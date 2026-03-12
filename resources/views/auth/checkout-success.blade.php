<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Éxito! - {{ config('app.name') }}</title>
    {{-- Fuente Open Sans que usamos en tus proyectos --}}
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            /* Fondo blanco puro */
            font-family: 'Open Sans', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #2dce89;
            /* Verde éxito de Argon, claro y profesional */
            text-align: center;
        }

        .container {
            max-width: 500px;
            padding: 20px;
        }

        .icon {
            font-size: 80px;
            margin-bottom: 20px;
        }

        h1 {
            font-weight: 600;
            margin-bottom: 10px;
            color: #2dce89;
        }

        p {
            color: #8898aa;
            /* Gris suave para el texto secundario */
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .timer {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #2dce89;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="icon">✓</div>
        <h1>¡Pago Exitoso!</h1>
        <p>Estamos activando tu cuenta Premium.<br>Gracias por confiar en nosotros.</p>

        <div class="loader"></div>

        <div class="timer">
            Redirigiendo en <span id="countdown">5</span>...
        </div>
    </div>

    <script>
        let seconds = 5;
        const countdownEl = document.getElementById('countdown');

        const interval = setInterval(() => {
            seconds--;
            countdownEl.textContent = seconds;
            if (seconds <= 0) {
                clearInterval(interval);
                window.location.href = "{{ route('home') }}";
            }
        }, 1000);
    </script>
</body>

</html>
