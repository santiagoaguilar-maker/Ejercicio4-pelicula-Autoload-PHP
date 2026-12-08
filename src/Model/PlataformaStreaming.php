<?php

namespace Model;

class PlataformaStreaming
{
    private string $nombre;
    /** @var Pelicula[] */
    private array $peliculas = [];
    private int $capacidad;

    public function __construct(string $nombre, int $capacidad)
    {
        $this->nombre = $nombre;
        $this->capacidad = max(1, $capacidad);
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function agregarPelicula(Pelicula $pelicula): void
    {
        if (count($this->peliculas) < $this->capacidad) {
            $this->peliculas[] = $pelicula;
        }
    }

    public function getPelicula(int $posicion): ?Pelicula
    {
        return $this->peliculas[$posicion] ?? null;
    }

    /** @return Pelicula[] */
    public function getPeliculas(): array
    {
        return $this->peliculas;
    }

    public function getNumeroDePeliculas(): int
    {
        return count($this->peliculas);
    }

    public function calcularPromedioCalificaciones(): float
    {
        $total = count($this->peliculas);
        if ($total === 0) {
            return 0.0;
        }
        $suma = 0.0;
        foreach ($this->peliculas as $pelicula) {
            $suma += $pelicula->getCalificacion();
        }
        return round($suma / $total, 2);
    }

    /** @return Pelicula[] */
    public function obtenerRecomendadas(): array
    {
        return array_values(array_filter(
            $this->peliculas,
            fn(Pelicula $p): bool => $p->esRecomendada()
        ));
    }
}