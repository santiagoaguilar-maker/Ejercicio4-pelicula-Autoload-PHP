<?php

namespace Model;

use InvalidArgumentException;

class Pelicula
{
    private string $titulo;
    private string $genero;
    private int $duracionMinutos;
    private string $clasificacion;
    private float $calificacion;

    private static int $totalPeliculasCreadas = 0;

    public function __construct(
        string $titulo,
        string $genero,
        int $duracionMinutos,
        string $clasificacion,
        float $calificacion
    ) {
        $this->titulo = trim($titulo);
        $this->genero = trim($genero);
        $this->duracionMinutos = max(1, $duracionMinutos);
        $this->clasificacion = trim($clasificacion);
        $this->setCalificacion($calificacion);
        self::$totalPeliculasCreadas++;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function getGenero(): string
    {
        return $this->genero;
    }

    public function getDuracionMinutos(): int
    {
        return $this->duracionMinutos;
    }

    public function getClasificacion(): string
    {
        return $this->clasificacion;
    }

    public function getCalificacion(): float
    {
        return $this->calificacion;
    }

    public function setCalificacion(float $calificacion): void
    {
        if (!self::validarCalificacion($calificacion)) {
            throw new InvalidArgumentException("La calificación debe estar entre 1 y 5.");
        }
        $this->calificacion = round($calificacion, 1);
    }

    public static function validarCalificacion(float $calificacion): bool
    {
        return $calificacion >= 1.0 && $calificacion <= 5.0;
    }

    public static function convertirHorasAMinutos(float $horas): int
    {
        if ($horas < 0) {
            return 0;
        }
        return (int) round($horas * 60);
    }

    public function esRecomendada(): bool
    {
        return $this->calificacion >= 4.0;
    }

    public static function getTotalPeliculasCreadas(): int
    {
        return self::$totalPeliculasCreadas;
    }

    public function mostrarInformacion(): string
    {
        $estado = $this->esRecomendada() ? "Recomendada" : "Estándar";
        return sprintf(
            "Título: %s | Género: %s | Duración: %d min | Clasificación: %s | Calificación: %.1f/5.0 [%s]",
            htmlspecialchars($this->titulo),
            htmlspecialchars($this->genero),
            $this->duracionMinutos,
            htmlspecialchars($this->clasificacion),
            $this->calificacion,
            $estado
        );
    }
}