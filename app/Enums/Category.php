<?php

namespace App\Enums;

/**
 * Product/service categories offered by Pixel Panda.
 *
 * The backed value is used as the URL slug.
 */
enum Category: string
{
    case GraphicDesign = 'diseno-grafico';
    case Illustrations = 'ilustraciones';
    case HamaBeads = 'hama-beads';

    public function label(): string
    {
        return match ($this) {
            self::GraphicDesign => 'Diseño Gráfico',
            self::Illustrations => 'Ilustraciones',
            self::HamaBeads => 'Hama Beads',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::GraphicDesign => 'Diseños creativos para ideas, marcas y proyectos.',
            self::Illustrations => 'Ilustraciones originales, adorables y personalizadas.',
            self::HamaBeads => 'Creaciones en Hama Beads (coloridas, únicas y muy kawaii).',
        };
    }

    /**
     * Theme key used by the UI (maps to CSS color tokens).
     */
    public function theme(): string
    {
        return match ($this) {
            self::GraphicDesign => 'lilac',
            self::Illustrations => 'rose',
            self::HamaBeads => 'butter',
        };
    }

    public function illustration(): string
    {
        return "images/categories/{$this->value}.webp";
    }

    /**
     * Sample items shown on the category page.
     *
     * @return list<array{title: string, description: string}>
     */
    public function items(): array
    {
        return match ($this) {
            self::GraphicDesign => [
                ['title' => 'Logotipos', 'description' => 'Identidades tiernas y memorables para tu marca.'],
                ['title' => 'Redes sociales', 'description' => 'Plantillas y posts con mucho estilo.'],
                ['title' => 'Papelería', 'description' => 'Tarjetas, etiquetas e invitaciones.'],
            ],
            self::Illustrations => [
                ['title' => 'Retratos kawaii', 'description' => 'Tú, tu familia o tu mascota en versión adorable.'],
                ['title' => 'Stickers', 'description' => 'Pegatinas originales para decorar todo.'],
                ['title' => 'Láminas', 'description' => 'Ilustraciones para enmarcar y regalar.'],
            ],
            self::HamaBeads => [
                ['title' => 'Llaveros', 'description' => 'Pequeños compañeros para tus llaves.'],
                ['title' => 'Imanes', 'description' => 'Color pixelado para tu nevera.'],
                ['title' => 'Pedidos especiales', 'description' => 'Diseños a medida, ¡tú lo imaginas!'],
            ],
        };
    }
}
