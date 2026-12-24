"""Split the scene illustrations into layers that the CSS breeze can move.

Reads the original artwork next to this file and writes:
  - public/images/decor/{sky,meadow,footer-meadow}.webp  backgrounds without the moving pieces
  - public/images/decor/scene-sprites.webp               atlas with every moving piece
  - config/scene.php                                     where each piece goes

Usage (from the project root): python resources/scene/build.py && vendor/bin/pint config/scene.php
Requires: pip install pillow numpy

Coordinates below are pixels of the original artwork; review them if it changes.
"""

from pathlib import Path

import numpy as np
from PIL import Image, ImageChops, ImageDraw, ImageFilter

SOURCE = Path(__file__).resolve().parent
ROOT = SOURCE.parents[1]
OUTPUT = ROOT / 'public/images/decor'
CONFIG = ROOT / 'config/scene.php'

ATLAS_WIDTH = 1200
ATLAS_GAP = 6

# Sky: (centre x, centre y, radius)
CURL_DAISIES = [(305, 287, 50), (80, 508, 50)]
DAISIES = [(126, 622, 38), (2081, 421, 49), (2036, 629, 37)]
OUTLINE_FLOWERS = [(417, 187, 42), (76, 397, 35), (217, 517, 35), (1533, 190, 41), (1840, 302, 40), (2098, 558, 37)]

# Sky: loose outlines around each white ornament
LEFT_LEAVES = [(0, 10), (240, 10), (312, 130), (312, 228), (258, 236), (232, 313), (205, 318), (110, 250), (110, 345), (0, 345)]
RIGHT_LEAVES = [(1695, 110), (1995, 20), (2171, 20), (2171, 372), (2140, 372), (2030, 395), (1945, 395), (1900, 295), (1885, 240), (1870, 222), (1780, 222), (1740, 208), (1700, 190)]
LEFT_CURL = [(25, 455), (100, 455), (100, 345), (205, 318), (232, 313), (258, 236), (355, 236), (372, 350), (300, 380), (300, 470), (200, 470), (200, 560), (372, 560), (372, 665), (180, 665), (100, 560), (25, 560)]
RIGHT_CURL = [(1785, 660), (1785, 580), (1890, 520), (1900, 435), (2030, 435), (2055, 480), (2055, 600), (1950, 670)]
CLOUDS = [
    [(485, 168), (730, 168), (730, 260), (700, 277), (485, 277)],
    [(697, 280), (728, 263), (745, 248), (822, 248), (822, 320), (697, 320)],
    [(1558, 190), (1700, 192), (1745, 212), (1778, 232), (1778, 302), (1558, 302)],
]

# Meadow: discs turned in place, straight from the background (centre x, centre y, radius)
MEADOW_FLOWERS = [
    (382, 284, 48), (830, 230, 48), (745, 265, 42), (1707, 217, 48), (2172, 311, 92), (261, 402, 50),
    (2329, 400, 50), (2403, 449, 45), (78, 627, 48), (2483, 616, 46), (81, 781, 38), (2488, 792, 38),
    (229, 1068, 43), (541, 1105, 43), (645, 1164, 38), (920, 1077, 48), (1624, 1081, 42), (2124, 1108, 45),
]
SKYLINE_HEIGHT = 640

# Footer: outline of each tulip pair and the hill line hidden behind it
TULIPS = [
    ([(15, 0), (292, 0), (292, 185), (200, 285), (90, 285), (15, 150)], [60, (80, 70), (182, 98), (278, 118), 300]),
    ([(1895, 0), (2147, 0), (2147, 140), (2115, 175), (2088, 230), (2084, 285), (1980, 285), (1945, 215), (1912, 186), (1895, 170)], [1880, (1910, 118), (2004, 98), (2100, 67), 2130]),
]
FOOTER_FLOWER = (1086, 87, 68)

noise = np.random.default_rng(1)


def to_image(channel):
    return Image.fromarray(np.clip(channel, 0, 255).astype('uint8'))


def dilate(mask, size):
    return np.array(to_image(mask * 255).filter(ImageFilter.MaxFilter(size))) > 127


def opening(image, size):
    """Drop anything thinner than `size` pixels."""
    return image.filter(ImageFilter.MinFilter(size)).filter(ImageFilter.MaxFilter(size))


def smooth(channel, radius):
    """Two box blurs per axis, in floating point."""
    size = 2 * radius + 1
    for axis in (0, 1):
        for _ in range(2):
            padding = [(radius + 1, radius) if i == axis else (0, 0) for i in range(2)]
            total = np.pad(channel, padding, mode='edge').cumsum(axis)
            length = total.shape[axis]
            channel = (np.take(total, range(size, length), axis) - np.take(total, range(0, length - size), axis)) / size
    return channel


def smooth_line(line, size):
    return np.convolve(np.pad(line, size // 2, mode='edge'), np.ones(size) / size, 'valid')


def polygon(shape, points):
    image = Image.new('L', (shape[1], shape[0]), 0)
    ImageDraw.Draw(image).polygon(points, fill=255)
    return np.array(image) > 0


def inpaint(colours, hole):
    """Fill the hole with its surroundings, from near to far, plus a little paper grain."""
    known = (~hole).astype(float)
    filled = np.zeros_like(colours)
    done = np.zeros(hole.shape, bool)
    for radius in (6, 14, 30, 60, 110):
        weight = smooth(known, radius)
        ready = (weight > 0.12) & ~done
        for channel in range(3):
            filled[..., channel][ready] = smooth(colours[..., channel] * known, radius)[ready] / weight[ready]
        done |= ready
    filled = np.stack([smooth(filled[..., channel], 8) for channel in range(3)], -1)
    grain = smooth(noise.normal(0, 1, hole.shape), 1)
    filled += (grain / grain.std() * 1.1)[..., None]
    blend = smooth(dilate(hole, 5).astype(float), 2)[..., None]
    return colours * (1 - blend) + filled * blend


def crop_sprite(colours, alpha, origin=None, threshold=8):
    """Return (image, box, origin); the origin is in percentages of the box."""
    rows, columns = np.where(alpha > threshold)
    left, top, right, bottom = int(columns.min()), int(rows.min()), int(columns.max()) + 1, int(rows.max()) + 1
    pixels = np.dstack([colours, alpha]).clip(0, 255).astype('uint8')[top:bottom, left:right]
    box = [left, top, right - left, bottom - top]
    x, y = origin or (left + box[2] / 2, top + box[3] / 2)
    return Image.fromarray(pixels), box, [round((x - left) / box[2] * 100), round((y - top) / box[3] * 100)]


def save(image, name, quality=80):
    image.save(OUTPUT / name, quality=quality, alpha_quality=80, method=6)


def build_sky():
    colours = np.array(Image.open(SOURCE / 'sky.png').convert('RGB')).astype(float)
    shape = colours.shape[:2]
    rows, columns = np.mgrid[:shape[0], :shape[1]]

    def disc(x, y, radius):
        return np.hypot(columns - x, rows - y) < radius

    flowers = np.any([disc(*flower) for flower in DAISIES + OUTLINE_FLOWERS], axis=0)
    left_leaves = polygon(shape, LEFT_LEAVES)
    right_leaves = polygon(shape, RIGHT_LEAVES) & ~flowers
    left_curl = polygon(shape, LEFT_CURL) & ~flowers & ~left_leaves
    right_curl = polygon(shape, RIGHT_CURL) & ~flowers
    clouds = [polygon(shape, points) & ~flowers for points in CLOUDS]

    # A first rough sky tells which pixels are really ornament; only those are repainted.
    regions = np.any([flowers, left_leaves, right_leaves, left_curl, right_curl, *clouds], axis=0)
    rough = inpaint(colours, regions)
    difference = np.max([smooth(np.abs(colours - rough)[..., channel], 2) for channel in range(3)], axis=0)
    sky = inpaint(colours, dilate(regions & (difference > 7), 13) & dilate(regions, 5))
    save(to_image(sky), 'sky.webp', 88)

    # The ornaments are translucent white, so their opacity follows from the red channel.
    white = np.clip((colours[..., 0] - sky[..., 0]) / (252 - sky[..., 0]), 0, 1)
    softened = smooth(white, 1)
    white = np.where(softened < 0.10, np.clip((softened - 0.05) / 0.05, 0, 1) * white, white)

    def ornament(region, origin=None, daisies=()):
        alpha = white * smooth(region.astype(float), 1)
        tint = np.full_like(colours, 252)
        tint[..., 2] = 255
        for daisy in daisies:
            petals = np.clip((colours[..., 0] - 236) / 9, 0, 1) * disc(*daisy)
            alpha = np.maximum(alpha, petals)
            inside = petals > 0
            tint[inside] = np.where(petals[inside][:, None] > 0.95, colours[inside], (253, 248, 238))
        return crop_sprite(tint, alpha * 255, origin)

    nothing = np.zeros(shape, bool)
    sprites = [('cloud', ornament(cloud)) for cloud in clouds]
    sprites += [('leaf', ornament(left_leaves, (0, 182))), ('leaf', ornament(right_leaves, (2172, 170)))]
    sprites += [('curl', ornament(left_curl, (330, 640), CURL_DAISIES)), ('curl', ornament(right_curl, (1800, 650)))]
    sprites += [('flower', ornament(nothing, flower[:2], [flower])) for flower in DAISIES]
    sprites += [('flower', ornament(disc(*flower), flower[:2])) for flower in OUTLINE_FLOWERS]
    return (shape[1], shape[0]), sprites


def build_meadow():
    """Cut the grass that sticks out of the skyline; its roots stay in the background."""
    pixels = np.array(Image.open(SOURCE / 'meadow.webp').convert('RGBA'))
    height, width = pixels.shape[:2]
    alpha = pixels[:SKYLINE_HEIGHT, :, 3].copy()

    margin = 100
    padded = np.pad(alpha, margin, mode='edge')
    padded[-margin:] = 255
    hill = np.array(opening(to_image((padded > 128) * 255), 61))[margin:-margin, margin:-margin]
    skyline = smooth_line((hill > 127).argmax(0).astype(float), 31)

    rows = np.arange(SKYLINE_HEIGHT)[:, None]
    grass = (alpha > 30) & (rows < skyline - 1)
    blade_height = grass.sum(0)
    has_grass = np.convolve((blade_height > 5).astype(int), np.ones(9), 'same') > 0
    edges = np.flatnonzero(np.diff(np.r_[0, has_grass.astype(int), 0]))

    sprites = []
    for start, end in zip(edges[::2], edges[1::2]):
        if blade_height[start:end].max() <= 12:
            continue
        start, end = max(0, int(start) - 2), min(width, int(end) + 2)
        line = skyline[start:end]
        top = int(np.flatnonzero(grass[:, start:end].any(1))[0])
        bottom = int(line.max()) + 14
        tuft = pixels[top:bottom, start:end].astype(float)
        tuft[..., 3] *= np.clip((line + 12 - np.arange(top, bottom)[:, None]) / 10, 0, 1)
        box = [start, top, end - start, bottom - top]
        origin = [50, round((float(line.mean()) - top) / box[3] * 100)]
        sprites.append(('tuft', (Image.fromarray(tuft.astype('uint8')), box, origin)))
        below = np.clip(rows - line + 1, 0, 1)
        pixels[:SKYLINE_HEIGHT, start:end, 3] = pixels[:SKYLINE_HEIGHT, start:end, 3] * below

    save(Image.fromarray(pixels), 'meadow.webp')
    return (width, height), sprites


def build_footer():
    image = Image.open(SOURCE / 'footer.png').convert('RGBA')
    width, height = image.size

    # The artwork was cut out with specks along its edge: keep only the solid shape.
    alpha, margin = image.getchannel('A'), 20
    solid = np.pad(np.array(alpha) > 128, margin, mode='edge')
    solid[:margin], solid[-margin:] = False, True
    clean = opening(to_image(solid * 255), 13).crop((margin, margin, width + margin, height + margin))
    image.putalpha(ImageChops.darker(alpha, clean.filter(ImageFilter.GaussianBlur(1.2))))
    top = image.getchannel('A').point(lambda value: 255 if value > 20 else 0).getbbox()[1]
    pixels = np.array(image.crop((0, top, width, height))).astype(float)

    shape = pixels.shape[:2]
    rows, columns = np.mgrid[:shape[0], :shape[1]]
    colours, alpha = pixels[..., :3], pixels[..., 3].copy()
    saturation = smooth(pixels[..., 0] - pixels[..., 2], 1)
    surface = (alpha > 127).argmax(0).astype(float)

    pairs = []
    for outline, (start, *points, end) in TULIPS:
        points = [(start, surface[start]), *points, (end, surface[end])]
        span = np.arange(start, end + 1)
        line = surface.copy()
        line[span] = np.interp(span, *zip(*points))
        inner = np.clip(np.minimum(np.arange(width) - start, end - np.arange(width)) / 12, 0, 1)
        line = line * (1 - inner) + smooth_line(line, 31) * inner
        behind = (columns >= start) & (columns <= end)
        tulips = polygon(shape, outline) & ((saturation > 26) | ((rows < line - 1) & behind)) & (alpha > 0)
        pairs.append((np.array(opening(to_image(tulips * 255), 5)) > 127, line, behind))

    hole = np.any([dilate(tulips, 9) for tulips, _, _ in pairs], axis=0)
    hill = inpaint(colours, hole | (alpha < 250) | dilate(saturation > 20, 9))

    sprites = []
    background = pixels.copy()
    for tulips, line, behind in pairs:
        opacity = np.clip(smooth(tulips.astype(float), 1) * 1.6 - 0.3, 0, 1) * alpha
        sprite, box, _ = crop_sprite(colours, opacity)
        stems = np.flatnonzero(opacity[box[1] + box[3] - 12] > 127)
        sprites.append(('tulip', (sprite, box, [round((stems.mean() - box[0]) / box[2] * 100), 100])))
        covered = dilate(tulips, 9)
        background[covered, :3] = hill[covered]
        edge = covered & behind
        background[..., 3][edge] = (255 * np.clip(rows - line + 0.5, 0, 1))[edge]

    save(Image.fromarray(background.clip(0, 255).astype('uint8')), 'footer-meadow.webp', 85)
    return (width, shape[0]), sprites


def pack(sprites):
    """Shelf-pack the sprites, tallest first, and return the offset of each one."""
    offsets, x, y, shelf = {}, 0, 0, 0
    for index in sorted(range(len(sprites)), key=lambda i: -sprites[i].height):
        width, height = sprites[index].size
        if x + width > ATLAS_WIDTH:
            x, y, shelf = 0, y + shelf + ATLAS_GAP, 0
        offsets[index] = [x, y]
        x, shelf = x + width + ATLAS_GAP, max(shelf, height)
    atlas = Image.new('RGBA', (ATLAS_WIDTH, y + shelf))
    for index, offset in offsets.items():
        atlas.paste(sprites[index], tuple(offset))
    save(atlas, 'scene-sprites.webp')
    return atlas.size, offsets


def php(value):
    if isinstance(value, dict):
        return '[' + ', '.join(f"'{key}' => {php(item)}" for key, item in value.items()) + ']'
    if isinstance(value, (list, tuple)):
        return '[' + ', '.join(php(item) for item in value) + ']'
    return f"'{value}'" if isinstance(value, str) else str(value)


def discs(flowers):
    return [{'box': [x - radius, y - radius, radius * 2, radius * 2]} for x, y, radius in flowers]


def main():
    scenes = {'sky': build_sky(), 'meadow': build_meadow(), 'footer': build_footer()}
    sheet_size, offsets = pack([sprite[0] for _, sprites in scenes.values() for _, sprite in sprites])
    flowers = {'meadow': discs(MEADOW_FLOWERS), 'footer': discs([FOOTER_FLOWER])}

    lines = ['<?php', '', '/*', ' * Generated by resources/scene/build.py: change that script instead of this file.', ' *',
             ' * Pixels of the original artwork. `box` is [x, y, width, height] in the scene,', ' * `offset` is [x, y] in the sprite sheet and `origin` is in percentages of the box.', ' */',
             'return [', f"    'sheet_size' => {php(sheet_size)},"]
    index = 0
    for name, (size, sprites) in scenes.items():
        lines += ['', f"    '{name}' => [", f"        'size' => {php(size)},", "        'sprites' => ["]
        for kind, (_, box, origin) in sprites:
            lines.append(f"            {php({'kind': kind, 'box': box, 'offset': offsets[index], 'origin': origin})},")
            index += 1
        lines.append('        ],')
        if name in flowers:
            lines += ["        'flowers' => [", *(f'            {php(flower)},' for flower in flowers[name]), '        ],']
        lines.append('    ],')
    CONFIG.write_text('\n'.join([*lines, '];', '']), encoding='utf-8', newline='\n')


if __name__ == '__main__':
    main()
