<?php

namespace Database\Seeders;

use GdImage;

class StoryPainter
{
    private const WIDTH = 720;

    private const HEIGHT = 1280;

    private const SCALE = 2;

    private GdImage $canvas;

    public function paint(int $number): string
    {
        mt_srand($number);
        $this->canvas = imagecreatetruecolor(self::WIDTH * self::SCALE, self::HEIGHT * self::SCALE);

        match ($number % 3) {
            0 => $this->pool(),
            1 => $this->beach(),
            2 => $this->facade($number),
        };

        return $this->develop();
    }

    private function pool(): void
    {
        $this->box(0, 0, self::WIDTH, self::HEIGHT, [42, 148, 164]);
        $lane = 180;
        $offset = mt_rand(-70, 0);

        for ($x = $offset; $x < self::WIDTH; $x += $lane) {
            $this->box($x + 78, 0, 24, self::HEIGHT, [24, 92, 112]);
        }

        foreach (range(1, 260) as $ignored) {
            $this->ripple(mt_rand(-40, self::WIDTH), mt_rand(0, self::HEIGHT));
        }

        for ($x = $offset; $x < self::WIDTH; $x += $lane) {
            for ($y = 0; $y < self::HEIGHT; $y += 22) {
                $this->disc($x + 5, $y + 7, 17, [20, 78, 94]);
                $this->disc($x, $y, 17, intdiv($y, 110) % 2 ? [238, 240, 236] : [198, 44, 36]);
            }
        }

        $this->swimmer($offset + $lane * mt_rand(1, 3) + 90, mt_rand(380, 820));
    }

    private function ripple(int $x, int $y): void
    {
        $width = mt_rand(24, 80);
        $color = $this->ink([176, 222, 222], mt_rand(70, 105));

        imagesetthickness($this->canvas, mt_rand(2, 5));
        imagearc($this->canvas, $x * self::SCALE, $y * self::SCALE, $width * self::SCALE, 14 * self::SCALE, 200, 340, $color);
        imagesetthickness($this->canvas, 1);
    }

    private function swimmer(int $x, int $y): void
    {
        $skin = [196, 138, 104];

        $this->shape([$x + 24, $y + 34, $x + 74, $y - 20, $x + 62, $y - 96, $x + 48, $y - 94, $x + 52, $y - 24, $x + 10, $y + 16], $skin);
        $this->shape([$x - 24, $y + 34, $x - 58, $y + 90, $x - 44, $y + 146, $x - 32, $y + 142, $x - 40, $y + 94, $x - 10, $y + 60], $skin);
        $this->shape([$x - 34, $y + 28, $x + 34, $y + 28, $x + 22, $y + 160, $x - 22, $y + 160], $skin);
        $this->shape([$x - 23, $y + 134, $x + 23, $y + 134, $x + 26, $y + 186, $x - 26, $y + 186], [22, 28, 34]);
        $this->shape([$x - 24, $y + 184, $x - 3, $y + 184, $x - 8, $y + 310, $x - 20, $y + 310], $skin);
        $this->shape([$x + 3, $y + 184, $x + 24, $y + 184, $x + 24, $y + 296, $x + 12, $y + 296], $skin);
        $this->disc($x, $y, 52, [236, 236, 230]);
    }

    private function beach(): void
    {
        $this->box(0, 0, self::WIDTH, self::HEIGHT, [214, 198, 166]);

        foreach (range(1, 1400) as $ignored) {
            $this->disc(mt_rand(0, self::WIDTH), mt_rand(0, self::HEIGHT), mt_rand(3, 9), [198, 180, 146]);
        }

        $colors = [[190, 48, 38], [28, 96, 88], [30, 74, 116], [222, 178, 60]];
        shuffle($colors);

        foreach (range(0, 3) as $row) {
            foreach (range(0, 1) as $column) {
                $x = 170 + $column * 370 + mt_rand(-45, 45);
                $y = 170 + $row * 320 + mt_rand(-45, 45);
                $color = $colors[($row + $column) % count($colors)];

                $this->towel($x + 90, $y + 80, $color);
                $this->umbrella($x, $y, mt_rand(190, 230), $color);
            }
        }
    }

    private function towel(int $x, int $y, array $color): void
    {
        $this->box($x, $y, 64, 128, [240, 236, 226]);

        foreach (range(0, 3) as $stripe) {
            $this->box($x, $y + 10 + $stripe * 32, 64, 12, $color);
        }
    }

    private function umbrella(int $x, int $y, int $size, array $color): void
    {
        $turn = mt_rand(0, 44);

        $this->disc($x + 34, $y + 42, $size, [150, 132, 104]);

        foreach (range(0, 7) as $wedge) {
            $this->wedge($x, $y, $size, $turn + $wedge * 45, $wedge % 2 ? [242, 238, 228] : $color);
        }

        $this->disc($x, $y, 14, [70, 62, 54]);
    }

    private function facade(int $number): void
    {
        [$wall, $shade, $shutter] = [
            [[206, 172, 118], [170, 136, 88], [38, 88, 74]],
            [[222, 218, 206], [182, 178, 168], [34, 72, 108]],
            [[186, 94, 72], [146, 68, 52], [232, 226, 212]],
        ][intdiv($number, 3) % 3];

        $this->box(0, 0, self::WIDTH, self::HEIGHT, $wall);

        foreach (range(0, 3) as $floor) {
            $top = 50 + $floor * 325;
            $this->box(0, $top + 256, self::WIDTH, 12, $shade);

            foreach (range(0, 2) as $column) {
                $this->window(68 + $column * 230, $top, $shade, $shutter, mt_rand(1, 3) > 1);
            }
        }

        $this->laundry(mt_rand(1, 2) * 325 + 262);
    }

    private function window(int $x, int $y, array $shade, array $shutter, bool $open): void
    {
        $this->box($x + 10, $y + 10, 124, 214, $shade);
        $this->box($x, $y, 124, 214, [28, 34, 38]);

        if ($open) {
            $this->box($x + 60, $y, 4, 214, [226, 222, 210]);
            $this->box($x, $y + 70, 124, 4, [226, 222, 210]);
        }

        foreach ($open ? [$x - 50, $x + 126] : [$x + 2, $x + 64] as $left) {
            $this->box($left, $y, 58, 214, $shutter);

            for ($slat = $y + 12; $slat < $y + 204; $slat += 12) {
                $this->box($left + 7, $slat, 44, 3, array_map(fn (int $channel) => (int) ($channel * 0.7), $shutter));
            }
        }
    }

    private function laundry(int $y): void
    {
        $this->box(0, $y, self::WIDTH, 3, [40, 40, 40]);

        for ($x = mt_rand(20, 60); $x < self::WIDTH - 60; $x += $width + mt_rand(12, 34)) {
            $width = mt_rand(48, 104);
            $drop = mt_rand(90, 170);
            $cloth = [[240, 238, 232], [198, 52, 42], [52, 98, 134], [226, 190, 84]][mt_rand(0, 3)];

            $this->shape([$x + 10, $y + 14, $x + $width + 12, $y + 14, $x + $width + 16, $y + $drop + 14, $x + 14, $y + $drop + 10], [92, 78, 64]);
            $this->shape([$x, $y, $x + $width, $y, $x + $width + 4, $y + $drop, $x + 3, $y + $drop - 5], $cloth);
        }
    }

    private function develop(): string
    {
        $print = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagecopyresampled($print, $this->canvas, 0, 0, 0, 0, self::WIDTH, self::HEIGHT, self::WIDTH * self::SCALE, self::HEIGHT * self::SCALE);

        ob_start();
        imagejpeg($print, null, 88);

        return ob_get_clean();
    }

    private function box(int $x, int $y, int $width, int $height, array $color): void
    {
        imagefilledrectangle(
            $this->canvas,
            $x * self::SCALE,
            $y * self::SCALE,
            ($x + $width) * self::SCALE - 1,
            ($y + $height) * self::SCALE - 1,
            $this->ink($color),
        );
    }

    private function disc(int $x, int $y, int $size, array $color): void
    {
        $this->wedge($x, $y, $size, 0, $color, 360);
    }

    private function wedge(int $x, int $y, int $size, int $start, array $color, int $sweep = 45): void
    {
        $diameter = $size * self::SCALE;

        imagefilledarc($this->canvas, $x * self::SCALE, $y * self::SCALE, $diameter, $diameter, $start, $start + $sweep, $this->ink($color), IMG_ARC_PIE);
    }

    private function shape(array $points, array $color): void
    {
        imagefilledpolygon($this->canvas, array_map(fn (int $point) => $point * self::SCALE, $points), $this->ink($color));
    }

    private function ink(array $color, int $transparency = 0): int
    {
        return imagecolorallocatealpha($this->canvas, ...[...$color, $transparency]);
    }
}
