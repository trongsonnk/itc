#!/usr/bin/env sh
# Cài đặt tự động WordPress + WooCommerce cho nscgvn.com bằng WP-CLI.
# Chạy:  docker compose run --rm wpcli sh /scripts/setup.sh
# Hoặc trên hosting có WP-CLI:  sh scripts/setup.sh  (trong thư mục WordPress)
# Script chạy lại nhiều lần vẫn an toàn (idempotent).
set -eu

SITE_URL="${SITE_URL:-http://localhost:8080}"
SITE_TITLE="${SITE_TITLE:-Nhà Sách Công Giáo Việt Nam}"
ADMIN_USER="${ADMIN_USER:-admin}"
ADMIN_PASSWORD="${ADMIN_PASSWORD:-admin_doi_ngay}"
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@nscgvn.com}"

echo "==> Chờ cơ sở dữ liệu..."
i=0
until wp db check >/dev/null 2>&1; do
  i=$((i+1)); [ "$i" -gt 30 ] && { echo "Không kết nối được DB"; exit 1; }
  sleep 2
done

if ! wp core is-installed >/dev/null 2>&1; then
  echo "==> Cài WordPress"
  wp core install --url="$SITE_URL" --title="$SITE_TITLE" \
    --admin_user="$ADMIN_USER" --admin_password="$ADMIN_PASSWORD" \
    --admin_email="$ADMIN_EMAIL" --skip-email
fi

echo "==> Ngôn ngữ, múi giờ, định dạng"
wp language core install vi --activate || true
wp option update timezone_string "Asia/Ho_Chi_Minh"
wp option update date_format "d/m/Y"
wp option update time_format "H:i"
wp option update blogdescription "Sách Công Giáo – Kinh Thánh – Ảnh tượng – Vật phẩm đạo đức"
wp rewrite structure '/%postname%/' --hard

echo "==> Plugin"
wp plugin install woocommerce --activate
wp language plugin install woocommerce vi || true
wp plugin delete hello akismet >/dev/null 2>&1 || true

echo "==> Theme"
wp theme activate nscgvn

echo "==> Cấu hình WooCommerce (VND, Việt Nam)"
wp option update woocommerce_default_country "VN"
wp option update woocommerce_currency "VND"
wp option update woocommerce_currency_pos "right_space"
wp option update woocommerce_price_thousand_sep "."
wp option update woocommerce_price_decimal_sep ","
wp option update woocommerce_price_num_decimals "0"
wp option update woocommerce_weight_unit "g"
wp option update woocommerce_dimension_unit "cm"
wp option update woocommerce_calc_taxes "no"
wp option update woocommerce_enable_guest_checkout "yes"
wp option update woocommerce_coming_soon "no" || true
wp option update woocommerce_onboarding_profile '{"skipped":true}' --format=json || true

# Thanh toán: COD + chuyển khoản ngân hàng
wp option update woocommerce_cod_settings '{"enabled":"yes","title":"Thanh toán khi nhận hàng (COD)","description":"Quý khách thanh toán tiền mặt khi nhận sách.","instructions":"Nhà sách sẽ gọi điện xác nhận đơn hàng."}' --format=json
wp option update woocommerce_bacs_settings '{"enabled":"yes","title":"Chuyển khoản ngân hàng","description":"Vui lòng chuyển khoản theo thông tin bên dưới, ghi mã đơn hàng ở phần nội dung.","instructions":"Đơn hàng sẽ được giao sau khi nhà sách nhận được chuyển khoản."}' --format=json

# Vùng giao hàng Việt Nam: phí cố định 30.000₫ + miễn phí từ 500.000₫
wp eval '
$exists = false;
foreach ( WC_Shipping_Zones::get_zones() as $z ) { if ( "Việt Nam" === $z["zone_name"] ) { $exists = true; } }
if ( ! $exists ) {
  $zone = new WC_Shipping_Zone();
  $zone->set_zone_name( "Việt Nam" );
  $zone->add_location( "VN", "country" );
  $zone->save();
  $flat = $zone->add_shipping_method( "flat_rate" );
  update_option( "woocommerce_flat_rate_{$flat}_settings", array( "title" => "Phí giao hàng", "tax_status" => "none", "cost" => "30000" ) );
  $free = $zone->add_shipping_method( "free_shipping" );
  update_option( "woocommerce_free_shipping_{$free}_settings", array( "title" => "Miễn phí giao hàng (đơn từ 500.000₫)", "requires" => "min_amount", "min_amount" => "500000" ) );
  echo "Đã tạo vùng giao hàng Việt Nam\n";
}
'

echo "==> Danh mục sản phẩm"
create_cat() { # slug name [parent_slug]
  if ! wp term get product_cat "$1" --by=slug >/dev/null 2>&1; then
    if [ -n "${3:-}" ]; then
      PID=$(wp term get product_cat "$3" --by=slug --field=term_id)
      wp term create product_cat "$2" --slug="$1" --parent="$PID" >/dev/null
    else
      wp term create product_cat "$2" --slug="$1" >/dev/null
    fi
  fi
}
create_cat kinh-thanh        "Kinh Thánh"
create_cat cuu-uoc           "Cựu Ước" kinh-thanh
create_cat tan-uoc           "Tân Ước" kinh-thanh
create_cat giao-ly           "Giáo lý – Giáo luật"
create_cat phung-vu          "Phụng vụ – Sách lễ – Kinh nguyện"
create_cat linh-dao          "Linh đạo – Suy niệm"
create_cat hanh-cac-thanh    "Hạnh các Thánh"
create_cat than-hoc          "Thần học – Triết học"
create_cat gia-dinh          "Hôn nhân – Gia đình"
create_cat thieu-nhi         "Sách thiếu nhi"
create_cat anh-tuong         "Ảnh – Tượng"
create_cat vat-pham          "Vật phẩm đạo đức"
create_cat chuoi-man-coi     "Chuỗi Mân Côi" vat-pham
create_cat thanh-gia         "Thánh giá" vat-pham
create_cat qua-tang          "Quà tặng Bí tích"

# Đổi tên danh mục mặc định
UNCAT=$(wp option get default_product_cat 2>/dev/null || echo "")
[ -n "$UNCAT" ] && wp term update product_cat "$UNCAT" --name="Khác" --slug="khac" >/dev/null 2>&1 || true

echo "==> Chuyên mục tin tức"
for pair in "loi-chua-moi-ngay:Lời Chúa mỗi ngày" "sach-moi:Sách mới" "su-kien:Sự kiện" "goc-suy-niem:Góc suy niệm"; do
  slug=${pair%%:*}; name=${pair#*:}
  wp term get category "$slug" --by=slug >/dev/null 2>&1 || wp term create category "$name" --slug="$slug" >/dev/null
done

echo "==> Trang"
page_id() { wp post list --post_type=page --name="$1" --field=ID --posts_per_page=1; }
ensure_page() { # slug title content
  ID=$(page_id "$1")
  if [ -z "$ID" ]; then
    ID=$(wp post create --post_type=page --post_status=publish --post_name="$1" --post_title="$2" --post_content="$3" --porcelain)
  fi
  echo "$ID"
}
HOME_ID=$(ensure_page trang-chu "Trang chủ" "")
NEWS_ID=$(ensure_page tin-tuc "Tin tức" "")
ABOUT_ID=$(ensure_page gioi-thieu "Giới thiệu" "<!-- wp:paragraph --><p>Nhà Sách Công Giáo Việt Nam chuyên phát hành Kinh Thánh, sách Giáo lý, Phụng vụ, Linh đạo, sách thiếu nhi cùng ảnh tượng và vật phẩm đạo đức, phục vụ cộng đoàn Dân Chúa trên khắp Việt Nam.</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><em>(Nội dung giới thiệu sẽ được cập nhật.)</em></p><!-- /wp:paragraph -->")
CONTACT_ID=$(ensure_page lien-he "Liên hệ" "")
POLICY_ID=$(ensure_page chinh-sach-giao-hang "Chính sách giao hàng & đổi trả" "<!-- wp:paragraph --><p>Giao hàng toàn quốc. Phí giao hàng 30.000₫, miễn phí cho đơn từ 500.000₫. Đổi trả trong 7 ngày nếu sách lỗi in ấn hoặc hư hỏng do vận chuyển.</p><!-- /wp:paragraph -->")
wp post update "$CONTACT_ID" --page_template="page-lien-he.php" >/dev/null

wp option update show_on_front page
wp option update page_on_front "$HOME_ID"
wp option update page_for_posts "$NEWS_ID"

# Trang WooCommerce (giỏ hàng, thanh toán, tài khoản, cửa hàng)
wp eval "WC_Install::create_pages();"
SHOP_ID=$(wp option get woocommerce_shop_page_id)
CART_ID=$(wp option get woocommerce_cart_page_id)
wp post update "$SHOP_ID" --post_title="Cửa hàng" --post_name="cua-hang" >/dev/null 2>&1 || true
wp post update "$CART_ID" --post_title="Giỏ hàng" --post_name="gio-hang" >/dev/null 2>&1 || true
wp post update "$(wp option get woocommerce_checkout_page_id)" --post_title="Thanh toán" --post_name="thanh-toan" >/dev/null 2>&1 || true
wp post update "$(wp option get woocommerce_myaccount_page_id)" --post_title="Tài khoản" --post_name="tai-khoan" >/dev/null 2>&1 || true

echo "==> Menu"
if ! wp menu list --format=csv --fields=name | grep -q "^Menu chính$"; then
  wp menu create "Menu chính" >/dev/null
  wp menu item add-post "Menu chính" "$HOME_ID" --title="Trang chủ" >/dev/null
  SHOP_ITEM=$(wp menu item add-post "Menu chính" "$SHOP_ID" --title="Sách & Vật phẩm" --porcelain)
  for slug in kinh-thanh giao-ly phung-vu linh-dao thieu-nhi anh-tuong vat-pham; do
    TID=$(wp term get product_cat "$slug" --by=slug --field=term_id)
    wp menu item add-term "Menu chính" product_cat "$TID" --parent-id="$SHOP_ITEM" >/dev/null
  done
  wp menu item add-post "Menu chính" "$NEWS_ID" --title="Tin tức" >/dev/null
  wp menu item add-post "Menu chính" "$ABOUT_ID" --title="Giới thiệu" >/dev/null
  wp menu item add-post "Menu chính" "$CONTACT_ID" --title="Liên hệ" >/dev/null
fi
wp menu location assign "Menu chính" primary

if ! wp menu list --format=csv --fields=name | grep -q "^Menu chân trang$"; then
  wp menu create "Menu chân trang" >/dev/null
  wp menu item add-post "Menu chân trang" "$ABOUT_ID" >/dev/null
  wp menu item add-post "Menu chân trang" "$POLICY_ID" >/dev/null
  wp menu item add-post "Menu chân trang" "$CONTACT_ID" >/dev/null
fi
wp menu location assign "Menu chân trang" footer

echo "==> Nhập sản phẩm (nếu có /data/products.csv)"
SCRIPT_DIR=$(cd "$(dirname "$0")" && pwd)
DATA_DIR="${DATA_DIR:-/data}"
if [ -f "$DATA_DIR/products.csv" ]; then
  wp eval-file "$SCRIPT_DIR/import-products.php" "$DATA_DIR/products.csv"
fi

wp rewrite flush --hard
wp cache flush >/dev/null 2>&1 || true

echo ""
echo "Hoàn tất! Mở $SITE_URL  — Quản trị: $SITE_URL/wp-admin (user: $ADMIN_USER)"
echo "Cập nhật SĐT, Zalo, địa chỉ, bản đồ tại: Giao diện > Tùy biến > Thông tin nhà sách"
