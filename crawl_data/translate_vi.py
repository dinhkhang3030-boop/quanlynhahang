import json
import re
import time
import requests

INPUT_FILE = "products_woksoflife.json"
OUTPUT_FILE = "products_woksoflife_vi.json"
BATCH_SIZE = 20

HEADERS = {
    "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36"
}

def clean_title(name: str) -> str:
    # Bỏ chữ Hán trong ngoặc đơn như (咸水角) để dịch mượt hơn
    cleaned = re.sub(r"\s*\([^)]*[\u4e00-\u9fff][^)]*\)", "", name)
    return re.sub(r"\s+", " ", cleaned).strip()

def translate_google(text: str) -> str:
    resp = requests.post(
        "https://translate.googleapis.com/translate_a/single",
        params={"client": "gtx", "sl": "en", "tl": "vi", "dt": "t"},
        data={"q": text},
        headers=HEADERS,
        timeout=15,
    )
    resp.raise_for_status()
    data = resp.json()
    return "".join(part[0] for part in data[0] if part[0]).strip()

def translate_batch(names: list[str]) -> list[str]:
    joined = "\n".join(names)
    try:
        translated = translate_google(joined)
        lines = [line.strip() for line in translated.split("\n") if line.strip()]
        if len(lines) == len(names):
            return lines
    except Exception as e:
        print(f"  [Cảnh báo batch] {e} -> Chuyển sang dịch lẻ...")

    # Dự phòng: dịch từng món nếu lệch số dòng
    results = []
    for name in names:
        try:
            results.append(translate_google(name))
        except Exception as e:
            print(f"  [Lỗi dịch '{name}']: {e}")
            results.append(name)
        time.sleep(0.3)
    return results

with open(INPUT_FILE, "r", encoding="utf-8") as f:
    products = json.load(f)

print(f"Bắt đầu dịch {len(products)} món sang tiếng Việt...")

for start in range(0, len(products), BATCH_SIZE):
    batch = products[start:start + BATCH_SIZE]
    raw_names = [clean_title(item["name"]) for item in batch]
    vi_names = translate_batch(raw_names)

    for item, vi_name in zip(batch, vi_names):
        vi_name = vi_name[:255]
        item["name"] = vi_name
        item["short_description"] = f"Món {vi_name} chuẩn vị ẩm thực Trung Hoa truyền thống."
        item["description"] = (
            f"Món {vi_name} chuẩn vị ẩm thực Trung Hoa truyền thống. "
            "Chế biến từ nguyên liệu tươi ngon tại Nhà hàng Tam Thanh."
        )

    done = min(start + BATCH_SIZE, len(products))
    print(f"Đã dịch {done}/{len(products)} món | Ví dụ: {raw_names[0]} -> {vi_names[0]}")
    time.sleep(1.0)

with open(OUTPUT_FILE, "w", encoding="utf-8") as f:
    json.dump(products, f, ensure_ascii=False, indent=2)

print(f"\nHOÀN TẤT! Đã tạo file: {OUTPUT_FILE}")