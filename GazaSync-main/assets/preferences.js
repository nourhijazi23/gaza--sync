(function () {
  if (document.getElementById("gsPreferences")) return;

  const languageKey = "gazaSyncLanguage";
  const themeKey = "gazaSyncTheme";
  let language = localStorage.getItem(languageKey) || "ar";
  let theme = localStorage.getItem(themeKey) || "light";

  const dictionary = {
    "تسجيل الدخول":"Sign In","تسجيل مستفيد جديد":"Register as Beneficiary","العودة للرئيسية":"Back to Home",
    "رقم الهوية / اسم الحساب":"National ID / Account Name","كلمة المرور":"Password",
    "أدخل رقم الهوية أو اسم الحساب":"Enter national ID or account name","أدخل كلمة المرور":"Enter password",
    "لوحة تحكم المورد":"Supplier Dashboard","لوحة تحكم المشرف":"Supervisor Dashboard","لوحة تحكم المستفيد":"Beneficiary Dashboard",
    "مورد معتمد":"Verified Supplier","مشرف معتمد":"Verified Supervisor","مستفيد مسجل":"Registered Beneficiary",
    "أهلاً وسهلاً يا":"Welcome,","خروج":"Logout","بياناتي الشخصية":"My Profile","ملف العائلة":"Family File",
    "لوحة التحكم الشاملة":"Complete Dashboard","إدارة الطلبات":"Request Management","إدارة المستخدمين":"User Management",
    "مركز التنبيهات الذكي":"Smart Alerts Center","نسبة الحياة العامة":"Overall Life Index","إجمالي الشحنات":"Total Shipments",
    "الطلبات المعلقة":"Pending Requests","الموردون النشطون":"Active Suppliers","المستفيدون":"Beneficiaries","مناطق الخطر":"Danger Zones",
    "مقارنة الموارد بين المناطق":"Resource Comparison by Region","نسبة الحياة عبر الزمن":"Life Index Over Time",
    "نظرة شاملة على المناطق":"Region Overview","توزيع الموارد في غزة":"Resource Distribution in Gaza",
    "ملخص توزيع الموارد حسب المنطقة":"Regional Resource Summary","المنطقة":"Region","إجمالي الكمية":"Total Quantity",
    "عدد الشحنات":"Shipment Count","الحالة":"Status","الكل":"All","معلقة":"Pending","موافقة":"Approved","مرفوضة":"Rejected",
    "قبول":"Approve","رفض":"Reject","عرض":"View","تحديث":"Update","إضافة طلب يدوي":"Add Manual Request",
    "حفظ الطلب":"Save Request","إغلاق":"Close","المورد":"Supplier","نوع الشحنة":"Shipment Type","الكمية":"Quantity",
    "التاريخ":"Date","إجراءات":"Actions","المستخدم":"User","الدور":"Role","الشحنات":"Shipments","تاريخ الإنشاء":"Created At",
    "إضافة مورد جديد":"Add Supplier","اسم حساب المورد":"Supplier Account Name","حفظ حساب المورد":"Save Supplier",
    "إضافة شحنة جديدة":"Add New Shipment","التقارير والإحصائيات":"Reports and Statistics","إدارة البيانات":"Data Management",
    "شحناتي الأخيرة":"My Recent Shipments","الصنف":"Item","نوع الصنف":"Item Type","المنطقة الموجه لها":"Destination Region",
    "تاريخ الصلاحية":"Expiry Date","حفظ الشحنة":"Save Shipment","إلغاء":"Cancel","تصدير تقرير":"Export Report",
    "قيد الانتظار":"Pending","تم الاستلام":"Received","آخر الشحنات":"Latest Shipments","البيانات المسجلة":"Registered Data",
    "رقم الهوية":"National ID","الهاتف":"Phone","الاسم":"Name","الاسم الكامل":"Full Name","النوع":"Type",
    "الجنس":"Gender","العمر":"Age","العائلة":"Family","تعديل":"Edit","حذف":"Delete","حفظ":"Save","التالي":"Next","السابق":"Previous",
    "الشكوى والدعم":"Complaints & Support","نموذج تقديم شكوى":"Submit a Complaint","تفاصيل الشكوى":"Complaint Details",
    "البريد الإلكتروني":"Email","إرسال الشكوى":"Submit Complaint","غير محددة":"Not specified","نشط":"Active","مجمد":"Frozen",
    "حرجة":"Critical","متوسطة":"Moderate","مستقرة":"Stable","قيد المراجعة":"Pending","معتمد":"Approved","مرفوض":"Rejected",
    "المميزات":"Features","الشحنات":"Shipments","المناطق":"Regions","جاهز للبدء؟":"Ready to Get Started?",
    "ادخل إلى المنصة":"Enter Platform","استكشف النظام":"Explore System","تسجيل مستفيد جديد":"Register Beneficiary"
  };

  const box = document.createElement("div");
  box.id = "gsPreferences";
  box.innerHTML =
    '<button type="button" id="gsLanguageToggle" title="Change language">EN</button>' +
    '<button type="button" id="gsThemeToggle" title="Night mode">☾</button>';
  document.body.appendChild(box);

  function applyTheme() {
    document.body.classList.toggle("gs-dark", theme === "dark");
    const button = document.getElementById("gsThemeToggle");
    button.textContent = theme === "dark" ? "☀" : "☾";
    button.title = theme === "dark" ? "Day mode" : "Night mode";
  }

  function originalText(element) {
    if (!element.__gsOriginalText) element.__gsOriginalText = element.textContent;
    return element.__gsOriginalText;
  }

  function translateText(text) {
    let result = text;
    Object.keys(dictionary).sort((a,b)=>b.length-a.length).forEach(ar=>{
      result = result.split(ar).join(dictionary[ar]);
    });
    return result;
  }

  function applyLanguage() {
    document.documentElement.lang = language;
    document.documentElement.dir = language === "ar" ? "rtl" : "ltr";

    document.querySelectorAll("body *").forEach(function (element) {
      if (element.children.length === 0 && element.textContent.trim()) {
        const original = originalText(element);
        element.textContent = language === "ar" ? original : translateText(original);
      }
      ["placeholder","title","aria-label"].forEach(function (attribute) {
        if (!element.hasAttribute(attribute)) return;
        if (!element.__gsOriginalAttributes) element.__gsOriginalAttributes = {};
        if (!element.__gsOriginalAttributes[attribute]) {
          element.__gsOriginalAttributes[attribute] = element.getAttribute(attribute);
        }
        const original = element.__gsOriginalAttributes[attribute];
        element.setAttribute(attribute, language === "ar" ? original : translateText(original));
      });
    });

    const button = document.getElementById("gsLanguageToggle");
    button.textContent = language === "ar" ? "EN" : "ع";
    button.title = language === "ar" ? "Switch to English" : "التغيير إلى العربية";
  }

  document.getElementById("gsLanguageToggle").addEventListener("click", function () {
    language = language === "ar" ? "en" : "ar";
    localStorage.setItem(languageKey, language);
    applyLanguage();
  });
  document.getElementById("gsThemeToggle").addEventListener("click", function () {
    theme = theme === "dark" ? "light" : "dark";
    localStorage.setItem(themeKey, theme);
    applyTheme();
  });

  applyLanguage();
  applyTheme();
})();
