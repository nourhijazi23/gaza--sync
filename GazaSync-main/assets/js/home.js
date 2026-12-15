(function () {
  const translations = {
    ar:{features:"المميزات",support:"الشكوى والدعم",login:"تسجيل الدخول",eyebrow:"متابعة المساعدات لحظة بلحظة",title:"المساعدة تصل،<br><span>والأثر واضح.</span>",intro:"منصة موحدة لإدارة عمليات الإغاثة وربط المستفيدين والموردين والمشرفين ضمن تجربة دقيقة وسريعة وآمنة.",enter:"ادخل إلى المنصة",explore:"استكشف النظام",operations:"مركز العمليات",live:"● مباشر",beneficiaries:"المستفيدون",shipments:"الشحنات",regions:"المناطق",section:"إدارة أوضح لكافة العمليات",sectionText:"بيانات مترابطة، تنبيهات محسّنة، وصلاحيات مخصصة لكل جهة مشاركة.",cta:"جاهز للبدء؟",ctaText:"ادخل حسابك أو أنشئ حساب مستفيد جديد.",register:"تسجيل مستفيد جديد",footer:"نظام إدارة المساعدات والعمليات الإنسانية"},
    en:{features:"Features",support:"Complaints & Support",login:"Sign In",eyebrow:"Aid tracking in real time",title:"Help arrives,<br><span>and impact is clear.</span>",intro:"A unified platform for managing relief operations and connecting beneficiaries, suppliers, and supervisors securely and efficiently.",enter:"Enter the Platform",explore:"Explore the System",operations:"Operations Center",live:"● Live",beneficiaries:"Beneficiaries",shipments:"Shipments",regions:"Regions",section:"Clear management for every operation",sectionText:"Connected data, improved alerts, and permissions tailored to every participant.",cta:"Ready to begin?",ctaText:"Sign in or create a beneficiary account.",register:"Register Beneficiary",footer:"Humanitarian Aid and Operations Management System"}
  };
  let lang=localStorage.getItem("gazaSyncLanguage")||"ar";
  let theme=localStorage.getItem("gazaSyncTheme")||"light";
  function apply(){
    const v=translations[lang];
    document.documentElement.lang=lang;
    document.documentElement.dir=lang==="ar"?"rtl":"ltr";
    document.querySelectorAll("[data-i18n]").forEach(el=>{if(v[el.dataset.i18n])el.textContent=v[el.dataset.i18n]});
    document.querySelector(".eyebrow").innerHTML='<span class="dot"></span>'+v.eyebrow;
    document.querySelector(".hero-copy h1").innerHTML=v.title;
    document.querySelector(".hero-copy > p").textContent=v.intro;
    const actions=document.querySelectorAll(".actions .btn");actions[0].textContent=v.enter;actions[1].textContent=v.explore;
    document.querySelector(".dash-head strong").textContent=v.operations;document.querySelector(".live").textContent=v.live;
    const labels=document.querySelectorAll(".mini-card small");[v.beneficiaries,v.shipments,v.regions].forEach((x,i)=>labels[i].textContent=x);
    document.querySelector(".section-head h2").textContent=v.section;document.querySelector(".section-head p").textContent=v.sectionText;
    document.querySelector(".cta h2").textContent=v.cta;document.querySelector(".cta p").textContent=v.ctaText;document.querySelector(".cta .btn").textContent=v.register;
    document.querySelector("footer span:last-child").textContent=v.footer;
  }
  function applyTheme(){document.body.classList.toggle("gs-dark",theme==="dark");const b=document.getElementById("themeToggle");if(b){b.textContent=theme==="dark"?"☀":"☾";b.title=theme==="dark"?"تفعيل الوضع النهاري":"تفعيل الوضع الليلي"}}
  const lb=document.getElementById("themeLanguageToggle");if(lb){lb.addEventListener("click",()=>{lang=lang==="ar"?"en":"ar";localStorage.setItem("gazaSyncLanguage",lang);lb.textContent=lang==="ar"?"EN":"ع";apply()})}
  const tb=document.getElementById("themeToggle");if(tb){tb.addEventListener("click",()=>{theme=theme==="dark"?"light":"dark";localStorage.setItem("gazaSyncTheme",theme);applyTheme()})}
  apply();applyTheme();
})();
