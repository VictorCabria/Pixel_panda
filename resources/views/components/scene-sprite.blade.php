@props([
    'scene',
    'box',
    'offset' => null,
    'origin' => [50, 50],
    'sheet' => 'images/decor/scene-sprites.webp',
    'sheetSize' => config('scene.sheet_size'),
])

@php
    /**
     * One movable piece of an illustration, cropped from a sprite sheet and placed
     * in percentages so it scales with the scene. Without `offset`, the crop is
     * taken from the same place in the sheet as in the scene. The delay grows with
     * x, so each gust of wind crosses the page from left to right.
     *
     * @var array{0: int, 1: int} $scene [width, height]
     * @var array{0: int, 1: int, 2: int, 3: int} $box [x, y, width, height]
     * @var array{0: int, 1: int}|null $offset [x, y]
     * @var array{0: int, 1: int} $origin percentages of the box
     * @var array{0: int, 1: int} $sheetSize [width, height]
     */
    [$x, $y, $width, $height] = $box;
    [$offsetX, $offsetY] = $offset ?? [$x, $y];
    $percent = fn (float $part, float $total): string => ($total > 0 ? round($part / $total * 100, 3) : 0).'%';

    $style = implode(';', [
        'left:'.$percent($x, $scene[0]),
        'top:'.$percent($y, $scene[1]),
        'width:'.$percent($width, $scene[0]),
        'height:'.$percent($height, $scene[1]),
        "background-image:url('".asset($sheet)."')",
        'background-size:'.$percent($sheetSize[0], $width).' '.$percent($sheetSize[1], $height),
        'background-position:'.$percent($offsetX, $sheetSize[0] - $width).' '.$percent($offsetY, $sheetSize[1] - $height),
        "transform-origin:{$origin[0]}% {$origin[1]}%",
        'animation-delay:'.round($x / $scene[0] * 2.4 - 12, 2).'s',
    ]);
@endphp

<div {{ $attributes->class('absolute bg-no-repeat')->merge(['style' => $style]) }}></div>
