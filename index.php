<?php
ob_start();
session_start();
// ── Session Timeout (2h) ─────────────────────────────────
if(isset($_SESSION['last_active']) && (time()-$_SESSION['last_active']) > 7200) {
    session_destroy(); session_start();
}
$_SESSION['last_active'] = time();
// ── Security Headers ──────────────────────────────────────
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// ============================================================
// Language System — AR / FR / EN
// ============================================================
$lang  = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'ar');
if (!in_array($lang, ['ar','fr','en'])) $lang = 'ar';
if (isset($_GET['lang'])) $_SESSION['lang'] = $lang;
$isRTL = ($lang === 'ar');
$dir   = $isRTL ? 'rtl' : 'ltr';

$T = [
// ─── NAV ───────────────────────────────────────────────────────────────
'nav_home'      =>['ar'=>'الرئيسية',       'fr'=>'Accueil',              'en'=>'Home'],
'nav_reports'   =>['ar'=>'البلاغات',        'fr'=>'Signalements',         'en'=>'Reports'],
'nav_map'       =>['ar'=>'الخريطة',         'fr'=>'Carte',                'en'=>'Map'],
'nav_new'       =>['ar'=>'بلاغ جديد',       'fr'=>'Nouveau signalement',  'en'=>'New Report'],
'nav_mine'      =>['ar'=>'بلاغاتي',         'fr'=>'Mes signalements',     'en'=>'My Reports'],
'nav_login'     =>['ar'=>'دخول',            'fr'=>'Connexion',            'en'=>'Login'],
'nav_register'  =>['ar'=>'تسجيل',           'fr'=>"S'inscrire",           'en'=>'Register'],
'nav_admin'     =>['ar'=>'مسؤول',           'fr'=>'Admin',                'en'=>'Admin'],
'nav_panel'     =>['ar'=>'لوحة التحكم',     'fr'=>'Tableau de bord',      'en'=>'Dashboard'],
'nav_logout'    =>['ar'=>'خروج',            'fr'=>'Déconnexion',          'en'=>'Logout'],
// ─── HERO ──────────────────────────────────────────────────────────────
'hero_title'    =>['ar'=>'منصة الإبلاغ الذكي عن مشاكل الأحياء',
                   'fr'=>'Plateforme Intelligente de Signalement Urbain',
                   'en'=>'Smart Neighborhood Issue Reporting Platform'],
'hero_sub'      =>['ar'=>'أبلغ عن مشكلة في حيّك بضغطة واحدة وتابع حلّها في الوقت الحقيقي',
                   'fr'=>'Signalez un problème dans votre quartier en un clic et suivez sa résolution en temps réel',
                   'en'=>'Report a problem in your neighborhood in one click and track its resolution in real time'],
'hero_btn_new'  =>['ar'=>'🚀 أضف بلاغاً الآن',    'fr'=>'🚀 Ajouter un signalement',   'en'=>'🚀 Add a Report Now'],
'hero_btn_mine' =>['ar'=>'📁 بلاغاتي',             'fr'=>'📁 Mes signalements',         'en'=>'📁 My Reports'],
'hero_btn_reg'  =>['ar'=>'📝 سجّل الآن — مجاناً',  'fr'=>"📝 S'inscrire — Gratuit",     'en'=>'📝 Sign Up — Free'],
'hero_btn_view' =>['ar'=>' عرض البلاغات',        'fr'=>' Voir les signalements',    'en'=>' Browse Reports'],
// ─── STATS ─────────────────────────────────────────────────────────────
'stat_total'    =>['ar'=>'إجمالي البلاغات', 'fr'=>'Total signalements',   'en'=>'Total Reports'],
'stat_pending'  =>['ar'=>'قيد الانتظار',    'fr'=>'En attente',           'en'=>'Pending'],
'stat_process'  =>['ar'=>'قيد المعالجة',    'fr'=>'En traitement',        'en'=>'In Progress'],
'stat_resolved' =>['ar'=>'تم الحل',         'fr'=>'Résolus',              'en'=>'Resolved'],
// ─── HOW IT WORKS ──────────────────────────────────────────────────────
'how_title'     =>['ar'=>'كيف تعمل المنصة؟', 'fr'=>'Comment ça marche ?', 'en'=>'How It Works'],
'how1_t'        =>['ar'=>'سجّل حسابك',       'fr'=>'Créez votre compte',  'en'=>'Create Your Account'],
'how1_d'        =>['ar'=>'أنشئ حساباً مجانياً خلال ثوانٍ بالبريد وكلمة المرور',
                   'fr'=>'Créez un compte gratuit en quelques secondes',
                   'en'=>'Create a free account in seconds with your email and password'],
'how2_t'        =>['ar'=>'أرسل بلاغاً',     'fr'=>'Envoyez un signalement', 'en'=>'Submit a Report'],
'how2_d'        =>['ar'=>'صوّر المشكلة وحدد موقعها على الخريطة وأرسل',
                   'fr'=>'Photographiez le problème, localisez-le et envoyez',
                   'en'=>'Photo the problem, pin it on the map and submit'],
'how3_t'        =>['ar'=>'تابع وتلقَّ إشعارات', 'fr'=>'Suivez & recevez des notifications', 'en'=>'Track & Get Notified'],
'how3_d'        =>['ar'=>'ستصلك إشعارات داخلية عند أي تحديث لبلاغك',
                   'fr'=>'Recevez des notifications à chaque mise à jour',
                   'en'=>'Receive in-app notifications on every update to your report'],
'how4_t'        =>['ar'=>'البلدية تتدخل',   'fr'=>'La mairie intervient',  'en'=>'Municipality Acts'],
'how4_d'        =>['ar'=>'يصل البلاغ مع الصور والموقع للجهة المعنية',
                   'fr'=>'Le signalement avec photos et localisation est transmis aux autorités',
                   'en'=>'The report with photos and location is forwarded to the relevant authority'],
// ─── CATEGORIES ────────────────────────────────────────────────────────
'cat_title'     =>['ar'=>'أنواع البلاغات',  'fr'=>'Types de signalements', 'en'=>'Report Types'],
'cat_road'      =>['ar'=>'حفر وطرق',        'fr'=>'Routes & nids-de-poule','en'=>'Roads & Potholes'],
'cat_lighting'  =>['ar'=>'إنارة معطلة',     'fr'=>'Éclairage défaillant',  'en'=>'Street Lighting'],
'cat_waste'     =>['ar'=>'نفايات',          'fr'=>'Déchets',               'en'=>'Waste & Garbage'],
'cat_water'     =>['ar'=>'تسرب مياه',       'fr'=>"Fuite d'eau",           'en'=>'Water Leak'],
'cat_other'     =>['ar'=>'أخرى',            'fr'=>'Autre',                 'en'=>'Other'],
// ─── STATUSES ──────────────────────────────────────────────────────────
'st_pending'    =>['ar'=>'قيد الانتظار',    'fr'=>'En attente',            'en'=>'Pending'],
'st_processing' =>['ar'=>'قيد المعالجة',    'fr'=>'En traitement',         'en'=>'In Progress'],
'st_resolved'   =>['ar'=>'محلولة',          'fr'=>'Résolue',               'en'=>'Resolved'],
// ─── REPORTS PAGE ──────────────────────────────────────────────────────
'rp_title'      =>['ar'=>'جميع البلاغات',   'fr'=>'Tous les signalements', 'en'=>'All Reports'],
'rp_sub'        =>['ar'=>'تصفح البلاغات وصوّت على المشاكل التي تواجهها',
                   'fr'=>'Parcourez les signalements et votez pour les problèmes que vous rencontrez',
                   'en'=>'Browse reports and vote for problems you also face'],
'rp_search'     =>['ar'=>'ابحث...',         'fr'=>'Rechercher...',         'en'=>'Search...'],
'rp_all_st'     =>['ar'=>'كل الحالات',      'fr'=>'Tous les statuts',      'en'=>'All Statuses'],
'rp_all_cat'    =>['ar'=>'كل الأنواع',      'fr'=>'Tous les types',        'en'=>'All Types'],
'rp_filter'     =>['ar'=>'تصفية',           'fr'=>'Filtrer',               'en'=>'Filter'],
'rp_reset'      =>['ar'=>'إعادة',           'fr'=>'Réinitialiser',         'en'=>'Reset'],
'rp_details'    =>['ar'=>'تفاصيل',          'fr'=>'Détails',               'en'=>'Details'],
'rp_voted'      =>['ar'=>'✅ صوّتت بالفعل', 'fr'=>'✅ Déjà voté',          'en'=>'✅ Already Voted'],
'rp_vote'       =>['ar'=>'👍 أواجه نفس المشكلة','fr'=>'👍 Je rencontre ce problème','en'=>'👍 I Face This Too'],
'rp_empty'      =>['ar'=>'لا توجد بلاغات مطابقة','fr'=>'Aucun signalement trouvé','en'=>'No reports found'],
'rp_view_map'   =>['ar'=>'🗺️ عرض الموقع على الخريطة','fr'=>'🗺️ Voir sur la carte','en'=>'🗺️ View on Map'],
// ─── NEW REPORT ────────────────────────────────────────────────────────
'nr_title'      =>['ar'=>'إضافة بلاغ جديد', 'fr'=>'Ajouter un signalement',    'en'=>'Add New Report'],
'nr_sub'        =>['ar'=>'أخبرنا عن المشكلة وسنوصلها للجهة المعنية',
                   'fr'=>'Décrivez le problème, nous le transmettrons aux autorités',
                   'en'=>'Describe the problem and we will forward it to the right authority'],
'nr_back'       =>['ar'=>'← العودة',        'fr'=>'← Retour',              'en'=>'← Back'],
'nr_f_title'    =>['ar'=>'📝 عنوان المشكلة *','fr'=>'📝 Titre du problème *','en'=>'📝 Issue Title *'],
'nr_ph_title'   =>['ar'=>'مثال: حفرة كبيرة في الطريق',
                   'fr'=>'Ex: Grande nid-de-poule sur la route principale',
                   'en'=>'E.g: Large pothole on the main road'],
'nr_f_cat'      =>['ar'=>'🏷️ نوع المشكلة *', 'fr'=>'🏷️ Type de problème *', 'en'=>'🏷️ Issue Type *'],
'nr_f_wilaya'   =>['ar'=>'🗺️ الولاية *',     'fr'=>'🗺️ Wilaya *',           'en'=>'🗺️ Wilaya *'],
'nr_f_commune'  =>['ar'=>'🏘️ البلدية / الحي *','fr'=>'🏘️ Commune / Quartier *','en'=>'🏘️ Commune / District *'],
'nr_ph_commune' =>['ar'=>'باب الوادي...',    'fr'=>'Bab El Oued...',        'en'=>'Bab El Oued...'],
'nr_f_desc'     =>['ar'=>'📋 وصف المشكلة *', 'fr'=>'📋 Description du problème *','en'=>'📋 Problem Description *'],
'nr_ph_desc'    =>['ar'=>'اشرح المشكلة: مكانها، مدتها، خطورتها...',
                   'fr'=>'Décrivez le problème: lieu, durée, gravité...',
                   'en'=>'Describe the issue: location, duration, severity...'],
'nr_f_map'      =>['ar'=>'📍 الموقع على الخريطة','fr'=>'📍 Localisation sur la carte','en'=>'📍 Location on Map'],
'nr_optional'   =>['ar'=>'اختياري',          'fr'=>'Optionnel',             'en'=>'Optional'],
'nr_gps'        =>['ar'=>'📡 موقعي الحالي',  'fr'=>'📡 Ma position GPS',    'en'=>'📡 Use My GPS'],
'nr_map_hint'   =>['ar'=>'أو اضغط على الخريطة','fr'=>'Ou cliquez sur la carte','en'=>'Or click on the map'],
'nr_map_none'   =>['ar'=>'🗺️ لم يُحدَّد موقع بعد — اضغط على الخريطة',
                   'fr'=>"🗺️ Aucune position — cliquez sur la carte",
                   'en'=>'🗺️ No location set — click on the map'],
'nr_map_drag'   =>['ar'=>'اسحب العلامة لضبط الموقع',
                   'fr'=>'Faites glisser le marqueur pour ajuster',
                   'en'=>'Drag the marker to fine-tune the location'],
'nr_f_img'      =>['ar'=>'🖼️ الصور',         'fr'=>'🖼️ Photos',             'en'=>'🖼️ Photos'],
'nr_img_hint'   =>['ar'=>'حتى 6 صور — اختياري','fr'=>"Jusqu'à 6 photos — Optionnel",'en'=>'Up to 6 photos — Optional'],
'nr_drop'       =>['ar'=>'اضغط أو اسحب الصور هنا','fr'=>'Cliquez ou déposez des photos ici','en'=>'Click or drag photos here'],
'nr_img_types'  =>['ar'=>'JPG · PNG · WEBP — حتى 6 صور','fr'=>'JPG · PNG · WEBP — max 6 photos','en'=>'JPG · PNG · WEBP — max 6 photos'],
'nr_submit'     =>['ar'=>'✅ إرسال البلاغ',  'fr'=>'✅ Envoyer le signalement','en'=>'✅ Submit Report'],
'nr_cancel'     =>['ar'=>'إلغاء',            'fr'=>'Annuler',               'en'=>'Cancel'],
// ─── MY REPORTS ────────────────────────────────────────────────────────
'mr_title'      =>['ar'=>'بلاغاتي',          'fr'=>'Mes signalements',      'en'=>'My Reports'],
'mr_sub'        =>['ar'=>'جميع البلاغات التي أرسلتها','fr'=>'Tous vos signalements envoyés','en'=>'All your submitted reports'],
'mr_new'        =>['ar'=>'➕ بلاغ جديد',     'fr'=>'➕ Nouveau signalement', 'en'=>'➕ New Report'],
'mr_total'      =>['ar'=>'إجمالي بلاغاتي',  'fr'=>'Total de mes signalements','en'=>'Total My Reports'],
'mr_empty'      =>['ar'=>'لم ترسل أي بلاغ بعد','fr'=>'Aucun signalement envoyé pour le moment','en'=>'No reports submitted yet'],
'mr_first'      =>['ar'=>'➕ أرسل أول بلاغ', 'fr'=>'➕ Envoyer mon premier signalement','en'=>'➕ Send My First Report'],
// ─── DETAIL PAGE ───────────────────────────────────────────────────────
'dt_comments'   =>['ar'=>'💬 التعليقات',     'fr'=>'💬 Commentaires',       'en'=>'💬 Comments'],
'dt_no_cmt'     =>['ar'=>'لا توجد تعليقات بعد. كن الأول!',
                   'fr'=>'Aucun commentaire. Soyez le premier !',
                   'en'=>'No comments yet. Be the first!'],
'dt_add_cmt'    =>['ar'=>'أضف تعليقاً',     'fr'=>'Ajouter un commentaire', 'en'=>'Add a Comment'],
'dt_official'   =>['ar'=>'رد رسمي 🛡️',      'fr'=>'Réponse officielle 🛡️',  'en'=>'Official Reply 🛡️'],
'dt_ph_cmt'     =>['ar'=>'اكتب تعليقك هنا...','fr'=>'Écrivez votre commentaire...','en'=>'Write your comment here...'],
'dt_send_cmt'   =>['ar'=>'💬 إرسال التعليق', 'fr'=>'💬 Envoyer',            'en'=>'💬 Post Comment'],
'dt_login_cmt'  =>['ar'=>'سجّل الدخول',      'fr'=>'Connectez-vous',        'en'=>'Log in'],
'dt_login_cmt2' =>['ar'=>'للإضافة تعليق',    'fr'=>'pour commenter',        'en'=>'to add a comment'],
'dt_votes'      =>['ar'=>'أصوات',            'fr'=>'votes',                 'en'=>'votes'],
'dt_cmts'       =>['ar'=>'تعليقات',          'fr'=>'commentaires',          'en'=>'comments'],
'dt_back'       =>['ar'=>'← العودة للبلاغات','fr'=>'← Retour aux signalements','en'=>'← Back to Reports'],
'dt_vote_btn'   =>['ar'=>'👍 أواجه نفس المشكلة','fr'=>'👍 Je rencontre ce problème','en'=>'👍 I Face This Too'],
'dt_voted_btn'  =>['ar'=>'✅ صوّتت بالفعل',  'fr'=>'✅ Déjà voté',           'en'=>'✅ Already Voted'],
// ─── MAP ───────────────────────────────────────────────────────────────
'map_title'     =>['ar'=>'🗺️ خريطة البلاغات','fr'=>'🗺️ Carte des signalements','en'=>'🗺️ Reports Map'],
'map_sub'       =>['ar'=>'عرض جميع البلاغات على الخريطة',
                   'fr'=>'Affichage de tous les signalements sur la carte',
                   'en'=>'All reports displayed on the interactive map'],
'map_located'   =>['ar'=>'بلاغ بموقع محدد',  'fr'=>'signalement(s) localisé(s)','en'=>'located report(s)'],
// ─── PROFILE ───────────────────────────────────────────────────────────
'pf_title'      =>['ar'=>'👤 الملف الشخصي', 'fr'=>'👤 Profil',              'en'=>'👤 My Profile'],
'pf_sub'        =>['ar'=>'معلوماتك الشخصية وإحصائياتك',
                   'fr'=>'Vos informations et statistiques',
                   'en'=>'Your personal info and statistics'],
'pf_since'      =>['ar'=>'عضو منذ',          'fr'=>'Membre depuis',         'en'=>'Member since'],
'pf_my_rep'     =>['ar'=>'بلاغاتي',          'fr'=>'Mes signalements',      'en'=>'My Reports'],
'pf_resolved'   =>['ar'=>'تم حلها',          'fr'=>'Résolus',               'en'=>'Resolved'],
'pf_comments'   =>['ar'=>'تعليقاتي',         'fr'=>'Mes commentaires',      'en'=>'My Comments'],
'pf_chg_pass'   =>['ar'=>'🔒 تغيير كلمة المرور','fr'=>'🔒 Changer le mot de passe','en'=>'🔒 Change Password'],
'pf_old_pass'   =>['ar'=>'كلمة المرور الحالية','fr'=>'Mot de passe actuel', 'en'=>'Current Password'],
'pf_new_pass'   =>['ar'=>'كلمة المرور الجديدة','fr'=>'Nouveau mot de passe','en'=>'New Password'],
'pf_new_pass2'  =>['ar'=>'تأكيد الجديدة',    'fr'=>'Confirmer le nouveau',  'en'=>'Confirm New Password'],
'pf_save'       =>['ar'=>'🔒 حفظ كلمة المرور','fr'=>'🔒 Enregistrer',       'en'=>'🔒 Save Password'],
// ─── LOGIN / REGISTER ──────────────────────────────────────────────────
'lg_title'      =>['ar'=>'تسجيل الدخول',    'fr'=>'Connexion',             'en'=>'Sign In'],
'lg_sub'        =>['ar'=>'مرحباً بعودتك إلى بلّغ+','fr'=>'Bon retour sur Balligh+','en'=>'Welcome back to Balligh+'],
'lg_email'      =>['ar'=>'البريد الإلكتروني','fr'=>'Adresse e-mail',        'en'=>'Email Address'],
'lg_pass'       =>['ar'=>'كلمة المرور',      'fr'=>'Mot de passe',          'en'=>'Password'],
'lg_btn'        =>['ar'=>'🔑 دخول',          'fr'=>'🔑 Se connecter',       'en'=>'🔑 Sign In'],
'lg_no_acc'     =>['ar'=>'ليس لديك حساب؟',  'fr'=>'Pas encore de compte ?','en'=>"Don't have an account?"],
'lg_reg_now'    =>['ar'=>'سجّل الآن',        'fr'=>'Inscrivez-vous',        'en'=>'Sign up now'],
'lg_demo'       =>['ar'=>'حسابات تجريبية:',  'fr'=>'Comptes de démonstration :','en'=>'Demo accounts:'],
'lg_need'       =>['ar'=>'يجب تسجيل الدخول لإرسال بلاغ جديد.',
                   'fr'=>'Vous devez vous connecter pour envoyer un signalement.',
                   'en'=>'You must be logged in to submit a new report.'],
'rg_title'      =>['ar'=>'إنشاء حساب جديد', 'fr'=>'Créer un compte',       'en'=>'Create Account'],
'rg_sub'        =>['ar'=>'انضم إلى منصة بلّغ+ مجاناً','fr'=>'Rejoignez la plateforme Balligh+ gratuitement','en'=>'Join Balligh+ for free'],
'rg_name'       =>['ar'=>'الاسم الكامل *',   'fr'=>'Nom complet *',         'en'=>'Full Name *'],
'rg_email'      =>['ar'=>'البريد الإلكتروني *','fr'=>'E-mail *',            'en'=>'Email *'],
'rg_pass'       =>['ar'=>'كلمة المرور *',    'fr'=>'Mot de passe *',        'en'=>'Password *'],
'rg_pass_hint'  =>['ar'=>'6 أحرف على الأقل', 'fr'=>'Min. 6 caractères',    'en'=>'At least 6 characters'],
'rg_pass2'      =>['ar'=>'تأكيد كلمة المرور *','fr'=>'Confirmer le mot de passe *','en'=>'Confirm Password *'],
'rg_btn'        =>['ar'=>'📝 إنشاء الحساب',  'fr'=>'📝 Créer le compte',    'en'=>'📝 Create Account'],
'rg_have_acc'   =>['ar'=>'لديك حساب؟',       'fr'=>'Déjà un compte ?',      'en'=>'Already have an account?'],
'rg_login'      =>['ar'=>'سجّل الدخول',      'fr'=>'Se connecter',          'en'=>'Sign in'],
// ─── ADMIN ─────────────────────────────────────────────────────────────
'adm_title'     =>['ar'=>'🛡️ لوحة تحكم المسؤول','fr'=>'🛡️ Tableau de bord Admin','en'=>'🛡️ Admin Dashboard'],
'adm_sub'       =>['ar'=>'إدارة كاملة للمنصة والبلاغات والمستخدمين',
                   'fr'=>'Gestion complète de la plateforme',
                   'en'=>'Full management of the platform, reports and users'],
'adm_logout'    =>['ar'=>'🚪 تسجيل الخروج',  'fr'=>'🚪 Déconnexion',        'en'=>'🚪 Logout'],
'adm_users'     =>['ar'=>'👥 المستخدمون',    'fr'=>'👥 Utilisateurs',        'en'=>'👥 Users'],
'adm_name'      =>['ar'=>'الاسم',            'fr'=>'Nom',                   'en'=>'Name'],
'adm_email'     =>['ar'=>'البريد',           'fr'=>'E-mail',                'en'=>'Email'],
'adm_joined'    =>['ar'=>'تاريخ الانضمام',   'fr'=>"Date d'inscription",    'en'=>'Joined'],
'adm_rep_col'   =>['ar'=>'البلاغات',         'fr'=>'Signalements',          'en'=>'Reports'],
'adm_title_col' =>['ar'=>'العنوان',          'fr'=>'Titre',                 'en'=>'Title'],
'adm_citizen'   =>['ar'=>'المواطن',          'fr'=>'Citoyen',               'en'=>'Citizen'],
'adm_location'  =>['ar'=>'الموقع',           'fr'=>'Localisation',          'en'=>'Location'],
'adm_photos'    =>['ar'=>'صور',              'fr'=>'Photos',                'en'=>'Photos'],
'adm_map_btn'   =>['ar'=>'خريطة',            'fr'=>'Carte',                 'en'=>'Map'],
'adm_votes'     =>['ar'=>'أصوات',            'fr'=>'Votes',                 'en'=>'Votes'],
'adm_cmts'      =>['ar'=>'تعليقات',          'fr'=>'Commentaires',          'en'=>'Comments'],
'adm_status'    =>['ar'=>'الحالة',           'fr'=>'Statut',                'en'=>'Status'],
'adm_action'    =>['ar'=>'إجراء',            'fr'=>'Action',                'en'=>'Action'],
'adm_monthly'   =>['ar'=>'📈 البلاغات حسب الشهر','fr'=>'📈 Signalements par mois','en'=>'📈 Reports by Month'],
'adm_by_cat'    =>['ar'=>'🥧 البلاغات حسب النوع','fr'=>'🥧 Signalements par type','en'=>'🥧 Reports by Type'],
'adm_rate'      =>['ar'=>'معدل الحل',        'fr'=>'Taux de résolution',    'en'=>'Resolution Rate'],
'adm_breakdown' =>['ar'=>'📊 توزيع البلاغات حسب النوع','fr'=>'📊 Répartition par type','en'=>'📊 Breakdown by Type'],
'adm_search'    =>['ar'=>'🔍 ابحث...',       'fr'=>'🔍 Rechercher...',       'en'=>'🔍 Search...'],
'adm_view_map'  =>['ar'=>'🗺️ الخريطة',       'fr'=>'🗺️ Carte',              'en'=>'🗺️ Map'],
'adm_reports'   =>['ar'=>'البلاغات',         'fr'=>'Signalements',          'en'=>'Reports'],
'adm_del_ok'    =>['ar'=>'حذف البلاغ؟',     'fr'=>'Supprimer ce signalement ?','en'=>'Delete this report?'],
'adm_no_rep'    =>['ar'=>'لا توجد بلاغات',  'fr'=>'Aucun signalement',     'en'=>'No reports found'],
'adm_login_t'   =>['ar'=>'دخول المسؤول',     'fr'=>'xion Admin',       'en'=>'Admin Login'],
'adm_login_s'   =>['ar'=>'لوحة تحكم مسؤول المنصة','fr'=>'Tableau de bord de la plateforme','en'=>'Platform Admin Dashboard'],
'adm_login_btn' =>['ar'=>' دخول',          'fr'=>' Connexion',          'en'=>' Sign In'],
'adm_demo_pass' =>['ar'=>'كلمة المرور التجريبية:','fr'=>'Mot de passe de démo :','en'=>'Demo password:'],
// ─── NOTIFICATIONS ─────────────────────────────────────────────────────
'notif_title'   =>['ar'=>'🔔 الإشعارات',    'fr'=>'🔔 Notifications',       'en'=>'🔔 Notifications'],
'notif_mark'    =>['ar'=>'تحديد الكل كمقروء','fr'=>'Tout marquer comme lu', 'en'=>'Mark all as read'],
'notif_empty'   =>['ar'=>'🔕 لا توجد إشعارات','fr'=>'🔕 Aucune notification','en'=>'🔕 No notifications'],
'notif_loading' =>['ar'=>'جاري التحميل...',  'fr'=>'Chargement...',         'en'=>'Loading...'],
// ─── GPS / TOAST ───────────────────────────────────────────────────────
'gps_no'        =>['ar'=>'GPS غير مدعوم',    'fr'=>'GPS non supporté',      'en'=>'GPS not supported'],
'gps_finding'   =>['ar'=>'جاري التحديد...',  'fr'=>'Localisation en cours...','en'=>'Locating...'],
'gps_ok'        =>['ar'=>'✅ تم تحديد موقعك!','fr'=>'✅ Position trouvée !', 'en'=>'✅ Location found!'],
'gps_err'       =>['ar'=>'❌ تعذّر تحديد الموقع','fr'=>'❌ Impossible de localiser','en'=>'❌ Could not get location'],
'toast_read'    =>['ar'=>'✅ تم تحديد الكل كمقروء','fr'=>'✅ Tout marqué comme lu','en'=>'✅ All marked as read'],
// ─── ERRORS ────────────────────────────────────────────────────────────
'err_fields'    =>['ar'=>'يرجى ملء جميع الحقول.','fr'=>'Veuillez remplir tous les champs.','en'=>'Please fill in all required fields.'],
'err_mismatch'  =>['ar'=>'كلمتا المرور غير متطابقتين.','fr'=>'Les mots de passe ne correspondent pas.','en'=>'Passwords do not match.'],
'err_short'     =>['ar'=>'كلمة المرور يجب أن تكون 6 أحرف على الأقل.','fr'=>'Mot de passe trop court (min. 6 caractères).','en'=>'Password must be at least 6 characters.'],
'err_email'     =>['ar'=>'البريد الإلكتروني مستخدم بالفعل.','fr'=>'Cet e-mail est déjà utilisé.','en'=>'This email is already in use.'],
'err_login'     =>['ar'=>'البريد أو كلمة المرور غير صحيحة.','fr'=>'E-mail ou mot de passe incorrect.','en'=>'Incorrect email or password.'],
'err_admin'     =>['ar'=>'كلمة المرور غير صحيحة.','fr'=>'Mot de passe incorrect.','en'=>'Incorrect password.'],
'err_old_pass'  =>['ar'=>'كلمة المرور الحالية غير صحيحة.','fr'=>'Mot de passe actuel incorrect.','en'=>'Current password is incorrect.'],
// ─── PRIORITY / HISTORY / CSV ──────────────────────────────────────────
'priority'      =>['ar'=>'الأولوية',         'fr'=>'Priorité',             'en'=>'Priority'],
'pri_urgent'    =>['ar'=>'🔴 عاجل',          'fr'=>'🔴 Urgent',            'en'=>'🔴 Urgent'],
'pri_normal'    =>['ar'=>'🟡 عادي',          'fr'=>'🟡 Normal',            'en'=>'🟡 Normal'],
'pri_low'       =>['ar'=>'🟢 منخفض',         'fr'=>'🟢 Faible',            'en'=>'🟢 Low'],
'history'       =>['ar'=>'📜 سجل التغييرات', 'fr'=>'📜 Historique',        'en'=>'📜 History'],
'history_empty' =>['ar'=>'لا يوجد سجل بعد', 'fr'=>'Aucun historique',     'en'=>'No history yet'],
'csv_export'    =>['ar'=>'⬇️ تصدير CSV',     'fr'=>'⬇️ Exporter CSV',      'en'=>'⬇️ Export CSV'],
'ok_sent'       =>['ar'=>'تم إرسال بلاغك بنجاح!','fr'=>'Votre signalement a été envoyé avec succès !','en'=>'Your report was submitted successfully!'],
'ok_status'     =>['ar'=>'تم تحديث الحالة.',  'fr'=>'Statut mis à jour.',    'en'=>'Status updated.'],
'ok_deleted'    =>['ar'=>'تم حذف البلاغ.',   'fr'=>'Signalement supprimé.', 'en'=>'Report deleted.'],
'ok_pass'       =>['ar'=>'تم تغيير كلمة المرور بنجاح!','fr'=>'Mot de passe modifié avec succès !','en'=>'Password changed successfully!'],
'ok_welcome'    =>['ar'=>'🎉 مرحباً بك في منصة بلّغ+! يمكنك الآن إرسال بلاغاتك.',
                   'fr'=>'🎉 Bienvenue sur Balligh+ ! Vous pouvez maintenant soumettre vos signalements.',
                   'en'=>'🎉 Welcome to Balligh+! You can now submit your reports.'],
// ─── CTA / MISC ────────────────────────────────────────────────────────
'cta_title'     =>['ar'=>'جاهز لتحسين حيّك؟','fr'=>'Prêt à améliorer votre quartier ?','en'=>'Ready to Improve Your Neighborhood?'],
'cta_sub'       =>['ar'=>'انضم لآلاف المواطنين ويجعل مدينتك أفضل',
                   'fr'=>"Rejoignez des milliers de citoyens pour une ville meilleure",
                   'en'=>'Join thousands of citizens making their city a better place'],
'cta_btn'       =>['ar'=>'انضم الآن مجاناً ←','fr'=>'Rejoindre gratuitement ←','en'=>'Join Free Now ←'],
'cta_btn2'      =>['ar'=>'➕ أضف بلاغاً ←',  'fr'=>'➕ Ajouter un signalement ←','en'=>'➕ Add a Report ←'],
'latest'        =>['ar'=>'آخر البلاغات',     'fr'=>'Derniers signalements', 'en'=>'Latest Reports'],
'footer'        =>['ar'=>'منصة الإبلاغ الذكي عن مشاكل الأحياء',
                   'fr'=>'Plateforme intelligente de signalement urbain',
                   'en'=>'Smart Neighborhood Issue Reporting Platform'],
'all_filter'    =>['ar'=>'كل الحالات',       'fr'=>'Tous les statuts',      'en'=>'All Statuses'],
'all_cats'      =>['ar'=>'كل الأنواع',       'fr'=>'Tous les types',        'en'=>'All Types'],
'reports_count' =>['ar'=>'البلاغات',         'fr'=>'Signalements',          'en'=>'Reports'],
'no_reports'    =>['ar'=>'لا توجد بلاغات مطابقة','fr'=>'Aucun signalement trouvé','en'=>'No reports found'],
'view_location' =>['ar'=>'🗺️ عرض الموقع',    'fr'=>'🗺️ Voir la position',   'en'=>'🗺️ View Location'],
'details_cmts'  =>['ar'=>'تفاصيل وتعليقات',  'fr'=>'Détails et commentaires','en'=>'Details & Comments'],
];

// ── Helper functions ──────────────────────────────────────────
function T($k){ global $T,$lang; return $T[$k][$lang] ?? $T[$k]['ar'] ?? $k; }
function LU($extra=''){ global $lang; $p=$_GET; $p['lang']=$lang; if($extra){parse_str($extra,$x); $p=array_merge($p,$x);} return '?'.http_build_query($p); }
function LP($url){ global $lang; $s=strpos($url,'?')===false?'?':'&'; return $url.$s.'lang='.$lang; }

// ============================================================
// FILE STORAGE
// ============================================================
$dataFile    = 'reports.json';
$usersFile   = 'users.json';
$notifFile   = 'notifications.json';
$commentsFile= 'comments.json';
$uploadDir   = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

function loadJSON($f, $d=[]) {
    if (!file_exists($f)) file_put_contents($f, json_encode($d, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
    $r = json_decode(file_get_contents($f), true);
    return is_array($r) ? $r : $d;
}
function saveJSON($f, $d) {
    file_put_contents($f, json_encode(array_values($d), JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
}
function saveJSONAssoc($f, $d) {
    file_put_contents($f, json_encode($d, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
}

// ── push notification to a specific user or 'admin' ──────────
function pushNotif($file, $target, $type, $title, $body, $rid=null) {
    $arr = loadJSON($file, []);
    array_unshift($arr, [
        'id'       => uniqid('n_',true),
        'target'   => $target,   // 'admin' | user_id
        'type'     => $type,
        'title'    => $title,
        'body'     => $body,
        'reportId' => $rid,
        'read'     => false,
        'date'     => date('Y-m-d H:i'),
    ]);
    $arr = array_slice($arr,0,200);
    file_put_contents($file, json_encode($arr, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
}

// ── Sample data ───────────────────────────────────────────────
$sampleUsers = [
    ['id'=>'u1','name'=>'أحمد بن علي','email'=>'ahmed@example.com','password'=>password_hash('citizen1',PASSWORD_DEFAULT),'role'=>'citizen','joined'=>'2026-01-10'],
    ['id'=>'u2','name'=>'فاطمة زهراء','email'=>'fatima@example.com','password'=>password_hash('citizen2',PASSWORD_DEFAULT),'role'=>'citizen','joined'=>'2026-02-05'],
];
$sampleReports = [
    ['id'=>'r1','userId'=>'u1','title'=>'حفرة كبيرة في الطريق','category'=>'road','wilaya'=>'الجزائر','commune'=>'باب الوادي','status'=>'processing','date'=>'2025-03-15','votes'=>12,'votedBy'=>[],'description'=>'حفرة خطيرة تسبب حوادث للسيارات في الطريق الرئيسي','lat'=>36.7752,'lng'=>3.0584,'images'=>[]],
    ['id'=>'r2','userId'=>'u2','title'=>'عمود إنارة معطل','category'=>'lighting','wilaya'=>'وهران','commune'=>'السانيا','status'=>'pending','date'=>'2025-03-18','votes'=>5,'votedBy'=>[],'description'=>'الشارع مظلم ليلاً مما يشكل خطراً على المشاة','lat'=>35.6987,'lng'=>-0.6349,'images'=>[]],
    ['id'=>'r3','userId'=>'u1','title'=>'تراكم النفايات','category'=>'waste','wilaya'=>'الجزائر','commune'=>'الحراش','status'=>'resolved','date'=>'2025-03-10','votes'=>23,'votedBy'=>[],'description'=>'تم حل المشكلة بعد تدخل البلدية','lat'=>36.7200,'lng'=>3.1500,'images'=>[]],
    ['id'=>'r4','userId'=>'u2','title'=>'تسرب مياه في الشارع','category'=>'water','wilaya'=>'قسنطينة','commune'=>'المنصورة','status'=>'pending','date'=>'2025-03-20','votes'=>8,'votedBy'=>[],'description'=>'تسرب مستمر منذ أسبوع يتسبب في أضرار','lat'=>36.3650,'lng'=>6.6147,'images'=>[]],
    ['id'=>'r5','userId'=>'u1','title'=>'شجرة مقطوعة تعيق المرور','category'=>'other','wilaya'=>'بجاية','commune'=>'أميزور','status'=>'processing','date'=>'2025-03-17','votes'=>3,'votedBy'=>[],'description'=>'شجرة سقطت بسبب الرياح وتعيق الطريق','lat'=>36.6400,'lng'=>4.9000,'images'=>[]],
];

$users   = loadJSON($usersFile,   $sampleUsers);
$reports = loadJSON($dataFile,    $sampleReports);
$notifs  = loadJSON($notifFile,   []);
$comments= loadJSON($commentsFile,[]);

// ── Helper ───────────────────────────────────────────────────
function getUserById($users,$id){ foreach($users as $u) if($u['id']===$id) return $u; return null; }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function currentUser($users){ if(!isset($_SESSION['uid'])) return null; return getUserById($users,$_SESSION['uid']); }
function isAdmin(){ return isset($_SESSION['is_admin']) && $_SESSION['is_admin']; }
function myNotifs($notifs,$target){ return array_values(array_filter($notifs,fn($n)=>$n['target']===$target)); }
function unreadCount($notifs,$target){
    return count(array_filter($notifs, fn($n) =>
        ($n['target'] ?? null) === $target && empty($n['read'])
    ));
}
$page   = $_GET['page']  ?? 'home';
$msg    = '';
$err    = '';
$me     = currentUser($users);

// ============================================================
// ACTION HANDLERS
// ============================================================

// ── Citizen Register ─────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['do_register'])) {
    $name  = trim($_POST['name']??'');
    $email = strtolower(trim($_POST['email']??''));
    $pass  = $_POST['password']??'';
    $pass2 = $_POST['password2']??'';
    if (!$name||!$email||!$pass) { $err=T('err_fields'); $page='register'; }
    elseif ($pass!==$pass2) { $err=T('err_mismatch'); $page='register'; }
    elseif (strlen($pass)<6) { $err=T('err_short'); $page='register'; }
    elseif (array_filter($users,fn($u)=>$u['email']===$email)) { $err=T('err_email'); $page='register'; }
    else {
        $nu=['id'=>'u'.time(),'name'=>htmlspecialchars($name),'email'=>$email,'password'=>password_hash($pass,PASSWORD_DEFAULT),'role'=>'citizen','joined'=>date('Y-m-d')];
        $users[]=$nu; saveJSON($usersFile,$users);
        $_SESSION['uid']=$nu['id']; $me=$nu;
        pushNotif($notifFile,'admin','new_user',T('nav_admin').' جديد',"انضم {$nu['name']} إلى المنصة");
        header('Location: ?page=home&lang='.$lang.'&welcome=1'); exit;
    }
}

// ── Citizen Login ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['do_login'])) {
    $email = strtolower(trim($_POST['email']??''));
    $pass  = $_POST['password']??'';
    $found = null;
    foreach ($users as $u) if($u['email']===$email) { $found=$u; break; }
    if (!$found||!password_verify($pass,$found['password'])) { $err=T('err_login'); $page='login'; }
    elseif ($found['banned']??false) { $err=$lang==='fr'?'Ce compte est suspendu.':($lang==='en'?'This account has been suspended.':'هذا الحساب موقوف من قبل المسؤول.'); $page='login'; }
    else { $_SESSION['uid']=$found['id']; header('Location: ?page=home&lang='.$lang); exit; }
}

// ── Admin Login ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['do_admin_login'])) {
    if ($_POST['password']==='admin123') { $_SESSION['is_admin']=true; header('Location: ?page=admin&lang='.$lang); exit; }
    else { $err=T('err_admin'); $page='admin_login'; }
}

// ── Logout ────────────────────────────────────────────────────
if (isset($_GET['logout'])) {
    $savedLang = $_SESSION['lang'] ?? $lang;
    session_destroy();
    header('Location: ?page=home&lang=' . $savedLang);
    exit;
}

// ── Submit Report ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['submit_report'])) {
    if (!$me) { header('Location: ?page=login&lang='.$lang.'&next=new_report'); exit; }
    $title = htmlspecialchars(trim($_POST['title']??''));
    $cat   = htmlspecialchars($_POST['category']??'road');
    $wil   = htmlspecialchars($_POST['wilaya']??'');
    $comm  = htmlspecialchars(trim($_POST['commune']??''));
    $desc  = htmlspecialchars(trim($_POST['description']??''));
    $lat   = (float)($_POST['lat']??0);
    $lng   = (float)($_POST['lng']??0);
    if (!$title||!$comm||!$desc) { $err=T('err_fields'); $page='new_report'; }
    else {
        $imgs=[];
        if (!empty($_FILES['images']['name'][0])) {
            foreach($_FILES['images']['tmp_name'] as $i=>$tmp) {
                if($tmp&&$_FILES['images']['error'][$i]===0) {
                    $ext=strtolower(pathinfo($_FILES['images']['name'][$i],PATHINFO_EXTENSION));
                    if(in_array($ext,['jpg','jpeg','png','webp','gif'])) {
                        $fn='img_'.time().'_'.$i.'.'.$ext;
                        if(move_uploaded_file($tmp,$uploadDir.$fn)) $imgs[]=$uploadDir.$fn;
                    }
                }
            }
        }
        // ── Reference number: YEAR/CODE_WILAYA/SEQUENCE ──────────
        $wCode  = $wilayaCodes[$wil] ?? '00';
        $seqNum = count(array_filter($reports,fn($r)=>isset($r['wilaya'])&&$r['wilaya']===$wil)) + 1;
        $refNum = date('Y').'/'.$wCode.'/'.str_pad($seqNum,4,'0',STR_PAD_LEFT);
        $r=['id'=>'r'.time(),'userId'=>$me['id'],'refNum'=>$refNum,'title'=>$title,'category'=>$cat,'wilaya'=>$wil,'commune'=>$comm,'status'=>'pending','priority'=>'normal','date'=>date('Y-m-d'),'votes'=>0,'votedBy'=>[],'description'=>$desc,'lat'=>$lat,'lng'=>$lng,'images'=>$imgs,'history'=>[['date'=>date('Y-m-d H:i'),'from'=>null,'to'=>'pending','by'=>$me['id']]]];
        array_unshift($reports,$r); saveJSON($dataFile,$reports);
        pushNotif($notifFile,'admin','new_report','📋 '.T('nav_new'),"المواطن {$me['name']} أرسل: {$title}",$r['id']);
        pushNotif($notifFile,$me['id'],'report_sent',T('ok_sent'),"{$title}",$r['id']);
        $msg=T('ok_sent'); $page='my_reports';
    }
}

// ── Update Report Status (admin) ─────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_status']) && isAdmin()) {
    $id=$_POST['report_id']; $ns=$_POST['status'];
    $np=$_POST['priority']??null;
    $sl=['pending'=>T('st_pending'),'processing'=>T('st_processing'),'resolved'=>T('st_resolved').' ✅'];
    foreach($reports as &$r) {
        if($r['id']===$id) {
            // ── History entry ──────────────────────────────
            if(!isset($r['history'])) $r['history']=[];
            if($r['status']!==$ns) {
                $r['history'][]=['date'=>date('Y-m-d H:i'),'from'=>$r['status'],'to'=>$ns,'by'=>'admin'];
                $oldOwner=$r['userId'];
                pushNotif($notifFile,$oldOwner,'status_update','🔄 '.T('adm_status'),"{$r['title']}: {$sl[$ns]}",$id);
                pushNotif($notifFile,'admin','status_update','🔄 '.T('adm_status'),"{$r['title']} → {$sl[$ns]}",$id);
                $r['status']=$ns;
            }
            // ── Priority update ────────────────────────────
            if($np && in_array($np,['urgent','normal','low'])) $r['priority']=$np;
            break;
        }
    }
    saveJSON($dataFile,$reports); $msg=T('ok_status'); $page='admin';
}

// ── CSV Export ────────────────────────────────────────────────
if (isset($_GET['export_csv']) && isAdmin()) {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="balligh_reports_'.date('Y-m-d').'.csv"');
    echo "\xEF\xBB\xBF"; // BOM for Excel UTF-8
    $cols = ['ID','Title','Category','Wilaya','Commune','Status','Priority','Date','Votes','Description'];
    echo implode(',', $cols)."\n";
    foreach($reports as $r) {
        $row = [
            $r['id'],
            '"'.str_replace('"','""',$r['title']).'"',
            '"'.($categories[$r['category']??'']['label']??'').'"',
            '"'.($r['wilaya']??'').'"',
            '"'.($r['commune']??'').'"',
            '"'.($statuses[$r['status']??'']['label']??'').'"',
            '"'.($r['priority']??'normal').'"',
            $r['date'],
            $r['votes']??0,
            '"'.str_replace('"','""',$r['description']??'').'"',
        ];
        echo implode(',', $row)."\n";
    }
    exit;
}

// ── Add Comment ───────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_comment'])) {
    $rid  = $_POST['report_id']??'';
    $text = htmlspecialchars(trim($_POST['comment_text']??''));
    $isAdm= isAdmin();
    if (!$me && !$isAdm) { header('Location: ?page=login&lang='.$lang); exit; }
    if ($text && $rid) {
        $c=['id'=>'c'.time().rand(10,99),'reportId'=>$rid,'authorId'=>$isAdm?'admin':$me['id'],'authorName'=>$isAdm?'المسؤول 🛡️':$me['name'],'isAdmin'=>$isAdm,'text'=>$text,'date'=>date('Y-m-d H:i')];
        $comments[]=$c; saveJSON($commentsFile,$comments);
        // notify
        $rpt=null; foreach($reports as $r) if($r['id']===$rid){$rpt=$r;break;}
        if($rpt) {
            if($isAdm) {
                pushNotif($notifFile,$rpt['userId'],'comment','💬 '.T('dt_official'),"{$rpt['title']}",$rid);
            } else {
                pushNotif($notifFile,'admin','comment','💬 '.T('dt_add_cmt'),"{$me['name']}: {$rpt['title']}",$rid);
            }
        }
    }
    header('Location: ?page=report_detail&lang='.$lang.'&id='.$rid); exit;
}

// ── Vote ──────────────────────────────────────────────────────
if (isset($_GET['vote'])) {
    if(!$me){header('Location: ?page=login');exit;}
    $id=$_GET['vote'];
    foreach($reports as &$r){
        if($r['id']===$id){
            if(!in_array($me['id'],$r['votedBy']??[])){
                $r['votes']++; $r['votedBy'][]=$me['id'];
                pushNotif($notifFile,$r['userId'],'vote','👍 '.T('rp_vote'),"{$r['title']} ({$r['votes']})",$id);
            }
            break;
        }
    }
    saveJSON($dataFile,$reports); header('Location: ?page=reports&lang='.$lang); exit;
}

// ── Delete report (admin) ─────────────────────────────────────
if (isset($_GET['delete']) && isAdmin()) {
    $reports=array_filter($reports,fn($r)=>$r['id']!=$_GET['delete']);
    saveJSON($dataFile,$reports); header('Location: ?page=admin&lang='.$lang.'&msg='.urlencode(T('ok_deleted'))); exit;
}

// ── Ban / Unban user (admin) ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['toggle_ban']) && isAdmin()) {
    $uid = $_POST['user_id'] ?? '';
    foreach($users as &$u) {
        if($u['id']===$uid) { $u['banned'] = !($u['banned']??false); break; }
    }
    saveJSON($usersFile,$users);
    header('Location: ?page=admin&lang='.$lang.'&msg='.urlencode(T('ok_status'))); exit;
}

// ── Delete user (admin) ───────────────────────────────────────
if (isset($_GET['delete_user']) && isAdmin()) {
    $uid = $_GET['delete_user'];
    $users   = array_filter($users,   fn($u)=>$u['id']!==$uid);
    $reports = array_filter($reports, fn($r)=>($r['userId']??null)!==$uid);
    saveJSON($usersFile,$users); saveJSON($dataFile,$reports);
    header('Location: ?page=admin&lang='.$lang.'&msg='.urlencode($lang==='fr'?'Utilisateur supprimé.':($lang==='en'?'User deleted.':'تم حذف المستخدم.'))); exit;
}

// ── Delete comment (admin) ────────────────────────────────────
if (isset($_GET['delete_comment']) && isAdmin()) {
    $cid = $_GET['delete_comment'];
    $comments = array_filter(loadJSON($commentsFile,[]), fn($c)=>($c['id']??null)!==$cid);
    saveJSON($commentsFile,$comments);
    header('Location: ?page=admin&lang='.$lang.'&msg='.urlencode($lang==='fr'?'Commentaire supprimé.':($lang==='en'?'Comment deleted.':'تم حذف التعليق.'))); exit;
}

// ── AJAX ──────────────────────────────────────────────────────
if (isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    $tgt = isAdmin() ? 'admin' : ($me?$me['id']:null);
    if (!$tgt) { echo json_encode([]); exit; }
    if ($_GET['ajax']==='notifs') { echo json_encode(myNotifs(loadJSON($notifFile,[]),$tgt)); exit; }
    if ($_GET['ajax']==='mark_read') {
        $arr=loadJSON($notifFile,[]); foreach($arr as &$n) if($n['target']===$tgt) $n['read']=true;
        file_put_contents($notifFile,json_encode($arr,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT));
        echo json_encode(['ok'=>true]); exit;
    }
}

if (isset($_GET['msg'])) $msg=urldecode($_GET['msg']);

// ── 404 header (before any HTML output) ──────────────────────
$validPages = ['home','citizen','reports','report_detail','new_report','my_reports','profile','map_all','login','admin_login','admin','register'];
if (!in_array($page, $validPages)) {
    header("HTTP/1.0 404 Not Found");
}

// ============================================================
// SHARED DATA
// ============================================================
$categories=[
    'road'    =>['label'=>T('cat_road'),    'icon'=>'🛣️','color'=>'#FF6B35'],
    'lighting'=>['label'=>T('cat_lighting'),'icon'=>'💡','color'=>'#F5A623'],
    'waste'   =>['label'=>T('cat_waste'),   'icon'=>'🗑️','color'=>'#4CAF50'],
    'water'   =>['label'=>T('cat_water'),   'icon'=>'💧','color'=>'#2196F3'],
    'other'   =>['label'=>T('cat_other'),   'icon'=>'📋','color'=>'#9C27B0'],
];
$statuses=[
    'pending'   =>['label'=>T('st_pending'),   'color'=>'#FF9800','bg'=>'#FFF3E0'],
    'processing'=>['label'=>T('st_processing'),'color'=>'#2196F3','bg'=>'#E3F2FD'],
    'resolved'  =>['label'=>T('st_resolved'),  'color'=>'#4CAF50','bg'=>'#E8F5E9'],
];
// 58 ولاية مع الرمز والبلديات الرئيسية
$wilayatData=[
  ['code'=>'01','name'=>'أدرار',          'communes'=>['أدرار','رقان','تيمياوين','أولف','تيمقطن','شروين','فنوغيل','زاوية كنتة']],
  ['code'=>'02','name'=>'الشلف',          'communes'=>['الشلف','تنس','أم الدروع','بني حواء','الكريمية','بوقادير','الحجاج','حرشون']],
  ['code'=>'03','name'=>'الأغواط',        'communes'=>['الأغواط','حاسي الرمل','قصر الحيران','عين ماضي','آفلو','سيدي مخلوف']],
  ['code'=>'04','name'=>'أم البواقي',     'communes'=>['أم البواقي','عين البيضاء','عين مليلة','عين الفكرون','سوق نعمان','ضلعة']],
  ['code'=>'05','name'=>'باتنة',          'communes'=>['باتنة','عين توتة','تيمقاد','مروانة','بريكة','أريس','نقاوس','لمباركية']],
  ['code'=>'06','name'=>'بجاية',          'communes'=>['بجاية','أميزور','سيدي عيش','البرج','أقبو','الفلاي','تاوريرت','شميني']],
  ['code'=>'07','name'=>'بسكرة',          'communes'=>['بسكرة','سيدي عقبة','زريبة الوادي','طولقة','أوماش','الحاجب','مشونش']],
  ['code'=>'08','name'=>'بشار',           'communes'=>['بشار','تاغيت','بني عباس','العبادلة','كنادسة','مرمول','إقلي']],
  ['code'=>'09','name'=>'البليدة',        'communes'=>['البليدة','الأربعاء','بوفاريك','بني مراد','شريعة','موزاية','بوينان','مفتاح']],
  ['code'=>'10','name'=>'البويرة',        'communes'=>['البويرة','عين بسام','سور الغزلان','أقبيل','الأخضرية','حيزر','أعمر']],
  ['code'=>'11','name'=>'تمنراست',        'communes'=>['تمنراست','عين صالح','إن گر','عين قزام','فوقرت']],
  ['code'=>'12','name'=>'تبسة',           'communes'=>['تبسة','الشريعة','بئر العاتر','بئر مقدم','الونزة','العقلة','المزرعة']],
  ['code'=>'13','name'=>'تلمسان',         'communes'=>['تلمسان','مغنية','الغزوات','سبدو','بني صاف','حمام بوغرارة','رمشي']],
  ['code'=>'14','name'=>'تيارت',          'communes'=>['تيارت','سوق إثنين','فرندة','قصر الشلالة','رحوية','مشرة الصفاء']],
  ['code'=>'15','name'=>'تيزي وزو',       'communes'=>['تيزي وزو','عزازقة','درع الميزان','بني دوالة','لربعاء نايث إراثن','الأربعاء نايث إراثن','عين الحمام']],
  ['code'=>'16','name'=>'الجزائر',        'communes'=>['باب الوادي','القصبة','الحراش','بابا حسن','بوزريعة','الدار البيضاء','حيدرة','بن عكنون','العاشور','دراريا','برج الكيفان','المحمدية','الرويبة','رغاية']],
  ['code'=>'17','name'=>'الجلفة',         'communes'=>['الجلفة','عين وسارة','مسعد','حاسي بحبح','بنهار','الإدريسية']],
  ['code'=>'18','name'=>'جيجل',           'communes'=>['جيجل','الميلية','تكسنة','الشقفة','عين مابا','قاوس','القنار']],
  ['code'=>'19','name'=>'سطيف',           'communes'=>['سطيف','عين أزال','بوقاعة','العلمة','عين الكبيرة','قجال','برج زمورة','أيت نواس']],
  ['code'=>'20','name'=>'سعيدة',          'communes'=>['سعيدة','عين الحجر','يوب','سيدي أحمد','مولاي لرباح','عين سلطان']],
  ['code'=>'21','name'=>'سكيكدة',         'communes'=>['سكيكدة','عنابة','القل','عزابة','فيلفيلة','أم الطوب','بن عزوز']],
  ['code'=>'22','name'=>'سيدي بلعباس',    'communes'=>['سيدي بلعباس','معسكر','تلاغ','رأس الماء','مشرية','تلمسان']],
  ['code'=>'23','name'=>'عنابة',          'communes'=>['عنابة','سرايدي','البوني','برحال','الشطايبي','عين الباردة','عين صفرة']],
  ['code'=>'24','name'=>'قالمة',          'communes'=>['قالمة','بوشقوف','النشيمة','عين أرنات','عين البيضاء','الروم','بلخير']],
  ['code'=>'25','name'=>'قسنطينة',        'communes'=>['قسنطينة','المنصورة','عين عبيد','حامة بوزيان','ديدوش مراد','الخروب','عين سمارة']],
  ['code'=>'26','name'=>'المدية',         'communes'=>['المدية','كافور','بني سليمان','بوعيش','شنيور','عزيزة','الأربعاء']],
  ['code'=>'27','name'=>'مستغانم',        'communes'=>['مستغانم','عين تادلس','حاجادج','سيدي علي','مزغران','عشعاشة']],
  ['code'=>'28','name'=>'المسيلة',        'communes'=>['المسيلة','بوسعادة','سيدي عيسى','عين الملح','مقرة','برهوم','سيدي عامر']],
  ['code'=>'29','name'=>'معسكر',          'communes'=>['معسكر','بوهني','غريس','سيق','المحمدية','تيزي']],
  ['code'=>'30','name'=>'ورقلة',          'communes'=>['ورقلة','حاسي مسعود','النقوسة','تقرت','عين البيضاء','الرويسات','سيدي خويلد']],
  ['code'=>'31','name'=>'وهران',          'communes'=>['وهران','عين الترك','السانيا','أرزيو','بطيوة','مرسى الحجاج','الكرمة','بئر الجير']],
  ['code'=>'32','name'=>'البيض',          'communes'=>['البيض','العبيدية','بوعلام','الأبيض سيدي الشيخ','الشلالة','قصيبة']],
  ['code'=>'33','name'=>'إليزي',          'communes'=>['إليزي','دبدب','إن أميناس','برج عمر إدريس']],
  ['code'=>'34','name'=>'برج بوعريريج',   'communes'=>['برج بوعريريج','رأس الوادي','المنصورة','مناعة','البرج','قصر البخاري']],
  ['code'=>'35','name'=>'بومرداس',        'communes'=>['بومرداس','الثنية','خميس الخشنة','دلس','إسيقن','بودواو','تيجلابين']],
  ['code'=>'36','name'=>'الطارف',         'communes'=>['الطارف','بن مهيدي','عين الأسل','الذرعان','شط مالح','الشريعة']],
  ['code'=>'37','name'=>'تندوف',          'communes'=>['تندوف']],
  ['code'=>'38','name'=>'تيسمسيلت',       'communes'=>['تيسمسيلت','برهوم','الأيسر','الأربعاء','لازرو','بني شعيب']],
  ['code'=>'39','name'=>'الوادي',         'communes'=>['الوادي','الطالب العربي','ورماس','الرباح','البياضة','المقرن','حساني عبدالكريم']],
  ['code'=>'40','name'=>'خنشلة',          'communes'=>['خنشلة','بغاي','شلية','قايس','محمل','المحمل']],
  ['code'=>'41','name'=>'سوق أهراس',      'communes'=>['سوق أهراس','تاورة','مداوروش','سدراتة','الحنانشة','عين زانة']],
  ['code'=>'42','name'=>'تيبازة',         'communes'=>['تيبازة','الشرفة','الأصنام','سيدي راشد','بواسماعيل','القليعة','شرشال']],
  ['code'=>'43','name'=>'ميلة',           'communes'=>['ميلة','سيدي مروان','فرجيوة','تسالة','تاجنانت','أحمد راشدي','أولاد خلوف']],
  ['code'=>'44','name'=>'عين الدفلى',     'communes'=>['عين الدفلى','العطاف','الجمعة','خميس مليانة','الدمنة','تاشتة','حمام ريغة']],
  ['code'=>'45','name'=>'النعامة',        'communes'=>['النعامة','عين صفراء','المشرية','قصيبة','تيوت','جنين بورزق']],
  ['code'=>'46','name'=>'عين تموشنت',     'communes'=>['عين تموشنت','حمام بوحجر','بني صاف','العقيد لطفي','أولاد كيحل','سيدي بن عدة']],
  ['code'=>'47','name'=>'غرداية',         'communes'=>['غرداية','مليكة','العطف','بنورة','بريان','المنيعة','القرارة','زلفانة','أوقروت']],
  ['code'=>'48','name'=>'غليزان',         'communes'=>['غليزان','عين تادلس','رحوية','المصلحة','واد رهيو','بلعسل']],
  ['code'=>'49','name'=>'تيميمون',        'communes'=>['تيميمون','أولف','أوقروت','شروين','تلمين','قصر قدور']],
  ['code'=>'50','name'=>'برج باجي مختار', 'communes'=>['برج باجي مختار','عين غرارة','تيمياوين']],
  ['code'=>'51','name'=>'أولاد جلال',     'communes'=>['أولاد جلال','البسباس','الدوسن','سيدي خالد']],
  ['code'=>'52','name'=>'بني عباس',       'communes'=>['بني عباس','كنادسة','العبادلة','تاموس']],
  ['code'=>'53','name'=>'عين صالح',       'communes'=>['عين صالح','مرتجن','فوقرت','إن گر']],
  ['code'=>'54','name'=>'عين قزام',       'communes'=>['عين قزام','تاسيلي','بورج باجي']],
  ['code'=>'55','name'=>'توقرت',          'communes'=>['توقرت','المقارين','النزلة','تماسين','بهيمة','الزاوية العابدية']],
  ['code'=>'56','name'=>'جانت',           'communes'=>['جانت','إن أمقل']],
  ['code'=>'57','name'=>'المغير',         'communes'=>['المغير','الريان','جامعة','سيدي خليل']],
  ['code'=>'58','name'=>'المنيعة',        'communes'=>['المنيعة','حاسي الفحل','القرارة']],
];
$wilayat=array_column($wilayatData,'name');
$wilayaCodes=array_column($wilayatData,'code','name');
$wilayaCommunes=array_combine(
  array_column($wilayatData,'name'),
  array_column($wilayatData,'communes')
);

// ── AJAX: communes (يجب أن يكون بعد تعريف $wilayaCommunes) ───
if (isset($_GET['ajax']) && $_GET['ajax']==='communes') {
    header('Content-Type: application/json; charset=utf-8');
    $w = htmlspecialchars($_GET['wilaya'] ?? '');
    echo json_encode($wilayaCommunes[$w] ?? [], JSON_UNESCAPED_UNICODE);
    exit;
}

$total=$count=count($reports);
$pend =count(array_filter($reports,fn($r)=>$r['status']==='pending'));
$proc =count(array_filter($reports,fn($r)=>$r['status']==='processing'));
$resv =count(array_filter($reports,fn($r)=>$r['status']==='resolved'));
$resvPct=$total>0?round($resv/$total*100):0;

$myNotifCount = 0;
if ($me)    $myNotifCount = unreadCount($notifs,$me['id']);
if (isAdmin()) $myNotifCount = unreadCount($notifs,'admin');

$filterStatus=$_GET['status']??'all'; $filterCat=$_GET['cat']??'all'; $search=htmlspecialchars($_GET['q']??'');
$filtered=array_values(array_filter($reports,function($r)use($filterStatus,$filterCat,$search){
    if($filterStatus!=='all'&&$r['status']!==$filterStatus)return false;
    if($filterCat!=='all'&&$r['category']!==$filterCat)return false;
    if($search&&mb_strpos($r['title'].$r['commune'],$search)===false)return false;
    return true;
}));
?>
<!DOCTYPE html>
<html lang="<?=$lang?>" dir="<?=$dir?>" style="scroll-behavior:smooth;">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?=$lang==='fr'?'Plateforme intelligente de signalement urbain — signalez les problèmes de votre quartier':($lang==='en'?'Smart neighborhood issue reporting platform — report and track local problems':'منصة الإبلاغ الذكي عن مشاكل الأحياء — أبلغ وتابع مشاكل حيّك')?>">
<meta name="author" content="Balligh+ Team">
<meta property="og:title" content="بلّغ+ | Balligh+">
<meta property="og:description" content="<?=$lang==='fr'?'Signalez les problèmes de votre quartier':($lang==='en'?'Report neighborhood issues':'أبلغ عن مشاكل حيّك')?>">
<meta property="og:type" content="website">
<meta name="robots" content="index, follow">
<meta name="theme-color" content="#1C6EF2">
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%231C6EF2'/><text y='.9em' font-size='72' x='12'>🏘️</text></svg>">
<title><?=$lang==='fr'?'Balligh+ | Signalement Urbain':($lang==='en'?'Balligh+ | Neighborhood Reporting':'بلّغ+ | منصة الإبلاغ الذكي')?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&family=Cairo:wght@700;800&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css"/>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
/* ═══════════════════════════════════════════════════
   BALLIGH+ — Professional Design System v2
   ═══════════════════════════════════════════════════ */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}

:root{
  --p:#1C6EF2; --pd:#0D47A1; --pl:#4D94FF; --pu:#EBF2FF;
  --ac:#00C896; --acd:#00A07A;
  --ok:#10B981; --warn:#F59E0B; --err:#EF4444;
  --bg:#F0F4FA; --bg2:#E8EDF6;
  --w:#FFFFFF; --w2:#F7F9FC;
  --brd:#E2E8F0; --brd2:#CBD5E1;
  --txt:#0F172A; --txt2:#475569; --muted:#94A3B8;
  --sh0:0 1px 3px rgba(0,0,0,.06),0 1px 2px rgba(0,0,0,.04);
  --sh1:0 4px 16px rgba(15,23,42,.08),0 1px 4px rgba(15,23,42,.04);
  --sh2:0 8px 32px rgba(15,23,42,.12),0 2px 8px rgba(15,23,42,.06);
  --sh3:0 20px 60px rgba(15,23,42,.16),0 4px 16px rgba(15,23,42,.08);
  --r:14px; --r-sm:8px; --r-lg:20px; --r-xl:28px; --r-f:9999px;
}

body{font-family:<?=$isRTL?"'Tajawal',sans-serif":"'Outfit',sans-serif"?>;background:var(--bg);color:var(--txt);min-height:100vh;direction:<?=$dir?>;line-height:1.6;-webkit-font-smoothing:antialiased;}
a{text-decoration:none;color:inherit;}
::selection{background:rgba(28,110,242,.15);color:var(--txt);}
img{max-width:100%;display:block;}
button,input,select,textarea{font-family:inherit;}
::-webkit-scrollbar{width:6px;height:6px;}
::-webkit-scrollbar-thumb{background:var(--brd2);border-radius:99px;}

@keyframes loaderAnim{0%{width:0;opacity:1}85%{width:90%;opacity:1}100%{width:100%;opacity:0}}
@keyframes fadeUp{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-12px)}}
@keyframes ring{0%,100%{transform:rotate(0)}25%{transform:rotate(16deg)}50%{transform:rotate(-14deg)}75%{transform:rotate(8deg)}}
@keyframes pop{from{transform:scale(.88);opacity:0}to{transform:scale(1);opacity:1}}
@keyframes slideUp{from{transform:translateY(32px);opacity:0}to{transform:translateY(0);opacity:1}}
.fu{animation:fadeUp .5s cubic-bezier(.22,.68,0,1.2) both;}
.d1{animation-delay:.08s}.d2{animation-delay:.16s}.d3{animation-delay:.24s}.d4{animation-delay:.32s}

/* ── NAV ─────────────────────────────────── */
nav{background:rgba(255,255,255,.95);backdrop-filter:blur(20px);border-bottom:1px solid var(--brd);padding:0 28px;display:flex;align-items:center;justify-content:space-between;height:68px;position:sticky;top:0;z-index:200;}
.logo{display:flex;align-items:center;gap:10px;font-weight:800;font-size:19px;}
.logo-i{width:40px;height:40px;background:linear-gradient(135deg,var(--p),var(--pl));border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;box-shadow:0 4px 14px rgba(28,110,242,.35);}
.logo-v{font-size:10px;font-weight:700;letter-spacing:.5px;color:#fff;background:var(--ac);padding:2px 9px;border-radius:var(--r-f);}
.nav-r{display:flex;gap:4px;align-items:center;flex-wrap:wrap;}
.nb{background:none;color:var(--txt2);border:none;border-radius:var(--r-sm);padding:8px 14px;cursor:pointer;font-weight:600;font-size:14px;transition:all .18s;display:inline-flex;align-items:center;gap:6px;white-space:nowrap;min-height:44px;}
.nb:hover{background:var(--pu);color:var(--p);}
.nb.on{background:var(--p);color:#fff;box-shadow:0 3px 12px rgba(28,110,242,.3);}

/* ── LANG DROPDOWN ───────────────────────── */
.lang-drop{position:relative;}
.lang-drop-btn{
  display:flex;align-items:center;gap:7px;
  padding:7px 13px;border-radius:var(--r-sm);
  border:1.5px solid var(--brd);background:var(--w);
  cursor:pointer;font-size:13px;font-weight:600;
  color:var(--txt2);font-family:inherit;
  transition:all .18s;white-space:nowrap;
  min-width:110px;justify-content:space-between;
  min-height:44px;
}
.lang-drop-btn:hover{border-color:var(--p);color:var(--p);background:var(--pu);}
.lang-drop-btn.open{border-color:var(--p);color:var(--p);background:var(--pu);box-shadow:0 0 0 3px rgba(28,110,242,.1);}
.lang-chevron{transition:transform .22s;flex-shrink:0;color:var(--muted);}
.lang-chevron.open{transform:rotate(180deg);}
.lang-menu{
  position:absolute;top:calc(100% + 6px);
  <?=$isRTL?'left:0':'right:0'?>;
  min-width:160px;
  background:var(--w);border-radius:var(--r);
  box-shadow:var(--sh3);border:1px solid var(--brd);
  overflow:hidden;z-index:999;
  display:none;animation:pop .18s cubic-bezier(.22,.68,0,1.2);
}
.lang-menu.open{display:block;}
.lang-opt{
  display:flex;align-items:center;gap:10px;
  padding:11px 14px;font-size:14px;font-weight:500;
  color:var(--txt2);transition:background .15s;
  border-bottom:1px solid var(--brd);
}
.lang-opt:last-child{border-bottom:none;}
.lang-opt:hover{background:var(--pu);color:var(--p);}
.lang-opt.on{background:var(--pu);color:var(--p);font-weight:700;}
.lang-opt-flag{font-size:18px;line-height:1;flex-shrink:0;}
.lang-opt-name{flex:1;}

/* ── NOTIF BELL ──────────────────────────── */
.bell-btn{position:relative;cursor:pointer;background:none;border:none;font-size:20px;padding:8px;border-radius:var(--r-sm);transition:background .18s;line-height:1;color:var(--txt2);min-height:44px;min-width:44px;display:flex;align-items:center;justify-content:center;}
.bell-btn:hover{background:var(--pu);}
.bell-btn.ring{animation:ring .9s ease 1;}
.bell-dot{position:absolute;top:-1px;right:-1px;background:var(--err);color:white;border-radius:50%;width:17px;height:17px;font-size:9px;font-weight:800;display:flex;align-items:center;justify-content:center;border:2px solid white;}

/* ── NOTIF PANEL ─────────────────────────── */
.np{position:fixed;top:76px;<?=$isRTL?'left:20px':'right:20px'?>;width:360px;max-height:480px;background:white;border-radius:var(--r-lg);box-shadow:var(--sh3);z-index:500;display:none;animation:pop .2s cubic-bezier(.22,.68,0,1.2);border:1px solid var(--brd);overflow:hidden;}
.np.open{display:flex;flex-direction:column;}
.np-head{padding:16px 20px;border-bottom:1px solid var(--brd);display:flex;justify-content:space-between;align-items:center;background:var(--w2);flex-shrink:0;}
.np-head strong{font-size:15px;font-weight:700;}
.np-list{flex:1;overflow-y:auto;max-height:380px;}
.ni{padding:14px 20px;border-bottom:1px solid var(--w2);display:flex;gap:12px;cursor:default;transition:background .15s;}
.ni:hover{background:var(--w2);}
.ni.unread{background:linear-gradient(90deg,var(--pu) 0%,white 100%);}
.ni-dot{width:8px;height:8px;border-radius:50%;background:var(--p);flex-shrink:0;margin-top:6px;}
.ni-icon{font-size:22px;flex-shrink:0;line-height:1;margin-top:2px;}
.ni-title{font-weight:700;font-size:13px;}
.ni-body{font-size:12px;color:var(--txt2);margin-top:3px;line-height:1.5;}
.ni-date{font-size:11px;color:var(--muted);margin-top:4px;}
.np-empty{text-align:center;padding:40px 20px;color:var(--muted);}

/* ── BUTTONS ─────────────────────────────── */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 24px;border:none;border-radius:var(--r-sm);cursor:pointer;font-weight:700;font-size:14px;transition:all .2s;white-space:nowrap;min-height:44px;}
.btn:hover{transform:translateY(-1px);}
.btn:active{transform:translateY(0);}
.bp{background:linear-gradient(135deg,var(--p),var(--pl));color:white;box-shadow:0 4px 14px rgba(28,110,242,.35);}
.bp:hover{box-shadow:0 6px 20px rgba(28,110,242,.5);}
.bs{background:linear-gradient(135deg,var(--ac),var(--acd));color:white;box-shadow:0 4px 14px rgba(0,200,150,.3);}
.bs:hover{box-shadow:0 6px 20px rgba(0,200,150,.4);}
.bd{background:linear-gradient(135deg,#EF4444,#DC2626);color:white;box-shadow:0 4px 14px rgba(239,68,68,.25);}
.bg{background:var(--w2);color:var(--txt2);border:1px solid var(--brd);}
.bg:hover{background:var(--brd);color:var(--txt);}
.bsm{padding:7px 16px;font-size:13px;border-radius:var(--r-sm);min-height:36px;}
.bbl{width:100%;}

/* ── FORMS ───────────────────────────────── */
.fg{margin-bottom:20px;}
.fg label{display:block;font-weight:600;font-size:13px;color:var(--txt2);margin-bottom:7px;letter-spacing:.3px;}
.fc{width:100%;border:1.5px solid var(--brd);border-radius:var(--r-sm);padding:11px 14px;font-size:14px;color:var(--txt);background:var(--w);outline:none;transition:all .2s;direction:<?=$dir?>;min-height:44px;}
.fc:hover{border-color:var(--brd2);}
.fc:focus{border-color:var(--p);box-shadow:0 0 0 3px rgba(28,110,242,.12);}
textarea.fc{min-height:100px;resize:vertical;line-height:1.6;}
.fr{display:grid;grid-template-columns:1fr 1fr;gap:16px;}

/* ── CARDS ───────────────────────────────── */
.card{background:var(--w);border-radius:var(--r);padding:24px;box-shadow:var(--sh1);border:1px solid var(--brd);}
.stat-card{background:var(--w);border-radius:var(--r);padding:22px 20px;box-shadow:var(--sh1);display:flex;align-items:center;gap:16px;border:1px solid var(--brd);border-<?=$isRTL?'right':'left'?>:4px solid transparent;transition:transform .2s,box-shadow .2s;}
.stat-card:hover{transform:translateY(-2px);box-shadow:var(--sh2);}
.si{width:52px;height:52px;border-radius:var(--r-sm);display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;}
.sv{font-size:30px;font-weight:900;font-family:<?=$isRTL?"'Cairo',sans-serif":"'Outfit',sans-serif"?>;letter-spacing:-1px;}
.sl{font-size:12px;color:var(--muted);margin-top:3px;font-weight:500;}

/* ── REPORT CARD ─────────────────────────── */
.rc{background:var(--w);border-radius:var(--r);padding:22px;box-shadow:var(--sh1);border:1px solid var(--brd);transition:all .22s;display:flex;flex-direction:column;gap:12px;}
.rc:hover{transform:translateY(-3px);box-shadow:var(--sh2);border-color:rgba(28,110,242,.2);}
.rch{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;}
.rct{font-weight:700;font-size:15px;margin-bottom:4px;}
.rcl{font-size:12px;color:var(--muted);}
.rcd{font-size:13px;color:var(--txt2);line-height:1.7;}
.rcf{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;padding-top:10px;border-top:1px solid var(--brd);}

/* ── BADGE / CHIP ────────────────────────── */
.badge{display:inline-flex;align-items:center;gap:4px;border-radius:var(--r-f);padding:4px 12px;font-size:12px;font-weight:600;white-space:nowrap;}
.cat-chip{display:inline-flex;align-items:center;gap:6px;border-radius:var(--r-f);padding:8px 18px;font-weight:600;font-size:14px;border:1.5px solid;transition:all .2s;}

/* ── GALLERY ─────────────────────────────── */
.gal{display:flex;gap:8px;flex-wrap:wrap;}
.gal img{width:72px;height:72px;object-fit:cover;border-radius:var(--r-sm);cursor:pointer;border:2px solid var(--brd);transition:all .2s;}
.gal img:hover{transform:scale(1.07);border-color:var(--p);box-shadow:0 4px 14px rgba(28,110,242,.25);}
.gal-more{width:72px;height:72px;background:var(--w2);border-radius:var(--r-sm);display:flex;flex-direction:column;align-items:center;justify-content:center;font-size:12px;color:var(--txt2);cursor:pointer;border:2px dashed var(--brd2);font-weight:700;transition:all .2s;}
.gal-more:hover{border-color:var(--p);color:var(--p);background:var(--pu);}

/* ── LIGHTBOX ────────────────────────────── */
.lb{position:fixed;inset:0;background:rgba(0,0,0,.96);z-index:1000;display:none;flex-direction:column;align-items:center;justify-content:center;gap:18px;}
.lb.open{display:flex;animation:fadeIn .2s ease;}
.lb img{max-width:92vw;max-height:76vh;object-fit:contain;border-radius:var(--r);animation:pop .3s ease;}
.lb-nav{display:flex;gap:16px;align-items:center;}
.lb-nav button{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);color:white;font-size:20px;width:52px;height:52px;border-radius:50%;cursor:pointer;backdrop-filter:blur(12px);transition:all .2s;}
.lb-nav button:hover{background:rgba(255,255,255,.25);}
.lb-close{position:absolute;top:20px;<?=$isRTL?'right':'left'?>:20px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);color:white;font-size:18px;width:44px;height:44px;border-radius:50%;cursor:pointer;backdrop-filter:blur(12px);}
.lb-ctr{color:rgba(255,255,255,.6);font-size:13px;min-width:60px;text-align:center;font-weight:600;}
.lb-thumb{display:flex;gap:8px;max-width:90vw;overflow-x:auto;padding:4px 0;}
.lb-thumb img{width:52px;height:52px;object-fit:cover;border-radius:var(--r-sm);cursor:pointer;opacity:.45;border:2px solid transparent;transition:all .2s;}
.lb-thumb img.on{opacity:1;border-color:var(--pl);}

/* ── MAP ─────────────────────────────────── */
#map-picker{height:300px;border-radius:var(--r-sm);border:1.5px solid var(--brd);overflow:hidden;box-shadow:var(--sh0);}
.map-info{margin-top:8px;font-size:12px;color:var(--txt2);padding:10px 14px;background:var(--pu);border-radius:var(--r-sm);border:1px solid rgba(28,110,242,.15);}
.map-modal{position:fixed;inset:0;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);z-index:600;display:none;align-items:center;justify-content:center;padding:20px;}
.map-modal.open{display:flex;animation:fadeIn .2s ease;}
.mm-box{background:white;border-radius:var(--r-xl);overflow:hidden;max-width:640px;width:100%;box-shadow:var(--sh3);animation:pop .25s cubic-bezier(.22,.68,0,1.2);}
.mm-head{padding:18px 22px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--brd);background:var(--w2);}

/* ── UPLOAD ──────────────────────────────── */
.upzone{border:2px dashed var(--brd2);border-radius:var(--r);padding:32px 24px;text-align:center;background:var(--w2);cursor:pointer;transition:all .2s;}
.upzone:hover,.upzone.drag{border-color:var(--p);background:var(--pu);}
.up-previews{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;}
.pv-wrap{position:relative;width:80px;height:80px;}
.pv-wrap img{width:100%;height:100%;object-fit:cover;border-radius:var(--r-sm);border:2px solid var(--brd);}
.pv-rm{position:absolute;top:-6px;right:-6px;background:var(--err);color:white;border:2px solid white;border-radius:50%;width:20px;height:20px;font-size:10px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-weight:900;}

/* ── CAT RADIOS ──────────────────────────── */
.cat-rs{display:flex;gap:8px;flex-wrap:wrap;}
.cat-rs input{display:none;}
.cl{border-radius:var(--r-f);padding:8px 18px;cursor:pointer;font-size:13px;font-weight:600;border:1.5px solid;transition:all .2s;display:inline-flex;align-items:center;gap:6px;min-height:44px;}

/* ── TOAST ───────────────────────────────── */
.toast{position:fixed;bottom:80px;<?=$isRTL?'right:28px':'left:28px'?>;background:var(--txt);color:white;border-radius:var(--r);padding:14px 22px;font-weight:600;font-size:14px;z-index:999;display:none;gap:10px;align-items:center;box-shadow:var(--sh3);min-width:260px;border:1px solid rgba(255,255,255,.1);}
.toast.show{display:flex;animation:slideUp .35s cubic-bezier(.22,.68,0,1.2);}

/* ── ALERTS ──────────────────────────────── */
.alert{border-radius:var(--r-sm);padding:14px 18px;margin-bottom:22px;font-weight:600;font-size:14px;animation:fadeUp .3s ease;display:flex;align-items:center;gap:10px;}
.a-ok{background:#ECFDF5;color:#065F46;border:1px solid #6EE7B7;}
.a-err{background:#FEF2F2;color:#991B1B;border:1px solid #FCA5A5;}
.a-info{background:#EFF6FF;color:#1E40AF;border:1px solid #93C5FD;}

/* ── FILTERS BAR ─────────────────────────── */
.filters-bar{background:var(--w);border-radius:var(--r);padding:16px 20px;box-shadow:var(--sh1);display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:24px;border:1px solid var(--brd);}

/* ── GRIDS ───────────────────────────────── */
.g2{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px;}
.g3{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;}
.g4{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;}
.con{max-width:1140px;margin:0 auto;padding:36px 24px;}

/* ── HERO ────────────────────────────────── */
.hero{background:linear-gradient(135deg,#0D1B3E 0%,#0D47A1 45%,#1565C0 70%,#1976D2 100%);padding:90px 24px 120px;text-align:center;color:white;position:relative;overflow:hidden;}

/* ── PAGE HEADER ─────────────────────────── */
.ph{background:linear-gradient(135deg,#0D1B3E,var(--p));color:white;padding:36px 32px;border-radius:0 0 var(--r-xl) var(--r-xl);margin-bottom:32px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;box-shadow:0 8px 32px rgba(13,71,161,.3);}
.ph h1{font-size:24px;font-weight:800;font-family:<?=$isRTL?"'Cairo',sans-serif":"'Outfit',sans-serif"?>;}
.ph p{font-size:14px;opacity:.75;margin-top:5px;}

/* ── PROGRESS ────────────────────────────── */
.pw{background:var(--brd);border-radius:var(--r-f);height:10px;overflow:hidden;}
.pb{height:100%;border-radius:var(--r-f);background:linear-gradient(90deg,var(--ok),var(--ac));transition:width 1.2s cubic-bezier(.22,.68,0,1.2);}

/* ── TABLE ───────────────────────────────── */
.table-wrap{overflow-x:auto;border-radius:var(--r);border:1px solid var(--brd);}
table{width:100%;border-collapse:collapse;background:white;font-size:14px;}
thead tr{background:var(--w2);}
th,td{padding:14px 18px;text-align:<?=$isRTL?'right':'left'?>;border-bottom:1px solid var(--brd);}
th{font-weight:700;color:var(--txt2);font-size:12px;letter-spacing:.5px;}
tbody tr{transition:background .15s;}
tbody tr:hover td{background:var(--pu);}
tbody tr:last-child td{border-bottom:none;}

/* ── AUTH ────────────────────────────────── */
.login-wrap{min-height:calc(100vh - 68px);display:flex;align-items:center;justify-content:center;padding:24px;background:radial-gradient(ellipse at 30% 50%,rgba(28,110,242,.06),transparent 60%);}
.login-box{background:var(--w);border-radius:var(--r-xl);padding:44px 40px;max-width:440px;width:100%;box-shadow:var(--sh3);animation:fadeUp .45s ease;border:1px solid var(--brd);}
.login-logo{width:60px;height:60px;background:linear-gradient(135deg,var(--p),var(--pl));border-radius:var(--r);display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 20px;box-shadow:0 8px 24px rgba(28,110,242,.35);}
.login-box h2{font-size:24px;font-weight:800;text-align:center;margin-bottom:6px;}
.login-box .sub{text-align:center;color:var(--muted);font-size:14px;margin-bottom:28px;}
.demo-box{background:var(--w2);border-radius:var(--r-sm);padding:14px 16px;margin-top:16px;font-size:13px;color:var(--txt2);text-align:center;border:1px solid var(--brd);line-height:1.8;}

/* ── SECTION TITLE ───────────────────────── */
.st{font-size:clamp(22px,3.5vw,30px);font-weight:800;text-align:center;margin-bottom:32px;font-family:<?=$isRTL?"'Cairo',sans-serif":"'Outfit',sans-serif"?>;color:var(--txt);position:relative;display:inline-block;width:100%;}
.st::after{content:'';display:block;width:56px;height:4px;background:linear-gradient(90deg,var(--p),var(--ac));border-radius:var(--r-f);margin:12px auto 0;}

/* ── FEATURE CARDS ───────────────────────── */
.feat-card{background:var(--w);border-radius:var(--r);padding:28px 24px;text-align:center;box-shadow:var(--sh1);border:1px solid var(--brd);transition:all .25s;}
.feat-card:hover{transform:translateY(-4px);box-shadow:var(--sh2);border-color:rgba(28,110,242,.2);}
.feat-icon{width:60px;height:60px;border-radius:var(--r);background:var(--pu);display:flex;align-items:center;justify-content:center;font-size:28px;margin:0 auto 16px;border:1px solid rgba(28,110,242,.15);}

/* ── CTA ─────────────────────────────────── */
.cta{background:linear-gradient(135deg,#0D1B3E,#0D47A1 50%,#1565C0);border-radius:var(--r-xl);padding:56px 40px;text-align:center;color:white;position:relative;overflow:hidden;box-shadow:0 16px 48px rgba(13,71,161,.35);}

/* ── AVATAR ──────────────────────────────── */
.avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--p),var(--pl));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:14px;flex-shrink:0;box-shadow:0 2px 8px rgba(28,110,242,.3);}

/* ── COMMENTS ────────────────────────────── */
.comment{background:var(--w2);border-radius:var(--r-sm);padding:16px 18px;margin-bottom:12px;border:1px solid var(--brd);border-<?=$isRTL?'right':'left'?>:3px solid var(--p);}
.comment.admin-c{background:linear-gradient(135deg,#FFFBEB,#FEF9C3);border-color:#FDE68A;border-<?=$isRTL?'right':'left'?>-color:#F59E0B;}
.c-header{display:flex;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap;}
.c-name{font-weight:700;font-size:14px;}
.c-date{font-size:11px;color:var(--muted);}
.c-text{font-size:14px;color:var(--txt2);line-height:1.7;}

/* ── CHART ───────────────────────────────── */
.chart-wrap{position:relative;height:230px;}

/* ── EMPTY STATE ─────────────────────────── */
.empty{text-align:center;padding:64px 24px;color:var(--muted);}

/* ── FOOTER ──────────────────────────────── */
footer{text-align:center;padding:32px 24px;color:var(--muted);font-size:13px;border-top:1px solid var(--brd);margin-top:60px;background:var(--w);}
footer strong{color:var(--p);}

/* ── TABS ────────────────────────────────── */
.tabs{display:flex;gap:4px;background:var(--w2);border-radius:var(--r);padding:4px;margin-bottom:22px;border:1px solid var(--brd);overflow-x:auto;-webkit-overflow-scrolling:touch;}
.tab{flex:1;text-align:center;padding:9px 16px;border-radius:var(--r-sm);cursor:pointer;font-weight:600;font-size:14px;border:none;background:none;color:var(--txt2);transition:all .2s;white-space:nowrap;min-height:44px;}
.tab.on{background:white;color:var(--p);box-shadow:var(--sh1);}

/* ══════════════════════════════════════════════════
   RESPONSIVE — Tablet (≤ 1024px)
   ══════════════════════════════════════════════════ */
@media(max-width:1024px){
  .g3{grid-template-columns:repeat(auto-fill,minmax(260px,1fr));}
  .g4{grid-template-columns:repeat(auto-fill,minmax(200px,1fr));}
  .con{padding:28px 20px;}
}

/* ══════════════════════════════════════════════════
   RESPONSIVE — Mobile landscape / large phone (≤ 768px)
   ══════════════════════════════════════════════════ */
@media(max-width:768px){

  /* Layout */
  .con{padding:16px 14px;}
  .fr{grid-template-columns:1fr;}
  .g2{grid-template-columns:1fr 1fr;}
  .g3{grid-template-columns:1fr;}
  .g4{grid-template-columns:1fr 1fr;}

  /* Navigation */
  nav{padding:0 14px;height:60px;gap:8px;}
  .logo{font-size:16px;gap:8px;}
  .logo-i{width:34px;height:34px;font-size:17px;border-radius:10px;}
  .logo-v{display:none;}
  .nav-r{gap:2px;}
  .nb{padding:6px 10px;font-size:13px;}

  /* Notification panel — full width on mobile */
  .np{
    top:68px;
    left:8px !important;
    right:8px !important;
    width:auto;
    max-height:70vh;
    border-radius:var(--r);
  }

  /* Page header */
  .ph{
    padding:20px 16px;
    border-radius:0 0 var(--r) var(--r);
    margin-bottom:20px;
    flex-direction:column;
    align-items:flex-start;
    gap:12px;
  }
  .ph h1{font-size:20px;}

  /* Stat cards — shrink icon and value */
  .stat-card{padding:16px 14px;gap:12px;}
  .si{width:44px;height:44px;font-size:20px;}
  .sv{font-size:24px;}

  /* Report card */
  .rc{padding:16px;}
  .rch{flex-direction:column;gap:8px;}

  /* Auth */
  .login-box{padding:28px 20px;}
  .login-wrap{padding:16px;}

  /* CTA */
  .cta{padding:36px 20px;border-radius:var(--r-lg);}

  /* Hero */
  .hero{padding:52px 16px 72px;}

  /* Tabs — scrollable row instead of cramped equal widths */
  .tabs{
    flex-wrap:nowrap;
    overflow-x:auto;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;
    padding-bottom:2px;
  }
  .tabs::-webkit-scrollbar{display:none;}
  .tab{
    flex:0 0 auto;
    min-width:max-content;
    padding:9px 18px;
  }

  /* Filters bar — allow vertical stacking */
  .filters-bar{
    padding:12px 14px;
    gap:8px;
    margin-bottom:16px;
  }
  .filters-bar .fc{min-width:0;width:100%;}

  /* Table — tighter padding */
  th,td{padding:10px 12px;font-size:13px;}

  /* Gallery thumbnails — slightly smaller */
  .gal img,.gal-more{width:60px;height:60px;}

  /* Lightbox — stack nav below image */
  .lb{gap:12px;padding:16px;}
  .lb img{max-height:65vh;}
  .lb-nav button{width:44px;height:44px;font-size:18px;}
  .lb-thumb img{width:44px;height:44px;}
  .lb-close{top:12px;left:12px;}

  /* Map modal */
  .map-modal{padding:12px;}
  .mm-box{border-radius:var(--r-lg);}

  /* Toast — full width with margin */
  .toast{
    left:14px !important;
    right:14px !important;
    bottom:24px;
    min-width:0;
    width:calc(100% - 28px);
  }

  /* Upload zone */
  .upzone{padding:24px 16px;}

  /* Card */
  .card{padding:18px 16px;}

  /* Lang dropdown menu — align to edge on mobile */
  .lang-menu{
    left:0 !important;
    right:0 !important;
    min-width:unset;
    width:calc(100vw - 28px);
    max-width:260px;
  }

  /* Chart */
  .chart-wrap{height:180px;}

  /* Empty state */
  .empty{padding:40px 16px;}

  /* Footer */
  footer{padding:24px 16px;margin-top:40px;}
}

/* ══════════════════════════════════════════════════
   RESPONSIVE — Small phones (≤ 480px)
   ══════════════════════════════════════════════════ */
@media(max-width:480px){

  /* Single column grids */
  .g2{grid-template-columns:1fr;}
  .g4{grid-template-columns:1fr;}

  /* Stat card — horizontal layout still works, just tighter */
  .stat-card{padding:14px 12px;}
  .si{width:40px;height:40px;font-size:18px;}
  .sv{font-size:22px;}

  /* Full-width buttons in tight spots */
  .btn{width:100%;justify-content:center;}
  .btn+.btn{margin-top:8px;}

  /* Hide label text in nav buttons, keep icons */
  .nb-label{display:none;}

  /* Hero tighter */
  .hero{padding:40px 14px 56px;}

  /* Lang dropdown button — icon only on tiny screens */
  .lang-drop-btn{min-width:unset;padding:7px 10px;}

  /* Upload previews — smaller */
  .pv-wrap{width:66px;height:66px;}

  /* Category chips — smaller text */
  .cat-chip,.cl{padding:6px 14px;font-size:13px;}

  /* Card padding */
  .card{padding:14px 12px;}
  .rc{padding:14px;}

  /* Comments */
  .comment{padding:12px 14px;}

  /* Login */
  .login-box{padding:24px 16px;border-radius:var(--r-lg);}
  .login-logo{width:52px;height:52px;font-size:24px;}

  /* Table — very compact */
  th,td{padding:8px 10px;font-size:12px;}

  /* Section title */
  .st{margin-bottom:20px;}
}




/* ── HAMBURGER BUTTON ─────────────────── */
.burger {
  display: none;
  flex-direction: column;
  justify-content: center;
  gap: 5px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 8px;
  border-radius: var(--r-sm);
  min-height: 44px;
  min-width: 44px;
  transition: background .18s;
}
.burger:hover { background: var(--pu); }
.burger span {
  display: block;
  width: 20px;
  height: 2px;
  background: var(--txt2);
  border-radius: 2px;
  transition: all .3s cubic-bezier(.22,.68,0,1.2);
}
/* Animated X state */
.burger.open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.burger.open span:nth-child(2) { opacity: 0; transform: scaleX(0); }
.burger.open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

/* ── MOBILE SLIDE-DOWN MENU ───────────── */
.mobile-menu {
  display: none;
  position: absolute;
  top: 68px; /* match nav height */
  left: 0; right: 0;
  background: var(--w);
  border-bottom: 1px solid var(--brd);
  padding: 12px 16px;
  flex-direction: column;
  gap: 4px;
  box-shadow: 0 8px 24px rgba(15,23,42,.10);
  z-index: 190;
}
.mobile-menu.open {
  display: flex;
  animation: slideDown .22s cubic-bezier(.22,.68,0,1.2);
}
.mobile-menu .nb {
  width: 100%;
  justify-content: flex-start;
  padding: 11px 14px;
  font-size: 14px;
  min-height: 44px;
}
.mobile-menu hr {
  border: none;
  border-top: 1px solid var(--brd);
  margin: 4px 0;
}
.mobile-menu .lang-drop-btn {
  width: 100%;
  min-width: unset;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-8px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ───────────────────────── */
@media (max-width: 768px) {
  .nav-r { display: none; } /* hide desktop links */
  .burger { display: flex; } /* show hamburger */
  nav { position: relative; } /* anchor the dropdown */
}
.mobile-controls { display: none; }
@media (max-width: 768px) { .mobile-controls { display: flex; } }

.logo {
  text-decoration: none;
  color: var(--txt);
}
</style>
</head>
<body class="<?=isset($bodyClass)?$bodyClass:''?>">
<div id="page-loader" style="position:fixed;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--p),var(--ac));z-index:9999;animation:loaderAnim .6s ease forwards;"></div>

<!-- TOAST -->
<!-- Scroll to top -->
<button id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"
  style="position:fixed;bottom:28px;<?=$isRTL?'left':'right'?>:28px;width:44px;height:44px;border-radius:50%;background:var(--p);color:white;border:none;cursor:pointer;font-size:20px;box-shadow:var(--sh2);opacity:0;transition:opacity .3s,transform .3s;transform:translateY(10px);z-index:990;display:flex;align-items:center;justify-content:center;"
  aria-label="Back to top">↑</button>

<div class="toast" id="toast"><span id="ti">✅</span><span id="tm"></span></div>

<!-- LIGHTBOX -->
<div class="lb" id="lb">
  <button class="lb-close" onclick="lbClose()">✕</button>
  <img id="lbImg" src="" alt="">
  <div class="lb-nav">
    <button onclick="lbStep(1)">&#8594;</button>
    <span class="lb-ctr" id="lbCtr"></span>
    <button onclick="lbStep(-1)">&#8592;</button>
  </div>
  <div class="lb-thumb" id="lbTh"></div>
</div>

<!-- MAP MODAL -->
<div class="map-modal" id="mapModal">
  <div class="mm-box">
    <div class="mm-head"><strong id="mmTitle">📍 <?=T("map_title")?></strong><button onclick="mmClose()" style="background:none;border:none;font-size:22px;cursor:pointer;color:#999;">✕</button></div>
    <div id="mapView" style="height:340px;"></div>
  </div>
</div>

<!-- NOTIF PANEL -->
<div class="np" id="np">
  <div class="np-head">
    <strong style="font-size:15px;"><?=T('notif_title')?></strong>
    <button style="font-size:12px;color:var(--p);background:none;border:none;cursor:pointer;font-family:inherit;font-weight:600;" onclick="markRead()"><?=T('notif_mark')?></button>
  </div>
  <div class="np-list" id="npList"><div class="np-empty"><?=T('notif_loading')?></div></div>
</div>

<!-- NAV -->
<nav>
  <a href="?page=home&lang=<?=$lang?>" class="logo">
  <div class="logo-i">🏘️</div> بلّغ+ <span class="logo-v">v1.0</span>
</a>

  <!-- Desktop links (مخفية على الموبايل) -->
  <div class="nav-r">
    <a href="?page=home&lang=<?=$lang?>"    class="nb <?=$page==='home'   ?'on':''?>">🏠 <?=T('nav_home')?></a>
    <a href="?page=reports&lang=<?=$lang?>" class="nb <?=$page==='reports'?'on':''?>">📋 <?=T('nav_reports')?></a>
    <a href="?page=map_all&lang=<?=$lang?>" class="nb <?=$page==='map_all'?'on':''?>">🗺️ <?=T('nav_map')?></a>
    <?php if($me): ?>
      <a href="?page=new_report&lang=<?=$lang?>"  class="nb <?=$page==='new_report' ?'on':''?>">➕ <?=T('nav_new')?></a>
      <a href="?page=my_reports&lang=<?=$lang?>"  class="nb <?=$page==='my_reports' ?'on':''?>">📁 <?=T('nav_mine')?></a>
      <a href="?page=profile&lang=<?=$lang?>"     class="nb <?=$page==='profile'    ?'on':''?>" style="display:flex;align-items:center;gap:6px;">
        <div class="avatar"><?=mb_substr($me['name'],0,1)?></div><?=explode(' ',$me['name'])[0]?>
      </a>
      <a href="?logout=1&lang=<?=$lang?>" class="btn bsm" style="background:rgba(239,68,68,.1);color:var(--err);border:1px solid rgba(239,68,68,.2);"><?=T('nav_logout')?></a>
    <?php elseif(isAdmin()): ?>
      <a href="?page=admin&lang=<?=$lang?>"  class="nb <?=$page==='admin' ?'on':''?>">🛡️ <?=T('nav_panel')?></a>
      <a href="?logout=1&lang=<?=$lang?>" class="btn bsm" style="background:rgba(239,68,68,.1);color:var(--err);border:1px solid rgba(239,68,68,.2);"><?=T('nav_logout')?></a>
    <?php else: ?>
      <a href="?page=login&lang=<?=$lang?>"    class="nb <?=$page==='login'   ?'on':''?>">🔑 <?=T('nav_login')?></a>
      <a href="?page=register&lang=<?=$lang?>" class="btn bp bsm">📝 <?=T('nav_register')?></a>
    <?php endif; ?>
    <?php if($me || isAdmin()): ?>
      <button class="bell-btn <?=$myNotifCount>0?'ring':''?>" id="bellBtn" onclick="npToggle()">
        🔔<?php if($myNotifCount>0): ?><span class="bell-dot"><?=$myNotifCount?></span><?php endif; ?>
      </button>
    <?php endif; ?>
    <!-- Language Switcher -->
    <div class="lang-drop" id="langDrop">
      <button class="lang-drop-btn" onclick="toggleLangDrop(event)" type="button">
        <?php
          $flags = ['ar'=>'🇩🇿','fr'=>'🇫🇷','en'=>'🇬🇧'];
          $names = ['ar'=>'العربية','fr'=>'Français','en'=>'English'];
          echo $flags[$lang].' '.$names[$lang];
        ?>
        <svg class="lang-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none">
          <path d="M2 4l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
      <div class="lang-menu" id="langMenu">
        <?php foreach(['ar'=>['🇩🇿','العربية','ar'],'fr'=>['🇫🇷','Français','fr'],'en'=>['🇬🇧','English','en']] as $code=>[$flag,$name,$dir]): ?>
        <a href="?<?=http_build_query(array_merge($_GET,['lang'=>$code]))?>" class="lang-opt <?=$lang===$code?'on':''?>">
          <span class="lang-opt-flag"><?=$flag?></span>
          <span class="lang-opt-name"><?=$name?></span>
          <?php if($lang===$code): ?>
          <svg style="margin-<?=$isRTL?'right':'left'?>:auto;flex-shrink:0;" width="14" height="14" viewBox="0 0 14 14" fill="none">
            <path d="M2 7l3.5 3.5L12 3" stroke="#1C6EF2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <?php endif; ?>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- موبايل: جرس + هامبرغر (تظهر فقط على الموبايل) -->
  <div class="mobile-controls">
    <?php if($me || isAdmin()): ?>
      <button class="bell-btn <?=$myNotifCount>0?'ring':''?>" onclick="npToggle()">
        🔔<?php if($myNotifCount>0): ?><span class="bell-dot"><?=$myNotifCount?></span><?php endif; ?>
      </button>
    <?php endif; ?>
    <button class="burger" id="burger">
      <span></span><span></span><span></span>
    </button>
  </div>

  <!-- قائمة الموبايل المنسدلة -->
  <div class="mobile-menu" id="mobile-menu">
    <a href="?page=home&lang=<?=$lang?>"    class="nb <?=$page==='home'   ?'on':''?>">🏠 <?=T('nav_home')?></a>
    <a href="?page=reports&lang=<?=$lang?>" class="nb <?=$page==='reports'?'on':''?>">📋 <?=T('nav_reports')?></a>
    <a href="?page=map_all&lang=<?=$lang?>" class="nb <?=$page==='map_all'?'on':''?>">🗺️ <?=T('nav_map')?></a>
    <?php if($me): ?>
      <a href="?page=new_report&lang=<?=$lang?>"  class="nb <?=$page==='new_report' ?'on':''?>">➕ <?=T('nav_new')?></a>
      <a href="?page=my_reports&lang=<?=$lang?>"  class="nb <?=$page==='my_reports' ?'on':''?>">📁 <?=T('nav_mine')?></a>
      <a href="?page=profile&lang=<?=$lang?>"     class="nb <?=$page==='profile'    ?'on':''?>" style="display:flex;align-items:center;gap:6px;">
        <div class="avatar"><?=mb_substr($me['name'],0,1)?></div><?=explode(' ',$me['name'])[0]?>
      </a>
      <hr>
      <a href="?logout=1&lang=<?=$lang?>" class="nb" style="color:var(--err);"><?=T('nav_logout')?></a>
    <?php elseif(isAdmin()): ?>
      <a href="?page=admin&lang=<?=$lang?>" class="nb <?=$page==='admin'?'on':''?>">🛡️ <?=T('nav_panel')?></a>
      <hr>
      <a href="?logout=1&lang=<?=$lang?>" class="nb" style="color:var(--err);"><?=T('nav_logout')?></a>
    <?php else: ?>
      <hr>
      <a href="?page=login&lang=<?=$lang?>"    class="nb <?=$page==='login'   ?'on':''?>">🔑 <?=T('nav_login')?></a>
      <a href="?page=register&lang=<?=$lang?>" class="nb">📝 <?=T('nav_register')?></a>
    <?php endif; ?>
    <hr>
    <!-- Language in mobile menu -->
    <div style="display:flex;gap:8px;padding:4px 0;">
      <?php foreach(['ar'=>['🇩🇿','ar'],'fr'=>['🇫🇷','fr'],'en'=>['🇬🇧','en']] as $code=>[$flag,$d]): ?>
      <a href="?<?=http_build_query(array_merge($_GET,['lang'=>$code]))?>"
         class="nb <?=$lang===$code?'on':''?>" style="flex:1;justify-content:center;">
        <?=$flag?> <?=$code?>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</nav>

<?php
// ============================================================
// PAGES
// ============================================================
switch($page):

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'home':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
?>

<!-- ══ HERO ══════════════════════════════════════════════════ -->
<section class="home-hero">
  <div class="home-hero-bg"></div>
  <div class="home-hero-inner">
    <div class="home-hero-text fu">
      <?php if(isset($_GET['welcome'])): ?>
      <div class="alert a-ok" style="margin-bottom:20px;text-align:<?=$isRTL?'right':'left'?>;">🎉 <?=T('ok_welcome')?></div>
      <?php endif; ?>
      <div class="home-hero-badge">
        <span class="home-hero-badge-dot"></span>
        <?=$lang==='fr'?'Plateforme officielle':($lang==='en'?'Official Platform':'المنصة الرسمية للإبلاغ')?>
      </div>
      <h1 class="home-hero-h1"><?=T('hero_title')?></h1>
      <p class="home-hero-p"><?=T('hero_sub')?></p>
      <div class="home-hero-btns">
        <?php if($me): ?>
          <a href="?page=new_report&lang=<?=$lang?>" class="btn bs home-btn-main">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <?=T('hero_btn_new')?>
          </a>
          <a href="?page=my_reports&lang=<?=$lang?>" class="btn home-btn-ghost">
            📁 <?=T('hero_btn_mine')?>
          </a>
        <?php else: ?>
          <a href="?page=register&lang=<?=$lang?>" class="btn bs home-btn-main">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
            <?=T('hero_btn_reg')?>
          </a>
          <a href="?page=reports&lang=<?=$lang?>" class="btn home-btn-ghost">
            📋 <?=T('hero_btn_view')?>
          </a>
        <?php endif; ?>
      </div>
      <!-- Mini stats row -->
      <div class="home-mini-stats">
        <div class="home-mini-stat">
          <strong><?=$total?></strong>
          <span><?=T('stat_total')?></span>
        </div>
        <div class="home-mini-divider"></div>
        <div class="home-mini-stat">
          <strong style="color:#10B981;"><?=$resv?></strong>
          <span><?=T('stat_resolved')?></span>
        </div>
        <div class="home-mini-divider"></div>
        <div class="home-mini-stat">
          <strong><?=count($users)?></strong>
          <span><?=$lang==='fr'?'Citoyens':($lang==='en'?'Citizens':'مواطن')?></span>
        </div>
        <div class="home-mini-divider"></div>
        <div class="home-mini-stat">
          <strong style="color:#F59E0B;"><?=$resvPct?>%</strong>
          <span><?=T('adm_rate')?></span>
        </div>
      </div>
    </div>
    <!-- Hero visual: map + report cards floating -->
    <div class="home-hero-visual fu d2">
      <div class="home-visual-card home-vc1">
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:36px;height:36px;background:#FEF2F2;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">🛣️</div>
          <div>
            <div style="font-weight:700;font-size:13px;color:var(--txt);"><?=$lang==='fr'?'Route endommagée':($lang==='en'?'Damaged road':'حفرة في الطريق')?></div>
            <div style="font-size:11px;color:var(--muted);">📍 <?=$lang==='fr'?'Alger':'الجزائر'?></div>
          </div>
        </div>
        <span style="background:#ECFDF5;color:#10B981;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;margin-top:8px;display:inline-block;">✅ <?=T('st_resolved')?></span>
      </div>
      <div class="home-visual-card home-vc2">
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="width:36px;height:36px;background:#EFF6FF;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">💡</div>
          <div>
            <div style="font-weight:700;font-size:13px;color:var(--txt);"><?=$lang==='fr'?'Éclairage défaillant':($lang==='en'?'Broken streetlight':'إنارة معطلة')?></div>
            <div style="font-size:11px;color:var(--muted);">📍 <?=$lang==='fr'?'Oran':'وهران'?></div>
          </div>
        </div>
        <span style="background:#EFF6FF;color:#3B82F6;font-size:11px;font-weight:700;padding:3px 10px;border-radius:20px;margin-top:8px;display:inline-block;">⚙️ <?=T('st_processing')?></span>
      </div>
      <div class="home-visual-card home-vc3">
        <div style="display:flex;align-items:center;gap:8px;">
          <div style="width:32px;height:32px;background:var(--pu);border-radius:8px;display:flex;align-items:center;justify-content:center;">🗺️</div>
          <div style="font-size:12px;font-weight:600;color:var(--p);"><?=$lang==='fr'?'58 wilayas couvertes':($lang==='en'?'58 wilayas covered':'58 ولاية مغطاة')?></div>
        </div>
      </div>
      <!-- Floating resolution rate -->
      <div class="home-visual-rate">
        <div style="font-size:28px;font-weight:900;color:#10B981;font-family:'Outfit','Cairo',sans-serif;line-height:1;"><?=$resvPct?>%</div>
        <div style="font-size:11px;color:var(--muted);margin-top:3px;"><?=T('adm_rate')?></div>
        <div style="margin-top:8px;height:5px;background:var(--brd);border-radius:99px;overflow:hidden;">
          <div style="height:100%;width:<?=$resvPct?>%;background:linear-gradient(90deg,#10B981,#34D399);border-radius:99px;"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ HOW IT WORKS ══════════════════════════════════════════ -->
<div class="con">
  <div class="home-section-head fu">
    <h2 class="st"><?=T('how_title')?></h2>
  </div>
  <div class="g4" style="margin-bottom:56px;">
    <?php
    $steps=[
      ['🔐','how1_t','how1_d','var(--p)','#EBF2FF'],
      ['📍','how2_t','how2_d','#10B981','#ECFDF5'],
      ['🔔','how3_t','how3_d','#F59E0B','#FFFBEB'],
      ['🏛️','how4_t','how4_d','#8B5CF6','#F5F3FF'],
    ];
    foreach($steps as $i=>[$ic,$tk,$dk,$col,$bg]):
    ?>
    <div class="feat-card fu" style="animation-delay:<?=$i*.08?>s;position:relative;overflow:hidden;">
      <div style="position:absolute;top:-16px;<?=$isRTL?'right':'left'?>:-16px;width:80px;height:80px;border-radius:50%;background:<?=$bg?>;opacity:.6;"></div>
      <div class="feat-icon" style="background:<?=$bg?>;position:relative;z-index:1;">
        <span style="font-size:26px;"><?=$ic?></span>
      </div>
      <div style="position:absolute;top:16px;<?=$isRTL?'left':'right'?>:16px;width:24px;height:24px;border-radius:50%;background:<?=$bg?>;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:<?=$col?>;"><?=$i+1?></div>
      <h3 style="font-weight:800;font-size:16px;margin-bottom:8px;color:var(--txt);"><?=T($tk)?></h3>
      <p style="color:var(--txt2);font-size:14px;line-height:1.7;"><?=T($dk)?></p>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- ══ CATEGORY CHIPS ══════════════════════════════════════ -->
  <div class="home-cats-section fu">
    <h2 class="st"><?=T('cat_title')?></h2>
    <div class="home-cats-grid">
      <?php foreach($categories as $k=>$cat):
        $cnt = count(array_filter($reports,fn($r)=>$r['category']===$k));
      ?>
      <a href="?page=reports&lang=<?=$lang?>&cat=<?=$k?>" class="home-cat-card">
        <div class="home-cat-icon" style="background:<?=$cat['color']?>18;border:1.5px solid <?=$cat['color']?>30;">
          <span style="font-size:28px;"><?=$cat['icon']?></span>
        </div>
        <div class="home-cat-label"><?=$cat['label']?></div>
        <div class="home-cat-count" style="color:<?=$cat['color']?>;"><?=$cnt?> <?=T('adm_reports')?></div>
        <div class="home-cat-bar" style="background:<?=$cat['color']?>18;">
          <div style="height:100%;width:<?=$total>0?round($cnt/$total*100):0?>%;background:<?=$cat['color']?>;border-radius:99px;transition:width 1s;"></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>


  <!-- ══ TRUST BAR ══════════════════════════════════════════ -->
  <div class="home-trust fu" style="margin-bottom:48px;">
    <div class="home-trust-inner">
      <div class="home-trust-item">
        <div class="home-trust-icon">🇩🇿</div>
        <div class="home-trust-text"><?=$lang==='fr'?'Couverture nationale':($lang==='en'?'National coverage':'تغطية وطنية شاملة')?></div>
        <div class="home-trust-sub">58 <?=$lang==='fr'?'wilayas':($lang==='en'?'wilayas':'ولاية')?></div>
      </div>
      <div class="home-trust-divider"></div>
      <div class="home-trust-item">
        <div class="home-trust-icon">⚡</div>
        <div class="home-trust-text"><?=$lang==='fr'?'Signalement rapide':($lang==='en'?'Quick reporting':'إبلاغ فوري وسريع')?></div>
        <div class="home-trust-sub"><?=$lang==='fr'?'En quelques clics':($lang==='en'?'In a few clicks':'في ثوانٍ معدودة')?></div>
      </div>
      <div class="home-trust-divider"></div>
      <div class="home-trust-item">
        <div class="home-trust-icon">🔒</div>
        <div class="home-trust-text"><?=$lang==='fr'?'Sécurisé & Fiable':($lang==='en'?'Secure & Reliable':'آمن وموثوق')?></div>
        <div class="home-trust-sub"><?=$lang==='fr'?'Données protégées':($lang==='en'?'Protected data':'بيانات محمية')?></div>
      </div>
      <div class="home-trust-divider"></div>
      <div class="home-trust-item">
        <div class="home-trust-icon">🌍</div>
        <div class="home-trust-text"><?=$lang==='fr'?'Multilingue':($lang==='en'?'Multilingual':'متعدد اللغات')?></div>
        <div class="home-trust-sub">🇩🇿 عربية · 🇫🇷 FR · 🇬🇧 EN</div>
      </div>
    </div>
  </div>

  <!-- ══ LATEST REPORTS ══════════════════════════════════════ -->
  <?php if(!empty($reports)): ?>
  <div class="fu" style="margin-bottom:56px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
      <h2 class="st" style="margin-bottom:0;text-align:<?=$isRTL?'right':'left'?>;width:auto;"><?=T('latest')?></h2>
      <a href="?page=reports&lang=<?=$lang?>" style="font-size:14px;color:var(--p);font-weight:700;display:flex;align-items:center;gap:4px;">
        <?=$lang==='fr'?'Voir tout':($lang==='en'?'View all':'عرض الكل')?> <?=$isRTL?'←':'→'?>
      </a>
    </div>
    <div class="g3">
      <?php foreach(array_slice($reports,0,3) as $r):
        $cat=$categories[$r['category']??'']??['icon'=>'📋','label'=>'?','color'=>'#888'];
        $st=$statuses[$r['status']??'']??['label'=>'?','color'=>'#888','bg'=>'#eee'];
        $pri=$r['priority']??'normal';
        $priColors=['urgent'=>'#EF4444','normal'=>'#F59E0B','low'=>'#10B981'];
      ?>
      <a href="?page=report_detail&lang=<?=$lang?>&id=<?=$r['id']?>" class="home-rep-card fu">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:8px;">
            <div style="width:38px;height:38px;border-radius:10px;background:<?=$cat['color']?>15;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;"><?=$cat['icon']?></div>
            <div>
              <div style="font-weight:700;font-size:14px;color:var(--txt);line-height:1.3;"><?=htmlspecialchars(mb_substr($r['title'],0,40))?><?=mb_strlen($r['title'])>40?'...':''?></div>
              <div style="font-size:11px;color:var(--muted);margin-top:2px;">📍 <?=$r['wilaya']?> – <?=$r['commune']?></div>
            </div>
          </div>
          <span class="badge" style="background:<?=$st['bg']?>;color:<?=$st['color']?>;flex-shrink:0;font-size:11px;"><?=$st['label']?></span>
        </div>
        <p style="font-size:13px;color:var(--txt2);line-height:1.65;margin-bottom:12px;"><?=htmlspecialchars(mb_substr($r['description'],0,100))?>...</p>
        <?php if(!empty($r['images'])): ?>
        <div style="display:flex;gap:5px;margin-bottom:10px;">
          <?php foreach(array_slice($r['images'],0,3) as $img): ?>
          <img src="<?=$img?>" loading="lazy" style="width:56px;height:44px;object-fit:cover;border-radius:7px;border:1.5px solid var(--brd);">
          <?php endforeach; ?>
          <?php if(count($r['images'])>3): ?><div style="width:56px;height:44px;background:var(--w2);border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:11px;color:var(--muted);font-weight:700;border:1.5px solid var(--brd);">+<?=count($r['images'])-3?></div><?php endif; ?>
        </div>
        <?php endif; ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:10px;border-top:1px solid var(--brd);">
          <span style="font-size:11px;color:var(--muted);">📅 <?=$r['date']?></span>
          <div style="display:flex;gap:6px;align-items:center;">
            <span style="font-size:12px;color:var(--txt2);">👍 <?=$r['votes']??0?></span>
            <?php if(!empty($r['refNum'])): ?><span style="font-size:10px;font-family:monospace;color:var(--p);background:var(--pu);padding:2px 7px;border-radius:5px;">#<?=$r['refNum']?></span><?php endif; ?>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- ══ CTA SECTION ═════════════════════════════════════════ -->
  <div class="home-cta fu">
    <div class="home-cta-left">
      <h2 class="home-cta-h"><?=T('cta_title')?></h2>
      <p class="home-cta-p"><?=T('cta_sub')?></p>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <?php if(!$me&&!isAdmin()): ?>
          <a href="?page=register&lang=<?=$lang?>" class="btn bs" style="font-size:15px;padding:13px 32px;">
            📝 <?=T('cta_btn')?>
          </a>
          <a href="?page=reports&lang=<?=$lang?>" class="btn" style="font-size:15px;padding:13px 28px;background:rgba(255,255,255,.12);color:white;border:1px solid rgba(255,255,255,.25);">
            <?=T('hero_btn_view')?>
          </a>
        <?php else: ?>
          <a href="?page=new_report&lang=<?=$lang?>" class="btn bs" style="font-size:15px;padding:13px 32px;">
            ➕ <?=T('cta_btn2')?>
          </a>
          <a href="?page=map_all&lang=<?=$lang?>" class="btn" style="font-size:15px;padding:13px 28px;background:rgba(255,255,255,.12);color:white;border:1px solid rgba(255,255,255,.25);">
            🗺️ <?=T('map_title')?>
          </a>
        <?php endif; ?>
      </div>
    </div>
    <div class="home-cta-right">
      <?php
      $ctaStats=[
        ['📊',$total,T('stat_total')],
        ['✅',$resv,T('stat_resolved')],
        ['👥',count($users),$lang==='fr'?'Citoyens':($lang==='en'?'Citizens':'مواطن')],
        ['🗺️',count(array_filter($reports,fn($r)=>!empty($r['lat'])&&$r['lat']!=0)),$lang==='fr'?'Localisés':($lang==='en'?'Located':'موقع محدد')],
      ];
      foreach($ctaStats as [$ic,$num,$lbl]):
      ?>
      <div class="home-cta-stat">
        <span class="home-cta-stat-icon"><?=$ic?></span>
        <div>
          <div class="home-cta-stat-num"><?=$num?></div>
          <div class="home-cta-stat-lbl"><?=$lbl?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

</div><!-- end .con -->

<style>
/* ══ HOME PAGE STYLES ═══════════════════════════════════════ */

/* HERO */
.home-hero{position:relative;overflow:hidden;background:linear-gradient(135deg,#0D1B3E 0%,#0D47A1 50%,#1565C0 100%);min-height:560px;display:flex;align-items:center;}
.home-hero-bg{position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.025'%3E%3Cpath d='M0 0h40v40H0zm40 40h40v40H40z'/%3E%3C/g%3E%3C/svg%3E"),radial-gradient(ellipse at 15% 50%,rgba(77,148,255,.18),transparent 55%),radial-gradient(ellipse at 85% 20%,rgba(0,200,150,.1),transparent 45%);}
.home-hero-inner{max-width:1140px;margin:0 auto;padding:72px 28px;display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;width:100%;position:relative;z-index:1;}
.home-hero-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:99px;padding:6px 16px;font-size:13px;font-weight:600;color:rgba(255,255,255,.9);margin-bottom:20px;}
.home-hero-badge-dot{width:8px;height:8px;border-radius:50%;background:#00C896;animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(0,200,150,.4)}70%{box-shadow:0 0 0 6px rgba(0,200,150,0)}}
.home-hero-h1{font-size:clamp(28px,4vw,50px);font-weight:900;color:white;line-height:1.18;margin-bottom:18px;font-family:<?=$isRTL?"'Cairo'":"'Outfit'"?>,sans-serif;text-shadow:0 2px 20px rgba(0,0,0,.2);}
.home-hero-p{font-size:17px;color:rgba(255,255,255,.78);line-height:1.8;margin-bottom:32px;max-width:480px;}
.home-hero-btns{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:36px;}
.home-btn-main{font-size:15px;padding:13px 30px;border-radius:var(--r);box-shadow:0 8px 24px rgba(0,200,150,.4);gap:8px;}
.home-btn-ghost{font-size:15px;padding:13px 28px;border-radius:var(--r);background:rgba(255,255,255,.1);color:white;border:1px solid rgba(255,255,255,.22);backdrop-filter:blur(10px);}
.home-btn-ghost:hover{background:rgba(255,255,255,.2);}

/* Mini stats */
.home-mini-stats{display:flex;align-items:center;gap:0;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:var(--r);overflow:hidden;}
.home-mini-stat{padding:12px 20px;text-align:center;flex:1;}
.home-mini-stat strong{display:block;font-size:20px;font-weight:900;color:white;font-family:'Outfit','Cairo',sans-serif;}
.home-mini-stat span{font-size:11px;color:rgba(255,255,255,.6);margin-top:2px;display:block;}
.home-mini-divider{width:1px;background:rgba(255,255,255,.12);align-self:stretch;}

/* Hero visual */
.home-hero-visual{position:relative;height:360px;}
.home-visual-card{position:absolute;background:white;border-radius:var(--r);padding:14px 16px;box-shadow:var(--sh3);min-width:220px;}
.home-vc1{top:10px;<?=$isRTL?'left':'right'?>:0;animation:floatCard 4s ease-in-out infinite;}
.home-vc2{top:120px;<?=$isRTL?'right':'left'?>:10px;animation:floatCard 4s ease-in-out infinite 1.5s;}
.home-vc3{bottom:80px;<?=$isRTL?'left':'right'?>:30px;animation:floatCard 4s ease-in-out infinite 0.8s;}
.home-visual-rate{position:absolute;bottom:10px;<?=$isRTL?'right':'left'?>:10px;background:white;border-radius:var(--r);padding:16px 20px;box-shadow:var(--sh2);min-width:130px;animation:floatCard 4s ease-in-out infinite 2s;}
@keyframes floatCard{0%,100%{transform:translateY(0)}50%{transform:translateY(-8px)}}

/* HOW IT WORKS */
.home-section-head{text-align:center;margin-bottom:8px;}

/* CATEGORY CARDS */
.home-cats-section{margin-bottom:56px;}
.home-cats-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(175px,1fr));gap:14px;}
.home-cat-card{background:white;border-radius:var(--r);padding:20px 18px;border:1.5px solid var(--brd);transition:all .22s cubic-bezier(.22,.68,0,1.2);display:flex;flex-direction:column;gap:6px;cursor:pointer;text-decoration:none;}
.home-cat-card:hover{transform:translateY(-3px);box-shadow:var(--sh2);border-color:rgba(28,110,242,.25);}
.home-cat-icon{width:54px;height:54px;border-radius:var(--r-sm);display:flex;align-items:center;justify-content:center;margin-bottom:4px;}
.home-cat-label{font-weight:700;font-size:15px;color:var(--txt);}
.home-cat-count{font-size:12px;font-weight:600;}
.home-cat-bar{height:4px;border-radius:99px;overflow:hidden;margin-top:4px;}

/* LATEST REPORT CARDS */
.home-rep-card{background:white;border-radius:var(--r);padding:20px;border:1.5px solid var(--brd);transition:all .22s;display:block;text-decoration:none;}
.home-rep-card:hover{transform:translateY(-3px);box-shadow:var(--sh2);border-color:rgba(28,110,242,.2);}

/* CTA */
.home-cta{background:linear-gradient(135deg,#0D1B3E 0%,#0D47A1 55%,#1565C0 100%);border-radius:var(--r-xl);padding:56px 48px;display:grid;grid-template-columns:1fr auto;gap:48px;align-items:center;margin-bottom:12px;box-shadow:0 16px 48px rgba(13,71,161,.3);position:relative;overflow:hidden;}
.home-cta::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 0% 50%,rgba(77,148,255,.2),transparent 55%);}
.home-cta > *{position:relative;z-index:1;}
.home-cta-h{font-size:clamp(22px,3.5vw,32px);font-weight:900;color:white;margin-bottom:12px;font-family:<?=$isRTL?"'Cairo'":"'Outfit'"?>,sans-serif;}
.home-cta-p{color:rgba(255,255,255,.75);font-size:16px;margin-bottom:28px;max-width:440px;}
.home-cta-right{display:flex;flex-direction:column;gap:14px;min-width:200px;}
.home-cta-stat{display:flex;align-items:center;gap:12px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:var(--r-sm);padding:12px 16px;}
.home-cta-stat-icon{font-size:22px;flex-shrink:0;}
.home-cta-stat-num{font-size:20px;font-weight:900;color:white;font-family:'Outfit','Cairo',sans-serif;line-height:1;}
.home-cta-stat-lbl{font-size:11px;color:rgba(255,255,255,.6);margin-top:2px;}

@media(max-width:900px){
  .home-hero-inner{grid-template-columns:1fr;gap:32px;padding:56px 20px;}
  .home-hero-visual{display:none;}
  .home-hero-p{max-width:100%;}
  .home-cta{grid-template-columns:1fr;gap:28px;padding:36px 24px;}
  .home-cta-right{flex-direction:row;flex-wrap:wrap;}
  .home-cta-stat{flex:1;min-width:120px;}
}

/* TRUST BAR */
.home-trust{background:white;border-radius:var(--r);border:1.5px solid var(--brd);overflow:hidden;box-shadow:var(--sh0);}
.home-trust-inner{display:flex;align-items:stretch;}
.home-trust-item{flex:1;padding:20px 16px;text-align:center;transition:background .18s;}
.home-trust-item:hover{background:var(--pu);}
.home-trust-icon{font-size:28px;margin-bottom:8px;}
.home-trust-text{font-weight:700;font-size:14px;color:var(--txt);margin-bottom:3px;}
.home-trust-sub{font-size:12px;color:var(--muted);}
.home-trust-divider{width:1px;background:var(--brd);flex-shrink:0;margin:16px 0;}
@media(max-width:600px){
  .home-trust-inner{flex-wrap:wrap;}
  .home-trust-item{flex:1;min-width:40%;}
  .home-trust-divider{display:none;}
}

@media(max-width:600px){
  .home-mini-stats{flex-wrap:wrap;}
  .home-mini-divider{display:none;}
  .home-mini-stat{flex:1;min-width:70px;padding:10px 8px;}
  .home-cats-grid{grid-template-columns:repeat(auto-fill,minmax(140px,1fr));}
}
</style>

<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'register':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
?>
<div class="login-wrap">
  <div class="login-box">
    <div class="login-logo">📝</div>
    <h2><?=T('rg_title')?></h2>
    <p class="sub"><?=T('rg_sub')?></p>
    <?php if($err): ?><div class="alert a-err">❌ <?=$err?></div><?php endif; ?>
    <form method="POST">
      <input type="hidden" name="do_register" value="1">
      <div class="fg"><label><?=T('rg_name')?></label><input type="text" name="name" class="fc" placeholder="<?=$lang==='fr'?'Ahmed Ben Ali':'أحمد بن علي'?>" required></div>
      <div class="fg"><label><?=T('rg_email')?></label><input type="email" name="email" class="fc" placeholder="example@email.com" required style="direction:ltr;text-align:right;"></div>
      <div class="fr">
        <div class="fg"><label><?=T('rg_pass')?></label><input type="password" name="password" class="fc" placeholder="<?=T('rg_pass_hint')?>" required></div>
        <div class="fg"><label><?=T('rg_pass2')?></label><input type="password" name="password2" class="fc" placeholder="أعد الكتابة" required></div>
      </div>
      <button type="submit" class="btn bp bbl" style="margin-top:4px;"><?=T('rg_btn')?></button>
    </form>
    <p style="text-align:center;margin-top:20px;font-size:14px;color:var(--muted);"><?=T('rg_have_acc')?> <a href="?page=login&lang=<?=$lang?>" style="color:var(--p);font-weight:700;"><?=T('rg_login')?></a></p>
  </div>
</div>
<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'login':
case 'admin_login':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
$activeTab = ($page === 'admin_login') ? 'admin' : 'citizen';
?>
<div class="login-wrap">
  <div class="login-box" style="max-width:480px;">

    <!-- LOGO -->
    <div style="text-align:center;margin-bottom:24px;">
      <div class="login-logo" style="margin-bottom:14px;">🏘️</div>
      <h2 style="font-size:22px;font-weight:800;"><?=T('lg_title')?></h2>
      <p class="sub" style="margin-bottom:0;"><?=T('lg_sub')?></p>
    </div>

    <!-- TABS -->
    <div class="login-tabs">
      <button class="login-tab <?=$activeTab==='citizen'?'on':''?>"
              onclick="switchTab('citizen')" type="button">
        👤 <?=$lang==='fr'?'Citoyen':($lang==='en'?'Citizen':'مواطن')?>
      </button>
      <button class="login-tab <?=$activeTab==='admin'?'on':''?>"
              onclick="switchTab('admin')" type="button">
        🛡️ <?=$lang==='fr'?'Admin':($lang==='en'?'Admin':'مسؤول')?>
      </button>
    </div>

    <!-- ERRORS -->
    <?php if($err): ?><div class="alert a-err" style="margin-bottom:16px;">❌ <?=$err?></div><?php endif; ?>
    <?php if(isset($_GET['next'])): ?><div class="alert a-info" style="margin-bottom:16px;">ℹ️ <?=T('lg_need')?></div><?php endif; ?>

    <!-- ── TAB: CITIZEN ── -->
    <div id="tab-citizen" style="display:<?=$activeTab==='citizen'?'block':'none'?>;">
      <form method="POST" id="form-citizen">
        <input type="hidden" name="do_login" value="1">
        <div class="fg">
          <label><?=T('lg_email')?></label>
          <input type="email" name="email" class="fc" placeholder="example@email.com" required
                 style="direction:ltr;text-align:<?=$isRTL?'right':'left'?>;">
        </div>
        <div class="fg">
          <label><?=T('lg_pass')?></label>
          <div style="position:relative;">
            <input type="password" name="password" id="pass-citizen" class="fc" placeholder="••••••••" required>
            <button type="button" onclick="togglePass('pass-citizen',this)"
                    style="position:absolute;top:50%;<?=$isRTL?'left':'right'?>:12px;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:var(--muted);">👁️</button>
          </div>
        </div>
        <button type="submit" class="btn bp bbl" style="margin-top:4px;"><?=T('lg_btn')?></button>
      </form>



      <p style="text-align:center;margin-top:18px;font-size:14px;color:var(--muted);">
        <?=T('lg_no_acc')?> <a href="?page=register&lang=<?=$lang?>" style="color:var(--p);font-weight:700;"><?=T('lg_reg_now')?></a>
      </p>
    </div>

    <!-- ── TAB: ADMIN ── -->
    <div id="tab-admin" style="display:<?=$activeTab==='admin'?'block':'none'?>;">
      <div style="background:linear-gradient(135deg,#0D1B3E,#1E3A5F);border-radius:var(--r);padding:16px 20px;margin-bottom:20px;display:flex;align-items:center;gap:12px;">
        <div style="width:42px;height:42px;background:rgba(255,255,255,.1);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">🛡️</div>
        <div>
          <div style="color:white;font-weight:700;font-size:14px;"><?=T('adm_login_t')?></div>
          <div style="color:rgba(255,255,255,.6);font-size:12px;"><?=T('adm_login_s')?></div>
        </div>
      </div>
      <form method="POST">
        <input type="hidden" name="do_admin_login" value="1">
        <div class="fg">
          <label><?=T('lg_pass')?></label>
          <div style="position:relative;">
            <input type="password" name="password" id="pass-admin" class="fc"
                   placeholder="••••••••" required
                   style="text-align:center;letter-spacing:6px;font-size:20px;">
            <button type="button" onclick="togglePass('pass-admin',this)"
                    style="position:absolute;top:50%;<?=$isRTL?'left':'right'?>:12px;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;color:var(--muted);">👁️</button>
          </div>
        </div>
        <button type="submit" class="btn bbl"
                style="background:linear-gradient(135deg,#0D1B3E,#1E3A5F);color:white;box-shadow:0 4px 14px rgba(13,27,62,.4);">
          🔑 <?=T('adm_login_btn')?>
        </button>
      </form>

    </div>

  </div>
</div>

<style>
.login-tabs{display:flex;gap:4px;background:var(--bg2);border-radius:var(--r-sm);padding:4px;margin-bottom:22px;border:1px solid var(--brd);}
.login-tab{flex:1;padding:10px 16px;border-radius:calc(var(--r-sm) - 2px);border:none;background:none;cursor:pointer;font-weight:600;font-size:14px;font-family:inherit;color:var(--txt2);transition:all .22s;display:flex;align-items:center;justify-content:center;gap:6px;}
.login-tab:hover{background:rgba(28,110,242,.08);color:var(--p);}
.login-tab.on{background:white;color:var(--p);box-shadow:var(--sh1);}
</style>

<script>
function switchTab(t){
  document.getElementById('tab-citizen').style.display = t==='citizen'?'block':'none';
  document.getElementById('tab-admin').style.display   = t==='admin'  ?'block':'none';
  document.querySelectorAll('.login-tab').forEach(function(b,i){
    b.classList.toggle('on', (i===0&&t==='citizen')||(i===1&&t==='admin'));
  });
  history.replaceState(null,'','?page='+(t==='admin'?'admin_login':'login')+'&lang=<?=$lang?>');
}

function togglePass(id, btn){
  var inp = document.getElementById(id);
  if(inp.type==='password'){ inp.type='text'; btn.textContent='🙈'; }
  else { inp.type='password'; btn.textContent='👁️'; }
}
</script>
<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'reports':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
?>
<div class="ph"><div><h1><?=T('rp_title')?></h1><p><?=T('rp_sub')?></p></div><?php if($me): ?><a href="?page=new_report&lang=<?=$lang?>" class="btn bs"><?=T('mr_new')?></a><?php endif; ?></div>
<div class="con" style="padding-top:0;">
  <?php if($msg): ?><div class="alert a-ok">✅ <?=$msg?></div><?php endif; ?>
  <form method="GET"><input type="hidden" name="page" value="reports">
  <div class="filters-bar">
    <input type="text" name="q" class="fc" placeholder="<?=T('adm_search')?>" value="<?=$search?>" style="flex:1;min-width:180px;">
    <select name="status" class="fc" style="width:auto;"><option value="all" <?=$filterStatus==='all'?'selected':''?>><?=T('rp_all_st')?></option><option value="pending" <?=$filterStatus==='pending'?'selected':''?>>⏳ قيد الانتظار</option><option value="processing" <?=$filterStatus==='processing'?'selected':''?>>⚙️ قيد المعالجة</option><option value="resolved" <?=$filterStatus==='resolved'?'selected':''?>>✅ محلولة</option></select>
    <select name="cat" class="fc" style="width:auto;"><option value="all" <?=$filterCat==='all'?'selected':''?>><?=T('rp_all_cat')?></option><?php foreach($categories as $k=>$c): ?><option value="<?=$k?>" <?=$filterCat===$k?'selected':''?>><?=$c['icon']?> <?=$c['label']?></option><?php endforeach; ?></select>
    <button type="submit" class="btn bp bsm"><?=T('rp_filter')?></button>
    <a href="?page=reports&lang=<?=$lang?>" class="btn bg bsm"><?=T('rp_reset')?></a>
  </div></form>
  <?php if(empty($filtered)): ?><div class="empty"><div style="font-size:58px;margin-bottom:12px;">🔍</div><p><?=T('rp_empty')?></p></div>
  <?php else: ?><div class="g3">
    <?php foreach($filtered as $r): $cat=$categories[$r['category']]; $st=$statuses[$r['status']]; $imgs=array_values($r['images']??[]); $rCmts=count(array_filter($comments,fn($c)=>$c['reportId']===$r['id'])); $voted=$me&&in_array($me['id'],$r['votedBy']??[]); ?>
    <div class="rc fu">
      <div class="rch"><div><div class="rct"><?=$cat['icon']?> <a href="?page=report_detail&lang=<?=$lang?>&id=<?=$r['id']?>" style="color:inherit;"><?=$r['title']?></a></div><div class="rcl">📍 <?=$r['wilaya']?> – <?=$r['commune']?></div></div><span class="badge" style="background:<?=$st['bg']?>;color:<?=$st['color']?>;"><?=$st['label']?></span></div>
      <p class="rcd"><?=htmlspecialchars(mb_substr($r['description'],0,110))?>...</p>
      <?php if(!empty($imgs)): ?><div class="gal"><?php foreach(array_slice($imgs,0,3) as $i=>$img): ?><img src="<?=$img?>" loading="lazy" onclick="lbOpen(<?=json_encode($imgs)?>,<?=$i?>)"><?php endforeach; ?><?php if(count($imgs)>3): ?><div class="gal-more" onclick="lbOpen(<?=json_encode($imgs)?>,3)">+<?=count($imgs)-3?></div><?php endif; ?></div><?php endif; ?>
      <?php if(!empty($r['lat'])&&$r['lat']!=0): ?><div style="font-size:12px;color:var(--p);background:#f0f7ff;padding:6px 12px;border-radius:8px;cursor:pointer;" onclick="mmOpen(<?=$r['lat']?>,<?=$r['lng']?>,'<?=addslashes($r['title'])?>')"><?=T('rp_view_map')?></div><?php endif; ?>
      <div class="rcf">
        <div style="display:flex;gap:5px;align-items:center;flex-wrap:wrap;">
          <?php $pri=$r['priority']??'normal'; $priMap=['urgent'=>['🔴','#EF4444','#FEF2F2'],'normal'=>['🟡','#F59E0B','#FFFBEB'],'low'=>['🟢','#10B981','#ECFDF5']]; [$piIc,$piCo,$piBg]=$priMap[$pri]??$priMap['normal']; ?>
          <?php if($pri!=='normal'): ?><span style="font-size:11px;background:<?=$piBg?>;color:<?=$piCo?>;border:1px solid <?=$piCo?>30;padding:2px 8px;border-radius:var(--r-f);font-weight:700;"><?=$piIc?> <?=T('pri_'.$pri)?></span><?php endif; ?>
          <span style="font-size:12px;color:var(--muted);">📅 <?=$r['date']?></span>
          <?php if($rCmts): ?><span style="font-size:12px;color:var(--muted);">💬 <?=$rCmts?></span><?php endif; ?>
        </div>
        <div style="display:flex;gap:6px;align-items:center;">
          <a href="?page=report_detail&lang=<?=$lang?>&id=<?=$r['id']?>" class="btn bg bsm" style="padding:5px 12px;font-size:12px;"><?=T('rp_details')?></a>
          <?php if($me): ?>
            <?php if($voted): ?><span class="btn bg bsm" style="padding:5px 12px;cursor:default;opacity:.6;">👍 <?=$r['votes']?></span>
            <?php else: ?><a href="?vote=<?=$r['id']?>&lang=<?=$lang?>" class="btn bg bsm" style="padding:5px 12px;font-size:12px;">👍 <?=$r['votes']?></a><?php endif; ?>
          <?php else: ?><span class="badge" style="background:<?=$cat['color']?>15;color:<?=$cat['color']?>;">👍 <?=$r['votes']?></span><?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div><?php endif; ?>
</div>
<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'report_detail':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
$rid=$_GET['id']??''; $rpt=null;
foreach($reports as $r) if($r['id']===$rid){$rpt=$r;break;}
if(!$rpt){echo '<div class="con"><div class="alert a-err">البلاغ غير موجود.</div></div>';break;}
$cat=$categories[$rpt['category']]; $st=$statuses[$rpt['status']];
$rCmts=array_values(array_filter($comments,fn($c)=>$c['reportId']===$rid));
$rOwner=getUserById($users,$rpt['userId']);
$imgs=array_values($rpt['images']??[]);
?>
<div class="ph">
  <div>
    <h1><?=$cat['icon']?> <?=htmlspecialchars($rpt['title'])?></h1>
    <p>
      📍 <?=$rpt['wilaya']?> – <?=$rpt['commune']?> &nbsp;·&nbsp; 📅 <?=$rpt['date']?> &nbsp;·&nbsp; 👍 <?=$rpt['votes']?> · 💬 <?=count($rCmts)?>
      <?php if(!empty($rpt['refNum'])): ?>
      &nbsp;·&nbsp; <span style="font-family:'Courier New',monospace;font-size:13px;background:rgba(255,255,255,.15);padding:2px 10px;border-radius:20px;letter-spacing:.5px;"># <?=$rpt['refNum']?></span>
      <?php endif; ?>
    </p>
  </div>
  <span class="badge" style="background:<?=$st['bg']?>;color:<?=$st['color']?>;font-size:14px;padding:8px 20px;border-radius:var(--r-f);"><?=$st['label']?></span>
</div>
<div class="con" style="padding-top:0;max-width:800px;">
  <div class="card fu" style="margin-bottom:20px;">
    <div style="display:flex;gap:10px;align-items:center;margin-bottom:16px;">
      <div class="avatar"><?=$rOwner?mb_substr($rOwner['name'],0,1):'?'?></div>
      <div><div style="font-weight:700;font-size:14px;"><?=$rOwner?$rOwner['name']:'مجهول'?></div><div style="font-size:12px;color:var(--muted);"><?=$rpt['date']?></div></div>
      <div style="margin-right:auto;display:flex;gap:8px;flex-wrap:wrap;">
        <span class="badge" style="background:<?=$cat['color']?>15;color:<?=$cat['color']?>;"><?=$cat['icon']?> <?=$cat['label']?></span>
        <span class="badge" style="background:<?=$st['bg']?>;color:<?=$st['color']?>;"><?=$st['label']?></span>
      </div>
    </div>
    <p style="font-size:15px;color:#444;line-height:1.75;margin-bottom:16px;"><?=htmlspecialchars($rpt['description'])?></p>
    <?php if(!empty($imgs)): ?>
    <div class="gal" style="margin-bottom:16px;"><?php foreach($imgs as $i=>$img): ?><img src="<?=$img?>" loading="lazy" style="width:100px;height:100px;" onclick="lbOpen(<?=json_encode($imgs)?>,<?=$i?>)"><?php endforeach; ?></div>
    <?php endif; ?>
    <?php if(!empty($rpt['lat'])&&$rpt['lat']!=0): ?>
    <div style="border-radius:12px;overflow:hidden;height:220px;margin-bottom:14px;" id="detailMap"></div>
    <?php endif; ?>
    <div style="display:flex;justify-content:space-between;align-items:center;padding-top:14px;border-top:1px solid #f0f0f0;flex-wrap:wrap;gap:8px;">
      <span style="font-size:13px;color:var(--muted);">👍 <?=$rpt['votes']?> <?=T('dt_votes')?> &nbsp;|&nbsp; 💬 <?=count($rCmts)?> <?=T('dt_cmts')?></span>
      <?php if($me&&!in_array($me['id'],$rpt['votedBy']??[])): ?><a href="?vote=<?=$rpt['id']?>&lang=<?=$lang?>" class="btn bs bsm">👍 <?=T('rp_vote')?></a>
      <?php elseif($me): ?><span class="btn bg bsm" style="cursor:default;opacity:.6;"><?=T('rp_voted')?></span><?php endif; ?>
    </div>
  </div>

  <!-- HISTORY TIMELINE -->
  <?php
  $history = $rpt['history'] ?? [];
  if(!empty($history)):
  ?>
  <div class="card fu" style="margin-bottom:20px;">
    <h3 style="font-weight:800;font-size:16px;margin-bottom:18px;"><?=T('history')?></h3>
    <div style="position:relative;padding-<?=$isRTL?'right':'left'?>:24px;">
      <!-- Vertical line -->
      <div style="position:absolute;<?=$isRTL?'right':'left'?>:9px;top:0;bottom:0;width:2px;background:var(--brd);"></div>
      <?php
      $sl=['pending'=>['label'=>T('st_pending'),'color'=>'#F59E0B','bg'=>'#FFFBEB'],
           'processing'=>['label'=>T('st_processing'),'color'=>'#3B82F6','bg'=>'#EFF6FF'],
           'resolved'=>['label'=>T('st_resolved'),'color'=>'#10B981','bg'=>'#ECFDF5']];
      foreach(array_reverse($history) as $h):
        $toSt = $sl[$h['to']] ?? ['label'=>$h['to'],'color'=>'#888','bg'=>'#f0f0f0'];
      ?>
      <div style="position:relative;margin-bottom:16px;display:flex;align-items:flex-start;gap:12px;">
        <!-- Dot -->
        <div style="position:absolute;<?=$isRTL?'right':'left'?>:-20px;top:4px;width:10px;height:10px;border-radius:50%;background:<?=$toSt['color']?>;border:2px solid white;box-shadow:0 0 0 2px <?=$toSt['color']?>40;"></div>
        <div style="background:<?=$toSt['bg']?>;border:1px solid <?=$toSt['color']?>30;border-radius:var(--r-sm);padding:10px 14px;flex:1;">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:6px;">
            <span style="font-size:13px;font-weight:700;color:<?=$toSt['color']?>;"><?=$toSt['label']?></span>
            <span style="font-size:11px;color:var(--muted);">🕐 <?=$h['date']?></span>
          </div>
          <?php if($h['from']): $fromSt=$sl[$h['from']]??['label'=>$h['from'],'color'=>'#888']; ?>
          <div style="font-size:12px;color:var(--muted);margin-top:4px;">
            <?=$lang==='fr'?'De':'From'?> <span style="color:<?=$fromSt['color']?>;font-weight:600;"><?=$fromSt['label']?></span>
            → <span style="color:<?=$toSt['color']?>;font-weight:600;"><?=$toSt['label']?></span>
          </div>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- COMMENTS -->
  <div class="card fu" style="margin-bottom:20px;">
    <h3 style="font-weight:800;font-size:17px;margin-bottom:18px;"><?=T('dt_comments')?> (<?=count($rCmts)?>)</h3>
    <?php if(empty($rCmts)): ?><p style="color:var(--muted);font-size:14px;text-align:center;padding:20px 0;"><?=T('dt_no_cmt')?></p><?php endif; ?>
    <?php foreach($rCmts as $c): ?>
    <div class="comment <?=$c['isAdmin']?'admin-c':''?>">
      <div class="c-header">
        <div class="avatar" style="width:30px;height:30px;font-size:12px;<?=$c['isAdmin']?'background:linear-gradient(135deg,#2c3e50,#4a6fa5);':''?>"><?=$c['isAdmin']?'🛡':mb_substr($c['authorName'],0,1)?></div>
        <div class="c-name"><?=$c['authorName']?> <?=$c['isAdmin']?'<span style="font-size:11px;background:#fff3e0;color:#F5A623;border-radius:6px;padding:1px 6px;">مسؤول</span>':''?></div>
        <div class="c-date"><?=$c['date']?></div>
      </div>
      <div class="c-text"><?=htmlspecialchars($c['text'])?></div>
    </div>
    <?php endforeach; ?>

    <?php if($me||isAdmin()): ?>
    <form method="POST" style="margin-top:18px;">
      <input type="hidden" name="add_comment" value="1">
      <input type="hidden" name="report_id" value="<?=$rpt['id']?>">
      <div class="fg"><label><?=T('dt_add_cmt')?> <?=isAdmin()?'('.T('dt_official').')':''?></label><textarea name="comment_text" class="fc" placeholder="<?=T('dt_ph_cmt')?>" required style="min-height:80px;"></textarea></div>
      <button type="submit" class="btn bp bsm"><?=T('dt_send_cmt')?></button>
    </form>
    <?php else: ?><div class="alert a-info" style="margin-top:14px;">ℹ️ <a href="?page=login&lang=<?=$lang?>" style="color:var(--p);font-weight:700;"><?=T('rg_login')?></a> للإضافة تعليق.</div><?php endif; ?>
  </div>
  <div style="margin-top:16px;"><a href="?page=reports&lang=<?=$lang?>" class="btn bg"><?=T('dt_back')?></a></div>
</div>
<?php if(!empty($rpt['lat'])&&$rpt['lat']!=0): ?>
<script>
document.addEventListener('DOMContentLoaded',function(){
  var m=L.map('detailMap',{zoomControl:true,dragging:false,scrollWheelZoom:false}).setView([<?=$rpt['lat']?>,<?=$rpt['lng']?>],15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OSM'}).addTo(m);
  L.marker([<?=$rpt['lat']?>,<?=$rpt['lng']?>]).addTo(m).bindPopup('<?=addslashes($rpt['title'])?>').openPopup();
});
</script>
<?php endif;
break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'new_report':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
if(!$me){header('Location: ?page=login&next=new_report');exit;}
?>
<div class="ph"><div><h1><?=T('nr_title')?></h1><p><?=T('nr_sub')?></p></div><a href="?page=reports&lang=<?=$lang?>" class="btn bg"><?=T('nr_back')?></a></div>
<div class="con" style="padding-top:0;max-width:700px;">
  <?php if($err): ?><div class="alert a-err">❌ <?=$err?></div><?php endif; ?>
  <div class="card fu">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="submit_report" value="1">
      <input type="hidden" name="lat" id="fLat" value="0">
      <input type="hidden" name="lng" id="fLng" value="0">
      <div class="fg"><label><?=T('nr_f_title')?></label><input type="text" name="title" class="fc" placeholder="<?=T('nr_ph_title')?>" required></div>
      <div class="fg"><label><?=T('nr_f_cat')?></label>
        <div class="cat-rs">
          <?php foreach($categories as $k=>$c): ?>
          <input type="radio" name="category" id="c_<?=$k?>" value="<?=$k?>" <?=$k==='road'?'checked':''?>>
          <label for="c_<?=$k?>" class="cl" data-col="<?=$c['color']?>" style="background:<?=$c['color']?>18;border-color:<?=$c['color']?>40;color:<?=$c['color']?>;"><?=$c['icon']?> <?=$c['label']?></label>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="fr">
        <div class="fg">
          <label><?=T('nr_f_wilaya')?></label>
          <select name="wilaya" id="wilayaSelect" class="fc" required onchange="loadCommunes(this.value)">
            <option value=""><?=$lang==='fr'?'— Sélectionner —':($lang==='en'?'— Select —':'— اختر الولاية —')?></option>
            <?php foreach($wilayatData as $w): ?>
            <option value="<?=$w['name']?>"><?=$w['code']?> — <?=$w['name']?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="fg">
          <label><?=T('nr_f_commune')?></label>
          <select name="commune" id="communeSelect" class="fc" required>
            <option value=""><?=$lang==='fr'?'— Wilaya d\'abord —':($lang==='en'?'— Select wilaya first —':'— اختر الولاية أولاً —')?></option>
          </select>
        </div>
      </div>
      <div class="fg"><label><?=T('nr_f_desc')?></label><textarea name="description" class="fc" placeholder="<?=T('nr_ph_desc')?>" required></textarea></div>
      <div class="fg">
        <label><?=T('nr_f_map')?> <span style="color:var(--muted);font-weight:400;">( <?=T('nr_optional')?> )</span></label>
        <div style="display:flex;gap:10px;margin-bottom:8px;flex-wrap:wrap;"><button type="button" class="btn bsm" style="background:var(--pu);color:var(--p);border:1px solid rgba(28,110,242,.2);" onclick="gpsMe()"><?=T('nr_gps')?></button><span style="font-size:12px;color:var(--muted);align-self:center;"><?=T('nr_map_hint')?></span></div>
        <div id="map-picker"></div>
        <div class="map-info" id="mapInfo"><?=T('nr_map_none')?></div>
      </div>
      <div class="fg">
        <label><?=T('nr_f_img')?> <span style="color:var(--muted);font-weight:400;">(حتى 6 — اختياري)</span></label>
        <div class="upzone" id="dz" onclick="document.getElementById('imgIn').click()" ondragover="event.preventDefault();this.classList.add('drag')" ondragleave="this.classList.remove('drag')" ondrop="doDrop(event)">
          <input type="file" id="imgIn" name="images[]" accept="image/*" multiple style="display:none;" onchange="addFiles(this.files)">
          <div style="font-size:40px;margin-bottom:10px;opacity:.7;">🖼️</div>
          <p style="color:#777;font-size:14px;font-weight:600;"><?=T('nr_drop')?></p>
          <p style="color:#bbb;font-size:12px;"><?=T('nr_img_types')?></p>
        </div>
        <div class="up-previews" id="pvWrap"></div>
      </div>
      <div style="display:flex;gap:12px;margin-top:8px;">
        <button type="submit" class="btn bp bbl" style="flex:2;"><?=T('nr_submit')?></button>
        <a href="?page=reports&lang=<?=$lang?>" class="btn bg" style="flex:1;justify-content:center;"><?=T('nr_cancel')?></a>
      </div>
    </form>
  </div>
</div>
<script>
// ── Dynamic Communes ─────────────────────────────────────
function loadCommunes(wilaya) {
  var sel = document.getElementById('communeSelect');
  var placeholder = '<?=$lang==="fr"?"Chargement...":($lang==="en"?"Loading...":"جاري التحميل...")?>';
  sel.innerHTML = '<option value="">' + placeholder + '</option>';
  if (!wilaya) {
    sel.innerHTML = '<option value=""><?=$lang==="fr"?"— Wilaya d\'abord —":($lang==="en"?"— Select wilaya first —":"— اختر الولاية أولاً —")?></option>';
    return;
  }
  fetch('?ajax=communes&wilaya=' + encodeURIComponent(wilaya))
    .then(function(r){ return r.json(); })
    .then(function(list) {
      sel.innerHTML = '<option value=""><?=$lang==="fr"?"— Sélectionner —":($lang==="en"?"— Select —":"— اختر البلدية —")?></option>';
      list.forEach(function(c) {
        var opt = document.createElement('option');
        opt.value = c; opt.textContent = c;
        sel.appendChild(opt);
      });
    })
    .catch(function() {
      sel.innerHTML = '<option value=""><?=$lang==="fr"?"Erreur":($lang==="en"?"Error":"خطأ")?></option>';
    });
}

var pMap=L.map('map-picker').setView([36.737,3.086],6),pMk=null;
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OSM'}).addTo(pMap);
pMap.on('click',function(e){setMk(e.latlng.lat,e.latlng.lng);});
function setMk(lat,lng){if(pMk)pMap.removeLayer(pMk);pMk=L.marker([lat,lng],{draggable:true}).addTo(pMap);pMk.on('dragend',function(e){var ll=e.target.getLatLng();updCoords(ll.lat,ll.lng);});updCoords(lat,lng);pMap.setView([lat,lng],15);}
function updCoords(lat,lng){document.getElementById('fLat').value=lat.toFixed(6);document.getElementById('fLng').value=lng.toFixed(6);document.getElementById('mapInfo').innerHTML='✅ <?=T('nr_map_none')?> : '+lat.toFixed(5)+', '+lng.toFixed(5)+'<br><small style="color:#aaa"><?=T('nr_map_drag')?></small>';document.getElementById('mapInfo').style.color='#0066CC';}
function gpsMe(){if(!navigator.geolocation){showToast('<?=T('gps_no')?>','⚠️');return;}showToast('<?=T('gps_finding')?>','📡');navigator.geolocation.getCurrentPosition(function(p){setMk(p.coords.latitude,p.coords.longitude);showToast('<?=T('gps_ok')?>','✅');},function(){showToast('<?=T('gps_err')?>','❌');});}
var pf=[];
function addFiles(fl){for(var f of fl)if(pf.length<6)pf.push(f);renderPv();}
function doDrop(e){e.preventDefault();document.getElementById('dz').classList.remove('drag');addFiles(e.dataTransfer.files);}
function rmFile(i){pf.splice(i,1);renderPv();}
function renderPv(){var w=document.getElementById('pvWrap');w.innerHTML='';pf.forEach(function(f,i){var r=new FileReader();r.onload=function(e){var d=document.createElement('div');d.className='pv-wrap';d.innerHTML='<img src="'+e.target.result+'"><button class="pv-rm" onclick="rmFile('+i+')">✕</button>';w.appendChild(d);};r.readAsDataURL(f);});var dt=new DataTransfer();pf.forEach(function(f){dt.items.add(f);});document.getElementById('imgIn').files=dt.files;}
document.querySelectorAll('.cl').forEach(function(l){l.addEventListener('click',function(){document.querySelectorAll('.cl').forEach(function(x){var c=x.dataset.col;x.style.background=c+'18';x.style.color=c;x.style.borderColor=c+'40';});var c=this.dataset.col;this.style.background=c;this.style.color='white';this.style.borderColor=c;});});
var fl=document.querySelector('.cl');if(fl){var c=fl.dataset.col;fl.style.background=c;fl.style.color='white';fl.style.borderColor=c;}
</script>
<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'my_reports':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
if(!$me){header('Location: ?page=login');exit;}
$myR = array_values(array_filter($reports, fn($r) =>
    isset($r['userId'], $me['id']) && $r['userId'] === $me['id']
));
?>
<div class="ph"><div><h1><?=T('mr_title')?></h1><p><?=T('mr_sub')?> — <?=$me['name']?></p></div><a href="?page=new_report&lang=<?=$lang?>" class="btn bs"><?=T('mr_new')?></a></div>
<div class="con" style="padding-top:0;">
  <?php if($msg): ?><div class="alert a-ok">✅ <?=$msg?></div><?php endif; ?>
  <div class="g4" style="margin-bottom:28px;">
    <div class="stat-card" style="border-<?=$isRTL?'right':'left'?>-color:#0066CC;"><div class="si" style="background:#0066CC18;">📋</div><div><div class="sv" style="color:#0066CC;"><?=count($myR)?></div><div class="sl"><?=T('mr_total')?></div></div></div>
    <div class="stat-card" style="border-right-color:#FF9800;"><div class="si" style="background:#FF980018;">⏳</div><div><div class="sv" style="color:#FF9800;"><?=count(array_filter($myR,fn($r)=>$r['status']==='pending'))?></div><div class="sl">قيد الانتظار</div></div></div>
    <div class="stat-card" style="border-right-color:#2196F3;"><div class="si" style="background:#2196F318;">⚙️</div><div><div class="sv" style="color:#2196F3;"><?=count(array_filter($myR,fn($r)=>$r['status']==='processing'))?></div><div class="sl">قيد المعالجة</div></div></div>
    <div class="stat-card" style="border-right-color:#4CAF50;"><div class="si" style="background:#4CAF5018;">✅</div><div><div class="sv" style="color:#4CAF50;"><?=count(array_filter($myR,fn($r)=>$r['status']==='resolved'))?></div><div class="sl">تم الحل</div></div></div>
  </div>
  <?php if(empty($myR)): ?><div class="empty"><div style="font-size:64px;margin-bottom:16px;opacity:.5;">📭</div><p style="font-size:16px;color:var(--muted);margin-bottom:20px;"><?=T('mr_empty')?></p><a href="?page=new_report&lang=<?=$lang?>" class="btn bs"><?=T('mr_first')?></a></div>
  <?php else: ?><div class="g3">
    <?php foreach($myR as $r): $cat=$categories[$r['category']]; $st=$statuses[$r['status']]; $rCmts=count(array_filter($comments,fn($c)=>$c['reportId']===$r['id'])); ?>
    <div class="rc fu">
      <div class="rch">
        <div style="flex:1;min-width:0;">
          <div class="rct"><a href="?page=report_detail&lang=<?=$lang?>&id=<?=$r['id']?>"><?=$cat['icon']?> <?=htmlspecialchars($r['title'])?></a></div>
          <div class="rcl" style="margin-top:4px;">📍 <?=$r['wilaya']?> – <?=$r['commune']?></div>
        </div>
        <span class="badge" style="background:<?=$st['bg']?>;color:<?=$st['color']?>;flex-shrink:0;"><?=$st['label']?></span>
      </div>
      <p class="rcd"><?=htmlspecialchars(mb_substr($r['description'],0,110))?>...</p>
      <?php if(!empty($r['lat'])&&$r['lat']!=0): ?>
      <button onclick="mmOpen(<?=$r['lat']?>,<?=$r['lng']?>,'<?=addslashes(htmlspecialchars($r['title']))?>')" style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:var(--p);background:var(--pu);border:1px solid rgba(28,110,242,.2);padding:6px 14px;border-radius:var(--r-f);cursor:pointer;font-weight:600;">
        🗺️ <?=T('view_location')?>
      </button>
      <?php endif; ?>
      <div class="rcf">
        <span style="font-size:12px;color:var(--muted);">📅 <?=$r['date']?><?php if($rCmts): ?> &nbsp;· 💬 <?=$rCmts?><?php endif; ?></span>
        <a href="?page=report_detail&lang=<?=$lang?>&id=<?=$r['id']?>" class="btn bp bsm" style="padding:7px 16px;"><?=T('details_cmts')?></a>
      </div>
    </div>
    <?php endforeach; ?>
  </div><?php endif; ?>
</div>
<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'profile':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
if(!$me){header('Location: ?page=login');exit;}
$myR = array_filter($reports, fn($r) => ($r['userId'] ?? null) === ($me['id'] ?? null));
?>
<div class="ph"><div><h1><?=T('pf_title')?></h1><p><?=T('pf_sub')?></p></div></div>
<div class="con" style="padding-top:0;max-width:700px;">
  <div class="card fu" style="text-align:center;padding:36px;margin-bottom:22px;">
    <div class="avatar" style="width:72px;height:72px;font-size:28px;margin:0 auto 16px;"><?=mb_substr($me['name'],0,1)?></div>
    <h2 style="font-size:22px;font-weight:800;margin-bottom:4px;"><?=$me['name']?></h2>
    <p style="color:var(--muted);font-size:14px;"><?=$me['email']?></p>
    <p style="color:var(--muted);font-size:13px;margin-top:4px;"><?=T('pf_since')?> <?=$me['joined']?></p>
    <div style="display:flex;gap:16px;justify-content:center;margin-top:24px;">
      <div style="text-align:center;"><div style="font-size:24px;font-weight:900;color:var(--p);"><?=count($myR)?></div><div style="font-size:13px;color:var(--muted);"><?=T('pf_my_rep')?></div></div>
      <div style="width:1px;background:#eee;"></div>
      <div style="text-align:center;"><div style="font-size:24px;font-weight:900;color:#4CAF50;"><?=count(array_filter($myR,fn($r)=>$r['status']==='resolved'))?></div><div style="font-size:13px;color:var(--muted);"><?=T('pf_resolved')?></div></div>
      <div style="width:1px;background:#eee;"></div>
      <div style="text-align:center;"><div style="font-size:24px;font-weight:900;color:#9C27B0;"><?=count(array_filter($comments,fn($c)=>$c['authorId']===$me['id']))?></div><div style="font-size:13px;color:var(--muted);"><?=T('pf_comments')?></div></div>
    </div>
  </div>
  <div class="card fu"><h3 style="font-weight:800;font-size:17px;margin-bottom:18px;"><?=T('pf_chg_pass')?></h3>
  <?php
  if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['change_pass'])){
      $op=$_POST['old_pass']??''; $np=$_POST['new_pass']??''; $np2=$_POST['new_pass2']??'';
      if(!password_verify($op,$me['password'])) $err=T('err_old_pass');
      elseif($np!==$np2) $err='كلمتا المرور الجديدة غير متطابقتين.';
      elseif(strlen($np)<6) $err='كلمة المرور الجديدة قصيرة جداً.';
      else { foreach($users as &$u) if($u['id']===$me['id']){$u['password']=password_hash($np,PASSWORD_DEFAULT);break;} saveJSON($usersFile,$users); $msg=T('ok_pass'); }
  }
  if($err) echo '<div class="alert a-err">❌ '.$err.'</div>';
  if($msg) echo '<div class="alert a-ok">✅ '.$msg.'</div>';
  ?>
  <form method="POST">
    <input type="hidden" name="change_pass" value="1">
    <div class="fg"><label><?=T('pf_old_pass')?></label><input type="password" name="old_pass" class="fc" required></div>
    <div class="fr">
      <div class="fg"><label><?=T('pf_new_pass')?></label><input type="password" name="new_pass" class="fc" required></div>
      <div class="fg"><label><?=T('pf_new_pass2')?></label><input type="password" name="new_pass2" class="fc" required></div>
    </div>
    <button type="submit" class="btn bp bsm"><?=T('pf_save')?></button>
  </form></div>
</div>
<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'map_all':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
$withLoc=array_values(array_filter($reports,fn($r)=>!empty($r['lat'])&&$r['lat']!=0));
?>
<div class="ph"><div><h1><?=T('map_title')?></h1><p><?=T('map_sub')?> — <?=count($withLoc)?> بلاغ بموقع محدد</p></div></div>
<div class="con" style="padding-top:0;">
  <div class="card fu" style="padding:0;overflow:hidden;">
    <div style="padding:16px 22px;display:flex;gap:14px;flex-wrap:wrap;align-items:center;border-bottom:1px solid var(--brd);background:var(--w2);">
      <span style="font-size:13px;font-weight:600;color:var(--txt2);"><?=$lang==='ar'?'الحالات':($lang==='fr'?'Statuts':'Status')?>:</span>
      <?php foreach(['pending'=>['⏳','#F59E0B'],'processing'=>['⚙️','#3B82F6'],'resolved'=>['✅','#10B981']] as $k=>[$ic,$col]): ?>
      <span style="font-size:13px;display:inline-flex;align-items:center;gap:6px;background:white;padding:5px 12px;border-radius:var(--r-f);border:1px solid var(--brd);font-weight:600;">
        <span style="width:10px;height:10px;border-radius:50%;background:<?=$col?>;flex-shrink:0;"></span><?=$ic?> <?=$statuses[$k]['label']?>
      </span>
      <?php endforeach; ?>
    </div>
    <div id="mapAll" style="height:580px;"></div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded',function(){
  var m=L.map('mapAll').setView([36.2,2.5],6);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(m);
  var colors={pending:'#F59E0B',processing:'#3B82F6',resolved:'#10B981'};
  var data=<?=json_encode(array_map(fn($r)=>['id'=>$r['id'],'title'=>$r['title'],'status'=>$r['status'],'cat'=>$r['category'],'wilaya'=>$r['wilaya'],'commune'=>$r['commune'],'lat'=>$r['lat'],'lng'=>$r['lng']],$withLoc))?>;
  var cats=<?=json_encode($categories)?>;
  var detailTxt='<?=$lang==="fr"?"Voir les détails":($lang==="en"?"View details":"عرض التفاصيل")?>';

  // Marker Cluster Group
  var cluster=L.markerClusterGroup({
    maxClusterRadius:60,
    spiderfyOnMaxZoom:true,
    showCoverageOnHover:false,
    iconCreateFunction:function(c){
      var n=c.getChildCount();
      var sz=n<10?36:n<50?42:48;
      return L.divIcon({
        html:'<div style="background:#1C6EF2;color:white;width:'+sz+'px;height:'+sz+'px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:13px;border:3px solid white;box-shadow:0 4px 12px rgba(28,110,242,.4);">'+n+'</div>',
        iconSize:[sz,sz],iconAnchor:[sz/2,sz/2],className:''
      });
    }
  });

  data.forEach(function(r){
    var col=colors[r.status]||'#888';
    var icon=L.divIcon({
      html:'<div style="background:'+col+';width:38px;height:38px;border-radius:50%;border:3px solid white;display:flex;align-items:center;justify-content:center;font-size:18px;box-shadow:0 3px 10px rgba(0,0,0,.25);">'+(cats[r.cat]?cats[r.cat].icon:'📋')+'</div>',
      iconSize:[38,38],iconAnchor:[19,19],className:''
    });
    L.marker([r.lat,r.lng],{icon:icon})
      .bindPopup(
        '<div style="font-family:Tajawal,Outfit,sans-serif;min-width:190px;padding:4px 0;">'+
        '<div style="font-weight:700;font-size:14px;margin-bottom:5px;">'+r.title+'</div>'+
        '<div style="font-size:12px;color:#666;margin-bottom:8px;">📍 '+r.wilaya+' – '+r.commune+'</div>'+
        '<div style="display:flex;align-items:center;gap:6px;margin-bottom:10px;">'+
        '<span style="width:10px;height:10px;border-radius:50%;background:'+col+';display:inline-block;"></span>'+
        '<span style="font-size:12px;color:'+col+';font-weight:600;">'+r.status+'</span></div>'+
        '<a href="?page=report_detail&lang=<?=$lang?>&id='+r.id+'" style="display:inline-block;background:#1C6EF2;color:white;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:600;text-decoration:none;">'+detailTxt+' →</a>'+
        '</div>'
      )
      .on('click',function(){ this.openPopup(); })
    ;
    cluster.addLayer(L.marker([r.lat,r.lng],{icon:icon}).bindPopup(
      '<div style="font-family:Tajawal,Outfit,sans-serif;min-width:190px;padding:4px 0;">'+
      '<div style="font-weight:700;font-size:14px;margin-bottom:5px;">'+r.title+'</div>'+
      '<div style="font-size:12px;color:#666;margin-bottom:8px;">📍 '+r.wilaya+' – '+r.commune+'</div>'+
      '<a href="?page=report_detail&lang=<?=$lang?>&id='+r.id+'" style="display:inline-block;background:#1C6EF2;color:white;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:600;text-decoration:none;">'+detailTxt+' →</a>'+
      '</div>'
    ));
  });
  m.addLayer(cluster);
});
</script>
<?php break;

// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
case 'admin':
// ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
if(!isAdmin()){header('Location: ?page=admin_login&lang='.$lang);exit;}
$byMonth=[];
foreach($reports as $r){$m=substr($r['date'],0,7);$byMonth[$m]=($byMonth[$m]??0)+1;}
krsort($byMonth); $byMonth=array_slice($byMonth,0,6,true); krsort($byMonth);
$byCat=[]; foreach($categories as $k=>$cat) $byCat[$k]=count(array_filter($reports,fn($r)=>$r['category']===$k));
$totalUsers=count($users);
?>

<!-- ═══ ADMIN DASHBOARD ═══ -->
<div class="adm-wrap">

  <!-- TOP BAR -->
  <div class="adm-topbar">
    <div style="display:flex;align-items:center;gap:12px;">
      <div class="adm-logo-sm">🛡️</div>
      <div>
        <h1 class="adm-pg-title"><?=T('adm_title')?></h1>
        <p class="adm-pg-sub">v1.0 &nbsp;·&nbsp; <?=$totalUsers?> <?=T('adm_users')?> &nbsp;·&nbsp; <?=$total?> <?=T('adm_reports')?></p>
      </div>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
      <a href="?page=map_all&lang=<?=$lang?>" class="adm-tb-btn">
        🗺️ <?=T('adm_view_map')?>
      </a>
      <a href="?logout=1&lang=<?=$lang?>" class="adm-tb-btn adm-tb-danger">
        ← <?=T('nav_logout')?>
      </a>
    </div>
  </div>

  <div class="adm-body">

    <?php if($msg): ?><div class="alert a-ok fu" style="margin-bottom:24px;">✅ <?=$msg?></div><?php endif; ?>

    <!-- ── ROW 1: KPI CARDS ── -->
    <div class="adm-kpis">
      <div class="adm-kpi" style="--kc:var(--p);">
        <div class="adm-kpi-label"><?=T('stat_total')?></div>
        <div class="adm-kpi-num"><?=$total?></div>
        <div class="adm-kpi-bar"><div style="width:100%;background:var(--kc);"></div></div>
      </div>
      <div class="adm-kpi" style="--kc:#F59E0B;">
        <div class="adm-kpi-label"><?=T('stat_pending')?></div>
        <div class="adm-kpi-num" style="color:var(--kc);"><?=$pend?></div>
        <div class="adm-kpi-bar"><div style="width:<?=$total>0?round($pend/$total*100):0?>%;background:var(--kc);"></div></div>
      </div>
      <div class="adm-kpi" style="--kc:#3B82F6;">
        <div class="adm-kpi-label"><?=T('stat_process')?></div>
        <div class="adm-kpi-num" style="color:var(--kc);"><?=$proc?></div>
        <div class="adm-kpi-bar"><div style="width:<?=$total>0?round($proc/$total*100):0?>%;background:var(--kc);"></div></div>
      </div>
      <div class="adm-kpi" style="--kc:#10B981;">
        <div class="adm-kpi-label"><?=T('stat_resolved')?></div>
        <div class="adm-kpi-num" style="color:var(--kc);"><?=$resv?></div>
        <div class="adm-kpi-bar"><div style="width:<?=$resvPct?>%;background:var(--kc);"></div></div>
      </div>
      <div class="adm-kpi" style="--kc:#8B5CF6;">
        <div class="adm-kpi-label"><?=T('adm_users')?></div>
        <div class="adm-kpi-num" style="color:var(--kc);"><?=$totalUsers?></div>
        <div class="adm-kpi-bar"><div style="width:100%;background:var(--kc);"></div></div>
      </div>
      <div class="adm-kpi" style="--kc:#10B981;">
        <div class="adm-kpi-label"><?=T('adm_rate')?></div>
        <div class="adm-kpi-num" style="color:var(--kc);"><?=$resvPct?>%</div>
        <div class="adm-kpi-bar"><div style="width:<?=$resvPct?>%;background:var(--kc);"></div></div>
      </div>
    </div>

    <!-- ── ROW 2: CHARTS ── -->
    <div class="adm-charts-row">
      <!-- Bar: Monthly -->
      <div class="card fu">
        <div class="adm-card-head">
          <span><?=T('adm_monthly')?></span>
          <span class="adm-badge-sm"><?=$lang==='fr'?'6 derniers mois':($lang==='en'?'Last 6 months':'آخر 6 أشهر')?></span>
        </div>
        <div style="height:180px;"><canvas id="cMonths"></canvas></div>
      </div>
      <!-- Doughnut: by category -->
      <div class="card fu">
        <div class="adm-card-head">
          <span><?=T('adm_by_cat')?></span>
          <span class="adm-badge-sm"><?=$total?> <?=T('adm_reports')?></span>
        </div>
        <div style="height:220px;"><canvas id="cCats"></canvas></div>
      </div>
      <!-- Progress: resolution -->
      <div class="card fu">
        <div class="adm-card-head">
          <span><?=T('adm_rate')?></span>
          <span class="adm-badge-sm" style="background:#ECFDF5;color:#10B981;"><?=$resvPct?>%</span>
        </div>
        <div style="margin-top:8px;">
          <?php foreach(['pending'=>['#F59E0B','⏳'],'processing'=>['#3B82F6','⚙️'],'resolved'=>['#10B981','✅']] as $k=>[$col,$ic]):
            $n = $k==='pending'?$pend:($k==='processing'?$proc:$resv);
            $p = $total>0?round($n/$total*100):0;
          ?>
          <div style="margin-bottom:14px;">
            <div style="display:flex;justify-content:space-between;margin-bottom:5px;font-size:13px;">
              <span style="color:var(--txt2);"><?=$ic?> <?=$statuses[$k]['label']?></span>
              <strong style="color:<?=$col?>;"><?=$n?> <span style="font-weight:400;color:var(--muted);">(<?=$p?>%)</span></strong>
            </div>
            <div style="height:7px;background:var(--brd);border-radius:99px;overflow:hidden;">
              <div style="height:100%;width:<?=$p?>%;background:<?=$col?>;border-radius:99px;transition:width 1s;"></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- ── ROW 3: FILTERS + TABLE ── -->
    <div class="card fu" style="padding:0;overflow:hidden;margin-bottom:24px;">
      <!-- Table header -->
      <div class="adm-table-head">
        <div style="display:flex;align-items:center;gap:10px;">
          <span style="font-weight:700;"><?=T('adm_reports')?></span>
          <span class="adm-badge-num"><?=count($filtered)?></span>
          <a href="?page=admin&export_csv=1&lang=<?=$lang?>" class="adm-tb-btn" style="font-size:12px;padding:5px 12px;">
            <?=T('csv_export')?>
          </a>
        </div>
        <!-- Inline filter form -->
        <form method="GET" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <input type="hidden" name="page" value="admin">
          <input type="hidden" name="lang" value="<?=$lang?>">
          <input type="text" name="q" class="fc adm-filter-inp" value="<?=$search?>"
                 placeholder="<?=T('adm_search')?>">
          <select name="status" class="fc adm-filter-sel">
            <option value="all" <?=$filterStatus==='all'?'selected':''?>><?=T('rp_all_st')?></option>
            <option value="pending"    <?=$filterStatus==='pending'   ?'selected':''?>>⏳ <?=T('st_pending')?></option>
            <option value="processing" <?=$filterStatus==='processing'?'selected':''?>>⚙️ <?=T('st_processing')?></option>
            <option value="resolved"   <?=$filterStatus==='resolved'  ?'selected':''?>>✅ <?=T('st_resolved')?></option>
          </select>
          <select name="cat" class="fc adm-filter-sel">
            <option value="all" <?=$filterCat==='all'?'selected':''?>><?=T('rp_all_cat')?></option>
            <?php foreach($categories as $k=>$c): ?>
            <option value="<?=$k?>" <?=$filterCat===$k?'selected':''?>><?=$c['icon']?> <?=$c['label']?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn bp bsm"><?=T('rp_filter')?></button>
          <?php if($search||$filterStatus!=='all'||$filterCat!=='all'): ?>
          <a href="?page=admin&lang=<?=$lang?>" class="btn bg bsm">✕</a>
          <?php endif; ?>
        </form>
      </div>

      <?php if(empty($filtered)): ?>
      <div class="empty" style="padding:40px;">
        <div style="font-size:48px;opacity:.4;margin-bottom:12px;">🔍</div>
        <p style="font-size:15px;"><?=T('adm_no_rep')?></p>
      </div>
      <?php else: ?>
      <div style="overflow-x:auto;">
      <table class="adm-table">
        <thead>
          <tr>
            <th><?=T('adm_title_col')?></th>
            <th><?=T('adm_citizen')?></th>
            <th><?=T('cat_title')?></th>
            <th><?=T('adm_location')?></th>
            <th><?=T('adm_photos')?></th>
            <th class="tc"><?=T('adm_votes')?></th>
            <th><?=T('adm_status')?></th>
            <th><?=T('adm_action')?></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($filtered as $r):
          $cat   = $categories[$r['category']??''] ?? ['label'=>'?','icon'=>'?','color'=>'#888'];
          $st    = $statuses[$r['status']??'']     ?? ['label'=>'?','color'=>'#888','bg'=>'#eee'];
          $owner = getUserById($users,$r['userId']??null);
          $imgs  = array_values($r['images']??[]);
          $rCmts = count(array_filter($comments,fn($c)=>($c['reportId']??null)===($r['id']??null)));
        ?>
        <tr>
          <td style="min-width:190px;">
            <a href="?page=report_detail&lang=<?=$lang?>&id=<?=$r['id']?>"
               style="font-weight:700;font-size:14px;color:var(--txt);display:block;"
               onmouseover="this.style.color='var(--p)'" onmouseout="this.style.color='var(--txt)'">
              <?=htmlspecialchars($r['title'])?>
            </a>
            <span style="font-size:11px;color:var(--muted);">📅 <?=$r['date']?><?php if($rCmts): ?> &nbsp;💬 <?=$rCmts?><?php endif; ?><?php if(!empty($r['refNum'])): ?> &nbsp;<span style="font-family:monospace;color:var(--p);font-weight:700;">#<?=$r['refNum']?></span><?php endif; ?></span>
          </td>
          <td>
            <div style="display:flex;align-items:center;gap:8px;">
              <div class="avatar" style="width:28px;height:28px;font-size:12px;flex-shrink:0;">
                <?=$owner?mb_substr($owner['name'],0,1):'?'?>
              </div>
              <span style="font-size:13px;white-space:nowrap;"><?=$owner?htmlspecialchars($owner['name']):'—'?></span>
            </div>
          </td>
          <td>
            <span class="badge" style="background:<?=$cat['color']?>15;color:<?=$cat['color']?>;border:1px solid <?=$cat['color']?>25;font-size:12px;">
              <?=$cat['icon']?> <?=$cat['label']?>
            </span>
          </td>
          <td style="font-size:13px;">
            <div style="font-weight:600;"><?=htmlspecialchars($r['wilaya'])?></div>
            <div style="color:var(--muted);font-size:12px;"><?=htmlspecialchars($r['commune'])?></div>
            <?php if(!empty($r['lat'])&&$r['lat']!=0): ?>
            <button onclick="mmOpen(<?=$r['lat']?>,<?=$r['lng']?>,'<?=addslashes(htmlspecialchars($r['title']))?>')"
                    class="adm-map-pin">🗺️</button>
            <?php endif; ?>
          </td>
          <td>
            <?php if(!empty($imgs)): ?>
            <div style="display:flex;gap:4px;">
              <?php foreach(array_slice($imgs,0,2) as $i=>$img): ?>
              <img src="<?=$img?>" loading="lazy" style="width:36px;height:36px;object-fit:cover;border-radius:6px;cursor:pointer;border:1.5px solid var(--brd);"
                   onclick="lbOpen(<?=json_encode($imgs)?>,<?=$i?>)">
              <?php endforeach; ?>
              <?php if(count($imgs)>2): ?>
              <div onclick="lbOpen(<?=json_encode($imgs)?>,2)"
                   style="width:36px;height:36px;background:var(--w2);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;cursor:pointer;color:var(--txt2);border:1.5px solid var(--brd);">
                +<?=count($imgs)-2?>
              </div>
              <?php endif; ?>
            </div>
            <?php else: ?>
            <span style="color:var(--brd2);">—</span>
            <?php endif; ?>
          </td>
          <td class="tc">
            <span style="font-weight:700;color:var(--p);">👍 <?=$r['votes']?></span>
          </td>
          <td>
            <span class="badge" style="background:<?=$st['bg']?>;color:<?=$st['color']?>;"><?=$st['label']?></span>
          </td>
          <td style="white-space:nowrap;">
            <div style="display:flex;gap:6px;align-items:center;">
              <form method="POST" style="display:inline;">
                <input type="hidden" name="update_status" value="1">
                <input type="hidden" name="report_id" value="<?=$r['id']?>">
                <div style="display:flex;gap:4px;flex-direction:column;">
                  <select name="status" class="fc adm-filter-sel" onchange="this.form.submit()" style="padding:5px 8px;border-radius:6px;">
                    <option value="pending"    <?=$r['status']==='pending'   ?'selected':''?>>⏳</option>
                    <option value="processing" <?=$r['status']==='processing'?'selected':''?>>⚙️</option>
                    <option value="resolved"   <?=$r['status']==='resolved'  ?'selected':''?>>✅</option>
                  </select>
                  <select name="priority" class="fc adm-filter-sel" onchange="this.form.submit()" style="padding:4px 6px;border-radius:6px;font-size:11px;">
                    <option value="urgent" <?=($r['priority']??'normal')==='urgent'?'selected':''?>>🔴 <?=T('pri_urgent')?></option>
                    <option value="normal" <?=($r['priority']??'normal')==='normal'?'selected':''?>>🟡 <?=T('pri_normal')?></option>
                    <option value="low"    <?=($r['priority']??'normal')==='low'   ?'selected':''?>>🟢 <?=T('pri_low')?></option>
                  </select>
                </div>
              </form>
              <a href="?page=report_detail&lang=<?=$lang?>&id=<?=$r['id']?>"
                 class="adm-icon-btn adm-icon-view">👁</a>
              <a href="?delete=<?=$r['id']?>&lang=<?=$lang?>"
                 class="adm-icon-btn adm-icon-del"
                 onclick="return confirm('<?=T('adm_del_ok')?>')">🗑</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      </div>
      <?php endif; ?>
    </div>


    <!-- ── ROW 4: USERS MANAGEMENT ── -->
    <div class="card fu" style="padding:0;overflow:hidden;margin-bottom:24px;">
      <div class="adm-table-head">
        <div style="display:flex;align-items:center;gap:10px;">
          <span style="font-weight:700;">👥 <?=T('adm_users')?></span>
          <span class="adm-badge-num"><?=$totalUsers?></span>
        </div>
      </div>
      <div style="overflow-x:auto;">
      <table class="adm-table">
        <thead>
          <tr>
            <th><?=T('adm_name')?></th>
            <th><?=T('adm_email')?></th>
            <th class="tc"><?=T('adm_rep_col')?></th>
            <th><?=T('adm_joined')?></th>
            <th><?=$lang==='fr'?'Statut':($lang==='en'?'Status':'الحالة')?></th>
            <th><?=T('adm_action')?></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($users as $u):
          $uc    = count(array_filter($reports,fn($r)=>($r['userId']??null)===$u['id']));
          $banned = $u['banned'] ?? false;
        ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <div class="avatar" style="width:32px;height:32px;font-size:13px;flex-shrink:0;<?=$banned?'opacity:.5;filter:grayscale(1);':''?>"><?=mb_substr($u['name'],0,1)?></div>
              <div>
                <div style="font-weight:600;font-size:14px;<?=$banned?'text-decoration:line-through;color:var(--muted);':''?>"><?=htmlspecialchars($u['name'])?></div>
                <div style="font-size:11px;color:var(--muted);">ID: <?=$u['id']?></div>
              </div>
            </div>
          </td>
          <td style="font-size:13px;color:var(--txt2);"><?=htmlspecialchars($u['email'])?></td>
          <td class="tc"><strong style="color:var(--p);font-size:15px;"><?=$uc?></strong></td>
          <td style="font-size:12px;color:var(--muted);">📅 <?=$u['joined']?></td>
          <td>
            <?php if($banned): ?>
              <span class="badge" style="background:#FEF2F2;color:var(--err);">🚫 <?=$lang==='fr'?'Suspendu':($lang==='en'?'Banned':'موقوف')?></span>
            <?php else: ?>
              <span class="badge" style="background:#ECFDF5;color:#10B981;">✅ <?=$lang==='fr'?'Actif':($lang==='en'?'Active':'نشط')?></span>
            <?php endif; ?>
          </td>
          <td style="white-space:nowrap;">
            <div style="display:flex;gap:6px;">
              <!-- Ban / Unban -->
              <form method="POST" style="display:inline;">
                <input type="hidden" name="toggle_ban" value="1">
                <input type="hidden" name="user_id" value="<?=$u['id']?>">
                <button type="submit" class="adm-icon-btn <?=$banned?'adm-icon-view':'adm-icon-del'?>"
                        style="width:auto;padding:0 10px;font-size:12px;font-weight:600;"
                        onclick="return confirm('<?=$banned?($lang==='fr'?"Réactiver cet utilisateur ?":($lang==='en'?"Reactivate this user?":"إعادة تفعيل هذا الحساب؟")):($lang==='fr'?"Suspendre cet utilisateur ?":($lang==='en'?"Suspend this user?":"تعليق هذا الحساب؟"))?>') ">
                  <?=$banned?'🔓':' 🚫'?> <?=$banned?($lang==='fr'?'Activer':($lang==='en'?'Activate':'تفعيل')):($lang==='fr'?'Suspendre':($lang==='en'?'Suspend':'تعليق'))?>
                </button>
              </form>
              <!-- Delete user -->
              <a href="?page=admin&delete_user=<?=$u['id']?>&lang=<?=$lang?>"
                 class="adm-icon-btn adm-icon-del"
                 onclick="return confirm('<?=$lang==='fr'?'Supprimer définitivement cet utilisateur et ses signalements ?':($lang==='en'?'Permanently delete this user and their reports?':'حذف هذا المستخدم وجميع بلاغاته نهائياً؟')?>')"
                 title="<?=$lang==='fr'?'Supprimer':($lang==='en'?'Delete':'حذف')?>">🗑</a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      </div>
    </div>

    <!-- ── ROW 5: COMMENTS MANAGEMENT ── -->
    <?php
    $allComments = loadJSON($commentsFile,[]);
    $cmtSearch   = $_GET['cq'] ?? '';
    $filteredCmts = array_values(array_filter($allComments, function($c) use($cmtSearch){
        if($cmtSearch && mb_strpos(($c['text']??'').($c['authorName']??''), $cmtSearch)===false) return false;
        return true;
    }));
    ?>
    <div class="card fu" style="padding:0;overflow:hidden;">
      <div class="adm-table-head">
        <div style="display:flex;align-items:center;gap:10px;">
          <span style="font-weight:700;">💬 <?=$lang==='fr'?'Commentaires':($lang==='en'?'Comments':'التعليقات')?></span>
          <span class="adm-badge-num"><?=count($allComments)?></span>
        </div>
        <!-- Comment search -->
        <form method="GET" style="display:flex;gap:8px;align-items:center;">
          <input type="hidden" name="page" value="admin">
          <input type="hidden" name="lang" value="<?=$lang?>">
          <input type="text" name="cq" class="fc adm-filter-inp" value="<?=htmlspecialchars($cmtSearch)?>"
                 placeholder="<?=$lang==='fr'?'Rechercher...':($lang==='en'?'Search...':'ابحث...')?>"
                 style="min-width:180px;">
          <button type="submit" class="btn bp bsm"><?=T('rp_filter')?></button>
          <?php if($cmtSearch): ?><a href="?page=admin&lang=<?=$lang?>" class="btn bg bsm">✕</a><?php endif; ?>
        </form>
      </div>
      <?php if(empty($filteredCmts)): ?>
      <div class="empty" style="padding:36px;">
        <div style="font-size:48px;opacity:.4;margin-bottom:10px;">💬</div>
        <p><?=$lang==='fr'?'Aucun commentaire':($lang==='en'?'No comments':'لا توجد تعليقات')?></p>
      </div>
      <?php else: ?>
      <div style="overflow-x:auto;">
      <table class="adm-table">
        <thead>
          <tr>
            <th><?=$lang==='fr'?'Auteur':($lang==='en'?'Author':'الكاتب')?></th>
            <th><?=$lang==='fr'?'Commentaire':($lang==='en'?'Comment':'التعليق')?></th>
            <th><?=$lang==='fr'?'Signalement':($lang==='en'?'Report':'البلاغ')?></th>
            <th><?=$lang==='fr'?'Type':($lang==='en'?'Type':'النوع')?></th>
            <th><?=$lang==='fr'?'Date':($lang==='en'?'Date':'التاريخ')?></th>
            <th><?=T('adm_action')?></th>
          </tr>
        </thead>
        <tbody>
        <?php foreach(array_slice($filteredCmts,0,50) as $cmt):
          $cRpt = null;
          foreach($reports as $rr) if(($rr['id']??null)===($cmt['reportId']??null)){$cRpt=$rr;break;}
        ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:8px;">
              <div class="avatar" style="width:28px;height:28px;font-size:12px;flex-shrink:0;<?=($cmt['isAdmin']??false)?'background:linear-gradient(135deg,#0D1B3E,#1E3A5F);':''?>">
                <?=($cmt['isAdmin']??false)?'🛡':mb_substr($cmt['authorName']??'?',0,1)?>
              </div>
              <div>
                <div style="font-size:13px;font-weight:600;"><?=htmlspecialchars($cmt['authorName']??'?')?></div>
                <?php if($cmt['isAdmin']??false): ?>
                <div style="font-size:10px;background:#FFFBEB;color:#F59E0B;padding:1px 6px;border-radius:4px;font-weight:700;display:inline-block;"><?=T('dt_official')?></div>
                <?php endif; ?>
              </div>
            </div>
          </td>
          <td style="max-width:280px;">
            <div style="font-size:13px;color:var(--txt2);line-height:1.5;word-break:break-word;"><?=htmlspecialchars(mb_substr($cmt['text']??'',0,120))?><?=mb_strlen($cmt['text']??'')>120?'...':''?></div>
          </td>
          <td>
            <?php if($cRpt): ?>
            <a href="?page=report_detail&lang=<?=$lang?>&id=<?=$cRpt['id']?>" style="font-size:13px;color:var(--p);font-weight:600;display:block;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
              <?=htmlspecialchars(mb_substr($cRpt['title'],0,35))?>...
            </a>
            <?php else: ?><span style="color:var(--muted);font-size:12px;">—</span><?php endif; ?>
          </td>
          <td>
            <?php if($cmt['isAdmin']??false): ?>
            <span class="badge" style="background:#FFFBEB;color:#F59E0B;font-size:11px;">🛡 <?=$lang==='fr'?'Admin':($lang==='en'?'Admin':'مسؤول')?></span>
            <?php else: ?>
            <span class="badge" style="background:var(--pu);color:var(--p);font-size:11px;">👤 <?=$lang==='fr'?'Citoyen':($lang==='en'?'Citizen':'مواطن')?></span>
            <?php endif; ?>
          </td>
          <td style="font-size:12px;color:var(--muted);white-space:nowrap;"><?=$cmt['date']??'—'?></td>
          <td>
            <a href="?page=admin&delete_comment=<?=$cmt['id']??''?>&lang=<?=$lang?>"
               class="adm-icon-btn adm-icon-del"
               onclick="return confirm('<?=$lang==='fr'?'Supprimer ce commentaire ?':($lang==='en'?'Delete this comment?':'حذف هذا التعليق؟')?>')"
               title="<?=$lang==='fr'?'Supprimer':($lang==='en'?'Delete':'حذف')?>">🗑</a>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if(count($filteredCmts)>50): ?>
        <tr><td colspan="6" style="text-align:center;padding:12px;font-size:13px;color:var(--muted);"><?=$lang==='fr'?'Affichage des 50 premiers résultats':($lang==='en'?'Showing first 50 results':'عرض أول 50 نتيجة')?></td></tr>
        <?php endif; ?>
        </tbody>
      </table>
      </div>
      <?php endif; ?>
    </div>

  </div><!-- end adm-body -->
</div><!-- end adm-wrap -->

<style>
/* ─── ADMIN SIMPLE LAYOUT ─── */
.adm-wrap{background:var(--bg);min-height:calc(100vh - 68px);}
.adm-topbar{
  background:white;border-bottom:1px solid var(--brd);
  padding:16px 28px;
  display:flex;align-items:center;justify-content:space-between;
  flex-wrap:wrap;gap:12px;
  position:sticky;top:68px;z-index:100;
  box-shadow:var(--sh0);
}
.adm-logo-sm{width:40px;height:40px;background:linear-gradient(135deg,#0D1B3E,#1E3A5F);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;}
.adm-pg-title{font-size:18px;font-weight:800;font-family:<?=$isRTL?"'Cairo'":"'Outfit'"?>,sans-serif;color:var(--txt);}
.adm-pg-sub{font-size:12px;color:var(--muted);margin-top:2px;}
.adm-tb-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:var(--r-sm);font-size:13px;font-weight:600;background:var(--w2);color:var(--txt2);border:1px solid var(--brd);transition:all .18s;}
.adm-tb-btn:hover{background:var(--pu);color:var(--p);border-color:rgba(28,110,242,.2);}
.adm-tb-danger{background:#FEF2F2;color:var(--err);border-color:rgba(239,68,68,.2);}
.adm-tb-danger:hover{background:var(--err);color:white;}

.adm-body{max-width:1200px;margin:0 auto;padding:28px 24px;}

/* ─── KPI ROW ─── */
.adm-kpis{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:14px;margin-bottom:24px;}
.adm-kpi{background:white;border-radius:var(--r);padding:18px 16px;box-shadow:var(--sh0);border:1px solid var(--brd);border-top:3px solid var(--kc,var(--p));}
.adm-kpi-label{font-size:12px;color:var(--muted);font-weight:600;margin-bottom:8px;text-transform:uppercase;letter-spacing:.4px;}
.adm-kpi-num{font-size:28px;font-weight:900;color:var(--txt);font-family:'Outfit','Cairo',sans-serif;margin-bottom:12px;}



/* ─── CHARTS ROW ─── */
.adm-charts-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px;margin-bottom:24px;}
.adm-card-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;font-weight:700;font-size:14px;}
.adm-badge-sm{font-size:11px;font-weight:600;background:var(--w2);color:var(--muted);padding:3px 10px;border-radius:var(--r-f);border:1px solid var(--brd);}
.adm-badge-num{background:var(--pu);color:var(--p);border-radius:var(--r-f);padding:2px 10px;font-size:12px;font-weight:700;}

/* ─── TABLE ─── */
.adm-table{width:100%;border-collapse:collapse;font-size:14px;}
.adm-table thead tr{background:var(--w2);}
.adm-table th{padding:12px 16px;text-align:<?=$isRTL?'right':'left'?>;font-weight:700;font-size:12px;color:var(--muted);border-bottom:1px solid var(--brd);white-space:nowrap;}
.adm-table td{padding:13px 16px;border-bottom:1px solid var(--brd);vertical-align:middle;}
.adm-table tbody tr:last-child td{border-bottom:none;}
.adm-table tbody tr:hover td{background:var(--pu);}
.adm-table .tc{text-align:center;}

.adm-table-head{padding:14px 20px;border-bottom:1px solid var(--brd);background:var(--w2);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
.adm-filter-inp{padding:7px 12px;font-size:13px;border-radius:var(--r-sm);border:1.5px solid var(--brd);background:white;outline:none;min-width:160px;font-family:inherit;color:var(--txt);direction:<?=$dir?>;}
.adm-filter-inp:focus{border-color:var(--p);}
.adm-filter-sel{padding:7px 10px;font-size:13px;border-radius:var(--r-sm);border:1.5px solid var(--brd);background:white;outline:none;cursor:pointer;font-family:inherit;color:var(--txt);}
.adm-filter-sel:focus{border-color:var(--p);}

.adm-map-pin{margin-top:5px;background:var(--pu);color:var(--p);border:1px solid rgba(28,110,242,.2);border-radius:6px;padding:3px 8px;font-size:11px;cursor:pointer;font-weight:600;display:inline-flex;align-items:center;gap:3px;}
.adm-icon-btn{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:6px;font-size:14px;border:1px solid;transition:all .15s;cursor:pointer;}
.adm-icon-view{background:var(--pu);color:var(--p);border-color:rgba(28,110,242,.2);}
.adm-icon-view:hover{background:var(--p);color:white;}
.adm-icon-del{background:#FEF2F2;color:var(--err);border-color:rgba(239,68,68,.2);}
.adm-icon-del:hover{background:var(--err);color:white;}

/* hide global footer on admin */
body.admin-page footer{display:none;}
body.admin-page{background:var(--bg);}

@media(max-width:900px){
  .adm-charts-row{grid-template-columns:1fr;}
  .adm-body{padding:16px 14px;}
  .adm-topbar{padding:12px 16px;}
}
@media(max-width:600px){
  .adm-kpis{grid-template-columns:1fr 1fr;}
}
</style>

<script>
document.addEventListener('DOMContentLoaded',function(){
  var font = <?=$isRTL?"'Tajawal'":"'Outfit'"?>;

  // ── Bar Chart: Monthly ──────────────────────────────────
  var mLabels = <?=json_encode(array_keys($byMonth))?>;
  var mData   = <?=json_encode(array_values($byMonth))?>;
  new Chart(document.getElementById('cMonths'),{
    type:'bar',
    data:{
      labels:mLabels,
      datasets:[{
        data:mData,
        backgroundColor:'rgba(28,110,242,.75)',
        hoverBackgroundColor:'rgba(28,110,242,1)',
        borderRadius:6,
        borderSkipped:false
      }]
    },
    options:{
      responsive:true, maintainAspectRatio:false,
      plugins:{legend:{display:false}},
      scales:{
        y:{beginAtZero:true,ticks:{stepSize:1,color:'#94A3B8',font:{family:font,size:11}},grid:{color:'#F1F5F9'},border:{display:false}},
        x:{ticks:{color:'#94A3B8',font:{family:font,size:11}},grid:{display:false},border:{display:false}}
      }
    }
  });

  // ── Doughnut Chart: By Category ────────────────────────
  var catData = <?php
    $chartData = [];
    foreach($categories as $k => $cat) {
        $chartData[] = [
            'label' => $cat['label'],
            'value' => $byCat[$k] ?? 0,
            'color' => $cat['color'],
        ];
    }
    echo json_encode($chartData);
  ?>;
  var cLabels = catData.map(function(d){ return d.label; });
  var cData   = catData.map(function(d){ return d.value; });
  var cColors = catData.map(function(d){ return d.color; });

  new Chart(document.getElementById('cCats'),{
    type:'doughnut',
    data:{
      labels: cLabels,
      datasets:[{
        data: cData,
        backgroundColor: cColors,
        borderWidth: 4,
        borderColor: 'white',
        hoverOffset: 8
      }]
    },
    options:{
      responsive:true,
      maintainAspectRatio:false,
      cutout:'62%',
      plugins:{
        legend:{
          display: true,
          position:'bottom',
          labels:{
            font:{family:font, size:12},
            padding:14,
            usePointStyle:true,
            pointStyleWidth:10,
            color:'#475569',
            generateLabels: function(chart) {
              var data = chart.data;
              return data.labels.map(function(label, i) {
                var val = data.datasets[0].data[i];
                var total = data.datasets[0].data.reduce(function(a,b){return a+b;},0);
                var pct = total > 0 ? Math.round(val/total*100) : 0;
                return {
                  text: label + ' (' + pct + '%)',
                  fillStyle: data.datasets[0].backgroundColor[i],
                  strokeStyle: 'white',
                  lineWidth: 2,
                  pointStyle: 'circle',
                  index: i
                };
              });
            }
          }
        },
        tooltip:{
          callbacks:{
            label: function(ctx){
              var total = ctx.dataset.data.reduce(function(a,b){return a+b;},0);
              var pct = total > 0 ? Math.round(ctx.parsed/total*100) : 0;
              return '  ' + ctx.label + ': ' + ctx.parsed + '  (' + pct + '%)';
            }
          }
        }
      }
    }
  });
});
</script>
<?php
  default:
    // 404 handled in PHP before HTML output (see top of file)
    break;
  endswitch;

  // Send 404 header if page not found (after switch)
  $validPages = ['home','citizen','reports','report_detail','new_report','my_reports','profile','map_all','login','admin_login','admin','register'];
  if(!in_array($page, $validPages) && !isset($_SESSION['admin'])):
?>
<div class="con" style="text-align:center;padding:80px 24px;">
  <div style="font-size:80px;margin-bottom:20px;opacity:.4;">🔍</div>
  <h1 style="font-size:28px;font-weight:800;color:var(--txt);margin-bottom:10px;">404</h1>
  <p style="font-size:16px;color:var(--muted);margin-bottom:28px;"><?=$lang==='fr'?'Page introuvable':($lang==='en'?'Page not found':'الصفحة غير موجودة')?></p>
  <a href="?page=home&lang=<?=$lang?>" class="btn bp"><?=T('nav_home')?> ←</a>
</div>
<?php endif; ?>

<footer>
  <div style="max-width:1140px;margin:0 auto;padding:0 24px;">
    <div style="display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:14px;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:8px;">
        <div style="width:32px;height:32px;background:linear-gradient(135deg,var(--p),var(--pl));border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:16px;">🏘️</div>
        <strong style="font-size:16px;color:var(--txt);">بلّغ+</strong>
        <span style="font-size:10px;font-weight:700;color:#fff;background:var(--ac);padding:2px 9px;border-radius:var(--r-f);">v1.0</span>
      </div>
      <span style="color:var(--brd2);">·</span>
      <span style="font-size:13px;color:var(--muted);"><?=T('footer')?></span>
    </div>
    <div style="display:flex;gap:20px;justify-content:center;margin-bottom:14px;flex-wrap:wrap;">
      <a href="?page=home&lang=<?=$lang?>"    style="font-size:13px;color:var(--muted);transition:color .15s;" onmouseover="this.style.color='var(--p)'" onmouseout="this.style.color='var(--muted)'"><?=T('nav_home')?></a>
      <a href="?page=reports&lang=<?=$lang?>" style="font-size:13px;color:var(--muted);transition:color .15s;" onmouseover="this.style.color='var(--p)'" onmouseout="this.style.color='var(--muted)'"><?=T('nav_reports')?></a>
      <a href="?page=map_all&lang=<?=$lang?>" style="font-size:13px;color:var(--muted);transition:color .15s;" onmouseover="this.style.color='var(--p)'" onmouseout="this.style.color='var(--muted)'"><?=T('nav_map')?></a>
      <?php if(!$me&&!isAdmin()): ?>
      <a href="?page=register&lang=<?=$lang?>" style="font-size:13px;color:var(--muted);transition:color .15s;" onmouseover="this.style.color='var(--p)'" onmouseout="this.style.color='var(--muted)'"><?=T('nav_register')?></a>
      <?php endif; ?>
    </div>
    <div style="border-top:1px solid var(--brd);padding-top:14px;text-align:center;">
      <p style="font-size:12px;color:var(--muted);">&copy; 2026 Balligh+. <?=$lang==='fr'?'Tous droits réservés.':($lang==='en'?'All rights reserved.':'جميع الحقوق محفوظة.')?></p>
    </div>
  </div>
</footer>

<!-- GLOBAL JS -->
<script>
// TOAST
function showToast(m,i){i=i||'✅';document.getElementById('ti').textContent=i;document.getElementById('tm').textContent=m;var t=document.getElementById('toast');t.classList.add('show');setTimeout(function(){t.classList.remove('show');},3200);}
<?php if($msg&&!in_array($page,['profile'])): ?>setTimeout(function(){showToast(<?=json_encode($msg)?>,'✅');},500);<?php endif; ?>

// LIGHTBOX
var LI=[],LX=0;
function lbOpen(imgs,idx){LI=imgs;LX=idx||0;lbRender();document.getElementById('lb').classList.add('open');document.body.style.overflow='hidden';}
function lbClose(){document.getElementById('lb').classList.remove('open');document.body.style.overflow='';}
function lbRender(){document.getElementById('lbImg').src=LI[LX];document.getElementById('lbCtr').textContent=(LX+1)+' / '+LI.length;var th=document.getElementById('lbTh');th.innerHTML='';LI.forEach(function(s,i){var img=document.createElement('img');img.src=s;if(i===LX)img.className='on';img.onclick=function(){LX=i;lbRender();};th.appendChild(img);});th.children[LX]&&th.children[LX].scrollIntoView({inline:'center',behavior:'smooth'});}
function lbStep(d){LX=(LX+d+LI.length)%LI.length;lbRender();}
document.getElementById('lb').addEventListener('click',function(e){if(e.target===this)lbClose();});
document.addEventListener('keydown',function(e){if(!document.getElementById('lb').classList.contains('open'))return;if(e.key==='ArrowLeft')lbStep(-1);if(e.key==='ArrowRight')lbStep(1);if(e.key==='Escape')lbClose();});

// MAP MODAL
var _vm=null;
function mmOpen(lat,lng,t){document.getElementById('mmTitle').textContent='📍 '+t;document.getElementById('mapModal').classList.add('open');document.body.style.overflow='hidden';setTimeout(function(){if(_vm){_vm.remove();_vm=null;}_vm=L.map('mapView').setView([lat,lng],15);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OSM'}).addTo(_vm);L.marker([lat,lng]).addTo(_vm).bindPopup('<b>'+t+'</b>').openPopup();},80);}
function mmClose(){document.getElementById('mapModal').classList.remove('open');document.body.style.overflow='';if(_vm){_vm.remove();_vm=null;}}
document.getElementById('mapModal').addEventListener('click',function(e){if(e.target===this)mmClose();});

// NOTIFICATIONS
var npOpen=false;
function npToggle(){npOpen=!npOpen;var p=document.getElementById('np');p.classList.toggle('open',npOpen);if(npOpen)loadNotifs();}
document.addEventListener('click',function(e){var p=document.getElementById('np'),b=document.getElementById('bellBtn');if(p&&b&&!p.contains(e.target)&&!b.contains(e.target)){p.classList.remove('open');npOpen=false;}});
function loadNotifs(){
  fetch('?ajax=notifs').then(function(r){return r.json();}).then(function(data){
    var list=document.getElementById('npList');
    if(!data||!data.length){list.innerHTML='<div class="np-empty">🔕<br><?=T('notif_empty')?></div>';return;}
    var icons={new_report:'📋',new_user:'👤',status_update:'🔄',vote:'👍',report_sent:'✅',comment:'💬'};
    list.innerHTML=data.map(function(n){
      return '<div class="ni'+(n.read?'':' unread')+'">'+(n.read?'':'<div class="ni-dot"></div>')+'<span class="ni-icon">'+(icons[n.type]||'🔔')+'</span><div><div class="ni-title">'+n.title+'</div><div class="ni-body">'+n.body+'</div><div class="ni-date">'+n.date+'</div></div></div>';
    }).join('');
    var unread=data.filter(function(n){return !n.read;}).length;
    var bd=document.querySelector('.bell-dot');
    if(unread>0){if(!bd){var b=document.createElement('span');b.className='bell-dot';document.getElementById('bellBtn').appendChild(b);bd=b;}bd.textContent=unread;bd.style.display='flex';}
    else if(bd) bd.style.display='none';
  });
}
function markRead(){fetch('?ajax=mark_read').then(function(){loadNotifs();showToast('<?=T('toast_read')?>','✅');});}
setInterval(function(){if(npOpen)loadNotifs();},30000);


// ── Scroll Reveal ────────────────────────────────────────────
(function(){
  if(!('IntersectionObserver' in window)) return;
  var io = new IntersectionObserver(function(entries){
    entries.forEach(function(e){
      if(e.isIntersecting){
        e.target.style.opacity='1';
        e.target.style.transform='translateY(0)';
        io.unobserve(e.target);
      }
    });
  },{threshold:.12,rootMargin:'0px 0px -40px 0px'});
  document.querySelectorAll('.home-cat-card,.home-rep-card,.feat-card').forEach(function(el){
    el.style.opacity='0';
    el.style.transform='translateY(20px)';
    el.style.transition='opacity .5s ease, transform .5s ease';
    io.observe(el);
  });
})();

// ── Scroll to top button ───────────────────────────────
var _stBtn = document.getElementById('scrollTop');
if(_stBtn){
  window.addEventListener('scroll', function(){
    if(window.scrollY > 300){
      _stBtn.style.opacity='1'; _stBtn.style.transform='translateY(0)';
    } else {
      _stBtn.style.opacity='0'; _stBtn.style.transform='translateY(10px)';
    }
  });
}
// ── LANG DROPDOWN ──────────────────────────────────────
function toggleLangDrop(e){
  e.stopPropagation();
  var menu = document.getElementById('langMenu');
  var btn  = document.querySelector('.lang-drop-btn');
  var chev = document.querySelector('.lang-chevron');
  var isOpen = menu.classList.contains('open');
  closeAllDropdowns();
  if(!isOpen){
    menu.classList.add('open');
    btn.classList.add('open');
    chev.classList.add('open');
  }
}
function closeAllDropdowns(){
  var m=document.getElementById('langMenu');
  var b=document.querySelector('.lang-drop-btn');
  var c=document.querySelector('.lang-chevron');
  if(m) m.classList.remove('open');
  if(b) b.classList.remove('open');
  if(c) c.classList.remove('open');
}
document.addEventListener('click', closeAllDropdowns);
document.addEventListener('keydown',function(e){if(e.key==='Escape') closeAllDropdowns();});


document.getElementById('burger').addEventListener('click', () => {
  document.getElementById('burger').classList.toggle('open');
  document.getElementById('mobile-menu').classList.toggle('open');
});

// Close menu when a nav link is clicked
document.querySelectorAll('.mobile-menu .nb').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('burger').classList.remove('open');
    document.getElementById('mobile-menu').classList.remove('open');
  });
});
</script>
</body>
</html>
<?php ob_end_flush(); ?>
