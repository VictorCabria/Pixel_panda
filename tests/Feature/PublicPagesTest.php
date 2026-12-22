<?php

namespace Tests\Feature;

use App\Enums\Category;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_home_page_shows_every_category(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('¡Bienvenido a Pixel Panda!');

        foreach (Category::cases() as $category) {
            $response->assertSee($category->label());
            $response->assertSee(route('categories.show', $category));
        }
    }

    public function test_categories_index_lists_every_category(): void
    {
        $response = $this->get(route('categories.index'));

        $response->assertOk();

        foreach (Category::cases() as $category) {
            $response->assertSee($category->label());
        }
    }

    /**
     * @return array<string, array{Category}>
     */
    public static function categoryProvider(): array
    {
        return collect(Category::cases())
            ->mapWithKeys(fn (Category $category): array => [$category->value => [$category]])
            ->all();
    }

    #[DataProvider('categoryProvider')]
    public function test_category_page_shows_its_items(Category $category): void
    {
        $response = $this->get(route('categories.show', $category));

        $response->assertOk();
        $response->assertSee($category->label());

        foreach ($category->items() as $item) {
            $response->assertSee($item['title']);
        }
    }

    public function test_unknown_category_returns_not_found(): void
    {
        $this->get('/categorias/no-existe')->assertNotFound();
    }

    public function test_gallery_and_contact_pages_load(): void
    {
        $this->get(route('gallery'))->assertOk()->assertSee('Galería');
        $this->get(route('contact'))->assertOk()->assertSee('Contacto');
    }
}
