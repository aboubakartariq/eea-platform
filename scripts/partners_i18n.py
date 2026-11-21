import json, re

def T(types, platform, steps, faqs):
    return types, platform, steps, faqs

C = {}

C['en'] = dict(
 meta=("International partnerships", "Bring EEA olympiads to students in your country. We work with country representatives, schools abroad, education organisations and sponsors."),
 nav=("Partner with us", "Bring EEA to your country"), footer="International partnerships",
 msgs=["Enter your organisation's name.", "Enter your country.", "Choose a type of partnership.", "Enter a valid website address.", "Tell us a little more (at least 20 characters)."],
 p=dict(
  eyebrow="International partnerships",
  title="Bring EEA olympiads to your country.",
  intro="We are looking for partners who believe every student deserves a fair chance to compete. Our platform already works in eight languages, online and on paper.",
  cta="Become a partner", ctaSecondary="See how it works",
  ringLabel="The word “Olympiad” in the eight languages our platform speaks",
  typesTitle="Four ways to partner with us", typesIntro="Choose the one that fits you, or tell us about another idea.",
  types=[("Country representative","Run EEA olympiads in your country: invite schools, organise exam days and present the awards.",["A launch plan agreed with EEA","Schools register on the EEA platform","Certificates anyone can verify online"]),
         ("Schools abroad","Enter your students directly. They sit the olympiads online, at school or at home.",["Register whole classes from Excel","Online exams on a laptop, desktop or tablet","A rank and certificate for every student"]),
         ("Education organisations","Co-host a competition, endorse one, or help set questions in your subject.",["Joint competitions under both names","Every question approved by two people","Shared results and reports"]),
         ("Sponsors","Fund medals, prizes or an event, and stand with students who work hard.",["Your name on prizes, as agreed","Recognition at award events","Reach families and schools that value learning"])],
  platformTitle="What our platform already does", platformIntro="Partners use the same system our schools use today.",
  platform=[("Eight languages","The website, portals and exam screen work in English, Arabic, Malay, Turkish, Japanese, Dutch, French and Russian."),
            ("Online and paper exams","Timed online exams that save every answer, or printed papers in four shuffled versions."),
            ("A careful question bank","Every question is approved by a second person before it can appear in a paper."),
            ("Fair ranks","Ranked by grade on score, then accuracy, and approved by a second person before publishing."),
            ("Certificates anyone can check","Each certificate has a QR code that opens a public page confirming it is genuine."),
            ("A portal for schools","Schools upload class lists from Excel, register students and print admit cards.")],
  stepsTitle="How a partnership starts",
  steps=[("Send an enquiry","Tell us who you are and where you work, using the form below."),
         ("Introductory call","We talk through your plans, your students and the competitions that suit them."),
         ("Agree the details","Together we agree the format, dates, fees and responsibilities in writing."),
         ("Launch","We set up your schools on the platform and support you through the first exam day.")],
  formTitle="Tell us about your organisation", formIntro="We read every enquiry and reply by email. You can write in your own language.",
  form=dict(name="Your name", organisation="Organisation", country="Country", type="I'm interested in",
            types=dict(country="Country representative", schools="Schools abroad", organisations="Education organisation", sponsors="Sponsorship", other="Something else"),
            email="Email", phone="Phone or WhatsApp (optional)", website="Website (optional)", message="How would you like to work with us?",
            privacy="We use your details only to reply to this enquiry. See our", privacyLink="privacy policy",
            send="Send enquiry", sending="Sending…", sentTitle="Thank you for your interest", sent="Our team will reply to the email address you gave us."),
  faqTitle="Questions partners ask",
  faqs=[("Can students outside Pakistan take part today?","Yes. Schools and parents anywhere can register for online competitions, and students sit them on a laptop, desktop or tablet."),
        ("Which languages are the exams in?","The exam screen works in eight languages. The language of the questions is agreed for each competition."),
        ("How are fees and payments handled?","Fees, currency and payment methods are agreed with each partner. Online payment on the platform is being set up."),
        ("Do partners need their own technology?","No. Partners and their schools use the EEA platform in a web browser.")]))

C['ar'] = dict(
 meta=("الشراكات الدولية", "اجلب أولمبياد EEA إلى الطلاب في بلدك. نعمل مع ممثلين في الدول ومدارس خارج باكستان ومؤسسات تعليمية ورعاة."),
 nav=("كن شريكاً لنا", "اجلب EEA إلى بلدك"), footer="الشراكات الدولية",
 msgs=["أدخل اسم مؤسستك.", "أدخل بلدك.", "اختر نوع الشراكة.", "أدخل عنوان موقع إلكتروني صحيحاً.", "أخبرنا بالمزيد (20 حرفاً على الأقل)."],
 p=dict(
  eyebrow="الشراكات الدولية",
  title="اجلب أولمبياد EEA إلى بلدك.",
  intro="نبحث عن شركاء يؤمنون بأن لكل طالب الحق في فرصة عادلة للمنافسة. منصتنا تعمل بالفعل بثماني لغات، إلكترونياً وورقياً.",
  cta="كن شريكاً", ctaSecondary="كيف تعمل الشراكة",
  ringLabel="كلمة «أولمبياد» باللغات الثماني التي تتحدثها منصتنا",
  typesTitle="أربع طرق للشراكة معنا", typesIntro="اختر ما يناسبك، أو أخبرنا بفكرة أخرى.",
  types=[("ممثل في بلدك","نظّم أولمبياد EEA في بلدك: ادعُ المدارس، ونظّم أيام الاختبار، وسلّم الجوائز.",["خطة إطلاق متفق عليها مع EEA","تسجّل المدارس على منصة EEA","شهادات يمكن لأي شخص التحقق منها إلكترونياً"]),
         ("مدارس خارج باكستان","سجّل طلابك مباشرة. يؤدون الأولمبياد إلكترونياً في المدرسة أو في المنزل.",["تسجيل صفوف كاملة من Excel","اختبارات إلكترونية على حاسوب محمول أو مكتبي أو جهاز لوحي","ترتيب وشهادة لكل طالب"]),
         ("مؤسسات تعليمية","شارك في تنظيم مسابقة، أو أيّدها، أو ساعد في إعداد الأسئلة في مجالك.",["مسابقات مشتركة باسم الطرفين","كل سؤال يعتمده شخصان","نتائج وتقارير مشتركة"]),
         ("رعاة","موّل الميداليات أو الجوائز أو فعالية، وادعم الطلاب المجتهدين.",["اسمك على الجوائز حسب الاتفاق","تقدير في حفلات التكريم","الوصول إلى عائلات ومدارس تقدّر التعلم"])],
  platformTitle="ما تقدمه منصتنا بالفعل", platformIntro="يستخدم الشركاء النظام نفسه الذي تستخدمه مدارسنا اليوم.",
  platform=[("ثماني لغات","يعمل الموقع والبوابات وشاشة الاختبار بالإنجليزية والعربية والماليزية والتركية واليابانية والهولندية والفرنسية والروسية."),
            ("اختبارات إلكترونية وورقية","اختبارات إلكترونية مؤقتة تحفظ كل إجابة، أو أوراق مطبوعة بأربع نسخ مختلفة الترتيب."),
            ("بنك أسئلة دقيق","يعتمد شخص ثانٍ كل سؤال قبل أن يظهر في أي ورقة."),
            ("ترتيب عادل","الترتيب حسب الصف بالدرجة ثم الدقة، ويعتمده شخص ثانٍ قبل النشر."),
            ("شهادات يمكن التحقق منها","لكل شهادة رمز QR يفتح صفحة عامة تؤكد أنها أصلية."),
            ("بوابة للمدارس","ترفع المدارس قوائم الصفوف من Excel، وتسجّل الطلاب، وتطبع بطاقات الدخول.")],
  stepsTitle="كيف تبدأ الشراكة",
  steps=[("أرسل استفساراً","أخبرنا من أنت وأين تعمل عبر النموذج أدناه."),
         ("مكالمة تعارف","نناقش خططك وطلابك والمسابقات المناسبة لهم."),
         ("الاتفاق على التفاصيل","نتفق معاً كتابياً على الشكل والمواعيد والرسوم والمسؤوليات."),
         ("الإطلاق","نجهّز مدارسك على المنصة وندعمك في أول يوم اختبار.")],
  formTitle="أخبرنا عن مؤسستك", formIntro="نقرأ كل استفسار ونرد عبر البريد الإلكتروني. يمكنك الكتابة بلغتك.",
  form=dict(name="اسمك", organisation="المؤسسة", country="البلد", type="أنا مهتم بـ",
            types=dict(country="ممثل في بلدي", schools="مدارس خارج باكستان", organisations="مؤسسة تعليمية", sponsors="الرعاية", other="شيء آخر"),
            email="البريد الإلكتروني", phone="الهاتف أو واتساب (اختياري)", website="الموقع الإلكتروني (اختياري)", message="كيف تود أن تعمل معنا؟",
            privacy="نستخدم بياناتك فقط للرد على هذا الاستفسار. اطلع على", privacyLink="سياسة الخصوصية",
            send="إرسال الاستفسار", sending="جارٍ الإرسال…", sentTitle="شكراً لاهتمامك", sent="سيرد فريقنا على البريد الإلكتروني الذي أدخلته."),
  faqTitle="أسئلة يطرحها الشركاء",
  faqs=[("هل يمكن للطلاب خارج باكستان المشاركة اليوم؟","نعم. يمكن للمدارس وأولياء الأمور في أي مكان التسجيل في المسابقات الإلكترونية، ويؤديها الطلاب على حاسوب محمول أو مكتبي أو جهاز لوحي."),
        ("بأي لغات تكون الاختبارات؟","تعمل شاشة الاختبار بثماني لغات. ويُتفق على لغة الأسئلة لكل مسابقة."),
        ("كيف تُدار الرسوم والمدفوعات؟","يُتفق على الرسوم والعملة وطرق الدفع مع كل شريك. والدفع الإلكتروني على المنصة قيد الإعداد."),
        ("هل يحتاج الشركاء إلى تقنية خاصة بهم؟","لا. يستخدم الشركاء ومدارسهم منصة EEA عبر متصفح الويب.")]))

C['ms'] = dict(
 meta=("Perkongsian antarabangsa", "Bawa olimpiad EEA kepada pelajar di negara anda. Kami bekerjasama dengan wakil negara, sekolah di luar negara, organisasi pendidikan dan penaja."),
 nav=("Jadi rakan kongsi", "Bawa EEA ke negara anda"), footer="Perkongsian antarabangsa",
 msgs=["Masukkan nama organisasi anda.", "Masukkan negara anda.", "Pilih jenis perkongsian.", "Masukkan alamat laman web yang sah.", "Ceritakan sedikit lagi (sekurang-kurangnya 20 aksara)."],
 p=dict(
  eyebrow="Perkongsian antarabangsa",
  title="Bawa olimpiad EEA ke negara anda.",
  intro="Kami mencari rakan kongsi yang percaya setiap pelajar berhak mendapat peluang adil untuk bersaing. Platform kami sudah berfungsi dalam lapan bahasa, dalam talian dan atas kertas.",
  cta="Jadi rakan kongsi", ctaSecondary="Lihat cara ia berfungsi",
  ringLabel="Perkataan “Olimpiad” dalam lapan bahasa platform kami",
  typesTitle="Empat cara untuk bekerjasama dengan kami", typesIntro="Pilih yang sesuai dengan anda, atau kongsikan idea lain.",
  types=[("Wakil negara","Anjurkan olimpiad EEA di negara anda: jemput sekolah, uruskan hari peperiksaan dan sampaikan anugerah.",["Pelan pelancaran yang dipersetujui bersama EEA","Sekolah mendaftar di platform EEA","Sijil yang boleh disahkan sesiapa sahaja dalam talian"]),
         ("Sekolah di luar negara","Daftarkan pelajar anda secara terus. Mereka menduduki olimpiad dalam talian, di sekolah atau di rumah.",["Daftar seluruh kelas dari Excel","Peperiksaan dalam talian di komputer riba, komputer meja atau tablet","Kedudukan dan sijil untuk setiap pelajar"]),
         ("Organisasi pendidikan","Anjurkan bersama pertandingan, sokong pertandingan, atau bantu menyediakan soalan dalam bidang anda.",["Pertandingan bersama atas nama kedua-dua pihak","Setiap soalan diluluskan oleh dua orang","Keputusan dan laporan dikongsi"]),
         ("Penaja","Biayai pingat, hadiah atau acara, dan sokong pelajar yang berusaha.",["Nama anda pada hadiah, seperti dipersetujui","Pengiktirafan di majlis anugerah","Capai keluarga dan sekolah yang menghargai pembelajaran"])],
  platformTitle="Apa yang sudah dilakukan platform kami", platformIntro="Rakan kongsi menggunakan sistem yang sama dengan sekolah kami hari ini.",
  platform=[("Lapan bahasa","Laman web, portal dan skrin peperiksaan berfungsi dalam bahasa Inggeris, Arab, Melayu, Turki, Jepun, Belanda, Perancis dan Rusia."),
            ("Peperiksaan dalam talian dan kertas","Peperiksaan dalam talian bermasa yang menyimpan setiap jawapan, atau kertas bercetak dalam empat versi berbeza susunan."),
            ("Bank soalan yang teliti","Setiap soalan diluluskan oleh orang kedua sebelum boleh dimasukkan dalam kertas."),
            ("Kedudukan yang adil","Kedudukan mengikut darjah berdasarkan skor, kemudian ketepatan, dan diluluskan oleh orang kedua sebelum diterbitkan."),
            ("Sijil yang boleh disemak","Setiap sijil mempunyai kod QR yang membuka halaman awam yang mengesahkan ia tulen."),
            ("Portal untuk sekolah","Sekolah memuat naik senarai kelas dari Excel, mendaftarkan pelajar dan mencetak slip peperiksaan.")],
  stepsTitle="Bagaimana perkongsian bermula",
  steps=[("Hantar pertanyaan","Beritahu kami siapa anda dan di mana anda bekerja, melalui borang di bawah."),
         ("Panggilan perkenalan","Kami bincangkan rancangan anda, pelajar anda dan pertandingan yang sesuai untuk mereka."),
         ("Persetujui butiran","Bersama-sama kami persetujui format, tarikh, yuran dan tanggungjawab secara bertulis."),
         ("Pelancaran","Kami sediakan sekolah anda di platform dan menyokong anda sepanjang hari peperiksaan pertama.")],
  formTitle="Ceritakan tentang organisasi anda", formIntro="Kami membaca setiap pertanyaan dan membalas melalui e-mel. Anda boleh menulis dalam bahasa anda sendiri.",
  form=dict(name="Nama anda", organisation="Organisasi", country="Negara", type="Saya berminat dengan",
            types=dict(country="Wakil negara", schools="Sekolah di luar negara", organisations="Organisasi pendidikan", sponsors="Tajaan", other="Lain-lain"),
            email="E-mel", phone="Telefon atau WhatsApp (pilihan)", website="Laman web (pilihan)", message="Bagaimana anda ingin bekerjasama dengan kami?",
            privacy="Kami menggunakan butiran anda hanya untuk membalas pertanyaan ini. Lihat", privacyLink="dasar privasi kami",
            send="Hantar pertanyaan", sending="Menghantar…", sentTitle="Terima kasih atas minat anda", sent="Pasukan kami akan membalas ke alamat e-mel yang anda berikan."),
  faqTitle="Soalan daripada rakan kongsi",
  faqs=[("Bolehkah pelajar di luar Pakistan menyertai sekarang?","Boleh. Sekolah dan ibu bapa di mana-mana boleh mendaftar untuk pertandingan dalam talian, dan pelajar menjawabnya di komputer riba, komputer meja atau tablet."),
        ("Dalam bahasa apakah peperiksaan diadakan?","Skrin peperiksaan berfungsi dalam lapan bahasa. Bahasa soalan dipersetujui bagi setiap pertandingan."),
        ("Bagaimana yuran dan bayaran diuruskan?","Yuran, mata wang dan kaedah bayaran dipersetujui dengan setiap rakan kongsi. Pembayaran dalam talian di platform sedang disediakan."),
        ("Adakah rakan kongsi memerlukan teknologi sendiri?","Tidak. Rakan kongsi dan sekolah mereka menggunakan platform EEA dalam pelayar web.")]))

C['tr'] = dict(
 meta=("Uluslararası ortaklıklar", "EEA olimpiyatlarını ülkenizdeki öğrencilere ulaştırın. Ülke temsilcileri, yurt dışındaki okullar, eğitim kurumları ve sponsorlarla çalışıyoruz."),
 nav=("Ortağımız olun", "EEA'yı ülkenize getirin"), footer="Uluslararası ortaklıklar",
 msgs=["Kurumunuzun adını girin.", "Ülkenizi girin.", "Bir ortaklık türü seçin.", "Geçerli bir web sitesi adresi girin.", "Biraz daha anlatın (en az 20 karakter)."],
 p=dict(
  eyebrow="Uluslararası ortaklıklar",
  title="EEA olimpiyatlarını ülkenize getirin.",
  intro="Her öğrencinin adil bir yarışma şansını hak ettiğine inanan ortaklar arıyoruz. Platformumuz şimdiden sekiz dilde, çevrimiçi ve kâğıt üzerinde çalışıyor.",
  cta="Ortak olun", ctaSecondary="Nasıl işlediğini görün",
  ringLabel="Platformumuzun konuştuğu sekiz dilde “Olimpiyat” kelimesi",
  typesTitle="Bizimle ortaklığın dört yolu", typesIntro="Size uyanı seçin ya da başka bir fikrinizi anlatın.",
  types=[("Ülke temsilcisi","EEA olimpiyatlarını ülkenizde yürütün: okulları davet edin, sınav günlerini düzenleyin ve ödülleri verin.",["EEA ile birlikte hazırlanan bir başlangıç planı","Okullar EEA platformuna kaydolur","Herkesin çevrimiçi doğrulayabildiği sertifikalar"]),
         ("Yurt dışındaki okullar","Öğrencilerinizi doğrudan kaydedin. Olimpiyatlara okulda veya evde çevrimiçi katılırlar.",["Tüm sınıfları Excel'den kaydedin","Dizüstü, masaüstü veya tablette çevrimiçi sınav","Her öğrenciye sıralama ve sertifika"]),
         ("Eğitim kurumları","Bir yarışmaya ortak ev sahipliği yapın, destek verin veya kendi alanınızda soru hazırlanmasına yardım edin.",["İki kurumun adıyla ortak yarışmalar","Her soru iki kişi tarafından onaylanır","Paylaşılan sonuçlar ve raporlar"]),
         ("Sponsorlar","Madalya, ödül veya bir etkinliği destekleyin; çok çalışan öğrencilerin yanında olun.",["Anlaşmaya göre ödüllerde adınız","Ödül törenlerinde tanınırlık","Öğrenmeye değer veren ailelere ve okullara ulaşın"])],
  platformTitle="Platformumuzun şimdiden yaptıkları", platformIntro="Ortaklar, okullarımızın bugün kullandığı sistemin aynısını kullanır.",
  platform=[("Sekiz dil","Web sitesi, portallar ve sınav ekranı İngilizce, Arapça, Malayca, Türkçe, Japonca, Felemenkçe, Fransızca ve Rusça çalışır."),
            ("Çevrimiçi ve kâğıt sınavlar","Her cevabı kaydeden süreli çevrimiçi sınavlar veya dört farklı sıralamalı basılı kitapçık."),
            ("Özenli bir soru bankası","Her soru bir sınavda yer almadan önce ikinci bir kişi tarafından onaylanır."),
            ("Adil sıralama","Sınıfa göre önce puan, sonra doğruluk; yayımlanmadan önce ikinci bir kişi onaylar."),
            ("Herkesin kontrol edebildiği sertifikalar","Her sertifikada, gerçek olduğunu doğrulayan herkese açık bir sayfayı açan QR kod bulunur."),
            ("Okullar için portal","Okullar sınıf listelerini Excel'den yükler, öğrencileri kaydeder ve sınav giriş belgelerini yazdırır.")],
  stepsTitle="Ortaklık nasıl başlar",
  steps=[("Talep gönderin","Aşağıdaki formla kim olduğunuzu ve nerede çalıştığınızı bize anlatın."),
         ("Tanışma görüşmesi","Planlarınızı, öğrencilerinizi ve onlara uygun yarışmaları konuşuruz."),
         ("Ayrıntılarda anlaşın","Biçim, tarihler, ücretler ve sorumluluklar konusunda birlikte yazılı olarak anlaşırız."),
         ("Başlangıç","Okullarınızı platformda kurar ve ilk sınav gününde size destek oluruz.")],
  formTitle="Bize kurumunuzu anlatın", formIntro="Her talebi okur ve e-postayla yanıtlarız. Kendi dilinizde yazabilirsiniz.",
  form=dict(name="Adınız", organisation="Kurum", country="Ülke", type="İlgilendiğim konu",
            types=dict(country="Ülke temsilciliği", schools="Yurt dışındaki okullar", organisations="Eğitim kurumu", sponsors="Sponsorluk", other="Başka bir şey"),
            email="E-posta", phone="Telefon veya WhatsApp (isteğe bağlı)", website="Web sitesi (isteğe bağlı)", message="Bizimle nasıl çalışmak istersiniz?",
            privacy="Bilgilerinizi yalnızca bu talebi yanıtlamak için kullanırız. Ayrıntılar için", privacyLink="gizlilik politikamıza bakın",
            send="Talebi gönder", sending="Gönderiliyor…", sentTitle="İlginiz için teşekkür ederiz", sent="Ekibimiz verdiğiniz e-posta adresine yanıt verecek."),
  faqTitle="Ortakların sorduğu sorular",
  faqs=[("Pakistan dışındaki öğrenciler bugün katılabilir mi?","Evet. Her yerdeki okullar ve veliler çevrimiçi yarışmalara kayıt yaptırabilir; öğrenciler dizüstü, masaüstü veya tablette katılır."),
        ("Sınavlar hangi dillerde?","Sınav ekranı sekiz dilde çalışır. Soruların dili her yarışma için ayrıca kararlaştırılır."),
        ("Ücretler ve ödemeler nasıl yürütülür?","Ücretler, para birimi ve ödeme yöntemleri her ortakla ayrı kararlaştırılır. Platformda çevrimiçi ödeme hazırlanıyor."),
        ("Ortakların kendi teknolojisine ihtiyacı var mı?","Hayır. Ortaklar ve okulları EEA platformunu bir web tarayıcısında kullanır.")]))

C['ja'] = dict(
 meta=("国際パートナーシップ", "EEAのオリンピアードをあなたの国の生徒に。各国の代表、海外の学校、教育団体、スポンサーと協力しています。"),
 nav=("パートナー募集", "EEAをあなたの国へ"), footer="国際パートナーシップ",
 msgs=["団体名を入力してください。", "国名を入力してください。", "パートナーシップの種類を選んでください。", "有効なWebサイトのアドレスを入力してください。", "もう少し詳しくお書きください（20文字以上）。"],
 p=dict(
  eyebrow="国際パートナーシップ",
  title="EEAのオリンピアードを、あなたの国へ。",
  intro="すべての生徒に公平な挑戦の機会を――その考えに共感してくださるパートナーを探しています。私たちのプラットフォームは、すでに8言語に対応し、オンラインと紙の両方で実施できます。",
  cta="パートナーになる", ctaSecondary="進め方を見る",
  ringLabel="プラットフォームが対応する8言語での「オリンピアード」",
  typesTitle="4つのパートナーシップ", typesIntro="ご自身に合うものを選ぶか、ほかのアイデアをお聞かせください。",
  types=[("各国の代表","あなたの国でEEAのオリンピアードを運営します。学校を招き、試験日を運営し、表彰を行います。",["EEAと合意した立ち上げ計画","学校はEEAのプラットフォームで登録","誰でもオンラインで確認できる証明書"]),
         ("海外の学校","生徒を直接エントリーできます。生徒は学校や自宅からオンラインで受験します。",["クラス全体をExcelから登録","ノートパソコン、デスクトップ、タブレットでのオンライン試験","全員に順位と証明書"]),
         ("教育団体","コンテストの共催や後援、専門分野での作問協力をお願いします。",["両者の名前による共同コンテスト","すべての問題を2人が承認","結果とレポートの共有"]),
         ("スポンサー","メダルや賞品、イベントを支援し、努力する生徒を応援してください。",["合意に基づき賞品にお名前を表示","表彰式での紹介","学びを大切にする家庭や学校に届く"])],
  platformTitle="プラットフォームでできること", platformIntro="パートナーは、私たちの学校が現在使っているのと同じシステムを使います。",
  platform=[("8言語に対応","Webサイト、ポータル、試験画面は英語、アラビア語、マレー語、トルコ語、日本語、オランダ語、フランス語、ロシア語に対応しています。"),
            ("オンラインと紙の試験","すべての解答を保存する時間制限付きのオンライン試験、または順序を変えた4種類の印刷用問題。"),
            ("丁寧な問題管理","すべての問題は、試験に使われる前に2人目の担当者が承認します。"),
            ("公平な順位","学年ごとに得点、次に正答率で順位を付け、公開前に2人目の担当者が承認します。"),
            ("誰でも確認できる証明書","各証明書のQRコードから、本物であることを確認できる公開ページが開きます。"),
            ("学校向けポータル","学校はExcelでクラス名簿をアップロードし、生徒を登録し、受験票を印刷できます。")],
  stepsTitle="パートナーシップの始まり方",
  steps=[("お問い合わせ","下のフォームから、ご所属と活動地域をお知らせください。"),
         ("ご挨拶のお打ち合わせ","計画や生徒の状況、合うコンテストについてお話しします。"),
         ("詳細の合意","形式、日程、参加費、役割分担を書面で一緒に決めます。"),
         ("開始","学校をプラットフォームに登録し、最初の試験日までサポートします。")],
  formTitle="団体について教えてください", formIntro="お問い合わせはすべて拝読し、メールでご返信します。ご自身の言語でお書きいただけます。",
  form=dict(name="お名前", organisation="団体名", country="国", type="ご関心のある形",
            types=dict(country="各国の代表", schools="海外の学校", organisations="教育団体", sponsors="スポンサー", other="その他"),
            email="メールアドレス", phone="電話またはWhatsApp（任意）", website="Webサイト（任意）", message="どのような形で協力したいですか？",
            privacy="いただいた情報は、このお問い合わせへの返信にのみ使用します。詳しくは", privacyLink="プライバシーポリシー",
            send="送信する", sending="送信中…", sentTitle="お問い合わせありがとうございます", sent="ご入力のメールアドレスに担当者からご返信します。"),
  faqTitle="パートナーからのよくある質問",
  faqs=[("パキスタン以外の生徒も今すぐ参加できますか？","はい。どの国の学校や保護者もオンラインコンテストに登録でき、生徒はノートパソコン、デスクトップ、タブレットで受験します。"),
        ("試験は何語で受けられますか？","試験画面は8言語に対応しています。問題の言語はコンテストごとに決めます。"),
        ("参加費や支払いはどうなりますか？","参加費、通貨、支払い方法はパートナーごとに取り決めます。プラットフォームでのオンライン決済は準備中です。"),
        ("パートナーに独自のシステムは必要ですか？","いいえ。パートナーと学校はWebブラウザでEEAのプラットフォームを利用します。")]))

C['nl'] = dict(
 meta=("Internationale samenwerking", "Breng de EEA-olympiades naar leerlingen in uw land. We werken met landvertegenwoordigers, scholen in het buitenland, onderwijsorganisaties en sponsors."),
 nav=("Word partner", "Breng EEA naar uw land"), footer="Internationale samenwerking",
 msgs=["Vul de naam van uw organisatie in.", "Vul uw land in.", "Kies een soort samenwerking.", "Vul een geldig webadres in.", "Vertel ons iets meer (minstens 20 tekens)."],
 p=dict(
  eyebrow="Internationale samenwerking",
  title="Breng de EEA-olympiades naar uw land.",
  intro="We zoeken partners die geloven dat elke leerling een eerlijke kans verdient om mee te doen. Ons platform werkt al in acht talen, online en op papier.",
  cta="Word partner", ctaSecondary="Zo werkt het",
  ringLabel="Het woord “Olympiade” in de acht talen van ons platform",
  typesTitle="Vier manieren om samen te werken", typesIntro="Kies wat bij u past, of vertel ons over een ander idee.",
  types=[("Landvertegenwoordiger","Organiseer de EEA-olympiades in uw land: nodig scholen uit, regel de examendagen en reik de prijzen uit.",["Een startplan in overleg met EEA","Scholen schrijven zich in op het EEA-platform","Certificaten die iedereen online kan controleren"]),
         ("Scholen in het buitenland","Schrijf uw leerlingen direct in. Ze maken de olympiades online, op school of thuis.",["Hele klassen inschrijven vanuit Excel","Online examens op laptop, desktop of tablet","Een rang en certificaat voor elke leerling"]),
         ("Onderwijsorganisaties","Organiseer samen een wedstrijd, steun er een, of help vragen maken in uw vakgebied.",["Gezamenlijke wedstrijden onder beide namen","Elke vraag goedgekeurd door twee mensen","Gedeelde resultaten en rapporten"]),
         ("Sponsors","Financier medailles, prijzen of een evenement en steun leerlingen die hard werken.",["Uw naam op prijzen, zoals afgesproken","Vermelding bij prijsuitreikingen","Bereik gezinnen en scholen die leren belangrijk vinden"])],
  platformTitle="Wat ons platform al doet", platformIntro="Partners gebruiken hetzelfde systeem als onze scholen nu.",
  platform=[("Acht talen","De website, portalen en het examenscherm werken in het Engels, Arabisch, Maleis, Turks, Japans, Nederlands, Frans en Russisch."),
            ("Online en op papier","Online examens met tijdslimiet die elk antwoord opslaan, of gedrukte examens in vier versies met een andere volgorde."),
            ("Een zorgvuldige vragenbank","Elke vraag wordt door een tweede persoon goedgekeurd voordat ze in een examen mag."),
            ("Eerlijke rangen","Per groep op score en daarna nauwkeurigheid, goedgekeurd door een tweede persoon vóór publicatie."),
            ("Certificaten die iedereen kan controleren","Elk certificaat heeft een QR-code naar een openbare pagina die bevestigt dat het echt is."),
            ("Een portaal voor scholen","Scholen uploaden klassenlijsten uit Excel, schrijven leerlingen in en drukken toegangsbewijzen af.")],
  stepsTitle="Zo begint een samenwerking",
  steps=[("Stuur een aanvraag","Vertel ons wie u bent en waar u werkt, via het formulier hieronder."),
         ("Kennismakingsgesprek","We bespreken uw plannen, uw leerlingen en de wedstrijden die bij hen passen."),
         ("Afspraken maken","Samen leggen we vorm, data, kosten en verantwoordelijkheden schriftelijk vast."),
         ("Start","We zetten uw scholen op het platform en ondersteunen u tijdens de eerste examendag.")],
  formTitle="Vertel ons over uw organisatie", formIntro="We lezen elke aanvraag en antwoorden per e-mail. U mag in uw eigen taal schrijven.",
  form=dict(name="Uw naam", organisation="Organisatie", country="Land", type="Ik heb interesse in",
            types=dict(country="Landvertegenwoordiging", schools="Scholen in het buitenland", organisations="Onderwijsorganisatie", sponsors="Sponsoring", other="Iets anders"),
            email="E-mail", phone="Telefoon of WhatsApp (optioneel)", website="Website (optioneel)", message="Hoe wilt u met ons samenwerken?",
            privacy="We gebruiken uw gegevens alleen om op deze aanvraag te reageren. Zie ons", privacyLink="privacybeleid",
            send="Aanvraag versturen", sending="Versturen…", sentTitle="Bedankt voor uw interesse", sent="Ons team antwoordt naar het e-mailadres dat u hebt opgegeven."),
  faqTitle="Vragen van partners",
  faqs=[("Kunnen leerlingen buiten Pakistan nu al meedoen?","Ja. Scholen en ouders waar ook ter wereld kunnen zich inschrijven voor online wedstrijden, en leerlingen maken ze op een laptop, desktop of tablet."),
        ("In welke talen zijn de examens?","Het examenscherm werkt in acht talen. De taal van de vragen wordt per wedstrijd afgesproken."),
        ("Hoe gaan kosten en betalingen?","Kosten, valuta en betaalmethoden worden met elke partner afgesproken. Online betalen op het platform wordt nog ingericht."),
        ("Hebben partners eigen techniek nodig?","Nee. Partners en hun scholen gebruiken het EEA-platform in een webbrowser.")]))

C['fr'] = dict(
 meta=("Partenariats internationaux", "Proposez les olympiades EEA aux élèves de votre pays. Nous travaillons avec des représentants nationaux, des écoles à l'étranger, des organisations éducatives et des sponsors."),
 nav=("Devenir partenaire", "Proposez EEA dans votre pays"), footer="Partenariats internationaux",
 msgs=["Indiquez le nom de votre organisation.", "Indiquez votre pays.", "Choisissez un type de partenariat.", "Indiquez une adresse de site web valide.", "Dites-nous-en un peu plus (au moins 20 caractères)."],
 p=dict(
  eyebrow="Partenariats internationaux",
  title="Proposez les olympiades EEA dans votre pays.",
  intro="Nous cherchons des partenaires convaincus que chaque élève mérite une vraie chance de concourir. Notre plateforme fonctionne déjà en huit langues, en ligne et sur papier.",
  cta="Devenir partenaire", ctaSecondary="Comment ça marche",
  ringLabel="Le mot « Olympiade » dans les huit langues de notre plateforme",
  typesTitle="Quatre façons de devenir partenaire", typesIntro="Choisissez celle qui vous convient, ou proposez-nous une autre idée.",
  types=[("Représentant national","Organisez les olympiades EEA dans votre pays : invitez les écoles, gérez les journées d'épreuve et remettez les récompenses.",["Un plan de lancement établi avec EEA","Les écoles s'inscrivent sur la plateforme EEA","Des certificats vérifiables en ligne par tous"]),
         ("Écoles à l'étranger","Inscrivez directement vos élèves. Ils passent les olympiades en ligne, à l'école ou à la maison.",["Inscription de classes entières depuis Excel","Épreuves en ligne sur ordinateur ou tablette","Un rang et un certificat pour chaque élève"]),
         ("Organisations éducatives","Co-organisez un concours, apportez votre soutien, ou aidez à rédiger des questions dans votre domaine.",["Des concours communs sous les deux noms","Chaque question approuvée par deux personnes","Résultats et rapports partagés"]),
         ("Sponsors","Financez des médailles, des prix ou un événement, et soutenez les élèves qui travaillent dur.",["Votre nom sur les prix, selon l'accord","Une mention lors des remises de prix","Touchez des familles et des écoles attachées à l'apprentissage"])],
  platformTitle="Ce que notre plateforme fait déjà", platformIntro="Nos partenaires utilisent le même système que nos écoles aujourd'hui.",
  platform=[("Huit langues","Le site, les espaces et l'écran d'épreuve fonctionnent en anglais, arabe, malais, turc, japonais, néerlandais, français et russe."),
            ("Épreuves en ligne et sur papier","Des épreuves en ligne chronométrées qui enregistrent chaque réponse, ou des sujets imprimés en quatre versions mélangées."),
            ("Une banque de questions rigoureuse","Chaque question est approuvée par une seconde personne avant de pouvoir figurer dans un sujet."),
            ("Des classements équitables","Classement par niveau selon le score puis la précision, approuvé par une seconde personne avant publication."),
            ("Des certificats vérifiables par tous","Chaque certificat porte un code QR qui ouvre une page publique confirmant son authenticité."),
            ("Un espace pour les écoles","Les écoles importent leurs listes de classe depuis Excel, inscrivent leurs élèves et impriment les convocations.")],
  stepsTitle="Comment démarre un partenariat",
  steps=[("Envoyez une demande","Dites-nous qui vous êtes et où vous travaillez, grâce au formulaire ci-dessous."),
         ("Premier échange","Nous parlons de vos projets, de vos élèves et des concours qui leur conviennent."),
         ("Fixer les détails","Ensemble, nous fixons par écrit le format, les dates, les frais et les responsabilités."),
         ("Lancement","Nous installons vos écoles sur la plateforme et vous accompagnons lors de la première épreuve.")],
  formTitle="Parlez-nous de votre organisation", formIntro="Nous lisons chaque demande et répondons par e-mail. Vous pouvez écrire dans votre langue.",
  form=dict(name="Votre nom", organisation="Organisation", country="Pays", type="Je suis intéressé par",
            types=dict(country="Représentation nationale", schools="Écoles à l'étranger", organisations="Organisation éducative", sponsors="Parrainage", other="Autre chose"),
            email="E-mail", phone="Téléphone ou WhatsApp (facultatif)", website="Site web (facultatif)", message="Comment souhaitez-vous travailler avec nous ?",
            privacy="Nous utilisons vos coordonnées uniquement pour répondre à cette demande. Consultez notre", privacyLink="politique de confidentialité",
            send="Envoyer la demande", sending="Envoi…", sentTitle="Merci de votre intérêt", sent="Notre équipe vous répondra à l'adresse e-mail indiquée."),
  faqTitle="Questions fréquentes des partenaires",
  faqs=[("Les élèves hors du Pakistan peuvent-ils participer dès maintenant ?","Oui. Les écoles et les parents du monde entier peuvent s'inscrire aux concours en ligne, et les élèves composent sur ordinateur ou tablette."),
        ("En quelles langues sont les épreuves ?","L'écran d'épreuve fonctionne en huit langues. La langue des questions est fixée pour chaque concours."),
        ("Comment sont gérés les frais et les paiements ?","Les frais, la devise et les moyens de paiement sont convenus avec chaque partenaire. Le paiement en ligne sur la plateforme est en cours de mise en place."),
        ("Les partenaires ont-ils besoin de leur propre technologie ?","Non. Les partenaires et leurs écoles utilisent la plateforme EEA dans un navigateur web.")]))

C['ru'] = dict(
 meta=("Международное партнёрство", "Проводите олимпиады EEA для учеников в вашей стране. Мы работаем с представителями в странах, зарубежными школами, образовательными организациями и спонсорами."),
 nav=("Стать партнёром", "Олимпиады EEA в вашей стране"), footer="Международное партнёрство",
 msgs=["Укажите название организации.", "Укажите страну.", "Выберите вид партнёрства.", "Укажите корректный адрес сайта.", "Расскажите чуть подробнее (не менее 20 символов)."],
 p=dict(
  eyebrow="Международное партнёрство",
  title="Олимпиады EEA — в вашей стране.",
  intro="Мы ищем партнёров, которые верят, что каждый ученик заслуживает честного шанса проявить себя. Наша платформа уже работает на восьми языках, онлайн и на бумаге.",
  cta="Стать партнёром", ctaSecondary="Как это устроено",
  ringLabel="Слово «Олимпиада» на восьми языках нашей платформы",
  typesTitle="Четыре формата партнёрства", typesIntro="Выберите подходящий или расскажите о своей идее.",
  types=[("Представитель в стране","Проводите олимпиады EEA в своей стране: приглашайте школы, организуйте дни экзаменов и вручайте награды.",["План запуска, согласованный с EEA","Школы регистрируются на платформе EEA","Сертификаты, которые любой может проверить онлайн"]),
         ("Зарубежные школы","Регистрируйте учеников напрямую. Они пишут олимпиады онлайн — в школе или дома.",["Регистрация целых классов из Excel","Онлайн-экзамены на ноутбуке, компьютере или планшете","Место и сертификат для каждого ученика"]),
         ("Образовательные организации","Проводите конкурс вместе с нами, поддержите его или помогите составить вопросы по своему предмету.",["Совместные конкурсы под двумя именами","Каждый вопрос утверждают два человека","Общие результаты и отчёты"]),
         ("Спонсоры","Финансируйте медали, призы или мероприятие и поддержите учеников, которые много работают.",["Ваше имя на призах — по договорённости","Упоминание на церемониях награждения","Охват семей и школ, которые ценят учёбу"])],
  platformTitle="Что уже умеет наша платформа", platformIntro="Партнёры работают в той же системе, что и наши школы сегодня.",
  platform=[("Восемь языков","Сайт, порталы и экран экзамена работают на английском, арабском, малайском, турецком, японском, нидерландском, французском и русском."),
            ("Онлайн и на бумаге","Онлайн-экзамены с таймером, сохраняющие каждый ответ, или печатные варианты в четырёх перемешанных версиях."),
            ("Тщательный банк вопросов","Каждый вопрос утверждает второй сотрудник, прежде чем он попадёт в вариант."),
            ("Честный рейтинг","Места по классам — по баллам, затем по точности; перед публикацией их утверждает второй сотрудник."),
            ("Сертификаты, которые можно проверить","На каждом сертификате есть QR-код, открывающий публичную страницу с подтверждением подлинности."),
            ("Портал для школ","Школы загружают списки классов из Excel, регистрируют учеников и печатают пропуски на экзамен.")],
  stepsTitle="С чего начинается партнёрство",
  steps=[("Отправьте заявку","Расскажите, кто вы и где работаете, с помощью формы ниже."),
         ("Знакомство","Обсуждаем ваши планы, учеников и подходящие для них конкурсы."),
         ("Согласование","Вместе письменно согласуем формат, даты, взносы и обязанности."),
         ("Запуск","Подключаем ваши школы к платформе и поддерживаем вас в первый день экзамена.")],
  formTitle="Расскажите о своей организации", formIntro="Мы читаем каждую заявку и отвечаем по электронной почте. Можно писать на своём языке.",
  form=dict(name="Ваше имя", organisation="Организация", country="Страна", type="Меня интересует",
            types=dict(country="Представительство в стране", schools="Зарубежные школы", organisations="Образовательная организация", sponsors="Спонсорство", other="Другое"),
            email="Email", phone="Телефон или WhatsApp (необязательно)", website="Сайт (необязательно)", message="Как вы хотели бы с нами сотрудничать?",
            privacy="Мы используем ваши данные только для ответа на эту заявку. Подробнее —", privacyLink="политика конфиденциальности",
            send="Отправить заявку", sending="Отправка…", sentTitle="Спасибо за интерес", sent="Наша команда ответит на указанный вами email."),
  faqTitle="Частые вопросы партнёров",
  faqs=[("Могут ли ученики за пределами Пакистана участвовать уже сейчас?","Да. Школы и родители из любой страны могут зарегистрироваться на онлайн-конкурсы, а ученики пишут их на ноутбуке, компьютере или планшете."),
        ("На каких языках проходят экзамены?","Экран экзамена работает на восьми языках. Язык вопросов согласуется для каждого конкурса."),
        ("Как устроены взносы и оплата?","Размер взноса, валюта и способы оплаты согласуются с каждым партнёром. Онлайн-оплата на платформе пока настраивается."),
        ("Нужна ли партнёрам своя техническая база?","Нет. Партнёры и их школы пользуются платформой EEA в обычном браузере.")]))

KEYS = ["country", "schools", "organisations", "sponsors"]
EN_MSGS = C['en']['msgs']

def js(v): return json.dumps(v, ensure_ascii=False)

for lang, c in C.items():
    path = f'/home/claude/eea-platform/src/i18n/dictionaries/{lang}.ts'
    s = open(path).read()
    if '  partners: {' in s:
        print('skip', lang); continue
    t, d = c['meta']
    s = s.replace('    refunds: { title: ', f'    partners: {{ title: {js(t)}, description: {js(d)} }},\n    refunds: {{ title: ', 1)
    nav_t, nav_h = c['nav']
    s = re.sub(r'(\n  nav: \{\n(?:.*\n)*?)(  \},\n)', lambda m: m.group(1) + f'    partners: {js(nav_t)},\n    partnersHint: {js(nav_h)},\n' + m.group(2), s, count=1)
    s = re.sub(r'(\n  footer: \{\n(?:.*\n)*?)(  \},\n)', lambda m: m.group(1) + f'    partners: {js(c["footer"])},\n' + m.group(2), s, count=1)
    msgs = ''.join(f'    {js(k)}: {js(v)},\n' for k, v in zip(EN_MSGS, c['msgs']))
    s = s.replace('\n  messages: {\n', '\n  messages: {\n' + msgs, 1)
    p = c['p']
    lines = []
    for k in ['eyebrow','title','intro','cta','ctaSecondary','ringLabel','typesTitle','typesIntro']: lines.append(f'    {k}: {js(p[k])},')
    lines.append('    types: [')
    for key, (title, text, pts) in zip(KEYS, p['types']): lines.append(f'      {{ key: {js(key)}, title: {js(title)}, text: {js(text)}, points: {js(pts)} }},')
    lines.append('    ],')
    for k in ['platformTitle','platformIntro']: lines.append(f'    {k}: {js(p[k])},')
    lines.append('    platform: [' + ', '.join(f'{{ title: {js(a)}, text: {js(b)} }}' for a, b in p['platform']) + '],')
    lines.append(f'    stepsTitle: {js(p["stepsTitle"])},')
    lines.append('    steps: [' + ', '.join(f'{{ title: {js(a)}, text: {js(b)} }}' for a, b in p['steps']) + '],')
    for k in ['formTitle','formIntro']: lines.append(f'    {k}: {js(p[k])},')
    f = p['form']
    lines.append('    form: {')
    for k, v in f.items():
        lines.append(f'      {k}: {js(v)},')
    lines.append('    },')
    lines.append(f'    faqTitle: {js(p["faqTitle"])},')
    lines.append('    faqs: [' + ', '.join(f'{{ q: {js(a)}, a: {js(b)} }}' for a, b in p['faqs']) + '],')
    block = '  partners: {\n' + '\n'.join(lines) + '\n  },\n\n'
    s = s.replace('\n  register: {\n', '\n' + block + '  register: {\n', 1)
    open(path, 'w').write(s)
    print('ok', lang)
