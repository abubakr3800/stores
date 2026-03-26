<?php
// ============================================================
//  config/lang.php
//  Simple translation system
//  Usage: __('dashboard') returns translated string
//  Switch language by setting LANG constant before including
// ============================================================

// Set in config/app.php or per-user preference in session
define('LANG', $_SESSION['lang'] ?? 'en');

const TRANSLATIONS = [

    // ── Navigation ───────────────────────────────────────────
    'dashboard'    => ['en' => 'Dashboard',      'ar' => 'الرئيسية'],
    'inventory'    => ['en' => 'Inventory',       'ar' => 'المخزون'],
    'pos'          => ['en' => 'Point of Sale',   'ar' => 'نقطة البيع'],
    'sales'        => ['en' => 'Sales',           'ar' => 'المبيعات'],
    'purchases'    => ['en' => 'Purchases',       'ar' => 'المشتريات'],
    'customers'    => ['en' => 'Customers',       'ar' => 'العملاء'],
    'expenses'     => ['en' => 'Expenses',        'ar' => 'المصروفات'],
    'reports'      => ['en' => 'Reports',         'ar' => 'التقارير'],
    'suppliers'    => ['en' => 'Suppliers',       'ar' => 'الموردون'],
    'settings'     => ['en' => 'Settings',        'ar' => 'الإعدادات'],
    'logout'       => ['en' => 'Logout',          'ar' => 'تسجيل الخروج'],
    'low_stock'    => ['en' => 'Low Stock',       'ar' => 'مخزون منخفض'],

    // ── Dashboard ────────────────────────────────────────────
    'monthly_revenue' => ['en' => 'Monthly Revenue',   'ar' => 'الإيرادات الشهرية'],
    'total_orders'    => ['en' => 'Total Orders',      'ar' => 'إجمالي الطلبات'],
    'products_stock'  => ['en' => 'Products in Stock', 'ar' => 'المنتجات في المخزن'],
    'active_customers'=> ['en' => 'Active Customers',  'ar' => 'العملاء النشطون'],
    'recent_sales'    => ['en' => 'Recent Sales',      'ar' => 'المبيعات الأخيرة'],
    'top_products'    => ['en' => 'Top Products',      'ar' => 'أفضل المنتجات'],
    'revenue_overview'=> ['en' => 'Revenue Overview',  'ar' => 'نظرة عامة على الإيرادات'],
    'by_category'     => ['en' => 'By Category',       'ar' => 'حسب الفئة'],

    // ── Common actions ───────────────────────────────────────
    'add'          => ['en' => 'Add',            'ar' => 'إضافة'],
    'edit'         => ['en' => 'Edit',           'ar' => 'تعديل'],
    'delete'       => ['en' => 'Delete',         'ar' => 'حذف'],
    'save'         => ['en' => 'Save',           'ar' => 'حفظ'],
    'cancel'       => ['en' => 'Cancel',         'ar' => 'إلغاء'],
    'search'       => ['en' => 'Search',         'ar' => 'بحث'],
    'export'       => ['en' => 'Export',         'ar' => 'تصدير'],
    'print'        => ['en' => 'Print',          'ar' => 'طباعة'],
    'view_all'     => ['en' => 'View all',       'ar' => 'عرض الكل'],
    'save_changes' => ['en' => 'Save Changes',   'ar' => 'حفظ التغييرات'],
    'close'        => ['en' => 'Close',          'ar' => 'إغلاق'],
    'actions'      => ['en' => 'Actions',        'ar' => 'الإجراءات'],
    'status'       => ['en' => 'Status',         'ar' => 'الحالة'],
    'date'         => ['en' => 'Date',           'ar' => 'التاريخ'],
    'notes'        => ['en' => 'Notes',          'ar' => 'ملاحظات'],
    'total'        => ['en' => 'Total',          'ar' => 'الإجمالي'],
    'subtotal'     => ['en' => 'Subtotal',       'ar' => 'المجموع الجزئي'],
    'discount'     => ['en' => 'Discount',       'ar' => 'الخصم'],
    'tax'          => ['en' => 'Tax',            'ar' => 'الضريبة'],

    // ── Products ─────────────────────────────────────────────
    'add_product'     => ['en' => 'Add Product',      'ar' => 'إضافة منتج'],
    'product_name'    => ['en' => 'Product Name',     'ar' => 'اسم المنتج'],
    'sku'             => ['en' => 'SKU',               'ar' => 'رمز المنتج'],
    'barcode'         => ['en' => 'Barcode',           'ar' => 'الباركود'],
    'category'        => ['en' => 'Category',          'ar' => 'الفئة'],
    'supplier'        => ['en' => 'Supplier',          'ar' => 'المورد'],
    'unit'            => ['en' => 'Unit',              'ar' => 'الوحدة'],
    'purchase_price'  => ['en' => 'Purchase Price',   'ar' => 'سعر الشراء'],
    'selling_price'   => ['en' => 'Selling Price',    'ar' => 'سعر البيع'],
    'stock_qty'       => ['en' => 'Stock Quantity',   'ar' => 'كمية المخزون'],
    'low_stock_alert' => ['en' => 'Low Stock Alert',  'ar' => 'تنبيه المخزون المنخفض'],
    'description'     => ['en' => 'Description',      'ar' => 'الوصف'],
    'in_stock'        => ['en' => 'In Stock',         'ar' => 'متوفر'],
    'out_of_stock'    => ['en' => 'Out of Stock',     'ar' => 'غير متوفر'],
    'all_categories'  => ['en' => 'All Categories',   'ar' => 'جميع الفئات'],
    'all_status'      => ['en' => 'All Status',       'ar' => 'جميع الحالات'],

    // ── POS ──────────────────────────────────────────────────
    'current_order'   => ['en' => 'Current Order',    'ar' => 'الطلب الحالي'],
    'walk_in'         => ['en' => 'Walk-in',          'ar' => 'عميل عابر'],
    'cart_empty'      => ['en' => 'Cart is empty',    'ar' => 'السلة فارغة'],
    'complete_sale'   => ['en' => 'Complete Sale',    'ar' => 'إتمام البيع'],
    'cash'            => ['en' => 'Cash',             'ar' => 'نقدي'],
    'card'            => ['en' => 'Card',             'ar' => 'بطاقة'],
    'transfer'        => ['en' => 'Transfer',         'ar' => 'تحويل'],
    'change_due'      => ['en' => 'Change Due',       'ar' => 'المبلغ المرتجع'],

    // ── Sales ────────────────────────────────────────────────
    'invoice'         => ['en' => 'Invoice',          'ar' => 'فاتورة'],
    'invoice_number'  => ['en' => 'Invoice #',        'ar' => 'رقم الفاتورة'],
    'customer'        => ['en' => 'Customer',         'ar' => 'العميل'],
    'payment'         => ['en' => 'Payment',          'ar' => 'الدفع'],
    'new_sale'        => ['en' => 'New Sale',         'ar' => 'بيع جديد'],
    'today'           => ['en' => 'Today',            'ar' => 'اليوم'],
    'this_week'       => ['en' => 'This Week',        'ar' => 'هذا الأسبوع'],
    'this_month'      => ['en' => 'This Month',       'ar' => 'هذا الشهر'],
    'invoices'        => ['en' => 'Invoices',         'ar' => 'الفواتير'],
    'all_invoices'    => ['en' => 'All Invoices',     'ar' => 'جميع الفواتير'],
    'completed'       => ['en' => 'Completed',        'ar' => 'مكتمل'],
    'refunded'        => ['en' => 'Refunded',         'ar' => 'مسترجع'],
    'void'            => ['en' => 'Void',             'ar' => 'ملغي'],

    // ── Customers ────────────────────────────────────────────
    'add_customer'    => ['en' => 'Add Customer',     'ar' => 'إضافة عميل'],
    'full_name'       => ['en' => 'Full Name',        'ar' => 'الاسم الكامل'],
    'phone'           => ['en' => 'Phone',            'ar' => 'الهاتف'],
    'email'           => ['en' => 'Email',            'ar' => 'البريد الإلكتروني'],
    'address'         => ['en' => 'Address',          'ar' => 'العنوان'],
    'balance'         => ['en' => 'Balance',          'ar' => 'الرصيد'],
    'active'          => ['en' => 'Active',           'ar' => 'نشط'],
    'inactive'        => ['en' => 'Inactive',         'ar' => 'غير نشط'],
    'deactivate'      => ['en' => 'Deactivate',       'ar' => 'إيقاف'],
    'activate'        => ['en' => 'Activate',         'ar' => 'تفعيل'],
    'purchase_history'=> ['en' => 'Purchase History', 'ar' => 'سجل المشتريات'],

    // ── Expenses ─────────────────────────────────────────────
    'add_expense'     => ['en' => 'Add Expense',      'ar' => 'إضافة مصروف'],
    'title'           => ['en' => 'Title',            'ar' => 'العنوان'],
    'amount'          => ['en' => 'Amount',           'ar' => 'المبلغ'],
    'rent'            => ['en' => 'Rent',             'ar' => 'إيجار'],
    'utilities'       => ['en' => 'Utilities',        'ar' => 'مرافق'],
    'salaries'        => ['en' => 'Salaries',         'ar' => 'رواتب'],
    'transport'       => ['en' => 'Transport',        'ar' => 'نقل'],
    'other'           => ['en' => 'Other',            'ar' => 'أخرى'],

    // ── Suppliers ────────────────────────────────────────────
    'add_supplier'    => ['en' => 'Add Supplier',     'ar' => 'إضافة مورد'],
    'company_name'    => ['en' => 'Company Name',     'ar' => 'اسم الشركة'],
    'contact_name'    => ['en' => 'Contact Name',     'ar' => 'اسم جهة الاتصال'],
    'city'            => ['en' => 'City',             'ar' => 'المدينة'],

    // ── Purchases ────────────────────────────────────────────
    'new_po'          => ['en' => 'New Purchase Order','ar' => 'أمر شراء جديد'],
    'po_number'       => ['en' => 'PO Number',        'ar' => 'رقم أمر الشراء'],
    'expected_date'   => ['en' => 'Expected Date',    'ar' => 'التاريخ المتوقع'],
    'draft'           => ['en' => 'Draft',            'ar' => 'مسودة'],
    'ordered'         => ['en' => 'Ordered',          'ar' => 'مطلوب'],
    'received'        => ['en' => 'Received',         'ar' => 'مستلم'],

    // ── Reports ──────────────────────────────────────────────
    'analytics'       => ['en' => 'Analytics & Reports', 'ar' => 'التحليلات والتقارير'],
    'revenue_expenses'=> ['en' => 'Revenue vs Expenses',  'ar' => 'الإيرادات مقابل المصروفات'],
    'payment_methods' => ['en' => 'Payment Methods',      'ar' => 'طرق الدفع'],
    'monthly_profit'  => ['en' => 'Monthly Profit',       'ar' => 'الربح الشهري'],
    'last_30_days'    => ['en' => 'Last 30 days',         'ar' => 'آخر 30 يوم'],
    'last_90_days'    => ['en' => 'Last 90 days',         'ar' => 'آخر 90 يوم'],
    'this_year'       => ['en' => 'This year',            'ar' => 'هذا العام'],

    // ── Settings ─────────────────────────────────────────────
    'store_info'      => ['en' => 'Store Information',  'ar' => 'معلومات المتجر'],
    'store_name'      => ['en' => 'Store Name',         'ar' => 'اسم المتجر'],
    'store_phone'     => ['en' => 'Phone',              'ar' => 'الهاتف'],
    'store_email'     => ['en' => 'Email',              'ar' => 'البريد الإلكتروني'],
    'store_address'   => ['en' => 'Address',            'ar' => 'العنوان'],
    'currency'        => ['en' => 'Currency Symbol',    'ar' => 'رمز العملة'],
    'tax_rate'        => ['en' => 'Default Tax Rate',   'ar' => 'معدل الضريبة الافتراضي'],
    'invoice_prefix'  => ['en' => 'Invoice Prefix',    'ar' => 'بادئة الفاتورة'],
    'receipt_footer'  => ['en' => 'Receipt Footer',    'ar' => 'تذييل الإيصال'],
    'theme'           => ['en' => 'Theme',              'ar' => 'المظهر'],
    'dark_mode'       => ['en' => 'Dark Mode',         'ar' => 'الوضع الداكن'],
    'light_mode'      => ['en' => 'Light Mode',        'ar' => 'الوضع الفاتح'],

    // ── Login ────────────────────────────────────────────────
    'welcome_back'    => ['en' => 'Welcome back',       'ar' => 'مرحباً بعودتك'],
    'sign_in'         => ['en' => 'Sign In',            'ar' => 'تسجيل الدخول'],
    'email_address'   => ['en' => 'Email address',      'ar' => 'البريد الإلكتروني'],
    'password'        => ['en' => 'Password',           'ar' => 'كلمة المرور'],
    'remember_me'     => ['en' => 'Remember me',        'ar' => 'تذكرني'],
];

// ── Translation helper ───────────────────────────────────────
function __(string $key, string $fallback = ''): string {
    $lang = LANG;
    if (isset(TRANSLATIONS[$key][$lang])) {
        return TRANSLATIONS[$key][$lang];
    }
    // Fallback to English
    if (isset(TRANSLATIONS[$key]['en'])) {
        return TRANSLATIONS[$key]['en'];
    }
    return $fallback ?: $key;
}

// ── RTL check ────────────────────────────────────────────────
function isRTL(): bool {
    return LANG === 'ar';
}

function htmlDir(): string {
    return isRTL() ? 'rtl' : 'ltr';
}

function htmlLang(): string {
    return LANG;
}

// ── Language switcher (call from settings or URL) ────────────
function setLanguage(string $lang): void {
    if (in_array($lang, ['en', 'ar'])) {
        $_SESSION['lang'] = $lang;
    }
}