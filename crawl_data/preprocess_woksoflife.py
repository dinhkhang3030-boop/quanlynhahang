import json
import re
import random
import time
import requests
from deep_translator import GoogleTranslator

with open("raw_woksoflife.json", "r", encoding="utf-8") as f:
    raw_items = json.load(f)

translator = GoogleTranslator(source="auto", target="vi")

SKIP_PATTERNS = [
    r"^\d+\s+",
    r"\bhow to\b",
    r"\bguide\b",
    r"\bingredients?\b",
    r"\bpantry\b",
    r"\bmenu\b",
    r"\broundup\b",
]

def map_category_name(name: str, category: str) -> str:
    n = name.lower()

    # 1. Nước Uống (khớp đúng tên danh mục trên web)
    drink_keywords = [
        "tea", "boba", "bubble", "drink", "juice", "smoothie", "lemonade",
        "latte", "coffee", "soda", "cocktail", "punch", "soy milk", "milkshake",
        "cider", "tonic", "beverage", "slush", "trà", "nước ép", "sinh tố"
    ]
    if any(k in n for k in drink_keywords) or category == "Nước Uống":
        return "Nước Uống"

    # 2. Tráng Miệng (tách các món ngọt như Egg Tarts, Fried Milk, Milk Pudding)
    dessert_keywords = [
        "tart", "pudding", "cake", "cookie", "dessert", "sweet", "fried milk",
        "custard", "mooncake", "tangyuan", "mochi", "ice cream", "jelly",
        "pastry", "pie", "waffle", "sago", "pineapple bun", "red bean",
        "sesame ball", "egg roll cookie", "donut", "doughnut", "brownie",
        "muffin", "bread", "bun", "bánh ngọt", "chè", "kem"
    ]
    savory_bun_keywords = [
        "pork", "beef", "chicken", "char siu", "bbq", "meat",
        "scallion", "chive", "veggie", "vegetable"
    ]
    if any(k in n for k in dessert_keywords) and not (
        any(b in n for b in ["bun", "bread"]) and any(s in n for s in savory_bun_keywords)
    ):
        return "Tráng Miệng"
    if category == "Tráng Miệng":
        return "Tráng Miệng"

    # 3. Khai vị (dimsum mặn, chả giò, há cảo, bánh xếp, ăn nhẹ)
    appetizer_keywords = [
        "spring roll", "egg roll", "dumpling", "wonton", "dim sum", "dimsum",
        "siu mai", "har gow", "gyoza", "potsticker", "bao", "pancake", "puff",
        "salad", "skewer", "wing", "appetizer", "fritter", "turnip cake",
        "sticky rice wrap", "lo mai gai", "chicken feet", "crispy"
    ]
    if any(k in n for k in appetizer_keywords) or category == "Khai vị":
        return "Khai vị"

    # 4. Còn lại là Đồ ăn (món chính, cơm, mì, canh, súp, rau)
    return "Đồ ăn"

PRICE_RANGES = {
    "Khai vị": (55000, 125000),
    "Đồ ăn": (115000, 380000),
    "Tráng Miệng": (35000, 85000),
    "Nước Uống": (30000, 65000),
}

def is_non_dish(title: str) -> bool:
    return any(re.search(pat, title.lower().strip()) for pat in SKIP_PATTERNS)

def translate_vi(text: str) -> str:
    if not text:
        return ""
    clean_text = text[:400].strip()

    # Ưu tiên gọi API Google Translate trực tiếp (nhanh & ổn định hơn)
    try:
        resp = requests.get(
            "https://translate.googleapis.com/translate_a/single",
            params={
                "client": "gtx",
                "sl": "auto",
                "tl": "vi",
                "dt": "t",
                "q": clean_text,
            },
            timeout=10,
        )
        if resp.status_code == 200:
            data = resp.json()
            translated = "".join(part[0] for part in data[0] if part[0])
            if translated:
                return translated.strip()
    except Exception:
        pass

    # Dự phòng bằng deep_translator
    try:
        res = translator.translate(clean_text)
        return res.strip() if res else clean_text
    except Exception:
        return clean_text

clean_products = []
seen_names = set()
counts = {"Khai vị": 0, "Đồ ăn": 0, "Tráng Miệng": 0, "Nước Uống": 0}

for idx, item in enumerate(raw_items, start=1):
    en_name = (item.get("name") or "").strip()
    image = (item.get("image") or "").strip()
    en_desc = (item.get("description") or "").strip()

    if not en_name or not image.startswith("http") or len(image) > 255:
        continue
    if is_non_dish(en_name) or en_name.lower() in seen_names:
        continue
    seen_names.add(en_name.lower())

    cat_name = map_category_name(en_name, item.get("category", ""))
    vi_name = translate_vi(en_name)[:255]
    short_desc = f"Món {vi_name} chuẩn vị ẩm thực Trung Hoa truyền thống."
    full_desc = (
        translate_vi(en_desc)
        if en_desc
        else f"{short_desc} Chế biến từ nguyên liệu tươi ngon tại Nhà hàng Tam Thanh."
    )

    low, high = PRICE_RANGES[cat_name]
    price = float(random.randrange(low, high + 1, 5000))
    import_price = float(round((price * 0.45) / 1000) * 1000)
    stock = random.randint(25, 100)

    clean_products.append({
        "name": vi_name,
        "sku": f"TH-{1000 + len(clean_products) + 1}",
        "category": cat_name,
        "brand": "Nhà hàng Tam Thanh",
        "price": price,
        "import_price": import_price,
        "stock": stock,
        "stock_status": "in_stock",
        "short_description": short_desc,
        "description": full_desc,
        "is_visible": True,
        "primary_image": image,
    })
    counts[cat_name] += 1

    if idx % 20 == 0:
        print(f"Đã xử lý {idx}/{len(raw_items)} món (Hợp lệ: {len(clean_products)} | Ví dụ: {vi_name})...")
    time.sleep(0.05)

with open("products_woksoflife.json", "w", encoding="utf-8") as f:
    json.dump(clean_products, f, ensure_ascii=False, indent=2)

print(f"\nXUẤT FILE THÀNH CÔNG! {len(clean_products)} món -> products_woksoflife.json")
print("Phân bổ danh mục:", counts)