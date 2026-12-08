<?php

namespace Controller;

use InvalidArgumentException;
use Model\Pelicula;
use Model\PlataformaStreaming;
use View\VistaPelicula;

class PeliculaController
{
    private VistaPelicula $vista;

    public function __construct(VistaPelicula $vista)
    {
        $this->vista = $vista;
    }

    public function ejecutar(): void
    {
        $this->vista->mostrarTitulo("Sistema de Registro de Películas - CinePlus");

        if (isset($_POST['cantidad_confirmada'])) {
            $cantidad = max(1, (int) $_POST['cantidad_confirmada']);
            $cinePlus = new PlataformaStreaming("CinePlus", $cantidad);

            for ($i = 0; $i < $cantidad; $i++) {
                $titulo = $_POST['titulo'][$i] ?? '';
                $genero = $_POST['genero'][$i] ?? '';
                $modo = $_POST['modo_duracion'][$i] ?? 'minutos';
                $valorDuracion = (float) ($_POST['duracion'][$i] ?? 0);
                $clasificacion = $_POST['clasificacion'][$i] ?? 'PG';
                $calificacion = (float) ($_POST['calificacion'][$i] ?? 0);

                // Usar el método estático para convertir duración de horas a minutos
                $duracionMinutos = ($modo === 'horas')
                    ? Pelicula::convertirHorasAMinutos($valorDuracion)
                    : (int) round($valorDuracion);

                try {
                    // Crear objetos dinámicamente y guardarlos en el array
                    $pelicula = new Pelicula(
                        $titulo,
                        $genero,
                        $duracionMinutos,
                        $clasificacion,
                        $calificacion
                    );
                    $cinePlus->agregarPelicula($pelicula);
                } catch (InvalidArgumentException $e) {
                    $this->vista->mostrarError("Error en película #" . ($i + 1) . ": " . $e->getMessage());
                    return;
                }
            }

            $this->vista->mostrarCatalogo($cinePlus);
            return;
        }

        if (isset($_POST['cantidad'])) {
            $cantidad = max(1, (int) $_POST['cantidad']);
            $this->vista->formularioPeliculas($cantidad);
            return;
        }

        $this->vista->formularioCantidad();
    }
}