"""Draws every SafeSpace illustration. Run: python tools/make_art.py

One visual language: flat cut-paper shapes, people built from arches and circles,
and a single thread that connects them. No gradients, ids or external files, so the
SVGs can be inlined many times on one page.
"""
import pathlib

OUT = pathlib.Path(__file__).resolve().parent.parent / "safespace-theme" / "art"

FOREST, MOSS, LIME, CORAL = "#12372a", "#2f6b4f", "#cdeb7a", "#f2735c"
IVORY, SAND, LILAC, BUTTER, SKY, WHITE = "#fbf6ec", "#f1e7d3", "#c3bdf4", "#f7cf66", "#bfe0e4", "#ffffff"
SKIN = ["#f0c4a0", "#c98d66", "#8c5a3c", "#e2a87e"]


def svg(w, h, body, fit="xMidYMid meet"):
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {w} {h}" preserveAspectRatio="{fit}" focusable="false">{body}</svg>\n'


def rect(x, y, w, h, fill, r=0, extra=""):
    return f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{r}" fill="{fill}" {extra}/>'


def circle(x, y, r, fill, extra=""):
    return f'<circle cx="{x}" cy="{y}" r="{r}" fill="{fill}" {extra}/>'


def path(d, fill="none", stroke=None, width=0, extra=""):
    s = f' stroke="{stroke}" stroke-width="{width}" stroke-linecap="round" stroke-linejoin="round"' if stroke else ""
    return f'<path d="{d}" fill="{fill}"{s} {extra}/>'


def arch(x, y, w, h, fill):
    """Flat base, fully rounded top. The building block of the whole system."""
    r = w / 2
    return path(f"M{x} {y + h}V{y + r}A{r} {r} 0 0 1 {x + w} {y + r}V{y + h}Z", fill)


def group(cls, body):
    return f'<g class="{cls}">{body}</g>'


def bubble(x, y, w, h, fill, tail="left", inner=""):
    r = h / 2
    tx = x + r * 0.7 if tail == "left" else x + w - r * 0.7
    dx = -14 if tail == "left" else 14
    return rect(x, y, w, h, fill, r) + path(f"M{tx - 12} {y + h - 8}L{tx + dx} {y + h + 20}L{tx + 16} {y + h - 2}Z", fill) + inner


def dots(x, y, fill, gap=20, r=5.5):
    return "".join(circle(x + i * gap, y, r, fill) for i in range(3))


def heart(x, y, s, fill):
    return path(f"M{x} {y + s}C{x - s * 1.6} {y} {x - s * .7} {y - s} {x} {y - s * .25}C{x + s * .7} {y - s} {x + s * 1.6} {y} {x} {y + s}Z", fill)


def person(x, base, s, skin, top, hair, style="short", device=None):
    """A seated-or-standing figure whose base centre is (x, base). 100 wide at s=1."""
    b = arch(-50, -130, 100, 130, top)
    head = circle(0, -168, 34, skin)
    if style == "short":
        h = path("M-35 -170C-38 -215 38 -218 36 -168C22 -186 -6 -190 -35 -170Z", hair)
        back = ""
    elif style == "long":
        back = arch(-44, -212, 88, 108, hair)
        h = path("M-34 -172C-30 -212 30 -212 34 -172C12 -176 -8 -190 -34 -172Z", hair)
    elif style == "bun":
        back = circle(4, -212, 17, hair)
        h = path("M-35 -168C-40 -214 40 -214 35 -168C20 -192 -20 -192 -35 -168Z", hair)
    else:  # curls
        back = "".join(circle(cx, cy, 17, hair) for cx, cy in [(-28, -180), (-16, -200), (6, -206), (26, -194), (33, -174)])
        h = ""
    face = circle(-11, -166, 3, FOREST) + circle(11, -166, 3, FOREST) + path("M-9 -153Q0 -146 9 -153", stroke=FOREST, width=3)
    d = ""
    if device == "phone":
        d = path("M-40 -96Q-40 -52 4 -56", stroke=skin, width=17) + rect(-2, -92, 30, 50, FOREST, 7) + rect(3, -86, 20, 34, LIME, 3)
    elif device == "laptop":
        d = rect(-42, -84, 84, 54, FOREST, 7) + circle(0, -57, 8, LIME) + rect(-56, -32, 112, 11, FOREST, 5) + circle(-44, -34, 10, skin) + circle(44, -34, 10, skin)
    elif device == "book":
        d = path("M-46 -84Q-22 -96 0 -82Q22 -96 46 -84V-34Q22 -46 0 -32Q-22 -46 -46 -34Z", IVORY, FOREST, 4) + path("M0 -82V-32", stroke=FOREST, width=4) + circle(-48, -55, 10, skin) + circle(48, -55, 10, skin)
    return f'<g transform="translate({x} {base}) scale({s})">{back}{b}{head}{h}{face}{d}</g>'


def leaf(x, y, s, fill, angle=0):
    return f'<g transform="translate({x} {y}) rotate({angle}) scale({s})">{path("M0 0C-28 -18 -28 -62 0 -84C28 -62 28 -18 0 0Z", fill)}{path("M0 -6V-62", stroke=FOREST, width=3, extra="opacity=\".35\"")}</g>'


def hero():
    b = group("art-back",
        arch(70, 60, 300, 520, SAND) + arch(330, 160, 250, 420, LIME) + circle(575, 110, 58, BUTTER)
        + arch(20, 300, 150, 280, SKY))
    b += group("art-thread", path(
        "M20 250C110 120 250 120 270 220S160 350 250 390S470 250 500 190S640 190 600 300S450 380 470 430S590 500 660 450",
        stroke=CORAL, width=7, extra='pathLength="1"'))
    b += group("art-people",
        rect(0, 560, 660, 40, FOREST, 20)
        + person(165, 562, 1.35, SKIN[2], MOSS, "#1d140f", "bun", "laptop")
        + person(345, 562, 1.55, SKIN[0], CORAL, "#5a3222", "long", "phone")
        + person(512, 562, 1.12, SKIN[1], LILAC, "#231a14", "curls", "phone"))
    b += group("art-float art-float--1", bubble(78, 128, 132, 66, FOREST, "left", dots(124, 161, LIME)))
    b += group("art-float art-float--2", bubble(392, 92, 112, 66, WHITE, "right", heart(448, 122, 16, CORAL)))
    b += group("art-float art-float--3", bubble(500, 262, 122, 60, LILAC, "right", path("M536 292l14 13l30 -27", stroke=FOREST, width=8)))
    b += group("art-leaves", leaf(38, 562, 1.2, MOSS, -16) + leaf(70, 562, .85, LIME, 14) + leaf(628, 562, 1.3, MOSS, 18) + leaf(596, 562, .8, CORAL, -12))
    return svg(660, 620, b)


def audiences():
    teachers = (rect(0, 0, 440, 320, LIME) + rect(46, 40, 250, 150, FOREST, 14)
                + path("M70 80h90M70 108h140M70 136h64", stroke=IVORY, width=9)
                + bubble(196, 122, 74, 40, CORAL, "right", dots(216, 142, IVORY, 17, 4))
                + person(338, 300, 1.12, SKIN[1], MOSS, "#231a14", "bun", "book")
                + person(96, 330, .72, SKIN[0], CORAL, "#5a3222", "short")
                + person(188, 338, .72, SKIN[2], LILAC, "#1d140f", "curls")
                + rect(0, 296, 440, 24, BUTTER))
    parents = (rect(0, 0, 440, 320, "#f8c3b4") + arch(74, 40, 292, 280, IVORY) + circle(352, 62, 30, BUTTER)
               + person(172, 300, 1.2, SKIN[2], FOREST, "#120d0a", "short", "phone")
               + person(286, 300, .86, SKIN[2], BUTTER, "#120d0a", "curls")
               + heart(234, 92, 19, CORAL) + rect(0, 296, 440, 24, MOSS)
               + leaf(40, 298, .9, MOSS, -10) + leaf(404, 298, 1.1, LIME, 12))
    young = (rect(0, 0, 440, 320, LILAC) + circle(92, 92, 52, IVORY) + arch(250, 60, 190, 260, SKY)
             + path("M40 250C90 160 190 260 230 170S330 70 400 110", stroke=CORAL, width=6)
             + person(152, 300, 1.08, SKIN[0], MOSS, "#3b241a", "curls", "phone")
             + person(304, 300, 1.02, SKIN[1], CORAL, "#1d140f", "long", "phone")
             + bubble(52, 66, 82, 44, FOREST, "left", dots(75, 88, LIME, 18, 4.5))
             + bubble(326, 34, 74, 44, WHITE, "right", heart(363, 54, 11, CORAL))
             + rect(0, 296, 440, 24, FOREST))
    return {"audience-teachers": svg(440, 320, teachers), "audience-parents": svg(440, 320, parents), "audience-young-people": svg(440, 320, young)}


def scene(bg, body):
    return svg(480, 320, rect(0, 0, 480, 320, bg) + body, "xMidYMid slice")


def topics():
    ai = scene(LILAC, circle(400, 66, 34, BUTTER)
        + bubble(62, 74, 184, 112, FOREST, "left", "".join(circle(104 + c * 34, 108 + r * 28, 6, LIME) for c in range(4) for r in range(3)))
        + bubble(232, 150, 180, 102, IVORY, "right", heart(322, 196, 28, CORAL))
        + path("M20 270C110 210 200 300 300 280S420 290 470 250", stroke=CORAL, width=6))
    bullying = scene("#f8c3b4", "".join(bubble(x, y, 84, 46, c, t) for x, y, c, t in [(34, 40, MOSS, "left"), (362, 34, FOREST, "right"), (30, 210, FOREST, "left"), (366, 214, MOSS, "right")])
        + arch(146, 42, 188, 278, IVORY) + person(240, 320, 1.02, SKIN[1], CORAL, "#231a14", "curls")
        + path("M146 320V136A94 94 0 0 1 334 136V320", stroke=CORAL, width=8))
    privacy = scene(LIME, path("M24 172H456", stroke=FOREST, width=7)
        + circle(118, 172, 66, CORAL) + rect(186, 112, 118, 120, FOREST, 20) + arch(326, 100, 108, 136, IVORY)
        + path("M92 172h52M214 172h62M354 172h52", stroke=IVORY, width=10)
        + path("M354 172h52", stroke=FOREST, width=10)
        + circle(245, 62, 20, BUTTER) + leaf(60, 310, .9, MOSS, -14) + leaf(420, 310, 1.1, MOSS, 14))
    reporting = scene(SKY, rect(96, 208, 288, 40, IVORY, 20) + rect(122, 256, 236, 36, IVORY, 18)
        + bubble(128, 50, 224, 104, CORAL, "left", path("M198 102h84", stroke=IVORY, width=11))
        + path("M392 190V78M392 78l-26 28M392 78l26 28", stroke=FOREST, width=10)
        + circle(70, 74, 30, BUTTER))
    school = scene(BUTTER, path("M70 92Q156 52 240 96Q324 52 410 92V252Q324 214 240 258Q156 214 70 252Z", IVORY, FOREST, 7)
        + path("M240 96V258", stroke=FOREST, width=7)
        + path("M104 128q48 -18 102 2M104 166q48 -18 102 2M274 130q48 -20 102 -2M274 168q48 -20 102 -2", stroke=MOSS, width=8)
        + path("M36 290C100 200 200 300 270 210S380 200 446 40", stroke=CORAL, width=7) + circle(446, 40, 14, CORAL))
    return {"topic-artificial-intelligence": ai, "topic-bullying": bullying, "topic-privacy-and-security": privacy, "topic-reporting": reporting, "topic-online-safety-at-school": school}


def resources():
    """Own artwork where two resources would otherwise share a topic picture."""
    checklist = scene(LIME, rect(128, 34, 224, 262, IVORY, 22) + rect(194, 18, 92, 34, FOREST, 12)
        + "".join(circle(170, y, 17, MOSS) + path(f"M161 {y}l7 7l12 -13", stroke=IVORY, width=5) + path(f"M206 {y}h108", stroke=FOREST, width=10) for y in (100, 162, 224))
        + bubble(34, 120, 78, 46, CORAL, "left") + bubble(372, 190, 76, 46, LILAC, "right"))
    image = scene(SKY, rect(120, 60, 240, 180, IVORY, 18) + circle(178, 112, 22, BUTTER) + path("M140 220l70 -66l46 40l36 -30l50 56Z", MOSS)
        + arch(196, 112, 210, 208, FOREST) + heart(301, 206, 34, CORAL) + leaf(72, 310, 1, MOSS, -12))
    grooming = scene(SAND, arch(52, 46, 220, 274, LIME) + person(150, 320, 1.1, SKIN[0], FOREST, "#5a3222", "long")
        + person(246, 320, .74, SKIN[0], BUTTER, "#5a3222", "short")
        + path("M322 40C300 120 370 180 326 320", stroke=CORAL, width=9)
        + bubble(360, 100, 90, 52, MOSS, "right", dots(387, 126, IVORY, 18, 4.5)))
    takedown = scene("#f8c3b4", rect(70, 74, 210, 52, IVORY, 26) + rect(70, 196, 210, 52, IVORY, 26)
        + rect(70, 135, 210, 52, "none", 26, 'stroke="#12372a" stroke-width="4" stroke-dasharray="10 12"')
        + bubble(250, 96, 170, 92, FOREST, "right", path("M305 142h60", stroke=LIME, width=11))
        + path("M230 160C280 270 360 270 430 220", stroke=CORAL, width=7) + circle(430, 220, 13, CORAL) + circle(414, 56, 28, BUTTER))
    return {"resource-cyberbullying-classroom-checklist": checklist, "resource-nude-image-shared": image,
            "resource-reporting-to-ceop": grooming, "resource-getting-harmful-content-removed": takedown}


def mark():
    """The logo: two figures, or two speech shapes, leaning into one shelter."""
    body = (path("M6 60V30A19 19 0 0 1 44 30V60Z", FOREST) + path("M30 60V40A14 14 0 0 1 58 40V60Z", CORAL)
            + path("M30 60V40A14 14 0 0 1 42.5 26.1Q44 27.5 44 30V60Z", LIME) + circle(25, 30, 6, IVORY))
    return svg(64, 64, body)


def small():
    return {
        "mark": mark(),
        "empty": svg(320, 200, arch(90, 30, 140, 170, SAND) + bubble(60, 60, 120, 64, FOREST, "left", dots(100, 92, LIME)) + bubble(170, 100, 96, 56, LILAC, "right") + path("M20 190H300", stroke=FOREST, width=6)),
        "thread": svg(1200, 80, path("M0 40C150 -10 250 90 400 40S650 -10 800 40S1050 90 1200 40", stroke=CORAL, width=5)),
    }


if __name__ == "__main__":
    OUT.mkdir(parents=True, exist_ok=True)
    files = {"hero": hero(), **audiences(), **topics(), **resources(), **small()}
    for name, data in files.items():
        (OUT / f"{name}.svg").write_text(data, encoding="utf-8")
    print(len(files), "files,", sum(len(v) for v in files.values()) // 1024, "KB")
