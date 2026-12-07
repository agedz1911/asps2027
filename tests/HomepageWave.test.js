import assert from "node:assert/strict";
import { readFileSync } from "node:fs";
import test from "node:test";

test("homepage waves cover their containers and repeat seamlessly", () => {
    const markup = readFileSync(
        new URL("../resources/views/pages/⚡homepage/homepage.blade.php", import.meta.url),
        "utf8",
    );
    const waves = [...markup.matchAll(/<svg\b[^>]*class="([^"]*\banimate-wave-(?:slow|medium|fast)\b[^"]*)"[^>]*viewBox="0 0 (\d+) \d+"[^>]*>\s*<path d="([^"]+)"/g)];

    assert.equal(waves.length, 4);

    for (const [, classes, width, path] of waves) {
        assert.ok(classes.includes("w-[200%]"));

        const curve = path.match(/^M(-?\d+),(-?\d+) C(-?\d+),(-?\d+) (-?\d+),(-?\d+) (-?\d+),(-?\d+) C(-?\d+),(-?\d+) (-?\d+),(-?\d+) (-?\d+),(-?\d+)/);
        assert.ok(curve, "wave has two cubic curves");

        const [startX, startY, x1, y1, x2, y2, endX, endY, x3, y3, x4, y4, finalX, finalY] = curve.slice(1).map(Number);
        const period = Number(width) / 2;
        assert.equal(endX - startX, period);
        assert.equal(endY, startY);
        assert.deepEqual([x3, y3, x4, y4, finalX, finalY], [x1 + period, y1, x2 + period, y2, endX + period, endY]);
        assert.equal((y1 - startY) * (endX - x2), (endY - y2) * (x1 - startX));
    }
});
