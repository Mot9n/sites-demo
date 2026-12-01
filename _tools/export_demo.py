#!/usr/bin/env python
# -*- coding: utf-8 -*-
"""Статическая выгрузка трёх сайтов для GitHub: HTML + локальные ссылки.
Пишет в demo/<site>/, чтобы любой мог открыть index.html двойным кликом."""
import os, re, shutil, urllib.request

BASE = r"C:\Users\motvi\sites"
OUT = os.path.join(BASE, "demo")
SRV = "http://127.0.0.1:8080"

SITES = {
    "garage47": {"list": "services.php", "detail": "service.php?id={}", "prefix": "service",
                 "pages": ["index.php", "services.php", "about.php", "contacts.php"]},
    "tikho": {"list": "catalog.php", "detail": "product.php?id={}", "prefix": "product",
              "pages": ["index.php", "catalog.php", "about.php", "delivery.php", "contacts.php"]},
    "kvadrat": {"list": "objects.php", "detail": "object.php?id={}", "prefix": "object",
                "pages": ["index.php", "objects.php", "about.php", "contacts.php"]},
}


def get(url):
    with urllib.request.urlopen(SRV + url, timeout=30) as r:
        return r.read().decode("utf-8")


def rewrite(html, site, ids):
    # сначала убираем префикс /site/ — иначе ссылки останутся абсолютными
    html = html.replace(f'/{site}/', "")
    # карточки: <a ... href="service.php?id=3"> → service-3.html
    html = re.sub(rf'href="(\w+)\.php\?id=(\d+)"', lambda m: f'href="{m.group(1)}-{m.group(2)}.html"', html)
    # прочие .php ссылки и формы
    html = re.sub(r'href="([\w]+)\.php(?:\?[^"]*)?"', lambda m: f'href="{m.group(1)}.html"', html)
    html = re.sub(r'action="([\w]+)\.php"', lambda m: f'action="{m.group(1)}.html"', html)
    # остатки вида delivery.php#return
    html = re.sub(r'href="(\w+)\.php#', lambda m: f'href="{m.group(1)}.html#', html)
    return html


def main():
    if os.path.isdir(OUT):
        shutil.rmtree(OUT)

    for site, cfg in SITES.items():
        dst = os.path.join(OUT, site)
        os.makedirs(dst, exist_ok=True)
        shutil.copytree(os.path.join(BASE, site, "uploads"), os.path.join(dst, "uploads"))
        shutil.copytree(os.path.join(BASE, site, "assets"), os.path.join(dst, "assets"))

        # id объектов из списка
        listing = get(f"/{site}/{cfg['list']}")
        ids = sorted({int(i) for i in re.findall(rf"{cfg['prefix']}\.php\?id=(\d+)", listing)})

        for page in cfg["pages"]:
            try:
                html = get(f"/{site}/{page}")
            except Exception:
                continue
            name = page.replace(".php", ".html")
            open(os.path.join(dst, name), "w", encoding="utf-8").write(rewrite(html, site, ids))

        for oid in ids:
            try:
                html = get(f"/{site}/" + cfg["detail"].format(oid))
            except Exception:
                continue
            fn = cfg["detail"].split(".")[0] + f"-{oid}.html"
            open(os.path.join(dst, fn), "w", encoding="utf-8").write(rewrite(html, site, ids))

        # админка не работает статикой — вычищаем ссылки на неё из футера уже нет, но /admin/ остаётся
        print(site, "страниц:", len(os.listdir(dst)))

    # титульная
    idx = get("/index.html")
    open(os.path.join(OUT, "index.html"), "w", encoding="utf-8").write(idx)


main()
