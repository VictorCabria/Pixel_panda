<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AnimatedSceneTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function layerProvider(): array
    {
        return [
            'sky' => ['sky', 'images/decor/sky.webp'],
            'meadow' => ['meadow', 'images/decor/meadow.webp'],
            'footer' => ['footer', 'images/decor/footer-meadow.webp'],
        ];
    }

    #[DataProvider('layerProvider')]
    public function test_layer_image_matches_the_configured_size(string $layer, string $image): void
    {
        $this->assertSame(config("scene.{$layer}.size"), $this->imageSize($image));
    }

    #[DataProvider('layerProvider')]
    public function test_every_piece_fits_inside_its_layer_and_sprite_sheet(string $layer): void
    {
        [$sheetWidth, $sheetHeight] = config('scene.sheet_size');
        [$sceneWidth, $sceneHeight] = config("scene.{$layer}.size");

        $this->assertNotEmpty(config("scene.{$layer}.sprites"));

        foreach (config("scene.{$layer}.sprites") as $sprite) {
            [$x, $y, $width, $height] = $sprite['box'];
            [$offsetX, $offsetY] = $sprite['offset'];

            $this->assertLessThanOrEqual($sceneWidth, $x + $width);
            $this->assertLessThanOrEqual($sceneHeight, $y + $height);
            $this->assertLessThanOrEqual($sheetWidth, $offsetX + $width);
            $this->assertLessThanOrEqual($sheetHeight, $offsetY + $height);
        }
    }

    public function test_sprite_sheet_matches_the_configured_size(): void
    {
        $this->assertSame(config('scene.sheet_size'), $this->imageSize('images/decor/scene-sprites.webp'));
    }

    public function test_page_renders_every_moving_piece(): void
    {
        $html = $this->get(route('contact'))->assertOk()->getContent();

        $spriteCount = collect(['sky', 'meadow', 'footer'])->sum(fn (string $layer): int => count(config("scene.{$layer}.sprites")));
        $flowerCount = collect(['meadow', 'footer'])->sum(fn (string $layer): int => count(config("scene.{$layer}.flowers")));

        $this->assertSame($spriteCount, substr_count($html, 'scene-sprites.webp'));
        $this->assertSame($flowerCount, substr_count($html, 'scene-disc'));
    }

    public function test_page_offers_a_button_to_pause_the_animations(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-breeze-toggle', false)
            ->assertSee('Pausar animaciones');
    }

    /**
     * @return array{0: int, 1: int}
     */
    private function imageSize(string $path): array
    {
        return array_slice(getimagesize(public_path($path)), 0, 2);
    }
}
