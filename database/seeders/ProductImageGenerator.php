<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\File;

class ProductImageGenerator
{
    private array $categoryColors = [
        'Elektronik' => ['#0F172A', '#3B82F6'],
        'Fashion Pria' => ['#3D1F1F', '#D97706'],
        'Fashion Wanita' => ['#4A1D3D', '#EC4899'],
        'Furniture' => ['#3E2723', '#A1887F'],
        'Buku & Media' => ['#3D3220', '#FBBF24'],
        'Olahraga' => ['#0D3320', '#22C55E'],
        'Otomotif' => ['#111113', '#6B7280'],
        'Koleksi & Hobi' => ['#2E1065', '#A855F7'],
    ];

    private array $gradeColors = [
        'A' => ['#065F46', '#10B981'],
        'B' => ['#78350F', '#F59E0B'],
        'C' => ['#7F1D1D', '#EF4444'],
    ];

    private ?string $ttfFont = null;
    private bool $hasTtf = false;

    public function __construct()
    {
        $this->ttfFont = $this->findFont();
        $this->hasTtf = $this->ttfFont !== null;
    }

    public function generateAll(string $basePath, array $product, string $categoryName): array
    {
        $productDir = $basePath . '/' . $product['id'];
        $this->ensureDirectory($productDir);

        $angles = ['front', 'back', 'side', 'top', 'detail'];
        $generated = [];

        foreach ($angles as $angle) {
            $filename = $angle . '.jpg';
            $filepath = $productDir . '/' . $filename;
            $this->generateImage($filepath, $product, $categoryName, $angle);
            $generated[$angle] = 'images/products/' . $product['id'] . '/' . $filename;
        }

        return $generated;
    }

    public function generate360Video(string $basePath, int $productId, array $imagePaths): ?string
    {
        $ffmpegPath = $this->findFfmpeg();
        if (!$ffmpegPath) {
            return null;
        }

        $productDir = $basePath . '/' . $productId;
        $outputPath = $productDir . '/360_video.mp4';

        if (file_exists($outputPath)) {
            unlink($outputPath);
        }

        $inputs = [];
        $validPaths = [];
        foreach ($imagePaths as $angle => $relPath) {
            $absPath = public_path($relPath);
            if (file_exists($absPath)) {
                $inputs[] = '-loop 1 -t 1.5 -i ' . escapeshellarg($absPath);
                $validPaths[] = $absPath;
            }
        }

        if (count($validPaths) < 2) {
            return null;
        }

        $tmpList = $productDir . '/_tmp_input.txt';
        $listContent = '';
        foreach ($validPaths as $vp) {
            $listContent .= "file '" . str_replace("'", "'\\''", $vp) . "'\n";
            $listContent .= "duration 1.5\n";
        }
        $listContent .= "file '" . str_replace("'", "'\\''", $validPaths[count($validPaths) - 1]) . "'\n";
        file_put_contents($tmpList, $listContent);

        $cmd = sprintf(
            '%s -f concat -safe 0 -i %s -vf "scale=800:800:force_original_aspect_ratio=decrease,pad=800:800:(ow-iw)/2:(oh-ih)/2:white,format=yuv420p" -c:v libx264 -r 2 -pix_fmt yuv420p -movflags +faststart -y %s 2>&1',
            $ffmpegPath,
            escapeshellarg($tmpList),
            escapeshellarg($outputPath)
        );

        exec($cmd, $output, $returnCode);
        @unlink($tmpList);

        if ($returnCode === 0 && file_exists($outputPath) && filesize($outputPath) > 1000) {
            return 'images/products/' . $productId . '/360_video.mp4';
        }

        return null;
    }

    private function generateImage(string $filepath, array $product, string $categoryName, string $angle): void
    {
        $width = 800;
        $height = 800;
        $img = imagecreatetruecolor($width, $height);

        $colors = $this->categoryColors[$categoryName] ?? ['#0F172A', '#3B82F6'];
        $gradeColors = $this->gradeColors[$product['grade']] ?? $this->gradeColors['B'];

        $this->drawGradient($img, $width, $height, $colors[0], $colors[1]);
        $this->drawPattern($img, $width, $height);
        $this->drawProductCard($img, $width, $height, $product, $categoryName, $angle, $gradeColors);

        imagejpeg($img, $filepath, 92);
        imagedestroy($img);
    }

    private function drawGradient($img, int $w, int $h, string $color1, string $color2): void
    {
        $c1 = $this->hexToRgb($color1);
        $c2 = $this->hexToRgb($color2);

        for ($y = 0; $y < $h; $y++) {
            $ratio = $y / $h;
            $r = (int) ($c1['r'] + ($c2['r'] - $c1['r']) * $ratio);
            $g = (int) ($c1['g'] + ($c2['g'] - $c1['g']) * $ratio);
            $b = (int) ($c1['b'] + ($c2['b'] - $c1['b']) * $ratio);
            $color = imagecolorallocate($img, $r, $g, $b);
            imageline($img, 0, $y, $w, $y, $color);
        }
    }

    private function drawPattern($img, int $w, int $h): void
    {
        $white = imagecolorallocatealpha($img, 255, 255, 255, 100);
        mt_srand(42);

        for ($i = 0; $i < 15; $i++) {
            $x1 = mt_rand(0, $w);
            $y1 = mt_rand(0, $h);
            $size = mt_rand(60, 300);
            imagefilledellipse($img, $x1, $y1, $size, $size, $white);
        }

        for ($i = 0; $i < 8; $i++) {
            $x = mt_rand(0, $w);
            $y = mt_rand(0, $h);
            $size = mt_rand(120, 400);
            imagearc($img, $x, $y, $size, $size, 0, 360, $white);
        }
        mt_srand();
    }

    private function drawProductCard($img, int $w, int $h, array $product, string $category, string $angle, array $gradeColors): void
    {
        $layout = $this->getAngleLayout($angle);

        $white = imagecolorallocate($img, 255, 255, 255);
        $whiteAlpha = imagecolorallocatealpha($img, 255, 255, 255, 50);
        $lightText = imagecolorallocate($img, 248, 250, 252);
        $mutedText = imagecolorallocatealpha($img, 255, 255, 255, 70);

        imagefilledrectangle($img, 30, 30, $w - 30, $h - 30, $whiteAlpha);
        imagerectangle($img, 30, 30, $w - 30, $h - 30, imagecolorallocatealpha($img, 255, 255, 255, 80));

        $this->drawText($img, $layout['icon'], $w / 2, 110, 50, $white, 'center');
        $this->drawText($img, $layout['title'], $w / 2, 175, 18, $white, 'center');

        $title = $this->wrapText($product['title'], $this->hasTtf ? 38 : 28);
        $this->drawText($img, $title, $w / 2, 230, 24, $lightText, 'center');

        $this->drawText($img, strtoupper($product['brand'] ?? 'NO BRAND'), $w / 2, 340, 16, $mutedText, 'center');

        $price = 'Rp ' . number_format($product['price'], 0, ',', '.');
        $this->drawText($img, $price, $w / 2, 400, 40, $white, 'center');

        if (!empty($product['original_price'])) {
            $original = 'Rp ' . number_format($product['original_price'], 0, ',', '.');
            $this->drawText($img, $original, $w / 2, 450, 16, $mutedText, 'center');
            $textWidth = $this->textWidth($original, 16);
            if ($textWidth > 0) {
                imageline($img, (int)(($w - $textWidth) / 2), 445, (int)(($w + $textWidth) / 2), 445, $mutedText);
            }
        }

        $this->drawBadge($img, $product['grade'], $gradeColors, $w / 2, 500);

        $conditionMap = ['like_new' => 'LIKE NEW', 'good' => 'GOOD', 'fair' => 'FAIR'];
        $condition = $conditionMap[$product['condition_detail']] ?? 'GOOD';
        $this->drawText($img, $condition, $w / 2, 580, 18, $lightText, 'center');
        $this->drawText($img, strtoupper($category), $w / 2, 640, 14, $mutedText, 'center');
        $this->drawText($img, 'exbarang.id', $w / 2, 745, 13, $mutedText, 'center');

        if ($angle === 'detail') {
            $this->drawDetailInfo($img, $product, $w, $h);
        }

        if ($angle === 'back') {
            $this->drawBackInfo($img, $product, $w, $h);
        }
    }

    private function getAngleLayout(string $angle): array
    {
        $layouts = [
            'front' => ['title' => 'FRONT VIEW', 'icon' => '◈'],
            'back' => ['title' => 'BACK VIEW', 'icon' => '◎'],
            'side' => ['title' => 'SIDE VIEW', 'icon' => '◐'],
            'left' => ['title' => 'LEFT VIEW', 'icon' => '◑'],
            'right' => ['title' => 'RIGHT VIEW', 'icon' => '◒'],
            'top' => ['title' => 'TOP VIEW', 'icon' => '▣'],
            'detail' => ['title' => 'DETAIL', 'icon' => '✦'],
        ];
        return $layouts[$angle] ?? ['title' => strtoupper($angle), 'icon' => '◆'];
    }

    private function drawBadge($img, string $grade, array $gradeColors, int $cx, int $cy): void
    {
        $bg = $this->hexToRgb($gradeColors[0]);
        $border = $this->hexToRgb($gradeColors[1]);
        $bgColor = imagecolorallocate($img, $bg['r'], $bg['g'], $bg['b']);
        $borderColor = imagecolorallocate($img, $border['r'], $border['g'], $border['b']);
        $white = imagecolorallocate($img, 255, 255, 255);

        $badgeW = 80;
        $badgeH = 34;
        $x1 = (int)($cx - $badgeW / 2);
        $y1 = $cy;
        $x2 = (int)($cx + $badgeW / 2);
        $y2 = $cy + $badgeH;

        imagefilledrectangle($img, $x1, $y1, $x2, $y2, $bgColor);
        imagerectangle($img, $x1, $y1, $x2, $y2, $borderColor);
        $this->drawText($img, 'GRADE ' . $grade, $cx, $cy + 23, 15, $white, 'center');
    }

    private function drawDetailInfo($img, array $product, int $w, int $h): void
    {
        $overlay = imagecolorallocatealpha($img, 0, 0, 0, 30);
        imagefilledrectangle($img, 50, 270, $w - 50, $h - 110, $overlay);

        $white = imagecolorallocate($img, 255, 255, 255);
        $lines = [
            'Lokasi: ' . ($product['location'] ?? 'Jakarta'),
            'Berat: ' . ($product['weight'] ?? '1.0') . ' kg',
            'Kondisi: ' . ucfirst($product['condition_detail'] ?? 'good'),
        ];

        $y = 310;
        foreach ($lines as $line) {
            $this->drawText($img, $line, $w / 2, $y, 16, $white, 'center');
            $y += 34;
        }

        if (!empty($product['defects'])) {
            $this->drawText($img, 'Catatan:', $w / 2, $y + 10, 17, $white, 'center');
            $wrapped = $this->wrapText($product['defects'], $this->hasTtf ? 32 : 24);
            $this->drawText($img, $wrapped, $w / 2, $y + 44, 15, $white, 'center');
        }
    }

    private function drawBackInfo($img, array $product, int $w, int $h): void
    {
        $overlay = imagecolorallocatealpha($img, 0, 0, 0, 30);
        imagefilledrectangle($img, 50, 270, $w - 50, $h - 110, $overlay);

        $white = imagecolorallocate($img, 255, 255, 255);
        $y = 310;

        if (!empty($product['history'])) {
            $this->drawText($img, 'History:', $w / 2, $y, 18, $white, 'center');
            $wrapped = $this->wrapText($product['history'], $this->hasTtf ? 30 : 22);
            $this->drawText($img, $wrapped, $w / 2, $y + 42, 15, $white, 'center');
            $y += 120;
        }

        if (!empty($product['defects'])) {
            $this->drawText($img, 'Defects:', $w / 2, $y, 18, $white, 'center');
            $wrapped = $this->wrapText($product['defects'], $this->hasTtf ? 30 : 22);
            $this->drawText($img, $wrapped, $w / 2, $y + 42, 15, $white, 'center');
        }
    }

    private function drawText($img, string $text, int $x, int $y, int $size, int $color, string $align = 'left'): void
    {
        if ($this->hasTtf) {
            $this->drawTtfText($img, $text, $x, $y, $size, $color, $align);
        } else {
            $this->drawBuiltinText($img, $text, $x, $y, $size, $color, $align);
        }
    }

    private function drawTtfText($img, string $text, int $x, int $y, int $size, int $color, string $align): void
    {
        $lines = explode("\n", $text);
        $lineHeight = (int) ($size * 1.4);

        foreach ($lines as $i => $line) {
            $box = imagettfbbox($size, 0, $this->ttfFont, $line);
            if ($box === false) continue;
            $textW = $box[2] - $box[0];

            $drawX = match ($align) {
                'center' => (int) ($x - $textW / 2),
                'right' => (int) ($x - $textW),
                default => $x,
            };

            $drawY = (int) ($y + ($i * $lineHeight));
            imagettftext($img, $size, 0, $drawX, $drawY, $color, $this->ttfFont, $line);
        }
    }

    private function drawBuiltinText($img, string $text, int $x, int $y, int $size, int $color, string $align): void
    {
        $lines = explode("\n", $text);
        $pxSize = min(5, max(1, (int) ($size / 4)));
        $lineHeight = $pxSize * 12;

        foreach ($lines as $i => $line) {
            $textW = strlen($line) * imagefontwidth($pxSize);
            $drawX = match ($align) {
                'center' => (int) ($x - $textW / 2),
                'right' => (int) ($x - $textW),
                default => $x,
            };
            $drawY = (int) ($y + ($i * $lineHeight));
            imagestring($img, $pxSize, $drawX, $drawY, $line, $color);
        }
    }

    private function textWidth(string $text, int $size): int
    {
        if (!$this->hasTtf) {
            $pxSize = min(5, max(1, (int) ($size / 4)));
            return strlen($text) * imagefontwidth($pxSize);
        }
        $box = imagettfbbox($size, 0, $this->ttfFont, $text);
        return $box ? ($box[2] - $box[0]) : 0;
    }

    private function wrapText(string $text, int $maxChars): string
    {
        $text = preg_replace('/\s+/', ' ', $text);
        $words = explode(' ', $text);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            if (mb_strlen($current . ' ' . $word) > $maxChars) {
                $lines[] = trim($current);
                $current = $word;
            } else {
                $current .= ' ' . $word;
            }
        }
        $lines[] = trim($current);

        return implode("\n", array_filter($lines));
    }

    private function findFont(): ?string
    {
        $candidates = [
            '/System/Library/Fonts/Helvetica.ttc',
            '/System/Library/Fonts/Helvetica.dfont',
            '/System/Library/Fonts/HelveticaNeue.ttc',
            '/Library/Fonts/Arial.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
            '/usr/share/fonts/truetype/liberation/LiberationSans-Regular.ttf',
            '/usr/share/fonts/truetype/freefont/FreeSans.ttf',
            '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
        ];

        foreach ($candidates as $path) {
            if (file_exists($path)) {
                $test = @imagettfbbox(12, 0, $path, 'Test');
                if ($test !== false) {
                    return $path;
                }
            }
        }

        return null;
    }

    private function hexToRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        return [
            'r' => hexdec(substr($hex, 0, 2)),
            'g' => hexdec(substr($hex, 2, 2)),
            'b' => hexdec(substr($hex, 4, 2)),
        ];
    }

    private function ensureDirectory(string $path): void
    {
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }
    }

    private function findFfmpeg(): ?string
    {
        $paths = ['ffmpeg', '/usr/local/bin/ffmpeg', '/opt/homebrew/bin/ffmpeg', '/usr/bin/ffmpeg'];
        foreach ($paths as $path) {
            if ($path === 'ffmpeg') {
                exec("which ffmpeg 2>/dev/null", $out, $code);
                if ($code === 0 && !empty($out[0]) && file_exists($out[0])) {
                    return $out[0];
                }
            } elseif (file_exists($path) && is_executable($path)) {
                return $path;
            }
        }
        return null;
    }
}
