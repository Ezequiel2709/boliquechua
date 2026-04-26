<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprende Quechua - {{ $categoria->nombre }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            color: white;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 2.5em;
        }
        .header .icono {
            font-size: 3em;
        }
        .volver {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .volver:hover {
            background: rgba(255,255,255,0.4);
        }
        .tarjeta {
            background: white;
            border-radius: 30px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .pregunta {
            font-size: 2.5em;
            color: #1e3c72;
            margin-bottom: 30px;
        }
        .opciones {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin: 30px 0;
        }
        .opcion {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 15px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1em;
            border: 2px solid transparent;
        }
        .opcion:hover {
            background: #e0e0e0;
            transform: scale(1.02);
        }
        .correcta {
            background: #4caf50 !important;
            color: white;
            border-color: #388e3c;
        }
        .incorrecta {
            background: #f44336 !important;
            color: white;
            border-color: #d32f2f;
        }
        .siguiente {
            background: #ff9800;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 30px;
            font-size: 1.2em;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
        }
        .siguiente:hover {
            background: #f57c00;
            transform: scale(1.05);
        }
        .puntuacion {
            text-align: center;
            color: white;
            font-size: 1.2em;
            margin-top: 20px;
        }
        .mensaje {
            font-size: 1.2em;
            margin-top: 15px;
            padding: 10px;
            border-radius: 10px;
        }
        .feedback-correcto {
            background: #d4edda;
            color: #155724;
        }
        .feedback-incorrecto {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ url('/') }}" class="volver">← Volver a categorías</a>
        
        <div class="header">
            <div class="icono">{{ $categoria->icono }}</div>
            <h1>{{ $categoria->nombre }}</h1>
            <p>Aprende estas palabras en quechua</p>
        </div>
        
        @if(count($palabras) > 0)
            <div id="game-container">
                <!-- El juego se carga con JavaScript -->
            </div>
            <div class="puntuacion" id="puntuacion">⭐ Puntuación: 0</div>
        @else
            <div class="tarjeta">
                <p>No hay palabras en esta categoría todavía.</p>
                <a href="{{ url('/') }}" class="volver">Volver</a>
            </div>
        @endif
    </div>
    
    @if(count($palabras) > 0)
    <script>
        const palabras = @json($palabras);
        let indiceActual = 0;
        let puntuacion = 0;
        let opciones = [];
        let respuestaSeleccionada = false;
        
        function generarOpciones(palabraCorrecta, todasLasPalabras, indiceActual) {
            let opcionesLista = [palabraCorrecta];
            let otras = todasLasPalabras.filter((p, idx) => idx !== indiceActual);
            otras.sort(() => Math.random() - 0.5);
            for(let i = 0; i < Math.min(3, otras.length); i++) {
                opcionesLista.push(otras[i].palabra_espanol);
            }
            for(let i = opcionesLista.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [opcionesLista[i], opcionesLista[j]] = [opcionesLista[j], opcionesLista[i]];
            }
            return opcionesLista;
        }
        
        function renderizarPregunta() {
            const palabraActual = palabras[indiceActual];
            opciones = generarOpciones(palabraActual.palabra_espanol, palabras, indiceActual);
            respuestaSeleccionada = false;
            
            let html = `
                <div class="tarjeta">
                    <div class="pregunta">❓ ${palabraActual.palabra_quechua}</div>
                    <div class="opciones">
                        ${opciones.map((opcion, idx) => `
                            <div class="opcion" onclick="verificarRespuesta('${opcion.replace(/'/g, "\\'")}', this)">
                                ${opcion}
                            </div>
                        `).join('')}
                    </div>
                    <div id="feedback"></div>
                    <div id="btn-siguiente"></div>
                </div>
            `;
            
            document.getElementById('game-container').innerHTML = html;
        }
        
        function verificarRespuesta(seleccion, element) {
            if(respuestaSeleccionada) return;
            respuestaSeleccionada = true;
            
            const palabraActual = palabras[indiceActual];
            const feedbackDiv = document.getElementById('feedback');
            
            if(seleccion === palabraActual.palabra_espanol) {
                puntuacion += palabraActual.puntos;
                feedbackDiv.innerHTML = '<div class="mensaje feedback-correcto">✅ ¡Correcto! Muy bien 👍</div>';
                element.classList.add('correcta');
            } else {
                feedbackDiv.innerHTML = `<div class="mensaje feedback-incorrecto">❌ Incorrecto. La respuesta correcta es: ${palabraActual.palabra_espanol}</div>`;
                element.classList.add('incorrecta');
                document.querySelectorAll('.opcion').forEach(el => {
                    if(el.innerText === palabraActual.palabra_espanol) {
                        el.classList.add('correcta');
                    }
                });
            }
            
            document.getElementById('puntuacion').innerHTML = `⭐ Puntuación: ${puntuacion}`;
            
            document.querySelectorAll('.opcion').forEach(el => {
                el.style.pointerEvents = 'none';
            });
            
            let botonHtml = '';
            if(indiceActual + 1 < palabras.length) {
                botonHtml = '<button class="siguiente" onclick="siguientePalabra()">Siguiente palabra →</button>';
            } else {
                botonHtml = '<button class="siguiente" onclick="terminarJuego()">🏆 Ver resultado final 🏆</button>';
            }
            document.getElementById('btn-siguiente').innerHTML = botonHtml;
        }
        
        function siguientePalabra() {
            indiceActual++;
            renderizarPregunta();
        }
        
        function terminarJuego() {
            let mensajeFinal = '';
            let totalMaximo = palabras.reduce((sum, p) => sum + p.puntos, 0);
            if(puntuacion === totalMaximo) {
                mensajeFinal = '🎉 ¡PERFECTO! Eres un experto en quechua 🎉';
            } else if(puntuacion >= totalMaximo * 0.7) {
                mensajeFinal = '👍 ¡Muy bien! Sigue practicando 👍';
            } else {
                mensajeFinal = '💪 ¡Buen intento! Vuelve a jugar para mejorar 💪';
            }
            
            document.getElementById('game-container').innerHTML = `
                <div class="tarjeta">
                    <div class="pregunta">🏁 ¡Juego completado! 🏁</div>
                    <p style="font-size: 2em; margin: 20px;">⭐ ${puntuacion} / ${totalMaximo} puntos ⭐</p>
                    <p style="font-size: 1.2em; margin-bottom: 30px;">${mensajeFinal}</p>
                    <a href="{{ url('juego/'.$categoria->id) }}" class="siguiente" style="display: inline-block;">🔄 Jugar de nuevo</a>
                    <br><br>
                    <a href="{{ url('/') }}" class="volver" style="display: inline-block;">← Volver a categorías</a>
                </div>
            `;
            document.getElementById('puntuacion').innerHTML = `🏆 Puntuación final: ${puntuacion}`;
        }
        
        renderizarPregunta();
    </script>
    @endif
</body>
</html>