<?php

namespace View;

use Model\Pelicula;
use Model\PlataformaStreaming;

class VistaPelicula
{
    public function mostrarTitulo(string $titulo): void
    {
        echo "<h2>=== {$titulo} ===</h2>";
    }

    public function mostrarSeparador(): void
    {
        echo str_repeat('-', 60) . "<br>";
    }

    public function mostrarError(string $mensaje): void
    {
        echo "<p style='color:#b91c1c; font-weight:bold;'>{$mensaje}</p>";
        echo '<p><a href="index.php">Volver a intentar</a></p>';
    }

    public function formularioCantidad(): void
    {
        echo '<form method="POST">';
        echo '<label>¿Cuántas películas se registrarán? </label>';
        echo '<input type="number" name="cantidad" min="1" max="20" required> ';
        echo '<button type="submit">Continuar</button>';
        echo '</form>';
    }

    public function formularioPeliculas(int $cantidad): void
    {
        echo '<form method="POST">';
        echo "<input type='hidden' name='cantidad_confirmada' value='{$cantidad}'>";
        for ($i = 0; $i < $cantidad; $i++) {
            echo "<h4>Película #" . ($i + 1) . "</h4>";
            echo "Título: <input type='text' name='titulo[]' required><br><br>";
            echo "Género: <input type='text' name='genero[]' required><br><br>";
            echo "Tipo duración: <select name='modo_duracion[]'>
                    <option value='horas'>Horas (convertir a min)</option>
                    <option value='minutos'>Minutos</option>
                  </select> ";
            echo "Valor: <input type='number' step='0.01' min='0.1' name='duracion[]' required><br><br>";
            echo "Clasificación: <input type='text' name='clasificacion[]' placeholder='PG-13' required><br><br>";
            echo "Calificación (1 a 5): <input type='number' step='0.1' min='1' max='5' name='calificacion[]' required><br>";
            $this->mostrarSeparador();
        }
        echo '<button type="submit">Registrar Catálogo</button>';
        echo '</form>';
    }

    public function mostrarCatalogo(PlataformaStreaming $plataforma): void
    {
        $this->mostrarTitulo("Catálogo de " . $plataforma->getNombre());

        foreach ($plataforma->getPeliculas() as $indice => $pelicula) {
            echo ($indice + 1) . ". " . $pelicula->mostrarInformacion() . "<br>";
            $this->mostrarSeparador();
        }

        echo "<h3>Películas Recomendadas (Calificación >= 4.0)</h3>";
        $recomendadas = $plataforma->obtenerRecomendadas();
        if (empty($recomendadas)) {
            echo "Ninguna película alcanzó calificación recomendada.<br>";
        } else {
            foreach ($recomendadas as $rec) {
                echo "★ " . htmlspecialchars($rec->getTitulo()) . " ({$rec->getCalificacion()}/5.0)<br>";
            }
        }

        $this->mostrarSeparador();
        echo "Promedio de calificaciones: <strong>{$plataforma->calcularPromedioCalificaciones()} / 5.0</strong><br>";
        echo "Total de películas creadas: <strong>" . Pelicula::getTotalPeliculasCreadas() . "</strong><br><br>";
        echo '<a href="index.php">Registrar otro catálogo</a>';
    }
}