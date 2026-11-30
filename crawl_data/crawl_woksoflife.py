import requests
import json
import time
from urllib.parse import urlparse
from bs4 import BeautifulSoup

# 1. DÁN API KEY FIRECRAWL CỦA BẠN VÀO ĐÂY
FIRECRAWL_API_KEY = "fc-225cefd11a1c4bf79381c784bd2a7212"
SCRAPE_URL = "https://api.firecrawl.dev/v1/scrape"

HEADERS = {
    "Authorization": f"Bearer {FIRECRAWL_API_KEY}",
    "Content-Type": "application/json"
}

# 2. Chạy test 30 món trước; thấy ra dữ liệu ngon rồi đổi thành 650
TARGET_COUNT = 650

TARGET_COUNT = 650

CATEGORIES = [
    ("Khai vị", "https://thewoksoflife.com/category/recipes/appetizers/", 6),
    ("Khai vị", "https://thewoksoflife.com/category/recipes/dim-sum/", 6),
    ("Tráng Miệng", "https://thewoksoflife.com/category/recipes/desserts/", 6),
    ("Nước Uống", "https://thewoksoflife.com/category/recipes/drinks/", 5),
    ("Đồ ăn", "https://thewoksoflife.com/category/recipes/chinese-take-out/", 10),
    ("Đồ ăn", "https://thewoksoflife.com/category/recipes/noodles/", 8),
    ("Đồ ăn", "https://thewoksoflife.com/category/recipes/rice-recipes/", 8),
    ("Đồ ăn", "https://thewoksoflife.com/category/recipes/soups-and-stocks/", 6),
    ("Đồ ăn", "https://thewoksoflife.com/category/recipes/vegetables/", 6),
    ("Đồ ăn", "https://thewoksoflife.com/category/recipes/", 25),
]

EXCLUDED_SLUGS = {
    "about", "contact", "privacy-policy", "terms", "search", "recipes",
    "category", "tag", "author", "cookbook", "shop", "pantry", "ingredients",
    "how-to", "glossary", "chinese-ingredients-glossary", "subscribe",
    "newsletter", "disclaimer", "disclosure", "work-with-us", "favorites"
}

raw_dishes = []
seen_urls = set()

def scrape_raw_html(url: str) -> str:
    payload = {
        "url": url,
        "formats": ["rawHtml"],
        "onlyMainContent": False
    }
    res = requests.post(SCRAPE_URL, headers=HEADERS, json=payload, timeout=60)

    if res.status_code == 429:
        print("   -> Chạm giới hạn tốc độ (429), tạm nghỉ 35 giây...")
        time.sleep(35)
        res = requests.post(SCRAPE_URL, headers=HEADERS, json=payload, timeout=60)

    if res.status_code != 200:
        print(f"   -> Lỗi HTTP {res.status_code}: {res.text[:200]}")
        return ""

    data = res.json().get("data", {})
    return data.get("rawHtml") or data.get("html") or ""

def normalize_recipe_url(href: str) -> str:
    if not href or href.startswith("#") or href.startswith("mailto:"):
        return ""
    parsed = urlparse(href.strip())
    if "thewoksoflife.com" not in parsed.netloc.lower():
        return ""
    parts = [p for p in parsed.path.strip("/").split("/") if p]
    if len(parts) != 1:
        return ""
    slug = parts[0].lower()
    if slug in EXCLUDED_SLUGS or slug.endswith((".jpg", ".png", ".jpeg", ".webp")):
        return ""
    return f"https://thewoksoflife.com/{parts[0]}/"

def extract_img_url(img_el) -> str:
    if not img_el:
        return ""
    for attr in ("data-lazy-src", "data-src", "src", "data-pin-media"):
        val = (img_el.get(attr) or "").strip()
        if val.startswith("http") and not val.startswith("data:") and ".svg" not in val.lower():
            return val
    for attr in ("data-lazy-srcset", "srcset"):
        srcset = (img_el.get(attr) or "").strip()
        if srcset:
            first_url = srcset.split(",")[0].strip().split(" ")[0].strip()
            if first_url.startswith("http") and ".svg" not in first_url.lower():
                return first_url
    return ""

for cat_label, base_url, max_pages in CATEGORIES:
    if len(raw_dishes) >= TARGET_COUNT:
        break

    for page in range(1, max_pages + 1):
        if len(raw_dishes) >= TARGET_COUNT:
            break

        url = base_url if page == 1 else f"{base_url}page/{page}/"
        print(f"[{cat_label}] Đang cào trang {page}: {url}")

        html = scrape_raw_html(url)
        if not html:
            break

        soup = BeautifulSoup(html, "html.parser")
        if page == 1 and len(raw_dishes) == 0:
            title_tag = soup.title.get_text(strip=True) if soup.title else "Không có tiêu đề"
            print(f"   -> Tiêu đề trang tải về: {title_tag}")

        # Gom tất cả thẻ <a> theo URL món ăn để bắt cặp chính xác Tên món + Ảnh
        by_url = {}
        for a in soup.find_all("a", href=True):
            norm_url = normalize_recipe_url(a["href"])
            if not norm_url or norm_url in seen_urls:
                continue

            entry = by_url.setdefault(norm_url, {"name": "", "image": "", "desc": ""})

            text = a.get_text(" ", strip=True)
            if text and len(text) > len(entry["name"]) and len(text) <= 150:
                if text.lower() not in {"read more", "view recipe", "continue reading", "get the recipe"}:
                    entry["name"] = text

            img_el = a.find("img")
            if img_el:
                img_url = extract_img_url(img_el)
                if img_url and not entry["image"]:
                    entry["image"] = img_url
                alt_text = (img_el.get("alt") or "").strip()
                if alt_text and not entry["name"]:
                    entry["name"] = alt_text

        added = 0
        for post_url, info in by_url.items():
            if not info["name"] or not info["image"]:
                continue
            seen_urls.add(post_url)
            raw_dishes.append({
                "name": info["name"],
                "description": info["desc"],
                "image": info["image"],
                "category": cat_label,
                "post_url": post_url
            })
            added += 1
            if len(raw_dishes) >= TARGET_COUNT:
                break

        print(f"   -> Lấy thêm {added} món | Tổng: {len(raw_dishes)}/{TARGET_COUNT}")
        if added == 0:
            break
        time.sleep(3.2)

with open("raw_woksoflife.json", "w", encoding="utf-8") as f:
    json.dump(raw_dishes, f, ensure_ascii=False, indent=2)

print(f"\nHOÀN TẤT BƯỚC CÀO! Đã tạo file raw_woksoflife.json ({len(raw_dishes)} món)")