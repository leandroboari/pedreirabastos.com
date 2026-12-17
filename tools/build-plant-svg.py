#!/usr/bin/env python3
"""
Gera partials/plant.svg: ilustração isométrica animada da planta de britagem
(mandíbula -> cone secundário -> cone terciário -> peneira -> pilhas).

Rode de novo após mudar algo aqui:
    python3 tools/build-plant-svg.py
"""
import math
import os

W, H = 1160, 360
GY = 300                    # y de tela do chão (z=0) no eixo das máquinas
COLS = [116, 348, 580, 812, 1044]   # centros das 5 colunas (alinham com os cards)
C30, S30 = math.cos(math.radians(30)), 0.5

out = []      # máquinas e correias
glows = []    # brilho no chão (embaixo de tudo)
badges = []   # números das etapas (em cima de tudo)


def P(x, y, z=0.0):
    """Projeção isométrica: mundo (x, y, z) -> tela."""
    return ((x - y) * C30, GY + (x + y) * S30 - z)


def center(col, dx=0):
    t = (COLS[col] + dx) / (2 * C30)
    return t, -t


def pts(points):
    return " ".join(f"{px:.1f},{py:.1f}" for px, py in points)


def poly(points3d, fill, extra=""):
    out.append(f'<polygon points="{pts([P(*p) for p in points3d])}" fill="{fill}"{extra}/>')


# Paletas (topo, face esquerda, face direita)
STEEL = ("#dbe3e5", "#aab7ba", "#8a989c")
DARK = ("#4a5a61", "#36454c", "#2b383e")
CONCRETE = ("#7d8b90", "#606e74", "#4f5c62")
TEAL = ("#3cc4b3", "#1fa797", "#178a7d")


def box(x, y, z, w, d, h, pal, zf=None):
    """Prisma alinhado aos eixos. zf(x, y) permite topo/base inclinados."""
    zf = zf or (lambda px, py: 0)
    def v(px, py, pz):
        return (px, py, pz + zf(px, py))
    top = [v(x, y, z + h), v(x + w, y, z + h), v(x + w, y + d, z + h), v(x, y + d, z + h)]
    left = [v(x, y + d, z), v(x + w, y + d, z), v(x + w, y + d, z + h), v(x, y + d, z + h)]
    right = [v(x + w, y, z), v(x + w, y + d, z), v(x + w, y + d, z + h), v(x + w, y, z + h)]
    poly(left, pal[1])
    poly(right, pal[2])
    poly(top, pal[0])


def cbox(cx, cy, z, w, d, h, pal, zf=None):
    box(cx - w / 2, cy - d / 2, z, w, d, h, pal, zf)


def ell(r):
    return r * math.sqrt(2) * C30, r * math.sqrt(2) * S30


def frustum(cx, cy, z1, z2, r1, r2, fill, cap=None):
    """Tronco de cone vertical (r1 embaixo, r2 em cima)."""
    sx, sy = P(cx, cy, 0)
    rx1, ry1 = ell(r1)
    rx2, ry2 = ell(r2)
    y1, y2 = sy - z1, sy - z2
    out.append(
        f'<path d="M{sx - rx1:.1f} {y1:.1f} L{sx - rx2:.1f} {y2:.1f} '
        f'A{rx2:.1f} {ry2:.1f} 0 0 0 {sx + rx2:.1f} {y2:.1f} '
        f'L{sx + rx1:.1f} {y1:.1f} '
        f'A{rx1:.1f} {ry1:.1f} 0 0 1 {sx - rx1:.1f} {y1:.1f} Z" fill="{fill}"/>'
    )
    if cap:
        out.append(f'<ellipse cx="{sx:.1f}" cy="{y2:.1f}" rx="{rx2:.1f}" ry="{ry2:.1f}" fill="{cap}"/>')


def disc_y(cx, y, cz, r, fill, n=28):
    """Círculo vertical no plano y = const (face frontal esquerda)."""
    p = [P(cx + r * math.cos(a), y, cz + r * math.sin(a))
         for a in [i * 2 * math.pi / n for i in range(n)]]
    out.append(f'<polygon points="{pts(p)}" fill="{fill}"/>')


def stone(px, py, s, fill="#c9d2d4"):
    shape = [(-7, -4), (-3, -8), 4, (8, -2), (6, 5), (0, 8), (-6, 5)]
    shape[2] = (4, -7)
    out.append(f'<polygon points="{pts([(px + a * s, py + b * s) for a, b in shape])}" fill="{fill}"/>')


def ground_glow(col, step):
    cx, cy = center(col)
    sx, sy = P(cx, cy)
    glows.append(f'<ellipse cx="{sx:.1f}" cy="{sy + 4:.1f}" rx="92" ry="36" fill="#000" opacity="0.28"/>')
    glows.append(f'<ellipse class="plant-glow" data-step="{step}" cx="{sx:.1f}" cy="{sy:.1f}" rx="120" ry="52" fill="url(#plantGlow)"/>')


def badge(col, step, y):
    sx = COLS[col]
    badges.append(
        f'<g class="plant-badge" data-step="{step}" transform="translate({sx} {y})">'
        f'<line x1="0" y1="18" x2="0" y2="34"/>'
        f'<circle r="17"/><text y="5" text-anchor="middle">{step + 1:02d}</text></g>'
    )


def conveyor(a, b, flow_id, size, count, dur):
    """Correia transportadora em tela de a até b (pontos de tela), com pedras animadas."""
    (ax, ay), (bx, by) = a, b
    half = 4
    # pernas de apoio
    for f in (0.3, 0.65):
        lx, ly = ax + (bx - ax) * f, ay + (by - ay) * f
        gy = GY + 6
        out.append(f'<line class="plant-leg" x1="{lx:.1f}" y1="{ly + half + 4:.1f}" x2="{lx:.1f}" y2="{gy:.1f}"/>')
    # faces da correia
    out.append(f'<polygon points="{pts([(ax, ay + half), (bx, by + half), (bx, by + half + 5), (ax, ay + half + 5)])}" fill="#2b383e"/>')
    out.append(f'<polygon points="{pts([(ax, ay - half), (bx, by - half), (bx, by + half), (ax, ay + half)])}" fill="#56666d"/>')
    # guarda-corpo
    out.append(f'<line class="plant-rail" x1="{ax:.1f}" y1="{ay - half - 9:.1f}" x2="{bx:.1f}" y2="{by - half - 9:.1f}"/>')
    n = max(2, int(math.hypot(bx - ax, by - ay) // 26))
    for i in range(n + 1):
        f = i / n
        px, py = ax + (bx - ax) * f, ay + (by - ay) * f
        out.append(f'<line class="plant-rail-post" x1="{px:.1f}" y1="{py - half:.1f}" x2="{px:.1f}" y2="{py - half - 9:.1f}"/>')
    # caminho das pedras (sobre a correia)
    lift = 5 * size + 2
    out.append(f'<path id="{flow_id}" d="M{ax:.1f} {ay - lift:.1f} L{bx:.1f} {by - lift:.1f}" fill="none"/>')
    for i in range(count):
        begin = round(dur / count * i, 2)
        out.append(
            f'<use href="#stoneShape" transform="scale({size})" class="plant-stone" opacity="0">'
            f'<animateMotion dur="{dur}s" begin="{begin}s" repeatCount="indefinite"><mpath href="#{flow_id}"/></animateMotion>'
            f'<animate attributeName="opacity" values="0;1;1;0" keyTimes="0;0.08;0.9;1" dur="{dur}s" begin="{begin}s" repeatCount="indefinite"/>'
            f'</use>'
        )


# ---------------------------------------------------------------- máquinas

def jaw_crusher():
    cx, cy = center(0)
    ground_glow(0, 0)
    cbox(cx, cy, 0, 74, 64, 20, CONCRETE)                 # base
    cbox(cx, cy, 20, 58, 50, 50, STEEL)                   # corpo
    disc_y(cx - 8, cy + 25, 46, 20, "#1fa797")            # volante (proteção)
    disc_y(cx - 8, cy + 25, 46, 8, "#178a7d")
    # alimentador (funil aberto)
    x0, y0, x1, y1 = cx - 29, cy - 25, cx + 29, cy + 25
    e = 14
    z0, z1 = 70, 98
    poly([(x0 - e, y0 - e, z1), (x1 + e, y0 - e, z1), (x1 + e, y1 + e, z1), (x0 - e, y1 + e, z1)], "#1a252a")
    poly([(x0, y1, z0), (x1, y1, z0), (x1 + e, y1 + e, z1), (x0 - e, y1 + e, z1)], STEEL[1])
    poly([(x1, y0, z0), (x1, y1, z0), (x1 + e, y1 + e, z1), (x1 + e, y0 - e, z1)], STEEL[2])
    # blocos no alimentador
    for dx, dy, s in [(-18, -8, 2.0), (2, -14, 2.3), (20, -4, 1.8), (-4, 6, 1.9), (14, 12, 1.6)]:
        sx, sy = P(cx + dx, cy + dy, z1 + 4)
        stone(sx, sy, s, "#b7c1c4")
    badge(0, 0, 112)


def cone_crusher(col, step, dx=0, glow=True):
    cx, cy = center(col, dx)
    if glow:
        ground_glow(col, step)
    cbox(cx, cy, 0, 62, 62, 34, CONCRETE)                 # base
    cbox(cx, cy, 34, 86, 86, 5, DARK)                     # plataforma
    cbox(cx + 30, cy - 4, 39, 20, 18, 16, STEEL)          # motor
    frustum(cx, cy, 39, 62, 25, 25, "url(#metal)")
    frustum(cx, cy, 62, 68, 26, 26, "#1fa797")            # anel
    frustum(cx, cy, 68, 92, 25, 16, "url(#metal)", cap="#cfd8da")
    frustum(cx, cy, 92, 106, 10, 15, "url(#metal)", cap="#1a252a")
    # guarda-corpo frontal da plataforma
    for (ax, ay), (bx, by) in [((-43, 43), (43, 43)), ((43, -43), (43, 43))]:
        p1, p2 = P(cx + ax, cy + ay, 39), P(cx + bx, cy + by, 39)
        out.append(f'<line class="plant-rail" x1="{p1[0]:.1f}" y1="{p1[1] - 12:.1f}" x2="{p2[0]:.1f}" y2="{p2[1] - 12:.1f}"/>')
        for i in range(5):
            f = i / 4
            px, py = p1[0] + (p2[0] - p1[0]) * f, p1[1] + (p2[1] - p1[1]) * f
            out.append(f'<line class="plant-rail-post" x1="{px:.1f}" y1="{py:.1f}" x2="{px:.1f}" y2="{py - 12:.1f}"/>')
    if glow:
        badge(col, step, 112)


def screen_deck(col=3, step=3, dx=0, w=92, d=54, base=58, badge_y=104, glow=True):
    cx, cy = center(col, dx)
    if glow:
        ground_glow(col, step)
    slope = lambda px, py: -0.32 * ((px - cx) - (py - cy))   # desce para a direita da tela
    # pernas
    for lx, ly in [(-w / 2 + 6, d / 2 - 6), (w / 2 - 6, d / 2 - 6), (w / 2 - 6, -d / 2 + 6)]:
        dx, dy = lx, ly
        z = base + slope(cx + dx, cy + dy)
        p1, p2 = P(cx + dx, cy + dy, 0), P(cx + dx, cy + dy, z)
        out.append(f'<line class="plant-leg plant-leg-thick" x1="{p1[0]:.1f}" y1="{p1[1]:.1f}" x2="{p2[0]:.1f}" y2="{p2[1]:.1f}"/>')
    cbox(cx, cy, base, w, d, 22, STEEL, zf=slope)
    # telas (decks) no topo
    for i in range(1, 6):
        fx = -w / 2 + w * i / 6
        a = P(cx + fx, cy - d / 2, base + 22 + slope(cx + fx, cy - d / 2))
        b = P(cx + fx, cy + d / 2, base + 22 + slope(cx + fx, cy + d / 2))
        out.append(f'<line class="plant-mesh" x1="{a[0]:.1f}" y1="{a[1]:.1f}" x2="{b[0]:.1f}" y2="{b[1]:.1f}"/>')
    # faixa teal na lateral
    poly([(cx - w / 2, cy + d / 2, base + 6 + slope(cx - w / 2, cy + d / 2)),
          (cx + w / 2, cy + d / 2, base + 6 + slope(cx + w / 2, cy + d / 2)),
          (cx + w / 2, cy + d / 2, base + 11 + slope(cx + w / 2, cy + d / 2)),
          (cx - w / 2, cy + d / 2, base + 11 + slope(cx - w / 2, cy + d / 2))], "#1fa797")
    if glow:
        badge(col, step, badge_y)


PILES = [(-44, -4, "#9aa6aa"), (0, -48, "#b9c3c6"), (8, 18, "#7f8c91")]   # brita, pó, gravilhão


def piles():
    cx, cy = center(4)
    ground_glow(4, 3)
    for dx, dy, color in sorted(PILES, key=lambda p: p[0] + p[1]):
        sx, sy = P(cx + dx, cy + dy)
        rx, ry = ell(36)
        h = 50
        out.append(
            f'<path d="M{sx - rx:.1f} {sy:.1f} Q{sx - rx * 0.35:.1f} {sy - h * 0.9:.1f} {sx:.1f} {sy - h:.1f} '
            f'Q{sx + rx * 0.35:.1f} {sy - h * 0.9:.1f} {sx + rx:.1f} {sy:.1f} '
            f'A{rx:.1f} {ry:.1f} 0 0 1 {sx - rx:.1f} {sy:.1f} Z" fill="{color}"/>'
        )
        out.append(
            f'<path d="M{sx:.1f} {sy - h:.1f} Q{sx + rx * 0.35:.1f} {sy - h * 0.9:.1f} {sx + rx:.1f} {sy:.1f} '
            f'A{rx:.1f} {ry:.1f} 0 0 1 {sx + rx * 0.1:.1f} {sy + ry:.1f} Z" fill="#000" opacity="0.18"/>'
        )
    badge(4, 3, 104)


def ground():
    t0 = COLS[0] / (2 * C30) - 90
    t1 = COLS[-1] / (2 * C30) + 90
    D = 70
    top = [(t0 - D, -t0 - D, 0), (t1 - D, -t1 - D, 0), (t1 + D, -t1 + D, 0), (t0 + D, -t0 + D, 0)]
    poly(top, "#1c2a30")
    poly([(t0 + D, -t0 + D, 0), (t1 + D, -t1 + D, 0), (t1 + D, -t1 + D, -10), (t0 + D, -t0 + D, -10)], "#131d22")
    poly([(t1 - D, -t1 - D, 0), (t1 + D, -t1 + D, 0), (t1 + D, -t1 + D, -10), (t1 - D, -t1 - D, -10)], "#0f181c")


# ---------------------------------------------------------------- montagem

ground_layer, out = [], []
jaw_crusher()
conveyor((COLS[0] + 52, GY - 18), (COLS[1] - 82, GY - 104), "beltA", 1.5, 3, 2.2)
ground_glow(1, 1)
screen_deck(col=1, step=1, dx=-52, w=56, d=40, base=72, glow=False)   # peneira de escalpe
conveyor((COLS[1] - 30, GY - 78), (COLS[1] + 36, GY - 114), "beltS", 1.25, 3, 1.4)
cone_crusher(1, 1, dx=44, glow=False)
badge(1, 1, 112)
conveyor((COLS[1] + 92, GY - 22), (COLS[2] - 6, GY - 112), "beltB", 1.05, 4, 2.2)
cone_crusher(2, 2)
conveyor((COLS[2] + 52, GY - 22), (COLS[3] - 52, GY - 96), "beltC", 0.75, 6, 2.6)
screen_deck(step=2, glow=False)
# saídas da peneira para as pilhas
pcx, pcy = center(4)
for i, (dx, dy, _) in enumerate(PILES):
    apex = P(pcx + dx, pcy + dy, 54)
    conveyor((COLS[3] + 44, GY - 44 + i * 6), (apex[0] - 4, apex[1]), f"belt{'DEF'[i]}", 0.45, 3, 1.8)
piles()

defs = """<defs>
	<polygon id="stoneShape" points="-7,-4 -3,-8 4,-7 8,-2 6,5 0,8 -6,5"/>
	<linearGradient id="metal" x1="0" y1="0" x2="1" y2="0">
		<stop offset="0" stop-color="#b9c4c7"/>
		<stop offset="0.3" stop-color="#e4eaec"/>
		<stop offset="1" stop-color="#7f8d92"/>
	</linearGradient>
	<radialGradient id="plantGlow">
		<stop offset="0" stop-color="#1fa797" stop-opacity="0.5"/>
		<stop offset="1" stop-color="#1fa797" stop-opacity="0"/>
	</radialGradient>
</defs>"""

svg = (
    f'<svg class="plant" viewBox="0 70 {W} {H - 70}" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">\n'
    + defs + "\n" + "\n".join(ground_layer + glows + out + badges) + "\n</svg>\n"
)

root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
os.makedirs(os.path.join(root, "partials"), exist_ok=True)
with open(os.path.join(root, "partials", "plant.svg"), "w") as f:
    f.write("<!-- Gerado por tools/build-plant-svg.py — não edite à mão -->\n" + svg)
print("partials/plant.svg gerado,", len(svg), "bytes")
